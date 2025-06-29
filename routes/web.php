<?php

use App\Http\Controllers\CandidateController;
use App\Http\Controllers\CandidateProfileController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\IntakeCallController;
use App\Http\Controllers\JobListingController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/', function () {
    if (auth()->check()) {
        return redirect()->route('dashboard');
    }
    
    return redirect()->route('login');
});

Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    

    
    // Candidate Management
    Route::resource('candidates', CandidateController::class);
    
    // Job Listing Management
    Route::resource('job-listings', JobListingController::class);
    
    // Profile Management
    Route::resource('profiles', CandidateProfileController::class);
    
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    

    // Intake Call Management
    Route::prefix('intake-calls')->name('intake-calls.')->group(function () {
        Route::get('/', [IntakeCallController::class, 'index'])->name('index');
        Route::post('/start-for-candidate/{candidate}', [IntakeCallController::class, 'startForCandidate'])->name('start.candidate');
        Route::post('/start-for-profile/{profile}', [IntakeCallController::class, 'startForProfile'])->name('start.profile');
        Route::get('/{call}', [IntakeCallController::class, 'show'])->name('show');
        Route::post('/{call}/start', [IntakeCallController::class, 'start'])->name('start');
        Route::post('/{call}/pause', [IntakeCallController::class, 'pause'])->name('pause');
        Route::post('/{call}/save-response', [IntakeCallController::class, 'saveResponse'])->name('save-response');
        Route::post('/{call}/next-question', [IntakeCallController::class, 'nextQuestion'])->name('next-question');
        Route::post('/{call}/previous-question', [IntakeCallController::class, 'previousQuestion'])->name('previous-question');
        Route::get('/{call}/ai-tips/{question}', [IntakeCallController::class, 'getAITips'])->name('ai-tips');
        Route::post('/{call}/complete', [IntakeCallController::class, 'complete'])->name('complete');
        Route::post('/{call}/cancel', [IntakeCallController::class, 'cancel'])->name('cancel');
        Route::post('/{call}/update-notes', [IntakeCallController::class, 'updateNotes'])->name('update-notes');
    });

    // Profile Generation Routes
    Route::post('/profiles/{profile}/generate', [CandidateProfileController::class, 'generateProfile'])->name('profiles.generate');
    Route::post('/profiles/{profile}/sections/{section}/regenerate', [CandidateProfileController::class, 'regenerateSection'])->name('profiles.sections.regenerate');
    Route::post('/profiles/{profile}/sections/{section}/update', [CandidateProfileController::class, 'updateSection'])->name('profiles.sections.update');
    Route::post('/profiles/{profile}/finalize', [CandidateProfileController::class, 'finalizeProfile'])->name('profiles.finalize');

    Route::get('/profiles/{profile}/ai-tip/{question}', [\App\Http\Controllers\CandidateProfileController::class, 'getAITip'])->name('profiles.ai-tip');
});

require __DIR__.'/auth.php';
