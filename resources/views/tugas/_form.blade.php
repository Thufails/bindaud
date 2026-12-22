{{-- resources/views/tugas/_form.blade.php --}}
@csrf
@isset($tugas)
    @method('PUT')
@endisset

{{-- Tanggal --}}
<div class="mb-4">
    <label class="block text-sm font-medium mb-1">Tanggal <span class="text-red-500">*</span></label>
    <input type="date" name="tanggal" id="tanggal"
           value="{{ old('tanggal', isset($tugas) ? $tugas->tanggal->format('Y-m-d') : now()->toDateString()) }}"
           required
           class="w-full border rounded px-3 py-2 @error('tanggal') border-red-500 @enderror">
    @error('tanggal')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
    <p class="text-xs text-gray-500 mt-1">Bulan & tahun akan terisi otomatis dari tanggal.</p>
</div>

{{-- Uraian --}}
<div class="mb-4">
    <label class="block text-sm font-medium mb-1">Uraian <span class="text-red-500">*</span></label>
    <textarea name="uraian" rows="3" required
              class="w-full border rounded px-3 py-2 @error('uraian') border-red-500 @enderror">{{ old('uraian', $tugas->uraian ?? '') }}</textarea>
    @error('uraian')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
</div>

{{-- Status --}}
<div class="mb-6">
    <label class="block text-sm font-medium mb-1">Status <span class="text-red-500">*</span></label>
    <select name="status" required class="w-full border rounded px-3 py-2">
        @foreach([0 => 'Open', 1 => 'Proses', 2 => 'Selesai', 3 => 'Batal'] as $val => $label)
            <option value="{{ $val }}"
                {{ (string) old('status', $tugas->status ?? 0) === (string) $val ? 'selected' : '' }}>
                {{ $label }}
            </option>
        @endforeach
    </select>
    @error('status')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
</div>

{{-- Info user otomatis --}}
@auth
    <div class="mb-4 text-xs text-gray-500">
        Dicatat oleh: <strong>{{ auth()->user()->name }}</strong>
    </div>
@endauth