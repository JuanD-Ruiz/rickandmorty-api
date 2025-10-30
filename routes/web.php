<?php

use App\Http\Controllers\Api\RickMorty\PersonajeController;
use Illuminate\Support\Facades\Route;


Route::get('/', [PersonajeController::class, 'index']);