<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-950 text-white font-sans min-h-screen selection:bg-purple-500/30">

    <nav class="border-b border-white/5 px-8 py-6 flex justify-between items-center bg-gray-950/50 backdrop-blur-xl sticky top-0 z-50">
        <div class="flex gap-8 items-center">
            <h1 class="text-xl font-black tracking-tighter uppercase italic mr-4 text-transparent bg-clip-text bg-gradient-to-r from-purple-400 to-pink-600">ADMIN HUB</h1>
            <a href="{{ route('dashboard') }}" class="text-[10px] font-black uppercase tracking-widest text-gray-500 hover:text-white transition">Dashboard</a>
            <a href="{{ route('products.index') }}" class="text-[10px] font-black uppercase tracking-widest text-white transition">Produk Rental</a>
            <a href="{{ route('cart.index') }}" class="text-[10px] font-black uppercase tracking-widest text-gray-500 hover:text-white transition">Keranjang & Pinjaman</a>
        </div>
        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button type="submit" class="bg-red-900/20 hover:bg-red-600 text-red-500 hover:text-white px-5 py-2 rounded-xl transition font-black text-[10px] uppercase">Logout</button>
        </form>
    </nav>

    <div class="p-8 md:p-12 max-w-7xl mx-auto">
        <div class="mb-12">
            <h1 class="text-5xl font-black italic tracking-tighter">CATALOG</h1>
            <p class="text-gray-500 font-bold uppercase text-xs tracking-[0.2em] mt-2">SISTEM MANAJEMEN ASET DIGITAL</p>
        </div>

        <div class="bg-gray-900/40 border border-white/5 rounded-[2rem] p-8 backdrop-blur-2xl shadow-2xl">
            
            <div class="flex flex-col sm:flex-row justify-between items-center gap-6 mb-10">
                <form action="{{ route('products.index') }}" method="GET" class="flex w-full sm:w-auto">
                    <input type="text" name="search" value="{{ $search ?? '' }}" placeholder="Cari game..." 
                        class="bg-gray-950 border border-white/10 text-white placeholder-gray-600 text-xs px-6 py-4 w-full sm:w-72 rounded-2xl focus:ring-2 focus:ring-purple-500/50 outline-none transition">
                </form>

                @if(Auth::user()->role === 'admin')
                    <a href="{{ route('products.create') }}" class="px-8 py-4 bg-gradient-to-r from-purple-600 to-indigo-600 text-white font-black text-[10px] uppercase rounded-2xl hover:scale-105 transition-all shadow-lg shadow-purple-500/20">
                        + Tambah Produk Baru
                    </a>
                @endif
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="text-[10px] uppercase tracking-widest text-gray-500 border-b border-white/5">
                            <th class="pb-6 pl-4">Game</th>
                            <th class="pb-6 text-center">Genre</th>
                            <th class="pb-6 text-center">Platform</th>
                            <th class="pb-6 text-center">Harga</th>
                            <th class="pb-6 text-center">Stok</th>
                            <th class="pb-6 text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="text-sm font-bold">
                        @forelse($products as $product)
                            <tr class="border-b border-white/5 hover:bg-white/[0.02] transition-colors group">
                                <td class="py-6 pl-4">
                                    <div class="text-white group-hover:text-purple-400 transition">{{ $product->name }}</div>
                                    <div class="text-[9px] text-gray-600 uppercase tracking-widest mt-1">{{ $product->developer }}</div>
                                </td>
                                <td class="py-6 text-center">
                                    <div class="flex justify-center gap-2">
                                        @foreach(explode(',', $product->genre ?? '') as $tag)
                                            <span class="bg-white/5 text-gray-400 text-[9px] px-3 py-1 rounded-full uppercase">{{ trim($tag) }}</span>
                                        @endforeach
                                    </div>
                                </td>
                                <td class="py-6 text-center text-lg opacity-50">{!! $product->os_windows ? '🪟' : '' !!} {!! $product->os_mac ? '🍎' : '' !!}</td>
                                <td class="py-6 text-center text-emerald-400">Rp {{ number_format($product->price) }}</td>
                                <td class="py-6 text-center {{ $product->stock > 0 ? 'text-white' : 'text-red-500' }}">{{ $product->stock }}</td>
                                <td class="py-6 text-center">
                                    @if(Auth::user()->role === 'admin')
                                        <div class="flex justify-center gap-2">
                                            <a href="{{ route('products.edit', $product->id) }}" class="px-4 py-2 bg-white/5 hover:bg-white/10 text-white rounded-lg text-[10px] uppercase font-black transition">Edit</a>
                                            <form action="{{ route('products.destroy', $product->id) }}" method="POST" onsubmit="return confirm('Yakin hapus game ini?')">
                                                @csrf @method('DELETE')
                                                <button class="px-4 py-2 bg-red-900/20 hover:bg-red-600 text-red-500 hover:text-white rounded-lg text-[10px] uppercase font-black transition">Delete</button>
                                            </form>
                                        </div>
                                    @else
                                        @if($product->stock > 0)
                                            <form action="{{ route('cart.add', $product->id) }}" method="POST">
                                                @csrf
                                                <button class="px-6 py-2 bg-white text-black text-[10px] font-black uppercase rounded-lg hover:bg-purple-500 hover:text-white transition">Sewa</button>
                                            </form>
                                        @else
                                            <span class="text-[10px] text-red-500 font-bold uppercase tracking-widest">Habis</span>
                                        @endif
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="6" class="text-center py-20 text-gray-500 text-xs italic tracking-widest">KATALOG KOSONG.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</body>
</html>