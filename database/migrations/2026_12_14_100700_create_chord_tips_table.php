<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('chord_tips', function (Blueprint $table) {
            $table->id();
            $table->string('name', 20);
            $table->string('shape', 40);
            $table->string('level', 10)->default('basic');
            $table->text('tip');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('chord_tips');
    }
};
