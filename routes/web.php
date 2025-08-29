<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PageController;

Route::get('/home', [PageController::class, 'home'])->name('home');

Route::get('/contact', [PageController::class, 'contact'])->name('contact');
Route::post('/submit-contact', [PageController::class, 'submitContact'])->name('submit-contact');

Route::get('/register', [PageController::class, 'register'])->name('register');
Route::post('/submit-register', [PageController::class, 'submitRegister'])->name('submit-register');










