<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProjectController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\PerformerController;
use App\Http\Controllers\MainController;

Route::get('/',  [MainController::class, 'index'])->name('index');

Route::get('/projects',  [ProjectController::class, 'index'])->name('project.index');
Route::get('/projects/create',  [ProjectController::class, 'create']);

Route::post('/projects',  [ProjectController::class, 'store'])->name('project.store');


Route::get('/clients',  [CustomerController::class, 'index'])->name('client.index');
Route::get('/clients/create',  [CustomerController::class, 'create']);

Route::post('/clients',  [CustomerController::class, 'store'])->name('client.store');

Route::get('/performers',  [PerformerController::class, 'index'])->name('performer.index');
Route::get('/performers/create',  [PerformerController::class, 'create']);