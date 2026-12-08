<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;
use Illuminate\Support\Facades\Storage;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

Artisan::command('business:demo-reset', function (): int {
    if (! config('business.demo')) {
        $this->error('Only runs when BUSINESS_DEMO=true.');

        return 1;
    }

    $this->call('migrate:fresh', ['--seed' => true, '--force' => true]);
    // Uploads are off in the demo, but clear anything left from before.
    Storage::disk('public')->deleteDirectory('gallery');
    $this->info('Demo data reset.');

    return 0;
})->purpose('Wipe and reseed the public demo (BUSINESS_DEMO=true only)');

// A closure runs inside the scheduler's own process; some shared hosts disable
// proc_open, which Schedule::command() needs to start a separate artisan.
Schedule::call(fn () => Artisan::call('business:demo-reset'))
    ->name('business:demo-reset')->dailyAt('03:30')->timezone('Asia/Kolkata')
    ->when(fn () => (bool) config('business.demo'));
