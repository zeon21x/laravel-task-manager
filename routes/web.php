<?php

use App\Http\Controllers\TaskController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('tasks.index');
});

// One line registers index/create/store/edit/update/destroy.
// 'show' is excluded since this simple list view doesn't need a detail page.
Route::resource('tasks', TaskController::class)->except(['show']);
