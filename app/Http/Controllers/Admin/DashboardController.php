<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Category;
use App\Models\Order;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    /**
     * Menampilkan halaman dashboard admin beserta ringkasan total data
     */
    public function index()
    {
        $totalProducts   = Product::count();
        $totalCategories = Category::count();
        $totalOrders     = Order::count();

        // Otomatis mengecek lokasi view di folder template penguji
        if (view()->exists('pages.admin.dashboard')) {
            return view('pages.admin.dashboard', compact('totalProducts', 'totalCategories', 'totalOrders'));
        }

        if (view()->exists('pages.dashboard')) {
            return view('pages.dashboard', compact('totalProducts', 'totalCategories', 'totalOrders'));
        }

        return view('admin.dashboard', compact('totalProducts', 'totalCategories', 'totalOrders'));
    }
}