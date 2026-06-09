<div class="card-bg p-8 rounded-3xl shadow-2xl">
    <h3 class="text-[10px] font-black uppercase tracking-[0.2em] text-gray-400 mb-6">⚙️ Konfirmasi Admin</h3>
    <table class="w-full text-left text-sm">
        <thead class="text-[10px] uppercase text-gray-600"><tr><th class="pb-4">Peminjam</th><th class="pb-4">Produk</th><th class="pb-4 text-center">Status</th><th class="pb-4 text-center">Aksi</th></tr></thead>
        <tbody class="divide-y divide-gray-800">
            @foreach(\App\Models\Cart::where('status', '!=', 'keranjang')->get() as $loan)
                <tr class="text-gray-300">
                    <td class="py-4 font-bold">{{ $loan->user->name }}</td>
                    <td class="py-4">{{ $loan->product->name }}</td>
                    <td class="py-4 text-center text-[10px] uppercase font-black {{ $loan->status === 'pending' ? 'text-amber-500' : 'text-emerald-500' }}">{{ $loan->status }}</td>
                    <td class="py-4 text-center">
                        @if($loan->status === 'pending')
                            <form action="{{ route('cart.confirm', $loan->id) }}" method="POST">
                                @csrf
                                <button type="submit" class="bg-white hover:bg-gray-200 text-black px-4 py-2 rounded-lg text-[10px] font-black uppercase transition">Setujui</button>
                            </form>
                        @else
                            <span class="text-emerald-500 text-[10px] font-black uppercase">✓ Disetujui</span>
                        @endif
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>