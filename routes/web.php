<?php

use App\Http\Controllers\AdminAssignmentController;
use App\Http\Controllers\PortfolioController;
use Illuminate\Support\Facades\Route;

Route::get('/', [PortfolioController::class, 'index'])->name('home');
Route::get('/home', [PortfolioController::class, 'index'])->name('home.alias');

Route::get('/download/{assignment}', [AdminAssignmentController::class, 'download'])->name('assignments.download');

Route::get('/adminporto', [AdminAssignmentController::class, 'dashboard'])->name('admin.dashboard');
Route::get('/adminporto/login', [AdminAssignmentController::class, 'loginForm'])->name('admin.login');
Route::post('/adminporto/login', [AdminAssignmentController::class, 'login'])->name('admin.login.submit');
Route::post('/adminporto/logout', [AdminAssignmentController::class, 'logout'])->name('admin.logout');
Route::post('/adminporto/assignments', [AdminAssignmentController::class, 'store'])->name('admin.assignments.store');
Route::delete('/adminporto/assignments/{assignment}', [AdminAssignmentController::class, 'destroy'])->name('admin.assignments.destroy');
