<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\UserController;    
use App\Http\Controllers\CompanyController;
use App\Http\Controllers\JobCategoryController;
use App\Http\Controllers\JobVacancyController;
use App\Http\Controllers\JobApplicationController;
//shared routes
Route::middleware(['auth','role:admin,company-owner'])->group(function () {
    route::get('/', [DashboardController::class, 'index'])->name('dashboard');


 
// job vacancies resource routes
route::resource('/job_vacancies', JobVacancyController::class);
route::post('/job_vacancies/{id}/restore', [JobVacancyController::class, 'restore'])->name('job_vacancies.restore');
// job applications resource routes
route::resource('/job_applications', JobApplicationController::class);
route::post('/job_applications/{id}/restore', [JobApplicationController::class, 'restore'])->name('job_applications.restore');

   
    // Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    // Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    // Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});
//company-owner specific routes
Route::middleware(['auth','role:company-owner'])->group(function () {
    // company specific routes
    route::get('/my_company', [CompanyController::class, 'show'])->name('my-company.show');
    route::get('/company/edit', [CompanyController::class, 'edit'])->name('my-company.edit');
    route::put('/company/update', [CompanyController::class, 'update'])->name('my-company.update');
});
//admin specific routes
Route::middleware(['auth','role:admin'])->group(function () {
       // user resource routes
    route::resource('/users', UserController::class);
    route::post('/users/{id}/restore', [UserController::class, 'restore'])->name('users.restore');
    // companies resource routes
route::resource('/companies', CompanyController::class);
route::post('/companies/{id}/restore', [CompanyController::class, 'restore'])->name('companies.restore');

// categories resource routes
route::resource('/job_categories', JobCategoryController::class);
route::post('/job_categories/{id}/restore', [JobCategoryController::class, 'restore'])->name('job_categories.restore');
});
// basic route for show in CompanyController

require __DIR__.'/auth.php';
