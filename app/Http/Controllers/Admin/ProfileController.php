<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;

class ProfileController extends Controller
{
    public function update(Request $request)
    {
        $user = $request->user();
        $data = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'phone' => ['required', 'regex:/^[0-9+]{9,16}$/', Rule::unique('users', 'phone')->ignore($user->id)],
            'current_password' => ['nullable', 'required_with:password', 'current_password'],
            'password' => ['nullable', 'confirmed', Password::min(6)],
        ], [
            'phone.regex' => 'Nomor HP tidak valid (9-16 digit angka).',
            'phone.unique' => 'Nomor HP sudah dipakai.',
            'current_password.required_with' => 'Masukkan password lama untuk mengganti password.',
            'current_password.current_password' => 'Password lama salah.',
            'password.confirmed' => 'Konfirmasi password baru tidak sama.',
        ]);

        if (empty($data['password'])) {
            unset($data['password']);
        }
        unset($data['current_password']);

        $user->update($data);
        return response()->json(['ok' => true, 'message' => 'Profil admin diperbarui.', 'name' => $user->name, 'initials' => $user->initials]);
    }
}
