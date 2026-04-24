<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Commentaire extends Model
{
    protected $fillable = [
        'courrier_id', 'user_id', 'contenu',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function courrier()
    {
        return $this->belongsTo(CourrierEntrant::class, 'courrier_id');
    }
}