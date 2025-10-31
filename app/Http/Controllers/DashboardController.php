<?php

namespace App\Http\Controllers;

use Illuminate\View\View;
use App\Models\Produk;

class DashboardController extends Controller
{


    public function index(): View
    {
        $title = 'Dashboard';

        $produk = Produk::select('produk', 'stock')->get();

        $labels = $produk->pluck('produk');
        $stocks = $produk->pluck('stock');

        return view('dashboard', compact('title', 'labels', 'stocks'));
    }

}
