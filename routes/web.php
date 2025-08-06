<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;


Route::resource('players', PlayerController::class);
Route::resource('teams', TeamController::class);