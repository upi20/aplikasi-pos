@extends('layouts.admin.master')

@section('content')
    <div class="row">
        <div class="col-lg-6">
            <div class="card border-primary">
                <div class="card-header d-md-flex flex-row justify-content-between">
                    <h6 class="card-title">Hero Setting</h6>
                    <div class="form-check form-switch">
                        <input form="MainForm" class="form-check-input" name="visible" type="checkbox" id="visible"
                            {{ $setting->visible ? 'checked' : '' }}>
                        <label class="form-check-label" for="visible">Tampilkan</label>
                    </div>
                </div>
                <div class="card-body">
                    <form method="post" action="" enctype="multipart/form-data" id="MainForm">
                        <div class="form-group">
                            <label class="form-label mb-1" for="title">Judul
                                <span class="text-danger">*</span></label>
                            <textarea id="title" name="title" class="form-control" placeholder="Judul" rows="1">{!! $setting->title !!}</textarea>
                        </div>
                        <div class="form-group">
                            <label class="form-label mb-1" for="description">Deskripsi
                                <span class="text-danger">*</span></label>
                            <textarea id="description" name="description" class="form-control" placeholder="Deskripsi" rows="3">{!! $setting->description !!}</textarea>
                        </div>

                        <div class="form-group">
                            <label class="form-label mb-1" for="foto">Gambar
                                <span class="fw-bold">512 X 512 Pixel</span>
                            </label>
                            <input type="file" id="foto" name="foto" class="form-control" accept="image/*" />
                        </div>
                    </form>
                </div>
                <div class="card-footer">
                    <button type="submit" class="btn btn-primary mt-3" form="MainForm">
                        <li class="fas fa-save mr-1"></li> Simpan
                    </button>
                </div>
            </div>
        </div>
        <div class="col-lg-6">
            <div class="card">
                <div class="card-header">
                    <h6 class="card-title">Detail Gambar 512 X 512 Pixel</h6>
                </div>
                <div class="card-body">
                    @if ($setting->foto)
                        <img class="lazy mt-2" data-src="{{ $setting->foto_link }}" alt="Detail Gambar 512 X 512 Pixel About US"
                            style="max-height: 512px; display:block; border-radius: 500px 500px 0 0;">
                    @endif
                </div>
            </div>
        </div>
    </div>
@endsection

@section('javascript')
    <script src="{{ asset_admin('plugins/sweet-alert/sweetalert2.all.js', name: 'sash') }}"></script>
    <script src="{{ asset_admin('plugins/jquery.lazy-master/jquery.lazy.min.js', name: 'sash') }}"></script>
    @php $resource = resource_loader(blade_path: $view); @endphp
    <script src="{{ $resource }}"></script>
@endsection
