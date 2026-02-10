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
        Schema::create('pendapatans', function (Blueprint $table) {
            $table->id();
            $table->foreignId('usaha_id')->constrained()->onDelete('cascade');
            $table->decimal('jumlah', 15, 2);
            $table->string('bulan', 7); // format: YYYY-MM
            $table->timestamps();

            // Index untuk query yang lebih cepat
            $table->index('bulan');
            $table->index(['usaha_id', 'bulan']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pendapatans');
    }
};
