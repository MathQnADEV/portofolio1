<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('projects', function (Blueprint $table) {
            $table->string('slug', 120)->nullable()->after('name');
        });

        foreach (DB::table('projects')->orderBy('id')->get(['id', 'name']) as $project) {
            $slug = Str::limit(Str::slug($project->name), 100, '') ?: 'project';
            $isTaken = DB::table('projects')->where('slug', $slug)->exists();

            DB::table('projects')->where('id', $project->id)
                ->update(['slug' => $isTaken ? "{$slug}-{$project->id}" : $slug]);
        }

        Schema::table('projects', function (Blueprint $table) {
            $table->string('slug', 120)->nullable(false)->comment('Alamat di situs, tetap sesudah Terbit')->change();
            $table->unique('slug');
        });
    }

    public function down(): void
    {
        Schema::table('projects', function (Blueprint $table) {
            $table->dropUnique(['slug']);
            $table->dropColumn('slug');
        });
    }
};
