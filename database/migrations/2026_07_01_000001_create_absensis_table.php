<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('absensis', function (Blueprint $table) {
            $table->id();
            $table->string('Id_Pegawai', 20);
            $table->enum('tipe', ['masuk', 'pulang']);
            $table->timestamp('waktu')->useCurrent();
            $table->string('foto_path')->nullable();
            $table->decimal('latitude', 10, 7);
            $table->decimal('longitude', 10, 7);
            $table->text('keterangan')->nullable();
            $table->timestamps();

            $table->foreign('Id_Pegawai')
                  ->references('Id_Pegawai')
                  ->on('pegawais')
                  ->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('absensis');
    }
};
