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
        Schema::create('periode_logs', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('periode_id');
        
            $table->enum('action', ['LOCK', 'UNLOCK']);
            $table->date('from');
            $table->date('to');
            $table->timestamps();
        
            $table->foreign('periode_id')
                  ->references('id')
                  ->on('periode_laporan')
                  ->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('periode_logs');
    }
};
