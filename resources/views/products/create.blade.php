@extends('layouts.app')
@section('content')
<div class="bg-white shadow mx-auto p-6 rounded-xl max-w-lg">
    <h1 class="mb-5 font-bold text-amber-700 text-xl">➕ Tambah Produk Baru</h1>
    <form method="POST" action="{{ route('products.store') }}">
        @csrf
        <div class="mb-4">
            <label class="block mb-1 font-medium text-gray-700 text-sm">Kategori</label>
            <select name="category_id" class="p-2 border border-gray-300 focus:border-amber-400 rounded-lg focus:outline-none w-full" required>
                <option value="">-- Pilih Kategori --</option>
                @foreach($categories as $cat)
                <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                @endforeach
            </select>
        </div>
        <div class="mb-4">
            <label class="block mb-1 font-medium text-gray-700 text-sm">Nama Produk</label>
            <input type="text" name="name" placeholder="Contoh: Sate Kambing 10 tusuk"
                class="p-2 border border-gray-300 focus:border-amber-400 rounded-lg focus:outline-none w-full" required>
        </div>
        <div class="mb-4">
            <label class="block mb-1 font-medium text-gray-700 text-sm">Harga (Rp)</label>
            <input type="number" name="price" placeholder="Contoh: 35000"
                class="p-2 border border-gray-300 focus:border-amber-400 rounded-lg focus:outline-none w-full" required>
        </div>
        <div class="mb-4">
            <label class="block mb-1 font-medium text-gray-700 text-sm">Stok Awal</label>
            <input type="number" name="stock" value="0"
                class="p-2 border border-gray-300 focus:border-amber-400 rounded-lg focus:outline-none w-full" required>
        </div>
        <div class="mb-5">
            <label class="flex items-center gap-2 text-gray-700 text-sm cursor-pointer">
                <input type="checkbox" name="is_active" value="1" checked class="w-4 h-4 accent-amber-600">
                Produk Aktif (tampil di kasir)
            </label>
        </div>
        <div class="flex gap-3">
            <button type="submit"
                class="bg-amber-600 hover:bg-amber-700 px-6 py-2 rounded-lg font-medium text-white transition">
                💾 Simpan
            </button>
            <a href="{{ route('products.index') }}"
                class="hover:bg-gray-50 px-6 py-2 border border-gray-300 rounded-lg text-gray-600 transition">
                Batal
            </a>
        </div>
    </form>
</div>
@endsection