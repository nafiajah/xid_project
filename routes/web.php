<?php

use App\Http\Controllers\EkskulController;
use App\Http\Controllers\PDFeskulController;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\EskulExport;

// 1. Route halaman utama / list ekskul
Route::get('/listekskul', [EkskulController::class, 'index'])->name('listekskul');

// 2. Route statis lainnya (create, store)
Route::get('/ekskul/create', [EkskulController::class, 'create'])->name('ekskul.create');
Route::post('/ekskul', [EkskulController::class, 'store'])->name('ekskul.store');

// === PINDAHKAN ROUTE PDF KE SINI (DI ATAS {id}) ===
// 5. Route untuk generate PDF
Route::get('/ekskul/pdf', [PDFeskulController::class, 'generatePDF'])->name('ekskul.pdf');

// 3. Route DETAIL / SHOW (Diletakkan di bawah route khusus seperti pdf & create)
Route::get('/ekskul/{id}', [EkskulController::class, 'show'])->name('ekskul.show');

// 4. Route edit, update, destroy
Route::get('/ekskul/{id}/edit', [EkskulController::class, 'edit'])->name('ekskul.edit');
Route::put('/ekskul/{id}', [EkskulController::class, 'update'])->name('ekskul.update');
Route::delete('/ekskul/{id}', [EkskulController::class, 'destroy'])->name('ekskul.destroy');

// 6. Route untuk export ke Excel
Route::get('eskulexcel', function () {
    return Excel::download(new EskulExport(), 'ekskul.xlsx');
})->name('ekskul.excel');
