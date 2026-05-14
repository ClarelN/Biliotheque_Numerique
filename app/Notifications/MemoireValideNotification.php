<?php

namespace App\Notifications;

use App\Models\Memoire;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class MemoireValideNotification extends Notification
{
    use Queueable;

    public function __construct(public Memoire $memoire)
    {
    }

    public function via(object $notifiable): array
    {
        return ['mail', 'database'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject('Votre mémoire a été approuvé par l\'administration')
            ->greeting('Félicitations ' . $notifiable->prenom . ' !')
            ->line('Votre mémoire **' . $this->memoire->titre . '** a été approuvé et publié par l\'administration.')
            ->line('Il est maintenant accessible dans la bibliothèque numérique.')
            ->action('Voir mon mémoire publié', url('/memoires/' . $this->memoire->id))
            ->salutation('L\'équipe GED Académique');
    }

    public function toArray(object $notifiable): array
    {
        return [
            'type'       => 'valide',
            'memoire_id' => $this->memoire->id,
            'message'    => 'Votre mémoire a été approuvé et publié par l\'administration.',
        ];
    }
}
