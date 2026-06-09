<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index(Request $request)
{
    $user = Auth::user();

    // Ambil data produk untuk digunakan di kedua tampilan (admin & pembeli)
    $products = Product::all();

    // 1. Logika untuk Admin
    if ($user->role === 'admin') {
        // Kirim variabel $products ke view admin
        return view('dashboard.admin', compact('products'));
    }

    // 2. Logika untuk Pembeli
    if ($request->has('search') && $request->search != '') {
        $products = Product::where('name', 'LIKE', '%' . $request->search . '%')->get();
    }

    return view('dashboard', compact('products'));
}
}