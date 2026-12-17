<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;
use Illuminate\Support\Facades\Storage;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

Schedule::call(function(){
    $disk = Storage::disk('local');

    $disk->delete($disk->allFiles());

    foreach($disk->allDirectories() as $directory){
        $disk->deleteDirectory($directory);
    }
})
->dailyAt('00:00')
->name('clear-local-disk')
->withoutOverlapping();
