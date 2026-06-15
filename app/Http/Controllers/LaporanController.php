<?php
namespace App\Http\Controllers;
use App\Models\Transaction;
use Illuminate\Http\Request;

class LaporanController extends Controller
{
    public function index(Request $request) {
        $date = $request->date ?? today()->toDateString();
        $transactions = Transaction::with('items.product', 'user')
            ->whereDate('created_at', $date)
            ->latest()
            ->get();
        $total = $transactions->sum('total_amount');
        return view('laporan.index', compact('transactions', 'total', 'date'));
    }
}