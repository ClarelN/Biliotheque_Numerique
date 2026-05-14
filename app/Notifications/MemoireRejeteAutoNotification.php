<?php

namespace App\Notifications;

use App\Models\ConformiteRapport;
use App\Models\Memoire;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class MemoireRejeteAutoNotification extends Notification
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
        $mail = (new MailMessage)
            ->subject('Votre mémoire n\'a pas passé la vérification automatique')
            ->greeting('Bonjour ' . $notifiable->prenom . ',')
            ->line('Votre mémoire **' . $this->memoire->titre . '** n\'a pas passé la vérification automatique.')
            ->line('**Score obtenu :** ' . $this->rapport->score_total . '/100 (minimum requis : 50/100)')
            ->line('**Motifs de rejet :**');

        $motifs = $this->rapport->motifs_rejet ?? [];
        foreach ($motifs as $motif) {
            $mail->line('- ' . $motif);
        }

        return $mail
            ->line('Veuillez corriger les points signalés et déposer une nouvelle version.')
            ->action('Corriger mon mémoire', url('/etudiant/memoires/' . $this->memoire->id))
            ->salutation('L\'équipe GED Académique');
    }

    public function toArray(object $notifiable): array
    {
        return [
            'type'       => 'rejete_auto',
            'memoire_id' => $this->memoire->id,
            'score'      => $this->rapport->score_total,
            'motifs'     => $this->rapport->motifs_rejet ?? [],
            'message'    => 'Votre mémoire a été rejeté automatiquement (score : ' . $this->rapport->score_total . '/100).',
        ];
    }
}
