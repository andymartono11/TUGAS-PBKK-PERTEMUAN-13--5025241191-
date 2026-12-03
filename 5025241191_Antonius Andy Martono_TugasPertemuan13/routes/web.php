<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\WelcomeController;
Route::get('/', fn () => view('welcome'));
Route::get('/hello', [WelcomeController::class, 'beriSalam'])->name('hello');

