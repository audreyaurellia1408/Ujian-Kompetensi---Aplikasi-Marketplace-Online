<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Category;
use App\Models\Order;
use Illuminate\Http\Request;

class BuyerController extends Controller
{
    /**
     * Menampilkan halaman utama / katalog produk untuk pembeli.
     * Dilengkapi dengan fitur pencarian nama produk dan filter kategori.
     */
    public function index(Request $request)
    {
        // Query dasar produk beserta relasi kategorinya
        $query = Product::with('category');

        // Fitur Pencarian berdasarkan Nama Produk
        if ($request->has('search') && $request->search != '') {
            $query->where('name', 'like', '%' . $request->search . '%');
        }

        // Fitur Filter berdasarkan Kategori Produk
        if ($request->has('category') && $request->category != '') {
            $query->where('category_id', $request->category);
        }

        // Ambil data produk yang sudah difilter dan semua daftar kategori
        $products = $query->get();
        $categories = Category::all();

        // Disesuaikan dengan struktur folder template penguji: resources/views/pages/front/index.blade.php
        return view('pages.front.index', compact('products', 'categories'));
    }

    /**
     * Menampilkan halaman detail produk berdasarkan ID produk.
     */
    public function show($id)
    {
        $product = Product::with('category')->findOrFail($id);

        // Disesuaikan dengan struktur folder template penguji: resources/views/pages/front/detail.blade.php
        return view('pages.front.detail', compact('product'));
    }

    /**
     * Memproses formulir pemesanan produk oleh pembeli.
     * Mengurangi jumlah stok produk secara otomatis jika pesanan berhasil.
     */
    public function storeOrder(Request $request, $id)
    {
        // Validasi input data pembeli
        $request->validate([
            'buyer_name'  => 'required|string|max:255',
            'buyer_phone' => 'required|string|max:20',
            'qty'         => 'required|integer|min:1',
        ]);

        $product = Product::findOrFail($id);

        // Memastikan jumlah pesanan tidak melebihi stok yang tersedia
        if ($product->stock < $request->qty) {
            return back()->with('error', 'Stok produk tidak mencukupi untuk jumlah pemesanan ini!');
        }

        // Hitung total harga pesanan
        $totalPrice = $product->price * $request->qty;

        // Menyimpan data pesanan ke database
        Order::create([
            'product_id'  => $product->id,
            'buyer_name'  => $request->buyer_name,
            'buyer_phone' => $request->buyer_phone,
            'qty'         => $request->qty,
            'total_price' => $totalPrice,
        ]);

        // Mengurangi stok produk secara otomatis
        $product->decrement('stock', $request->qty);

        return back()->with('success', 'Pemesanan berhasil dilakukan! Stok produk telah berkurang.');
    }
}