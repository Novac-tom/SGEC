<?php

namespace App\Console\Commands;

use App\Models\CourrierEntrant;
use App\Notifications\CourrierRetardNotification;
use Illuminate\Console\Command;

class VerifierCourriersRetard extends Command
{
    protected $signature   = 'courriers:verifier-retard';
    protected $description = 'Vérifie les courriers en retard et envoie des alertes';

    public function handle(): void
    {
        // Courriers reçus ou en cours depuis plus de 3 jours
        $courriersRetard = CourrierEntrant::whereIn('statut', ['recu', 'en_cours'])
            ->where('date_reception', '<=', now()->subDays(3))
            ->with('assignedTo')
            ->get();

        $count = 0;

        foreach ($courriersRetard as $courrier) {
            // Mettre le statut en retard
            $courrier->update(['statut' => 'en_retard']);

            // Envoyer notification email à l'agent assigné
            if ($courrier->assignedTo) {
                $courrier->assignedTo->notify(
                    new CourrierRetardNotification($courrier)
                );
            }

            $count++;
        }

        $this->info($count . ' courrier(s) marqués en retard et notifiés.');
    }
}