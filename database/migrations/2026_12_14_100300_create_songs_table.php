<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('songs', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->foreignId('artist_id')->constrained()->cascadeOnDelete();
            $table->foreignId('genre_id')->constrained()->cascadeOnDelete();
            $table->string('difficulty', 20)->default('beginner');
            $table->string('key', 4)->nullable();
            $table->unsignedTinyInteger('capo')->default(0);
            $table->string('tuning', 30)->default('Standard');
            $table->unsignedSmallInteger('tempo')->nullable();
            $table->unsignedSmallInteger('year')->nullable();
            $table->string('strumming', 40)->nullable();
            $table->longText('sheet');
            $table->string('cover')->nullable();
            $table->string('audio')->nullable();
            $table->string('youtube_url')->nullable();
            $table->unsignedInteger('views')->default(0);
            $table->boolean('is_featured')->default(false);
            $table->boolean('is_published')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('songs');
    }
};
