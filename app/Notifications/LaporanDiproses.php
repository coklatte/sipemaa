<?php
namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use Illuminate\Notifications\Messages\MailMessage;

class LaporanDiproses extends Notification
{
    use Queueable;

    public $judul;

    public function __construct($judul)
    {
        $this->judul = $judul;
    }

    public function via($notifiable)
    {
        return ['mail'];
    }

    public function toMail($notifiable)
    {
        return (new MailMessage)
            ->greeting('Halo, ' . $notifiable->name)
            ->line('Laporan Anda dengan judul:')
            ->line('"' . $this->judul . '"')
            ->line('telah ditindaklanjuti oleh admin jurusan.')
            ->action('Lihat Laporan', url('/mahasiswa/laporan'))
            ->line('Terima kasih telah menggunakan SIPEMA.');
    }
}
