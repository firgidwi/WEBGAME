<nav class="max-w-7xl mx-auto mb-12 flex items-center gap-8 text-[10px] font-bold uppercase tracking-[0.2em] text-gray-500">
    
    @if(Auth::user()->role === 'admin')
        <h1 class="text-lg font-black tracking-tighter uppercase italic mr-4 text-transparent bg-clip-text bg-gradient-to-r from-purple-400 to-pink-600">
            ADMIN HUB
        </h1>
    @else
        <h1 class="text-lg font-black tracking-tighter uppercase italic mr-4 text-transparent bg-clip-text bg-gradient-to-r from-purple-400 to-pink-600">
            RENTAL APP
        </h1>
    @endif

    <a href="{{ route('dashboard') }}" class="hover:text-white transition">Dashboard</a>
    
    @if(Auth::user()->role === 'pembeli')
        <a href="{{ route('cart.index') }}" class="text-white border-b border-white">Peminjaman</a>
    @endif
    
    @if(Auth::user()->role === 'admin')
        <a href="{{ route('products.index') }}" class="hover:text-white transition">Kelola Produk</a>
    @endif

    <form method="POST" action="{{ route('logout') }}" class="ml-auto">
        @csrf
        <button type="submit" class="hover:text-red-500 transition">Logout</button>
    </form>
</nav>