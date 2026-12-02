<?php

namespace Tests\Feature;

use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class IndahBimaTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
    }

    private function user(string $role): User
    {
        $email = $role === 'owner' ? 'owner@indahbima.test' : 'kasir@indahbima.test';

        return User::where('email', $email)->firstOrFail();
    }

    private function product(): Product
    {
        return Product::where('name', 'Pupuk Urea 1 Kg')->firstOrFail();
    }

    private function pos(array $overrides = []): array
    {
        return $overrides + [
            'service_type' => 'pickup',
            'items' => [$this->product()->id => 2],
            'amount_received' => 40000,
        ];
    }

    public function test_root_redirects_to_login_and_customer_pages_are_not_available(): void
    {
        $this->get('/')->assertRedirect(route('login'));
        foreach (['/daftar', '/tentang', '/menu', '/keranjang', '/checkout', '/pesanan', '/profil'] as $url) {
            $this->get($url)->assertNotFound();
        }
    }

    public function test_only_owner_and_cashier_can_log_in(): void
    {
        $this->post('/masuk', ['email' => 'owner@indahbima.test', 'password' => 'password'])
            ->assertRedirect(route('owner.dashboard'));
        $this->post('/keluar')->assertRedirect(route('login'));

        $this->post('/masuk', ['email' => 'kasir@indahbima.test', 'password' => 'password'])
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
        $this->post('/masuk', ['email' => 'kasir@indahbima.test', 'password' => 'password'])
            ->assertSessionHasErrors('email');
        $this->assertGuest();
    }

    public function test_cashier_transaction_calculates_total_and_change(): void
    {
        $product = $this->product();
        $response = $this->actingAs($this->user('cashier'))
            ->post('/kasir/transaksi-baru', $this->pos())
            ->assertRedirect();

        $order = Order::where('source', 'pos')->latest('id')->firstOrFail();
        $this->assertSame(24000, $order->total);
        $this->assertSame('pickup', $order->service_type);
        $this->assertSame(16000, $order->transaction->payment->change_amount);
        $this->assertSame($product->id, $order->items->first()->product_id);
        $this->assertSame('IDB', substr($order->code, 0, 3));

        $response->assertRedirect(route('staff.transactions.receipt', $order));
    }

    public function test_stock_decreases_after_transaction(): void
    {
        $product = $this->product();
        $before = $product->stock;

        $this->actingAs($this->user('cashier'))
            ->post('/kasir/transaksi-baru', $this->pos());

        $this->assertSame($before - 2, $product->fresh()->stock);
    }

    public function test_transaction_rejects_insufficient_cash(): void
    {
        $this->actingAs($this->user('cashier'))
            ->post('/kasir/transaksi-baru', $this->pos(['amount_received' => 10000]))
            ->assertSessionHasErrors('amount_received');

        $this->assertSame(0, Order::count());
    }

    public function test_transaction_rejects_quantity_over_stock(): void
    {
        $this->actingAs($this->user('cashier'))
            ->post('/kasir/transaksi-baru', $this->pos(['items' => [$this->product()->id => 999]]))
            ->assertSessionHasErrors('items');
    }

    public function test_service_type_is_validated(): void
    {
        $this->actingAs($this->user('cashier'))
            ->post('/kasir/transaksi-baru', $this->pos(['service_type' => 'dine_in']))
            ->assertSessionHasErrors('service_type');
    }

    public function test_owner_dashboard_shows_sales_diagrams(): void
    {
        $this->actingAs($this->user('cashier'))
            ->post('/kasir/transaksi-baru', $this->pos());

        $this->actingAs($this->user('owner'))
            ->get('/pemilik')
            ->assertOk()
            ->assertSee('Diagram pendapatan setiap hari')
            ->assertSee('Diagram barang laku')
            ->assertSee('Pupuk Urea 1 Kg');
    }

    public function test_report_page_shows_diagrams_and_history(): void
    {
        $this->actingAs($this->user('cashier'))
            ->post('/kasir/transaksi-baru', $this->pos());

        $this->actingAs($this->user('owner'))
            ->get('/pemilik/laporan')
            ->assertOk()
            ->assertSee('Diagram pendapatan setiap hari')
            ->assertSee('Diagram barang laku')
            ->assertSee('Riwayat pembayaran');
    }

    public function test_receipt_is_available_after_payment(): void
    {
        $this->actingAs($this->user('cashier'))
            ->post('/kasir/transaksi-baru', $this->pos());

        $order = Order::where('source', 'pos')->latest('id')->firstOrFail();
        $this->actingAs($this->user('cashier'))
            ->get(route('staff.transactions.receipt', $order))
            ->assertOk()
            ->assertSee('INDAH BIMA');
    }
}
