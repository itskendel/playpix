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
        Schema::create('watchers', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->string('nickname');
            $table->string('profile_img');
            $table->boolean('status')->default(0);
            $table->timestamps();
        });

        Schema::create('like_videos', function (Blueprint $table) {
            $table->id();
            $table->foreignId('watcher_id')->constrained()->onDelete('cascade');
            $table->foreignId('video_id')->constrained()->onDelete('cascade');
            $table->timestamps();
        });

        Schema::create('list_videos', function (Blueprint $table) {
            $table->id();
            $table->foreignId('watcher_id')->constrained()->onDelete('cascade');
            $table->foreignId('video_id')->constrained()->onDelete('cascade');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('watchers');
        Schema::dropIfExists('like_videos');
        Schema::dropIfExists('list_videos');
    }
};
