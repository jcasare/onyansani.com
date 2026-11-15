<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Every file on the public disk, so images can be browsed, described and reused.
        Schema::create('media', function (Blueprint $table) {
            $table->id();
            $table->string('path')->unique();
            $table->string('name');
            $table->string('alt')->nullable();
            $table->string('caption')->nullable();
            $table->string('mime_type')->nullable();
            $table->unsignedBigInteger('size')->default(0);
            $table->unsignedInteger('width')->nullable();
            $table->unsignedInteger('height')->nullable();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->timestamps();
        });

        // The state of a record (or settings group) before each save, so edits can be rolled back.
        Schema::create('revisions', function (Blueprint $table) {
            $table->id();
            $table->morphs('revisionable');
            $table->json('data');
            $table->json('changed')->nullable();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->timestamp('created_at')->nullable();
        });

        foreach (['products', 'categories', 'posts'] as $name) {
            Schema::table($name, function (Blueprint $table) {
                $table->string('seo_title')->nullable();
                $table->string('seo_description', 300)->nullable();
            });
        }
    }

    public function down(): void
    {
        foreach (['products', 'categories', 'posts'] as $name) {
            Schema::table($name, fn (Blueprint $table) => $table->dropColumn(['seo_title', 'seo_description']));
        }

        Schema::dropIfExists('revisions');
        Schema::dropIfExists('media');
    }
};
