<?php

use Illuminate\Support\Facades\Route;

use App\Models\Company;
use App\Models\Internship;
use App\Models\Application;
use App\Models\Report;
use App\Models\Grade;

use App\Http\Controllers\CompanyController;
use App\Http\Controllers\InternshipController;
use App\Http\Controllers\ApplicationController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\GradeController;

Route::get('/', function () {
    return redirect('/dashboard');
});

Route::get('/dashboard', function () {
    return view('dashboard', [
        'companies' => Company::count(),
        'internships' => Internship::count(),
        'applications' => Application::count(),
        'reports' => Report::count(),
        'grades' => Grade::count(),
    ]);
});

/*
|--------------------------------------------------------------------------
| COMPANY WEB CRUD
|--------------------------------------------------------------------------
*/

Route::get('/companies', [CompanyController::class, 'companiesPage']);
Route::get('/companies/create', [CompanyController::class, 'createPage']);
Route::post('/companies/store', [CompanyController::class, 'storeWeb']);
Route::get('/companies/edit/{id}', [CompanyController::class, 'editPage']);
Route::post('/companies/update/{id}', [CompanyController::class, 'updateWeb']);
Route::get('/companies/delete/{id}', [CompanyController::class, 'deleteWeb']);

/*
|--------------------------------------------------------------------------
| VIEW ONLY
|--------------------------------------------------------------------------
*/

Route::get('/internships', [InternshipController::class, 'internshipsPage']);
Route::get('/applications', [ApplicationController::class, 'applicationsPage']);
Route::get('/reports', [ReportController::class, 'reportsPage']);
Route::get('/grades', [GradeController::class, 'gradesPage']);