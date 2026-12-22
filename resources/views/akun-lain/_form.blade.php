@csrf

<div class="mb-4">
    <label class="block text-sm font-medium mb-1">Kode Akun Lain <span class="text-red-500">*</span></label>
    <input type="text" name="kd_akun_lain" maxlength="20" required
           value="{{ old('kd_akun_lain', $akunLain->kd_akun_lain ?? '') }}"
           {{ isset($akunLain) ? 'readonly' : '' }}
           class="w-full border rounded px-3 py-2 {{ isset($akunLain) ? 'bg-gray-100' : '' }}">
    @if(isset($akunLain))
        <p class="text-xs text-gray-500 mt-1">Kode tidak bisa diubah.</p>
    @endif
    @error('kd_akun_lain') <p class="text-xs text-red-600 mt-1">{{ $message }}</p> @enderror
</div>

<div class="mb-4">
    <label class="block text-sm font-medium mb-1">Nama Akun Lain <span class="text-red-500">*</span></label>
    <input type="text" name="nama_akun_lain" maxlength="150" required
           value="{{ old('nama_akun_lain', $akunLain->nama_akun_lain ?? '') }}"
           class="w-full border rounded px-3 py-2">
    @error('nama_akun_lain') <p class="text-xs text-red-600 mt-1">{{ $message }}</p> @enderror
</div>

<div class="mb-4">
    <label class="block text-sm font-medium mb-1">Keterangan</label>
    <textarea name="keterangan" rows="3" maxlength="500"
              class="w-full border rounded px-3 py-2">{{ old('keterangan', $akunLain->keterangan ?? '') }}</textarea>
    @error('keterangan') <p class="text-xs text-red-600 mt-1">{{ $message }}</p> @enderror
</div>

{{-- 🔽 FIELD STATUS AKTIF --}}
<div class="mb-4">
    <label class="block text-sm font-medium mb-1">Status <span class="text-red-500">*</span></label>
    <select name="aktif" required
            class="w-full border rounded px-3 py-2">
        <option value="Y" {{ old('aktif', $akunLain->aktif ?? 'Y') === 'Y' ? 'selected' : '' }}>
            Aktif
        </option>
        <option value="N" {{ old('aktif', $akunLain->aktif ?? '') === 'N' ? 'selected' : '' }}>
            Nonaktif
        </option>
    </select>
    <p class="text-xs text-gray-500 mt-1">
        Akun nonaktif tidak akan muncul di form input target/realisasi,
        tetapi data historisnya tetap ada.
    </p>
    @error('aktif') <p class="text-xs text-red-600 mt-1">{{ $message }}</p> @enderror
</div>