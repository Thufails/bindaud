@csrf

@if(isset($penjualan))
    <div class="mb-4">
        <label class="block text-sm font-medium mb-1">No Transaksi</label>
        <input type="text" value="{{ $penjualan->no_transaksi }}" readonly
               class="w-full border rounded px-3 py-2 bg-gray-100 font-mono">
    </div>
@else
    <div class="mb-4">
        <label class="block text-sm font-medium mb-1">No Transaksi (otomatis)</label>
        <input type="text" value="{{ $noTransaksi }}" readonly
               class="w-full border rounded px-3 py-2 bg-gray-100 font-mono">
        <p class="text-xs text-gray-500 mt-1">Akan di-generate ulang saat simpan berdasarkan tanggal.</p>
    </div>
@endif

<div class="grid grid-cols-1 md:grid-cols-2 gap-4">
    <div class="mb-4">
        <label class="block text-sm font-medium mb-1">Tanggal <span class="text-red-500">*</span></label>
        <input type="date" name="tanggal" required
               value="{{ old('tanggal', isset($penjualan) ? $penjualan->tanggal->format('Y-m-d') : now()->toDateString()) }}"
               class="w-full border rounded px-3 py-2">
        @error('tanggal') <p class="text-xs text-red-600 mt-1">{{ $message }}</p> @enderror
    </div>

    <div class="mb-4">
        <label class="block text-sm font-medium mb-1">Entitas <span class="text-red-500">*</span></label>
        <select name="kd_entitas" required class="w-full border rounded px-3 py-2">
            <option value="">— Pilih Entitas —</option>
            @foreach($entitasList as $e)
                <option value="{{ $e->kd_entitas }}"
                    {{ old('kd_entitas', $penjualan->kd_entitas ?? '') === $e->kd_entitas ? 'selected' : '' }}>
                    {{ $e->kd_entitas }} — {{ $e->nama_entitas }}
                </option>
            @endforeach
        </select>
        @error('kd_entitas') <p class="text-xs text-red-600 mt-1">{{ $message }}</p> @enderror
    </div>
</div>

<div class="mb-4">
    <label class="block text-sm font-medium mb-1">Produk <span class="text-red-500">*</span></label>
    <select name="kd_produk" id="kd_produk" required class="w-full border rounded px-3 py-2">
        <option value="">— Pilih Produk —</option>
        @foreach($produkList as $p)
            <option value="{{ $p->kd_produk }}"
                data-harga="{{ $p->harga }}"
                {{ old('kd_produk', $penjualan->kd_produk ?? '') === $p->kd_produk ? 'selected' : '' }}>
                {{ $p->kd_produk }} — {{ $p->nama_produk }} (Rp {{ number_format($p->harga, 0, ',', '.') }})
            </option>
        @endforeach
    </select>
    @error('kd_produk') <p class="text-xs text-red-600 mt-1">{{ $message }}</p> @enderror
</div>

<div class="grid grid-cols-1 md:grid-cols-3 gap-4">
    <div class="mb-4">
        <label class="block text-sm font-medium mb-1">Qty <span class="text-red-500">*</span></label>
        <input type="number" name="qty" id="qty" step="0.01" min="0.01" required
               value="{{ old('qty', $penjualan->qty ?? 1) }}"
               class="w-full border rounded px-3 py-2">
        @error('qty') <p class="text-xs text-red-600 mt-1">{{ $message }}</p> @enderror
    </div>

    <div class="mb-4">
        <label class="block text-sm font-medium mb-1">Harga Satuan <span class="text-red-500">*</span></label>
        <input type="number" name="harga_satuan" id="harga_satuan" step="0.01" min="0" required
               value="{{ old('harga_satuan', $penjualan->harga_satuan ?? '') }}"
               class="w-full border rounded px-3 py-2">
        @error('harga_satuan') <p class="text-xs text-red-600 mt-1">{{ $message }}</p> @enderror
    </div>

    <div class="mb-4">
        <label class="block text-sm font-medium mb-1">Total (otomatis)</label>
        <input type="text" id="total_preview" readonly
               class="w-full border rounded px-3 py-2 bg-gray-100 font-semibold text-green-700">
    </div>
</div>

<div class="mb-4">
    <label class="block text-sm font-medium mb-1">Keterangan</label>
    <textarea name="keterangan" rows="2" maxlength="500"
              class="w-full border rounded px-3 py-2">{{ old('keterangan', $penjualan->keterangan ?? '') }}</textarea>
</div>

<script>
(function () {
    const produk   = document.getElementById('kd_produk');
    const qty      = document.getElementById('qty');
    const harga    = document.getElementById('harga_satuan');
    const totalEl  = document.getElementById('total_preview');

    const fmt = (n) => new Intl.NumberFormat('id-ID').format(n);

    function updateTotal() {
        const q = parseFloat(qty.value) || 0;
        const h = parseFloat(harga.value) || 0;
        totalEl.value = 'Rp ' + fmt(q * h);
    }

    // Saat pilih produk, isi harga otomatis (hanya jika belum diedit manual saat create)
    produk.addEventListener('change', function () {
        const opt = this.options[this.selectedIndex];
        const h = opt.dataset.harga;
        if (h !== undefined && h !== '') {
            harga.value = h;
        }
        updateTotal();
    });

    [qty, harga].forEach(el => el.addEventListener('input', updateTotal));
    updateTotal();
})();
</script>