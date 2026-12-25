<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('experiences', function (Blueprint $table) {
            $table->id();
            $table->string('place', 120);
            $table->json('role');
            $table->json('story');
            $table->date('started_on')->comment('Tanggal 1 di bulan mulainya');
            $table->date('ended_on')->nullable()->comment('Kosong berarti masih berjalan');
            $table->timestamp('published_at')->nullable()->index()->comment('Kosong berarti Draf');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('experiences');
    }
};
