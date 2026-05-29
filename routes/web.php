<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use App\Http\Controllers\ActivityController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\ClassSessionController;
use App\Http\Controllers\CheckInController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ManageSessionController;

Route::get('/', function () {
    return redirect()->route('dashboard');
});

Route::middleware(['auth'])->group(function () {
    
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    
});

Route::middleware(['auth', 'role:instructor,admin'])->group(function () {
    
    Route::get('/manage/sessions', [ManageSessionController::class, 'index'])->name('manage.sessions');
    Route::post('/manage/sessions', [ManageSessionController::class, 'store']);
    
    Route::post('/manage/activities', [ManageSessionController::class, 'storeActivity']);
    Route::post('/manage/rooms', [ManageSessionController::class, 'storeRoom']);
    
});
Route::get('/', function () {
    if (Auth::check()) {
        $role = Auth::user()->role;
        if ($role === 'admin') return redirect('/admin/users');
        if ($role === 'instructor') return redirect('/manage/sessions');
        return redirect('/dashboard');
    }
    return redirect('/login');
});

Route::get('/login', function () {
    if (Auth::check()) {
        return redirect('/');
    }
    return view('auth.login');
})->name('login');

Route::post('/login', function (Request $request) {
    $credentials = $request->validate([
        'email' => ['required', 'email'],
        'password' => ['required'],
    ]);

    if (Auth::attempt($credentials)) {
        $request->session()->regenerate();
        
        $role = Auth::user()->role;
        if ($role === 'admin') return redirect('/admin/users');
        if ($role === 'instructor') return redirect('/manage/sessions');
        return redirect('/dashboard');
    }

    return back()->withErrors([
        'email' => 'Las credenciales no coinciden con nuestros registros.',
    ])->onlyInput('email');
});

Route::post('/logout', function (Request $request) {
    Auth::logout();
    $request->session()->invalidate();
    $request->session()->regenerateToken();
    return redirect('/login');
})->name('logout');


Route::middleware(['auth'])->group(function () {

    Route::middleware(['role:client'])->group(function () {
        Route::get('/sessions', [ClassSessionController::class, 'index']);
        Route::post('/sessions/{session}/reserve', [ClassSessionController::class, 'reserve']);
        Route::get('/activities', [ActivityController::class, 'index']);
        Route::get('/checkin', function () { return view('checkins.create'); });
        Route::post('/checkin', CheckInController::class);
        Route::post('/sessions/{session}/cancel', [ClassSessionController::class, 'cancel'])->name('sessions.cancel');
    });

    Route::middleware(['role:instructor,admin'])->group(function () {
        Route::get('/manage/sessions', [ManageSessionController::class, 'index'])->name('manage.sessions');
        Route::post('/manage/sessions', [ManageSessionController::class, 'store']);
        
        Route::post('/manage/activities', [ManageSessionController::class, 'storeActivity']);
        Route::post('/manage/rooms', [ManageSessionController::class, 'storeRoom']);
    });

    Route::middleware(['role:admin'])->group(function () {
        Route::get('/admin/users', [AdminController::class, 'index']);
        Route::post('/admin/users', [AdminController::class, 'storeUser']);
    });

});