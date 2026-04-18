<?php

namespace App\Http\Controllers;

use App\Models\Production;
use App\Models\Sale;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class StockController extends Controller
{
    public function index()
    {
        if (!Auth::check() || Auth::user()->role !== 'admin') {
            abort(403, 'Akses ditolak.');
        }

        $productionData = Production::select(
                'grade',
                DB::raw('SUM(jumlah_butir - telur_retak) as total_butir_baik'),
                DB::raw('SUM(telur_retak) as total_retak'),
                DB::raw('SUM(berat_total) as total_berat')
            )
            ->groupBy('grade')
            ->get()
            ->keyBy('grade');

        $salesData = Sale::select(
                'grade',
                DB::raw('SUM(qty) as total_terjual')
            )
            ->groupBy('grade')
            ->get()
            ->keyBy('grade');

        $grades = $productionData->keys();

        $stocks = $grades->map(function ($grade) use ($productionData, $salesData) {
            $prod = $productionData[$grade];
            $sold = $salesData[$grade]->total_terjual ?? 0;

            return (object) [
                'grade' => $grade,
                'total_butir_baik' => $prod->total_butir_baik - $sold,
                'total_retak' => $prod->total_retak,
                'total_berat' => $prod->total_berat,
                'total_terjual' => $sold,
            ];
        });

        $totalButirBaik = $stocks->sum('total_butir_baik');
        $totalRetak = $stocks->sum('total_retak');
        $totalBerat = $stocks->sum('total_berat');

        return view('admin.stocks.index', compact(
            'stocks',
            'totalButirBaik',
            'totalRetak',
            'totalBerat'
        ));
    }
}