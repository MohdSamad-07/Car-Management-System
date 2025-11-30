<?php
use App\Http\Controllers\CollegeStudentController;

Route::get('/add', [CollegeStudentController::class, 'showForm']);
Route::post('/students/store', [CollegeStudentController::class, 'add'])->name('students.store');
