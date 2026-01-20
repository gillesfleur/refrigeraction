<?php

use App\Http\Controllers\PageController;
use App\Http\Controllers\ContactController;
use Illuminate\Support\Facades\Route;

// Pages principales
Route::get('/', [PageController::class, 'home'])->name('home');
Route::get('/expertise', [PageController::class, 'expertise'])->name('expertise');
Route::get('/offres', [PageController::class, 'offres'])->name('offres');
Route::get('/realisations', [PageController::class, 'realisations'])->name('realisations');
Route::get('/realisations/{project:slug}', [PageController::class, 'showRealisation'])->name('realisations.show');
Route::get('/contact', [PageController::class, 'contact'])->name('contact');
Route::post('/contact', [ContactController::class, 'store'])->name('contact.store');

// Blog
Route::get('/blog', [PageController::class, 'blog'])->name('blog');
Route::get('/blog/{post:slug}', [PageController::class, 'showPost'])->name('blog.show');
