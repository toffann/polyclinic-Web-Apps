{{-- halaman detail hasil pemeriksaan: catatan dokter, daftar obat, total biaya --}}
<x-layouts.app title="Detail Pemeriksaan">

    @php
        $jadwal = $daftar->jadwalPeriksa;
        $periksa = $daftar->periksa;
    @endphp

    {{-- Header --}}
    <div class="flex items-center gap-3 mb-6">
        <a href="{{ route('pasien.riwayat.index') }}"
            class="inline-flex items-center justify-center w-9 h-9 rounded-lg bg-slate-100 text-slate-500 hover:bg-slate-200 transition">
            <i class="fas fa-arrow-left text-sm"></i>
        </a>
        <h2 class="text-2xl font-bold text-slate-800">Detail Pemeriksaan</h2>
    </div>

    <div class="flex flex-col gap-5">

        {{-- Informasi Pendaftaran --}}
        <div class="card bg-base-100 shadow-sm rounded-2xl border border-slate-200">
            <div class="px-6 py-4 border-b border-slate-200">
                <h3 class="font-bold text-slate-800">Informasi Pendaftaran</h3>
            </div>
            <div class="px-6 py-5 grid grid-cols-1 sm:grid-cols-2 gap-x-8 gap-y-3 text-sm">
                <div class="flex gap-2">
                    <span class="w-36 shrink-0 text-slate-500">Poli</span>
                    <span class="font-semibold text-slate-800">{{ $jadwal->dokter->poli->nama_poli ?? '-' }}</span>
                </div>
                <div class="flex gap-2">
                    <span class="w-36 shrink-0 text-slate-500">Dokter</span>
                    <span class="text-slate-800">{{ $jadwal->dokter->nama ?? '-' }}</span>
                </div>
                <div class="flex gap-2">
                    <span class="w-36 shrink-0 text-slate-500">Tanggal Jadwal</span>
                    <span class="text-slate-800">
                        {{ $jadwal->hari }}, {{ $daftar->tanggal_jadwal?->locale('id')->translatedFormat('d F Y') }}
                        ({{ substr($jadwal->jam_mulai, 0, 5) }} – {{ substr($jadwal->jam_selesai, 0, 5) }})
                    </span>
                </div>
                <div class="flex gap-2">
                    <span class="w-36 shrink-0 text-slate-500">No. Antrian</span>
                    <span class="text-slate-800">{{ $daftar->no_antrian }}</span>
                </div>
                <div class="flex gap-2">
                    <span class="w-36 shrink-0 text-slate-500">Tanggal Periksa</span>
                    {{-- bisa diformat karena tgl_periksa di-cast datetime di model Periksa --}}
                    <span class="text-slate-800">{{ $periksa->tgl_periksa->locale('id')->translatedFormat('d F Y, H:i') }}</span>
                </div>
                <div class="flex gap-2">
                    <span class="w-36 shrink-0 text-slate-500">Keluhan</span>
                    <span class="text-slate-800">{{ $daftar->keluhan ?: '-' }}</span>
                </div>
            </div>
        </div>

        {{-- Catatan Dokter --}}
        <div class="card bg-base-100 shadow-sm rounded-2xl border border-slate-200">
            <div class="px-6 py-4 border-b border-slate-200">
                <h3 class="font-bold text-slate-800">Catatan Dokter</h3>
            </div>
            <p class="px-6 py-5 text-sm text-slate-700 whitespace-pre-line">{{ $periksa->catatan ?: 'Tidak ada catatan.' }}</p>
        </div>

        {{-- Daftar Obat --}}
        <div class="card bg-base-100 shadow-sm rounded-2xl border border-slate-200">
            <div class="px-6 py-4 border-b border-slate-200">
                <h3 class="font-bold text-slate-800">Daftar Obat</h3>
            </div>
            @if ($periksa->detailPeriksas->isNotEmpty())
            <div class="overflow-x-auto">
                <table class="table w-full">
                    <thead class="bg-slate-100 text-slate-500 text-xs uppercase tracking-wider">
                        <tr>
                            <th class="px-6 py-3">No</th>
                            <th class="px-6 py-3">Nama Obat</th>
                            <th class="px-6 py-3">Kemasan</th>
                            <th class="px-6 py-3 text-right">Harga</th>
                        </tr>
                    </thead>
                    <tbody class="text-sm">
                        {{-- obat diambil dari tabel detail_periksa (resep) --}}
                        @foreach ($periksa->detailPeriksas as $detail)
                        <tr class="border-t border-slate-100">
                            <td class="px-6 py-3 text-slate-500">{{ $loop->iteration }}</td>
                            <td class="px-6 py-3 font-semibold text-slate-800">{{ $detail->obat->nama_obat }}</td>
                            <td class="px-6 py-3">{{ $detail->obat->kemasan ?? '-' }}</td>
                            <td class="px-6 py-3 text-right">Rp {{ number_format($detail->obat->harga, 0, ',', '.') }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            @else
            <p class="px-6 py-5 text-sm text-slate-500">Tidak ada obat yang diresepkan.</p>
            @endif
        </div>

        {{-- Total Biaya --}}
        <div class="card bg-base-100 shadow-sm rounded-2xl border border-slate-200">
            <div class="px-6 py-5 flex items-center justify-between gap-2">
                <h3 class="font-bold text-slate-700">Total Biaya</h3>
                {{-- pakai biaya yang tersimpan saat diperiksa (jasa dokter + obat), bukan dihitung ulang --}}
                <span class="text-2xl font-bold text-primary">
                    Rp {{ number_format($periksa->biaya_periksa, 0, ',', '.') }}
                </span>
            </div>
        </div>

    </div>

</x-layouts.app>
