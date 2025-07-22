<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;

class LaporanBaruMasuk extends Notification
{
    use Queueable;

    public $judul;
    public $nim;

    public function __construct($judul, $nim)
    {
        $this->judul = $judul;
        $this->nim = $nim;
    }

    public function via($notifiable)
    {
        return ['mail'];
    }

    public function toMail($notifiable)
    {
        return (new MailMessage)
            ->subject('Laporan Baru Masuk ke SIPEMA')
            ->greeting('Halo Admin!')
            ->line("Ada laporan baru dari mahasiswa NIM: {$this->nim}")
            ->line("Judul laporan: {$this->judul}")
            ->line('Silakan login untuk menindaklanjuti laporan ini.')
            ->action('Buka Dashboard Admin', url('/admin/laporan-masuk'))
            ->line('Terima kasih telah menggunakan SIPEMA.');
    }

    public function toArray($notifiable)
    {
        return [
            //
        ];
    }
}
