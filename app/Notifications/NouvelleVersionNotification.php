<?php

namespace App\Notifications;

use App\Models\Memoire;
use App\Models\Version;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class NouvelleVersionNotification extends Notification
{
    use Queueable;

    public function __construct(
        public Memoire $memoire,
        public Version $version
    ) {
    }

    public function via(object $notifiable): array
    {
        return ['mail', 'database'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject('Nouvelle version déposée — ' . $this->memoire->titre)
            ->greeting('Bonjour,')
            ->line('Une nouvelle version du mémoire suivant vient d\'être déposée.')
            ->line('**Titre :** ' . $this->memoire->titre)
            ->line('**Version n° :** ' . $this->version->numero)
            ->line('**Commentaire :** ' . ($this->version->commentaire ?? 'Aucun commentaire'))
            ->action('Examiner la nouvelle version', url('/admin/validations/' . $this->memoire->id))
            ->salutation('L\'équipe GED Académique');
    }

    public function toArray(object $notifiable): array
    {
        return [
            'type'           => 'nouvelle_version',
            'memoire_id'     => $this->memoire->id,
            'numero_version' => $this->version->numero,
            'message'        => 'Nouvelle version (v' . $this->version->numero . ') déposée pour : ' . $this->memoire->titre,
        ];
    }
}
