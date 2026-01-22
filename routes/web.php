<?php
  
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;
  
Route::controller(UserController::class)->group(function(){
    Route::get('users', 'index')->name('users.index');
    Route::post('users/import', 'import')->name('users.import');
     
});