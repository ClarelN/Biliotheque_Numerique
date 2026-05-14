<?php

namespace App\Notifications;

use App\Models\Memoire;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class MemoireDeposedNotification extends Notification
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
        $etudiant = $this->memoire->etudiant->user;

        return (new MailMessage)
            ->subject('Nouveau dépôt reçu — ' . $this->memoire->titre)
            ->greeting('Bonjour,')
            ->line('Un nouveau mémoire vient d\'être déposé.')
            ->line('**Étudiant :** ' . $etudiant->prenom . ' ' . $etudiant->nom)
            ->line('**Filière :** ' . $this->memoire->filiere->nom)
            ->line('**Titre :** ' . $this->memoire->titre)
            ->action('Examiner le dossier', url('/admin/validations/' . $this->memoire->id))
            ->salutation('L\'équipe GED Académique');
    }

    public function toArray(object $notifiable): array
    {
        return [
            'type'       => 'depot',
            'memoire_id' => $this->memoire->id,
            'titre'      => $this->memoire->titre,
            'message'    => 'Nouveau dépôt : ' . $this->memoire->titre,
        ];
    }
}
