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
        Schema::create('medias', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('post_id'); // linked to posts table
            $table->string('file_name');
            $table->string('format', 10); // jpg, png, mp4, webp, etc.
            $table->string('size')->nullable(); // human-readable size like "2.5 MB"
            $table->string('mime_type')->nullable(); // e.g., image/jpeg, video/mp4
            $table->string('path'); // storage path
            $table->timestamps();

            // foreign key if posts table exists
            $table->foreign('post_id')
                  ->references('id')
                  ->on('posts')
                  ->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('medias');
    }
};
