<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AttendanceController;
use App\Http\Controllers\TrainingSessionController;
use App\Http\Controllers\CoordinatorController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\AccountController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\ParticipantController;
use App\Http\Controllers\AuthController;

Route::get('/', function () {
    return view('welcome');
});

// Authentication (minimal)
Route::get('login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('login', [AuthController::class, 'login']);
Route::post('logout', [AuthController::class, 'logout'])->name('logout');
Route::get('register', [AuthController::class, 'showRegisterForm'])->name('register');
Route::post('register', [AuthController::class, 'register']);

// Public routes

// Protect resource routes behind authentication middleware
Route::middleware('auth')->group(function () {
    // Borrower (Participant) CRUD routes - map old 'borrowers' URLs to ParticipantController
    // Assumption: 'borrowers' UI maps to the ERD Participant table.
    Route::resource('borrowers', ParticipantController::class);

    Route::resource('attendances', AttendanceController::class);
    Route::resource('sessions', TrainingSessionController::class);
    Route::resource('coordinators', CoordinatorController::class);
    Route::resource('reports', ReportController::class);
    Route::resource('accounts', AccountController::class);
    Route::resource('admins', AdminController::class);

    // Participant CRUD (matches ERD 'Participant')
    Route::resource('participants', ParticipantController::class);
});
