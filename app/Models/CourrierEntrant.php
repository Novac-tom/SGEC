<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class CourrierEntrant extends Model
{
    use HasFactory;

    protected $table = 'courriers_entrants';

    protected $fillable = [
        'num_ordre', 'numero_auto', 'date_reception', 'num_document',
        'num_correspondance', 'date_correspondance', 'expediteur', 'provenance',
        'objet', 'type', 'statut', 'fichier_pdf', 'commentaire',
        'assigned_to', 'created_by', 'signature', 'signe_par', 'signe_le',
        'texte_ocr', 'num_reponse', 'date_reponse',
        'mode_reception', 'date_document', 'service_destinataire', 'priorite',
        'instruction', 'delai_reponse', 'workflow_status',
    ];

    protected $casts = [
        'date_reception'      => 'date',
        'date_document'       => 'date',
        'date_correspondance' => 'date',
        'date_reponse'        => 'date',
        'delai_reponse'       => 'date',
        'signe_le'            => 'datetime',
    ];

    // Relations
    public function assignedTo()
    {
        return $this->belongsTo(User::class, 'assigned_to');
    }

    public function createdBy()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function suivis()
    {
        return $this->hasMany(Suivi::class, 'courrier_id');
    }

    public function notifications()
    {
        return $this->hasMany(Notification::class, 'courrier_id');
    }

    // Générer numéro automatique : ENT-2026-001
    public static function genererNumero(): string
    {
        $annee = date('Y');
        $dernier = self::whereYear('date_reception', $annee)->max('num_ordre') ?? 0;
        $suivant = $dernier + 1;
        return "ENT-" . $annee . "-" . str_pad($suivant, 3, '0', STR_PAD_LEFT);
    }

    // Récupérer le numéro d'ordre depuis le numéro auto
    public static function extraireOrdre(string $numero_auto): int
    {
        $parts = explode('-', $numero_auto);
        return (int) end($parts);
    }


    // Label statut
    public function getStatutLabelAttribute(): string
    {
        return match($this->statut) {
            'recu'      => 'Reçu',
            'en_cours'  => 'En cours',
            'traite'    => 'Traité',
            'en_retard' => 'En retard',
            default     => $this->statut,
        };
    }

    // Classe CSS du statut
    public function getStatutClassAttribute(): string
    {
        return match($this->statut) {
            'recu'      => 'badge-recu',
            'en_cours'  => 'badge-cours',
            'traite'    => 'badge-traite',
            'en_retard' => 'badge-retard',
            default     => 'badge-secondary',
        };
    }

    public function commentaires()
    {
        return $this->hasMany(Commentaire::class, 'courrier_id');
    }

    public function signePar()
{
    return $this->belongsTo(User::class, 'signe_par');
}
}

