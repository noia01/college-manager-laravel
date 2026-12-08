<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\GroupController;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::get('/groups', fn () => \App\Models\Group::orderBy('name')->get());
Route::post('/groups', [GroupController::class, 'apiStore']);
