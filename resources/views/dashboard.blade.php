<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        .no-scrollbar::-webkit-scrollbar { display: none; }
    </style>
</head>
<body class="bg-gray-950 text-white font-sans">

    <nav class="sticky top-0 z-50 p-8 flex justify-between items-center border-b border-white/5 bg-gray-950/80 backdrop-blur-md">
        <h1 class="text-2xl font-black tracking-tighter uppercase italic text-transparent bg-clip-text bg-gradient-to-r from-white to-purple-400">
            RENTAL HUB
        </h1>
        <div class="flex gap-8 items-center font-bold text-sm">
            <a href="#" class="opacity-60 hover:opacity-100 hover:text-purple-400 transition">BROWSE</a>
            <a href="{{ route('cart.index') }}" class="relative group p-2 rounded-full hover:bg-white/5 transition">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 group-hover:text-purple-500 transition" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z" />
                </svg>
            </a>
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="bg-white/5 hover:bg-red-600 text-white hover:text-white px-5 py-2 rounded-full transition font-bold text-xs border border-white/10">
                    LOGOUT
                </button>
            </form>
        </div>
    </nav>

    <header class="relative py-24 px-8 text-center overflow-hidden">
        <div class="absolute inset-0 flex justify-center opacity-30 pointer-events-none">
            <div class="w-96 h-96 bg-purple-600 rounded-full blur-[150px]"></div>
        </div>
        
        <h2 class="relative text-7xl md:text-8xl font-black italic tracking-tighter mb-8 leading-tight">
            MAIN GAME TERBARU, <br> 
            <span class="text-transparent bg-clip-text bg-gradient-to-r from-purple-400 to-pink-600">TANPA HARUS BELI MAHAL.</span>
        </h2>
        
        <p class="text-gray-400 mb-10 max-w-lg mx-auto font-medium">Akses perpustakaan game premium hanya dengan sistem sewa yang simpel dan aman.</p>

        <form action="{{ route('dashboard') }}" method="GET" class="relative w-full max-w-xl mx-auto group">
            <div class="absolute -inset-1 bg-gradient-to-r from-purple-600 to-pink-600 rounded-2xl blur opacity-25 group-hover:opacity-75 transition duration-500"></div>
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari judul game..." 
                class="relative w-full bg-gray-900 border border-white/10 text-white rounded-2xl py-5 px-8 outline-none focus:border-purple-500 transition-all placeholder:text-gray-600">
            <button type="submit" class="absolute right-2 top-2 bottom-2 bg-gradient-to-r from-purple-600 to-pink-600 px-8 rounded-xl font-bold text-sm hover:scale-105 transition-all">
                SEARCH
            </button>
        </form>
    </header>

   <section class="px-8 md:px-12 py-12">
        <h3 class="text-sm font-black uppercase text-purple-500 mb-8 tracking-[0.2em] flex items-center gap-3">
            <span class="w-2 h-2 rounded-full bg-purple-500 animate-pulse"></span> Trending This Week
        </h3>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
            <div class="relative h-72 rounded-3xl overflow-hidden group border border-white/5 hover:border-purple-500/50 transition-all duration-500">
                <img src="https://images.weserv.nl/?url=https://shared.fastly.steamstatic.com/store_item_assets/steam/apps/1217060/dd6c1906d262c38c183ccd711f192db187b5103f/header.jpg" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-700">
                <div class="absolute inset-0 bg-gradient-to-t from-gray-950 via-gray-950/40 to-transparent p-8 flex flex-col justify-end">
                    <h4 class="text-3xl font-black italic">TOP RATED</h4>
                    <p class="text-gray-400">Pilihan game terbaik minggu ini.</p>
                </div>
            </div>
            <div class="relative h-72 rounded-3xl overflow-hidden group border border-white/5 hover:border-purple-500/50 transition-all duration-500">
                <img src="https://images.weserv.nl/?url=https://shared.fastly.steamstatic.com/store_item_assets/steam/apps/1118520/277ab7a2ad1bbce0f4837bb37a3c86d109bd5258/header.jpg" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-700">
                <div class="absolute inset-0 bg-gradient-to-t from-gray-950 via-gray-950/40 to-transparent p-8 flex flex-col justify-end">
                    <h4 class="text-3xl font-black italic">NEW RELEASE</h4>
                    <p class="text-gray-400">Jelajahi petualangan baru hari ini.</p>
                </div>
            </div>
        </div>
    </section>

 <main class="p-8 md:p-12">
    <h3 class="text-2xl font-bold mb-10">KOLEKSI GAME TERSEDIA</h3>
    <div class="grid grid-cols-1 md:grid-cols-3 lg:grid-cols-5 gap-8">
        @forelse($products as $product)
            <div class="group relative cursor-pointer">
                <div class="aspect-[3/4] rounded-2xl overflow-hidden bg-gray-900 border border-white/10 relative transition-all group-hover:scale-[1.02] group-hover:border-purple-500/50">
                    <img src="{{ asset('images/' . $product->image) }}" class="w-full h-full object-cover">
                    <div class="absolute inset-0 bg-gradient-to-t from-black/90 via-black/40 to-transparent opacity-0 group-hover:opacity-100 transition-opacity p-6 flex flex-col justify-end">
                        <p class="text-xs text-purple-400 font-bold uppercase mb-2">Available Now</p>
                        <p class="text-sm text-gray-300 line-clamp-3 mb-4">{{ $product->description ?? 'Deskripsi belum tersedia.' }}</p>
                        
                        <button type="button" onclick="addToCart(event, {{ $product->id }})" 
                                class="w-full py-3 bg-purple-600 text-white font-black text-xs uppercase rounded-lg hover:bg-white hover:text-black transition-all">
                            Rent Now
                        </button>
                    </div>
                </div>
                <div class="mt-4">
                    <h3 class="font-bold text-white truncate">{{ $product->name }}</h3>
                    <div class="flex justify-between items-center mt-1">
                        <p class="text-purple-500 text-sm font-black">Rp {{ number_format($product->price) }}</p>
                        <span class="text-[10px] bg-white/10 px-2 py-0.5 rounded text-gray-400 font-bold">1 WEEK</span>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-span-full py-20 text-center text-gray-500 font-bold">
                Yah, game yang kamu cari belum tersedia nih...
            </div>
        @endforelse
    </div>
</main>

<div id="toast-container" class="fixed bottom-5 right-5 z-[9999] flex flex-col gap-2"></div>

<script>
function addToCart(event, productId) {
    // Mencegah aksi bawaan browser
    event.preventDefault();

    fetch(`/cart/add/${productId}`, {
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': '{{ csrf_token() }}',
            'Content-Type': 'application/json',
            'Accept': 'application/json'
        }
    })
    .then(response => response.json())
    .then(data => {
        // Buat elemen bubble notifikasi
        const toast = document.createElement('div');
        toast.className = "bg-purple-600 text-white px-6 py-4 rounded-xl shadow-2xl font-bold text-sm border border-white/20";
        toast.innerText = data.message;
        
        const container = document.getElementById('toast-container');
        container.appendChild(toast);
        
        // Hilangkan setelah 3 detik
        setTimeout(() => toast.remove(), 3000);
    })
    .catch(error => {
        console.error('Error:', error);
    });
}
</script>

    <footer class="mt-20 py-12 border-t border-white/5 text-center">
        <p class="text-gray-600 font-bold text-sm uppercase">Rental Hub © 2026</p>
    </footer>

</body>
</html>