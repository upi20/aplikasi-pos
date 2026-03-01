@extends('layouts.admin.master')

@section('content')
    <div class="card mt-3">
        <div class="card-body">
            <div class="card-title">
                <h6 class="mt-2">{{ $page_attr['title'] }}</h6>
            </div>
            <hr class="mt-1 mb-3" />

            {{-- Summary Cards --}}
            <div class="row g-3 mb-4">
                <div class="col-sm-6 col-lg-3">
                    <div class="card border shadow-sm">
                        <div class="card-body text-center">
                            <div class="text-muted small">Total Produk</div>
                            <div class="fs-4 fw-bold text-primary">
                                {{ number_format($summary->total_products) }}
                                <small class="fs-6 text-muted">({{ number_format($summary->active_products) }} aktif)</small>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-sm-6 col-lg-3">
                    <div class="card border shadow-sm">
                        <div class="card-body text-center">
                            <div class="text-muted small">Total Stok</div>
                            <div class="fs-4 fw-bold text-info">{{ number_format($summary->total_stock) }}</div>
                        </div>
                    </div>
                </div>
                <div class="col-sm-6 col-lg-3">
                    <div class="card border shadow-sm">
                        <div class="card-body text-center">
                            <div class="text-muted small">Nilai Stok (HPP)</div>
                            <div class="fs-5 fw-bold">Rp {{ number_format($summary->total_value_cost, 0, ',', '.') }}</div>
                        </div>
                    </div>
                </div>
                <div class="col-sm-6 col-lg-3">
                    <div class="card border shadow-sm">
                        <div class="card-body text-center">
                            <div class="text-muted small">Nilai Stok (Jual)</div>
                            <div class="fs-5 fw-bold text-success">Rp {{ number_format($summary->total_value_sell, 0, ',', '.') }}</div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Filter --}}
            <div class="accordion accordion-flush" id="accordionOption">
                <div class="accordion-item">
                    <h6 class="accordion-header">
                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                            data-bs-target="#filterData">
                            Filter Data
                        </button>
                    </h6>
                    <div id="filterData" class="accordion-collapse collapse">
                        <div class="accordion-body">
                            <form action="javascript:void(0)" id="FilterForm">
                                <div class="row">
                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label class="form-label mb-1" for="filter_category">Kategori</label>
                                            <select class="form-select" id="filter_category">
                                                <option value="">Semua</option>
                                                @foreach ($categories as $cat)
                                                    <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label class="form-label mb-1" for="filter_active">Status</label>
                                            <select class="form-select" id="filter_active">
                                                <option value="">Semua</option>
                                                <option value="1">Aktif</option>
                                                <option value="0">Non-aktif</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label class="form-label mb-1">&nbsp;</label>
                                            <div class="form-check mt-2">
                                                <input class="form-check-input" type="checkbox" id="filter_low_stock">
                                                <label class="form-check-label" for="filter_low_stock">
                                                    Stok rendah (&le; 5)
                                                </label>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </form>
                            <button type="submit" form="FilterForm"
                                class="btn btn-rounded btn-sm btn-secondary mt-2">
                                <i class="fas fa-sync-alt me-1"></i> Terapkan filter
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            <table class="table table-striped table-hover" id="tbl_main">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>SKU</th>
                        <th>Nama Produk</th>
                        <th>Kategori</th>
                        <th>Satuan</th>
                        <th class="text-end">Stok</th>
                        <th class="text-end">Harga Jual</th>
                        <th class="text-end">HPP</th>
                        <th class="text-end">Nilai (HPP)</th>
                        <th class="text-end">Nilai (Jual)</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody></tbody>
            </table>
        </div>
    </div>
@endsection

@section('stylesheet')
    <link rel="stylesheet" href="{{ asset_admin('plugins/datatable/css/dataTables.bootstrap5.min.css') }}" />
@endsection

@section('javascript')
    <script src="{{ asset_admin('plugins/datatable/js/jquery.dataTables.min.js') }}"></script>
    <script src="{{ asset_admin('plugins/datatable/js/dataTables.bootstrap5.min.js') }}"></script>
    <script src="{{ asset_admin('plugins/loading/loadingoverlay.min.js', name: 'sash') }}"></script>
    @php
        $resource = resource_loader(blade_path: $view, params: []);
    @endphp
    <script src="{{ $resource }}"></script>
@endsection
