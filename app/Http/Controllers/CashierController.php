<?php
namespace App\Http\Controllers;
use App\Models\Product;
use App\Models\Category;
use App\Models\Transaction;
use App\Models\TransactionItem;
use Illuminate\Http\Request;

class CashierController extends Controller
{
    public function index() {
        $products   = Product::where('is_active', true)->with('category')->get();
        $categories = Category::all();
        return view('kasir.index', compact('products', 'categories'));
    }

    public function store(Request $request) {
        $invoice = 'INV-' . date('Ymd') . '-' . str_pad(rand(1,999), 3, '0', STR_PAD_LEFT);

        $transaction = Transaction::create([
            'invoice_number' => $invoice,
            'user_id'        => auth()->id(),
            'total_amount'   => $request->total,
            'paid_amount'    => $request->paid,
            'change_amount'  => $request->change,
            'payment_method' => $request->payment_method ?? 'cash',
        ]);

        foreach ($request->cart as $productId => $item) {
            TransactionItem::create([
                'transaction_id' => $transaction->id,
                'product_id'     => $productId,
                'quantity'       => $item['qty'],
                'price'          => $item['price'],
                'subtotal'       => $item['price'] * $item['qty'],
            ]);
            Product::find($productId)->decrement('stock', $item['qty']);
        }

        return response()->json(['success' => true, 'transaction_id' => $transaction->id]);
    }

    public function struk($id) {
        $transaction = Transaction::with('items.product', 'user')->findOrFail($id);
        return view('kasir.struk', compact('transaction'));
    }
}