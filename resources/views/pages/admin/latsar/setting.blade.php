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
                                    <label class="form-label mb-1" for="setting_usia_min">Minimal Umur
                                        <span class="text-danger">*</span></label>
                                    <input type="number" id="setting_usia_min" name="usia_min" class="form-control"
                                        placeholder="Minimal Umur Pendaftar" value="{{ $setting->usia_min }}" required />
                                </div>
                            </div>
                            <div class="col-lg-6">
                                <div class="form-group">
                                    <label class="form-label mb-1" for="setting_usia_max">Maksimal Umur
                                        <span class="text-danger">*</span></label>
                                    <input type="number" id="setting_usia_max" name="usia_max" class="form-control"
                                        placeholder="Maksimal Umur Pendaftar" value="{{ $setting->usia_max }}" required />
                                </div>
                            </div>
                        </div>

                        <div class="form-group">
                            <label class="form-label mb-1" for="setting_latsar_id">
                                Pelatihan Dasar
                                <span class="text-danger">*</span></label>
                            <select class="form-control select2 w-100" id="setting_latsar_id" name="latsar_id">
                                @foreach ($latsars as $k => $latsar)
                                    <option value="{{ $latsar->id }}"
                                        {{ $latsar->id == $setting->latsar_id ? 'selected' : '' }}>
                                        {{ $latsar->nama }} ({{ $latsar->kode }})
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="form-group">
                            <label class="form-label mb-1" for="setting_angkatan">Angkatan
                                <span class="text-danger">*</span></label>
                            <input type="number" id="setting_angkatan" name="angkatan" class="form-control"
                                placeholder="Angkatan Pendaftaran Yang Sedang Aktif" value="{{ $setting->angkatan }}"
                                required />
                        </div>
                    </form>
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
