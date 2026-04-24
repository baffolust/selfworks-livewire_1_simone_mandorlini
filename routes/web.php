<?php

use App\Http\Controllers\CountersPageController;
use App\Http\Controllers\PublicController;
use Illuminate\Support\Facades\Route;

/* PUBLIC CONTROLLER */
Route::get('/',[PublicController::class, 'home'])->name('home');

/* COUNTERS PAGE CONTROLLER */
Route::get('counters/index',[CountersPageController::class, 'index'])->name('counters.index');