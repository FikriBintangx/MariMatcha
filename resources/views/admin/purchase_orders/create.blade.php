@extends('layouts.admin')

@section('title', 'Buat Purchase Order Baru')

@section('content')
    <div class="flex items-center justify-between mb-32">
        <div>
            <h1 style="font-size: 28px; font-weight: 800; letter-spacing: -0.5px;">Create Purchase Order</h1>
            <p class="text-muted" style="font-size: 14px; font-weight: 500;">Inisiasi pengadaan barang baru ke supplier mitra MariMatcha.</p>
        </div>
        <div>
            <a href="{{ route('admin.purchase-orders.index') }}" class="btn btn-outline"><i class="fas fa-arrow-left"></i> Kembali ke Daftar PO</a>
        </div>
    </div>

    <form action="{{ route('admin.purchase-orders.store') }}" method="POST">
        @csrf
        <div style="display: grid; grid-template-columns: 1fr; gap: 32px;">
            <!-- Supplier & Logistics Header Card -->
            <div class="card p-32">
                <h3 style="font-size: 18px; font-weight: 800; margin-bottom: 24px;">Informasi Pengadaan</h3>
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 32px;">
                    <div class="flex flex-col gap-8">
                        <label class="text-xs font-bold text-muted uppercase tracking-wider">Pilih Supplier Mitra *</label>
                        <select name="supplier_id" class="btn btn-outline" style="text-align: left; background: white; padding: 12px 16px; width: 100%; height: 48px;" required>
                            <option value="">Cari Supplier...</option>
                            @foreach($suppliers as $s)
                                <option value="{{ $s->id }}">{{ $s->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="flex flex-col gap-8">
                        <label class="text-xs font-bold text-muted uppercase tracking-wider">Ekspektasi Tanggal Pengiriman</label>
                        <input type="date" name="expected_delivery_date" class="btn btn-outline" style="text-align: left; background: white; padding: 12px 16px; width: 100%; height: 48px;">
                    </div>
                </div>
            </div>

            <!-- Item Selection Table Card -->
            <div class="card overflow-hidden">
                <div class="p-20 border-bottom flex items-center justify-between" style="background: rgba(248, 250, 249, 0.5);">
                    <h3 style="font-size: 16px; font-weight: 800;">Daftar Barang (Itemized List)</h3>
                    <button type="button" onclick="addItem()" class="btn btn-primary btn-sm">
                        <i class="fas fa-plus"></i> Tambah Baris Produk
                    </button>
                </div>
                <div class="table-container p-0">
                    <table style="width: 100%;" id="itemsTable">
                        <thead style="background: #FAFBFA;">
                            <tr>
                                <th style="padding: 16px 24px;">Produk Dasar</th>
                                <th style="padding: 16px 24px;">Jumlah</th>
                                <th style="padding: 16px 24px;">Harga Satuan (HPP/Cost)</th>
                                <th style="padding: 16px 24px; text-align: right;">Subtotal</th>
                                <th style="padding: 16px 24px;"></th>
                            </tr>
                        </thead>
                        <tbody id="itemsList">
                            <tr class="item-row">
                                <td style="padding: 16px 24px; width: 40%;">
                                    <select name="items[0][product_name]" class="btn btn-outline" style="text-align: left; background: white; padding: 10px 14px; width: 100%; border: 1px solid var(--border);" onchange="updateRow(this)" required>
                                        <option value="">Pilih Produk...</option>
                                        @foreach($products as $p)
                                            <option value="{{ $p->name }}" data-price="{{ $p->price }}">{{ $p->name }}</option>
                                        @endforeach
                                    </select>
                                </td>
                                <td style="padding: 16px 24px;">
                                    <input type="number" name="items[0][quantity]" class="btn btn-outline qty-input" value="1" min="1" style="text-align: center; background: white; border: 1px solid var(--border); width: 100px;" onchange="calculate()">
                                </td>
                                <td style="padding: 16px 24px;">
                                    <div style="position: relative;">
                                        <span style="position: absolute; left: 12px; top: 50%; transform: translateY(-50%); font-weight: 800; font-size: 13px; color: var(--text-muted);">Rp</span>
                                        <input type="number" name="items[0][unit_price]" class="btn btn-outline price-input" value="0" style="text-align: left; background: white; border: 1px solid var(--border); padding-left: 32px; width: 100%;" onchange="calculate()">
                                    </div>
                                </td>
                                <td style="padding: 16px 24px; text-align: right; font-weight: 800; color: var(--text-main);" class="row-subtotal">Rp 0</td>
                                <td style="padding: 16px 24px; text-align: center;">
                                    <button type="button" onclick="removeRow(this)" class="text-danger border-none bg-none cursor-pointer hover:opacity-70 transition-opacity"><i class="fas fa-trash"></i></button>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Financial Finalization -->
            <div style="display: grid; grid-template-columns: 1.5fr 1fr; gap: 32px;">
                <div class="card p-32">
                    <h3 style="font-size: 16px; font-weight: 800; margin-bottom: 20px;">Catatan (Notes to Supplier)</h3>
                    <textarea name="notes" class="btn btn-outline" style="text-align: left; background: white; padding: 16px; width: 100%; min-height: 180px; font-size: 14px; line-height: 1.6;" placeholder="Berikan instruksi khusus seperti: Batch produksi harus terbaru, kemasan double seal, dll..."></textarea>
                </div>
                <div class="card p-32" style="background: #F8FAF9; border: 1px solid var(--border);">
                    <h3 style="font-size: 18px; font-weight: 800; margin-bottom: 24px;">Ringkasan Biaya</h3>
                    <div class="flex flex-col gap-16">
                        <div class="flex justify-between items-center text-sm font-bold text-muted">
                            <span>Subtotal Item</span>
                            <span id="summary-subtotal">Rp 0</span>
                        </div>
                        <div class="flex justify-between items-center text-sm font-bold text-muted">
                            <span>Estimasi Biaya Kirim</span>
                            <div style="position: relative; width: 150px;">
                                <span style="position: absolute; left: 12px; top: 50%; transform: translateY(-50%);">Rp</span>
                                <input type="number" name="shipping_estimate" value="0" class="btn btn-outline" style="padding: 8px 12px 8px 32px; background: white; border: 1px solid var(--border); text-align: right; width: 100%;" onchange="calculate()">
                            </div>
                        </div>
                        <div class="flex justify-between items-center text-sm font-bold text-muted">
                            <span>Tax (PPN 11%)</span>
                            <span id="summary-tax">Rp 0</span>
                        </div>
                        <div class="flex justify-between items-center pt-20 border-top mt-8">
                            <span class="font-black" style="font-size: 18px;">Total Tagihan</span>
                            <span class="font-black text-primary" id="summary-total" style="font-size: 24px;">Rp 0</span>
                        </div>
                    </div>
                    <div class="mt-32 flex flex-col gap-10">
                        <button type="submit" class="btn btn-primary" style="padding: 16px; width: 100%; border-radius: 12px; font-size: 15px;">
                            <i class="fas fa-paper-plane"></i> Kirim ke Supplier
                        </button>
                        <a href="{{ route('admin.purchase-orders.index') }}" class="btn btn-outline" style="padding: 12px; width: 100%; border: none; text-align: center; color: var(--text-muted);">Batal</a>
                    </div>
                </div>
            </div>
        </div>
    </form>

    <script>
        let itemCount = 1;
        const products = {!! json_encode($products) !!};

        function addItem() {
            const list = document.getElementById('itemsList');
            const row = document.createElement('tr');
            row.className = 'item-row';
            row.innerHTML = `
                <td style="padding: 16px 24px; width: 40%;">
                    <select name="items[${itemCount}][product_name]" class="btn btn-outline" style="text-align: left; background: white; padding: 10px 14px; width: 100%; border: 1px solid var(--border);" onchange="updateRow(this)" required>
                        <option value="">Pilih Produk...</option>
                        ${products.map(p => `<option value="${p.name}" data-price="${p.price}">${p.name}</option>`).join('')}
                    </select>
                </td>
                <td style="padding: 16px 24px;">
                    <input type="number" name="items[${itemCount}][quantity]" class="btn btn-outline qty-input" value="1" min="1" style="text-align: center; background: white; border: 1px solid var(--border); width: 100px;" onchange="calculate()">
                </td>
                <td style="padding: 16px 24px;">
                    <div style="position: relative;">
                        <span style="position: absolute; left: 12px; top: 50%; transform: translateY(-50%); font-weight: 800; font-size: 13px; color: var(--text-muted);">Rp</span>
                        <input type="number" name="items[${itemCount}][unit_price]" class="btn btn-outline price-input" value="0" style="text-align: left; background: white; border: 1px solid var(--border); padding-left: 32px; width: 100%;" onchange="calculate()">
                    </div>
                </td>
                <td style="padding: 16px 24px; text-align: right; font-weight: 800; color: var(--text-main);" class="row-subtotal">Rp 0</td>
                <td style="padding: 16px 24px; text-align: center;">
                    <button type="button" onclick="removeRow(this)" class="text-danger border-none bg-none cursor-pointer hover:opacity-70 transition-opacity"><i class="fas fa-trash"></i></button>
                </td>
            `;
            list.appendChild(row);
            itemCount++;
        }

        function removeRow(btn) {
            if (document.querySelectorAll('.item-row').length > 1) {
                btn.closest('tr').remove();
                calculate();
            }
        }

        function updateRow(select) {
            const row = select.closest('tr');
            const price = select.selectedOptions[0].dataset.price || 0;
            row.querySelector('.price-input').value = price;
            calculate();
        }

        function calculate() {
            let subtotal = 0;
            document.querySelectorAll('.item-row').forEach(row => {
                const qty = parseInt(row.querySelector('.qty-input').value) || 0;
                const price = parseFloat(row.querySelector('.price-input').value) || 0;
                const rowTotal = qty * price;
                row.querySelector('.row-subtotal').innerText = 'Rp ' + rowTotal.toLocaleString('id-ID');
                subtotal += rowTotal;
            });

            const shipping = parseFloat(document.querySelector('input[name="shipping_estimate"]').value) || 0;
            const tax = subtotal * 0.11;

            document.getElementById('summary-subtotal').innerText = 'Rp ' + subtotal.toLocaleString('id-ID');
            document.getElementById('summary-tax').innerText = 'Rp ' + tax.toLocaleString('id-ID');
            document.getElementById('summary-total').innerText = 'Rp ' + (subtotal + shipping + tax).toLocaleString('id-ID');
        }
    </script>
@endsection