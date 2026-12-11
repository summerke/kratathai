<?php

use Illuminate\Support\Facades\Schedule;

Schedule::command('shop:sync-open-payments')->everyFiveMinutes()->withoutOverlapping(10);
Schedule::command('menu:reset-sold-out')->dailyAt('00:05');
