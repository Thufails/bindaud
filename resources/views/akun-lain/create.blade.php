@extends('layouts.app')
@section('title', 'Tambah Akun Lain')
@section('content')
<h1 class="text-2xl font-bold mb-4">Tambah Akun Lain</h1>
<form action="{{ route('akun-lain.store') }}" method="POST"
      class="bg-white p-6 rounded shadow max-w-2xl">
    @include('akun-lain._form')
    <div class="flex gap-3">
        <button class="bg-indigo-600 text-white px-4 py-2 rounded hover:bg-indigo-700">Simpan</button>
        <a href="{{ route('akun-lain.index') }}" class="px-4 py-2 rounded border hover:bg-gray-50">Batal</a>
    </div>
</form>
@endsection