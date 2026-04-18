<?php

namespace App\Http\Controllers;

use App\Models\Production;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ProductionController extends Controller
{
    public function index()
    {
        if (!Auth::check() || Auth::user()->role !== 'admin') {
            abort(403, 'Akses ditolak.');
        }

        $productions = Production::orderBy('tanggal', 'desc')->get();

        return view('admin.productions.index', compact('productions'));
    }

    public function store(Request $request)
    {
        if (!Auth::check() || Auth::user()->role !== 'admin') {
            abort(403, 'Akses ditolak.');
        }

        $request->validate([
            'tanggal' => 'required|date',
            'kandang' => 'required|string|max:100',
            'grade' => 'required|string|max:20',
            'jumlah_butir' => 'required|integer|min:0',
            'berat_total' => 'required|numeric|min:0',
            'telur_retak' => 'required|integer|min:0',
        ]);

        Production::create([
            'tanggal' => $request->tanggal,
            'kandang' => $request->kandang,
            'grade' => $request->grade,
            'jumlah_butir' => $request->jumlah_butir,
            'berat_total' => $request->berat_total,
            'telur_retak' => $request->telur_retak,
        ]);

        return redirect('/admin/productions')->with('success', 'Data produksi berhasil ditambahkan.');
    }
}