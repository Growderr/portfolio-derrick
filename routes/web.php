<?php

use App\Http\Controllers\AboutPageController;
use App\Http\Controllers\Admin\BlogPostController;
use App\Http\Controllers\Admin\CertificateController;
use App\Http\Controllers\Admin\ContactMessageController as AdminContactMessageController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\ProfileController;
use App\Http\Controllers\Admin\ProjectController;
use App\Http\Controllers\Admin\ProjectImageController;
use App\Http\Controllers\Admin\SkillController;
use App\Http\Controllers\Auth\AdminSessionController;
use App\Http\Controllers\BlogPageController;
use App\Http\Controllers\ContactPageController;
use App\Http\Controllers\ContactMessageController;
use App\Http\Controllers\PortfolioController;
use App\Http\Controllers\ProjectPageController;
use Illuminate\Support\Facades\Route;

Route::get('/', [PortfolioController::class, 'index'])->name('home');
Route::get('/about', AboutPageController::class)->name('about');
Route::get('/projects', [ProjectPageController::class, 'index'])->name('projects.index');
Route::get('/projects/{project:slug}', [ProjectPageController::class, 'show'])->name('projects.show');
Route::get('/journal', [BlogPageController::class, 'index'])->name('blog.index');
Route::get('/journal/{post:slug}', [BlogPageController::class, 'show'])->name('blog.show');
Route::get('/contact', ContactPageController::class)->name('contact');
Route::post('/contact', [ContactMessageController::class, 'store'])->name('contact.store');

Route::middleware('guest')->group(function (): void {
    Route::get('/admin/login', [AdminSessionController::class, 'create'])->name('login');
    Route::post('/admin/login', [AdminSessionController::class, 'store'])->name('admin.login.store');
});

Route::middleware('auth')->prefix('admin')->name('admin.')->group(function (): void {
    Route::get('/', DashboardController::class)->name('dashboard');
    Route::get('profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::resource('skills', SkillController::class)->except('show');
    Route::resource('projects', ProjectController::class)->except('show');
    Route::post('projects/{project}/images', [ProjectImageController::class, 'store'])->name('projects.images.store');
    Route::delete('projects/{project}/images/{image}', [ProjectImageController::class, 'destroy'])->name('projects.images.destroy');
    Route::resource('certificates', CertificateController::class)->except('show');
    Route::resource('blog', BlogPostController::class)->except('show')->parameters(['blog' => 'blog']);
    Route::get('messages', [AdminContactMessageController::class, 'index'])->name('messages.index');
    Route::get('messages/{message}', [AdminContactMessageController::class, 'show'])->name('messages.show');
    Route::delete('messages/{message}', [AdminContactMessageController::class, 'destroy'])->name('messages.destroy');
    Route::post('/logout', [AdminSessionController::class, 'destroy'])->name('logout');
});
