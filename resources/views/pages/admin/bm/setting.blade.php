@extends('layouts.admin.master')

@section('content')
    <div class="row">
        <div class="col-lg-6">
            <div class="card">
                <div class="card-body">
                    <form action="javascript:void(0)" class="ml-md-3 mb-md-3" id="MainForm">


                        <div class="row">
                            <div class="col-lg-6">
                                <div class="form-group">
                                    <label class="form-label mb-1" for="display_max">Display Max Nilai
                                        <span class="text-danger">*</span></label>
                                    <input type="number" max="100" min="10" id="display_max" name="display_max"
                                        class="form-control" value="{{ $setting->display_max }}" required />
                                </div>
                            </div>

                            <div class="col-lg-6">
                                <div class="form-group">
                                    <label class="form-label mb-1" for="dibuka">
                                        Penilaian Dibuka <span class="text-danger">*</span>
                                    </label>
                                    <select class="form-control select2 w-100" id="dibuka" name="dibuka">
                                        <option value="1" {{ $setting->dibuka ? 'selected' : '' }}>Dibuka</option>
                                        <option value="0" {{ $setting->dibuka ? '' : 'selected' }}>Ditutup</option>
                                    </select>
                                </div>
                            </div>
                        </div>

                        <div class="form-group">
                            <label class="form-label mb-1" for="title">Penilaian Judul
                                <span class="text-danger">*</span></label>
                            <input type="text" id="title" name="title" class="form-control"
                                placeholder="Penilaian Judul" value="{{ $setting->title }}" required />
                        </div>

                        <div class="form-group">
                            <label class="form-label mb-1" for="sub_title">Penilaian Sub Judul
                                <span class="text-danger">*</span></label>
                            <input type="text" id="sub_title" name="sub_title" class="form-control"
                                placeholder="Penilaian Sub Judul" value="{{ $setting->sub_title }}" required />
                        </div>

                        <div class="form-group">
                            <label class="form-label mb-1" for="terima_kasih">Penilaian Ucapan Terima Kasih
                                <span class="text-danger">*</span></label>
                            <input type="text" id="terima_kasih" name="terima_kasih" class="form-control"
                                placeholder="Penilaian Ucapan Terima Kasih" value="{{ $setting->terima_kasih }}" required />
                        </div>
                    </form>
                    <p>Keterangan: <br>
                        __tenant_nama__ = Nama Tenant <br>
                        __pengunjung_nama__ = Nama Pengunjung
                    </p>
                    <div class="text-end mt-3">
                        <button type="submit" class="btn btn-primary" form="MainForm">
                            <li class="fas fa-save mr-1"></li> Simpan Perubahan
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('javascript')
    <script src="{{ asset_admin('plugins/sweet-alert/sweetalert2.all.js', name: 'sash') }}"></script>
    @php $resource = resource_loader(blade_path: $view); @endphp
    <script src="{{ $resource }}"></script>
@endsection
