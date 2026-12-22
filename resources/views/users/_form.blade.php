@csrf

<div class="grid grid-cols-1 md:grid-cols-2 gap-4">
    <div class="mb-4">
        <label class="block text-sm font-medium mb-1">Nama <span class="text-red-500">*</span></label>
        <input type="text" name="name" maxlength="100" required
               value="{{ old('name', $user->name ?? '') }}"
               class="w-full border rounded px-3 py-2">
        @error('name') <p class="text-xs text-red-600 mt-1">{{ $message }}</p> @enderror
    </div>

    <div class="mb-4">
        <label class="block text-sm font-medium mb-1">Email <span class="text-red-500">*</span></label>
        <input type="email" name="email" maxlength="150" required
               value="{{ old('email', $user->email ?? '') }}"
               class="w-full border rounded px-3 py-2">
        @error('email') <p class="text-xs text-red-600 mt-1">{{ $message }}</p> @enderror
    </div>
</div>

<div class="grid grid-cols-1 md:grid-cols-2 gap-4">
    <div class="mb-4">
        <label class="block text-sm font-medium mb-1">
            Password
            @if(isset($user))
                <span class="text-xs text-gray-500 font-normal">(kosongkan jika tidak diubah)</span>
            @else
                <span class="text-red-500">*</span>
            @endif
        </label>
        <input type="password" name="password" {{ isset($user) ? '' : 'required' }}
               class="w-full border rounded px-3 py-2">
        @error('password') <p class="text-xs text-red-600 mt-1">{{ $message }}</p> @enderror
    </div>

    <div class="mb-4">
        <label class="block text-sm font-medium mb-1">Konfirmasi Password</label>
        <input type="password" name="password_confirmation"
               class="w-full border rounded px-3 py-2">
    </div>
</div>

<div class="grid grid-cols-1 md:grid-cols-2 gap-4">
    <div class="mb-4">
        <label class="block text-sm font-medium mb-1">Level <span class="text-red-500">*</span></label>
        <select name="level" required class="w-full border rounded px-3 py-2">
            @foreach($levelList as $lv)
                <option value="{{ $lv }}"
                    {{ old('level', $user->level ?? 'user') === $lv ? 'selected' : '' }}>
                    {{ $lv }}
                </option>
            @endforeach
        </select>
        @error('level') <p class="text-xs text-red-600 mt-1">{{ $message }}</p> @enderror
    </div>

    <div class="mb-4">
        <label class="block text-sm font-medium mb-1">Status</label>
        <label class="inline-flex items-center gap-2 mt-2">
            <input type="checkbox" name="aktif" value="1"
                   {{ old('aktif', $user->aktif ?? true) ? 'checked' : '' }}>
            <span>Aktif (bisa login)</span>
        </label>
    </div>
</div>

{{-- Akses entitas — disiapkan, bisa dipakai nanti untuk hak akses --}}
<div class="mb-4">
    <label class="block text-sm font-medium mb-1">Akses Entitas</label>
    <p class="text-xs text-gray-500 mb-2">
        Kosongkan = semua entitas (untuk level admin/owner/analis). Pilih entitas spesifik untuk level user.
    </p>
    <div class="border rounded max-h-60 overflow-y-auto p-3 grid grid-cols-1 md:grid-cols-2 gap-1">
        @forelse($entitasList as $e)
            <label class="inline-flex items-center gap-2 text-sm">
                <input type="checkbox" name="kd_entitas[]" value="{{ $e->kd_entitas }}"
                       {{ in_array($e->kd_entitas, old('kd_entitas', $userEntitas ?? []), true) ? 'checked' : '' }}>
                <span>{{ $e->kd_entitas }} — {{ $e->nama_entitas }}</span>
            </label>
        @empty
            <p class="text-sm text-gray-500">Belum ada entitas.</p>
        @endforelse
    </div>
    @error('kd_entitas') <p class="text-xs text-red-600 mt-1">{{ $message }}</p> @enderror
</div>