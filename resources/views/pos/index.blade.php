@extends('layouts.pos')

@section('content')
<!-- Left Side: Menu Grid & Search -->
<div class="pos-menu-section d-flex flex-column gap-4">
    <!-- Today's Cashier Statistics Cards -->
    <div class="row g-3">
        <div class="col-12 col-sm-6">
            <div class="card border-0 shadow-sm p-3 bg-white" style="border-radius: 12px; border-left: 5px solid var(--primary-coffee-light) !important;">
                <div class="d-flex align-items-center gap-3">
                    <div class="p-3 rounded-circle bg-success bg-opacity-10" style="color: #198754; width: 50px; height: 50px; display: flex; align-items: center; justify-content: center;">
                        <i class="fa-solid fa-wallet fs-4"></i>
                    </div>
                    <div>
                        <small class="text-muted d-block text-uppercase fw-bold" style="font-size: 0.7rem; letter-spacing: 0.5px;">Pendapatan Hari Ini</small>
                        <h4 class="fw-bold mb-0 text-coffee">Rp {{ number_format($pendapatanHariIni, 0, ',', '.') }}</h4>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-12 col-sm-6">
            <div class="card border-0 shadow-sm p-3 bg-white" style="border-radius: 12px; border-left: 5px solid var(--dark-charcoal) !important;">
                <div class="d-flex align-items-center gap-3">
                    <div class="p-3 rounded-circle bg-primary bg-opacity-10" style="color: #0d6efd; width: 50px; height: 50px; display: flex; align-items: center; justify-content: center;">
                        <i class="fa-solid fa-receipt fs-4"></i>
                    </div>
                    <div>
                        <small class="text-muted d-block text-uppercase fw-bold" style="font-size: 0.7rem; letter-spacing: 0.5px;">Total Transaksi Hari Ini</small>
                        <h4 class="fw-bold mb-0 text-dark">{{ $transaksiHariIni }} Transaksi</h4>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    @if($pendingTransaksis->count() > 0)
    <div class="card border-0 shadow-sm p-4 text-white" style="border-radius: 12px; background: linear-gradient(135deg, var(--primary-coffee) 0%, var(--primary-coffee-dark) 100%) !important; border: 1px solid rgba(197, 168, 128, 0.25) !important;">
        <h6 class="fw-bold mb-3 text-cream-light"><i class="fa-solid fa-hourglass-half me-2"></i> Tagihan Meja Aktif (Belum Lunas)</h6>
        <div class="d-flex flex-wrap gap-2">
            @foreach($pendingTransaksis as $pt)
                <div class="btn-group shadow-sm" role="group">
                    <button type="button" class="btn btn-outline-coffee btn-sm py-2 px-3 text-white" style="border-color: rgba(197, 168, 128, 0.3);" onclick="loadPendingTransaction({{ $pt->id }}, '{{ $pt->nomor_meja }}', '{{ $pt->nama_pelanggan }}', {{ json_encode($pt->details) }}, '{{ $pt->metode_pembayaran }}')">
                        <strong>Meja {{ $pt->nomor_meja }}</strong> ({{ $pt->nama_pelanggan }}) - Rp {{ number_format($pt->total_bayar, 0, ',', '.') }}
                    </button>
                    <button type="button" class="btn btn-coffee btn-sm px-3" onclick="payPendingTransaction({{ $pt->id }}, {{ $pt->total_bayar }}, '{{ $pt->nomor_meja }}')">
                        <i class="fa-solid fa-check me-1"></i> Bayar
                    </button>
                </div>
            @endforeach
        </div>
    </div>
    @endif
    
    <!-- Search & Filter Category Row -->
    <div class="row g-3">
        <div class="col-12 col-md-5">
            <div class="input-group shadow-sm" style="border-radius: 10px; overflow: hidden;">
                <span class="input-group-text bg-white border-0 text-muted"><i class="fa-solid fa-magnifying-glass"></i></span>
                <input type="text" id="search-input" class="form-control border-0 bg-white" placeholder="Cari kopi atau minuman non-kopi..." style="box-shadow: none;">
            </div>
        </div>
        <div class="col-12 col-md-7">
            <div class="d-flex gap-2 overflow-x-auto pb-2" style="scrollbar-width: none;">
                <button type="button" class="category-btn active" onclick="filterCategory('all', this)">Semua</button>
                @foreach($categories as $cat)
                    <button type="button" class="category-btn" onclick="filterCategory('{{ $cat->id }}', this)">{{ $cat->nama }}</button>
                @endforeach
            </div>
        </div>
    </div>

    <!-- Menus Grid -->
    <div class="row row-cols-2 row-cols-sm-3 row-cols-md-4 g-4" id="menus-grid">
        @foreach($menus as $menu)
            <div class="col menu-item-container" data-category="{{ $menu->kategori_id }}" data-name="{{ strtolower($menu->nama) }}">
                <div class="menu-card" onclick="addToCart({{ $menu->id }}, '{{ addslashes($menu->nama) }}', {{ $menu->harga }})">
                    @if($menu->foto)
                        <img src="{{ asset($menu->foto) }}" alt="{{ $menu->nama }}" class="menu-card-img">
                    @else
                        <div class="menu-card-img d-flex align-items-center justify-content-center bg-light text-muted">
                            <i class="fa-solid fa-mug-hot fs-1 text-secondary opacity-50"></i>
                        </div>
                    @endif
                    <div class="menu-card-body">
                        <h6 class="menu-card-title">{{ $menu->nama }}</h6>
                        <div class="d-flex justify-content-between align-items-center mt-2">
                            <span class="menu-card-price">Rp {{ number_format($menu->harga, 0, ',', '.') }}</span>
                            <span class="badge bg-secondary" style="font-size: 0.7rem;">{{ $menu->kategori->nama }}</span>
                        </div>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
