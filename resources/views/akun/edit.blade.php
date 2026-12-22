@extends('layouts.app')
@section('title', 'Edit Akun')
@section('content')
<h1 class="text-2xl font-bold mb-4">Edit Akun</h1>
<form action="{{ route('akun.update', $akun) }}" method="POST"
      class="bg-white p-6 rounded shadow max-w-3xl">
    @method('PUT')
    @include('akun._form')
    <div class="flex gap-3">
        <button class="bg-indigo-600 text-white px-4 py-2 rounded hover:bg-indigo-700">Update</button>
        <a href="{{ route('akun.index') }}" class="px-4 py-2 rounded border hover:bg-gray-50">Batal</a>
    </div>
</form>
@endsection