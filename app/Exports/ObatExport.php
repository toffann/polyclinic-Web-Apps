<?php

namespace App\Exports;

use App\Models\Obat;
use Illuminate\Database\Eloquent\Builder; // tipe kembalian query(), wajib di Laravel Excel versi baru
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithColumnFormatting;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

// pengatur isi file Excel data obat; harga & stok tetap angka biar bisa dijumlah di Excel
class ObatExport implements FromQuery, ShouldAutoSize, WithColumnFormatting, WithHeadings, WithMapping, WithStyles
{
    private int $nomor = 0; // nomor urut baris

    // data yang di-export
    public function query(): Builder
    {
        return Obat::query()->orderBy('nama_obat');
    }

    // judul kolom, termasuk stok & harga sesuai soal
    public function headings(): array
    {
        return ['No', 'Nama Obat', 'Kemasan', 'Harga (Rp)', 'Stok'];
    }

    // isi tiap baris
    public function map($obat): array
    {
        return [
            ++$this->nomor,
            $obat->nama_obat,
            $obat->kemasan ?? '-',
            $obat->harga,
            $obat->stok,
        ];
    }

    // format tampilan angka: harga pakai pemisah ribuan (nilainya tetap angka)
    public function columnFormats(): array
    {
        return [
            'D' => '#,##0',
            'E' => '0',
        ];
    }

    // baris judul dibuat tebal
    public function styles(Worksheet $sheet): array
    {
        return [1 => ['font' => ['bold' => true]]];
    }
}
