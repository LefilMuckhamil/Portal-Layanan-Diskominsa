<?php

namespace App\Notifications;

use App\Models\Pengajuan;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class TiketStatusBerubahNotification extends Notification implements ShouldQueue
{
    use Queueable;

    public function __construct(
        public Pengajuan $pengajuan,
        public ?string $catatanAdmin = null,
    ) {}

    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        $this->pengajuan->loadMissing('pemohon', 'layanan');
        $nama = strip_tags($this->pengajuan->pemohon?->nama ?? 'Pemohon');
        $layanan = strip_tags($this->pengajuan->layanan?->nama ?? 'IT');
        $tiket = $this->pengajuan->nomor_tiket;
        $status = $this->pengajuan->status;
        $catatan = $this->catatanAdmin ? strip_tags($this->catatanAdmin) : null;

        $pesanStatus = $status === 'Proses'
            ? 'Pengajuan Anda sedang diproses oleh Tim Teknis Diskominsa.'
            : 'Pengajuan Anda kembali menunggu untuk diproses.';

        $mail = (new MailMessage)
            ->subject("[Diskominsa Aceh Barat] Status Pengajuan Diperbarui - {$tiket}")
            ->greeting("Halo, {$nama}")
            ->line("Status pengajuan layanan {$layanan} dengan nomor tiket {$tiket} telah diperbarui menjadi {$status}.")
            ->line($pesanStatus);

        if ($catatan) {
            $mail->line("Catatan Petugas: {$catatan}");
        }

        return $mail
            ->action('Lihat Detail Tiket', url('/?tracking='.urlencode($tiket).'#tracking'))
            ->salutation("Salam hangat,\nDiskominsa Kabupaten Aceh Barat");
    }
}
