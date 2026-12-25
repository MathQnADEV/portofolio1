<?php

namespace App\Http\Controllers;

use App\Enums\Locale;
use App\Services\HomePage;
use Inertia\Inertia;
use Inertia\Response;

class HomeController extends Controller
{
    public function __invoke(HomePage $home): Response
    {
        return Inertia::render('site/home', $home->data(Locale::from(app()->getLocale())));
    }
}
