<?php

namespace App\Notifications;

use App\Models\Memoire;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class MemoireRejeteNotification extends Notification
{
    use Queueable;

    public function __construct(
        public Memoire $memoire,
        public ?string $commentaire = null
    ) {
    }

    public function via(object $notifiable): array
    {
        return ['mail', 'database'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        $mail = (new MailMessage)
            ->subject('Votre mémoire a été rejeté par l\'administration')
            ->greeting('Bonjour ' . $notifiable->prenom . ',')
            ->line('Votre mémoire **' . $this->memoire->titre . '** a été rejeté par l\'administration.');

        if ($this->commentaire) {
            $mail->line('**Motif :** ' . $this->commentaire);
        }

        return $mail
            ->line('Vous pouvez déposer une version corrigée depuis votre espace étudiant.')
            ->action('Déposer une correction', url('/etudiant/memoires/' . $this->memoire->id))
            ->salutation('L\'équipe GED Académique');
    }

    public function toArray(object $notifiable): array
    {
        return [
            'type'        => 'rejete_admin',
            'memoire_id'  => $this->memoire->id,
            'commentaire' => $this->commentaire,
            'message'     => 'Votre mémoire a été rejeté par l\'administration.',
        ];
    }
}
