<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;

class ProfileController extends Controller
{
    public function edit(Request $request)
    {
        return view('profile.edit', [
            'user' => $request->user(),
            'programStudi' => config('ruangan.program_studi'),
        ]);
    }

    public function update(Request $request)
    {
        $user = $request->user();

        $rules = [
            'name' => ['required', 'string', 'min:3', 'max:100'],
            'email' => ['required', 'email', 'max:150', Rule::unique('users', 'email')->ignore($user->id)],
            'nim_nip' => ['required', 'string', 'min:5', 'max:30', Rule::unique('users', 'nim_nip')->ignore($user->id)],
            'program_studi' => ['required', 'string', 'max:100'],
            'phone' => ['nullable', 'string', 'min:9', 'max:20'],
        ];

        if ($request->filled('current_password') || $request->filled('password')) {
            $rules['current_password'] = ['required', 'current_password'];
            $rules['password'] = ['required', 'confirmed', Password::min(8)->letters()->numbers()];
        }

        $validated = $request->validate($rules, [], [
            'name' => 'nama lengkap',
            'email' => 'email',
            'nim_nip' => 'NIM/NIP',
            'program_studi' => 'program studi',
            'phone' => 'nomor WhatsApp',
            'current_password' => 'kata sandi saat ini',
            'password' => 'kata sandi baru',
        ]);

        $user->update([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'nim_nip' => $validated['nim_nip'],
            'program_studi' => $validated['program_studi'],
            'phone' => $validated['phone'] ?? null,
        ]);

        if (array_key_exists('password', $validated)) {
            $user->update(['password' => Hash::make($validated['password'])]);
        }

        return back()->with('success', 'Profil berhasil diperbarui.');
    }
}
