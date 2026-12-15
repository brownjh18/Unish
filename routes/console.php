<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

Illuminate\Support\Facades\Schedule::command('queue:prune-failed --hours=168')->daily();
Illuminate\Support\Facades\Schedule::command('model:prune')->daily();
