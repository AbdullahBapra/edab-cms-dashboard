<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('story_section', function (Blueprint $table) {
            $table->id();
            $table->string('heading')->nullable();
            $table->text('description_1')->nullable();
            $table->text('description_2')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('story_section');
    }
};
