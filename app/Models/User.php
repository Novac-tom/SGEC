<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use Notifiable;

    protected $fillable = [
        'nom', 'prenom', 'name', 'email', 'password', 'role', 'service', 'actif',
    ];

    protected $hidden = ['password', 'remember_token'];

    protected $casts = ['actif' => 'boolean'];

    // Nom complet
    public function getNomCompletAttribute(): string
    {
        return $this->prenom . ' ' . $this->nom;
    }

    // Relations
    public function courriersAssignes()
    {
        return $this->hasMany(CourrierEntrant::class, 'assigned_to');
    }

    public function courriersCreees()
    {
        return $this->hasMany(CourrierEntrant::class, 'created_by');
    }

    public function notifications_courriers()
    {
        return $this->hasMany(Notification::class);
    }

    public function auditLogs()
    {
        return $this->hasMany(Audit_Log::class);
    }

    // Helpers rôles
    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    public function isSuperviseur(): bool
    {
        return in_array($this->role, ['admin', 'superviseur']);
    }

    // Liste des services officiels
    public static function getServices(): array
    {
        return [
            'SAG'      => 'Service des Affaires Générales',
            'SAF'      => 'Service des Affaires Financières',
            'SPAT'     => 'Service de la Planification et de l\'Aménagement du Territoire',
            'STCCD'    => 'Service de la Tutelle, du Contentieux et de la Coopération Décentralisée',
            'ST'       => 'Service des Transmissions',
            'SCAD'     => 'Service de la Communication, des Archives et de la Documentation',
            'SRH'      => 'Service des Ressources Humaines',
            'SI'       => 'Service de l\'Informatique',
            'SA'       => 'Secrétariat Administratif',
            'SGD'      => 'Secrétaire Général de Département',
            'SP'       => 'Secrétariat Particulier',
            'COMP/MAT' => 'Service de la Comptabilité des Matières',
        ];
    }
}