<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('armadas', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('fleet_number', 100)->unique();
            $table->string('nomor_polisi', 50)->unique();
            $table->string('tipe_kendaraan', 100);
            $table->string('merk_kendaraan', 100);
            $table->string('no_mesin', 100)->unique();
            $table->enum('status_armada', ['aktif', 'tidak aktif', 'maintenance'])->default('aktif');
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('armadas');
    }
};