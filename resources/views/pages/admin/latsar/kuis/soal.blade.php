@extends('layouts.admin.master')

@section('content')
    @php
        $can_insert = auth_can(h_prefix('insert'));
        $can_update = auth_can(h_prefix('update'));
        $can_delete = auth_can(h_prefix('delete'));
    @endphp
    <div class="card mt-3">
        <div class="card-body">
            <div class="card-title d-md-flex flex-row justify-content-between">
                <h6 class="mt-2">Soal Kegaitan {{ $kegiatan->nama }}</h6>
                <div>
                    <a href="{{ route(h_prefix(param: 'kegiatan', min: 2)) }}" class="btn btn-secondary btn-sm">
                        <i class="fas fa-arrow-left"></i> Kembali
                    </a>
                    @if ($can_update)
                        <button type="button" class="btn btn-rounded btn-info btn-sm me-1" data-toggle="tooltip"
                            title="Sesuaikan Nomor Urutan" onclick="sesuaiNomorFunc()">
                            <i class="fas fa-sync"></i> Sesuaikan Nomor</button>
                    @endif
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
                        <a href="{{ route(h_prefix(param: 'format', min: 1)) }}" class="btn btn-success btn-sm">
                            <i class="fas fa-file-excel"></i> Format
                        </a>
                        <button type="button" class="btn btn-rounded btn-info btn-sm" data-bs-effect="effect-scale"
                            data-bs-toggle="modal" href="#modal-import" onclick="importFunc()" data-target="#modal-import">
                            <i class="fas fa-download"></i> Import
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
                        <th>Soal</th>
                        <th>Gambar</th>
                        <th>Pilihan A</th>
                        <th>Pilihan B</th>
                        <th>Pilihan C</th>
                        <th>Pilihan D</th>
                        <th>Pilihan E</th>
                        <th>Jawaban</th>
                        <th>Durasi</th>
                        {!! $can_delete || $can_update ? '<th>Aksi</th>' : '' !!}
                    </tr>
                </thead>
                <tbody> </tbody>
            </table>
        </div>
    </div>

    <div class="modal fade" id="modal-default">
        <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
            <div class="modal-content modal-content-demo">
                <div class="modal-header">
                    <h6 class="modal-title" id="modal-default-title"></h6><button aria-label="Tutup" class="btn-close"
                        data-bs-dismiss="modal"><span aria-hidden="true"></span></button>
                </div>
                <div class="modal-body">
                    <form action="javascript:void(0)" id="MainForm" name="MainForm" method="POST"
                        enctype="multipart/form-data">
                        <input type="hidden" id="id" name="id">
                        <input type="hidden" id="kegiatan_id" name="kegiatan_id" value="{{ $kegiatan->id }}">
                        <div class="row">
                            <div class="col-lg-4">
                                <div class="form-group">
                                    <label for="nomor">Nomor</label>
                                    <input type="number" class="form-control" id="nomor" name="nomor" />
                                </div>

                                <div class="form-group">
                                    <label for="soal">Soal</label>
                                    <textarea rows="3" class="form-control" id="soal" name="soal"required></textarea>
                                </div>

                                <div class="form-group">
                                    <div class="flex">
                                        <label class="form-label mb-1" for="foto">Gambar </label>
                                        <span class="badge bg-success" id="lihat-foto">Lihat</span>
                                    </div>
                                    <input type="file" class="form-control" id="foto" name="foto" />
                                </div>

                                <div class="form-group">
                                    <label for="jawaban">Jawaban</label>
                                    <select class="form-control" id="jawaban" name="jawaban"required>
                                        @foreach (['A', 'B', 'C', 'D', 'E'] as $k)
                                            <option value="{{ $k }}">{{ $k }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="form-group">
                                    <label for="durasi">Durasi (Detik)</label>
                                    <input type="number" class="form-control" id="durasi" name="durasi" required />
                                </div>
                            </div>
                            <div class="col-lg-8">
                                <div class="row">
                                    @foreach (['A', 'B', 'C', 'D', 'E'] as $k)
                                        <div class="col-lg-6">
                                            <div class="form-group">
                                                <label for="pilihan_{{ strtolower($k) }}">
                                                    Pilihan {{ $k }}
                                                </label>
                                                <textarea rows="3" class="form-control" id="pilihan_{{ strtolower($k) }}" name="pilihan_{{ strtolower($k) }}"></textarea>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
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
                        <input type="hidden" name="kegiatan_id" id="kegiatan_id" value="{{ $kegiatan->id }}">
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
