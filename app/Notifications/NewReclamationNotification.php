<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use App\Models\Reclamation;

class NewReclamationNotification extends Notification
{
    use Queueable;

    protected $reclamation;

    public function __construct(Reclamation $reclamation)
    {
        $this->reclamation = $reclamation;
    }

    public function via($notifiable): array
    {
        return ['mail']; // Envoi par email uniquement
    }

    public function toMail($notifiable): MailMessage
    {
        $etudiant = $this->reclamation->etudiant;
        $examen = $this->reclamation->exam;

        return (new MailMessage)
            ->subject('⚠️ Nouvelle réclamation de note - ISI EXAMS')
            ->greeting('Bonjour ' . $notifiable->prenom . ',')
            ->line('L\'étudiant ' . strtoupper($etudiant->name) . ' ' . $etudiant->prenom . ' vient de déposer un litige concernant sa note.')
            ->line('**Épreuve :** ' . $examen->titre)
            ->line('**Message de l\'étudiant :** "' . $this->reclamation->message . '"')
            ->action('Traiter la réclamation', url('/reclamations'))
            ->line('Merci d\'examiner cette demande dans les plus brefs délais.');
    }
}
