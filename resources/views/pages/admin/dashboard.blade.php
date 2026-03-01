@extends('layouts.admin.master')

@section('content')
    {{-- POS Summary Cards --}}
    <div class="row mt-3" id="pos-dashboard">
        <div class="col-lg-3 col-md-6 col-sm-6">
            <div class="card card-main overflow-hidden">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div>
                            <p class="mb-0 text-muted">Pendapatan Hari Ini</p>
                            <h4 class="mb-0" id="card-revenue-today">Rp 0</h4>
                        </div>
                        <div class="ms-auto text-primary">
                            <i class="bx bx-wallet fs-1"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-lg-3 col-md-6 col-sm-6">
            <div class="card card-main overflow-hidden">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div>
                            <p class="mb-0 text-muted">Pendapatan Bulan Ini</p>
                            <h4 class="mb-0" id="card-revenue-month">Rp 0</h4>
                        </div>
                        <div class="ms-auto text-success">
                            <i class="bx bx-money fs-1"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-lg-3 col-md-6 col-sm-6">
            <div class="card card-main overflow-hidden">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div>
                            <p class="mb-0 text-muted">Transaksi Hari Ini</p>
                            <h4 class="mb-0" id="card-invoices-today">0</h4>
                        </div>
                        <div class="ms-auto text-info">
                            <i class="bx bx-cart fs-1"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-lg-3 col-md-6 col-sm-6">
            <div class="card card-main overflow-hidden">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div>
                            <p class="mb-0 text-muted">Transaksi Bulan Ini</p>
                            <h4 class="mb-0" id="card-invoices-month">0</h4>
                        </div>
                        <div class="ms-auto text-warning">
                            <i class="bx bx-receipt fs-1"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-3 col-md-6 col-sm-6">
            <div class="card card-main overflow-hidden">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div>
                            <p class="mb-0 text-muted">Produk Aktif</p>
                            <h4 class="mb-0" id="card-total-products">0</h4>
                        </div>
                        <div class="ms-auto text-secondary">
                            <i class="bx bx-package fs-1"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-lg-3 col-md-6 col-sm-6">
            <div class="card card-main overflow-hidden">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div>
                            <p class="mb-0 text-muted">Stok Rendah</p>
                            <h4 class="mb-0" id="card-low-stock">0</h4>
                        </div>
                        <div class="ms-auto text-danger">
                            <i class="bx bx-error fs-1"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-lg-3 col-md-6 col-sm-6">
            <div class="card card-main overflow-hidden">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div>
                            <p class="mb-0 text-muted">Total Pelanggan</p>
                            <h4 class="mb-0" id="card-total-customers">0</h4>
                        </div>
                        <div class="ms-auto text-primary">
                            <i class="bx bx-group fs-1"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-lg-3 col-md-6 col-sm-6">
            <div class="card card-main overflow-hidden">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div>
                            <p class="mb-0 text-muted">Invoice Belum Bayar</p>
                            <h4 class="mb-0" id="card-unpaid-invoices">0</h4>
                        </div>
                        <div class="ms-auto text-danger">
                            <i class="bx bx-time-five fs-1"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Sales Chart --}}
    <div class="card">
        <div class="card-header">
            <h6 class="mb-0 text-uppercase">Grafik Penjualan 30 Hari Terakhir</h6>
        </div>
        <div class="card-body">
            <div id="chart-sales" style="min-height: 350px;"></div>
        </div>
    </div>

    <div class="row">
        {{-- Top Products --}}
        <div class="col-lg-6">
            <div class="card">
                <div class="card-header">
                    <h6 class="mb-0 text-uppercase">Produk Terlaris Bulan Ini</h6>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-sm table-hover mb-0">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>Produk</th>
                                    <th class="text-end">Qty</th>
                                    <th class="text-end">Revenue</th>
                                </tr>
                            </thead>
                            <tbody id="table-top-products">
                                <tr>
                                    <td colspan="4" class="text-center text-muted">Memuat...</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        {{-- Low Stock Alert --}}
        <div class="col-lg-6">
            <div class="card">
                <div class="card-header">
                    <h6 class="mb-0 text-uppercase">Peringatan Stok Rendah</h6>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-sm table-hover mb-0">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>SKU</th>
                                    <th>Produk</th>
                                    <th class="text-end">Stok</th>
                                    <th>Satuan</th>
                                </tr>
                            </thead>
                            <tbody id="table-low-stock">
                                <tr>
                                    <td colspan="5" class="text-center text-muted">Memuat...</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Recent Invoices --}}
    <div class="card">
        <div class="card-header">
            <h6 class="mb-0 text-uppercase">Transaksi Terbaru</h6>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-sm table-hover mb-0">
                    <thead>
                        <tr>
                            <th>No. Invoice</th>
                            <th>Tanggal</th>
                            <th>Pelanggan</th>
                            <th>Kasir</th>
                            <th>Pembayaran</th>
                            <th class="text-end">Total</th>
                            <th class="text-center">Status</th>
                        </tr>
                    </thead>
                    <tbody id="table-recent-invoices">
                        <tr>
                            <td colspan="7" class="text-center text-muted">Memuat...</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    {{-- Payment Method Breakdown --}}
    <div class="row">
        <div class="col-lg-6">
            <div class="card">
                <div class="card-header">
                    <h6 class="mb-0 text-uppercase">Metode Pembayaran Bulan Ini</h6>
                </div>
                <div class="card-body">
                    <div id="chart-payment-methods" style="min-height: 300px;"></div>
                </div>
            </div>
        </div>

        {{-- Visitor Counter (existing) --}}
        {{-- <div class="col-lg-6">
            <div class="card" id="penghitung-container">
                <div class="card-header d-md-flex flex-row justify-content-between">
                    <div>
                        <h6 class="mt-2 text-uppercase">Penghitung Pengunjung</h6>
                    </div>
                    <div>
                        <div id="datepicker" style="width: 100%" class="form-control">
                            <i class="fadeIn animated bx bx-calendar-star"></i>
                            <span></span>
                            <i class="fadeIn animated bx bx-caret-down-circle"></i>
                        </div>
                    </div>
                </div>
                <div class="card-body">
                    <div id="chart-pengunjung" class="chartsh"></div>
                    <br>
                    <div class="row">
                        <div class="col-lg-6 text-center">
                            <h6 class="card-title">Platform</h6>
                            <div id="chart-platform" class="chartsh"></div>
                        </div>
                        <div class="col-lg-6 text-center">
                            <h6 class="card-title">Browser</h6>
                            <div id="chart-browser" class="chartsh"></div>
                        </div>
                    </div>
                </div>
            </div>
        </div> --}}
    </div>
