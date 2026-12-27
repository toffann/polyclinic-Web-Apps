<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

// migration baru (bukan edit migration lama) biar cukup php artisan migrate tanpa hapus data
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('obat', function (Blueprint $table) {
            $table->unsignedInteger('stok')->default(0)->after('harga'); // stok tidak boleh minus, data lama otomatis 0
        });
    }

    public function down(): void
    {
        Schema::table('obat', function (Blueprint $table) {
            $table->dropColumn('stok'); // dipakai saat migrate:rollback
        });
    }
};
