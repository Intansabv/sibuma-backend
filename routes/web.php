<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\ExportController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
    return redirect('/admin/login');
});

// Admin routes
Route::prefix('admin')->group(function () {
    // Login
    Route::get('/login', function () {
        return view('admin.login');
    })->name('admin.login');

    Route::post('/login', function (Illuminate\Http\Request $request) {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        if (Auth::attempt($credentials)) {
            $user = Auth::user();
            
            if ($user->role !== 'admin') {
                Auth::logout();
                return back()->withErrors(['email' => 'Anda tidak memiliki akses admin.']);
            }

            $request->session()->regenerate();
            return redirect()->intended('/admin/dashboard');
        }

        return back()->withErrors([
            'email' => 'Email atau password salah.',
        ])->onlyInput('email');
    })->name('admin.login.post');

    Route::post('/logout', function (Illuminate\Http\Request $request) {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/admin/login');
    })->name('admin.logout');

    // Protected admin routes
    Route::middleware(['auth'])->group(function () {
        Route::get('/dashboard', [DashboardController::class, 'index'])->name('admin.dashboard');
        Route::get('/usaha', [DashboardController::class, 'usaha'])->name('admin.usaha');
        Route::get('/usaha/{id}', [DashboardController::class, 'detailUsaha'])->name('admin.usaha.detail');
        Route::get('/pendapatan', [DashboardController::class, 'pendapatan'])->name('admin.pendapatan');
        Route::get('/catatan', [DashboardController::class, 'catatan'])->name('admin.catatan');
        
        // Export
        Route::get('/export/pendapatan', [ExportController::class, 'exportPendapatan'])->name('admin.export.pendapatan');
        Route::get('/export/all', [ExportController::class, 'exportAll'])->name('admin.export.all');
    });
});
