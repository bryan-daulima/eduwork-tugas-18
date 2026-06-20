<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;

class DashboardController extends Controller
{
    /**
     * Tampilkan dashboard utama dengan ringkasan informasi:
     * jumlah produk, jumlah kategori, dan jumlah klik produk.
     */
    public function index()
    {
        $totalProducts = Product::count();
        $totalCategories = Category::count();
        $totalClicks = (int) Product::sum('clicks');

        return view('dashboard', compact(
            'totalProducts',
            'totalCategories',
            'totalClicks'
        ));
    }
}
