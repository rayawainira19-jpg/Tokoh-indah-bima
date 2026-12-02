<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\DiningTable;
use App\Models\Order;
use App\Models\Product;
use App\Models\Promotion;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class WaroengTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
    }

    private function user(string $role): User
    {
        $email = $role === 'owner' ? 'owner@waroeng.test' : 'kasir@waroeng.test';
        return User::where('email', $email)->firstOrFail();
    }

    private function product(): Product
    {
        return Product::where('name', 'Nasi Rames')->firstOrFail();
    }

    private function pos(array $overrides = []): array
    {
        return $overrides + [
            'service_type' => 'takeaway',
            'items' => [$this->product()->id => 2],
            'amount_received' => 40000,
        ];
    }

    public function test_root_redirects_to_login_and_customer_pages_are_not_available(): void
    {
        $this->get('/')->assertRedirect(route('login'));
        foreach (['/daftar', '/tentang', '/menu', '/keranjang', '/checkout', '/pesanan', '/profil', '/email/verifikasi', '/whatsapp/verifikasi'] as $url) {
            $this->get($url)->assertNotFound();
        }
    }

    public function test_only_owner_and_cashier_can_log_in(): void
    {
        $this->post('/masuk', ['email' => 'owner@waroeng.test', 'password' => 'password'])
            ->assertRedirect(route('owner.dashboard'));
        $this->post('/keluar')->assertRedirect(route('login'));

        $this->post('/masuk', ['email' => 'kasir@waroeng.test', 'password' => 'password'])
            ->assertRedirect(route('cashier.dashboard'));
        $this->post('/keluar')->assertRedirect(route('login'));

        $legacy = User::create([
            'name' => 'Akun lama', 'email' => 'legacy@example.com', 'password' => 'password',
            'role' => 'customer', 'is_active' => true,
        ]);
        $this->post('/masuk', ['email' => $legacy->email, 'password' => 'password'])
            ->assertSessionHasErrors('email');
        $this->assertGuest();
    }

    public function test_role_access_is_enforced(): void
    {
        $this->get('/pemilik')->assertRedirect(route('login'));
        $this->actingAs($this->user('cashier'))->get('/pemilik')->assertForbidden();
        $this->actingAs($this->user('owner'))->get('/kasir')->assertForbidden();
        $this->actingAs($this->user('cashier'))->get('/pemilik/kasir')->assertForbidden();
        $this->actingAs($this->user('cashier'))->get('/pemilik/pengaturan')->assertForbidden();
    }

    public function test_inactive_cashier_cannot_log_in(): void
    {
        $this->user('cashier')->update(['is_active' => false]);
        $this->post('/masuk', ['email' => 'kasir@waroeng.test', 'password' => 'password'])->assertSessionHasErrors('email');
        $this->assertGuest();
    }

    public function test_cashier_transaction_calculates_total_and_change(): void
    {
        $this->actingAs($this->user('cashier'))->post('/kasir/transaksi-baru', $this->pos([
            'service_type' => 'dine_in',
            'dining_table_id' => DiningTable::first()->id,
            'items' => [$this->product()->id => 3],
            'amount_received' => 50000,
        ]))->assertSessionHasNoErrors()->assertRedirect();

        $this->assertDatabaseHas('transactions', ['total' => 45000]);
        $this->assertDatabaseHas('payments', ['amount_received' => 50000, 'change_amount' => 5000]);
        $this->assertDatabaseHas('orders', ['source' => 'pos', 'service_type' => 'dine_in']);
        $this->assertSame(47, $this->product()->fresh()->stock);
    }

    public function test_invalid_cash_or_empty_items_do_not_create_a_transaction(): void
    {
        $this->actingAs($this->user('cashier'));
        $this->post('/kasir/transaksi-baru', $this->pos(['items' => [], 'amount_received' => 40000]))
            ->assertSessionHasErrors('items');
        $this->post('/kasir/transaksi-baru', $this->pos(['items' => [$this->product()->id => 1], 'amount_received' => 1000]))
            ->assertSessionHasErrors('amount_received');
        $this->assertDatabaseCount('orders', 0);
        $this->assertSame(50, $this->product()->fresh()->stock);
    }

    public function test_dine_in_requires_an_active_table_and_delivery_is_not_allowed(): void
    {
        $this->actingAs($this->user('cashier'));
        $this->post('/kasir/transaksi-baru', $this->pos(['service_type' => 'dine_in', 'dining_table_id' => null]))
            ->assertSessionHasErrors('dining_table_id');
        $this->post('/kasir/transaksi-baru', $this->pos(['service_type' => 'delivery']))
            ->assertSessionHasErrors('service_type');
        $this->assertDatabaseCount('orders', 0);
    }

    public function test_promo_discount_is_applied_to_cashier_transaction(): void
    {
        Promotion::create([
            'code' => 'HEMAT10', 'title' => 'Hemat', 'type' => 'percent', 'value' => 10,
            'starts_at' => today(), 'ends_at' => today(),
        ]);

        $this->actingAs($this->user('cashier'))->post('/kasir/transaksi-baru', $this->pos([
            'promo_code' => 'hemat10', 'items' => [$this->product()->id => 2], 'amount_received' => 27000,
        ]))->assertSessionHasNoErrors();

        $this->assertDatabaseHas('orders', ['discount' => 3000, 'total' => 27000]);
    }

    public function test_transaction_status_flow_and_receipt(): void
    {
        $this->actingAs($this->user('cashier'))->post('/kasir/transaksi-baru', $this->pos())->assertSessionHasNoErrors();
        $order = Order::latest('id')->firstOrFail();
        $url = "/petugas/transaksi/{$order->id}";

        $this->actingAs($this->user('cashier'));
        $this->patch("{$url}/status", ['status' => 'completed'])->assertSessionHasErrors('status');
        foreach (['processing', 'ready', 'completed'] as $status) {
            $this->patch("{$url}/status", ['status' => $status])->assertSessionHasNoErrors();
        }
        $this->get($url)->assertOk();
        $this->get("{$url}/struk")->assertOk()->assertSee('Rp30.000')->assertDontSee('Pelanggan');
    }

    public function test_owner_can_view_cashier_transactions(): void
    {
        $this->actingAs($this->user('cashier'))->post('/kasir/transaksi-baru', $this->pos())->assertSessionHasNoErrors();
        $order = Order::latest('id')->firstOrFail();
        $this->actingAs($this->user('owner'))->get("/petugas/transaksi/{$order->id}")->assertOk();
    }

    public function test_owner_can_manage_categories_products_and_cashier_accounts(): void
    {
        Storage::fake('public');
        $this->actingAs($this->user('owner'));

        $this->post('/pemilik/kategori', ['name' => 'Camilan'])->assertSessionHasNoErrors();
        $category = Category::where('slug', 'camilan')->firstOrFail();
        $this->put("/pemilik/kategori/{$category->id}", ['name' => 'Jajanan'])->assertSessionHasNoErrors();

        $data = ['category_id' => $category->id, 'name' => 'Pisang Goreng', 'price' => 3000, 'stock' => 10, 'is_available' => 1];
        $this->post('/pemilik/menu', $data + ['photos' => [UploadedFile::fake()->create('a.jpg', 50, 'image/jpeg')]])
            ->assertSessionHasNoErrors();
        $product = Product::where('name', 'Pisang Goreng')->firstOrFail();
        $this->assertCount(1, $product->images);
        $this->put("/pemilik/menu/{$product->id}", ['price' => 4000] + $data)->assertSessionHasNoErrors();
        $this->assertSame(4000, $product->fresh()->price);
        $this->delete("/pemilik/menu/{$product->id}");
        $this->assertSoftDeleted($product);

        $this->post('/pemilik/kasir', [
            'name' => 'Kasir Dua', 'email' => 'kasir2@example.com', 'password' => 'password-baru-123',
        ])->assertSessionHasNoErrors();
        $this->assertDatabaseHas('users', ['email' => 'kasir2@example.com', 'role' => 'cashier']);
    }

    public function test_owner_and_cashier_pages_render(): void
    {
        $this->actingAs($this->user('cashier'));
        foreach (['/kasir', '/kasir/transaksi-baru', '/kasir/riwayat', '/kasir/stok', '/petugas/transaksi'] as $url) {
            $this->get($url)->assertOk();
        }

        $this->actingAs($this->user('owner'));
        foreach ([
            '/pemilik', '/pemilik/menu', '/pemilik/menu/create', '/pemilik/kategori', '/pemilik/promo',
            '/pemilik/kasir', '/pemilik/pengaturan', '/pemilik/transaksi', '/pemilik/laporan?group=week',
            '/pemilik/laporan?group=month',
        ] as $url) {
            $this->get($url)->assertOk();
        }
        $this->get('/pemilik/laporan/ekspor')->assertOk()->assertDownload();
    }
}
