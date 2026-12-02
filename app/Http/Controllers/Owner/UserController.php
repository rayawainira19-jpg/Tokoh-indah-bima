<?php

namespace App\Http\Controllers\Owner;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;

class UserController extends Controller
{
    public function cashiers()
    {
        return view('owner.cashiers', ['cashiers' => User::where('role', User::CASHIER)->orderBy('name')->get()]);
    }

    public function store(Request $request)
    {
        User::create($this->data($request) + ['role' => User::CASHIER]);

        return back()->with('success', 'Akun kasir berhasil dibuat.');
    }

    public function update(Request $request, User $user)
    {
        abort_unless($user->role === User::CASHIER, 404);

        $data = $this->data($request, $user);
        $data['is_active'] = $request->boolean('is_active');
        $user->fill($data)->save();

        return back()->with('success', 'Akun kasir berhasil diperbarui.');
    }

    private function data(Request $request, ?User $user = null): array
    {
        $request->merge(['email' => mb_strtolower(trim((string) $request->input('email')))]);

        $data = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:150', Rule::unique('users', 'email')->ignore($user?->id)],
            'password' => [$user ? 'nullable' : 'required', Password::min(8)],
        ]);

        if (blank($data['password'] ?? null)) {
            unset($data['password']);
        }

        return $data;
    }
}
