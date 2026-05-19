<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Bảng lưu tương tác user với content (like, list, download)
        Schema::create('user_content_interactions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('content_id')->constrained()->cascadeOnDelete();
            $table->boolean('in_list')->default(false);
            $table->boolean('is_liked')->default(false);
            $table->boolean('is_downloaded')->default(false);
            $table->timestamps();

            // Mỗi user chỉ có 1 record tương tác với 1 content
            $table->unique(['user_id', 'content_id']);
        });

        // Thêm cột duration vào contents (giây)
        Schema::table('contents', function (Blueprint $table) {
            $table->unsignedInteger('duration')->default(0)->after('is_kids');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('user_content_interactions');

        Schema::table('contents', function (Blueprint $table) {
            $table->dropColumn('duration');
        });
    }
};