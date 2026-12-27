{{-- komponen tombol Excel & PDF, dipakai di halaman dokter, pasien, obat: <x-export-buttons :excel="..." :pdf="..." /> --}}
@props(['excel', 'pdf'])

<div class="flex gap-2">
    <a href="{{ $excel }}"
        class="inline-flex items-center gap-2 px-4 py-2.5 bg-emerald-600 hover:bg-emerald-700 text-white text-sm font-semibold rounded-xl transition">
        <i class="fas fa-file-excel"></i>
        Excel
    </a>
    <a href="{{ $pdf }}"
        class="inline-flex items-center gap-2 px-4 py-2.5 bg-rose-600 hover:bg-rose-700 text-white text-sm font-semibold rounded-xl transition">
        <i class="fas fa-file-pdf"></i>
        PDF
    </a>
</div>
