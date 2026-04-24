<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TransactionController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\ProfileController;
use App\Models\Product;
use App\Models\Customer;
use App\Models\Transaction;
use App\Models\TransactionDetail;
use Illuminate\Support\Facades\DB;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {

    $topProducts = DB::table('transaction_details')
        ->join('products', 'products.id', '=', 'transaction_details.product_id')
        ->select('products.name', DB::raw('SUM(qty) as total'))
        ->groupBy('products.name')
        ->orderByDesc('total')
        ->limit(5)
        ->get();

    $latestTransactions = Transaction::with('customer')
        ->orderBy('created_at', 'desc')
        ->limit(5)
        ->get();

    return view('dashboard', [
        'totalProduct' => Product::count(),
        'totalCustomer' => Customer::count(),
        'totalTransaction' => Transaction::count(),
        'totalRevenue' => Transaction::sum('total_price'),
        'topProducts' => $topProducts,
        'latestTransactions' => $latestTransactions,
    ]);
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::get('/transaksi', [TransactionController::class, 'index']);
    Route::post('/transaksi', [TransactionController::class, 'store']);

    Route::resource('products', ProductController::class);

    Route::resource('customers', CustomerController::class);

    Route::get('/laporan', [TransactionController::class, 'laporan']);
});

require __DIR__ . '/auth.php';
