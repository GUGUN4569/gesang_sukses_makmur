<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('machine_reports', function (Blueprint $table) {
            $table->id();
            $table->string('report_code', 30)->unique();
            $table->string('id_pegawai', 20);
            $table->string('machine_name', 100);
            $table->string('shift', 30);
            $table->string('machine_status', 50);
            $table->text('notes')->nullable();
            $table->boolean('has_photo')->default(false);
            $table->timestamp('reported_at');
            $table->timestamps();

            $table->foreign('id_pegawai')
                  ->references('Id_Pegawai')
                  ->on('pegawais')
                  ->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('machine_reports');
    }
};