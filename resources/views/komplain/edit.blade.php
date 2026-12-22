@extends('layouts.app')
@section('title', 'Edit Komplain')

@section('content')
<div class="max-w-2xl">
    <h1 class="text-2xl font-bold mb-4">Edit Komplain</h1>

    <form action="{{ route('komplain.update', $komplain) }}" method="POST" class="bg-white p-6 rounded shadow">
        @include('komplain._form')

        <div class="flex gap-3">
            <button class="bg-indigo-600 text-white px-4 py-2 rounded hover:bg-indigo-700">Update</button>
            <a href="{{ route('komplain.index') }}" class="px-4 py-2 rounded border hover:bg-gray-50">Batal</a>
        </div>
    </form>
</div>
@endsection