@extends('layouts.admin.master')

@section('content')
    <div class="card mt-3">
        <div class="card-body">
            <div class="card-title">
                <h6 class="mt-2">{{ $page_attr['title'] }}</h6>
            </div>
            <hr class="mt-1 mb-0" />

            {{-- Filter --}}
            <div class="accordion accordion-flush" id="accordionOption">
                <div class="accordion-item">
                    <h6 class="accordion-header">
                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                            data-bs-target="#filterData">
                            Filter Data
                        </button>
                    </h6>
                    <div id="filterData" class="accordion-collapse collapse show">
                        <div class="accordion-body">
                            <form action="javascript:void(0)" id="FilterForm">
                                <div class="row">
                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label class="form-label mb-1" for="filter_doc_type">Tipe Dokumen</label>
                                            <select class="form-select" id="filter_doc_type">
                                                <option value="">Semua</option>
                                                <option value="ADJUSTMENT">Penyesuaian Stok</option>
                                                <option value="OPNAME">Stok Opname</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label class="form-label mb-1" for="filter_date_from">Dari Tanggal</label>
                                            <input type="date" class="form-control" id="filter_date_from" />
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label class="form-label mb-1" for="filter_date_to">Sampai Tanggal</label>
                                            <input type="date" class="form-control" id="filter_date_to" />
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
                        <th>Tipe</th>
                        <th>No. Dokumen</th>
                        <th>Alasan</th>
                        <th>Tanggal Finalisasi</th>
                        <th>Dibuat Oleh</th>
                        <th>Disetujui Oleh</th>
                        <th class="text-center">Jml Item</th>
                        <th class="text-end">Total Abs Qty</th>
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
