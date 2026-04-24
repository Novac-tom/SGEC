<?php

namespace App\Traits;

use Illuminate\Support\Facades\Log;
use Symfony\Component\Process\Process;
use Smalot\PdfParser\Parser;

trait OcrTrait
{
    /**
     * Extraire le texte d'un PDF.
     * Tente d'abord l'extraction numérique, puis le fallback OCR (Tesseract).
     */
    public function extraireTexte(string $cheminPdf): ?string
    {
        try {
            Log::info("Début de l'extraction pour : " . basename($cheminPdf));

            // Tentative 1 : Extraction numérique (Digital PDF)
            // Idéal pour les fichiers comme "Questionnaire.pdf"
            $parser = new Parser();
            $pdf    = $parser->parseFile($cheminPdf);
            $texte  = $pdf->getText();

            if (!empty(trim($texte))) {
                Log::info("Succès : Texte extrait numériquement.");
                return $texte;
            }

            // Tentative 2 : OCR avec Tesseract (Scanned PDF)
            Log::info("PDF numérique vide. Tentative OCR avec Tesseract...");
            $texte = $this->runTesseract($cheminPdf);

            return empty($texte) ? null : $texte;
        } catch (\Exception $e) {
            Log::error("Erreur d'extraction : " . $e->getMessage());
            return null;
        }
    }

    /**
     * Exécuter Tesseract OCR
     */
    private function runTesseract(string $cheminPdf): string
    {
        // On vérifie si tesseract est installé avant de lancer
        $process = new Process(['tesseract', $cheminPdf, 'stdout', '-l', 'fra+eng']);
        $process->run();

        if ($process->isSuccessful()) {
            return trim($process->getOutput());
        }

        Log::warning("Tesseract n'est pas installé ou a échoué. Extraction impossible pour un scan.");
        return '';
    }
}
