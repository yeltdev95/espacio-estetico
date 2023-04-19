<?php

    use App\Http\Controllers\IndexController;
    use Illuminate\Support\Facades\Route;

Route::get('/',[IndexController::class,'index'])->name('index');
Route::get('masoterapist',[IndexController::class,'masoterapistView'])->name('masoterapist');
Route::get('contact',[IndexController::class,'contactView'])->name('contact');
Route::get('clear-face',[IndexController::class,'clearView'])->name('clear');
