@extends('layouts.app')
@section('title', 'Tambah User')
@section('content')
<h1 class="text-2xl font-bold mb-4">Tambah User</h1>
<form action="{{ route('users.store') }}" method="POST"
      class="bg-white p-6 rounded shadow max-w-3xl">
    @include('users._form')
    <div class="flex gap-3">
        <button class="bg-indigo-600 text-white px-4 py-2 rounded hover:bg-indigo-700">Simpan</button>
        <a href="{{ route('users.index') }}" class="px-4 py-2 rounded border hover:bg-gray-50">Batal</a>
    </div>
</form>
@endsection