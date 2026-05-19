<?php

// Migration 1: Tạo bảng user_settings
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('user_settings', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->enum('download_quality', ['standard', 'high', 'ultra'])->default('standard');
            $table->timestamps();
        });

        // Thêm cột is_downloaded vào bảng contents
        Schema::table('contents', function (Blueprint $table) {
            $table->boolean('is_downloaded')->default(false)->after('album_photos');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('user_settings');

        Schema::table('contents', function (Blueprint $table) {
            $table->dropColumn('is_downloaded');
        });
    }
};