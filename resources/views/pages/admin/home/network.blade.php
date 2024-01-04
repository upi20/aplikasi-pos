@extends('layouts.admin.master')

@section('content')
    <div class="row">
        <div class="col-lg-6">
            <div class="card border-primary">
                <div class="card-header">
                    <h6 class="card-title">Network Setting</h6>
                </div>
                <div class="card-body">
                    <form method="post" action="" enctype="multipart/form-data" id="MainForm">
                        <div class="form-check form-switch">
                            <input class="form-check-input" name="visible" type="checkbox" id="visible"
                                {{ $setting->visible ? 'checked' : '' }}>
                            <label class="form-check-label" for="visible">Tampilkan</label>
                        </div>
                        <div class="form-group">
                            <label class="form-label mb-1" for="title">Judul
                                <span class="text-danger">*</span></label>
                            <input type="text" id="title" name="title" class="form-control" placeholder="Judul"
                                value="{{ $setting->title }}" required />
                        </div>
                        <div class="row">
                            <div class="col-lg-6">
                                <div class="form-group">
                                    <label class="form-label mb-1" for="sub_title">Sub Judul
                                        <span class="text-danger">*</span></label>
                                    <input type="text" id="sub_title" name="sub_title" class="form-control"
                                        placeholder="Sub Judul" value="{{ $setting->sub_title }}" required />
                                </div>
                            </div>
                            <div class="col-lg-6">
                                <div class="form-group">
                                    <label class="form-label mb-1" for="invite">Keterangan
                                        <span class="text-danger">*</span></label>
                                    <input type="text" id="invite" name="invite" class="form-control"
                                        placeholder="Keterangan" value="{{ $setting->invite }}" required />
                                </div>
                            </div>
                        </div>

                        <div class="form-group">
                            <label class="form-label mb-1" for="foto">Foto</label>
                            <input type="file" id="foto" name="foto" class="form-control" accept="image/*" />
                            @if ($setting->foto)
                                <img src="{{ $setting->foto_link }}" alt="{{ $setting->title }}"
                                    style="max-height: 300px; display:block; max-width:100%" class="my-2">
                            @endif
                        </div>

                        <div class="row">
                            <div class="col-lg-6">
                                <div class="form-group">
                                    <label class="form-label mb-1" for="paragraf1">Pragraf 1 Teks
                                        <span class="text-danger">*</span></label>
                                    <input type="text" id="paragraf1" name="paragraf1" class="form-control"
                                        placeholder="Pragraf 1 Teks" value="{{ $setting->paragraf1 }}" required />
                                </div>
                            </div>
                            <div class="col-lg-6">
                                <div class="form-group">
                                    <label class="form-label mb-1" for="sub_paragraf1">Pragraf 1 Sub Teks
                                        <span class="text-danger">*</span></label>
                                    <input type="text" id="sub_paragraf1" name="sub_paragraf1" class="form-control"
                                        placeholder="Pragraf 1 Sub Teks" value="{{ $setting->sub_paragraf1 }}" required />
                                </div>
                            </div>
                            <div class="col-lg-6">
                                <div class="form-group">
                                    <label class="form-label mb-1" for="paragraf2">Pragraf 2 Teks
                                        <span class="text-danger">*</span></label>
                                    <input type="text" id="paragraf2" name="paragraf2" class="form-control"
                                        placeholder="Pragraf 2 Teks" value="{{ $setting->paragraf2 }}" required />
                                </div>
                            </div>
                            <div class="col-lg-6">
                                <div class="form-group">
                                    <label class="form-label mb-1" for="sub_paragraf2">Pragraf 2 Sub Teks
                                        <span class="text-danger">*</span></label>
                                    <input type="text" id="sub_paragraf2" name="sub_paragraf2" class="form-control"
                                        placeholder="Pragraf 2 Sub Teks" value="{{ $setting->sub_paragraf2 }}" required />
                                </div>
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
        </div>
    </div>
@endsection

@section('javascript')
    <script src="{{ asset_admin('plugins/sweet-alert/sweetalert2.all.js', name: 'sash') }}"></script>
    @php $resource = resource_loader(blade_path: $view); @endphp
    <script src="{{ $resource }}"></script>
@endsection
