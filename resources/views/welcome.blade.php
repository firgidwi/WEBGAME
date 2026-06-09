<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Rental Hub | Level Up Your Gaming</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@300;400;700&display=swap');
        body { background-color: #050505; font-family: 'Space+Grotesk', sans-serif; }
        .float-anim { animation: float 6s ease-in-out infinite; }
        @keyframes float { 0%, 100% { transform: translateY(0px); } 50% { transform: translateY(-20px); } }
    </style>
</head>
<body class="text-white min-h-screen selection:bg-purple-500 selection:text-white">

    <!-- Nav -->
<nav class="max-w-7xl mx-auto px-8 py-10 flex justify-between items-center">
    <div class="text-2xl font-black tracking-tighter uppercase italic">Rental<span class="text-purple-500">Hub.</span></div>
    
    <!-- Bagian ini kita rapikan -->
    <div class="flex items-center gap-8 text-xs font-bold uppercase tracking-widest text-gray-400">
        @if (Route::has('login'))
            @auth
                <a href="{{ url('/dashboard') }}" class="hover:text-purple-400 transition">Dashboard</a>
            @else
                <!-- Menambahkan items-center dan padding yang konsisten -->
                <a href="{{ route('login') }}" class="hover:text-white transition py-2">Masuk</a>
                <a href="{{ route('register') }}" class="bg-white text-black px-5 py-2 rounded-full hover:bg-purple-500 hover:text-white transition">Daftar</a>
            @endauth
        @endif
    </div>
</nav>

    <!-- Hero -->
    <main class="max-w-7xl mx-auto px-8 py-10">
        <div class="flex flex-col lg:flex-row items-center gap-20">
            <!-- Teks -->
            <div class="flex-1 space-y-8">
                <div class="inline-flex items-center gap-2 border border-purple-500/30 bg-purple-500/10 px-4 py-1 rounded-full">
                    <span class="w-2 h-2 bg-purple-500 rounded-full animate-pulse"></span>
                    <span class="text-[10px] font-bold uppercase tracking-widest text-purple-400">Tersedia untuk disewa sekarang</span>
                </div>
                <h2 class="text-8xl font-black italic leading-[0.9] tracking-tighter">
                    MAIN GAME <br><span class="text-transparent bg-clip-text bg-gradient-to-r from-purple-400 to-pink-600">TANPA BATAS.</span>
                </h2>
                <p class="text-gray-400 text-xl max-w-lg leading-relaxed">
                    Akses perpustakaan game premium terbesar. Pinjam, mainkan, dan rasakan pengalaman gaming next-gen tanpa harus membeli harga penuh.
                </p>
                <div class="flex gap-4 pt-4">
                    <a href="{{ route('register') }}" class="group bg-white text-black px-10 py-5 rounded-2xl font-black text-sm uppercase tracking-widest hover:bg-purple-600 hover:text-white transition flex items-center gap-2">
                        Mulai Sekarang
                        <svg class="w-4 h-4 group-hover:translate-x-1 transition" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                    </a>
                </div>
            </div>

            <!-- Card Visual (Dibuat Lebih WOW) -->
            <div class="flex-1 w-full perspective-[1000px]">
                <div class="relative float-anim w-full h-[500px] border border-white/10 rounded-[2rem] bg-gradient-to-tr from-gray-900 to-black p-8 flex flex-col justify-between overflow-hidden shadow-2xl shadow-purple-500/20">
                    <!-- Overlay Glow -->
                    <div class="absolute -top-20 -right-20 w-80 h-80 bg-purple-600 rounded-full blur-[120px] opacity-20"></div>
                    
                    <div class="flex justify-between items-start">
                        <div class="bg-white/10 p-4 rounded-2xl backdrop-blur-md border border-white/5">
                            <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-width="1.5" d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/></svg>
                        </div>
                        <span class="text-xs font-bold text-gray-500 uppercase">Featured Library</span>
                    </div>

                    <div>
                        <h3 class="text-4xl font-black italic mb-2">Library Premium</h3>
                        <p class="text-gray-400 text-sm italic">Lebih dari 500+ Judul AAA Siap Disewa</p>
                    </div>

                    <div class="grid grid-cols-3 gap-2">
                        <div class="h-20 bg-gray-800 rounded-xl overflow-hidden"><img src="https://images.unsplash.com/photo-1542751371-adc38448a05e?auto=format&fit=crop&w=200&q=80" class="object-cover w-full h-full opacity-50 hover:opacity-100 transition"></div>
                        <div class="h-20 bg-gray-800 rounded-xl overflow-hidden"><img src="https://images.unsplash.com/photo-1550745165-9bc0b252726f?auto=format&fit=crop&w=200&q=80" class="object-cover w-full h-full opacity-50 hover:opacity-100 transition"></div>
                        <div class="h-20 bg-gray-800 rounded-xl overflow-hidden"><img src="https://images.unsplash.com/photo-1612287230202-1ff1d85d1bdf?auto=format&fit=crop&w=200&q=80" class="object-cover w-full h-full opacity-50 hover:opacity-100 transition"></div>
                    </div>
                </div>
            </div>
        </div>
    </main>

</body>
</html>