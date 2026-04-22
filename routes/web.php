<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\TeacherController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CategoryController;



Route::get('/', function () {
    return view('welcome');
});

Route::get('/category/index', [CategoryController::class, 'index'])->name('category.index');
Route::get('/category/create', [CategoryController::class, 'create'])->name('category.create');
Route::post('/category/store', [CategoryController::class, 'store'])->name('category.store');

// Product Routes
Route::get('/product/index', [ProductController::class, 'index'])->name('product.index');
Route::get('/product/create', [ProductController::class, 'create'])->name('product.create');
Route::post('/product/store', [ProductController::class, 'store'])->name('product.store');

Route::resource('students', StudentController::class);
Route::resource('teachers', TeacherController::class);

Route::get('/product/index', [categoryController::class, 'index'])->name('product.index');
Route::get('/product/create', [categoryController::class, 'create'])->name('product.create');


// 1. Kan waxaa loo isticmaalaa in lagu keydiyo xogta (Store)
Route::post('/category/store', [categoryController::class, 'store'])->name('category.store');

// 2. Kan waxaa loo isticmaalaa in lagu arko bogga lagu daro category-ga (Create)
Route::get('/category/create', [categoryController::class, 'create'])->name('category.create');

// 3. Kan waxaa loo isticmaalaa in lagu arko dhammaan liiska (Index)
Route::get('/category', [categoryController::class, 'index'])->name('category.index');

Route::get('/register', [AuthController::class, 'showRegister'])->name('showRegister');
Route::post('/register', [AuthController::class, 'register'])->name('register');

Route::get('/login', [AuthController::class, 'showLogin'])->name('showLogin');
Route::post('/login', [AuthController::class, 'login'])->name('login.attempt');



Route::get('/register', [AuthController::class, 'showRegister'])->name('showRegister');
Route::post('/register', [AuthController::class, 'register'])->name('register');

Route::get('/login', [AuthController::class, 'showLogin'])->name('showLogin');
Route::post('/login', [AuthController::class, 'login'])->name('login'); // Magaca 'login' ka dhig halkan

// 1. KAN AYAA KA MAQAN: Ku dar route-ka logout
Route::get('/logout', [AuthController::class, 'logout'])->name('logout');

// Dashboard ama Home
Route::get('/', [StudentController::class, 'index'])->name('students.index')->middleware('auth');



// Route::get('/register', [AuthController::class , 'showRegister'])->name('showRegister');
// Route::get('/logout', [AuthController::class , 'logout'])->name('logout');
// Route::post('/register', [AuthController::class , 'register'])->name('register');
// Route::get('/login', [AuthController::class , 'showLogin'])->name('showLogin');
// Route::post('/login', [AuthController::class , 'login'])->name('login');
// Route::get('/', [StudentController::class , 'index'])->name('students.index')->middleware('auth');
// Route::get('/create', [StudentController::class , 'create'])->name('students.create')->middleware('auth');;
// Route::post('/create', [StudentController::class , 'store'])->name('students.store')->middleware('auth');;
// Route::get('/student/{student}', [StudentController::class , 'show'])->name('students.show')->middleware('auth');;
// Route::get('/edit/{student}', [StudentController::class , 'edit'])->name('students.edit')->middleware('auth');;
// Route::post('/update/{student}', [StudentController::class , 'update'])->name('students.update')->middleware('auth');;
// Route::get('/delete/{student}', [StudentController::class , 'destroy'])->name('students.destroy')->middleware('auth');;
