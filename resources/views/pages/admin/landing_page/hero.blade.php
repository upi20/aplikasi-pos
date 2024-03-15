@extends('layouts.admin.master')

@section('content')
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
                <div class="row">
                    <div class="col-lg-6">
                        <div class="form-group">
                            <label class="form-label mb-1" for="title">Judul
                                <span class="text-danger">*</span></label>
                            <textarea id="title" name="title" class="form-control" placeholder="Judul" rows="1">{!! $setting->title !!}</textarea>
                        </div>
                        <div class="form-group">
                            <label class="form-label mb-1" for="sub_title_vertical">Sub Judul Vertikal
                                <span class="text-danger">*</span></label>
                            <textarea id="sub_title_vertical" name="sub_title_vertical" class="form-control" placeholder="Sub Judul Vertikal" rows="1">{!! $setting->sub_title_vertical !!}</textarea>
                        </div>
                        <div class="form-group">
                            <label class="form-label mb-1" for="sub_title_horizontal">Sub Judul Horizontal
                                <span class="text-danger">*</span></label>
                            <textarea id="sub_title_horizontal" name="sub_title_horizontal" class="form-control" placeholder="Sub Judul Horizontal" rows="1">{!! $setting->sub_title_horizontal !!}</textarea>
                        </div>
                        <div class="form-group">
                            <label class="form-label mb-1" for="btn_link">Tombol Link
                                <span class="text-danger">*</span></label>
                            <textarea id="btn_link" name="btn_link" class="form-control" placeholder="Tombol Link" rows="1">{!! $setting->btn_link !!}</textarea>
                        </div>
                        <div class="form-group">
                            <label class="form-label mb-1" for="btn_title">Tombol Teks
                                <span class="text-danger">*</span></label>
                            <textarea id="btn_title" name="btn_title" class="form-control" placeholder="Tombol Teks" rows="1">{!! $setting->btn_title !!}</textarea>
                        </div>
                    </div>
                    <div class="col-lg-6">
                        @foreach ($fotoSizes as $size => $desc)
                            <div class="form-group">
                                <label class="form-label mb-1" for="foto_{{ $size }}">Gambar <span
                                        class="fw-bold">{{ $desc }}</span></label>
                                <input type="file" id="foto_{{ $size }}" name="foto_{{ $size }}"
                                    class="form-control" accept="image/*" />
                            </div>
                        @endforeach
                    </div>
                </div>
            </form>
        </div>
        <div class="card-footer">
            <button type="submit" class="btn btn-primary mt-3" form="MainForm">
                <li class="fas fa-save mr-1"></li> Simpan
            </button>
        </div>
    </div>

    <div class="card">
        <div class="card-header">
            <h6 class="card-title">Gambar Detail</h6>
        </div>
        <div class="card-body">
            @php
                $count = 0;
            @endphp
            @foreach ($fotoSizes as $size => $desc)
                @if ($setting->{"foto_$size"})
                    @if ($count != 0)
                        <hr>
                    @endif

                    <h6 class="h6">Gambar <span class="fw-bold">{{ $desc }}</span></h6>
                    <img class="lazy" data-src="{{ $setting->{"foto_link_$size"} }}" alt="{{ $desc }}"
                        style="max-width: 100%; display:block">

                    @php
                        $count++;
                    @endphp
                @endif
            @endforeach
        </div>
    </div>
@endsection

@section('javascript')
    <script src="{{ asset_admin('plugins/sweet-alert/sweetalert2.all.js', name: 'sash') }}"></script>
    <script src="{{ asset_admin('plugins/jquery.lazy-master/jquery.lazy.min.js', name: 'sash') }}"></script>
    @php $resource = resource_loader(blade_path: $view); @endphp
    <script src="{{ $resource }}"></script>
@endsection
