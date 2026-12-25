<?php

namespace App\Exceptions;

use Illuminate\Contracts\Debug\ShouldntReport;
use Illuminate\Http\RedirectResponse;
use Inertia\Inertia;
use RuntimeException;

/**
 * Tindakan yang sah tetapi melanggar aturan isi. Pesannya tampil di halaman asal, bukan sebagai galat.
 */
class ActionRefused extends RuntimeException implements ShouldntReport
{
    public function render(): RedirectResponse
    {
        Inertia::flash('toast', ['type' => 'error', 'message' => $this->getMessage()]);

        return back(303);
    }
}
