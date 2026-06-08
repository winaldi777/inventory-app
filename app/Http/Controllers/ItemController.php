<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Item;
use Illuminate\Http\Request;

class ItemController extends Controller
{
    public function index()
    {
        //untuk mengambil semua data item beserta kategori terkait (eager loading)
        $items = Item::with('category')->get();

        //mengirim variabel $items ke view bernama 'items.index'
        return view('items.index', compact('items'));
        
    }

    public function create()
    {
        //mengambil semua kategori untuk pilihan di form
        $categories = Category::all();
        return view('items.create', compact('categories'));
    }

    public function store(Request $request)
    {
        //validasi data (PENTING untuk keamanan)
        $validated = $request->validate([
            'category_id' => 'required',
            'name' => 'required|max:255',
            'stock' => 'required|integer',
            'price' => 'required|numeric',

        ]);

        //simpan ke database
        \App\Models\Item::create($validated);

        //kembali ke halaman daftar barang dengan pesan sukses
        return redirect('/items')->with('success', 'Barang berhasil ditambahkan!');
    }
}
