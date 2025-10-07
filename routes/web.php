<?php

use App\Http\Controllers\Api\Admin\ClientController;
use App\Http\Controllers\Api\Admin\FreelancerController;
use App\Http\Controllers\Api\Admin\ProfileController;
use App\Http\Controllers\Api\Admin\WorkController;
use App\Http\Controllers\HomeController;
use Illuminate\Support\Facades\Route;

Route::controller(HomeController::class)
    ->group(function () {
        Route::get('', 'index')->name('home');
    });

Route::resource('clients', ClientController::class)->only(['index', 'store', 'update', 'destroy']);
Route::resource('freelancers', FreelancerController::class)->only(['index', 'store', 'update', 'destroy']);
Route::resource('works', WorkController::class)->only(['index']);
Route::get('profilo', [ProfileController::class, 'index'])->name('profilo.index');
