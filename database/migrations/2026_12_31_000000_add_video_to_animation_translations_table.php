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
        Schema::table('animation_translations', function (Blueprint $table) {
            $table->string('video')->nullable()->after('name');
            $table->unsignedBigInteger('video_size')->nullable()->after('video');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('animation_translations', function (Blueprint $table) {
            $table->dropColumn(['video', 'video_size']);
        });
    }
};
