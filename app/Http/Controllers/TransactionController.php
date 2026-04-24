<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\Product;
use App\Models\Customer;
use App\Models\Transaction;
use App\Models\TransactionDetail;

class TransactionController extends Controller
{
    public function store(Request $request)
    {
        $transaction = Transaction::create([
            'customer_id' => $request->customer_id,
            'total_price' => 0,
            'transaction_date' => now()
        ]);

        $total = 0;

        if (!$request->products) {
            return back()->with('error', 'Keranjang kosong');
        }

        foreach ($request->products as $item) {
            $product = Product::find($item['id']);

            if ($item['qty'] > $product->stock) {
                return back()->with('error', 'Stok tidak cukup');
            }

            TransactionDetail::create([
                'transaction_id' => $transaction->id,
                'product_id' => $product->id,
                'qty' => $item['qty'],
                'price' => $product->price
            ]);

            $product->stock -= $item['qty'];
            $product->save();

            $total += $product->price * $item['qty'];
        }

        $transaction->update([
            'total_price' => $total
        ]);

        return redirect()->back()->with('success', 'Transaksi berhasil');
    }

    public function index()
    {
        $products = Product::all();
        $customers = Customer::all();

        return view('transaksi.index', compact('products', 'customers'));
    }

    public function laporan(Request $request)
    {
        $filter = $request->filter;

        $query = Transaction::with('customer');

        if ($filter == 'today') {
            $query->whereDate('transaction_date', today());
        }

        if ($filter == 'week') {
            $query->whereBetween('transaction_date', [
                now()->startOfWeek(),
                now()->endOfWeek()
            ]);
        }

        if ($filter == 'month') {
            $query->whereMonth('transaction_date', now()->month);
        }

        if ($request->start_date && $request->end_date) {
            $query->whereDate('transaction_date', '>=', $request->start_date)
                ->whereDate('transaction_date', '<=', $request->end_date);
        }

        $transactions = $query->get();

        $topProducts = DB::table('transaction_details')
            ->join('products', 'products.id', '=', 'transaction_details.product_id')
            ->select('products.name', DB::raw('SUM(qty) as total_qty'))
            ->groupBy('products.name')
            ->orderByDesc('total_qty')
            ->limit(5)
            ->get();

        $topCustomers = DB::table('transactions')
            ->join('customers', 'customers.id', '=', 'transactions.customer_id')
            ->select('customers.name', DB::raw('COUNT(transactions.id) as total_transaksi'))
            ->groupBy('customers.name')
            ->orderByDesc('total_transaksi')
            ->limit(5)
            ->get();

        return view('laporan.index', compact(
            'transactions',
            'topProducts',
            'topCustomers'
        ));
    }
}
