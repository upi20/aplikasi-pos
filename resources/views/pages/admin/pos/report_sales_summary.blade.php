@extends('layouts.admin.master')

@section('content')
    <div class="card mt-3">
        <div class="card-body">
            <div class="card-title">
                <h6 class="mt-2">{{ $page_attr['title'] }}</h6>
            </div>
            <hr class="mt-1 mb-3" />

            {{-- Period Selector --}}
            <div class="row mb-3">
                <div class="col-md-3">
                    <label class="form-label mb-1">Tipe Periode</label>
                    <select class="form-select" id="period_type">
                        <option value="daily" selected>Harian</option>
                        <option value="weekly">Mingguan</option>
                        <option value="monthly">Bulanan</option>
                    </select>
                </div>

                {{-- Daily --}}
                <div class="col-md-3 period-field" id="field_daily">
                    <label class="form-label mb-1">Tanggal</label>
                    <input type="date" class="form-control" id="input_date" />
                </div>

                {{-- Weekly --}}
                <div class="col-md-3 period-field d-none" id="field_weekly">
                    <label class="form-label mb-1">Minggu (ISO Week)</label>
                    <input type="week" class="form-control" id="input_week" />
                </div>

                {{-- Monthly --}}
                <div class="col-md-3 period-field d-none" id="field_monthly">
                    <label class="form-label mb-1">Bulan</label>
                    <input type="month" class="form-control" id="input_month" />
                </div>

                <div class="col-md-3 d-flex align-items-end">
                    <button type="button" class="btn btn-primary btn-sm" id="btn_load">
                        <i class="fas fa-search me-1"></i> Tampilkan
                    </button>
                </div>
            </div>

            {{-- Summary Cards --}}
            <div id="summary_area" class="d-none">
                <div class="alert alert-info py-2 mb-3">
                    <strong>Periode:</strong> <span id="lbl_period">-</span>
                </div>

                <div class="row g-3 mb-4">
                    <div class="col-sm-6 col-lg-3">
                        <div class="card border shadow-sm">
                            <div class="card-body text-center">
                                <div class="text-muted small">Jumlah Invoice</div>
                                <div class="fs-4 fw-bold text-primary" id="val_invoice_count">0</div>
                            </div>
                        </div>
                    </div>
                    <div class="col-sm-6 col-lg-3">
                        <div class="card border shadow-sm">
                            <div class="card-body text-center">
                                <div class="text-muted small">Total Item Terjual</div>
                                <div class="fs-4 fw-bold text-info" id="val_item_qty">0</div>
                            </div>
                        </div>
                    </div>
                    <div class="col-sm-6 col-lg-3">
                        <div class="card border shadow-sm">
                            <div class="card-body text-center">
                                <div class="text-muted small">Penjualan Kotor</div>
                                <div class="fs-5 fw-bold" id="val_gross">Rp 0</div>
                            </div>
                        </div>
                    </div>
                    <div class="col-sm-6 col-lg-3">
                        <div class="card border shadow-sm">
                            <div class="card-body text-center">
                                <div class="text-muted small">Penjualan Bersih</div>
                                <div class="fs-4 fw-bold text-success" id="val_net">Rp 0</div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="row g-3 mb-3">
                    <div class="col-sm-6 col-lg-3">
                        <div class="card border shadow-sm">
                            <div class="card-body text-center">
                                <div class="text-muted small">Total Diskon</div>
                                <div class="fs-5 fw-semibold text-danger" id="val_discount">Rp 0</div>
                            </div>
                        </div>
                    </div>
                    <div class="col-sm-6 col-lg-3">
                        <div class="card border shadow-sm">
                            <div class="card-body text-center">
                                <div class="text-muted small">Total Pajak</div>
                                <div class="fs-5 fw-semibold" id="val_tax">Rp 0</div>
                            </div>
                        </div>
                    </div>
                    <div class="col-sm-6 col-lg-3">
                        <div class="card border shadow-sm">
                            <div class="card-body text-center">
                                <div class="text-muted small">Rata-rata per Transaksi</div>
                                <div class="fs-5 fw-semibold text-secondary" id="val_avg">Rp 0</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div id="empty_state" class="text-center text-muted py-5">
                <i class="fas fa-chart-bar fa-3x mb-3"></i>
                <p>Pilih periode dan klik <strong>Tampilkan</strong> untuk melihat ringkasan penjualan.</p>
            </div>
        </div>
    </div>
@endsection

@section('stylesheet')
@endsection

@section('javascript')
    <script src="{{ asset_admin('plugins/loading/loadingoverlay.min.js', name: 'sash') }}"></script>
    <script src="{{ asset_admin('plugins/sweet-alert/sweetalert2.all.js', name: 'sash') }}"></script>
    @php
        $resource = resource_loader(blade_path: $view, params: []);
    @endphp
    <script src="{{ $resource }}"></script>
@endsection
