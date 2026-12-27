{{-- halaman daftar riwayat pendaftaran poli pasien --}}
<x-layouts.app title="Riwayat Pendaftaran Poli">

    {{-- Header --}}
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 mb-6">
        <div>
            <h2 class="text-2xl font-bold text-slate-800">Riwayat Pendaftaran Poli</h2>
            <p class="text-sm text-slate-500">Semua pendaftaran Anda, dari yang terbaru.</p>
        </div>

        <a href="{{ route('pasien.daftar') }}"
            class="inline-flex items-center gap-2 px-5 py-2.5 bg-primary hover:bg-primary/90 text-white text-sm font-semibold rounded-xl transition">
            <i class="fas fa-plus text-xs"></i>
            Daftar Poli
        </a>
    </div>

    <div class="card bg-base-100 shadow-md rounded-2xl border">
        <div class="card-body p-0">
            <div class="overflow-x-auto">
                <table class="table w-full">
                    <thead class="bg-slate-100 text-slate-500 text-xs uppercase tracking-wider">
                        <tr>
                            <th class="px-6 py-4">No</th>
                            <th class="px-6 py-4">Poli</th>
                            <th class="px-6 py-4">Dokter</th>
                            <th class="px-6 py-4">Tanggal Jadwal</th>
                            <th class="px-6 py-4 text-center">No. Antrian</th>
                            <th class="px-6 py-4">Status</th>
                            <th class="px-6 py-4 text-right">Aksi</th>
                        </tr>
                    </thead>

                    <tbody class="text-sm text-slate-700">
                        {{-- @forelse = @foreach + pesan kalau datanya kosong --}}
                        @forelse ($riwayat as $daftar)
                        @php
                            $jadwal = $daftar->jadwalPeriksa;
                            $sudahDiperiksa = $daftar->periksa !== null; // ada data periksa = sudah diperiksa
                        @endphp
                        <tr class="border-t border-slate-100 hover:bg-slate-50 transition">
                            <td class="px-6 py-4 text-slate-500">{{ $loop->iteration }}</td>

                            <td class="px-6 py-4 font-semibold text-slate-800">
                                {{ $jadwal->dokter->poli->nama_poli ?? '-' }}
                            </td>

                            <td class="px-6 py-4">{{ $jadwal->dokter->nama ?? '-' }}</td>

                            <td class="px-6 py-4">
                                {{-- tanggal_jadwal dari accessor di model DaftarPoli --}}
                                <div class="font-medium text-slate-800">
                                    {{ $jadwal->hari }}, {{ $daftar->tanggal_jadwal?->locale('id')->translatedFormat('d F Y') }}
                                </div>
                                <div class="text-xs text-slate-500">
                                    {{ substr($jadwal->jam_mulai, 0, 5) }} – {{ substr($jadwal->jam_selesai, 0, 5) }}
                                </div>
                            </td>

                            <td class="px-6 py-4 text-center">
                                <span class="inline-flex items-center justify-center min-w-9 h-9 px-2 rounded-lg bg-indigo-50 text-indigo-700 font-bold">
                                    {{ $daftar->no_antrian }}
                                </span>
                            </td>

                            <td class="px-6 py-4">
                                @if ($sudahDiperiksa)
                                <span class="badge bg-green-100 text-green-700 border-green-200 font-semibold whitespace-nowrap">Sudah Diperiksa</span>
                                @else
                                <span class="badge bg-amber-100 text-amber-700 border-amber-200 font-semibold whitespace-nowrap">Menunggu</span>
                                @endif
                            </td>

                            <td class="px-6 py-4 text-right">
                                {{-- tombol detail cuma muncul kalau sudah diperiksa --}}
                                @if ($sudahDiperiksa)
                                <a href="{{ route('pasien.riwayat.show', $daftar->id) }}"
                                    class="inline-flex items-center gap-1 px-4 py-2 bg-primary hover:bg-primary/90 text-white text-xs font-semibold rounded-lg transition">
                                    <i class="fas fa-eye text-xs"></i>
                                    Detail
                                </a>
                                @else
                                <span class="text-xs text-slate-400">—</span>
                                @endif
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="7" class="text-center py-14 text-slate-400">
                                <i class="fas fa-inbox text-3xl mb-3 block"></i>
                                Anda belum pernah mendaftar poli.
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

</x-layouts.app>
