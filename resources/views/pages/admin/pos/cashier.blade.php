@extends('layouts.admin.master')

@section('content')
    @php
        $can_checkout = auth_can(h_prefix('checkout'));
    @endphp

    <div class="row mt-3">
        {{-- LEFT: Product Search + Cart --}}
        <div class="col-lg-8">
            {{-- Search Bar --}}
            <div class="card">
                <div class="card-body py-2">
                    <div class="input-group">
                        <span class="input-group-text"><i class="fas fa-search"></i></span>
                        <input type="text" class="form-control" id="searchProduct"
                            placeholder="Cari produk (SKU / Nama)..." autocomplete="off" />
                    </div>
                    <div id="searchResults" class="list-group position-absolute w-100 shadow-lg"
                        style="z-index:1050; display:none; max-height:300px; overflow-y:auto;"></div>
                </div>
            </div>

            {{-- Cart Table --}}
            <div class="card">
                <div class="card-body">
                    <h6 class="card-title mb-2"><i class="fas fa-shopping-cart me-1"></i> Keranjang</h6>
                    <div class="table-responsive">
                        <table class="table table-sm table-hover mb-0" id="cartTable">
                            <thead class="table-light">
                                <tr>
                                    <th style="width:5%">#</th>
                                    <th style="width:12%">SKU</th>
                                    <th>Nama Produk</th>
                                    <th style="width:10%" class="text-end">Harga</th>
                                    <th style="width:10%" class="text-center">Qty</th>
                                    <th style="width:10%" class="text-end">Diskon</th>
                                    <th style="width:12%" class="text-end">Subtotal</th>
                                    <th style="width:5%"></th>
                                </tr>
                            </thead>
                            <tbody id="cartBody">
                                <tr id="cartEmpty">
                                    <td colspan="8" class="text-center text-muted py-4">
                                        <i class="fas fa-inbox fa-2x mb-2 d-block"></i>
                                        Keranjang masih kosong
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        {{-- RIGHT: Payment Summary --}}
        <div class="col-lg-4">
            <div class="card">
                <div class="card-body">
                    <h6 class="card-title mb-3"><i class="fas fa-receipt me-1"></i> Ringkasan</h6>

                    <div class="mb-3">
                        <label class="form-label mb-1" for="pos_customer_id">Konsumen</label>
                        <select class="form-select" id="pos_customer_id" name="customer_id">
                            <option value="">Walk-in (Umum)</option>
                            @foreach ($customers as $cust)
                                <option value="{{ $cust->id }}">{{ $cust->name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <hr class="my-2" />

                    <div class="d-flex justify-content-between mb-1">
                        <span>Subtotal</span>
                        <span id="summarySubtotal" class="fw-semibold">0</span>
                    </div>

                    <div class="mb-2">
                        <div class="d-flex justify-content-between align-items-center">
                            <label class="form-label mb-0" for="pos_discount">Diskon Invoice</label>
                            <div style="width:120px">
                                <input type="number" class="form-control form-control-sm text-end"
                                    id="pos_discount" value="0" min="0" step="any" />
                            </div>
                        </div>
                    </div>

                    <div class="mb-2">
                        <div class="d-flex justify-content-between align-items-center">
                            <label class="form-label mb-0" for="pos_tax">Pajak</label>
                            <div style="width:120px">
                                <input type="number" class="form-control form-control-sm text-end"
                                    id="pos_tax" value="0" min="0" step="any" />
                            </div>
                        </div>
                    </div>

                    <hr class="my-2" />

                    <div class="d-flex justify-content-between mb-3">
                        <span class="fs-5 fw-bold">TOTAL</span>
                        <span id="summaryTotal" class="fs-5 fw-bold text-primary">0</span>
                    </div>

                    <hr class="my-2" />

                    <div class="mb-2">
                        <label class="form-label mb-1" for="pos_payment_method">Metode Bayar</label>
                        <select class="form-select" id="pos_payment_method">
                            <option value="CASH" selected>Cash</option>
                            <option value="TRANSFER">Transfer</option>
                            <option value="QR">QR (QRIS)</option>
                            <option value="CARD">Kartu</option>
                            <option value="TEMPO">Tempo (Jatuh Tempo)</option>
                        </select>
                    </div>

                    <div class="mb-2" id="dueDateGroup" style="display:none">
                        <label class="form-label mb-1" for="pos_due_date">Tanggal Jatuh Tempo <span
                                class="text-danger">*</span></label>
                        <input type="date" class="form-control" id="pos_due_date" />
                    </div>

                    <div class="mb-3">
                        <label class="form-label mb-1" for="pos_notes">Catatan</label>
                        <textarea class="form-control" id="pos_notes" rows="2" placeholder="Catatan (opsional)"></textarea>
                    </div>

                    @if ($can_checkout)
                        <button type="button" class="btn btn-success w-100 btn-lg" id="btnCheckout"
                            onclick="doCheckout()" disabled>
                            <i class="fas fa-check-circle me-1"></i> Proses Pembayaran
                        </button>
                    @endif
                </div>
            </div>
        </div>
    </div>

    {{-- Modal: Invoice Result --}}
    <div class="modal fade" id="modal-invoice-result" data-bs-backdrop="static">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header bg-success text-white">
                    <h6 class="modal-title"><i class="fas fa-check-circle me-1"></i> Transaksi Berhasil</h6>
                </div>
                <div class="modal-body text-center">
                    <p class="mb-1">Nomor Invoice:</p>
                    <h4 class="fw-bold text-primary" id="resultInvoiceNo"></h4>
                    <p class="mb-0 text-muted" id="resultInvoiceTotal"></p>
                </div>
                <div class="modal-footer justify-content-center">
                    <a href="#" target="_blank" class="btn btn-outline-primary" id="btnPrintInvoice">
                        <i class="fas fa-print me-1"></i> Print Invoice
                    </a>
                    <button type="button" class="btn btn-primary" onclick="newTransaction()">
                        <i class="fas fa-plus me-1"></i> Transaksi Baru
                    </button>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('stylesheet')
    <link rel="stylesheet" href="{{ asset_admin('plugins/select2/css/select2.min.css', name: 'sash') }}" />
@endsection

@section('javascript')
    <script src="{{ asset_admin('plugins/loading/loadingoverlay.min.js', name: 'sash') }}"></script>
    <script src="{{ asset_admin('plugins/sweet-alert/sweetalert2.all.js', name: 'sash') }}"></script>
    <script src="{{ asset_admin('plugins/select2/js/select2.full.min.js', name: 'sash') }}"></script>
    @php
        $resource = resource_loader(
            blade_path: $view,
            params: [
                'can_checkout' => $can_checkout ? 'true' : 'false',
            ],
        );
    @endphp
    <script src="{{ $resource }}"></script>
@endsection
