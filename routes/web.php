<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\PatientRecordController;
use App\Http\Controllers\DiseaseConditionController;
use App\Http\Controllers\PatientDashboardController;
use App\Http\Controllers\DoctorDashboardController;
use App\Http\Controllers\ProfileController;

// Home Page
Route::get('/', function () {
    if (auth()->check()) {
        if (auth()->user()->isDoctor()) {
            return redirect()->route('doctor.dashboard');
        }
        return redirect()->route('patient.dashboard');
    }
    return view('welcome');
})->name('home');

// Registration and Login Routes
Route::middleware('guest')->group(function () {
    Route::get('/register', [AuthController::class, 'showRegisterForm'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
    Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
});

// Logout
Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');

// Doctor Routes
Route::middleware(['auth'])->prefix('doctor')->name('doctor.')->group(function () {
    Route::get('/dashboard', [DoctorDashboardController::class, 'index'])->name('dashboard');
    Route::get('/patients', [PatientRecordController::class, 'searchPatients'])->name('search-patients');
    Route::get('/patients/{id}', [PatientRecordController::class, 'show'])->name('patient-record');
    
    // Patient Records
    Route::post('/patient-records', [PatientRecordController::class, 'store'])->name('patient-records.store');
    Route::put('/patient-records/{id}', [PatientRecordController::class, 'update'])->name('patient-records.update');
    Route::delete('/patient-records/{id}', [PatientRecordController::class, 'destroy'])->name('patient-records.destroy');
    
    // Disease Conditions
    Route::post('/disease-conditions', [DiseaseConditionController::class, 'store'])->name('disease-conditions.store');
    Route::put('/disease-conditions/{id}', [DiseaseConditionController::class, 'update'])->name('disease-conditions.update');
    Route::delete('/disease-conditions/{id}', [DiseaseConditionController::class, 'destroy'])->name('disease-conditions.destroy');
    
    // Profile
    Route::get('/profile', [ProfileController::class, 'doctorProfile'])->name('profile');
    Route::get('/profile/edit', [ProfileController::class, 'doctorProfileEdit'])->name('profile.edit');
    Route::put('/profile', [ProfileController::class, 'doctorProfileUpdate'])->name('profile.update');
    Route::put('/password', [ProfileController::class, 'doctorPasswordUpdate'])->name('password.update');

    // File Downloads
    Route::get('/patient-records/{recordId}/download/{attachmentIndex}', [PatientRecordController::class, 'downloadAttachment'])->name('patient-records.download-attachment');
    Route::get('/disease-conditions/{conditionId}/download/{attachmentIndex}', [DiseaseConditionController::class, 'downloadAttachment'])->name('disease-conditions.download-attachment');
});

// Patient Routes
Route::middleware(['auth'])->prefix('patient')->name('patient.')->group(function () {
    Route::get('/dashboard', [PatientDashboardController::class, 'index'])->name('dashboard');
    
    // Profile
    Route::get('/profile', [ProfileController::class, 'patientProfile'])->name('profile');
    Route::get('/profile/edit', [ProfileController::class, 'patientProfileEdit'])->name('profile.edit');
    Route::put('/profile', [ProfileController::class, 'patientProfileUpdate'])->name('profile.update');
    Route::put('/password', [ProfileController::class, 'patientPasswordUpdate'])->name('password.update');
});