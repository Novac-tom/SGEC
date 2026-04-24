<?php

namespace App\Notifications;

use App\Models\CourrierEntrant;
use Illuminate\Notifications\Notification;
use Illuminate\Notifications\Messages\MailMessage;

class CourrierRetardNotification extends Notification
{
    protected CourrierEntrant $courrier;

    public function __construct(CourrierEntrant $courrier)
    {
        $this->courrier = $courrier;
    }

    public function via($notifiable): array
    {
        return ['mail'];
    }

    public function toMail($notifiable): MailMessage
    {
        $joursRetard = $this->courrier->date_reception->diffInDays(now());

        return (new MailMessage)
            ->subject('⚠️ Courrier en retard — ' . $this->courrier->numero_auto)
            ->greeting('Bonjour ' . $notifiable->prenom . ',')
            ->line('Un courrier assigné dépasse le délai de traitement.')
            ->line('**Numéro :** ' . $this->courrier->numero_auto)
            ->line('**Expéditeur :** ' . $this->courrier->expediteur)
            ->line('**Objet :** ' . $this->courrier->objet)
            ->line('**Reçu le :** ' . $this->courrier->date_reception->format('d/m/Y'))
            ->line('**Jours de retard :** ' . $joursRetard . ' jours')
            ->action('Traiter ce courrier', url('/courriers/' . $this->courrier->id))
            ->line('Merci de traiter ce courrier urgement.')
            ->salutation('Préfecture d\'Abomey — Gestion des Courriers');
    }
}