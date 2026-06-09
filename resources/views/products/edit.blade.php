<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        body { background-color: #0f172a; color: white; }
        input, select, textarea { background-color: #1e293b !important; border: 1px solid #334155 !important; }
        input:focus, select:focus, textarea:focus { border-color: #8b5cf6 !important; outline: none !important; }
    </style>
</head>
<body class="min-h-screen py-12 px-6">
    <div class="max-w-3xl mx-auto">
        <div class="mb-8">
            <h1 class="text-4xl font-black italic tracking-tighter">EDIT PRODUK</h1>
            <p class="text-gray-500 font-bold uppercase text-xs tracking-[0.2em] mt-2">MENGUBAH DATA: {{ $product->name }}</p>
        </div>

        <div class="bg-gray-900/50 p-8 rounded-3xl border border-white/5 backdrop-blur-md shadow-2xl">
            <form action="{{ route('products.update', $product->id) }}" method="POST" enctype="multipart/form-data" class="space-y-6">
                @csrf
                @method('PUT')

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label class="block text-[10px] font-black uppercase tracking-widest text-purple-400 mb-2">Nama Game</label>
                        <input type="text" name="name" value="{{ old('name', $product->name) }}" required class="w-full rounded-xl py-3 px-4 text-sm">
                    </div>
                    <div>
                        <label class="block text-[10px] font-black uppercase tracking-widest text-purple-400 mb-2">Genre (Pisah koma)</label>
                        <input type="text" name="genre" value="{{ old('genre', $product->genre) }}" class="w-full rounded-xl py-3 px-4 text-sm">
                    </div>
                </div>

                    <div>
    <label class="block text-[10px] font-black uppercase tracking-widest text-gray-400 mb-2">Status Review</label>
    <select name="review_status" class="w-full rounded-xl py-3 px-4 text-sm bg-gray-800 border border-gray-700">
        <option value="Sangat Positif" {{ old('review_status', $product->review_status) == 'Sangat Positif' ? 'selected' : '' }}>Sangat Positif</option>
        <option value="Positif" {{ old('review_status', $product->review_status) == 'Positif' ? 'selected' : '' }}>Positif</option>
        <option value="Netral" {{ old('review_status', $product->review_status) == 'Netral' ? 'selected' : '' }}>Netral</option>
        <option value="Negatif" {{ old('review_status', $product->review_status) == 'Negatif' ? 'selected' : '' }}>Negatif</option>
    </select>
</div>

                <div class="grid grid-cols-2 gap-6">
                    <div>
                        <label class="block text-[10px] font-black uppercase tracking-widest text-gray-400 mb-2">Developer</label>
                        <input type="text" name="developer" value="{{ old('developer', $product->developer) }}" class="w-full rounded-xl py-3 px-4 text-sm">
                    </div>
                    <div>
                        <label class="block text-[10px] font-black uppercase tracking-widest text-gray-400 mb-2">Publisher</label>
                        <input type="text" name="publisher" value="{{ old('publisher', $product->publisher) }}" class="w-full rounded-xl py-3 px-4 text-sm">
                    </div>
                </div>

                <div>
                    <label class="block text-[10px] font-black uppercase tracking-widest text-gray-400 mb-2">Tanggal Rilis</label>
                    <input type="date" name="release_date" value="{{ old('release_date', $product->release_date) }}" class="w-full rounded-xl py-3 px-4 text-sm">
                </div>

                <div class="grid grid-cols-3 gap-6">
                    <div>
                        <label class="block text-[10px] font-black uppercase tracking-widest text-gray-400 mb-2">Harga (Rp)</label>
                        <input type="number" name="price" value="{{ old('price', $product->price) }}" required class="w-full rounded-xl py-3 px-4 text-sm">
                    </div>
                    <div>
                        <label class="block text-[10px] font-black uppercase tracking-widest text-gray-400 mb-2">Stok</label>
                        <input type="number" name="stock" value="{{ old('stock', $product->stock) }}" required class="w-full rounded-xl py-3 px-4 text-sm">
                    </div>
                    <div>
                        <label class="block text-[10px] font-black uppercase tracking-widest text-gray-400 mb-2">OS</label>
                        <div class="flex items-center gap-4 mt-2">
                            <label class="flex items-center text-xs gap-2">
                                <input type="checkbox" name="os_windows" value="1" {{ $product->os_windows ? 'checked' : '' }} class="accent-purple-500"> Win
                            </label>
                            <label class="flex items-center text-xs gap-2">
                                <input type="checkbox" name="os_mac" value="1" {{ $product->os_mac ? 'checked' : '' }} class="accent-purple-500"> Mac
                            </label>
                        </div>
                    </div>
                </div>

                <div>
                    <label class="block text-[10px] font-black uppercase tracking-widest text-gray-400 mb-2">Deskripsi</label>
                    <textarea name="description" rows="3" class="w-full rounded-xl py-3 px-4 text-sm">{{ old('description', $product->description) }}</textarea>
                </div>

                <div>
                    <label class="block text-[10px] font-black uppercase tracking-widest text-gray-400 mb-2">Banner (Opsional)</label>
                    @if($product->image)
                        <p class="text-[10px] text-gray-500 mb-2">File saat ini: {{ $product->image }}</p>
                    @endif
                    <input type="file" name="image" class="w-full text-xs text-gray-400 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-xs file:font-bold file:bg-gray-800 file:text-white cursor-pointer">
                </div>

                <div class="flex justify-end gap-3 pt-6 border-t border-white/5">
                    <a href="{{ route('products.index') }}" class="px-6 py-3 bg-white/5 hover:bg-white/10 rounded-xl text-xs font-bold uppercase transition">Batal</a>
                    <button type="submit" class="px-8 py-3 bg-purple-600 hover:bg-purple-500 rounded-xl text-xs font-bold uppercase transition">Simpan Perubahan</button>
                </div>
            </form>
        </div>
    </div>
</body>
</html>