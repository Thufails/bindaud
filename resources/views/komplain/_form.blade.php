{{-- resources/views/komplain/_form.blade.php --}}
@csrf
@isset($komplain)
    @method('PUT')
@endisset

{{-- Tanggal --}}
<div class="mb-4">
    <label class="block text-sm font-medium mb-1">Tanggal <span class="text-red-500">*</span></label>
    <input type="date" name="tanggal"
           value="{{ old('tanggal', isset($komplain) ? $komplain->tanggal->format('Y-m-d') : now()->toDateString()) }}"
           required
           class="w-full border rounded px-3 py-2 @error('tanggal') border-red-500 @enderror">
    @error('tanggal')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
    <p class="text-xs text-gray-500 mt-1">Bulan & tahun akan terisi otomatis dari tanggal.</p>
</div>

{{-- Uraian --}}
<div class="mb-4">
    <label class="block text-sm font-medium mb-1">Uraian <span class="text-red-500">*</span></label>
    <textarea name="uraian" rows="3" maxlength="225" required
              class="w-full border rounded px-3 py-2 @error('uraian') border-red-500 @enderror">{{ old('uraian', $komplain->uraian ?? '') }}</textarea>
    @error('uraian')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
</div>

{{-- Kategori + Prioritas --}}
<div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
    <div>
        <label class="block text-sm font-medium mb-1">Kategori <span class="text-red-500">*</span></label>
        <select name="kategori" required class="w-full border rounded px-3 py-2">
            @foreach(['Produk','Layanan','Pengiriman','Pembayaran','Lainnya'] as $opt)
                <option value="{{ $opt }}"
                    {{ old('kategori', $komplain->kategori ?? '') === $opt ? 'selected' : '' }}>
                    {{ $opt }}
                </option>
            @endforeach
        </select>
        @error('kategori')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
    </div>
    <div>
        <label class="block text-sm font-medium mb-1">Prioritas <span class="text-red-500">*</span></label>
        <select name="prioritas" required class="w-full border rounded px-3 py-2">
            @foreach(['Rendah','Sedang','Tinggi','Kritis'] as $opt)
                <option value="{{ $opt }}"
                    {{ old('prioritas', $komplain->prioritas ?? '') === $opt ? 'selected' : '' }}>
                    {{ $opt }}
                </option>
            @endforeach
        </select>
        @error('prioritas')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
    </div>
</div>

{{-- Sumber + Status --}}
<div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-6">
    <div>
        <label class="block text-sm font-medium mb-1">Sumber <span class="text-red-500">*</span></label>
        <select name="sumber" required class="w-full border rounded px-3 py-2">
            @foreach(['Email','Telepon','WhatsApp','Media Sosial','Tatap Muka','Lainnya'] as $opt)
                <option value="{{ $opt }}"
                    {{ old('sumber', $komplain->sumber ?? '') === $opt ? 'selected' : '' }}>
                    {{ $opt }}
                </option>
            @endforeach
        </select>
        @error('sumber')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
    </div>
    <div>
        <label class="block text-sm font-medium mb-1">Status <span class="text-red-500">*</span></label>
        <select name="status" required class="w-full border rounded px-3 py-2">
            @foreach([0 => 'Open', 1 => 'Proses', 2 => 'Selesai', 3 => 'Batal'] as $val => $label)
                <option value="{{ $val }}"
                    {{ (string) old('status', $komplain->status ?? 0) === (string) $val ? 'selected' : '' }}>
                    {{ $label }}
                </option>
            @endforeach
        </select>
        @error('status')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
    </div>
</div>

@auth
    <div class="mb-4 text-xs text-gray-500">
        Dicatat oleh: <strong>{{ auth()->user()->name }}</strong>
    </div>
@endauth