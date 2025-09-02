<?php

use App\Models\User;
use App\Livewire\Dashboard;
use Illuminate\Support\Facades\Route;
use App\Livewire\Admin\UserManagement;
use App\Http\Controllers\AuthController;
use App\Livewire\Monitoring\Masterlist;
use App\Livewire\Pdl\Bookingdetail;
use App\Livewire\Pdl\BookingForm;
use App\Livewire\Pdl\Bookingrecord;
use App\Livewire\Pdl\Criminalrecord;
use App\Livewire\Pdl\Undertaking;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

// Route::get('/', function () {
//     return view('welcome');
// });
Route::middleware('guest:web')->group(function(){


    Route::get('/', function () {
        return view('back.pages.auth.login');
    })->name('login');

    Route::post('/custom-login', [AuthController::class,'customLogin'])->name('custom.login');
});



Route::middleware(['auth:web'],['revalidate'])->group(function() {


    #admin access only
    Route::prefix('admin-panel')->name('admin.')->group(function(){
        Route::get('/user-management', UserManagement::class)->name('user-management');
    });

    Route::prefix('monitoring-panel')->name('monitoring.')->group(function(){
        Route::get('/masterlist', Masterlist::class)->name('masterlist');
    });

    Route::prefix('encoder-panel')->name('pdl.')->group(function(){
        Route::get('/bookingform', BookingForm::class)->name('bookingform');
        Route::get('/bookingrecord', Bookingrecord::class)->name('bookingrecord');
        Route::get('/bookingdetail/{prison_number}', Bookingdetail::class)->name('bookingdetail');
        Route::get('/criminalrecord/{prison_number}', Criminalrecord::class)->name('criminalrecord');
        Route::get('/undertaking/{prison_number}', Undertaking::class)->name('undertaking');
    });

    Route::get('/dashboard', Dashboard::class)->name('dashboard');


});