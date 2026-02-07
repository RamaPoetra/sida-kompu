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
        Schema::table('dokumentasis', function (Blueprint $table) {
        DB::statement("ALTER TABLE dokumentasis MODIFY COLUMN platform ENUM('Instagram', 'Facebook', 'YouTube', 'Website', 'X', 'TikTok') NULL");

        DB::table('dokumentasis')->where('platform', 'Facebook')->update(['platform' => 'X']);
        DB::table('dokumentasis')->where('platform', 'Website')->update(['platform' => 'TikTok']);

        DB::statement("ALTER TABLE dokumentasis MODIFY COLUMN platform ENUM('Instagram', 'X', 'YouTube', 'TikTok') NULL");
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('dokumentasis', function (Blueprint $table) {
        DB::statement("ALTER TABLE dokumentasis MODIFY COLUMN platform ENUM('Instagram', 'Facebook', 'YouTube', 'Website', 'X', 'TikTok') NULL");

        DB::table('dokumentasis')->where('platform', 'X')->update(['platform' => 'Facebook']);
        DB::table('dokumentasis')->where('platform', 'TikTok')->update(['platform' => 'Website']);

        DB::statement("ALTER TABLE dokumentasis MODIFY COLUMN platform ENUM('Instagram', 'Facebook', 'YouTube', 'Website') NULL");
        });
    }
};
