<?php

use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\InstructorController;
use App\Http\Controllers\Admin\StudentController;
use App\Http\Controllers\GenderController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\StateController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/
Route::get('/', [HomeController::class, 'index']);

Auth::routes();
//home
Route::get('/home', [HomeController::class, 'index'])->name('home');

//dashboard
Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

//state
Route::get('/state', [StateController::class, 'getStates'])->name('getState');

//state
Route::get('/gender', [GenderController::class, 'getGenders'])->name('getGender');


//instructor
Route::get('/instructor', [InstructorController::class, 'index'])->name('instructor');
Route::get('/instructor/data/{query?}', [InstructorController::class, 'data'])->name('instructor.data');
Route::post('/instructor/store', [InstructorController::class, 'store'])->name('instructor.store');
Route::get('/instructor/show/{user}', [InstructorController::class, 'show'])->name('instructor.show');
Route::post('/instructor/update/{user}', [InstructorController::class, 'update'])->name('instructor.update');
Route::DELETE('/instructor/destroy/{user}', [InstructorController::class, 'delete'])->name('instructor.delete');

//student
Route::get('/student', [StudentController::class, 'index'])->name('student');
Route::get('/student/data/{query?}', [StudentController::class, 'data'])->name('student.data');
Route::post('/student/store', [StudentController::class, 'store'])->name('student.store');
Route::get('/student/show/{user}', [StudentController::class, 'show'])->name('student.show');
Route::post('/student/update/{user}', [StudentController::class, 'update'])->name('student.update');
Route::DELETE('/student/destroy/{user}', [StudentController::class, 'delete'])->name('student.delete');

//tag
Route::get('/category', [CategoryController::class, 'index'])->name('category');
Route::get('/category/data/{query?}', [CategoryController::class, 'data'])->name('category.data');
Route::post('/category/store', [CategoryController::class, 'store'])->name('category.store');
Route::get('/category/show/{category}', [CategoryController::class, 'show'])->name('category.show');
Route::post('/category/update/{category}', [CategoryController::class, 'update'])->name('category.update');
Route::DELETE('/category/destroy/{category}', [CategoryController::class, 'delete'])->name('category.delete');
