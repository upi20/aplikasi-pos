@extends('layouts.admin.master')

@section('content')
    @php
        $can_insert = auth_can(h_prefix('insert'));
        $can_update = auth_can(h_prefix('update'));
        $can_delete = auth_can(h_prefix('delete'));
    @endphp
    <div class="card mt-3">
        <div class="card-body">
            <form action="javascript:void(0)" id="FilterForm">
                <div class="form-group  float-start me-2 mt-lg-0">
                    <label for="filter_angkatan" class="me-md-2">Angkatan</label>
                    <select class="form-control select2" id="filter_angkatan" name="filter_angkatan" style="width: 200px">
                        <option value="">Semua Angkatan</option>
                        @foreach ($angkatans as $k => $angkatan)
                            <option value="{{ $angkatan }}"> {{ $angkatan }} </option>
                        @endforeach
                    </select>
                </div>
                <div class="form-group  float-start me-2 mt-lg-0">
                    <label for="filter_latsar_id" class="me-md-2">Pelatihan Dasar</label>
                    <select class="form-control select2" id="filter_latsar_id" name="filter_latsar_id" style="width: 200px">
                        <option value="">Semua Pelatihan Dasar</option>
                        @foreach ($latsars as $k => $latsar)
                            <option value="{{ $latsar->id }}">
                                {{ $latsar->nama }} ({{ $latsar->kode }})
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="form-group  float-start me-2 mt-lg-0">
                    <label for="filter_status" class="me-md-2">Status</label>
                    <select class="form-control select2" id="filter_status" name="filter_status" style="width: 200px">
                        <option value="">Semua Status</option>
                        <option value="0">Dibuat</option>
                        <option value="1">Dibuka</option>
                        <option value="2">Diumumkan</option>
                    </select>
                </div>
            </form>
            <div style="clear: both"></div>
            <button type="submit" form="FilterForm" class="btn btn-rounded btn-sm btn-secondary mt-2" data-toggle="tooltip"
                title="Refresh Filter Table">
                <i class="fas fa-sync-alt me-1"></i> Terapkan filter
            </button>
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
                        <th>Nama Survey</th>
                        <th>Foto</th>
                        <th>Latsar</th>
                        <th>Angkatan</th>
                        <th>Tanggal</th>
                        <th>Status</th>
                        <th>Aksi</th>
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
                            <label for="latsar_id">Latsar</label>
                            <select class="form-control" id="latsar_id" name="latsar_id">
                                @foreach ($latsars as $k => $latsar)
                                    <option value="{{ $latsar->id }}"
                                        {{ $latsar->id == setting_get('latsar.pendaftaran.latsar_id') ? 'selected' : '' }}>
                                        {{ $latsar->nama }} ({{ $latsar->kode }})
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="form-group">
                            <label for="angkatan">Angkatan</label>
                            <input type="number" class="form-control" id="angkatan" name="angkatan" required
                                value="{{ setting_get('latsar.pendaftaran.angkatan') }}" />
                        </div>
                        <div class="form-group">
                            <label for="tanggal">Tanggal</label>
                            <input type="date" class="form-control date-input-str" id="tanggal" name="tanggal"
                                required />
                        </div>
                        <div class="form-group">
                            <label for="nama">Nama Survey</label>
                            <input type="text" class="form-control" id="nama" name="nama" />
                        </div>
                        <div class="form-group">
                            <div class="flex">
                                <label class="form-label mb-1" for="foto">Gambar </label>
                                <span class="badge bg-success" id="lihat-foto">Lihat</span>
                            </div>
                            <input type="file" class="form-control" id="foto" name="foto"
                                accept="image/*" />
                        </div>
                        <div class="form-group">
                            <label for="status">Status</label>
                            <select class="form-control" id="status" name="status">
                                <option value="0">Dibuat</option>
                                <option value="1">Dibuka</option>
                                <option value="2">Diumumkan</option>
                            </select>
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

    <div class="modal fade" id="modal-image">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content modal-content-demo">
                <div class="modal-header">
                    <h6 class="modal-title" id="modal-image-title">View Foto</h6><button aria-label="Close"
                        class="btn-close" data-bs-dismiss="modal"><span aria-hidden="true"></span></button>
                </div>
                <div class="modal-body">
                    <img src="" class="img-fluid" id="modal-image-element" alt="Icon Pendaftaran">
                </div>
                <div class="modal-footer">
                    <button class="btn btn-light" data-bs-dismiss="modal">
                        <i class="fas fa-times"></i>
                        Close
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
                'can_delete' => $can_delete ? 'true' : 'false',
            ],
        );
    @endphp
    <script src="{{ $resource }}"></script>
@endsection
