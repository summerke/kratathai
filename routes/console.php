<?php

use App\Models\MailLog;
use Illuminate\Support\Facades\Schedule;

Schedule::command('shop:sync-open-payments')->everyFiveMinutes()->withoutOverlapping(10);
Schedule::command('menu:reset-sold-out')->dailyAt('00:05');
Schedule::command('model:prune', ['--model' => [MailLog::class]])->dailyAt('03:30');
