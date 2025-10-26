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
       Schema::create('walis', function (Blueprint $table) {
            $table->char('id', 36)->primary();
            $table->char('santri_id', 36);
            $table->string('nama');
            $table->enum('hubungan', ['Ayah', 'Ibu', 'lainnya'])->default('lainnya');
            $table->string('nomor_tlp');
            $table->char('qr_token', 36)->unique();
            $table->timestamps();

            $table->foreign('santri_id')->references('id')->on('santris')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('walis');
    }
};
