<?php

use App\Http\Controllers\CandidateController;
use App\Http\Controllers\DashboardController;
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
    
    // Test Routes (remove after testing)
    Route::get('/test-openai', function () {
        try {
            $openAIService = app(\App\Services\OpenAIProfileService::class);
            
            // Simple test to verify API key works
            $testResult = $openAIService->testConnection();
            
            return response()->json([
                'success' => true,
                'message' => 'OpenAI connection successful!',
                'test_result' => $testResult
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'OpenAI connection failed: ' . $e->getMessage(),
                'error' => $e->getMessage()
            ], 500);
        }
    })->name('test.openai');
    
    // Candidate Management
    Route::resource('candidates', CandidateController::class);
    
    // Job Listing Management
    Route::resource('job-listings', JobListingController::class);
    
    // Profile Management
    Route::resource('profiles', App\Http\Controllers\CandidateProfileController::class);
    
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    
    Route::post('profiles/{profile}/regenerate-section', [CandidateProfileController::class, 'regenerateSection'])->name('profiles.regenerate-section');
    Route::post('profiles/{profile}/regenerate', [CandidateProfileController::class, 'regenerateProfile'])->name('profiles.regenerate');

    // Profile Generation Routes
    Route::post('/profiles/{profile}/generate', [CandidateProfileController::class, 'generateProfile'])->name('profiles.generate');
    Route::post('/profiles/{profile}/sections/{section}/regenerate', [CandidateProfileController::class, 'regenerateSection'])->name('profiles.sections.regenerate');
    Route::post('/profiles/{profile}/sections/{section}/update', [CandidateProfileController::class, 'updateSection'])->name('profiles.sections.update');
    Route::post('/profiles/{profile}/finalize', [CandidateProfileController::class, 'finalizeProfile'])->name('profiles.finalize');
});

require __DIR__.'/auth.php';
