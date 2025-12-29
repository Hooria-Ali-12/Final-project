<?php
use App\Http\Controllers\AuthController;
use App\Http\Controllers\LostItemController;
use App\Http\Controllers\FoundItemController;

Route::get('/', function(){ return view('welcome'); });

// Auth routes
Route::get('/login',[AuthController::class,'loginForm']);
Route::post('/login',[AuthController::class,'login']);
Route::get('/register',[AuthController::class,'registerForm']);
Route::post('/register',[AuthController::class,'register']);
Route::get('/logout',[AuthController::class,'logout']);

//user must be logged in
Route::middleware('auth')->group(function(){
    Route::get('/lost-items',[LostItemController::class,'index']);
    Route::post('/lost-items',[LostItemController::class,'store']);
    Route::get('/lost-items/{id}', [LostItemController::class,'show']);          // Detail
    Route::get('/lost-items/edit/{id}', [LostItemController::class,'edit']);     // Edit form
    Route::put('/lost-items/update/{id}', [LostItemController::class, 'update']);
    Route::get('/lost-items/delete/{id}', [LostItemController::class, 'destroy']);


    
    Route::get('/found-items',[FoundItemController::class,'index']);
    Route::post('/found-items',[FoundItemController::class,'store']);
    Route::get('/found-items/{id}', [FoundItemController::class,'show']);          // Detail
    Route::get('/found-items/edit/{id}', [FoundItemController::class,'edit']);     // Edit form
    Route::put('/found-items/update/{id}', [FoundItemController::class,'update']); // Update action
    Route::get('/found-items/delete/{id}', [FoundItemController::class, 'destroy']);


});
