<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\CaseController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\KnowledgeController;
use App\Http\Controllers\UserController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Illuminate\Validation\Rule;

Route::view('/', 'home')->name('home');
Route::view('/about', 'about')->name('about');
Route::view('/services', 'services')->name('services');
Route::view('/help', 'help')->name('help');
Route::post('/legal-assistant', [KnowledgeController::class, 'answer'])->middleware('throttle:30,1')->name('legal-assistant.answer');
Route::get('/references', [KnowledgeController::class, 'sources'])->name('knowledge.sources');
Route::get('/references/dataset', [KnowledgeController::class, 'dataset'])->name('knowledge.dataset');
Route::redirect('/legal-assistant/sources', '/references');
Route::redirect('/legal-assistant/dataset', '/references/dataset');
Route::post('/language', function (Request $request) {
    $data = $request->validate(['locale' => ['required', Rule::in(['id', 'en'])]]);
    $request->session()->put('locale', $data['locale']);

    return back();
})->name('language');

Route::middleware('guest')->group(function () {
    Route::view('/login', 'auth.login')->name('login');
    Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:5,1')->name('login.store');
    Route::view('/register', 'auth.register')->name('register');
    Route::post('/register', [AuthController::class, 'register'])->middleware('throttle:5,1')->name('register.store');
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::get('/dashboard', DashboardController::class)->name('dashboard');
    Route::get('/cases/create', [CaseController::class, 'create'])->name('cases.create');
    Route::post('/cases', [CaseController::class, 'store'])->name('cases.store');
    Route::get('/cases/{case}', [CaseController::class, 'show'])->name('cases.show');
    Route::patch('/cases/{case}', [CaseController::class, 'update'])->name('cases.update');
    Route::get('/documents/{document}', [CaseController::class, 'download'])->name('documents.download');
    Route::get('/admin/users', [UserController::class, 'index'])->name('admin.users');
    Route::patch('/admin/users/{user}', [UserController::class, 'update'])->name('admin.users.update');
});
