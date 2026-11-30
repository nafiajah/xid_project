<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Ekskul;
use Barryvdh\DomPDF\Facade\Pdf;

class PDFeskulController extends Controller

{
    public function generatePDF()
    {
        $ekskul = Ekskul::all();
        $pdf = Pdf::loadView('pdfdataeskul', compact('ekskul'));
        return $pdf->download('ekskul.pdf');
    }
}
