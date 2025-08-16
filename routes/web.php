<?php

use App\Http\Controllers\Apps\PermissionManagementController;
use App\Http\Controllers\Apps\RoleManagementController;
use App\Http\Controllers\Apps\UserManagementController;
use App\Http\Controllers\Auth\SocialiteController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\FormController;
use Illuminate\Support\Facades\Route;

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

Route::middleware(['auth'])->group(function () {

    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');


    Route::name('user-management.')->group(function () {
        Route::resource('/user-management/users', UserManagementController::class);
        Route::resource('/user-management/roles', RoleManagementController::class);
        Route::resource('/user-management/permissions', PermissionManagementController::class);
    });

    Route::get('/homepage', function () {
        return view('pages.homepage');
    })->name('homepage');

    Route::get('/features', function () {
        return view('pages.features');
    })->name('features');

    Route::get('/contact', function () {
        return view('pages.contact');
    })->name('contact');

    Route::get('/about', function () {
        return view('pages.about');
    })->name('about');

    Route::get('/browse-surveys', function () {
        return view('pages.browse-surveys');
    })->name('browse-surveys');

    // Forms CRUD
    Route::resource('forms', FormController::class);
    // View responses (auth)
    Route::get('forms/{form}/responses', [FormController::class, 'responses'])->name('forms.responses');
    // Finalize form (owner only)
    Route::post('forms/{form}/finalize', [FormController::class, 'finalize'])->name('forms.finalize');
});

Route::get('/error', function () {
    abort(500);
});


Route::get('/auth/redirect/{provider}', [SocialiteController::class, 'redirect']);

require __DIR__ . '/auth.php';

// Public route to answer a form and submit
Route::get('forms/{form}/answer', [FormController::class, 'answer'])->name('forms.answer');
Route::post('forms/{form}/answer', [FormController::class, 'submitAnswer'])->name('forms.submitAnswer');

Route::get('/', function () {
    return redirect()->route('login');
});
