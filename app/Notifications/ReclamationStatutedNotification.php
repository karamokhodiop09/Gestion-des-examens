<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use App\Models\Reclamation;

class ReclamationStatutedNotification extends Notification
{
    use Queueable;

    protected $reclamation;

    public function __construct(Reclamation $reclamation)
    {
        $this->reclamation = $reclamation;
    }

    public function via($notifiable): array
    {
        return ['mail']; // Envoi exclusif par courriel
    }

    public function toMail($notifiable): MailMessage
    {
        $examen = $this->reclamation->exam;
        
        // Personnalisation du design selon le verdict du professeur
        $statusTexte = $this->reclamation->status === 'traite' ? 'APPROUVÉE / VALIDÉE' : 'REJETÉE';
        $couleurBadge = $this->reclamation->status === 'traite' ? '🟢' : '❌';

        return (new MailMessage)
            ->subject($couleurBadge . ' Décision concernant votre réclamation de note - ISI EXAMS')
            ->greeting('Bonjour ' . $notifiable->prenom . ',')
            ->line('Le professeur a rendu son verdict concernant votre contestation de note.')
            ->line('**Épreuve concernée :** ' . $examen->titre)
            ->line('**Statut final de la demande :** ' . $statusTexte)
            ->line('**Remarque / Justification de l\'enseignant :**')
            ->line('"' . $this->reclamation->reponse_professeur . '"')
            ->action('Consulter mon espace réclamations', url('/reclamations'))
            ->line('Pour toute question complémentaire, veuillez vous rapprocher de votre enseignant.');
    }
}
