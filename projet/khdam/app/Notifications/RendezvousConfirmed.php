<?php

namespace App\Notifications;

use App\Models\Rendezvous;
use Illuminate\Notifications\Notification;
use Illuminate\Notifications\Messages\DatabaseMessage;

class RendezvousConfirmed extends Notification
{
    protected $rendezvous;

    // Passer le rendez-vous dans le constructeur
    public function __construct(Rendezvous $rendezvous)
    {
        $this->rendezvous = $rendezvous;
    }

    // Indiquer les canaux que cette notification va utiliser
    public function via($notifiable)
    {
        return ['database']; // Utilisation de la base de données pour la notification
    }

    // Définir le contenu de la notification
    public function toDatabase($notifiable)
    {
        return [
            'message' => 'Votre rendez-vous du ' . $this->rendezvous->date . ' a été confirmé.',
            'rendezvous_id' => $this->rendezvous->id,
            'status' => $this->rendezvous->status,
        ];
    }
}
