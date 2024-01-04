@extends('layouts.admin.master')

@section('content')
    @php
        $can_update = auth_can(h_prefix('update'));
    @endphp
    <div class="card mt-3">
        <div class="card-body">
            <form action="javascript:void(0)" id="FilterForm">
                <div class="form-group  float-start me-2 mt-lg-0">
                    <label for="filter_angkatan" class="me-md-2">Angkatan</label>
                    <select class="form-control select2" id="filter_angkatan" name="filter_angkatan" style="width: 200px">
                        @foreach ($angkatans as $k => $angkatan)
                            <option value="{{ $angkatan }}"
                                {{ $angkatan == setting_get('latsar.pendaftaran.angkatan') ? 'selected' : '' }}>
                                {{ $angkatan }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="form-group  float-start me-2 mt-lg-0">
                    <label for="filter_latsar_id" class="me-md-2">Pelatihan Dasar</label>
                    <select class="form-control select2" id="filter_latsar_id" name="filter_latsar_id" style="width: 200px">
                        @foreach ($latsars as $k => $latsar)
                            <option value="{{ $latsar->id }}"
                                {{ $latsar->id == setting_get('latsar.pendaftaran.latsar_id') ? 'selected' : '' }}>
                                {{ $latsar->nama }} ({{ $latsar->kode }})
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="form-group float-start me-2 mt-lg-0">
                    <label for="filter_blokir">Diblokir</label>
                    <select class="form-control select2" id="filter_blokir" name="filter_blokir" style="width: 200px">
                        <option value="">Semua</option>
                        <option value="1">Ya</option>
                        <option value="0">Tidak</option>
                    </select>
                </div>
            </form>
            <div style="clear: both"></div>
            <button type="submit" form="FilterForm" class="btn btn-rounded btn-sm btn-secondary mt-2" data-toggle="tooltip"
                title="Refresh Filter Table" onclick="getTable()">
                <i class="fas fa-sync-alt me-1"></i> Terapkan filter
            </button>
        </div>
    </div>

    <div class="card mt-3">
        <div class="card-body">
            <div class="card-title d-md-flex flex-row justify-content-between">
                <div>
                    <h6 class="mt-2" id="page-title">Tabel {{ $page_attr['title'] }}</h6>
                </div>
                <div>
                    <button type="button" class="btn btn-success btn-sm" id="btn-format">
                        <i class="fas fa-file-excel"></i> Export
                    </button>
                    @if ($can_update)
                        <button type="button" class="btn btn-rounded btn-info btn-sm" data-bs-effect="effect-scale"
                            data-bs-toggle="modal" href="#modal-import" onclick="importFunc()" data-target="#modal-import">
                            <i class="fas fa-download"></i> Import
                        </button>
                    @endif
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
                            <form action="javascript:void(0)" id="FilterForm">
                                <h6 class="mt-2 mb-0">Pelatihan Dasar</h6>
                                <div class="form-group  float-start me-2 mt-lg-0">
                                    <label for="filter_angkatan" class="me-md-2">Angkatan</label>
                                    <select class="form-control select2" id="filter_angkatan" name="filter_angkatan"
                                        style="width: 200px">
                                        @foreach ($angkatans as $k => $angkatan)
                                            <option value="{{ $angkatan }}"
                                                {{ $angkatan == setting_get('latsar.pendaftaran.angkatan') ? 'selected' : '' }}>
                                                {{ $angkatan }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="form-group  float-start me-2 mt-lg-0">
                                    <label for="filter_latsar_id" class="me-md-2">Pelatihan Dasar</label>
                                    <select class="form-control select2" id="filter_latsar_id" name="filter_latsar_id"
                                        style="width: 200px">
                                        @foreach ($latsars as $k => $latsar)
                                            <option value="{{ $latsar->id }}"
                                                {{ $latsar->id == setting_get('latsar.pendaftaran.latsar_id') ? 'selected' : '' }}>
                                                {{ $latsar->nama }} ({{ $latsar->kode }})
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                            </form>
                            <div style="clear: both"></div>
                            <button type="submit" form="FilterForm" class="btn btn-rounded btn-sm btn-secondary mt-2"
                                data-toggle="tooltip" title="Refresh Filter Table" onclick="getTable()">
                                <i class="fas fa-sync-alt me-1"></i> Terapkan filter
                            </button>
                        </div>
                    </div>
                </div>
            </div>
            <table class="table table-striped table-hover w-100" id="tbl_main">
                <thead>
                    <tr>
                        <th></th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td></td>
                        <td></td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>

    <div class="modal fade" id="modal-default">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content modal-content-demo">
                <div class="modal-header">
                    <h6 class="modal-title" id="modal-default-title"></h6>
                    <button aria-label="Close" class="btn-close" data-bs-dismiss="modal"><span
                            aria-hidden="true"></span></button>
                </div>
                <div class="modal-body">
                    <form action="javascript:void(0)" id="MainForm" name="MainForm" method="POST"
                        enctype="multipart/form-data">
                        <input type="hidden" name="id" id="id">
                        <div class="form-group">
                            <label class="form-label mb-1" for="nama">Nama <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="nama" name="nama" placeholder="Nama"
                                readonly />
                            <input type="hidden" id="peserta_latsar_id" name="peserta_latsar_id">
                        </div>
                        <hr>
                        <div id="myForm">

                        </div>
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="submit" class="btn btn-primary" id="btn-save" form="MainForm">
                        <li class="fas fa-save mr-1"></li> Simpan Perubahan
                    </button>
                    <button class="btn btn-light" data-bs-dismiss="modal">
                        <i class="fas fa-times"></i>
                        Close
                    </button>
                </div>
            </div>
        </div>
    </div>


    <div class="modal fade" id="modal-import">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content modal-content-demo">
                <div class="modal-header">
                    <h6 class="modal-title" id="modal-import-title"></h6>
                    <button aria-label="Close" class="btn-close" data-bs-dismiss="modal">
                        <span aria-hidden="true"></span>
                    </button>
                </div>
                <div class="modal-body">
                    <form action="javascript:void(0)" id="ImportForm" name="ImportForm" method="POST"
                        enctype="multipart/form-data">
                        <div class="form-group">
                            <div class="flex">
                                <label class="form-label mb-1" for="file">File Excel</label>
                            </div>
                            <input type="file" class="form-control" id="file" name="file"
                                accept="application/vnd.ms-office,application/vnd.ms-excel,application/vnd.openxmlformats-officedocument.spreadsheetml.sheet"
                                required />
                        </div>
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="submit" class="btn btn-primary" id="btn-save-import" form="ImportForm">
                        <li class="fas fa-save mr-1"></li> Simpan
                    </button>
                    <button class="btn btn-light" data-bs-dismiss="modal">
                        <i class="fas fa-times"></i>
                        Tutup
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
    <script src="{{ asset_admin('plugins/loading/loadingoverlay.min.js', name: 'sash') }}"></script>
    <script src="{{ asset_admin('plugins/sweet-alert/sweetalert2.all.js', name: 'sash') }}"></script>
    <script src="{{ asset_admin('plugins/select2/js/select2.min.js') }}"></script>
    <script src="{{ asset_admin('plugins/select2/js/select2-custom.js') }}"></script>
    <script>
        const latsarsJson = (`{!! $latsars->map(function ($data) {
                return [
                    'id' => $data->id,
                    'nama' => $data->nama,
                ];
            })->toJson() !!}`);
    </script>
    @php
        $resource = resource_loader(
            blade_path: $view,
            params: [
                'can_update' => $can_update ? 'true' : 'false',
            ],
        );
    @endphp
    <script src="{{ $resource }}"></script>
@endsection
