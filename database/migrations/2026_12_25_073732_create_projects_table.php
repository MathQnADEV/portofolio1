<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('projects', function (Blueprint $table) {
            $table->id();
            $table->string('name', 120);
            $table->unsignedSmallInteger('year');
            $table->json('role');
            $table->json('summary');
            $table->json('story');
            $table->json('technologies');
            $table->string('site_url', 500)->nullable();
            $table->string('repo_url', 500)->nullable();
            $table->char('poster_color', 7);
            $table->boolean('is_featured')->default(false);
            $table->timestamp('published_at')->nullable()->index()->comment('Kosong berarti Draf');
            $table->integer('position')->index();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('projects');
    }
};
