<?php

namespace App\Http\Controllers;

use App\Http\Requests\CheckoutRequest;
use App\Models\CustomerAddress;
use App\Models\DiningTable;
use App\Models\Order;
use App\Models\PhoneVerification;
use App\Models\StoreSetting;
use App\Services\CartService;
use App\Services\OrderService;
use App\Services\PhoneVerificationService;
use App\Support\IndonesianPhoneNumber;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;
use Throwable;

class CustomerController extends Controller
{
    public function checkout(Request $request, CartService $cart)
    {
        $lines = $cart->lines();

        if ($lines->isEmpty()) {
            return redirect()->route('menu')->withErrors(['items' => 'Keranjang masih kosong.']);
        }

        return view('customer.checkout', [
            'lines' => $lines,
            'subtotal' => $lines->sum('subtotal'),
            'tables' => DiningTable::where('is_active', true)->orderBy('id')->get(),
            'addresses' => $request->user()->addresses,
        ]);
    }

    public function placeOrder(CheckoutRequest $request, CartService $cart, OrderService $orders)
    {
        if (StoreSetting::map()['is_open'] !== '1') {
            return back()->withInput()->withErrors(['items' => 'Warung sedang tutup. Pesanan online belum bisa diterima.']);
        }

        $order = $orders->create($request->validated(), $cart->raw(), $request->user());
        $cart->clear();

        return redirect()->route('orders.show', $order)->with('success', 'Pesanan terkirim. Bayar tunai ke kasir.');
    }

    public function orders(Request $request)
    {
        return view('customer.orders', [
            'orders' => $request->user()->orders()->latest()->latest('id')->paginate(10),
        ]);
    }

    public function showOrder(Request $request, Order $order)
    {
        abort_unless($order->user_id === $request->user()->id, 404);

        return view('customer.order', ['order' => $order->load(['items', 'diningTable', 'transaction.payment', 'testimonial'])]);
    }

    public function review(Request $request, Order $order)
    {
        abort_unless($order->user_id === $request->user()->id, 404);
        abort_unless($order->status === 'completed' && ! $order->testimonial, 403);

        $data = $request->validate([
            'rating' => ['required', 'integer', 'between:1,5'],
            'comment' => ['required', 'string', 'max:500'],
        ]);

        $order->testimonial()->create($data + ['user_id' => $request->user()->id]);

        return back()->with('success', 'Terima kasih. Ulasan tampil setelah disetujui pemilik.');
    }

    public function profile(Request $request)
    {
        return view('customer.profile', ['user' => $request->user()->load('addresses')]);
    }

    public function updateProfile(Request $request, PhoneVerificationService $phoneVerification)
    {
        $user = $request->user();
        $request->merge([
            'email' => mb_strtolower(trim((string) $request->input('email'))),
            'phone' => IndonesianPhoneNumber::normalize($request->input('phone')),
        ]);
        $contactChanged = $request->input('email') !== $user->email
            || $request->input('phone') !== $user->phone;
        $currentPasswordRules = $contactChanged
            ? ['required', 'current_password']
            : ['nullable', 'required_with:password', 'current_password'];

        $data = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:150', Rule::unique('users', 'email')->ignore($user->id)],
            'phone' => ['required', 'string', 'regex:/^628[1-9][0-9]{6,10}$/', Rule::unique('users', 'phone')->ignore($user->id)],
            'current_password' => $currentPasswordRules,
            'password' => ['nullable', 'confirmed', Password::min(8)],
        ]);

        $emailChanged = $data['email'] !== $user->email;
        $phoneChanged = $data['phone'] !== $user->phone;

        if (blank($data['password'] ?? null)) {
            unset($data['password']);
        }
        unset($data['current_password']);

        $user->fill($data);
        if ($emailChanged) {
            $user->email_verified_at = null;
        }
        if ($phoneChanged) {
            $user->phone_verified_at = null;
        }
        $user->save();

        if ($phoneChanged) {
            PhoneVerification::where('user_id', $user->id)->delete();
        }

        if ($emailChanged) {
            try {
                $user->sendEmailVerificationNotification();
            } catch (Throwable $exception) {
                report($exception);
            }
        }

        if ($phoneChanged) {
            $phoneStatus = $phoneVerification->send($user);
            $message = $phoneStatus === 'sent'
                ? 'Profil disimpan. Kode verifikasi dikirim ke nomor WhatsApp baru.'
                : 'Profil disimpan, tetapi kode WhatsApp belum terkirim. Periksa pengaturan Fonnte.';

            return redirect()->route($emailChanged ? 'verification.notice' : 'phone.notice')->with('success', $message);
        }

        if ($emailChanged) {
            return redirect()->route('verification.notice')->with('success', 'Profil disimpan. Verifikasi email baru untuk melanjutkan.');
        }

        return back()->with('success', 'Profil disimpan.');
    }

    public function storeAddress(Request $request)
    {
        $data = $request->validate([
            'label' => ['required', 'string', 'max:40'],
            'address' => ['required', 'string', 'max:500'],
        ]);

        $request->user()->addresses()->create($data);

        return back()->with('success', 'Alamat ditambahkan.');
    }

    public function destroyAddress(Request $request, CustomerAddress $address)
    {
        abort_unless($address->user_id === $request->user()->id, 404);
        $address->delete();

        return back()->with('success', 'Alamat dihapus.');
    }
}
