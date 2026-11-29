<?php

use App\Http\Controllers\BlogAdminController;
use App\Http\Controllers\BlogController;
use App\Http\Controllers\ContactInquiryController;
use App\Http\Controllers\PageController;
use Illuminate\Support\Facades\Route;

Route::get('/', [PageController::class, 'home'])->name('home');
Route::get('/services', [PageController::class, 'services'])->name('services');
Route::get('/works', [PageController::class, 'works'])->name('works');
Route::redirect('/howto', '/');
Route::redirect('/about', '/');
Route::get('/faq', [PageController::class, 'faq'])->name('faq');
Route::get('/privacy', [PageController::class, 'privacy'])->name('privacy');
Route::get('/contact', [PageController::class, 'contact'])->name('contact');
Route::get('/blog', [BlogController::class, 'index'])->name('blog.index');
Route::get('/blog/{blogPost:slug}', [BlogController::class, 'show'])->name('blog.show');

Route::post('/contact', [ContactInquiryController::class, 'store'])
    ->middleware('throttle:6,1')
    ->name('contact.store');

Route::prefix('/blog-admin')
    ->middleware('blog.admin')
    ->name('blog.admin.')
    ->group(function (): void {
        Route::get('/', [BlogAdminController::class, 'index'])->name('index');
        Route::get('/create', [BlogAdminController::class, 'create'])->name('create');
        Route::post('/', [BlogAdminController::class, 'store'])->name('store');
        Route::get('/{blogPost}/edit', [BlogAdminController::class, 'edit'])->name('edit');
        Route::put('/{blogPost}', [BlogAdminController::class, 'update'])->name('update');
        Route::delete('/{blogPost}', [BlogAdminController::class, 'destroy'])->name('destroy');
    });
