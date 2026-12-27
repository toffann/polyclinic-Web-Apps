<?php

namespace App\Http\Controllers\Dokter;

use App\Http\Controllers\Controller;
use App\Models\DaftarPoli;
use App\Models\DetailPeriksa;
use App\Models\Obat;
use App\Models\Periksa;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB; // untuk transaction
use Illuminate\Validation\ValidationException; // untuk menolak kalau stok habis

class PeriksaPasienController extends Controller
{
    public function index()
    {
        $dokterId = Auth::id();

        $daftarPasien = DaftarPoli::with(['pasien', 'jadwalPeriksa', 'periksas'])
            ->whereHas('jadwalPeriksa', function ($query) use ($dokterId) {
                $query->where('id_dokter', $dokterId);
            })
            ->orderBy('no_antrian')
            ->get();

        return view('dokter.periksa-pasien.index', compact('daftarPasien'));
    }

    public function create($id)
    {
        $obats = Obat::all();
        return view('dokter.periksa-pasien.create', compact('obats', 'id'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'obat_json' => 'required',
            'catatan' => 'nullable|string',
        ]); // biaya_periksa tidak divalidasi lagi karena sekarang dihitung di server

        $obatIds = json_decode($request->obat_json, true) ?: [];

        DB::transaction(function () use ($request, $obatIds) { // semua langkah berhasil atau batal semua (rollback)
            $obats = Obat::whereIn('id', $obatIds)->lockForUpdate()->get(); // kunci baris obat biar stok tidak dipakai bersamaan

            $habis = $obats->where('stok', '<=', 0);
            if ($habis->isNotEmpty()) { // ada obat yang stoknya habis -> batalkan & kirim pesan error ke form
                throw ValidationException::withMessages(['obat' => 'Stok obat habis: '.$habis->pluck('nama_obat')->join(', ')]);
            }

            $periksa = Periksa::create([
                'id_daftar_poli' => $request->id_daftar_poli,
                'tgl_periksa' => now(),
                'catatan' => $request->catatan,
                'biaya_periksa' => 150000 + $obats->sum('harga'), // jasa dokter + harga obat dari database, bukan dari form
            ]);

            foreach ($obats as $obat) {
                DetailPeriksa::create([
                    'id_periksa' => $periksa->id,
                    'id_obat' => $obat->id,
                ]);

                $obat->decrement('stok'); // stok berkurang 1 untuk tiap obat yang diresepkan
            }
        });

        return redirect()
            ->route('periksa-pasien.index')
            ->with('success', 'Data periksa berhasil disimpan.');
    }
}