<?php

namespace App\Notifications;

use App\Models\ConformiteRapport;
use App\Models\Memoire;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class MemoirePreValideNotification extends Notification
{
    use Queueable;

    public function __construct(
        public Memoire $memoire,
        public ConformiteRapport $rapport
    ) {
    }

    public function via(object $notifiable): array
    {
        return ['mail', 'database'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject('Votre mémoire a été validé automatiquement')
            ->greeting('Félicitations ' . $notifiable->prenom . ' !')
            ->line('Votre mémoire **' . $this->memoire->titre . '** a passé avec succès la vérification automatique.')
            ->line('**Score obtenu :** ' . $this->rapport->score_total . '/100')
            ->line('Il sera examiné par l\'administration pour publication finale.')
            ->action('Voir mon mémoire', url('/etudiant/memoires/' . $this->memoire->id))
            ->salutation('L\'équipe GED Académique');
    }

    public function toArray(object $notifiable): array
    {
        return [
            'type'       => 'pre_valide',
            'memoire_id' => $this->memoire->id,
            'score'      => $this->rapport->score_total,
            'message'    => 'Votre mémoire a été pré-validé automatiquement (score : ' . $this->rapport->score_total . '/100).',
        ];
    }
}
