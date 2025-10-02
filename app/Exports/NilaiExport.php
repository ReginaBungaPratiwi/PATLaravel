<?php

namespace App\Exports;

use App\Models\Nilai;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class NilaiExport implements FromCollection, WithHeadings, WithMapping
{
    protected $data;

    public function __construct($data)
    {
        $this->data = $data;
    }

    public function collection()
    {
        return $this->data;
    }

    public function headings(): array
    {
        return [
            'Kode Nilai',
            'Nama Guru',
            'Nama Murid',
            'Mata Pelajaran',
            'Nilai',
            'Predikat',
            'Semester',
        ];
    }

    public function map($nilai): array
    {
        return [
            $nilai->kode_nilai ?? '-',
            $nilai->guru->nama ?? '-',
            $nilai->murid->nama ?? '-',
            $nilai->mataPelajaran->mata_pelajaran ?? '-',
            $nilai->nilai ?? '-',
            $nilai->predikat ?? '-',
            $nilai->semester ?? '-',
        ];
    }
}