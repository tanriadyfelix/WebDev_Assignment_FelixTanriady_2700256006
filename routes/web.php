<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\EduFunController;

// Home Page
Route::get('/', [EduFunController::class, 'index'])->name('home');

// Category Page (Menggunakan Route Model Binding dengan 'slug' dari Model Category)
Route::get('/category/{category:slug}', [EduFunController::class, 'category'])->name('category');

// --- Detail Routes ---

// 1. DETAIL PAGE (untuk "read more...") - Nama Route: post.show
// Menggunakan Route Model Binding dengan Post Model dan kolom 'slug'
Route::get('/post/{post:slug}', [EduFunController::class, 'show'])->name('post.show');

// 2. WRITER DETAIL PAGE (ketika nama penulis diklik) - Nama Route: writer.detail
// Menggunakan Route Model Binding dengan Writer Model dan kolom 'slug'
Route::get('/writer/{writer:slug}', [EduFunController::class, 'writerDetail'])->name('writer.detail');


// --- Rute Lainnya ---

// Writers Index Page
Route::get('/writers', [EduFunController::class, 'writers'])->name('writers');

// About Us Page
Route::get('/about', [EduFunController::class, 'aboutUs'])->name('about');