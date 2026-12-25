<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Hanya berisi satu baris, lihat SiteProfile::current().
        Schema::create('site_profiles', function (Blueprint $table) {
            $table->id();
            $table->json('tagline')->nullable();
            $table->json('about')->nullable();
            $table->string('email')->nullable();
            $table->string('linkedin_url', 500)->nullable();
            $table->string('github_url', 500)->nullable();
            $table->json('cvs')->nullable()->comment('File per kode bahasa, di disk tertutup');
            $table->string('world_original')->nullable()->comment('Di disk tertutup, untuk diolah ulang');
            $table->string('world_large')->nullable();
            $table->string('world_small')->nullable();
            $table->unsignedTinyInteger('world_horizon')->nullable()->comment('Jari-jari daratan, persen');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('site_profiles');
    }
};
