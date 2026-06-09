<div class="card-bg p-8 rounded-3xl shadow-2xl">
    <h3 class="text-[10px] font-black uppercase tracking-[0.2em] text-gray-400 mb-6">🛒 Keranjang Belanja</h3>
    <table class="w-full text-left text-sm">
        <thead class="text-[10px] uppercase text-gray-600">
            <tr><th class="pb-4">Nama Produk</th><th class="pb-4">Harga</th><th class="pb-4 text-center">Jumlah</th><th class="pb-4 text-center">Aksi</th></tr>
        </thead>
        <tbody class="divide-y divide-gray-800">
            @php $total = 0; @endphp
            @forelse($cartItems as $item)
                @php $total += ($item->product->price * $item->quantity); @endphp
                <tr class="text-gray-300">
                    <td class="py-4">{{ $item->product->name }}</td>
                    <td class="py-4">Rp {{ number_format($item->product->price) }}</td>
                    <td class="py-4 text-center">{{ $item->quantity }}</td>
                    <td class="py-4 text-center">
                        <form action="{{ route('cart.remove', $item->id) }}" method="POST">
                            @csrf
                            <button type="submit" class="text-red-500 hover:text-red-400 text-xs font-bold">HAPUS</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="4" class="text-center py-6 text-gray-700 italic">Keranjang kosong.</td></tr>
            @endforelse
        </tbody>
    </table>

    @if($cartItems->count() > 0)
        <div class="mt-6 border-t border-gray-800 pt-4 flex justify-between items-center">
            <span class="text-sm font-bold text-gray-400">TOTAL HARGA:</span>
            <span class="text-xl font-black text-white">Rp {{ number_format($total) }}</span>
        </div>

        <form action="{{ route('cart.checkout') }}" method="POST" class="mt-6 text-right">
            @csrf
            <button type="submit" class="bg-white hover:bg-gray-200 text-black px-8 py-3 rounded-full font-black text-[10px] uppercase transition">Ajukan Peminjaman</button>
        </form>
    @endif
</div>

<div class="card-bg p-8 rounded-3xl shadow-2xl">
    <h3 class="text-[10px] font-black uppercase tracking-[0.2em] text-gray-400 mb-6">📋 Status Peminjaman</h3>
    <table class="w-full text-left text-sm">
        <tbody class="divide-y divide-gray-800">
            @forelse($loanItems as $loan)
                <tr class="text-gray-300"><td class="py-4 font-bold">{{ $loan->product->name }}</td><td class="py-4 text-right text-[10px] font-black uppercase {{ $loan->status === 'pending' ? 'text-amber-500' : 'text-emerald-500' }}">{{ $loan->status }}</td></tr>
            @empty
                <tr><td colspan="2" class="text-center py-6 text-gray-700 italic">Tidak ada data.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>