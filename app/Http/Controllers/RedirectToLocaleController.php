<?php

namespace App\Http\Controllers;

use App\Enums\Locale;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Symfony\Component\HttpFoundation\Response;

class RedirectToLocaleController extends Controller
{
    /**
     * Mengarahkan alamat tanpa bahasa ke halaman depan dalam bahasa pengunjung.
     */
    public function __invoke(Request $request): Response
    {
        // Selalu memuat halaman penuh, karena panel admin tidak membawa font dan tanda bahasa situs.
        $response = Inertia::location(route('site.home', ['locale' => Locale::forRequest($request)->value]));

        return $response->setVary(['Accept-Language', 'Cookie'], replace: false);
    }
}
