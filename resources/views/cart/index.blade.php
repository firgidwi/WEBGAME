<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        body { background-color: #050505; color: #e2e8f0; }
        .card-bg { background-color: #0a0a0a; border: 1px solid #1f2937; }
    </style>
</head>
<body class="p-8">
    @include('cart.partials.nav')

    <div class="max-w-7xl mx-auto space-y-8">
        <h2 class="text-3xl font-black uppercase tracking-tighter text-white">Peminjaman</h2>

        @if(session('success'))
            <div class="p-4 bg-emerald-900/20 text-emerald-400 border border-emerald-900/50 rounded-lg font-bold text-xs uppercase">{{ session('success') }}</div>
        @endif

        @if(Auth::user()->role === 'pembeli')
            @include('cart.partials.pembeli')
        @elseif(Auth::user()->role === 'admin')
            @include('cart.partials.admin')
        @endif
    </div>
</body>
</html>