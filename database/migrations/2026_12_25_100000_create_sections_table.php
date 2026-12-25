<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('sections', function (Blueprint $table) {
            $table->id();
            $table->string('title', 24)->comment('Judul besar, berbahasa Inggris di semua bahasa');
            $table->json('subtitle')->comment('Judul kecil per bahasa');
            $table->string('layout', 20);
            $table->string('source', 20);
            $table->unsignedTinyInteger('item_limit')->default(5)->comment('Hanya dipakai isi yang berupa daftar');
            $table->string('accent', 20);
            $table->string('image_path')->nullable()->comment('Gambar Tokoh');
            $table->unsignedSmallInteger('image_width')->nullable();
            $table->unsignedSmallInteger('image_height')->nullable();
            $table->boolean('is_built_in')->default(false)->comment('Tidak bisa dihapus');
            $table->timestamp('published_at')->nullable()->index()->comment('Kosong berarti tersembunyi');
            $table->integer('position')->index();
            $table->timestamps();
        });

        $this->insertBuiltIns();
    }

    public function down(): void
    {
        Schema::dropIfExists('sections');
    }

    /** Empat Bagian bawaan harus ada di mana pun situs ini dipasang, jadi tidak ditaruh di seeder. */
    private function insertBuiltIns(): void
    {
        $sections = [
            ['News', ['id' => 'Kabar terbaru', 'en' => 'What\'s new', 'ja' => 'お知らせ'], 'list', 'news', 'salju'],
            ['About', ['id' => 'Tentang saya', 'en' => 'Who I am', 'ja' => '自己紹介'], 'story', 'about', 'kuningan'],
            ['Awards', ['id' => 'Prestasi', 'en' => 'Results and recognition', 'ja' => '受賞・実績'], 'cards', 'achievements', 'bata'],
            ['Projects', ['id' => 'Proyek', 'en' => 'What I\'ve built', 'ja' => '制作実績'], 'posters', 'projects', 'daun'],
        ];

        foreach ($sections as $index => [$title, $subtitle, $layout, $source, $accent]) {
            DB::table('sections')->insert([
                'title' => $title,
                'subtitle' => json_encode($subtitle, JSON_THROW_ON_ERROR | JSON_UNESCAPED_UNICODE),
                'layout' => $layout,
                'source' => $source,
                'accent' => $accent,
                'is_built_in' => true,
                'published_at' => now(),
                'position' => $index + 1,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }
};
