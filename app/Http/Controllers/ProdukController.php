<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ProdukController extends Controller
{
    private function getProdukData()
    { 
        return [
            [
                'id' => 1,
                'name' => 'Laptop ASUS VivoBook',
                'nama' => 'Laptop ASUS VivoBook',
                'price' => 7500000,
                'harga' => 7500000,
                'description' => 'Laptop ringan dengan prosesor Intel Core i5, cocok untuk produktivitas harian.',
                'deskripsi' => 'Laptop ringan dengan prosesor Intel Core i5, cocok untuk produktivitas harian.',
                'category' => 'Elektronik',
                'kategori' => 'Elektronik',
                'stock' => 10,
                'stok' => 10,
                'image' => 'https://picsum.photos/seed/laptop1/400/250',
                'gambar' => 'https://picsum.photos/seed/laptop1/400/250',
            ],
            [
                'id' => 2,
                'name' => 'MacBook Air M1',
                'nama' => 'MacBook Air M1',
                'price' => 14500000,
                'harga' => 14500000,
                'description' => 'Performa tangguh dengan chip Apple M1 dan daya tahan baterai luar biasa.',
                'deskripsi' => 'Performa tangguh dengan chip Apple M1 dan daya tahan baterai luar biasa.',
                'category' => 'Elektronik',
                'kategori' => 'Elektronik',
                'stock' => 5,
                'stok' => 5,
                'image' => 'https://picsum.photos/seed/laptop2/400/250',
                'gambar' => 'https://picsum.photos/seed/laptop2/400/250',
            ],
            [
                'id' => 3,
                'name' => 'Lenovo Legion 5',
                'nama' => 'Lenovo Legion 5',
                'price' => 18000000,
                'harga' => 18000000,
                'description' => 'Laptop gaming dengan kartu grafis RTX 3060 dan layar 165Hz.',
                'deskripsi' => 'Laptop gaming dengan kartu grafis RTX 3060 dan layar 165Hz.',
                'category' => 'Elektronik',
                'kategori' => 'Elektronik',
                'stock' => 3,
                'stok' => 3,
                'image' => 'https://picsum.photos/seed/laptop3/400/250',
                'gambar' => 'https://picsum.photos/seed/laptop3/400/250',
            ],
            [
                'id' => 4,
                'name' => 'Mouse Logitech MX Master 3',
                'nama' => 'Mouse Logitech MX Master 3',
                'price' => 1500000,
                'harga' => 1500000,
                'description' => 'Mouse nirkabel ergonomis terbaik untuk para profesional dan desainer.',
                'deskripsi' => 'Mouse nirkabel ergonomis terbaik untuk para profesional dan desainer.',
                'category' => 'Aksesoris',
                'kategori' => 'Aksesoris',
                'stock' => 20,
                'stok' => 20,
                'image' => 'https://picsum.photos/seed/mouse/400/250',
                'gambar' => 'https://picsum.photos/seed/mouse/400/250',
            ],
            [
                'id' => 5,
                'name' => 'Keyboard Keychron K2',
                'nama' => 'Keyboard Keychron K2',
                'price' => 1200000,
                'harga' => 1200000,
                'description' => 'Keyboard mekanikal wireless dengan layout 75% yang ringkas dan nyaman.',
                'deskripsi' => 'Keyboard mekanikal wireless dengan layout 75% yang ringkas dan nyaman.',
                'category' => 'Aksesoris',
                'kategori' => 'Aksesoris',
                'stock' => 12,
                'stok' => 12,
                'image' => 'https://picsum.photos/seed/keyboard/400/250',
                'gambar' => 'https://picsum.photos/seed/keyboard/400/250',
            ],
            [
                'id' => 6,
                'name' => 'Monitor LG UltraGear 27"',
                'nama' => 'Monitor LG UltraGear 27"',
                'price' => 4500000,
                'harga' => 4500000,
                'description' => 'Monitor gaming IPS 144Hz dengan waktu respons 1ms untuk pengalaman mulus.',
                'deskripsi' => 'Monitor gaming IPS 144Hz dengan waktu respons 1ms untuk pengalaman mulus.',
                'category' => 'Elektronik',
                'kategori' => 'Elektronik',
                'stock' => 8,
                'stok' => 8,
                'image' => 'https://picsum.photos/seed/monitor/400/250',
                'gambar' => 'https://picsum.photos/seed/monitor/400/250',
            ]
        ];
    }

    public function index(Request $request)
    {
        $produk = $this->getProdukData();
        
        if ($request->wantsJson() || $request->is('products')) {
            return response()->json($produk);
        }

        return view('produk.index', compact('produk'));
    }

    public function show($id)
    {
        $produk = collect($this->getProdukData())->firstWhere('id', (int)$id);

        if (!$produk) {
            abort(404);
        }

        return view('produk.show', compact('produk'));
    }
}