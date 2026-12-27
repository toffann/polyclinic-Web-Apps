<?php

namespace App\Http\Controllers\Pasien;

use App\Http\Controllers\Controller;
use App\Models\DaftarPoli;
use Illuminate\Support\Facades\Auth;

// controller halaman riwayat pendaftaran poli milik pasien yang login
class RiwayatPoliController extends Controller
{
    public function index()
    {
        $riwayat = DaftarPoli::where('id_pasien', Auth::id()) // hanya data pasien yang login
            ->with(['jadwalPeriksa.dokter.poli', 'periksa'])   // eager loading biar query tidak berulang (N+1)
            ->latest()                                         // urut dari yang terbaru (created_at DESC)
            ->orderByDesc('id')                                // pemecah urutan kalau waktunya sama
            ->get();

        return view('pasien.riwayat.index', compact('riwayat'));
    }

    public function show(string $id)
    {
        $daftar = DaftarPoli::where('id_pasien', Auth::id()) // data pasien lain tidak ketemu -> 404
            ->with(['jadwalPeriksa.dokter.poli', 'periksa.detailPeriksas.obat'])
            ->findOrFail($id);

        if (! $daftar->periksa) { // detail hanya untuk yang sudah diperiksa
            return redirect()
                ->route('pasien.riwayat.index')
                ->with('error', 'Pendaftaran ini belum diperiksa oleh dokter.');
        }

        return view('pasien.riwayat.show', compact('daftar'));
    }
}
