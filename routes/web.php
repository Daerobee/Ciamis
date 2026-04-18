<?php

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Route;
use App\Models\Sale;
use App\Models\User;
use App\Models\Production;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ProductionController;
use App\Http\Controllers\UserManagementController;
use App\Http\Controllers\StockController;
use App\Http\Controllers\SaleController;

Route::get('/', function () {
    return redirect('/login');
});

Route::view('/login', 'auth.login')->name('login');
Route::view('/register', 'auth.register');

Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout']);

Route::get('/admin/dashboard', function () {
    if (!Auth::check() || Auth::user()->role !== 'admin') {
        abort(403, 'Akses ditolak.');
    }

    $today = now()->toDateString();
    $todayProduction = Production::whereDate('tanggal', $today)->sum('jumlah_butir');
    $goodStock = Production::sum(DB::raw('jumlah_butir - telur_retak')) - Sale::sum('qty');
    $todaySales = Sale::whereDate('tanggal', $today)->sum('qty');

    return view('admin.dashboard', [
        'totalUsers' => User::count(),
        'todayProduction' => $todayProduction,
        'availableStock' => max($goodStock, 0),
        'todaySales' => $todaySales,
    ]);
})->middleware('auth');

Route::get('/user/dashboard', function () {
    if (!Auth::check() || Auth::user()->role !== 'user') {
        abort(403, 'Akses ditolak.');
    }

    $user = Auth::user();
    $totalSales = Sale::count();
    $totalProduction = Production::count();

    return view('user.dashboard', compact('user', 'totalSales', 'totalProduction'));
})->middleware('auth');
Route::get('/admin/productions', [ProductionController::class, 'index'])->middleware('auth');
Route::post('/admin/productions', [ProductionController::class, 'store'])->middleware('auth');
Route::get('/admin/users', [UserManagementController::class, 'index'])->middleware('auth');
Route::get('/admin/stocks', [StockController::class, 'index'])->middleware('auth');
Route::get('/admin/sales', [SaleController::class, 'index'])->middleware('auth');
Route::post('/admin/sales', [SaleController::class, 'store'])->middleware('auth');
