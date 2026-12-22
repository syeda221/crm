<?php

use App\Models\Setting;
use Illuminate\Support\Facades\Schedule;

Schedule::command('crm:process-automations')->everyMinute();

Schedule::command('crm:sync-google-sheet')
    ->everyFiveMinutes()
    ->when(fn () => Setting::get('sheet_csv_auto_sync', '0') === '1' && !empty(Setting::get('sheet_csv_url')));
