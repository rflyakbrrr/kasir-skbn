@extends('layouts.app')
@section('content')
{{-- Container Utama dengan Background Gradien --}}
<div class="flex bg-slate-50 h-screen overflow-hidden font-sans" style="background: linear-gradient(135deg, #fff1eb 0%, #ace0f9 100%);">

    {{-- KIRI: Daftar Menu --}}
    <div class="flex flex-col p-6 w-2/3 overflow-hidden">
        {{-- Header --}}
        <div class="flex justify-between items-center mb-6">
            <div>
                <h1 class="bg-clip-text bg-gradient-to-r from-slate-700 to-slate-500 font-extrabold text-transparent text-3xl tracking-tight">
                    Menu Sate Kambing Baba nusi
                </h1>
                <p class="mt-1 font-medium text-slate-500 text-sm">Pilih menu favorit Anda hari ini </p>
            </div>
            <div class="bg-white/60 shadow-sm backdrop-blur-md px-4 py-2 border border-white rounded-full">
                <span class="font-bold text-slate-700 text-sm" id="clock-display">Jam: 00:00</span>
            </div>
        </div>

        {{-- Filter Kategori --}}
        <div class="flex gap-3 mb-4 pb-3 overflow-x-auto no-scrollbar">
            <button onclick="filterCategory('all')"
                class="flex-shrink-0 bg-gradient-to-r from-orange-500 to-red-500 shadow-md filter-btn px-6 py-2 rounded-full font-bold text-white text-sm transition-all duration-300">
                Semua Menu
            </button>
            @foreach($categories as $cat)
            <button onclick="filterCategory({{ $cat->id }})"
                class="flex-shrink-0 bg-white shadow-sm filter-btn px-6 py-2 border border-slate-200 hover:border-orange-300 rounded-full font-semibold text-slate-600 hover:text-orange-600 text-sm transition-all duration-300">
                {{ $cat->name }}
            </button>
            @endforeach
        </div>

        {{-- Grid Produk (Scrollable) --}}
        <div class="flex-1 pr-2 overflow-y-auto custom-scrollbar">
            <div class="gap-4 grid grid-cols-3 pb-4">
                @foreach($products as $product)
                <div class="group relative bg-white shadow-sm hover:shadow-xl p-4 border border-slate-100 rounded-2xl transition-all hover:-translate-y-1 duration-300 cursor-pointer product-card"
                     data-category="{{ $product->category_id }}"
                     onclick="addToCart({{ $product->id }}, '{{ addslashes($product->name) }}', {{ $product->price }})">

                    {{-- Decorative gradient blob --}}
                    <div class="-top-4 -right-4 absolute bg-gradient-to-br from-orange-100 to-red-100 opacity-0 group-hover:opacity-100 blur-xl rounded-full w-16 h-16 transition-opacity duration-500"></div>

                    <div class="z-10 relative text-center">
                        <div class="flex justify-center items-center bg-slate-50 shadow-inner mx-auto mb-3 rounded-full w-14 h-14 text-3xl">
                            
                        </div>
                        <h3 class="mb-1 font-bold text-slate-800 group-hover:text-orange-600 text-sm leading-tight transition-colors">
                            {{ $product->name }}
                        </h3>
                        <div class="font-bold text-orange-600 text-lg">
                            Rp {{ number_format($product->price, 0, ',', '.') }}
                        </div>
                        <div class="mt-2 font-medium text-slate-400 text-xs">
                            Stok: {{ $product->stock }}
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </div>

    {{-- KANAN: Keranjang (Fixed Width) --}}
    <div class="relative flex flex-col bg-white/80 shadow-2xl backdrop-blur-lg border-white/50 border-l w-1/3">
        {{-- Decorative Curve Top --}}
        <div class="top-0 left-0 absolute bg-gradient-to-r from-slate-700 to-slate-500 shadow-lg rounded-b-3xl w-full h-4"></div>

        <div class="bg-white/40 p-5 pt-6 border-slate-100 border-b">
            <div class="flex items-center gap-2">
                <div class="bg-orange-100 p-2 rounded-lg text-orange-600">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z" />
                    </svg>
                </div>
                <div>
                    <h2 class="font-bold text-slate-800 text-xl">Pesanan Aktif</h2>
                    <p class="text-slate-500 text-xs">Silakan pilih metode pembayaran</p>
                </div>
            </div>
        </div>

        {{-- Items Area --}}
        <div class="flex-1 bg-slate-50/50 p-4 overflow-y-auto custom-scrollbar" id="cart-items">
            <div class="flex flex-col justify-center items-center opacity-50 mt-10 text-center">
                <div class="mb-4 text-6xl">🛒</div>
                <p class="font-medium text-slate-500">Keranjang masih kosong</p>
                <p class="text-slate-400 text-xs">Klik menu di kiri untuk menambah</p>
            </div>
        </div>

        {{-- Footer Controls --}}
        <div class="bg-white shadow-[0_-4px_20px_rgba(0,0,0,0.05)] p-5 border-slate-100 border-t">

            {{-- Total Display --}}
            <div class="flex justify-between items-end mb-4">
                <span class="font-medium text-slate-500 text-sm">Total Pembayaran</span>
                <span class="bg-clip-text bg-gradient-to-r from-slate-700 to-slate-500 font-extrabold text-transparent text-3xl" id="total-display">Rp 0</span>
            </div>

            {{-- Payment Methods --}}
            <div class="gap-2 grid grid-cols-3 mb-4">
                <button type="button" onclick="setPayment('cash')" id="pay-cash"
                    class="flex flex-col justify-center items-center bg-orange-50 shadow-sm p-2 border-2 border-orange-500 rounded-xl font-bold text-orange-700 text-xs hover:scale-105 transition-all">
                    <span class="mb-1 text-xl"></span> Cash
                </button>
                <button type="button" onclick="setPayment('transfer')" id="pay-transfer"
                    class="flex flex-col justify-center items-center bg-white p-2 border-2 border-slate-200 rounded-xl font-bold text-slate-600 text-xs hover:scale-105 transition-all">
                    <span class="mb-1 text-xl"></span> Transfer
                </button>
                <button type="button" onclick="setPayment('qris')" id="pay-qris"
                    class="flex flex-col justify-center items-center bg-white p-2 border-2 border-slate-200 rounded-xl font-bold text-slate-600 text-xs hover:scale-105 transition-all">
                    <span class="mb-1 text-xl"></span> QRIS
                </button>
            </div>

            {{-- Info Transfer --}}
            <div id="info-transfer" class="hidden bg-blue-50 mb-3 p-3 border border-blue-100 rounded-lg">
                <p class="mb-1 font-bold text-blue-800 text-xs">Bank BCA: 1234567890</p>
                <p class="text-blue-600 text-xs">A.n. Warung Sate Kambing</p>
            </div>

            {{-- Info QRIS --}}
            <div id="info-qris" class="hidden flex-col justify-center items-center bg-purple-50 mb-3 p-3 border border-purple-100 rounded-lg">
                <div class="flex justify-center items-center bg-white mx-auto mb-1 border-2 border-purple-200 rounded-lg w-20 h-20 text-4xl">📱</div>
                <p class="font-bold text-purple-800 text-xs text-center">Scan di Meja Kasir</p>
            </div>

            {{-- Cash Input --}}
            <div id="cash-section">
                <input type="number" id="paid-input" oninput="hitungKembalian()"
                    placeholder="Uang Tunai dibayarkan..."
                    class="mb-2 px-4 py-3 border-2 border-slate-200 focus:border-orange-500 rounded-xl focus:outline-none w-full font-bold text-slate-700 placeholder:text-slate-300 text-lg text-right transition-all">

                <div class="flex justify-between items-center bg-slate-100 mb-4 p-2 rounded-lg">
                    <span class="font-bold text-slate-500 text-xs uppercase">Kembalian</span>
                    <span class="font-black text-green-600 text-lg" id="change-display">Rp 0</span>
                </div>
            </div>

            {{-- Action Buttons --}}
            <div class="flex gap-2">
                <button onclick="clearCart()"
                    class="flex justify-center items-center bg-slate-100 hover:bg-red-50 p-3 rounded-xl w-1/4 text-slate-500 hover:text-red-500 transition-all">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                    </svg>
                </button>
                <button onclick="prosesTransaksi()"
                    class="flex justify-center items-center gap-2 bg-gradient-to-r from-orange-500 hover:from-orange-600 to-red-500 hover:to-red-600 shadow-lg shadow-orange-200 p-3 rounded-xl w-3/4 font-bold text-white text-lg active:scale-95 transition-all">
                    <span>Check Out</span>
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3" />
                    </svg>
                </button>
            </div>
        </div>
    </div>
