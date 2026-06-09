<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CartController extends Controller
{
    // 1. Memasukkan produk ke dalam keranjang
   public function addToCart(Product $product)
{
    $existingCart = Cart::where('user_id', Auth::id())
                        ->where('product_id', $product->id)
                        ->where('status', 'keranjang')
                        ->first();

    if ($existingCart) {
        $existingCart->increment('quantity');
    } else {
        Cart::create([
            'user_id' => Auth::id(),
            'product_id' => $product->id,
            'quantity' => 1,
            'status' => 'keranjang'
        ]);
    }

    // Ubah return-nya menjadi JSON agar tidak pindah halaman
    return response()->json(['success' => true, 'message' => 'Game berhasil masuk keranjang!']);
}

    // 2. Menampilkan halaman keranjang belanja & riwayat pinjam
    public function index()
    {
        // Ambil data yang masih di keranjang
        $cartItems = Cart::with('product')
                    ->where('user_id', Auth::id())
                    ->where('status', 'keranjang')
                    ->get();
                    
    $loanItems = Cart::with('product')
                    ->where('user_id', Auth::id())
                    ->where('status', '!=', 'keranjang')
                    ->get();

    return view('cart.index', compact('cartItems', 'loanItems'));
    }

    // 3. Proses mengajukan peminjaman (Checkout)
    public function checkout()
    {
        // Ubah status semua barang di keranjang user menjadi 'pending' (menunggu konfirmasi admin)
        Cart::where('user_id', Auth::id())
            ->where('status', 'keranjang')
            ->update(['status' => 'pending']);

        return redirect()->route('cart.index')->with('success', 'Peminjaman berhasil diajukan! Menunggu konfirmasi admin.');
    }

    // 4. Fitur Admin: Mengonfirmasi Peminjaman
    public function confirmLoan(Cart $cart)
    {
        // Kurangi stok produk asli
        $product = $cart->product;
        if ($product->stock >= $cart->quantity) {
            $product->decrement('stock', $cart->quantity);
            $cart->update(['status' => 'disetujui']);
            return redirect()->back()->with('success', 'Peminjaman berhasil dikonfirmasi!');
        }

        return redirect()->back()->with('error', 'Stok produk tidak mencukupi!');
    }

    public function removeFromCart($id)
{
    $cartItem = Cart::where('user_id', Auth::id())
                    ->where('id', $id) // ID data di tabel cart, bukan product_id
                    ->where('status', 'keranjang')
                    ->first();

    if ($cartItem) {
        $cartItem->delete();
        return redirect()->back()->with('success', 'Game berhasil dihapus dari keranjang.');
    }

    return redirect()->back()->with('error', 'Game tidak ditemukan.');
}

}