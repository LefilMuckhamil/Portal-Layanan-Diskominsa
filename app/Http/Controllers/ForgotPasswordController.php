<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Support\PhoneNumber;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ForgotPasswordController extends Controller
{
    private const MESSAGE_RESET_DITERIMA = 'Jika data cocok dengan akun, permintaan reset sandi akan diteruskan kepada Admin untuk verifikasi.';

    public function showForm()
    {
        return view('auth.forgot-password');
    }

    public function submitRequest(Request $request)
    {
        $identifier = trim((string) $request->input('email'));
        if (str_contains($identifier, '@')) {
            $identifier = strtolower($identifier);
        }

        $request->merge(['email' => $identifier]);
        $request->merge(['phone' => PhoneNumber::normalize($request->phone)]);

        $request->validate([
            'email' => 'required|string|max:255',
            'phone' => ['required', 'string', 'regex:/^08[0-9]{8,13}$/', 'min:10', 'max:15'],
        ], [
            'email.required' => 'Email atau NIP wajib diisi.',
            'phone.required' => 'Nomor WhatsApp wajib diisi.',
            'phone.regex' => 'Nomor WhatsApp harus diawali dengan 08 (contoh: 081234567890).',
        ]);

        $user = User::where('email', $request->email)
            ->orWhere('nip', $request->email)
            ->first();

        // Akun tidak ditemukan → respons sukses semu (cegah account enumeration).
        if (! $user) {
            return back()->with('sukses', self::MESSAGE_RESET_DITERIMA);
        }

        // Keep the response identical to an unknown account to prevent account enumeration.
        if (PhoneNumber::normalize($user->no_hp) !== $request->phone) {
            return back()->with('sukses', self::MESSAGE_RESET_DITERIMA);
        }

        // Cegah duplikasi: tolak jika ada permohonan pending untuk email/NIP + phone yang sama.
        $adaPending = DB::table('password_reset_requests')
            ->where('email_or_nip', $identifier)
            ->where('phone', $request->phone)
            ->where('status', 'pending')
            ->exists();

        if ($adaPending) {
            return back()->with('sukses', self::MESSAGE_RESET_DITERIMA);
        }

        DB::table('password_reset_requests')->insert([
            'email_or_nip' => $identifier,
            'phone' => $request->phone,
            'status' => 'pending',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return back()->with('sukses', self::MESSAGE_RESET_DITERIMA);
    }

    public static function normalizePhone(?string $phone): string
    {
        return PhoneNumber::normalize($phone);
    }
}
