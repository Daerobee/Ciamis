<?php

namespace App\Http\Controllers;

use App\Models\Sale;
use App\Models\Production;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class SaleController extends Controller
{
    public function index()
    {
        if (!Auth::check() || Auth::user()->role !== 'admin') {
            abort(403, 'Akses ditolak.');
        }

        $sales = Sale::orderBy('tanggal', 'desc')->orderBy('id', 'desc')->get();

        $grades = Production::select('grade')
            ->distinct()
            ->orderBy('grade')
            ->pluck('grade');

        return view('admin.sales.index', compact('sales', 'grades'));
    }

    public function store(Request $request)
    {
        if (!Auth::check() || Auth::user()->role !== 'admin') {
            abort(403, 'Akses ditolak.');
        }

        $request->validate([
            'tanggal' => 'required|date',
            'customer_name' => 'required|string|max:100',
            'grade' => 'required|string|max:20',
            'qty' => 'required|integer|min:1',
            'price_per_item' => 'required|numeric|min:0',
        ]);

        $totalStock = Production::where('grade', $request->grade)
            ->sum(DB::raw('jumlah_butir - telur_retak'));

        $totalSold = Sale::where('grade', $request->grade)->sum('qty');

        $availableStock = $totalStock - $totalSold;

        if ($request->qty > $availableStock) {
            return back()->withErrors([
                'qty' => 'Jumlah penjualan melebihi stok yang tersedia untuk grade tersebut.',
            ])->withInput();
        }

        Sale::create([
            'tanggal' => $request->tanggal,
            'customer_name' => $request->customer_name,
            'grade' => $request->grade,
            'qty' => $request->qty,
            'price_per_item' => $request->price_per_item,
            'total_price' => $request->qty * $request->price_per_item,
        ]);

        return redirect('/admin/sales')->with('success', 'Data penjualan berhasil ditambahkan.');
    }
}