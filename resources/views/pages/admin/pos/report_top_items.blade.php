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

                <div class="col-md-3 period-field" id="field_daily">
                    <label class="form-label mb-1">Tanggal</label>
                    <input type="date" class="form-control" id="input_date" />
                </div>

                <div class="col-md-3 period-field d-none" id="field_weekly">
                    <label class="form-label mb-1">Minggu (ISO Week)</label>
                    <input type="week" class="form-control" id="input_week" />
                </div>

                <div class="col-md-3 period-field d-none" id="field_monthly">
                    <label class="form-label mb-1">Bulan</label>
                    <input type="month" class="form-control" id="input_month" />
                </div>

                <div class="col-md-2">
                    <label class="form-label mb-1">Limit</label>
                    <select class="form-select" id="input_limit">
                        <option value="10">Top 10</option>
                        <option value="20" selected>Top 20</option>
                        <option value="50">Top 50</option>
                        <option value="100">Top 100</option>
                    </select>
                </div>

                <div class="col-md-2 d-flex align-items-end">
                    <button type="button" class="btn btn-primary btn-sm" id="btn_load">
                        <i class="fas fa-search me-1"></i> Tampilkan
                    </button>
                </div>
            </div>

            {{-- Result Table --}}
            <div id="result_area" class="d-none">
                <div class="table-responsive">
                    <table class="table table-striped table-hover" id="tbl_top_items">
                        <thead>
                            <tr>
                                <th style="width:50px">No</th>
                                <th>SKU</th>
                                <th>Nama Produk</th>
                                <th class="text-end">Qty Terjual</th>
                                <th class="text-end">Revenue</th>
                            </tr>
                        </thead>
                        <tbody id="tbl_body"></tbody>
                        <tfoot>
                            <tr class="fw-bold">
                                <td colspan="3" class="text-end">Total:</td>
                                <td class="text-end" id="foot_qty">0</td>
                                <td class="text-end" id="foot_revenue">0</td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>

            <div id="empty_state" class="text-center text-muted py-5">
                <i class="fas fa-trophy fa-3x mb-3"></i>
                <p>Pilih periode dan klik <strong>Tampilkan</strong> untuk melihat produk terlaris.</p>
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
