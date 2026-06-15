<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Struk {{ $transaction->invoice_number }}</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Courier New', monospace; font-size: 12px; 
               max-width: 280px; margin: 10px auto; padding: 10px; }
        .center { text-align: center; }
        .bold { font-weight: bold; }
        .big { font-size: 15px; }
        .divider { border-top: 1px dashed #333; margin: 6px 0; }
        .row { display: flex; justify-content: space-between; margin: 3px 0; }
        .item-name { margin: 4px 0 1px; }
        @media print {
            body { margin: 0; }
            .no-print { display: none; }
        }
    </style>
</head>
<body>
    <div class="center bold big">🥩 SATE KAMBING SKBN</div>
    <div class="center" style="margin-top:2px">Jl. Raya Sate No. 1</div>
    <div class="center">Telp: 08xx-xxxx-xxxx</div>
    <div class="divider"></div>

    <div class="row"><span>No. Invoice</span><span>{{ $transaction->invoice_number }}</span></div>
    <div class="row"><span>Kasir</span><span>{{ $transaction->user->name }}</span></div>
    <div class="row">
        <span>Tanggal</span>
        <span>{{ $transaction->created_at->format('d/m/Y H:i') }}</span>
    </div>

    <div class="divider"></div>

    @foreach($transaction->items as $item)
    <div class="item-name bold">{{ $item->product->name }}</div>
    <div class="row">
        <span>  {{ $item->quantity }} x Rp {{ number_format($item->price,0,',','.') }}</span>
        <span>Rp {{ number_format($item->subtotal,0,',','.') }}</span>
    </div>
    @endforeach

    <div class="divider"></div>
    <div class="row bold big">
        <span>TOTAL</span>
        <span>Rp {{ number_format($transaction->total_amount,0,',','.') }}</span>
    </div>
    <div class="row">
        <span>Metode</span>
        <span class="bold">
            @switch($transaction->payment_method)
                @case('transfer') 🏦 Transfer Bank @break
                @case('qris') 📱 QRIS @break
                @default 💵 Cash
            @endswitch
        </span>
    </div>
    @if($transaction->payment_method === 'cash')
    <div class="row">
        <span>Bayar</span>
        <span>Rp {{ number_format($transaction->paid_amount,0,',','.') }}</span>
    </div>
    <div class="row bold">
        <span>Kembali</span>
        <span>Rp {{ number_format($transaction->change_amount,0,',','.') }}</span>
    </div>
    @else
    <div class="row">
        <span>Dibayar</span>
        <span>Rp {{ number_format($transaction->total_amount,0,',','.') }}</span>
    </div>
    @endif

    <div class="divider"></div>
    <div class="center" style="margin-top:6px">Terima kasih atas kunjungan Anda!</div>
    <div class="center">Selamat menikmati sate kami 😊</div>
    <div class="divider"></div>

    <div class="center no-print" style="margin-top:10px">
        <button onclick="window.print()" 
            style="background:#d97706;color:white;border:none;padding:8px 20px;border-radius:8px;cursor:pointer;font-size:13px">
            🖨️ Cetak Struk
        </button>
        <button onclick="window.close()"
            style="background:#6b7280;color:white;border:none;padding:8px 20px;border-radius:8px;cursor:pointer;font-size:13px;margin-left:8px">
            ✕ Tutup
        </button>
    </div>
    <script>
        if (window.self !== window.top) {
            document.querySelector('.no-print').style.display = 'none';
        }
    </script>
</body>
</html>