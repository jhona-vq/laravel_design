<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ResumeController;

Route::get('/', [ResumeController::class, 'home_function']);
Route::get('/about', [ResumeController::class, 'about_function']);
Route::get('/resume', [ResumeController::class, 'resume_function']);
Route::get('/portfolio', [ResumeController::class, 'portfolio_function']);
Route::get('/services', [ResumeController::class, 'services_function']);
Route::get('/contact', [ResumeController::class, 'contact_function']);

