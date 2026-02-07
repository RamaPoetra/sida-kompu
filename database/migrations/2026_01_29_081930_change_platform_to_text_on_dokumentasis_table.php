<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('dokumentasis', function (Blueprint $table) {
            $table->text('platform')->nullable()->change();
        });
    }

    public function down(): void
    {
        Schema::table('dokumentasis', function (Blueprint $table) {
            $table->enum('platform', ['Instagram', 'X', 'YouTube', 'TikTok'])
                  ->nullable()
                  ->change();
        });
    }
};
