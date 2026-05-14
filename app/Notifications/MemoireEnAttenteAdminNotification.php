<?php

namespace App\Notifications;

use App\Models\ConformiteRapport;
use App\Models\Memoire;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class MemoireEnAttenteAdminNotification extends Notification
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
        $details   = $this->rapport->details ?? [];
        $pointsForts  = [];
        $pointsFaibles = [];

        foreach ($details as $critere => $info) {
            if (($info['statut'] ?? '') === 'ok') {
                $pointsForts[] = $critere;
            } else {
                $pointsFaibles[] = $critere;
            }
        }

        $mail = (new MailMessage)
            ->subject('Dossier à examiner — score ' . $this->rapport->score_total . '/100')
            ->greeting('Bonjour,')
            ->line('Un mémoire nécessite votre examen manuel.')
            ->line('**Titre :** ' . $this->memoire->titre)
            ->line('**Score de conformité :** ' . $this->rapport->score_total . '/100');

        if (!empty($pointsForts)) {
            $mail->line('**Points conformes :** ' . implode(', ', $pointsForts));
        }
        if (!empty($pointsFaibles)) {
            $mail->line('**Points à vérifier :** ' . implode(', ', $pointsFaibles));
        }

        return $mail
            ->action('Examiner le dossier', url('/admin/validations/' . $this->memoire->id))
            ->salutation('L\'équipe GED Académique');
    }

    public function toArray(object $notifiable): array
    {
        return [
            'type'       => 'en_attente_admin',
            'memoire_id' => $this->memoire->id,
            'score'      => $this->rapport->score_total,
            'message'    => 'Dossier à examiner : ' . $this->memoire->titre . ' (score : ' . $this->rapport->score_total . '/100).',
        ];
    }
}
