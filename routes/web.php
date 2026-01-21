<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\UserController;
use App\Http\Middleware\AdminMiddleware;
use App\Http\Middleware\UserMiddleware;
use Illuminate\Support\Facades\Route;


Route::get('/', function () {
    return redirect()->route('login');
});



Route::middleware('guest')->group(function () {
    Route::get('login', [UserController::class, 'login'])->name('login');
    Route::post('login', [UserController::class, 'loginauthenticate'])->name('login.authenticate');
    Route::get('register', [UserController::class, 'register'])->name('register');
    Route::post('register', [UserController::class, 'registerstore'])->name('register.store');
});



Route::middleware('auth')->group(function () {

    Route::middleware(AdminMiddleware::class)->group(function () {

        Route::get('/admin/dashboard', [AdminController::class, 'dashboard'])->name('admin.dashboard');
        Route::get('/admin/fetchdetail', [AdminController::class, 'fetchdetail'])->name('admin.fetchdetail');

        Route::get('admin/exportdata', [AdminController::class, 'exportdata'])->name('admin.exportdata');

        //Book
        Route::get('/admin/addbook', [AdminController::class, 'addbook'])->name('admin.addbook');
        Route::post('/admin/storebook', [AdminController::class, 'storebook'])->name('admin.storebook');
        Route::get('/admin/indexbook', [AdminController::class, 'indexbook'])->name('admin.indexbook');
        Route::get('/admin/fetchbooks', [AdminController::class, 'fetchbook'])->name('admin.fetchbook');
        Route::get('/admin/editbook/{id}', [AdminController::class, 'editbook'])->name('admin.editbook');
        Route::post('/admin/updatebook/{id}', [AdminController::class, 'updatebook'])->name('admin.updatebook');
        Route::delete('/admin/deletebook/{id}', [AdminController::class, 'deletebook'])->name('admin.deletebook');

        //User 
        Route::get('/admin/allusers', [AdminController::class, 'allregistereduser'])->name('admin.alluser');
        Route::get('/admin/fetchuser/list', [AdminController::class, 'fetchuser'])->name('admin.fetchuser');
        Route::get('/admin/edituser/{id}', [AdminController::class, 'edituser'])->name('admin.edituser');
        Route::post('/admin/updateuser/{id}', [AdminController::class, 'updateuser'])->name('admin.updateuser');
        Route::delete('/admin/deleteuser/{id}', [AdminController::class, 'deleteuser'])->name('admin.deleteuser');
        Route::get('/admin/user', [AdminController::class, 'namesearch'])->name('namesearch');


        //Records 
        Route::delete('/admin/deletebooking/{id}', [AdminController::class, 'deletebooking'])->name('admin.deletebooking');
        Route::get('/admin/fetchrecords/{id}', [AdminController::class, 'fetchrecords'])->name('admin.fetchrecords');
        Route::post('/admin/updaterecords/{id}', [AdminController::class, 'updaterecords'])->name('admin.updaterecords');
    });

    //Common Logout
    Route::get('/logout', [UserController::class, 'logout'])->name('logout');



    Route::middleware(UserMiddleware::class)->group(function () {
        // Student
        Route::get('/student/datepage', [StudentController::class, 'datepage'])->name('student.datepage');
        Route::post('student/datestore', [StudentController::class, 'datestore'])->name('student.datestore');
        Route::get('student/allbook', [StudentController::class, 'allbooks'])->name('student.allbook');
        Route::post('/student/searchbook', [StudentController::class, 'searchbook'])->name('student.searchbook');
        Route::get('/student/book/{id}', [StudentController::class, 'booking'])->name('student.booking');
        Route::post('/student/book/finalbooking/{id}', [StudentController::class, 'finalbooking'])
            ->name('student.finalbooking');
        Route::get('/student/issue/details/{id}', [StudentController::class, 'finaldetail'])->name('student.finaldetail');
        Route::get('/student/dashboard', [StudentController::class, 'studentdashboard'])->name('student.dashboard');
        Route::delete('/student/booking/delete/{id}', [StudentController::class, 'deletebooking'])->name('studnet.booking.delete');
    });
});
