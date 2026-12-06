<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\FavoriteController;
use App\Http\Controllers\FeedbackController;
use App\Http\Controllers\GroupController;
use App\Http\Controllers\InstrumentController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\SurveyController;

Route::get('/', [PageController::class, 'home'])->name('home');
Route::get('/types', [PageController::class, 'typesTools'])->name('typesTools');
Route::get('/survey', [PageController::class, 'survey'])->name('survey');
Route::post('/survey', [SurveyController::class, 'result'])->name('survey.result');

Route::get('/catalog', [InstrumentController::class, 'index'])->name('catalog');
Route::get('/tool/{id}', [InstrumentController::class, 'show'])->name('tool');

Route::get('/groups', [GroupController::class, 'index'])->name('groups');
Route::get('/group/{id}', [GroupController::class, 'show'])->name('group');

Route::get('/favourites', [FavoriteController::class, 'index'])->middleware('auth')->name('favourites');
Route::post('/favorite/toggle', [FavoriteController::class, 'toggle'])->middleware('throttle:20,1')->name('favorite.toggle');

Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register'])->middleware('throttle:auth');
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:auth');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::post('/feedback', [FeedbackController::class, 'store'])
    ->middleware(['auth', 'throttle:10,1'])->name('feedback.store');

Route::middleware(['admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [AdminController::class, 'index'])->name('index');
    Route::patch('/feedback/{id}/approve', [AdminController::class, 'approveFeedback'])->name('feedback.approve');
    Route::patch('/feedback/{id}/reject', [AdminController::class, 'rejectFeedback'])->name('feedback.reject');   
    Route::delete('/feedback/{id}', [AdminController::class, 'destroyFeedback'])->name('feedback.destroy');

    Route::get('/instruments', [AdminController::class, 'instrumentsIndex'])->name('instruments.index');
    Route::get('/instrument/create', [AdminController::class, 'createInstrument'])->name('instrument.create');
    Route::post('/instrument/store', [AdminController::class, 'storeInstrument'])->name('instrument.store');
    Route::get('/instrument/{id}/edit', [AdminController::class, 'editInstrument'])->name('instrument.edit');
    Route::put('/instrument/{id}', [AdminController::class, 'updateInstrument'])->name('instrument.update');
    Route::delete('/instrument/{id}', [AdminController::class, 'destroyInstrument'])->name('instrument.destroy');

    Route::get('/groups', [AdminController::class, 'groupsIndex'])->name('groups.index');
    Route::get('/group/create', [AdminController::class, 'createGroup'])->name('group.create');
    Route::post('/group/store', [AdminController::class, 'storeGroup'])->name('group.store');
    Route::get('/group/{id}/edit', [AdminController::class, 'editGroup'])->name('group.edit');
    Route::put('/group/{id}', [AdminController::class, 'updateGroup'])->name('group.update');
    Route::delete('/group/{id}', [AdminController::class, 'destroyGroup'])->name('group.destroy');
});