</div>

{{-- Modal Struk (Receipt Modal) --}}
<div id="receipt-modal" class="hidden z-50 fixed inset-0 flex justify-center items-center p-4">
    <div class="absolute inset-0 bg-slate-900/60 backdrop-blur-sm" onclick="closeReceiptModal()"></div>
    <div class="z-10 relative bg-white shadow-2xl rounded-2xl w-full max-w-sm overflow-hidden animate-fade-in-up">
        <div class="flex justify-between items-center bg-gradient-to-r from-slate-700 to-slate-500 p-4 text-white">
            <h3 class="flex items-center gap-2 font-bold text-lg">
                <span>🧾</span> Struk Transaksi
            </h3>
            <button onclick="closeReceiptModal()" class="hover:bg-white/20 p-1 rounded-full transition">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                </svg>
            </button>
        </div>
        <iframe id="receipt-iframe" class="bg-slate-50 border-none w-full h-96"></iframe>
        <div class="flex gap-2 p-4 border-slate-100 border-t">
            {{-- FIX: Tombol print yang sebelumnya duplikat & SVG-nya terpotong --}}
            <button onclick="printReceiptFromIframe()"
                class="flex flex-1 justify-center items-center gap-2 bg-slate-800 hover:bg-slate-900 shadow-lg py-3 rounded-xl font-bold text-white transition-all">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h8z" />
                </svg>
                Cetak
            </button>
            <button onclick="closeReceiptModal()"
                class="flex-1 bg-slate-100 hover:bg-slate-200 py-3 rounded-xl font-bold text-slate-600 transition-all">
                Tutup
            </button>
        </div>
    </div>
