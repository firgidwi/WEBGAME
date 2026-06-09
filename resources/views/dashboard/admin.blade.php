<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-950 text-white font-sans min-h-screen">

    <nav class="border-b border-white/5 px-8 py-6 flex justify-between items-center">
        <div class="flex gap-8 items-center">
            <h1 class="text-xl font-black tracking-tighter uppercase italic mr-4 text-transparent bg-clip-text bg-gradient-to-r from-purple-400 to-pink-600">ADMIN HUB</h1>
            <a href="{{ route('dashboard') }}" class="text-[10px] font-black uppercase tracking-widest text-white transition">Dashboard</a>
            <a href="{{ route('products.index') }}" class="text-[10px] font-black uppercase tracking-widest text-gray-500 hover:text-white transition">Produk Rental</a>
            <a href="{{ route('cart.index') }}" class="text-[10px] font-black uppercase tracking-widest text-gray-500 hover:text-white transition">Keranjang & Pinjaman</a>
        </div>
        
        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button type="submit" class="bg-red-900/30 hover:bg-red-600 text-red-500 hover:text-white px-4 py-2 rounded-lg transition font-bold text-xs">
                LOGOUT
            </button>
        </form>
    </nav>

    <div class="p-8 md:p-12 max-w-7xl mx-auto">
        <div class="mb-12">
            <h1 class="text-5xl font-black italic tracking-tighter">CONTROL PANEL</h1>
            <p class="text-gray-500 font-bold uppercase text-xs tracking-[0.2em] mt-2">MONITOR DATA SISTEM & PEMINJAMAN</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-12">
            <div class="relative p-8 rounded-3xl border border-white/5 bg-gray-900/50 backdrop-blur-md overflow-hidden">
                <div class="absolute inset-0 bg-gradient-to-br from-purple-600/20 to-transparent"></div>
                <h2 class="relative text-[10px] font-black text-purple-400 uppercase tracking-widest">Total Produk</h2>
                <p class="relative text-5xl font-black mt-4">{{ \App\Models\Product::count() }}</p>
            </div>
            <div class="relative p-8 rounded-3xl border border-white/5 bg-gray-900/50 backdrop-blur-md overflow-hidden">
                <div class="absolute inset-0 bg-gradient-to-br from-pink-600/20 to-transparent"></div>
                <h2 class="relative text-[10px] font-black text-pink-400 uppercase tracking-widest">Pending Invoices</h2>
                <p class="relative text-5xl font-black mt-4">{{ \App\Models\Cart::where('status', '!=', 'keranjang')->count() }}</p>
            </div>
            <div class="relative p-8 rounded-3xl border border-white/5 bg-gray-900/50 backdrop-blur-md overflow-hidden">
                <div class="absolute inset-0 bg-gradient-to-br from-green-600/20 to-transparent"></div>
                <h2 class="relative text-[10px] font-black text-green-400 uppercase tracking-widest">System Status</h2>
                <p class="relative text-xl font-black mt-6 uppercase">Operational</p>
            </div>
        </div>

        <div class="mb-12 flex gap-4">
            <a href="{{ route('products.create') }}" class="px-8 py-4 bg-white text-black font-black text-xs uppercase rounded-xl hover:bg-purple-500 hover:text-white transition-all">
                Tambah Produk Baru
            </a>
            <a href="{{ route('cart.index') }}" class="px-8 py-4 bg-gray-900 border border-white/10 text-white font-black text-xs uppercase rounded-xl hover:bg-white hover:text-black transition-all">
                Lihat Semua Transaksi
            </a>
        </div>

        <div class="bg-gray-900/30 border border-white/5 rounded-3xl p-8 backdrop-blur-md">
            <h3 class="text-xl font-black uppercase mb-8 tracking-tight">Status Peminjaman Game</h3>
            <div class="overflow-x-auto">
                <table class="w-full text-left">
                    <thead class="text-[10px] uppercase tracking-widest text-gray-500 border-b border-white/5">
    <tr>
        <th class="pb-4">Game</th> <th class="pb-4">Nama Game</th>
        <th class="pb-4">Total Disewa</th>
        <th class="pb-4">Stok Sisa</th>
    </tr>
</thead>
<tbody class="text-sm font-bold">
    @foreach($products as $product)
    <tr class="border-b border-white/5 hover:bg-white/5 transition">
        <td class="py-4">
            <img src="{{ asset('images/' . $product->image) }}" class="w-12 h-16 object-cover rounded-lg border border-white/10">
        </td>
        <td class="py-4">{{ $product->name }}</td>
        <td class="py-4 text-purple-400">
            {{ \App\Models\Cart::where('product_id', $product->id)->where('status', '!=', 'keranjang')->count() }} orang
        </td>
        <td class="py-4">{{ $product->stock }}</td>
    </tr>
    @endforeach
</tbody>
                </table>
            </div>
        </div>
    </div>

</body>
</html>