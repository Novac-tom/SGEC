<?php

namespace App\Http\Controllers;

use App\Models\CourrierEntrant;
use Barryvdh\DomPDF\Facade\Pdf;

class AccuseReceptionController extends Controller
{
    public function generer(CourrierEntrant $courrier)
    {
        $pdf = Pdf::loadView('courriers.accuse-reception', compact('courrier'))
            ->setPaper('a4', 'portrait');

        return $pdf->download('accuse-reception-' . $courrier->numero_auto . '.pdf');
    }
}