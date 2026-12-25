<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('achievements', function (Blueprint $table) {
            $table->id();
            $table->json('name');
            $table->json('result');
            $table->string('organizer', 120);
            $table->unsignedSmallInteger('year');
            $table->boolean('is_team');
            $table->foreignId('certificate_id')->nullable()->constrained()->nullOnDelete();
            $table->string('proof_url', 500)->nullable();
            $table->timestamp('published_at')->nullable()->index()->comment('Kosong berarti Draf');
            $table->integer('position')->index();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('achievements');
    }
};
