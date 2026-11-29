<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('wedding_settings', function (Blueprint $table) {
            $table->date('photos_open_on')->nullable()->after('games_close_at');
            $table->date('photos_close_on')->nullable()->after('photos_open_on');
        });
    }

    public function down(): void
    {
        Schema::table('wedding_settings', function (Blueprint $table) {
            $table->dropColumn(['photos_open_on', 'photos_close_on']);
        });
    }
};
