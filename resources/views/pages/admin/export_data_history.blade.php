@extends('layouts.admin.master')

@section('content')
    @php
        $can_delete = auth_can(h_prefix('delete')) && $showDelete;
    @endphp
    <div class="card mt-3">
        <div class="card-body">
            <div class="card-title d-md-flex flex-row justify-content-between">
                <div>
                    <h6 class="mt-2">Tabel {{ $page_attr['title'] }}</h6>
                </div>
            </div>
            <hr class="mt-1 mb-0" />
            <div class="accordion accordion-flush" id="accordionOption">
                <div class="accordion-item">
                    <h6 class="accordion-header" id="headingSix">
                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                            data-bs-target="#filterData" aria-expanded="false" aria-controls="filterData">
                            Filter Data
                        </button>
                    </h6>
                    <div id="filterData" class="accordion-collapse collapse" aria-labelledby="headingSix"
                        data-bs-parent="#accordionOption">
                        <div class="accordion-body">
                            <form action="javascript:void(0)" class="ml-md-3 mb-md-3" id="FilterForm">
                                <div class="form-group float-start me-2 mt-lg-0">
                                    <label for="filter_modul">Modul</label>
                                    <select class="form-control" id="filter_modul" name="filter_modul"
                                        style="max-width: 200px">
                                        <option value="">Semua</option>
                                        <option value="Master Data">Master Data</option>
                                        <option value="Pendaftaran">Pendaftaran</option>
                                        <option value="Peserta Lolos">Peserta Lolos</option>
                                    </select>
                                </div>
                                <div class="form-group float-start me-2 mt-lg-0">
                                    <label for="filter_user_id" class="me-md-2">Peserta</label>
                                    <select class="form-control select2" id="filter_user_id" name="filter_user_id"
                                        style="width: 200px">
                                        <option value="">Semua Peserta</option>
                                    </select>
                                </div>
                            </form>
                            <div style="clear: both"></div>
                            <button type="submit" form="FilterForm" class="btn btn-rounded btn-sm btn-secondary mt-2"
                                data-toggle="tooltip" title="Refresh Filter Table">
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
                        <th>Tanggal</th>
                        <th>Modul</th>
                        <th>Oleh</th>
                        <th>Untuk</th>
                        <th>File</th>
                        {!! $can_delete ? '<th>Aksi</th>' : '' !!}
                    </tr>
                </thead>
                <tbody></tbody>
            </table>
        </div>
    </div>
@endsection

@section('stylesheet')
    <link rel="stylesheet" href="{{ asset_admin('plugins/datatable/css/dataTables.bootstrap5.min.css') }}" />
    <link rel="stylesheet" href="{{ asset_admin('plugins/select2/css/select2.min.css') }}" />
    <link rel="stylesheet" href="{{ asset_admin('plugins/select2/css/select2-bootstrap-5-theme.min.css') }}" />
@endsection

@section('javascript')
    <script src="{{ asset_admin('plugins/datatable/js/jquery.dataTables.min.js') }}"></script>
    <script src="{{ asset_admin('plugins/datatable/js/dataTables.bootstrap5.min.js') }}"></script>
    <script src="{{ asset_admin('plugins/loading/loadingoverlay.min.js', name: 'sash') }}"></script>
    <script src="{{ asset_admin('plugins/sweet-alert/sweetalert2.all.js', name: 'sash') }}"></script>
    <script src="{{ asset_admin('plugins/select2/js/select2.min.js') }}"></script>
    <script src="{{ asset_admin('plugins/select2/js/select2-custom.js') }}"></script>
    @php $resource = resource_loader( blade_path: $view, params: [ 'can_delete' => $can_delete ? 'true' : 'false', ], ); @endphp
    <script src="{{ $resource }}"></script>
@endsection
