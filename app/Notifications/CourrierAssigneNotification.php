<?php

namespace App\Notifications;

use App\Models\CourrierEntrant;
use Illuminate\Notifications\Notification;
use Illuminate\Notifications\Messages\MailMessage;

class CourrierAssigneNotification extends Notification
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
        return (new MailMessage)
            ->subject('Nouveau courrier assigné — ' . $this->courrier->numero_auto)
            ->greeting('Bonjour ' . $notifiable->prenom . ',')
            ->line('Un nouveau courrier vous a été assigné.')
            ->line('**Numéro :** ' . $this->courrier->numero_auto)
            ->line('**Expéditeur :** ' . $this->courrier->expediteur)
            ->line('**Objet :** ' . $this->courrier->objet)
            ->line('**Date de réception :** ' . $this->courrier->date_reception->format('d/m/Y'))
            ->action('Voir le courrier', url('/courriers/' . $this->courrier->id))
            ->line('Merci de traiter ce courrier dans les meilleurs délais.')
            ->salutation('Préfecture d\'Abomey — Gestion des Courriers');
    }
}