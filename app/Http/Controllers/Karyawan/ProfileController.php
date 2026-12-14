<?php

namespace App\Http\Controllers\Karyawan;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Validation\Rules\Password;

class ProfileController extends Controller
{
    public function edit(Request $request)
    {
        return view('karyawan.profile.edit', [
            'user' => $request->user(),
        ]);
    }

    public function update(Request $request)
    {
        $user = $request->user();

        $data = $request->validate([
            'name'  => 'required|string|max:255',
            'email' => [
                'required',
                'string',
                'email',
                'max:255',
                'unique:users,email,' . $user->id,
            ],
            'no_hp' => 'nullable|string|max:20',

            // Ganti password bersifat opsional.
            'current_password' => 'nullable|required_with:password|current_password',
            'password'         => ['nullable', 'confirmed', Password::min(8)],
        ], [
            'current_password.required_with' => 'Password saat ini wajib diisi untuk mengganti password.',
            'current_password.current_password' => 'Password saat ini tidak sesuai.',
            'password.confirmed' => 'Konfirmasi password baru tidak cocok.',
        ]);

        $user->name  = $data['name'];
        $user->email = $data['email'];
        $user->no_hp = $data['no_hp'] ?? null;

        if (!empty($data['password'])) {
            // Cast 'hashed' pada model User otomatis melakukan hash.
            $user->password = $data['password'];
        }

        $user->save();

        return redirect()
            ->route('karyawan.profile.edit')
            ->with('success', 'Profil berhasil diperbarui.');
    }
}
