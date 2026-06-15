@extends('layouts.app')
@section('content')
<div class="flex justify-between items-center mb-4">
    <h1 class="font-bold text-amber-700 text-xl">📦 Daftar Produk</h1>
    <a href="{{ route('products.create') }}"
        class="bg-amber-600 hover:bg-amber-700 px-4 py-2 rounded-lg font-medium text-white text-sm transition">
        + Tambah Produk
    </a>
</div>

<div class="bg-white shadow rounded-xl overflow-hidden">
    <table class="w-full text-sm">
        <thead class="bg-amber-50 text-amber-800 text-left">
            <tr>
                <th class="p-3">Nama Produk</th>
                <th class="p-3">Kategori</th>
                <th class="p-3 text-right">Harga</th>
                <th class="p-3 text-center">Stok</th>
                <th class="p-3 text-center">Status</th>
                <th class="p-3 text-center">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($products as $p)
            <tr class="hover:bg-gray-50 border-t">
                <td class="p-3 font-medium">{{ $p->name }}</td>
                <td class="p-3 text-gray-500">{{ $p->category->name }}</td>
                <td class="p-3 text-right">Rp {{ number_format($p->price,0,',','.') }}</td>
                <td class="p-3 text-center">
                    <span class="{{ $p->stock < 10 ? 'text-red-500 font-bold' : 'text-gray-700' }}">
                        {{ $p->stock }}
                    </span>
                </td>
                <td class="p-3 text-center">
                    <span class="px-2 py-1 rounded-full text-xs font-medium
                        {{ $p->is_active ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-600' }}">
                        {{ $p->is_active ? 'Aktif' : 'Nonaktif' }}
                    </span>
                </td>
                <td class="p-3 text-center">
                    <div class="flex justify-center gap-2">
                        <a href="{{ route('products.edit', $p) }}"
                            class="font-medium text-blue-600 text-xs hover:underline">Edit</a>
                        <form method="POST" action="{{ route('products.destroy', $p) }}"
                            onsubmit="return confirm('Hapus produk {{ $p->name }}?')">
                            @csrf @method('DELETE')
                            <button class="font-medium text-red-500 text-xs hover:underline">Hapus</button>
                        </form>
                    </div>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="6" class="p-8 text-gray-400 text-center">
                    Belum ada produk. <a href="{{ route('products.create') }}" class="text-amber-600 hover:underline">Tambah sekarang</a>
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection