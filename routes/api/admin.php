<?php

use App\Http\Controllers\Api\Admin\AuthController;
use App\Http\Controllers\Api\Admin\DashboardController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ClientController;
use App\Http\Controllers\WorkController;
use App\Http\Controllers\FreelancerController;
use App\Http\Controllers\ProfileController;

Route::prefix('v1/admin')
    ->group(function () {
        Route::controller(AuthController::class)
            ->middleware('throttle:10,1')
            ->group(function () {
                Route::post('login', 'login');
                Route::post('logout', 'logout')->middleware('auth:sanctum');
            });

        Route::middleware('auth:sanctum')
            ->prefix('auth')
            ->group(function () {
                Route::controller(DashboardController::class)
                    ->group(function () {
                        Route::get('dashboard', 'index');
                    });
            });

        Route::middleware('auth:sanctum')
            ->prefix('clients')
            ->group(function () {
                Route::controller(ClientController::class)
                    ->group(function () {
                        Route::get('index', 'index');
                        Route::post('create', 'store');
                        Route::post('update/{id}', 'update');
                        Route::delete('delete/{id}', 'destroy');
                    });
            });


        Route::middleware('auth:sanctum')
            ->prefix('works')
            ->group(function () {
                Route::controller(WorkController::class)
                    ->group(function () {
                        Route::get('index', 'index');
                    });
            });


        Route::middleware('auth:sanctum')
            ->prefix('freelancers')
            ->group(function () {
                Route::controller(FreelancerController::class)
                    ->group(function () {
                        Route::get('index', 'index');
                        Route::post('create', 'store');
                        Route::post('update/{id}', 'update');
                        Route::delete('delete/{id}', 'destroy');
                    });
            });


        Route::middleware('auth:sanctum')
            ->prefix('profiles')
            ->group(function () {
                Route::controller(ProfileController::class)
                    ->group(function () {
                        Route::get('index', 'index');
                    });
            });
    });



