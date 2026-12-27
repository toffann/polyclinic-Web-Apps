<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;

// satu controller profil untuk semua role, karena logikanya sama (yang beda cuma user yang login)
class ProfileController extends Controller
{
    public function edit()
    {
        $user = Auth::user()->load('poli'); // load poli buat ditampilkan kalau user-nya dokter

        return view('profile.edit', compact('user'));
    }

    public function updatePassword(Request $request)
    {
        $validated = $request->validate([
            'current_password' => ['required', 'current_password'], // cek password lama cocok dengan hash di database
            'password' => ['required', 'string', Password::min(8), 'different:current_password'], // min 8 & beda dari yang lama
            'password_confirmation' => ['required', 'same:password'], // pakai same biar error muncul di kolom konfirmasi
        ], [
            // pesan error bahasa Indonesia, tampil di bawah kolom yang salah
            'current_password.required' => 'Password lama wajib diisi.',
            'current_password.current_password' => 'Password lama tidak sesuai.',
            'password.required' => 'Password baru wajib diisi.',
            'password.min' => 'Password baru minimal :min karakter.',
            'password.different' => 'Password baru harus berbeda dengan password lama.',
            'password_confirmation.required' => 'Konfirmasi password baru wajib diisi.',
            'password_confirmation.same' => 'Konfirmasi password tidak cocok dengan password baru.',
        ]);

        $request->user()->update([
            'password' => Hash::make($validated['password']), // simpan dalam bentuk hash, bukan teks asli
        ]);

        $request->session()->regenerate(); // ganti session ID setelah password berubah (keamanan)

        return redirect()
            ->route('profile.edit')
            ->with('success', 'Password berhasil diubah.'); // pesan sukses ditampilkan layout
    }
}
