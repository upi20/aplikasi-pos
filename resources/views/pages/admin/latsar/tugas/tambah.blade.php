@extends('layouts.admin.master')

@section('content')
    @php
        $can_insert = auth_can(h_prefix('insert', min: 1));
        $can_update = auth_can(h_prefix('update', min: 1));
    @endphp
    <div class="card">
        <div class="card-header">
            <div class="d-md-flex justify-content-between">
                <div>
                    <h6 class="mb-0 mt-2">Form {{ $page_attr['title'] }}</h6>
                </div>
                <div>
                    <a href="{{ route(h_prefix(min: $isTambah ? 1 : 2)) }}" class="btn btn-secondary btn-sm">
                        <i class="fas fa-arrow-left"></i> Kembali
                    </a>
                </div>
            </div>
        </div>
        <div class="card-body">
            <form onSubmit="return false" id="MainForm">
                <input type="hidden" id="id" name="id" value="{{ $tugas->id }}">
                <div class="row">
                    <div class="col-md-3">
                        <div class="form-group">
                            <label class="form-label fw-bold mb-1" for="latsar_id">
                                Latsar<span class="text-danger">*</span></label>
                            <select id="latsar_id" name="latsar_id" class="form-control" required>
                                <option value="">Pilih Pelatihan Dasar</option>
                                @foreach ($latsars as $latsar)
                                    <option value="{{ $latsar->id }}"
                                        {{ $latsar->id == ($tugas->latsar_id ?? setting_get('latsar.pendaftaran.latsar_id')) ? 'selected' : '' }}>
                                        {{ $latsar->nama }} ({{ $latsar->kode }})
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="form-group">
                            <label class="form-label fw-bold mb-1" for="angkatan">
                                Angkatan<span class="text-danger">*</span></label>
                            <input type="number" id="angkatan" name="angkatan" class="form-control"
                                value="{{ $tugas->angkatan ?? setting_get('latsar.pendaftaran.angkatan') }}">
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label class="form-label fw-bold mb-1" for="nama">
                                Nama Tugas<span class="text-danger">*</span></label>
                            <input type="text" id="nama" name="nama" class="form-control"
                                value="{{ $tugas->nama }}" required>
                        </div>
                    </div>
                    <div class="col-md-8">
                        <div class="form-group">
                            <label class="form-label fw-bold mb-1" for="deskripsi">
                                Deskripsi<span class="text-danger">*</span></label>
                            <textarea class="tinymce form-control" name="deskripsi" id="deskripsi">{!! $tugas->deskripsi !!}</textarea>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group">
                            <label class="form-label fw-bold mb-1" for="tanggal">Tanggal
                                <span class="text-danger">*</span>
                            </label>
                            <input type="date" id="tanggal" name="tanggal" class="form-control date-input-str"
                                value="{{ $tugas->tanggal ?? date('Y-m-d') }}" required>
                        </div>
                        <div class="form-group">
                            <label class="form-label fw-bold mb-1" for="nilai_pertama">Nilai Pengumpulan</label>
                            <input type="text" id="nilai_pertama" name="nilai_pertama" class="form-control"
                                value="{{ $tugas->nilai_pertama }}"
                                placeholder="Nilai pada saat peserta mengumpulkan tugas">
                        </div>
                        <div class="form-group">
                            <div class="flex">
                                <label class="form-label fw-bold mb-1" for="lampiran">Lampiran</label>
                                @if ($tugas->lampiran)
                                    <div class="d-flex justify-content-between mb-1">
                                        <div>
                                            <a class="badge bg-success" href="{{ $tugas->lampiranUrl() }}">Download</a>
                                        </div>
                                        <div>
                                            <input type="checkbox" name="hapus_lampiran" id="hapus_lampiran">
                                            <label for="hapus_lampiran">Hapus Lampiran</label>
                                        </div>
                                    </div>
                                @endif
                            </div>
                            <input type="file" id="lampiran" name="lampiran" class="form-control">
                        </div>
                        <div class="form-group">
                            <label class="form-label fw-bold mb-1" for="kode">Tugas Khusus</label>
                            <select id="kode" name="kode" class="form-control">
                                <option value="bukan" {{ $tugas->kode == 'bukan' ? 'selected' : '' }}>
                                    Bukan
                                </option>
                                <option value="nib" {{ $tugas->kode == 'nib' ? 'selected' : '' }}>
                                    Nomor Induk Berusaha
                                </option>
                                <option value="compro" {{ $tugas->kode == 'compro' ? 'selected' : '' }}>
                                    Company profile
                                </option>
                                <option value="cv" {{ $tugas->kode == 'cv' ? 'selected' : '' }}>
                                    Curriculum Vitae
                                </option>
                                <option value="progres_bisnis" {{ $tugas->kode == 'progres_bisnis' ? 'selected' : '' }}>
                                    Progres Bisnis
                                </option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label class="form-label fw-bold mb-1" for="nilai_khusus">Nilai Khusus</label>
                            <select id="nilai_khusus" name="nilai_khusus" class="form-control">
                                <option value="0" {{ $tugas->nilai_khusus == '0' ? 'selected' : '' }}>
                                    Tidak
                                </option>
                                <option value="1" {{ $tugas->nilai_khusus == '1' ? 'selected' : '' }}>
                                    Ya
                                </option>
                            </select>
                        </div>
                        <div class="form-group" id="nilai-khusus"
                            style="{{ $tugas->nilai_khusus ? '' : 'display:none' }}">
                            <label class="form-label fw-bold mb-1" for="nilai_khusus_title">Nilai Khusus Nama</label>
                            <input type="text" id="nilai_khusus_title" name="nilai_khusus_title" class="form-control"
                                value="{{ $tugas->nilai_khusus_title }}">
                        </div>
                    </div>
                </div>

                <div class="col-12 mt-4">
                    <div class="d-flex align-items-center gap-3">
                        <button class="btn btn-success px-4" id="btn-submit">
                            Submit
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>
@endsection

@section('stylesheet')
    <link rel="stylesheet" href="{{ asset_admin('plugins/datatable/css/dataTables.bootstrap5.min.css') }}" />
    <script src="https://cdn.tiny.cloud/1/{{ config('app.tiny_mce_api_key') }}/tinymce/6/tinymce.min.js"
        referrerpolicy="origin"></script>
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
                'isTambah' => $isTambah ? 'true' : 'false',
            ],
        );
    @endphp

    <script src="{{ $resource }}"></script>
@endsection
