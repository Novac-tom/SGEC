<?php

namespace App\Jobs;

use App\Models\CourrierEntrant;
use App\Traits\OcrTrait;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Log;

class ProcessOcrJob implements ShouldQueue
{
    use Queueable, OcrTrait;

    protected $courrier;

    /**
     * Create a new job instance.
     */
    public function __construct(CourrierEntrant $courrier)
    {
        $this->courrier = $courrier;
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        Log::info("Début du traitement OCR pour le courrier : " . $this->courrier->numero_auto);

        if (!$this->courrier->fichier_pdf) {
            Log::warning("Aucun fichier PDF pour le courrier : " . $this->courrier->numero_auto);
            return;
        }

        $cheminPdf = Storage::disk('public')->path($this->courrier->fichier_pdf);
        
        if (!file_exists($cheminPdf)) {
            Log::error("Fichier PDF introuvable sur le disque : " . $cheminPdf);
            return;
        }

        $texte = $this->extraireTexte($cheminPdf);

        if ($texte) {
            $this->courrier->update([
                'texte_ocr' => $texte
            ]);
            Log::info("OCR terminé avec succès pour le courrier : " . $this->courrier->numero_auto);
        } else {
            Log::warning("L'extraction OCR n'a renvoyé aucun texte pour le courrier : " . $this->courrier->numero_auto);
        }
    }
}
