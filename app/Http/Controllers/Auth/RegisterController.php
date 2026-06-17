<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;

class RegisterController extends Controller
{
    /**
     * Tampilkan form registrasi member.
     */
    public function showForm(): View
    {
        return view('auth.register');
    }

    /**
     * Proses registrasi member baru.
     */
    public function register(Request $request): RedirectResponse
    {
        $request->validate([
            'name'       => ['required', 'string', 'max:100'],
            'email'      => ['required', 'email', 'max:255', 'unique:users,email'],
            'phone'      => ['required', 'string', 'max:20'],
            'birth_date' => ['required', 'date', 'before:today'],
            'gender'     => ['required', 'in:male,female'],
            'height'     => ['required', 'numeric', 'min:100', 'max:250'],
            'password'   => ['required', 'confirmed', Password::min(8)],
        ], [
            'name.required'       => 'Nama lengkap wajib diisi.',
            'email.required'      => 'Email wajib diisi.',
            'email.unique'        => 'Email sudah terdaftar, silakan gunakan email lain.',
            'phone.required'      => 'Nomor HP wajib diisi.',
            'birth_date.required' => 'Tanggal lahir wajib diisi.',
            'birth_date.before'   => 'Tanggal lahir tidak valid.',
            'gender.required'     => 'Jenis kelamin wajib dipilih.',
            'height.required'     => 'Tinggi badan wajib diisi.',
            'height.min'          => 'Tinggi badan minimal 100 cm.',
            'height.max'          => 'Tinggi badan maksimal 250 cm.',
            'password.required'   => 'Password wajib diisi.',
            'password.confirmed'  => 'Konfirmasi password tidak cocok.',
            'password.min'        => 'Password minimal 8 karakter.',
        ]);

        // Buat akun member baru
        $user = User::create([
            'name'       => $request->name,
            'email'      => $request->email,
            'phone'      => $request->phone,
            'birth_date' => $request->birth_date,
            'gender'     => $request->gender,
            'height'     => $request->height,
            'password'   => Hash::make($request->password),
            'role'       => 'member', // Registrasi publik selalu member
        ]);

        // Auto login setelah registrasi
        Auth::login($user);

        return redirect()->route('member.dashboard')
            ->with('success', 'Selamat datang di Klub Nuka, ' . $user->name . '!');
    }
}