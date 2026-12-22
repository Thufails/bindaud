@csrf

<div class="mb-4">
    <label class="block text-sm font-medium mb-1">Kode Entitas <span class="text-red-500">*</span></label>
    <input type="text" name="kd_entitas" maxlength="10" required
           value="{{ old('kd_entitas', $entitas->kd_entitas ?? '') }}"
           {{ isset($entitas) ? 'readonly' : '' }}
           class="w-full border rounded px-3 py-2 {{ isset($entitas) ? 'bg-gray-100' : '' }}">
    @if(isset($entitas))
        <p class="text-xs text-gray-500 mt-1">Kode tidak bisa diubah.</p>
    @endif
    @error('kd_entitas') <p class="text-xs text-red-600 mt-1">{{ $message }}</p> @enderror
</div>

<div class="mb-4">
    <label class="block text-sm font-medium mb-1">Nama Entitas <span class="text-red-500">*</span></label>
    <input type="text" name="nama_entitas" maxlength="100" required
           value="{{ old('nama_entitas', $entitas->nama_entitas ?? '') }}"
           class="w-full border rounded px-3 py-2">
    @error('nama_entitas') <p class="text-xs text-red-600 mt-1">{{ $message }}</p> @enderror
</div>

<div class="mb-4">
    <label class="block text-sm font-medium mb-1">Induk</label>
    <select name="induk" class="w-full border rounded px-3 py-2">
        <option value="">— Group (tidak ada induk) —</option>
        @foreach($parentList as $p)
            <option value="{{ $p->kd_entitas }}"
                {{ old('induk', $entitas->induk ?? '') === $p->kd_entitas ? 'selected' : '' }}>
                {{ $p->kd_entitas }} — {{ $p->nama_entitas }}
            </option>
        @endforeach
    </select>
    @error('induk') <p class="text-xs text-red-600 mt-1">{{ $message }}</p> @enderror
</div>

<div class="mb-4">
    <label class="block text-sm font-medium mb-1">Status</label>
    <select name="aktif" class="w-full border rounded px-3 py-2">
        <option value="Y" {{ old('aktif', $entitas->aktif ?? 'Y') === 'Y' ? 'selected' : '' }}>Aktif</option>
        <option value="N" {{ old('aktif', $entitas->aktif ?? 'Y') === 'N' ? 'selected' : '' }}>Non-aktif</option>
    </select>
</div>