</div>

<!-- Right Side: Order Cart -->
<div class="pos-cart-section">
    <div class="cart-header">
        <h5 class="fw-bold mb-0 text-coffee"><i class="fa-solid fa-shopping-cart me-2"></i> Keranjang Pesanan</h5>
        <button class="btn btn-sm btn-outline-danger border-0" onclick="clearCart()">
            <i class="fa-solid fa-trash-can me-1"></i> Kosongkan
        </button>
    </div>

    <!-- Cart Items Container -->
    <div class="cart-items" id="cart-container">
        <!-- Empty State -->
        <div id="cart-empty-state" class="text-center py-5">
            <i class="fa-solid fa-receipt text-muted opacity-25 mb-3" style="font-size: 4rem;"></i>
            <p class="text-muted mb-0">Keranjang masih kosong.</p>
            <small class="text-muted">Klik menu di sebelah kiri untuk memesan.</small>
        </div>
    </div>

    <!-- Checkout Form -->
    <div class="cart-checkout-form">
        <form id="checkout-form" onsubmit="submitTransaction(event)">
            <div class="row g-2 mb-3">
                <div class="col-6">
                    <label for="nomor_meja" class="form-label small fw-bold text-coffee text-uppercase mb-1">Pilih Meja</label>
                    <select name="nomor_meja" id="nomor_meja" class="form-select border-secondary border-opacity-25" required style="border-radius: 8px;">
                        <option value="" disabled selected>Pilih Meja</option>
                        <option value="Takeaway">Bawa Pulang (Takeaway)</option>
                        @foreach($mejas as $meja)
                            <option value="{{ $meja->nomor_meja }}" {{ $meja->status === 'terisi' ? 'disabled' : '' }}>
                                {{ $meja->nomor_meja }} {{ $meja->status === 'terisi' ? '(Terisi)' : '' }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-6">
                    <label for="nama_pelanggan" class="form-label small fw-bold text-coffee text-uppercase mb-1">Pelanggan <small class="text-muted">(Opsional)</small></label>
                    <input type="text" name="nama_pelanggan" id="nama_pelanggan" class="form-control border-secondary border-opacity-25" placeholder="Nama Pelanggan" style="border-radius: 8px;">
                </div>
            </div>

            <div class="mb-3">
                <label class="form-label small fw-bold text-coffee text-uppercase mb-2">Metode Pembayaran</label>
                <div class="d-flex gap-2">
                    <button type="button" class="payment-method-btn active" id="btn-pay-tunai" onclick="setPaymentMethod('tunai')">
                        <i class="fa-solid fa-money-bill-wave me-2"></i> Tunai
                    </button>
                    <button type="button" class="payment-method-btn" id="btn-pay-transfer" onclick="setPaymentMethod('transfer')">
                        <i class="fa-solid fa-money-check-dollar me-2"></i> Transfer
                    </button>
                </div>
                <input type="hidden" name="metode_pembayaran" id="metode_pembayaran" value="tunai">
            </div>

            <!-- Summary Totals -->
            <div class="border-top pt-3 mb-4">
                <div class="d-flex justify-content-between align-items-center">
                    <span class="fw-semibold text-muted">Total Pembayaran</span>
                    <h3 class="fw-bold mb-0 text-coffee" id="cart-total-display">Rp 0</h3>
                </div>
            </div>

            <div class="row g-2">
                <div class="col-6">
                    <button type="button" onclick="submitPendingTransaction()" class="btn btn-outline-coffee w-100 py-3 fw-bold rounded-3 shadow" id="btn-hold" disabled>
                        <i class="fa-solid fa-hourglass-half me-1"></i> Bayar Belakang
                    </button>
                </div>
                <div class="col-6">
                    <button type="submit" class="btn btn-coffee w-100 py-3 fw-bold rounded-3 shadow" id="btn-checkout" disabled style="background-color: var(--primary-coffee-light); border: none;">
                        <i class="fa-solid fa-receipt me-1"></i> Bayar Sekarang
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>
@endsection

@section('scripts')
<script>
    // JS Cart State
    let cart = [];

    // Filter by Search Keyword
    document.getElementById('search-input').addEventListener('input', function(e) {
        const query = e.target.value.toLowerCase().trim();
        const items = document.querySelectorAll('.menu-item-container');
        
        items.forEach(item => {
            const name = item.getAttribute('data-name');
            const matchesSearch = name.includes(query);
            
            // Respect active category filter too
            const activeCategoryBtn = document.querySelector('.category-btn.active');
            const activeCategoryId = activeCategoryBtn ? activeCategoryBtn.getAttribute('onclick').match(/'([^']+)'/)[1] : 'all';
            const matchesCategory = (activeCategoryId === 'all' || item.getAttribute('data-category') === activeCategoryId);

            if (matchesSearch && matchesCategory) {
                item.style.display = 'block';
            } else {
                item.style.display = 'none';
            }
        });
    });

    // Filter by Category
    function filterCategory(catId, btnEl) {
        // Toggle buttons
        document.querySelectorAll('.category-btn').forEach(btn => btn.classList.remove('active'));
        btnEl.classList.add('active');

        const query = document.getElementById('search-input').value.toLowerCase().trim();
        const items = document.querySelectorAll('.menu-item-container');

        items.forEach(item => {
            const matchesCategory = (catId === 'all' || item.getAttribute('data-category') === catId);
            const name = item.getAttribute('data-name');
            const matchesSearch = name.includes(query);

            if (matchesCategory && matchesSearch) {
                item.style.display = 'block';
            } else {
                item.style.display = 'none';
            }
        });
    }

    // Set Payment Method
    function setPaymentMethod(method) {
        document.getElementById('metode_pembayaran').value = method;
        if (method === 'tunai') {
            document.getElementById('btn-pay-tunai').classList.add('active');
            document.getElementById('btn-pay-transfer').classList.remove('active');
        } else {
            document.getElementById('btn-pay-transfer').classList.add('active');
            document.getElementById('btn-pay-tunai').classList.remove('active');
        }
    }

    // Add Item to Cart
    function addToCart(id, name, price) {
        const existingIndex = cart.findIndex(item => item.id === id);

        if (existingIndex > -1) {
            cart[existingIndex].qty += 1;
        } else {
            cart.push({
                id: id,
                name: name,
                price: price,
                qty: 1
            });
        }
        
        renderCart();
    }

    // Update Quantity
    function updateQty(id, delta) {
        const index = cart.findIndex(item => item.id === id);
        if (index > -1) {
            cart[index].qty += delta;
            if (cart[index].qty <= 0) {
                cart.splice(index, 1);
            }
            renderCart();
        }
    }

    // Remove Item
    function removeItem(id) {
        cart = cart.filter(item => item.id !== id);
        renderCart();
    }

    // Clear Cart
    function clearCart() {
        cart = [];
        renderCart();
    }

    // Render Cart HTML
    function renderCart() {
        const container = document.getElementById('cart-container');
        const emptyState = document.getElementById('cart-empty-state');
        const checkoutBtn = document.getElementById('btn-checkout');
        const holdBtn = document.getElementById('btn-hold');
        const totalDisplay = document.getElementById('cart-total-display');

        // Clear item render
        container.querySelectorAll('.cart-item').forEach(el => el.remove());

        if (cart.length === 0) {
            emptyState.style.display = 'block';
            checkoutBtn.disabled = true;
            holdBtn.disabled = true;
            totalDisplay.innerText = 'Rp 0';
            return;
        }

        emptyState.style.display = 'none';
        checkoutBtn.disabled = false;
        holdBtn.disabled = false;

        let grandTotal = 0;

        cart.forEach(item => {
            const subtotal = item.price * item.qty;
            grandTotal += subtotal;

            const itemHtml = `
                <div class="cart-item">
                    <div style="flex: 1; padding-right: 10px;">
                        <h6 class="mb-0 fw-bold text-white" style="font-size: 0.9rem;">${item.name}</h6>
                        <small class="text-muted">Rp ${new Intl.NumberFormat('id-ID').format(item.price)}</small>
                    </div>
                    <div class="d-flex align-items-center gap-3">
                        <div class="quantity-control">
                            <button type="button" class="quantity-btn" onclick="updateQty(${item.id}, -1)">
                                <i class="fa-solid fa-minus"></i>
                            </button>
                            <span class="quantity-val text-white">${item.qty}</span>
                            <button type="button" class="quantity-btn" onclick="updateQty(${item.id}, 1)">
                                <i class="fa-solid fa-plus"></i>
                            </button>
                        </div>
                        <div class="text-end" style="min-width: 90px;">
                            <span class="fw-bold text-coffee" style="font-size: 0.9rem;">Rp ${new Intl.NumberFormat('id-ID').format(subtotal)}</span>
                        </div>
                        <button type="button" class="btn btn-sm text-danger border-0 ps-1" onclick="removeItem(${item.id})">
                            <i class="fa-solid fa-trash"></i>
                        </button>
                    </div>
                </div>
            `;
            container.insertAdjacentHTML('beforeend', itemHtml);
        });

        totalDisplay.innerText = `Rp ${new Intl.NumberFormat('id-ID').format(grandTotal)}`;
    }

    // Submit Checkout via AJAX
    function submitTransaction(event) {
        event.preventDefault();

        if (cart.length === 0) {
            Swal.fire('Keranjang Kosong', 'Harap tambahkan menu terlebih dahulu.', 'warning');
            return;
        }

        const nomorMeja = document.getElementById('nomor_meja').value;
        const namaPelanggan = document.getElementById('nama_pelanggan').value;
        const metodePembayaran = document.getElementById('metode_pembayaran').value;

        if (!nomorMeja) {
            Swal.fire('Meja Belum Dipilih', 'Pilih nomor meja terlebih dahulu.', 'warning');
            return;
        }

        Swal.fire({
            title: 'Proses Transaksi?',
            text: 'Konfirmasi untuk menyimpan transaksi ini.',
            icon: 'question',
            showCancelButton: true,
            confirmButtonColor: '#3a2312',
            cancelButtonColor: '#d33',
            confirmButtonText: 'Ya, Bayar!',
            cancelButtonText: 'Batal'
        }).then((result) => {
            if (result.isConfirmed) {
                // Post Data
                $.ajax({
                    url: "{{ route('pos.store') }}",
                    type: "POST",
                    data: {
                        _token: "{{ csrf_token() }}",
                        nomor_meja: nomorMeja,
                        nama_pelanggan: namaPelanggan,
                        metode_pembayaran: metodePembayaran,
                        status: 'lunas',
                        items: cart
                    },
                    dataType: "json",
                    success: function(response) {
                        if (response.success) {
                            // Reset Form & Cart
                            clearCart();
                            document.getElementById('checkout-form').reset();
                            setPaymentMethod('tunai');

                            const receipt = response.receipt;

                            Swal.fire({
                                icon: 'success',
                                title: 'Transaksi Sukses!',
                                html: `
                                    <div class="text-start mt-3 p-3 bg-light rounded border font-monospace text-dark" style="font-size: 0.85rem;">
                                        <div class="text-center fw-bold mb-2">WARKOP STENCU RECEIPT</div>
                                        <div class="border-bottom pb-2 mb-2 text-dark">
                                            Invoice: ${receipt.invoice}<br>
                                            Tanggal: ${receipt.tanggal}<br>
                                            Kasir  : ${receipt.kasir}
                                        </div>
                                        <div class="border-bottom pb-2 mb-2 text-dark">
                                            Meja   : ${receipt.meja}<br>
                                            Pelanggan: ${receipt.pelanggan}<br>
                                            Metode : ${receipt.metode}
                                        </div>
                                        <div class="d-flex justify-content-between fw-bold text-dark">
                                            <span>TOTAL BAYAR:</span>
                                            <span>${receipt.total}</span>
                                        </div>
                                    </div>
                                `,
                                confirmButtonText: 'Cetak / Selesai',
                                confirmButtonColor: '#3a2312'
                            }).then(() => {
                                // Reload current page to refresh available tables list
                                window.location.reload();
                            });
                        }
                    },
                    error: function(xhr) {
                        let errorMsg = 'Terjadi kesalahan sistem.';
                        if (xhr.status === 422 && xhr.responseJSON && xhr.responseJSON.errors) {
                            errorMsg = Object.values(xhr.responseJSON.errors).map(err => err.join('<br>')).join('<br>');
                        } else if (xhr.responseJSON && xhr.responseJSON.message) {
                            errorMsg = xhr.responseJSON.message;
                        }
                        Swal.fire({
                            icon: 'error',
                            title: 'Transaksi Gagal',
                            html: errorMsg
                        });
                    }
                });
            }
        });
    }

    // Submit Pending (Bayar Belakang) Transaction
    function submitPendingTransaction() {
        if (cart.length === 0) {
            Swal.fire('Keranjang Kosong', 'Harap tambahkan menu terlebih dahulu.', 'warning');
            return;
        }

        const nomorMeja = document.getElementById('nomor_meja').value;
        const namaPelanggan = document.getElementById('nama_pelanggan').value;

        if (!nomorMeja) {
            Swal.fire('Meja Belum Dipilih', 'Pilih nomor meja terlebih dahulu.', 'warning');
            return;
        }

        Swal.fire({
            title: 'Simpan Pesanan?',
            text: `Pesanan Meja ${nomorMeja} akan disimpan sebagai "Bayar Belakang" (unpaid).`,
            icon: 'question',
            showCancelButton: true,
            confirmButtonColor: '#3a2312',
            cancelButtonColor: '#d33',
            confirmButtonText: 'Ya, Simpan!',
            cancelButtonText: 'Batal'
        }).then((result) => {
            if (result.isConfirmed) {
                $.ajax({
                    url: "{{ route('pos.store') }}",
                    type: "POST",
                    data: {
                        _token: "{{ csrf_token() }}",
                        nomor_meja: nomorMeja,
                        nama_pelanggan: namaPelanggan,
                        metode_pembayaran: 'tunai', 
                        status: 'pending',
                        items: cart
                    },
                    dataType: "json",
                    success: function(response) {
                        if (response.success) {
                            clearCart();
                            document.getElementById('checkout-form').reset();
                            Swal.fire({
                                icon: 'success',
                                title: 'Pesanan Disimpan!',
                                text: response.message,
                                confirmButtonColor: '#3a2312'
                            }).then(() => {
                                window.location.reload();
                            });
                        }
                    },
                    error: function(xhr) {
                        Swal.fire('Error', 'Gagal menyimpan pesanan.', 'error');
                    }
                });
            }
        });
    }

    // Load existing items of a pending table into POS search/cart display
    function loadPendingTransaction(id, nomorMeja, namaPelanggan, details, metodePembayaran) {
        document.getElementById('nomor_meja').value = nomorMeja;
        document.getElementById('nama_pelanggan').value = namaPelanggan;
        setPaymentMethod(metodePembayaran);
        
        const select = document.getElementById('nomor_meja');
        for (let i = 0; i < select.options.length; i++) {
            if (select.options[i].value === nomorMeja) {
                select.options[i].removeAttribute('disabled');
                select.selectedIndex = i;
                break;
            }
        }

        cart = [];
        details.forEach(detail => {
            cart.push({
                id: detail.menu_id,
                name: detail.nama_menu,
                price: detail.harga_satuan,
                qty: detail.jumlah
            });
        });
        
        renderCart();
        Swal.fire({
            icon: 'info',
            title: 'Tagihan Dimuat',
            text: `Pesanan Meja ${nomorMeja} dimuat ke keranjang. Anda dapat menambahkan menu baru lalu menyimpan kembali atau melunasinya.`,
            confirmButtonColor: '#3a2312'
        });
    }

    // Pay Pending Table Transaction
    function payPendingTransaction(id, total, nomorMeja) {
        Swal.fire({
            title: 'Pelunasan Meja ' + nomorMeja,
            html: `
                <div class="text-start mb-3 text-dark">
                    <p class="mb-2">Total Tagihan: <strong>Rp ${new Intl.NumberFormat('id-ID').format(total)}</strong></p>
                    <label class="form-label small fw-bold text-uppercase">Pilih Metode Pembayaran akhir:</label>
                    <select id="swal_metode" class="form-select border">
                        <option value="tunai" selected>Tunai</option>
                        <option value="transfer">Transfer</option>
                    </select>
                </div>
            `,
            icon: 'question',
            showCancelButton: true,
            confirmButtonColor: '#3a2312',
            cancelButtonColor: '#d33',
            confirmButtonText: 'Lunasi Pembayaran',
            cancelButtonText: 'Batal'
        }).then((result) => {
            if (result.isConfirmed) {
                const metode = document.getElementById('swal_metode').value;
                $.ajax({
                    url: `/pos/transaksi/${id}/bayar`,
                    type: "POST",
                    data: {
                        _token: "{{ csrf_token() }}",
                        metode_pembayaran: metode
                    },
                    dataType: "json",
                    success: function(response) {
                        if (response.success) {
                            const receipt = response.receipt;
                            Swal.fire({
                                icon: 'success',
                                title: 'Pembayaran Lunas!',
                                html: `
                                    <div class="text-start mt-3 p-3 bg-light rounded border font-monospace text-dark" style="font-size: 0.85rem;">
                                        <div class="text-center fw-bold mb-2">WARKOP STENCU RECEIPT</div>
                                        <div class="border-bottom pb-2 mb-2 text-dark">
                                            Invoice: ${receipt.invoice}<br>
                                            Tanggal: ${receipt.tanggal}<br>
                                            Kasir  : ${receipt.kasir}
                                        </div>
                                        <div class="border-bottom pb-2 mb-2 text-dark">
                                            Meja   : ${receipt.meja}<br>
                                            Pelanggan: ${receipt.pelanggan}<br>
                                            Metode : ${receipt.metode}
                                        </div>
                                        <div class="d-flex justify-content-between fw-bold text-dark">
                                            <span>TOTAL BAYAR:</span>
                                            <span>${receipt.total}</span>
                                        </div>
                                    </div>
                                `,
                                confirmButtonText: 'Cetak / Selesai',
                                confirmButtonColor: '#3a2312',
                                timer: 8000,
                                timerProgressBar: true,
                            }).then(() => {
                                window.location.reload();
                            });
                            // Auto-reload even if user doesn't click
                            setTimeout(() => { window.location.reload(); }, 8500);
                        } else {
                            Swal.fire('Error', response.message || 'Gagal melunasi pembayaran.', 'error');
                        }
                    },
                    error: function(xhr) {
                        let msg = 'Gagal melunasi pembayaran.';
                        try {
                            const res = JSON.parse(xhr.responseText);
                            if (res.message) msg = res.message;
                        } catch(e) {}
                        Swal.fire('Error ' + xhr.status, msg, 'error');
                    }
                });
            }
        });
    }
</script>
@endsection
