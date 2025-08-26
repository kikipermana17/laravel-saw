<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('lokasi_absens', function (Blueprint $table) {
            $table->id();
            $table->string('nama');                                   // Nama lokasi, misal "Kantor Pusat"
            $table->text('deskripsi')->nullable();
            $table->decimal('latitude', 10, 7);                       // -90 s/d +90, presisi ~1.1cm
            $table->decimal('longitude', 10, 7);                      // -180 s/d +180
            $table->unsignedInteger('radius_meter')->default(50);    // Radius geofence
            $table->boolean('aktif')->default(true);                  // Hanya lokasi aktif yang dipakai validasi
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('lokasi_absens');
    }
};
