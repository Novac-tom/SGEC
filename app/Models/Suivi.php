<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Suivi extends Model
{
    protected $fillable = [
        'courrier_id', 'type_changement', 'ancienne_valeur', 'nouvelle_valeur', 'ancien_statut', 'nouveau_statut', 'commentaire', 'user_id',
    ];

    public function courrier()
    {
        return $this->belongsTo(CourrierEntrant::class, 'courrier_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}