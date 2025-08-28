<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PageController;

Route::get('/home', [PageController::class, 'home'])->name(name: 'home');

Route::get('/contact', [PageController::class, 'contact'])->name('contact');
Route::post('/submit-contact', [PageController::class, 'submitContact'])->name('submit-contact');

Route::get('/register', [PageController::class, 'register'])->name('register');
Route::post('/submit-register', [PageController::class, 'submitRegister'])->name('submit-register');




https://www.google.com/search?q=google&oq=google&gs_lcrp=EgZjaHJvbWUyDwgAEEUYORiDARixAxiABDINCAEQABiDARixAxiABDIKCAIQABixAxiABDIGCAMQRRg8MgYIBBBFGEEyBggFEEUYPDIGCAYQBRhAMgYIBxBFGDzSAQgyMjk4ajBqN6gCCLACAfEF-bTK9tcTlyk&sourceid=chrome&ie=UTF-8













// Route::get('/home', function () {
//     return view('frontend.pages.home');
// })->name('home');

// Route::get('/contact', function(){
//     return view('frontend.pages.contact');
// })->name('contact');

// Route::post('/submit-contact', function(Request $request){
//      //dd($request-> all());
//      return redirect()->route('contact')->with('success', ' Send Message successful!');
// })->name('submit-contact');


// Route::get('/register', function(){
//      return view('frontend.pages.register');
// })->name('register');

// Route::post('/submit-register', function(Request $request){
//      //dd($request-> all());
//    return redirect()->route('home')->with('success', 'Registration successful!');
// })->name('submit-register');











