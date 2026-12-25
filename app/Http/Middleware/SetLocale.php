<?php

namespace App\Http\Middleware;

use App\Enums\Locale;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Routing\Route;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\URL;
use Inertia\Inertia;
use Symfony\Component\HttpFoundation\Response;

class SetLocale
{
    /**
     * Menampilkan halaman publik dalam bahasa yang tertulis di alamatnya.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $locale = Locale::forRequest($request);

        app()->setLocale($locale->value);
        URL::defaults(['locale' => $locale->value]);

        /** @var Route $route */
        $route = $request->route();

        // Tanpa ini setiap controller menerima bahasa sebagai argumen pertamanya.
        $route->forgetParameter('locale');

        // Rute juga menyimpan nilai bawaan yang tidak tertulis di alamat, misalnya nama komponen.
        $inAddress = Arr::only($route->parameters(), $route->parameterNames());

        Inertia::share('locale', [
            'current' => $locale->value,
            'options' => array_map(fn (Locale $option): array => [
                'code' => $option->value,
                'label' => $option->label(),
                'name' => $option->nativeName(),
                'url' => URL::toRoute($route, [...$inAddress, 'locale' => $option->value], true),
            ], Locale::cases()),
        ]);

        Inertia::shareOnce('translations', fn (): array => __('site'))->as("translations.{$locale->value}");

        return $next($request);
    }
}
