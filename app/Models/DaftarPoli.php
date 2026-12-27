<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute; // dipakai accessor tanggal_jadwal
use Illuminate\Database\Eloquent\Model;

class DaftarPoli extends Model
{
    protected $table = 'daftar_poli';

    protected $fillable = [
        'id_pasien',
        'id_jadwal',
        'keluhan',
        'no_antrian'
    ];

    public function pasien()
    {
        return $this->belongsTo(User::class, 'id_pasien');
    }

    public function jadwalPeriksa()
    {
        return $this->belongsTo(JadwalPeriksa::class, 'id_jadwal');
    }

    public function periksas()
    {
        return $this->hasMany(Periksa::class, 'id_daftar_poli');
    }

    // 1 pendaftaran cuma diperiksa 1x -> dipakai buat status & detail di riwayat pasien
    public function periksa()
    {
        return $this->hasOne(Periksa::class, 'id_daftar_poli');
    }

    // tanggal jadwal = hari jadwal terdekat sejak tanggal daftar (tabel jadwal cuma simpan nama hari)
    protected function tanggalJadwal(): Attribute
    {
        return Attribute::get(function () {
            $hariKe = ['Minggu' => 0, 'Senin' => 1, 'Selasa' => 2, 'Rabu' => 3, 'Kamis' => 4, 'Jumat' => 5, 'Sabtu' => 6];
            $hari = $this->jadwalPeriksa?->hari;

            if (! $hari || ! $this->created_at) {
                return null; // jaga-jaga kalau jadwal tidak ditemukan
            }

            $tanggalDaftar = $this->created_at->copy()->startOfDay();

            // kalau hari daftar = hari jadwal pakai hari itu, kalau bukan cari hari jadwal berikutnya
            return $tanggalDaftar->dayOfWeek === $hariKe[$hari]
                ? $tanggalDaftar
                : $tanggalDaftar->next($hariKe[$hari]);
        });
    }
}