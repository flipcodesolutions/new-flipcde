<?php

use App\Http\Controllers\Api\BlogController;
use App\Http\Controllers\Api\ProjectController;
use App\Http\Controllers\Api\ServiceController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

// Route::get('/user', function (Request $request) {
//     return $request->user();
// })->middleware('auth:sanctum');


Route::get('blogs', [BlogController::class, 'getAllBlogs']);
Route::get('services', [ServiceController::class, 'getAllService']);
Route::get('Projects', [ProjectController::class, 'getAllProjects']);
