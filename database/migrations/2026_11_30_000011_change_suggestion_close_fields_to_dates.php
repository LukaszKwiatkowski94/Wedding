<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('wedding_settings', function (Blueprint $table) {
            $table->date('songs_close_at')->nullable(false)->change();
            $table->date('games_close_at')->nullable(false)->change();
        });
    }

    public function down(): void
    {
        Schema::table('wedding_settings', function (Blueprint $table) {
            $table->dateTime('songs_close_at')->nullable(false)->change();
            $table->dateTime('games_close_at')->nullable(false)->change();
        });
    }
};
