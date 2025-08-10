<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;
use App\Models\Borrow;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

Schedule::call(function () {
    Borrow::where('status', 'borrowed')
        ->whereDate('return_date', '<', now())
        ->each(function ($borrow) {
            $borrow->status = 'late';
            $borrow->save();
            $borrow->user->update(['status' => 'suspended']);
        });
})->daily()->name('check-loans');
