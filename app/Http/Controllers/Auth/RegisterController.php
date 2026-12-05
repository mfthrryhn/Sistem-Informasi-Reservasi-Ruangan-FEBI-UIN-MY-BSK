<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;
use Illuminate\View\View;

class RegisterController extends Controller
{
    public function create(): View
    {
        return view('auth.register', [
            'programStudi' => config('ruangan.program_studi'),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'min:3', 'max:100'],
            'email' => ['required', 'string', 'email', 'max:150', Rule::unique('users', 'email')],
            'nim_nip' => ['required', 'string', 'min:5', 'max:30', Rule::unique('users', 'nim_nip')],
            'program_studi' => ['required', 'string', 'max:100'],
            'phone' => ['nullable', 'string', 'min:9', 'max:20'],
            'password' => ['required', 'confirmed', Password::min(8)->letters()->numbers()],
        ], [], [
            'name' => 'nama lengkap',
            'email' => 'email',
            'nim_nip' => 'NIM/NIP',
            'program_studi' => 'program studi',
            'phone' => 'nomor WhatsApp',
            'password' => 'kata sandi',
        ]);

        $validated['role'] = 'user';

        $user = User::create($validated);

        Auth::login($user);
        $request->session()->regenerate();

        return redirect()->route('dashboard')->with('success', 'Akun berhasil dibuat. Selamat datang di Sistem Reservasi Ruangan FEBI!');
    }
}
