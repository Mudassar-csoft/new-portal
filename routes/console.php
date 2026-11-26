<?php

use App\Console\Commands\BackfillAdmissionRegistrationProfiles;
use App\Console\Commands\BackfillLeadInitialFollowupRemarks;
use App\Console\Commands\BackfillLegacyRegistrationProfiles;
use App\Console\Commands\ImportLegacyOldCrm;
use App\Console\Commands\ImportOldRegistrations;
use App\Console\Commands\WipeDataKeepAdmins;
use Illuminate\Contracts\Console\Kernel as ConsoleKernel;
use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;

app(ConsoleKernel::class)->addCommands([
    BackfillLeadInitialFollowupRemarks::class,
    BackfillAdmissionRegistrationProfiles::class,
    BackfillLegacyRegistrationProfiles::class,
    ImportLegacyOldCrm::class,
    ImportOldRegistrations::class,
    WipeDataKeepAdmins::class,
]);

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');
