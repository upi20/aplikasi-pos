@extends('layouts.admin.master')

@section('content')
    @php
        $can_insert = auth_can(h_prefix('insert'));
        $can_update = auth_can(h_prefix('update'));
        $can_delete = auth_can(h_prefix('delete'));
    @endphp
    <input type="hidden" name="tenant_id" id="filter_tenant_id" value="{{ $tenant->id }}">
    <div class="card mt-3">
        <div class="card-body">
            <div class="card-title d-md-flex flex-row justify-content-between">
                <h6 class="mt-2" id="page-title">Tabel Pengunjung Tenant
                    <span class="text-primary">{{ $tenant->nama }}</span> |
                    <span class="text-primary">{{ $total }}</span>
                    Point
                </h6>
                <div>
                    {{-- export --}}
                    <a href="{{ route(h_prefix(min: 2)) }}" class="btn btn-secondary btn-sm">
                        <i class="fas fa-arrow-left"></i> Kembali
                    </a>
                </div>
            </div>
            <table class="table table-striped table-hover w-100" id="tbl_main">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Waktu</th>
                        <th>Pengunjung</th>
                        <th data-toggle="tooltip" title="{{ __('peserta.bm.nilai_pelayanan') }}">Pelayanan</th>
                        <th data-toggle="tooltip" title="{{ __('peserta.bm.nilai_produk') }}">Produk</th>
                        <th data-toggle="tooltip" title="{{ __('peserta.bm.nilai_promisi') }}">Promisi</th>
                        <th data-toggle="tooltip" title="{{ __('peserta.bm.nilai_tampilan') }}">Tampilan</th>
                        <th data-toggle="tooltip" title="{{ __('peserta.bm.nilai_saran') }}">Total</th>
                        <th data-toggle="tooltip" title="{{ __('peserta.bm.nilai_total') }}">Saran</th>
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
    <script src="{{ asset_admin('plugins/sweet-alert/sweetalert2.all.js', name: 'sash') }}"></script>
    <script src="{{ asset_admin('plugins/loading/loadingoverlay.min.js', name: 'sash') }}"></script>
    @php
        $resource = resource_loader(
            blade_path: $view,
            params: [
                'can_update' => $can_update ? 'true' : 'false',
                'can_delete' => $can_delete ? 'true' : 'false',
            ],
        );
    @endphp
    <script src="{{ $resource }}"></script>
@endsection
