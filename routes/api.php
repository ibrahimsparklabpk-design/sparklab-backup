<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\BlogController;
use App\Http\Controllers\Api\EventController; 
use App\Http\Controllers\Api\ContactController;

Route::get('blog', [BlogController::class, 'index']);
Route::get('blog/slug/{slug}', [BlogController::class, 'show']);

Route::get('event', [EventController::class, 'index']);
Route::get('event/slug/{slug}', [EventController::class, 'show']);


Route::post('contact' , [ContactController::class , 'store']);





