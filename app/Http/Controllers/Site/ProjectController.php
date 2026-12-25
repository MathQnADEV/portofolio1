<?php

namespace App\Http\Controllers\Site;

use App\Enums\Locale;
use App\Enums\SitePage;
use App\Http\Controllers\Controller;
use App\Services\ProjectPages;
use App\Services\SiteFrame;
use Inertia\Inertia;
use Inertia\Response;

class ProjectController extends Controller
{
    public function __construct(
        private readonly ProjectPages $pages,
        private readonly SiteFrame $frame,
    ) {}

    public function index(): Response
    {
        return Inertia::render('site/projects/index', [
            'frame' => $this->frame->data(Locale::from(app()->getLocale()), SitePage::Projects),
            ...$this->pages->index(),
        ]);
    }

    public function show(string $slug): Response
    {
        $page = $this->pages->show($slug);

        abort_if($page === null, 404);

        return Inertia::render('site/projects/show', [
            'closing' => $this->frame->closing(),
            ...$page,
        ]);
    }
}
