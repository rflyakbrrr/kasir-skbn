@extends('layouts.app')
@section('content')
<div class="mx-auto max-w-lg">
    <h1 class="mb-4 font-bold text-amber-700 text-xl">📋 Kategori Menu</h1>

    <form method="POST" action="{{ route('categories.store') }}" class="flex gap-2 mb-6">
        @csrf
        <input type="text" name="name" placeholder="Nama kategori baru..."
            class="flex-1 p-2 border border-gray-300 focus:border-amber-400 rounded-lg focus:outline-none text-sm" required>
        <button class="bg-amber-600 hover:bg-amber-700 px-4 py-2 rounded-lg font-medium text-white text-sm transition">
            + Tambah
        </button>
    </form>

    <div class="bg-white shadow rounded-xl overflow-hidden">
        @forelse($categories as $cat)
        <div class="flex justify-between items-center hover:bg-gray-50 p-3 border-b">
            <span class="font-medium text-gray-800">{{ $cat->name }}</span>
            <form method="POST" action="{{ route('categories.destroy', $cat) }}"
                onsubmit="return confirm('Hapus kategori {{ $cat->name }}?')">
                @csrf @method('DELETE')
                <button class="font-medium text-red-500 hover:text-red-700 text-sm">🗑 Hapus</button>
            </form>
        </div>
        @empty
        <div class="p-6 text-gray-400 text-center">Belum ada kategori</div>
        @endforelse
    </div>
</div>
@endsection