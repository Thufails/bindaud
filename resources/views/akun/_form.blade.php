@csrf

<div class="grid grid-cols-1 md:grid-cols-2 gap-4">
    <div class="mb-4">
        <label class="block text-sm font-medium mb-1">Kode Akun <span class="text-red-500">*</span></label>
        <input type="text" name="kd_akun" maxlength="10" required
               value="{{ old('kd_akun', $akun->kd_akun ?? '') }}"
               {{ isset($akun) ? 'readonly' : '' }}
               class="w-full border rounded px-3 py-2 {{ isset($akun) ? 'bg-gray-100' : '' }}">
        @if(isset($akun))
            <p class="text-xs text-gray-500 mt-1">Kode tidak bisa diubah.</p>
        @endif
        @error('kd_akun') <p class="text-xs text-red-600 mt-1">{{ $message }}</p> @enderror
    </div>

    <div class="mb-4">
        <label class="block text-sm font-medium mb-1">Nama Akun <span class="text-red-500">*</span></label>
        <input type="text" name="nama_akun" maxlength="100" required
               value="{{ old('nama_akun', $akun->nama_akun ?? '') }}"
               class="w-full border rounded px-3 py-2">
        @error('nama_akun') <p class="text-xs text-red-600 mt-1">{{ $message }}</p> @enderror
    </div>
</div>

<div class="grid grid-cols-1 md:grid-cols-2 gap-4">
    <div class="mb-4">
        <label class="block text-sm font-medium mb-1">Induk</label>
        <select name="induk" class="w-full border rounded px-3 py-2">
            <option value="">— Root (tidak ada induk) —</option>
            @foreach($parentList as $p)
                <option value="{{ $p->kd_akun }}"
                    {{ old('induk', $akun->induk ?? '') === $p->kd_akun ? 'selected' : '' }}>
                    {{ $p->kd_akun }} — {{ $p->nama_akun }}
                </option>
            @endforeach
        </select>
        @error('induk') <p class="text-xs text-red-600 mt-1">{{ $message }}</p> @enderror
    </div>

    <div class="mb-4">
        <label class="block text-sm font-medium mb-1">Urutan <span class="text-red-500">*</span></label>
        <input type="text" name="urutan" required placeholder="contoh: 1,1 atau 9,8"
               value="{{ old('urutan', $akun->urutan ?? '') }}"
               class="w-full border rounded px-3 py-2">
        <p class="text-xs text-gray-500 mt-1">Angka dipisah koma, untuk pengurutan hierarkis.</p>
        @error('urutan') <p class="text-xs text-red-600 mt-1">{{ $message }}</p> @enderror
    </div>
</div>

<div class="grid grid-cols-1 md:grid-cols-2 gap-4">
    <div class="mb-4">
        <label class="block text-sm font-medium mb-1">Operasi <span class="text-red-500">*</span></label>
        <div class="flex gap-4 mt-2">
            <label class="inline-flex items-center gap-2">
                <input type="radio" name="operasi" value="+"
                       {{ old('operasi', $akun->operasi ?? '+') === '+' ? 'checked' : '' }}>
                <span><strong>+</strong> (menambah)</span>
            </label>
            <label class="inline-flex items-center gap-2">
                <input type="radio" name="operasi" value="-"
                       {{ old('operasi', $akun->operasi ?? '') === '-' ? 'checked' : '' }}>
                <span><strong>−</strong> (mengurangi)</span>
            </label>
        </div>
        @error('operasi') <p class="text-xs text-red-600 mt-1">{{ $message }}</p> @enderror
    </div>

    <div class="mb-4">
        <label class="block text-sm font-medium mb-1">Group Akun</label>
        <input type="text" name="group_akun" maxlength="50"
               value="{{ old('group_akun', $akun->group_akun ?? '') }}"
               placeholder="OMZET / HPP / BIAYA / kosongkan"
               class="w-full border rounded px-3 py-2">
    </div>
</div>

<div class="grid grid-cols-1 md:grid-cols-2 gap-4">
    <div class="mb-4">
        <label class="block text-sm font-medium mb-1">Status</label>
        <select name="aktif" class="w-full border rounded px-3 py-2">
            <option value="Y" {{ old('aktif', $akun->aktif ?? 'Y') === 'Y' ? 'selected' : '' }}>Aktif</option>
            <option value="N" {{ old('aktif', $akun->aktif ?? 'Y') === 'N' ? 'selected' : '' }}>Non-aktif</option>
        </select>
    </div>
</div>

<div class="mb-4">
    <label class="block text-sm font-medium mb-1">Keterangan</label>
    <textarea name="keterangan" rows="2" maxlength="255"
              class="w-full border rounded px-3 py-2">{{ old('keterangan', $akun->keterangan ?? '') }}</textarea>
</div>