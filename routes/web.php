<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\backend\BackendController;

Route::get('/', function () {
    return view('welcome');
});

// Route::get('/dashboard', function () {
//     return view('dashboard');
// })->middleware(['auth'])->name('dashboard');
Route::get("/dashboard",[BackendController::class,'dashboard'])->name("dashboard");

Route::get("/viewproducts",[BackendController::class, 'viewproducts'])->name("viewproducts");

Route::get("/addproducts",[BackendController::class, 'addproducts']);

Route::post("/stroeproduct",[BackendController::class, 'stroeproduct'])->name("stroeproduct");

Route::get("/editproductpage/{id}",[BackendController::class, 'editproductpage'])->name("editproductpage");
Route::post("/updateproduct/{id}",[BackendController::class, 'updateproduct'])->name("updateproduct");

Route::get("/deleteproduct/{id}",[BackendController::class, 'deleteproduct'])->name("deleteproduct");
