<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rules\Password;
use Illuminate\View\View;

class PasswordChangeController extends Controller
{
    public function show(): View
    {
        return view('auth.force-password-change');
    }

    public function update(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'current_password' => ['required', 'current_password'],
            'password' => [
                'required',
                'confirmed',
                'different:current_password',
                Password::min(8)->letters()->numbers()->mixedCase(),
            ],
        ], [
            'current_password.current_password' => 'Kata sandi sementara yang dimasukkan tidak sesuai.',
            'password.different' => 'Kata sandi baru harus berbeda dari kata sandi sementara.',
        ]);

        $user = $request->user();
        $user->forceFill([
            'password' => $validated['password'],
            'password_reset_required' => false,
        ])->save();

        $request->session()->regenerate();

        $destination = $user->role === 'admin'
            ? route('admin.dashboard')
            : route('home');

        return redirect()->to($destination)->with('sukses', 'Kata sandi berhasil diganti.');
    }
}
