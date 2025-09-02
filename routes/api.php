<?php

use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\Auth\RegisteredUserController;
use App\Http\Controllers\NoteController;
use App\Http\Controllers\UserController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::post('/register', [RegisteredUserController::class, 'store']);
Route::post('/login', [AuthenticatedSessionController::class, 'store']);

Route::middleware('auth:sanctum')->group(function (){
    Route::post('/logout', [AuthenticatedSessionController::class, 'destroy']);
    Route::get('/notes',[NoteController::class,'index']);
    Route::post('/notes',[NoteController::class,'store']);
    Route::get('/notes/{note}',[NoteController::class, 'show']);
    Route::put('/notes/{note}',[NoteController::class, 'update']);
    Route::delete('/notes/{note}', [NoteController::class, 'destroy']);
    Route::put('/user/profile', [UserController::class, 'updateProfile']);

});
