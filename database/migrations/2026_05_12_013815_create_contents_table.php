<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('contents', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->text('description')->nullable();
            $table->string('category')->default('Home Movies');
            $table->enum('type', ['video', 'album']);
            $table->boolean('is_kids')->default(false);
            $table->string('thumbnail_path');
            $table->string('media_path')->nullable();   // chỉ dùng cho video
            $table->json('album_photos')->nullable();   // chỉ dùng cho album
            $table->timestamps();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('contents');
    }
};