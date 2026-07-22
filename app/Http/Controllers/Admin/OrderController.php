<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    /**
     * Menampilkan daftar seluruh pesanan masuk dari pembeli
     * Memuat data nama pembeli, nomor HP, produk, jumlah, total harga, dan tanggal pesanan
     */
    public function index()
    {
        // Mengambil data pesanan beserta relasi produk
        $orders = Order::with('product')->latest()->get();

        return view('admin.orders.index', compact('orders'));
    }
}