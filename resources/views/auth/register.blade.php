<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Daftar | Rental Hub</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@300;400;700&display=swap');
        body { background-color: #0f172a; font-family: 'Space+Grotesk', sans-serif; }
    </style>
</head>
<body class="text-slate-200 min-h-screen flex items-center justify-center p-6">

    <div class="w-full max-w-sm">
        <!-- Header -->
        <div class="mb-10 text-center">
            <h1 class="text-4xl font-black tracking-tighter uppercase italic text-white">Rental<span class="text-purple-400">Hub.</span></h1>
            <p class="text-slate-400 text-sm mt-2">Buat akun barumu sekarang.</p>
        </div>

        <!-- Form -->
        <form method="POST" action="{{ route('register') }}" class="bg-slate-800/50 p-8 rounded-3xl border border-slate-700 shadow-xl space-y-5">
            @csrf

            <!-- Name -->
            <div>
                <label class="block text-[10px] font-bold uppercase tracking-widest text-slate-400 mb-2">Nama Lengkap</label>
                <input type="text" name="name" value="{{ old('name') }}" required autofocus
                    class="w-full bg-slate-900 border border-slate-600 rounded-xl px-4 py-3 text-sm focus:border-purple-400 focus:ring-1 focus:ring-purple-400 focus:outline-none transition text-white">
            </div>

            <!-- Email -->
            <div>
                <label class="block text-[10px] font-bold uppercase tracking-widest text-slate-400 mb-2">Email</label>
                <input type="email" name="email" value="{{ old('email') }}" required
                    class="w-full bg-slate-900 border border-slate-600 rounded-xl px-4 py-3 text-sm focus:border-purple-400 focus:ring-1 focus:ring-purple-400 focus:outline-none transition text-white">
            </div>

            <!-- Password -->
            <div>
                <label class="block text-[10px] font-bold uppercase tracking-widest text-slate-400 mb-2">Password</label>
                <input type="password" name="password" required
                    class="w-full bg-slate-900 border border-slate-600 rounded-xl px-4 py-3 text-sm focus:border-purple-400 focus:ring-1 focus:ring-purple-400 focus:outline-none transition text-white">
            </div>

            <!-- Confirm Password -->
            <div>
                <label class="block text-[10px] font-bold uppercase tracking-widest text-slate-400 mb-2">Konfirmasi Password</label>
                <input type="password" name="password_confirmation" required
                    class="w-full bg-slate-900 border border-slate-600 rounded-xl px-4 py-3 text-sm focus:border-purple-400 focus:ring-1 focus:ring-purple-400 focus:outline-none transition text-white">
            </div>

            <!-- Button -->
            <button type="submit" class="w-full bg-purple-600 py-4 rounded-xl font-bold text-sm uppercase tracking-widest hover:bg-purple-500 transition shadow-lg mt-2">
                Daftar Akun
            </button>
        </form>

        <p class="text-center text-xs text-slate-500 mt-8">
            Sudah punya akun? <a href="{{ route('login') }}" class="text-slate-200 font-bold hover:text-purple-400 transition">Masuk di sini</a>
        </p>
    </div>

</body>
</html>