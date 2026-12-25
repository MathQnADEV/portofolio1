<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('certificates', function (Blueprint $table) {
            $table->id();
            $table->json('name');
            $table->string('issuer', 120);
            $table->date('issued_on')->index();
            $table->date('expires_on')->nullable();
            $table->string('credential_id', 200)->nullable();
            $table->string('credential_url', 500)->nullable();
            $table->string('image_path')->nullable();
            $table->unsignedSmallInteger('image_width')->nullable();
            $table->unsignedSmallInteger('image_height')->nullable();
            $table->string('pdf_path')->nullable()->comment('Di disk tertutup, hanya untuk admin');
            $table->timestamp('published_at')->nullable()->index()->comment('Kosong berarti Draf');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('certificates');
    }
};
