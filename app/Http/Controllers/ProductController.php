<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;


class ProductController extends Controller
{
    // 1. Menampilkan semua produk (Bisa dilihat Admin & Pembeli)
    public function index(Request $request)
    {
        $search = $request->query('search');
        
        // Fitur Pencarian / Search Data Produk
        if ($search) {
            $products = Product::where('name', 'LIKE', "%{$search}%")
                               ->orWhere('description', 'LIKE', "%{$search}%")
                               ->get();
        } else {
            $products = Product::all();
        }

        return view('products.index', compact('products', 'search'));
    }

    // 2. Menampilkan halaman tambah produk (Hanya Admin)
    public function create()
    {
        return view('products.create');
    }

    // 3. Menyimpan produk baru ke database (Hanya Admin)
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'price' => 'required|numeric',
            'stock' => 'required|numeric',
            'genre' => 'nullable|string',
            'developer' => 'nullable|string',
            'publisher' => 'nullable|string',
            'release_date' => 'nullable|date',
            'review_status' => 'nullable|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048', // TAMBAHAN: Validasi File Gambar
        ]);

        $imageName = null;
        // TAMBAHAN: Proses upload gambar ke folder public/images jika ada file masuk
        if ($request->hasFile('image')) {
            $imageName = time() . '.' . $request->image->extension();
            $request->image->move(public_path('images'), $imageName);
        }

        Product::create([
            'name' => $request->name,
            'description' => $request->description,
            'price' => $request->price,
            'stock' => $request->stock,
            'image' => $imageName, // TAMBAHAN: Simpan nama file gambar ke database
            'genre' => $request->genre,
            'developer' => $request->developer,
            'publisher' => $request->publisher,
            'release_date' => $request->release_date,
            'review_status' => $request->review_status ?? 'Sangat Positif',
            'os_windows' => $request->has('os_windows'),
            'os_mac' => $request->has('os_mac'),
        ]);

        return redirect()->route('products.index')->with('success', 'Produk ala Steam berhasil ditambahkan!');
    }

    // 4. Menampilkan halaman ubah produk (Hanya Admin)
    public function edit(Product $product)
    {
        return view('products.edit', compact('product'));
    }

    // 5. Menyimpan perubahan data produk (Hanya Admin)
    public function update(Request $request, Product $product)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'price' => 'required|numeric',
            'stock' => 'required|numeric',
            'genre' => 'nullable|string',
            'developer' => 'nullable|string',
            'publisher' => 'nullable|string',
            'release_date' => 'nullable|date',
            'review_status' => 'nullable|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048', // TAMBAHAN: Validasi Edit Gambar
        ]);

        $imageName = $product->image; // Default pakai nama file gambar lama
        
        // TAMBAHAN: Jika ada file gambar baru diupload saat edit
        if ($request->hasFile('image')) {
            // Hapus file fisik gambar lama dari server biar storage nggak penuh sampah file
            if ($product->image && file_exists(public_path('images/' . $product->image))) {
                unlink(public_path('images/' . $product->image));
            }
            // Upload file gambar baru
            $imageName = time() . '.' . $request->image->extension();
            $request->image->move(public_path('images'), $imageName);
        }

        $product->update([
            'name' => $request->name,
            'description' => $request->description,
            'price' => $request->price,
            'stock' => $request->stock,
            'image' => $imageName,
            'genre' => $request->genre,
            'developer' => $request->developer,
            'publisher' => $request->publisher,
            'release_date' => $request->release_date,
            
            // PERBAIKAN DI SINI:
            // Gunakan status dari form, jika tidak ada (null), pakai status lama yang ada di database
            'review_status' => $request->review_status ?? $product->review_status ?? 'Sangat Positif',
            
            'os_windows' => $request->has('os_windows'),
            'os_mac' => $request->has('os_mac'),
        ]);

        return redirect()->route('products.index')->with('success', 'Produk Steam berhasil diperbarui!');
    }

    // 6. Menghapus produk dari database (Hanya Admin)
    public function destroy(Product $product)
    {
        // TAMBAHAN: Otomatis hapus gambar di folder public/images saat data produk dihapus permanen
        if ($product->image && file_exists(public_path('images/' . $product->image))) {
            unlink(public_path('images/' . $product->image));
        }

        $product->delete();

        return redirect()->route('products.index')->with('success', 'Produk berhasil dihapus!');
    }

   public function getProductsForApi()
{
    $products = \App\Models\Product::all();
    return response()->json([
        'status' => 'success',
        'data' => $products
    ], 200);
}
}