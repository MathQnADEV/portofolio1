<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /** Isi yang bisa disematkan di layar pertama. Proyek punya tanda unggulannya sendiri. */
    private const Pinnable = ['achievements', 'certificates'];

    public function up(): void
    {
        Schema::table('site_profiles', function (Blueprint $table) {
            $table->string('image_path')->nullable()->comment('Foto di layar pertama');
            $table->unsignedSmallInteger('image_width')->nullable();
            $table->unsignedSmallInteger('image_height')->nullable();
        });

        foreach (self::Pinnable as $name) {
            Schema::table($name, function (Blueprint $table) {
                $table->boolean('is_pinned')->default(false)->comment('Tampil sebagai Kabar di layar pertama');
            });
        }
    }

    public function down(): void
    {
        foreach (self::Pinnable as $name) {
            Schema::table($name, function (Blueprint $table) {
                $table->dropColumn('is_pinned');
            });
        }

        Schema::table('site_profiles', function (Blueprint $table) {
            $table->dropColumn(['image_path', 'image_width', 'image_height']);
        });
    }
};
