<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TrainerController;

Route::get('/trainers/list', [TrainerController::class, 'index']);
