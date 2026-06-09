<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Masuk | Rental Hub</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@300;400;700&display=swap');
        /* Ganti background dari hitam pekat ke abu-abu gelap */
        body { background-color: #0f172a; font-family: 'Space+Grotesk', sans-serif; }
    </style>
</head>
<body class="text-slate-200 min-h-screen flex items-center justify-center p-6">

    <div class="w-full max-w-sm">
        <div class="mb-10 text-center">
            <h1 class="text-4xl font-black tracking-tighter uppercase italic text-white">Rental<span class="text-purple-400">Hub.</span></h1>
            <p class="text-slate-400 text-sm mt-2">Selamat datang kembali!</p>
        </div>

        <form method="POST" action="{{ route('login') }}" class="bg-slate-800/50 p-8 rounded-3xl border border-slate-700 shadow-xl space-y-6">
            @csrf

            <div>
                <label class="block text-[10px] font-bold uppercase tracking-widest text-slate-400 mb-2">Email</label>
                <input type="email" name="email" required 
                    class="w-full bg-slate-900 border border-slate-600 rounded-xl px-4 py-3 text-sm focus:border-purple-400 focus:ring-1 focus:ring-purple-400 focus:outline-none transition text-white">
            </div>

            <div>
                <label class="block text-[10px] font-bold uppercase tracking-widest text-slate-400 mb-2">Password</label>
                <input type="password" name="password" required 
                    class="w-full bg-slate-900 border border-slate-600 rounded-xl px-4 py-3 text-sm focus:border-purple-400 focus:ring-1 focus:ring-purple-400 focus:outline-none transition text-white">
            </div>

            <div class="flex items-center justify-between text-xs text-slate-400">
                <label class="flex items-center gap-2 cursor-pointer hover:text-white transition">
                    <input type="checkbox" name="remember" class="accent-purple-500"> Ingat saya
                </label>
                <a href="{{ route('password.request') }}" class="hover:text-purple-400 transition">Lupa password?</a>
            </div>

            <button type="submit" class="w-full bg-purple-600 py-4 rounded-xl font-bold text-sm uppercase tracking-widest hover:bg-purple-500 transition shadow-lg">
                Masuk
            </button>
        </form>

        <p class="text-center text-xs text-slate-500 mt-8">
            Belum punya akun? <a href="{{ route('register') }}" class="text-slate-200 font-bold hover:text-purple-400 transition">Daftar sekarang</a>
        </p>
    </div>

</body>
</html>