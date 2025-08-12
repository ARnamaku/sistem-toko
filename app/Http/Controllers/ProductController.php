<?php

namespace App\Http\Controllers;

use App\Models\Product; // Menggunakan model Product
use Illuminate\Http\Request;

class ProductController extends Controller
{
    // Fungsi untuk menampilkan halaman daftar produk
    public function index()
    {
        $products = Product::all(); // Ambil semua data produk
        return view('produk.index', compact('products')); // Kirim data ke view
    }

    // Fungsi untuk menampilkan form tambah produk
    public function create()
    {
        return view('produk.create');
    }

    // Fungsi untuk menyimpan produk baru ke database
    public function store(Request $request)
    {
        // Validasi input
        $request->validate([
            'name' => 'required|string|max:255',
            'selling_price' => 'required|numeric',
            'purchase_price' => 'required|numeric',
            'stock' => 'required|integer',
        ]);

        Product::create($request->all()); // Simpan data ke tabel products

        return redirect()->route('produk.index')->with('success', 'Produk berhasil ditambahkan.');
    }

    // Fungsi untuk menampilkan form edit produk
    public function edit(Product $produk)
    {
        return view('produk.edit', compact('produk'));
    }

    // Fungsi untuk memperbarui data produk di database
    public function update(Request $request, Product $produk)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'selling_price' => 'required|numeric',
            'purchase_price' => 'required|numeric',
            'stock' => 'required|integer',
        ]);

        $produk->update($request->all());

        return redirect()->route('produk.index')->with('success', 'Produk berhasil diperbarui.');
    }

    // Fungsi untuk menghapus produk
    public function destroy(Product $produk)
    {
        $produk->delete();

        return redirect()->route('produk.index')->with('success', 'Produk berhasil dihapus.');
    }
}