@extends('layouts.admin.master')

@section('content')
    @php
        $edit = request()->query('edit') == 1;
        $can_insert = auth_can(h_prefix('insert')) && $edit;
        $can_update = auth_can(h_prefix('update')) && $edit;
        $can_delete = auth_can(h_prefix('delete')) && $edit;
        $can_export = auth_can(h_prefix('export'));
    @endphp
    <div class="card mt-3">
        <div class="card-body">
            <form action="javascript:void(0)" id="FilterForm">
                <div class="form-group  float-start me-2 mt-lg-0">
                    <label for="filter_tenant_id" class="me-md-2">Tenant</label>
                    <select class="form-control select2" id="filter_tenant_id" name="filter_tenant_id" style="width: 200px">
                        <option value="">Semua Tenant</option>
                    </select>
                </div>
                {{-- <div class="form-group  float-start me-2 mt-lg-0">
                    <label for="filter_pengunjung_id" class="me-md-2">Pengunjung</label>
                    <select class="form-control select2" id="filter_pengunjung_id" name="filter_pengunjung_id"
                        style="width: 200px">
                        <option value="">Semua Pengunjung</option>
                    </select>
                </div> --}}
            </form>
            <div style="clear: both"></div>
            <button type="submit" form="FilterForm" class="btn btn-rounded btn-sm btn-secondary mt-2" data-toggle="tooltip"
                title="Refresh Filter Table">
                <i class="fas fa-sync-alt me-1"></i> Terapkan filter
            </button>
            @if ($can_export)
                <button type="button" onclick="exportExcel()" class="btn btn-success btn-sm mt-2">
                    <i class="fas fa-file-excel"></i> Export
                </button>
            @endif
        </div>
    </div>

    <div class="card mt-3">
        <div class="card-body">
            <div class="card-title d-md-flex flex-row justify-content-between">
                <h6 class="mt-2" id="page-title">Tabel {{ $page_attr['title'] }}</h6>
                <div>
                    @if ($can_delete)
                        <button type="button" class="btn btn-rounded btn-danger btn-sm me-1" data-toggle="tooltip"
                            title="Hapus Data Yang Dipilih" id="btnCheckboxDelete" style="display: none"
                            onclick="checkBoxActionDelete()">
                            <i class="fas fa-trash"></i> Hapus Data</button>
                    @endif
                    @if ($can_insert)
                        <button type="button" class="btn btn-rounded btn-primary btn-sm" data-bs-effect="effect-scale"
                            data-bs-toggle="modal" href="#modal-default" onclick="addFunc()" data-target="#modal-default">
                            <i class="fas fa-plus"></i> Tambah
                        </button>
                    @endif
                </div>
            </div>
            <table class="table table-striped table-hover w-100" id="tbl_main">
                <thead>
                    <tr>
                        <th>
                            <input type="checkbox" id="checkboxAll" onclick="checkBoxSetAll(this)"
                                class="form-check-input position-relative ms-1">
                        </th>
                        <th>No</th>
                        <th>Waktu</th>
                        <th>Pengunjung</th>
                        <th>Tenant</th>
                        <th data-toggle="tooltip" title="{{ __('peserta.bm.nilai_pelayanan') }}">Pelayanan</th>
                        <th data-toggle="tooltip" title="{{ __('peserta.bm.nilai_produk') }}">Produk</th>
                        <th data-toggle="tooltip" title="{{ __('peserta.bm.nilai_promisi') }}">Promisi</th>
                        <th data-toggle="tooltip" title="{{ __('peserta.bm.nilai_tampilan') }}">Tampilan</th>
                        <th data-toggle="tooltip" title="{{ __('peserta.bm.nilai_saran') }}">Total</th>
                        <th data-toggle="tooltip" title="{{ __('peserta.bm.nilai_total') }}">Saran</th>
                        {!! $can_delete || $can_update ? '<th>Aksi</th>' : '' !!}
                    </tr>
                </thead>
                <tbody> </tbody>
            </table>
        </div>
    </div>

    <div class="modal fade" id="modal-default">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content modal-content-demo">
                <div class="modal-header">
                    <h6 class="modal-title" id="modal-default-title"></h6><button aria-label="Tutup" class="btn-close"
                        data-bs-dismiss="modal"><span aria-hidden="true"></span></button>
                </div>
                <div class="modal-body">
                    <form action="javascript:void(0)" id="MainForm" name="MainForm" method="POST"
                        enctype="multipart/form-data">
                        <input type="hidden" id="id" name="id">
                        <div class="form-group">
                            <label for="tenant_id" class="me-md-2">Tenant</label>
                            <select class="form-control w-100" id="tenant_id" name="tenant_id" required></select>
                        </div>
                        <div class="form-group">
                            <label for="pengunjung_id" class="me-md-2">Pengunjung</label>
                            <select class="form-control w-100" id="pengunjung_id" name="pengunjung_id" required></select>
                        </div>
                        <div class="form-group">
                            <label class="form-label" for="waktu">Waktu</label>
                            <input type="datetime" name="waktu" id="waktu" class="form-control" required>
                        </div>

                        @foreach ($pertanyaans as $p => $pertanyaan)
                            <div class="form-group">
                                <label for="{{ $pertanyaan }}">{{ $p + 1 }}.
                                    {{ __("peserta.bm.$pertanyaan") }}</label>
                                <select class="form-control" name="{{ $pertanyaan }}" id="{{ $pertanyaan }}"
                                    required>
                                    @foreach ($nilais as $k => $nilai)
                                        <option value="{{ $k }}">{{ $nilai }}</option>
                                    @endforeach
                                </select>
                            </div>
                        @endforeach

                        <div class="form-group">
                            <label class="form-label" for="no_whatsapp">5. {{ __('peserta.bm.nilai_saran') }}</label>
                            <textarea rows="3" name="nilai_saran" id="nilai_saran" class="form-control" required></textarea>
                        </div>
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="submit" class="btn btn-primary" id="btn-save" form="MainForm">
                        <li class="fas fa-save mr-1"></li> Simpan Perubahan
                    </button>
                    <button class="btn btn-light" data-bs-dismiss="modal">
                        <i class="fas fa-times"></i> Tutup
                    </button>
                </div>
            </div>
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
    <script src="{{ asset_admin('plugins/select2/js/select2.min.js') }}"></script>
    <script src="{{ asset_admin('plugins/select2/js/select2-custom.js') }}"></script>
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
