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
        Schema::create('characters', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('profile_path');
            $table->longText('about');
            $table->integer('age');
            $table->date('birthdate');
            $table->string('favorite_color');
            $table->string('hobbies');
            $table->string('bestfriends');
            $table->timestamps();
        });

        Schema::create('videos', function (Blueprint $table) {
            $table->id();
            $table->foreignId('character_id')->constrained()->onDelete('cascade');
            $table->string('name');
            $table->string('caption');
            $table->string('video_path');
            $table->string('thumbnail_path');
            $table->longText('location');
            $table->string('tags');
            $table->integer('view')->default(0);
            $table->time('length');
            $table->timestamps();
        });

        Schema::create('photos', function (Blueprint $table) {
            $table->id();
            $table->foreignId('character_id')->constrained()->onDelete('cascade');
            $table->string('caption');
            $table->string('image_path');
            $table->longText('location');
            $table->string('tags');
            $table->integer('view')->default(0);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('characters');
        Schema::dropIfExists('videos');
        Schema::dropIfExists('photos');
    }
};
