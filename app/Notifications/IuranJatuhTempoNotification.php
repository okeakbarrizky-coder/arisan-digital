<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use App\Models\Arisan;
use Carbon\Carbon;

class IuranJatuhTempoNotification extends Notification implements ShouldQueue
{
    use Queueable;

    public $arisan;
    public $tanggalJatuhTempo;

    public function __construct(Arisan $arisan, Carbon $tanggalJatuhTempo)
    {
        $this->arisan = $arisan;
        $this->tanggalJatuhTempo = $tanggalJatuhTempo;
    }

    public function via($notifiable)
    {
        return ['database', 'mail'];
    }

    public function toMail($notifiable)
    {
        return (new MailMessage)
            ->subject('Pengingat Jatuh Tempo Iuran Arisan')
            ->line('Iuran arisan "'.$this->arisan->nama_agenda.'" akan jatuh tempo pada '.$this->tanggalJatuhTempo->format('d M Y').'.')
            ->action('Bayar Sekarang', url('/bayar_arisan/create'))
            ->line('Terima kasih telah menggunakan aplikasi kami!');
    }

    public function toArray($notifiable)
    {
        return [
            'arisan_id' => $this->arisan->id_arisan,
            'arisan_nama' => $this->arisan->nama_agenda,
            'tanggal_jatuh_tempo' => $this->tanggalJatuhTempo->format('Y-m-d'),
            'message' => 'Iuran arisan "'.$this->arisan->nama_agenda.'" jatuh tempo pada '.$this->tanggalJatuhTempo->format('d M Y').'.',
            'url' => '/bayar_arisan/create',
        ];
    }
}