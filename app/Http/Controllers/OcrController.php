<?php

namespace App\Http\Controllers;

use App\Models\CourrierEntrant;
use App\Jobs\ProcessOcrJob;
use App\Traits\OcrTrait;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Log;
use Symfony\Component\Process\Process;

class OcrController extends Controller
{
    use OcrTrait;

    // OCR sur un courrier existant
    public function extraire(CourrierEntrant $courrier)
    {
        if (!$courrier->fichier_pdf) {
            return back()->with('error', 'Aucun fichier PDF associé à ce courrier.');
        }

        if (!Storage::disk('public')->exists($courrier->fichier_pdf)) {
            return back()->with('error', 'Fichier PDF introuvable.');
        }

        // Lancer le traitement OCR en arrière-plan
        ProcessOcrJob::dispatch($courrier);

        return back()->with('success', 'Le traitement OCR a été lancé en arrière-plan. Le texte sera disponible dans quelques instants.');
    }

    // OCR à la volée pour remplir le formulaire
    public function analyser(Request $request)
    {
        $request->validate([
            'pdf' => 'required|file|mimes:pdf|max:10240',
        ]);

        $fichier    = $request->file('pdf');
        $cheminPdf  = $fichier->getPathname();
        $texte      = $this->extraireTexte($cheminPdf);

        if (!$texte) {
            return response()->json([
                'succes'  => false,
                'message' => 'Impossible d\'extraire le texte de ce PDF.',
            ]);
        }

        // Analyser le texte pour extraire les informations
        $expediteur         = $this->extraireExpediteur($texte);
        $objet              = $this->extraireObjet($texte);
        $provenance         = $this->extraireProvenance($texte);
        $date               = $this->extraireDate($texte);
        $num_document       = $this->extraireNumDocument($texte);
        $num_correspondance  = $this->extraireNumCorrespondance($texte);
        
        return response()->json([
            'succes'             => true,
            'texte'              => $texte,
            'expediteur'         => $expediteur,
            'objet'              => $objet,
            'provenance'         => $provenance,
            'date'               => $date,
            'num_document'       => $num_document,
            'num_correspondance' => $num_correspondance,
        ]);
    }




    // Chercher l'expéditeur dans le texte
    private function extraireExpediteur(string $texte): ?string
    {
        $patterns = [
            '/(?:de\s*:|from\s*:|expéditeur\s*:|émetteur\s*:)\s*(.+)/i',
            '/(Ministère\s+[^\n]+|Direction\s+[^\n]+|Préfecture\s+[^\n]+|Mairie\s+[^\n]+|Cabinet\s+[^\n]+)/i',
            '/(?:république\s+du\s+bénin[^\n]*\n)([^\n]+)/i',
        ];

        foreach ($patterns as $pattern) {
            if (preg_match($pattern, $texte, $matches)) {
                return trim($matches[1]);
            }
        }

        // Retourner la première ligne non vide
        $lignes = array_filter(explode("\n", $texte));
        return !empty($lignes) ? trim(reset($lignes)) : null;
    }

    // Chercher l'objet dans le texte
    private function extraireObjet(string $texte): ?string
    {
        $patterns = [
            '/(?:objet\s*:|re\s*:|référence\s*:|sujet\s*:)\s*(.+)/i',
            '/(?:object\s*:)\s*(.+)/i',
        ];

        foreach ($patterns as $pattern) {
            if (preg_match($pattern, $texte, $matches)) {
                return trim($matches[1]);
            }
        }

        return null;
    }

    // Chercher la provenance dans le texte
    private function extraireProvenance(string $texte): ?string
    {
        $villesBenin = [
            'Cotonou',
            'Porto-Novo',
            'Abomey',
            'Bohicon',
            'Parakou',
            'Natitingou',
            'Ouidah',
            'Lokossa',
            'Djougou',
            'Covè',
            'Zagnanado',
            'Zogbodomey',
            'Calavi',
        ];

        foreach ($villesBenin as $ville) {
            if (stripos($texte, $ville) !== false) {
                return $ville;
            }
        }

        return null;
    }

    // Chercher une date dans le texte
    private function extraireDate(string $texte): ?string
    {
        // 1. Pattern numérique standard (20/04/2026 ou 2026-04-20)
        $patterns = [
            '/(\d{2})[\/\-\.](\d{2})[\/\-\.](\d{4})/',
            '/(\d{4})[\/\-\.](\d{2})[\/\-\.](\d{2})/',
        ];

        foreach ($patterns as $pattern) {
            if (preg_match($pattern, $texte, $matches)) {
                if (strlen($matches[1]) === 4) {
                    return $matches[1] . '-' . $matches[2] . '-' . $matches[3];
                }
                return $matches[3] . '-' . $matches[2] . '-' . $matches[1];
            }
        }

        // 2. Pattern textuel français (ex: 20 avril 2026)
        $mois = [
            'janvier' => '01', 'février' => '02', 'mars' => '03', 'avril' => '04',
            'mai' => '05', 'juin' => '06', 'juillet' => '07', 'août' => '08',
            'septembre' => '09', 'octobre' => '10', 'novembre' => '11', 'décembre' => '12'
        ];

        $moisPattern = implode('|', array_keys($mois));
        // Pattern avec "le" ou sans (ex: le 20 avril 2026 ou 20 avril 2026)
        if (preg_match('/(?:le\s+)?(\d{1,2})\s+(' . $moisPattern . ')\s+(\d{4})/i', $texte, $matches)) {
            $jour = str_pad($matches[1], 2, '0', STR_PAD_LEFT);
            $m = $mois[strtolower($matches[2])];
            $annee = $matches[3];
            return "$annee-$m-$jour";
        }

        return null;
    }

    // Chercher le numéro marqué sur le document (Format complet ex: N° 45 / MB / SG / SA)
    private function extraireNumDocument(string $texte): ?string
    {
        if (preg_match('/((?:n°|numéro|réf\.?)\s*(?:[^\n]*:)?\s*[0-9A-Z\s\/\-\.]+)/i', $texte, $matches)) {
            return trim($matches[1]);
        }
        return null;
    }

    // Chercher le numéro de correspondance (Format complet)
    private function extraireNumCorrespondance(string $texte): ?string
    {
        if (preg_match('/(correspondance\s*n°\s*[0-9A-Z\s\/\-\.]+)/i', $texte, $matches)) {
            return trim($matches[1]);
        }
        return null;
    }
}
