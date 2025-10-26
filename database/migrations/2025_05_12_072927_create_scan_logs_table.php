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
       Schema::create('scan_logs', function (Blueprint $table) {
            $table->char('id', 36)->primary();
            $table->char('santri_id', 36);
            $table->char('wali_id', 36);
            $table->enum('qr_code_type', ['Ayah', 'Ibu', 'lainnya'])->default('lainnya');
            $table->enum('status', ['Belum', 'Sudah']);
            $table->timestamp('scan_time');
            $table->timestamps();

            $table->foreign('santri_id')->references('id')->on('santris')->onDelete('cascade');
            $table->foreign('wali_id')->references('id')->on('walis')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('scan_logs');
    }
};
