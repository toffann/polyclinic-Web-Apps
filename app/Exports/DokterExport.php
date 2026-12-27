<?php

namespace App\Exports;

use App\Models\User;
use Illuminate\Database\Eloquent\Builder; // tipe kembalian query(), wajib di Laravel Excel versi baru
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithCustomValueBinder;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Cell\StringValueBinder;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

// pengatur isi file Excel data dokter; StringValueBinder bikin semua sel jadi teks (No. KTP 16 digit tidak jadi 3.37E+15)
class DokterExport extends StringValueBinder implements FromQuery, ShouldAutoSize, WithCustomValueBinder, WithHeadings, WithMapping, WithStyles
{
    private int $nomor = 0; // nomor urut baris

    // data yang di-export
    public function query(): Builder
    {
        return User::where('role', 'dokter')->with('poli')->orderBy('nama');
    }

    // judul kolom di baris pertama
    public function headings(): array
    {
        return ['No', 'Nama Dokter', 'Email', 'No. KTP', 'No. HP', 'Alamat', 'Poli'];
    }

    // isi tiap baris (kolom password dll tidak ikut)
    public function map($dokter): array
    {
        return [
            ++$this->nomor,
            $dokter->nama,
            $dokter->email,
            $dokter->no_ktp,
            $dokter->no_hp,
            $dokter->alamat,
            $dokter->poli->nama_poli ?? '-',
        ];
    }

    // baris judul dibuat tebal
    public function styles(Worksheet $sheet): array
    {
        return [1 => ['font' => ['bold' => true]]];
    }
}
