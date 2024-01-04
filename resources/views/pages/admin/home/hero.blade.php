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
                        <div class="form-check form-switch">
                            <input class="form-check-input" name="particle" type="checkbox" id="particle"
                                {{ $setting->particle ? 'checked' : '' }}>
                            <label class="form-check-label" for="particle">Particle Style</label>
                        </div>
                        <div class="form-group">
                            <label class="form-label mb-1" for="title">Judul
                                <span class="text-danger">*</span></label>
                            <input type="text" id="title" name="title" class="form-control" placeholder="Judul"
                                value="{{ $setting->title }}" required />
                        </div>
                        <div class="form-group">
                            <label class="form-label mb-1" for="sub_title">Sub Judul
                                <span class="text-danger">*</span></label>
                            <input type="text" id="sub_title" name="sub_title" class="form-control"
                                placeholder="Sub Judul" value="{{ $setting->sub_title }}" required />
                        </div>
                        <div class="form-group">
                            <label class="form-label mb-1" for="foto">Foto</label>
                            <input type="file" id="foto" name="foto" class="form-control" accept="image/*" />
                            @if ($setting->foto)
                                <img src="{{ $setting->foto_link }}" alt="{{ $setting->title }}"
                                    style="max-height: 300px; display:block">
                            @endif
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
            <div class="card border-primary">
                <div class="card-header d-md-flex flex-row justify-content-between"">
                    <h6 class="card-title">Intro Setting</h6>
                    <div class="form-check form-switch">
                        <input form="IntroForm" class="form-check-input" name="visible" type="checkbox" id="intro-visible"
                            {{ $setting->intro->visible ? 'checked' : '' }}>
                        <label class="form-check-label" for="intro-visible">Tampilkan</label>
                    </div>
                </div>
                <div class="card-body">
                    <form method="post" action="" enctype="multipart/form-data" id="IntroForm">
                        <div class="form-group">
                            <label class="form-label mb-1" for="intro-title">Judul
                                <span class="text-danger">*</span></label>
                            <input type="text" id="intro-title" name="title" class="form-control" placeholder="Judul"
                                value="{{ $setting->intro->title }}" required />
                        </div>
                        <div class="form-group">
                            <label class="form-label mb-1" for="intro-sub_title">Sub Judul
                                <span class="text-danger">*</span></label>
                            <input type="text" id="intro-sub_title" name="sub_title" class="form-control"
                                placeholder="Sub Judul" value="{{ $setting->intro->sub_title }}" required />
                        </div>
                    </form>
                </div>
                <div class="card-footer">
                    <button type="submit" class="btn btn-primary mt-3" form="IntroForm">
                        <li class="fas fa-save mr-1"></li> Simpan
                    </button>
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
