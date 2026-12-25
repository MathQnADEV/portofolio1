<?php

namespace App\Http\Controllers\Sections;

use App\Http\Controllers\Controller;
use App\Models\Section;
use App\Services\SectionContent;
use Illuminate\Http\RedirectResponse;
use Inertia\Inertia;

class SectionPublicationController extends Controller
{
    public function store(Section $section, SectionContent $content): RedirectResponse
    {
        $section->publish();

        Inertia::flash('toast', ['type' => 'success', 'message' => $content->exists($section)
            ? 'Bagian ditampilkan di halaman depan.'
            : 'Bagian ditampilkan, tetapi baru muncul di situs setelah punya isi.']);

        return to_route('sections.edit', $section);
    }

    public function destroy(Section $section): RedirectResponse
    {
        $section->unpublish();

        Inertia::flash('toast', ['type' => 'success', 'message' => 'Bagian disembunyikan dari halaman depan.']);

        return to_route('sections.edit', $section);
    }
}
