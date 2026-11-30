<?php

namespace App\Exports;

use App\Models\Ekskul;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class EskulExport implements FromCollection, WithHeadings, WithMapping
{
    private int $no = 0;

    public function collection(): Collection
    {
        return Ekskul::select('nama_ekskul', 'pembina', 'deskripsi', 'hari')->get();
    }

    public function headings(): array
    {
        return [
            'No',
            'Nama Ekskul',
            'Pembina',
            'Deskripsi',
            'Hari'
        ];
    }

    public function map(mixed $row): array
    {
        $this->no++;

        return [
            $this->no,
            $row->nama_ekskul,
            $row->pembina,
            $row->deskripsi,
            $row->hari
        ];
    }
}
