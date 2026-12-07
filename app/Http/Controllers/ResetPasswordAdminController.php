<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Support\PhoneNumber;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class ResetPasswordAdminController extends Controller
{
    public function index()
    {
        $requests = DB::table('password_reset_requests')
            ->orderBy('created_at', 'desc')
            ->get();

        return view('admin.reset-password.index', compact('requests'));
    }

    public function process($id)
    {
        $requestData = DB::table('password_reset_requests')->where('id', $id)->first();

        if (! $requestData) {
            return back()->with('error', 'Pengajuan tidak ditemukan.');
        }

        if ($requestData->status !== 'pending') {
            return back()->with('error', 'Permintaan reset sandi ini sudah diproses sebelumnya.');
        }

        $identifier = trim($requestData->email_or_nip);
        if (str_contains($identifier, '@')) {
            $identifier = strtolower($identifier);
        }

        $user = User::where('email', $identifier)
            ->orWhere('nip', $identifier)
            ->first();

        if (! $user) {
            return back()->with('error', 'Akun ASN dengan Email/NIP tersebut tidak ditemukan di database.');
        }

        if (ForgotPasswordController::normalizePhone($user->no_hp) !== ForgotPasswordController::normalizePhone($requestData->phone)) {
            return back()->with('error', 'Nomor WhatsApp pada pengajuan tidak cocok dengan nomor HP yang terdaftar pada akun tersebut. Reset dibatalkan untuk keamanan.');
        }

        // Generator kriptografis aman (bukan rand()): 12 karakter alfanumerik.
        $newPassword = Str::password(12, letters: true, numbers: true, symbols: false);
        $user->forceFill([
            'password' => Hash::make($newPassword),
            'password_reset_required' => true,
        ])->save();

        DB::table('password_reset_requests')->where('id', $id)->update([
            'status' => 'processed',
            'updated_at' => now(),
        ]);

        // Tautan WhatsApp memerlukan format internasional 62 (tanpa awalan 0).
        $phone = PhoneNumber::wa($user->no_hp);

        $pesanTeks = "Halo {$user->name}, permintaan reset kata sandi Anda pada Portal Layanan Diskominsa telah disetujui.\n\n"
                   ."Kata Sandi Baru: *{$newPassword}*\n\n"
                   .'Kata sandi sementara ini wajib diganti saat Anda masuk sebelum dapat menggunakan portal.';

        $pesan = rawurlencode($pesanTeks);

        $waUrl = "https://wa.me/{$phone}?text={$pesan}";

        return response()->view('admin.reset-password.wa-redirect', [
            'waUrl' => $waUrl,
        ]);
    }

    public function destroy($id)
    {
        $requestData = DB::table('password_reset_requests')->where('id', $id)->first();

        if (! $requestData) {
            return back()->with('error', 'Pengajuan tidak ditemukan.');
        }

        DB::table('password_reset_requests')->where('id', $id)->delete();

        return back()->with('sukses', 'Permohonan reset password berhasil dihapus/dibatalkan.');
    }
}