</div>

<style>
/* Custom Scrollbar */
.custom-scrollbar::-webkit-scrollbar { width: 6px; }
.custom-scrollbar::-webkit-scrollbar-track { background: #f1f5f9; border-radius: 10px; }
.custom-scrollbar::-webkit-scrollbar-thumb { background: #cbd5e1; border-radius: 10px; }
.custom-scrollbar::-webkit-scrollbar-thumb:hover { background: #94a3b8; }

/* FIX: Ganti @apply (tidak support CDN) dengan CSS biasa */
.filter-btn.active {
    outline: 2px solid #fb923c;
    outline-offset: 2px;
}

/* Animations */
@keyframes fadeInUp {
    from { opacity: 0; transform: translateY(20px); }
    to   { opacity: 1; transform: translateY(0); }
}
.animate-fade-in-up { animation: fadeInUp 0.3s ease-out forwards; }
</style>

<script>
// ==========================================
// VARIABEL & INISIALISASI
// ==========================================
let cart = {};
let total = 0;
let paymentMethod = 'cash';

function fmt(n) {
    return 'Rp ' + parseInt(n).toLocaleString('id-ID');
}

// Update Jam Realtime
function updateClock() {
    const now = new Date();
    const timeString = now.toLocaleTimeString('id-ID', { hour: '2-digit', minute: '2-digit' });
    const el = document.getElementById('clock-display');
    if (el) el.textContent = 'Jam: ' + timeString;
}
setInterval(updateClock, 1000);
updateClock();

// ==========================================
// FUNGSI KERANJANG (CART)
// ==========================================
function addToCart(id, name, price) {
    if (cart[id]) {
        cart[id].qty++;
    } else {
        cart[id] = { name, price, qty: 1 };
    }
    renderCart();
}

function removeItem(id) {
    if (cart[id]) {
        if (cart[id].qty > 1) {
            cart[id].qty--;
        } else {
            delete cart[id];
        }
        renderCart();
    }
}

function renderCart() {
    const el = document.getElementById('cart-items');
    total = 0;

    if (!Object.keys(cart).length) {
        el.innerHTML = `
            <div class="flex flex-col justify-center items-center opacity-50 mt-10 text-center">
                <div class="mb-4 text-6xl">🛒</div>
                <p class="font-medium text-slate-500">Keranjang masih kosong</p>
                <p class="text-slate-400 text-xs">Klik menu di kiri untuk menambah</p>
            </div>`;
        document.getElementById('total-display').textContent = fmt(0);
        document.getElementById('change-display').textContent = fmt(0);
        return;
    }

    let html = '';
    for (const [id, item] of Object.entries(cart)) {
        const sub = item.price * item.qty;
        total += sub;
        // FIX: Escape nama item dengan benar untuk inline onclick
        const safeName = item.name.replace(/'/g, "\\'");
        html += `
        <div class="flex justify-between items-center bg-white shadow-sm hover:shadow-md mb-2 p-3 border border-slate-100 rounded-xl transition-all">
            <div class="flex-1 min-w-0">
                <h4 class="font-bold text-slate-800 text-sm truncate">${item.name}</h4>
                <p class="text-slate-400 text-xs">${fmt(item.price)} &times; ${item.qty}</p>
            </div>
            <div class="flex items-center gap-2">
                <button onclick="removeItem(${id})"
                    class="flex justify-center items-center bg-red-50 hover:bg-red-100 rounded-lg w-7 h-7 font-bold text-red-500 transition-all">−</button>
                <span class="w-8 font-bold text-slate-700 text-sm text-center">${item.qty}</span>
                <button onclick="addToCart(${id},'${safeName}',${item.price})"
                    class="flex justify-center items-center bg-green-50 hover:bg-green-100 rounded-lg w-7 h-7 font-bold text-green-500 transition-all">+</button>
                <div class="w-20 font-bold text-orange-600 text-sm text-right">${fmt(sub)}</div>
            </div>
        </div>`;
    }

    el.innerHTML = html;
    document.getElementById('total-display').textContent = fmt(total);
    hitungKembalian();
}

function hitungKembalian() {
    const paid = parseInt(document.getElementById('paid-input').value) || 0;
    const change = paid - total;
    const changeEl = document.getElementById('change-display');
    changeEl.textContent = fmt(Math.max(0, change));
    changeEl.className = change >= 0
        ? 'font-black text-lg text-green-600'
        : 'font-black text-lg text-red-500';
}

// ==========================================
// FILTER KATEGORI
// ==========================================
function filterCategory(id) {
    document.querySelectorAll('.filter-btn').forEach(btn => {
        btn.classList.remove('bg-gradient-to-r', 'from-orange-500', 'to-red-500', 'text-white', 'shadow-md');
        btn.classList.add('bg-white', 'text-slate-600');
    });

    // Highlight tombol yang diklik
    event.currentTarget.classList.add('bg-gradient-to-r', 'from-orange-500', 'to-red-500', 'text-white', 'shadow-md');
    event.currentTarget.classList.remove('bg-white', 'text-slate-600');

    document.querySelectorAll('.product-card').forEach(card => {
        card.style.display = (id === 'all' || card.dataset.category == id) ? 'block' : 'none';
    });
}

// ==========================================
// PEMBAYARAN
// ==========================================
function setPayment(method) {
    paymentMethod = method;

    const styles = {
        cash:     'border-orange-500 bg-orange-50 text-orange-700',
        transfer: 'border-blue-500 bg-blue-50 text-blue-700',
        qris:     'border-purple-500 bg-purple-50 text-purple-700',
    };
    const defaultStyle = 'border-slate-200 bg-white text-slate-600';
    const base = 'flex flex-col items-center justify-center p-2 rounded-xl border-2 font-bold text-xs transition-all hover:scale-105';

    ['cash', 'transfer', 'qris'].forEach(m => {
        const btn = document.getElementById('pay-' + m);
        btn.className = base + ' ' + (m === method ? styles[m] : defaultStyle);
    });

    document.getElementById('cash-section').classList.toggle('hidden', method !== 'cash');
    document.getElementById('info-transfer').classList.toggle('hidden', method !== 'transfer');

    // FIX: info-qris pakai flex, bukan block, saat ditampilkan
    const qrisEl = document.getElementById('info-qris');
    if (method === 'qris') {
        qrisEl.classList.remove('hidden');
        qrisEl.classList.add('flex');
    } else {
        qrisEl.classList.add('hidden');
        qrisEl.classList.remove('flex');
    }
}

function resetCart() {
    cart = {};
    total = 0;
    renderCart();
    document.getElementById('paid-input').value = '';
    setPayment('cash');
}

function clearCart() {
    if (!Object.keys(cart).length) return;
    if (confirm('Yakin ingin mengosongkan keranjang?')) resetCart();
}

// ==========================================
// PROSES TRANSAKSI
// ==========================================
function prosesTransaksi() {
    if (!Object.keys(cart).length) {
        alert('Mohon pilih menu terlebih dahulu!');
        return;
    }

    let paid = total;
    let change = 0;

    if (paymentMethod === 'cash') {
        paid = parseInt(document.getElementById('paid-input').value) || 0;
        if (paid < total) {
            alert('Uang yang dibayarkan kurang!');
            return;
        }
        change = paid - total;
    }

    const methodLabels = { cash: 'Cash', transfer: 'Transfer Bank', qris: 'QRIS' };
    const confirmMsg = `Total: ${fmt(total)}\nMetode: ${methodLabels[paymentMethod]}`
        + (paymentMethod === 'cash' ? `\nUang Masuk: ${fmt(paid)}\nKembalian: ${fmt(change)}` : '')
        + '\n\nLanjutkan transaksi?';

    if (!confirm(confirmMsg)) return;

    const btn = document.querySelector('button[onclick="prosesTransaksi()"]');
    const originalHTML = btn.innerHTML;
    btn.innerHTML = `<svg class="mr-2 w-5 h-5 text-white animate-spin" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg> Memproses...`;
    btn.disabled = true;

    fetch('{{ route("kasir.store") }}', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
        },
        body: JSON.stringify({ cart, total, paid, change, payment_method: paymentMethod })
    })
    .then(res => res.json())
    .then(data => {
        btn.innerHTML = originalHTML;
        btn.disabled = false;
        if (data.success) {
            document.getElementById('receipt-iframe').src = '/kasir/struk/' + data.transaction_id;
            document.getElementById('receipt-modal').classList.remove('hidden');
            resetCart();
        } else {
            alert('Terjadi kesalahan: ' + (data.message || 'Coba lagi nanti'));
        }
    })
    .catch(err => {
        console.error('Error:', err);
        btn.innerHTML = originalHTML;
        btn.disabled = false;
        alert('Gagal terhubung ke server. Periksa koneksi internet Anda.');
    });
}

// ==========================================
// MODAL STRUK
// ==========================================
function closeReceiptModal() {
    document.getElementById('receipt-modal').classList.add('hidden');
    document.getElementById('receipt-iframe').src = '';
}

function printReceiptFromIframe() {
    const iframe = document.getElementById('receipt-iframe');
    if (iframe && iframe.contentWindow) {
        iframe.contentWindow.focus();
        iframe.contentWindow.print();
    }
}
</script>
@endsection
