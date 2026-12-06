<?php

namespace App\Notifications;

use App\Models\Lead;
use App\Notifications\Channels\WhatsAppChannel;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class NewLeadNotification extends Notification
{
    use Queueable;

    public function __construct(public Lead $lead) {}

    public function via(object $notifiable): array
    {
        $channels = ['mail'];

        if (config('services.whatsapp.api_key')) {
            $channels[] = WhatsAppChannel::class;
        }

        return $channels;
    }

    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject('Lead baru masuk - SIM Leads PMB')
            ->greeting('Halo, Staf Administrasi')
            ->line('Ada calon mahasiswa baru yang mengisi formulir minat.')
            ->line('Nama: '.$this->lead->name)
            ->line('Nomor HP: '.$this->lead->phone)
            ->line('Waktu masuk: '.$this->lead->created_at->format('d/m/Y H:i'))
            ->action('Lihat detail lead', route('admin.leads.show', $this->lead))
            ->line('Mohon periksa validitas kontak sebelum menghubungi calon mahasiswa.');
    }

    public function toWhatsapp(): string
    {
        return implode("\n", [
            'Lead baru masuk - SIM Leads PMB',
            'Nama: '.$this->lead->name,
            'Nomor HP: '.$this->lead->phone,
            'Waktu masuk: '.$this->lead->created_at->format('d/m/Y H:i'),
            'Detail: '.route('admin.leads.show', $this->lead),
        ]);
    }
}
