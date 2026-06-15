@extends('layouts.app')
@section('content')
<div class="flex justify-between items-center mb-4">
    <h1 class="font-bold text-amber-700 text-xl">📊 Laporan Penjualan</h1>
    <form method="GET" class="flex items-center gap-2">
        <input type="date" name="date" value="{{ $date }}"
            class="p-2 border border-gray-300 focus:border-amber-400 rounded-lg focus:outline-none text-sm">
        <button class="bg-amber-600 hover:bg-amber-700 px-4 py-2 rounded-lg text-white text-sm transition">
            🔍 Filter
        </button>
    </form>
</div>

{{-- Ringkasan --}}
<div class="gap-4 grid grid-cols-3 mb-6">
    <div class="bg-white shadow p-4 rounded-xl text-center">
        <p class="mb-1 text-gray-500 text-sm">Total Transaksi</p>
        <p class="font-bold text-amber-600 text-3xl">{{ $transactions->count() }}</p>
    </div>
    <div class="bg-white shadow p-4 rounded-xl text-center">
        <p class="mb-1 text-gray-500 text-sm">Total Pendapatan</p>
        <p class="font-bold text-green-600 text-2xl">Rp {{ number_format($total,0,',','.') }}</p>
    </div>
    <div class="bg-white shadow p-4 rounded-xl text-center">
        <p class="mb-1 text-gray-500 text-sm">Rata-rata/Transaksi</p>
        <p class="font-bold text-blue-600 text-2xl">
            Rp {{ $transactions->count() ? number_format($total/$transactions->count(),0,',','.') : 0 }}
        </p>
    </div>
</div>

{{-- Tabel Transaksi --}}
<div class="bg-white shadow rounded-xl overflow-hidden">
    <table class="w-full text-sm">
        <thead class="bg-amber-50 text-amber-800 text-left">
            <tr>
                <th class="p-3">No. Invoice</th>
                <th class="p-3">Kasir</th>
                <th class="p-3">Waktu</th>
                <th class="p-3">Item</th>
                <th class="p-3 text-right">Total</th>
                <th class="p-3 text-center">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($transactions as $t)
            <tr class="hover:bg-gray-50 border-t">
                <td class="p-3 font-mono text-gray-600 text-xs">{{ $t->invoice_number }}</td>
                <td class="p-3">{{ $t->user->name }}</td>
                <td class="p-3 text-gray-500">{{ $t->created_at->format('H:i') }}</td>
                <td class="p-3 text-gray-500">{{ $t->items->count() }} item</td>
                <td class="p-3 font-semibold text-gray-800 text-right">
                    Rp {{ number_format($t->total_amount,0,',','.') }}
                </td>
                <td class="p-3 text-center">
                    <a href="{{ route('kasir.struk', $t) }}" target="_blank"
                        class="font-medium text-amber-600 hover:text-amber-800 text-xs hover:underline">
                        🖨️ Struk
                    </a>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="6" class="p-8 text-gray-400 text-center">
                    Belum ada transaksi pada tanggal {{ \Carbon\Carbon::parse($date)->format('d F Y') }}
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection