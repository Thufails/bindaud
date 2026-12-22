@csrf

<div class="grid grid-cols-1 md:grid-cols-2 gap-4">
    <div class="mb-4">
        <label class="block text-sm font-medium mb-1">Kode Produk <span class="text-red-500">*</span></label>
        <input type="text" name="kd_produk" maxlength="20" required
               value="{{ old('kd_produk', $produk->kd_produk ?? '') }}"
               {{ isset($produk) ? 'readonly' : '' }}
               class="w-full border rounded px-3 py-2 {{ isset($produk) ? 'bg-gray-100' : '' }}">
        @if(isset($produk))
            <p class="text-xs text-gray-500 mt-1">Kode tidak bisa diubah.</p>
        @endif
        @error('kd_produk') <p class="text-xs text-red-600 mt-1">{{ $message }}</p> @enderror
    </div>

    <div class="mb-4">
        <label class="block text-sm font-medium mb-1">Nama Produk <span class="text-red-500">*</span></label>
        <input type="text" name="nama_produk" maxlength="150" required
               value="{{ old('nama_produk', $produk->nama_produk ?? '') }}"
               class="w-full border rounded px-3 py-2">
        @error('nama_produk') <p class="text-xs text-red-600 mt-1">{{ $message }}</p> @enderror
    </div>
</div>

<div class="mb-4">
    <label class="block text-sm font-medium mb-1">Harga <span class="text-red-500">*</span></label>
    <input type="number" name="harga" step="0.01" min="0" required
           value="{{ old('harga', $produk->harga ?? '') }}"
           class="w-full border rounded px-3 py-2">
    @error('harga') <p class="text-xs text-red-600 mt-1">{{ $message }}</p> @enderror
</div>

<div class="mb-4">
    <label class="block text-sm font-medium mb-1">Keterangan</label>
    <textarea name="keterangan" rows="3" maxlength="500"
              class="w-full border rounded px-3 py-2">{{ old('keterangan', $produk->keterangan ?? '') }}</textarea>
</div>