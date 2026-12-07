<?php

namespace App\Concerns;

use App\Models\Layanan;
use App\Models\Pengajuan;
use App\Models\PengajuanBantuan;
use App\Models\PengajuanCloud;
use App\Models\PengajuanEmail;
use App\Models\PengajuanFile;
use App\Models\PengajuanHosting;
use App\Models\PengajuanPemohon;
use App\Models\PengajuanSubdomain;
use App\Models\PengajuanTte;
use App\Models\PengajuanWebsite;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Throwable;

trait StoresPengajuan
{
    protected function normalizeFilePendukungInput(Request $request): void
    {
        $files = $request->files->get('file_pendukung');

        if ($files instanceof UploadedFile) {
            $request->files->set('file_pendukung', [$files]);
        }
    }

    /**
     * Simpan pengajuan baru, berkas, profil pemohon, dan detail layanan 1:1
     * dalam satu transaksi.
     */
    protected function simpanPengajuan(string $layananKode, array $data, array $filePendukung = [], ?int $userId = null): Pengajuan
    {
        $pemohonKeys = ['nama', 'nip', 'no_hp', 'email_dinas', 'instansi', 'jabatan'];
        $folder = match ($layananKode) {
            'WEB' => 'website',
            'SUB' => 'subdomain',
            'HST' => 'hosting',
            'EML' => 'email',
            'TTE' => 'tte',
            'CLD' => 'cloud',
            'HLP' => 'bantuan',
            default => 'lainnya',
        };

        $detailKeys = match ($layananKode) {
            'WEB' => ['email_google', 'nama_pimpinan', 'nama_website'],
            'SUB' => ['email_google', 'domain', 'ip_address', 'nama_aplikasi'],
            'HST' => ['email_google', 'nama_aplikasi', 'runtime', 'database_type', 'storage_quota', 'domain_terkait'],
            'EML' => ['usulan_email'],
            'TTE' => ['nik', 'email', 'alamat'],
            'CLD' => ['kapasitas', 'email'],
            'HLP' => ['kategori_bantuan_id', 'email_reset', 'deskripsi_kendala'],
            default => [],
        };

        $detailModel = match ($layananKode) {
            'WEB' => PengajuanWebsite::class,
            'SUB' => PengajuanSubdomain::class,
            'HST' => PengajuanHosting::class,
            'EML' => PengajuanEmail::class,
            'TTE' => PengajuanTte::class,
            'CLD' => PengajuanCloud::class,
            'HLP' => PengajuanBantuan::class,
            default => null,
        };

        $pemohon = collect($data)->only($pemohonKeys)->filter(fn ($v) => $v !== null && $v !== '')->all();
        $detail = collect($data)->only($detailKeys)->filter(fn ($v) => $v !== null && $v !== '')->all();

        $storedPaths = [];

        try {
            return DB::transaction(function () use ($layananKode, $pemohon, $detail, $detailModel, $filePendukung, $userId, $folder, &$storedPaths) {
                $pengajuan = Pengajuan::create([
                    'user_id' => $userId,
                    'layanan_id' => Layanan::idKode($layananKode),
                ]);

                foreach ($filePendukung as $file) {
                    $fileName = Str::uuid().'.'.strtolower($file->guessExtension() ?? 'bin');
                    $path = $file->storeAs("dokumen_pengajuan/{$folder}", $fileName, 'local');
                    $storedPaths[] = $path;

                    PengajuanFile::create([
                        'pengajuan_id' => $pengajuan->id,
                        'path' => $path,
                        'original_name' => mb_substr($file->getClientOriginalName(), 0, 255),
                        'mime_type' => $file->getMimeType(),
                        'size' => $file->getSize(),
                    ]);
                }

                $pengajuan->file_pendukung = $storedPaths[0] ?? null;
                $pengajuan->save();

                if (count($pemohon) > 0) {
                    PengajuanPemohon::create(array_merge([
                        'pengajuan_id' => $pengajuan->id,
                        'user_id' => $userId,
                    ], $pemohon));
                }

                if ($detailModel && count($detail) > 0) {
                    $detailModel::create(array_merge([
                        'pengajuan_id' => $pengajuan->id,
                    ], $detail));
                }

                return $pengajuan;
            });
        } catch (Throwable $exception) {
            Storage::disk('local')->delete($storedPaths);

            throw $exception;
        }
    }
}
