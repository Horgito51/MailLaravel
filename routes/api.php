<?php

use App\Http\Controllers\Api\V1\EmailController;
use Illuminate\Support\Facades\Route;

Route::prefix('v1/emails')->group(function (): void {
    Route::post('voting-credentials', [EmailController::class, 'sendVotingCredentials']);
    Route::post('voting-certificate', [EmailController::class, 'sendVotingCertificate']);
});
