<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ProfileController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        return view('pelanggan.profile', compact('user'));
    }

    public function edit()
    {
        $user = Auth::user()->load('addresses');

        $viewName = collect(['profile.edit', 'pelanggan.edit-profile', 'edit-profile'])
            ->first(fn($view) => view()->exists($view)) ?? 'edit-profile';

        return view($viewName, compact('user'));
    }

    public function update(Request $request)
    {
        $user = Auth::user();

        $request->validate([
            'name' => 'required|string|max:255',
            'email' => [
                'required',
                'string',
                'email',
                'regex:/^[^\s@]+@[^\s@]+\.[^\s@]{2,}$/',
                'max:255',
                'unique:users,email,' . $user->id,
            ],
            'no_hp' => 'nullable|string|max:20',
            'foto_profile' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'addresses' => 'nullable|array',
            'addresses.*.label' => 'required_with:addresses.*.address|string|max:50',
            'addresses.*.recipient_name' => 'nullable|string|max:100',
            'addresses.*.phone' => 'nullable|string|max:20',
            'addresses.*.address' => 'required_with:addresses.*.label|string|max:500',
        ], [
            'email.regex' => 'Format email tidak valid. Pastikan menyertakan domain lengkap seperti @gmail.com.',
        ]);

        $data = [
            'name' => $request->name,
            'email' => $request->email,
            'no_hp' => $request->no_hp,
        ];

        if ($request->hasFile('foto_profile')) {
            $file = $request->file('foto_profile');
            $filename = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('profile'), $filename);
            $data['foto_profile'] = $filename;
        }

        // Simpan multi-alamat
        $submittedAddresses = collect($request->input('addresses', []))
            ->filter(fn($item) => !empty(trim($item['address'] ?? '')))
            ->values();

        $primaryIndex = (int) $request->input('primary_address', 0);
        if ($primaryIndex >= $submittedAddresses->count()) {
            $primaryIndex = 0;
        }

        $user->addresses()->delete();
        $primaryAddressText = null;

        foreach ($submittedAddresses as $idx => $addr) {
            $isPrimary = ($idx === $primaryIndex);
            if ($isPrimary) {
                $primaryAddressText = trim($addr['address']);
            }

            $user->addresses()->create([
                'label' => trim($addr['label'] ?? 'Rumah') ?: 'Rumah',
                'recipient_name' => trim($addr['recipient_name'] ?? '') ?: $user->name,
                'phone' => trim($addr['phone'] ?? '') ?: $request->no_hp,
                'address' => trim($addr['address']),
                'is_primary' => $isPrimary,
            ]);
        }

        $data['address'] = $primaryAddressText;
        $user->update($data);

        return redirect()->route('profile.edit')->with('success', 'Profil dan daftar alamat berhasil diperbarui!');
    }
}