@endsection

@section('stylesheet')
    <style>
        .card-main {
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.12), 0 1px 2px rgba(0, 0, 0, 0.24);
            transition: all 0.3s cubic-bezier(.25, .8, .25, 1);
            /* margin: 3px; */
        }

        .card-main:hover {
            box-shadow: 0 5px 5px rgba(0, 0, 0, 0.25), 0 10px 10px rgba(0, 0, 0, 0.22);
        }
    </style>
    <link rel="stylesheet" href="{{ asset_admin('plugins/daterangepicker/daterangepicker.css', name: 'sash') }}">
    @vite(['resources/css/_c3-chart.scss'])
@endsection

@section('javascript')
    <script src="{{ asset_admin('js/jquery.sparkline.min.js', name: 'sash') }}"></script>
    <script src="{{ asset_admin('js/circle-progress.min.js', name: 'sash') }}"></script>
    <script src="{{ asset_admin('plugins/charts-c3/d3.v5.min.js', name: 'sash') }}"></script>
    <script src="{{ asset_admin('plugins/charts-c3/c3-chart.js', name: 'sash') }}"></script>
    <script src="{{ asset_admin('plugins/input-mask/jquery.mask.min.js', name: 'sash') }}"></script>
    <script src="{{ asset_admin('plugins/loading/loadingoverlay.min.js', name: 'sash') }}"></script>
    <script src="{{ asset_admin('plugins/daterangepicker/moment.min.js', name: 'sash') }}"></script>
    <script src="{{ asset_admin('plugins/daterangepicker/daterangepicker.js', name: 'sash') }}"></script>
    <script src="{{ asset_admin('plugins/apexcharts-bundle/js/apexcharts.min.js') }}"></script>
    @php
        $resource = resource_loader(
            blade_path: $view,
            params: [
                'page_title' => $page_attr['title'],
            ],
        );
    @endphp
    <script src="{{ $resource }}"></script>
@endsection
