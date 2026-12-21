<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Support\Migrations;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Log;
use Throwable;

/** runs pending migrations from the admin (cPanel without a terminal) */
class DatabaseUpdateController extends Controller
{
    public function __invoke(): RedirectResponse
    {
        $pending = Migrations::pending();
        if (! $pending) {
            return back()->with('success', 'The database is already up to date.');
        }
        try {
            Artisan::call('migrate', ['--force' => true]);
            Artisan::call('optimize:clear');
        } catch (Throwable $e) {
            Log::error('Database update failed', ['error' => $e->getMessage()]);

            return back()->with('error', 'The database update failed: '.$e->getMessage());
        }

        return back()->with('success', 'Database updated ('.count($pending).' '.(count($pending) === 1 ? 'step' : 'steps').').');
    }
}
