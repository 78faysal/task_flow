<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Taskcontroller;

Route::apiResource('tasks', Taskcontroller::class);