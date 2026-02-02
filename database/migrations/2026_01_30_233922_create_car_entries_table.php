<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('car_entries', function (Blueprint $table) {
            $table->id();
            $table->string('license_plate'); // Plat nomor
            $table->string('driver_name')->nullable(); // Nama supir
            $table->enum('status', ['in', 'out'])->default('in'); // Status: masuk/keluar
            $table->timestamp('time_in'); // Waktu masuk
            $table->timestamp('time_out')->nullable(); // Waktu keluar
            $table->text('purpose')->nullable(); // Tujuan (antar barang, jemput, dll)
            $table->text('notes')->nullable(); // Catatan tambahan
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('car_entries');
    }
};