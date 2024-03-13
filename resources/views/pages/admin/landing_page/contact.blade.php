@extends('layouts.admin.master')

@section('content')
    <div class="row">
        <div class="col-lg-6">
            <div class="card">
                <div class="card-header d-md-flex flex-row justify-content-between">
                    <h6 class="card-title">Contact</h6>
                    <div class="form-check form-switch">
                        <input form="FooterForm" class="form-check-input" name="footer_visible" type="checkbox" id="footer_visible"
                            {{ $setting->footer_visible ? 'checked' : '' }}>
                        <label class="form-check-label" for="footer_visible">Tampilkan</label>
                    </div>
                </div>
                <div class="card-body">
                    <form method="post" action="" enctype="multipart/form-data" id="FooterForm">
                        <h6 class="card-title text-primary">Identitas Perusahaan</h6>
                        <div class="form-group">
                            <label class="form-label mb-1" for="footer_title_image">Logo Perusahaan
                                <span class="fw-bold">70 X 70 Pixel</span>
                            </label>
                            <input type="file" id="footer_title_image" name="footer_title_image" class="form-control"
                                accept="image/*" />
                        </div>
                        @if ($setting->footer_title_image)
                            <img class="lazy mt-2" data-src="{{ $setting->footer_title_image_link }}" alt="Logo Perusahaan"
                                style="max-height: 50px; display:block;">
                        @endif
                        <div class="form-group">
                            <label class="form-label mb-1" for="footer_title">Nama
                                <span class="text-danger">*</span></label>
                            <textarea id="footer_title" name="footer_title" class="form-control" placeholder="Nama" rows="1">{!! $setting->footer_title !!}</textarea>
                        </div>
                        <hr>

                        <h6 class="card-title text-primary">Alamat Perusahaan</h6>
                        <div class="form-group">
                            <label class="form-label mb-1" for="footer_address_title">Judul
                                <span class="text-danger">*</span></label>
                            <textarea id="footer_address_title" name="footer_address_title" class="form-control" placeholder="Judul" rows="1">{!! $setting->footer_address_title !!}</textarea>
                        </div>
                        <div class="form-group">
                            <label class="form-label mb-1" for="footer_address">Alamat Lengkap
                                <span class="text-danger">*</span></label>
                            <textarea id="footer_address" name="footer_address" class="form-control" placeholder="Alamat Lengkap" rows="2">{!! $setting->footer_address !!}</textarea>
                        </div>
                        <hr>

                        <h6 class="card-title text-primary">Kontak Perusahaan</h6>
                        <div class="form-group">
                            <label class="form-label mb-1" for="footer_contact_title">Judul
                                <span class="text-danger">*</span></label>
                            <textarea id="footer_contact_title" name="footer_contact_title" class="form-control" placeholder="Judul" rows="1">{!! $setting->footer_contact_title !!}</textarea>
                        </div>

                        {{-- Email --}}
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="form-label mb-1" for="footer_contact_email_1">Email 1 </label>
                                    <input type="email" id="footer_contact_email_1" name="footer_contact_email_1"
                                        class="form-control" placeholder="Email 1"
                                        value="{{ $setting->footer_contact_email_1 }}">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="form-label mb-1" for="footer_contact_email_2">Email 2 </label>
                                    <input type="email" id="footer_contact_email_2" name="footer_contact_email_2"
                                        class="form-control" placeholder="Email 2"
                                        value="{{ $setting->footer_contact_email_2 }}">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="form-label mb-1" for="footer_contact_email_3">Email 3 </label>
                                    <input type="email" id="footer_contact_email_3" name="footer_contact_email_3"
                                        class="form-control" placeholder="Email 3"
                                        value="{{ $setting->footer_contact_email_3 }}">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="form-label mb-1" for="footer_contact_email_4">Email 4 </label>
                                    <input type="email" id="footer_contact_email_4" name="footer_contact_email_4"
                                        class="form-control" placeholder="Email 4"
                                        value="{{ $setting->footer_contact_email_4 }}">
                                </div>
                            </div>
                        </div>

                        {{-- Whatsapp --}}
                        <div class="row">
                            <div class="col-12 mt-3">
                                <label for="">Whatsapp 1</label>
                            </div>
                            <div class="col-5">
                                <div class="form-group mt-0">
                                    <input type="text" id="footer_contact_whatsapp_1_name"
                                        name="footer_contact_whatsapp_1_name" class="form-control" placeholder="Nama"
                                        value="{{ $setting->footer_contact_whatsapp_1_name }}">
                                </div>
                            </div>
                            <div class="col-7">
                                <div class="input-group">
                                    <span class="input-group-text">62</span>
                                    <input type="number" id="footer_contact_whatsapp_1_no"
                                        name="footer_contact_whatsapp_1_no" class="form-control" placeholder="8579xxxxx"
                                        value="{{ $setting->footer_contact_whatsapp_1_no }}">
                                </div>
                            </div>

                            <div class="col-12 mt-3">
                                <label for="">Whatsapp 2</label>
                            </div>
                            <div class="col-5">
                                <div class="form-group mt-0">
                                    <input type="text" id="footer_contact_whatsapp_2_name"
                                        name="footer_contact_whatsapp_2_name" class="form-control" placeholder="Nama"
                                        value="{{ $setting->footer_contact_whatsapp_2_name }}">
                                </div>
                            </div>
                            <div class="col-7">
                                <div class="input-group">
                                    <span class="input-group-text">62</span>
                                    <input type="number" id="footer_contact_whatsapp_2_no"
                                        name="footer_contact_whatsapp_2_no" class="form-control" placeholder="8579xxxxx"
                                        value="{{ $setting->footer_contact_whatsapp_2_no }}">
                                </div>
                            </div>

                            <div class="col-12 mt-3">
                                <label for="">No Telepon 1</label>
                            </div>
                            <div class="col-5">
                                <div class="form-group mt-0">
                                    <input type="text" id="footer_contact_telp_1_name"
                                        name="footer_contact_telp_1_name" class="form-control" placeholder="Nama"
                                        value="{{ $setting->footer_contact_telp_1_name }}">
                                </div>
                            </div>
                            <div class="col-7">
                                <div class="input-group">
                                    <span class="input-group-text">62</span>
                                    <input type="number" id="footer_contact_telp_1_no"
                                        name="footer_contact_telp_1_no" class="form-control" placeholder="8579xxxxx"
                                        value="{{ $setting->footer_contact_telp_1_no }}">
                                </div>
                            </div>

                            <div class="col-12 mt-3">
                                <label for="">No Telepn 2</label>
                            </div>
                            <div class="col-5">
                                <div class="form-group mt-0">
                                    <input type="text" id="footer_contact_telp_2_name"
                                        name="footer_contact_telp_2_name" class="form-control" placeholder="Nama"
                                        value="{{ $setting->footer_contact_telp_2_name }}">
                                </div>
                            </div>
                            <div class="col-7">
                                <div class="input-group">
                                    <span class="input-group-text">62</span>
                                    <input type="number" id="footer_contact_telp_2_no"
                                        name="footer_contact_telp_2_no" class="form-control" placeholder="8579xxxxx"
                                        value="{{ $setting->footer_contact_telp_2_no }}">
                                </div>
                            </div>

                        </div>

                        {{-- Sosial Media --}}
                        <div class="row">
                            {{-- <div class="col-md-6">
                            <div class="form-group">
                                <label class="form-label mb-1" for="footer_contact_email_3">Twitter</label>
                                <input type="url" id="footer_sosmed_x" name="footer_sosmed_x" class="form-control"
                                    placeholder="https://twitter.com/xxx" value="{{ $setting->footer_sosmed_x }}">
                            </div>
                        </div> --}}
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="form-label mb-1" for="footer_contact_email_3">Facebook</label>
                                    <input type="url" id="footer_sosmed_facebook" name="footer_sosmed_facebook"
                                        class="form-control" placeholder="https://facebook.com/xxx"
                                        value="{{ $setting->footer_sosmed_facebook }}">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="form-label mb-1" for="footer_sosmed_tiktok">Tiktok</label>
                                    <input type="url" id="footer_sosmed_tiktok" name="footer_sosmed_tiktok"
                                        class="form-control" placeholder="https://www.tiktok.com/@xxx"
                                        value="{{ $setting->footer_sosmed_tiktok }}">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="form-label mb-1" for="footer_sosmed_instagram">Instagram</label>
                                    <input type="url" id="footer_sosmed_instagram" name="footer_sosmed_instagram"
                                        class="form-control" placeholder="https://instagram.com/xxx"
                                        value="{{ $setting->footer_sosmed_instagram }}">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="form-label mb-1" for="footer_sosmed_wa">Instagram</label>
                                    <input type="url" id="footer_sosmed_wa" name="footer_sosmed_wa"
                                        class="form-control" placeholder="https://wa.com/xxx"
                                        value="{{ $setting->footer_sosmed_wa }}">
                                </div>
                            </div>
                        </div>
                    </form>
                </div>

                <div class="card-footer">
                    <button type="submit" class="btn btn-primary mt-3" form="FooterForm">
                        <li class="fas fa-save mr-1"></li> Simpan
                    </button>
                </div>
            </div>
        </div>

        <div class="col-lg-6">
            <div class="card border-primary">
                <div class="card-header d-md-flex flex-row justify-content-between">
                    <h6 class="card-title">Call To Action</h6>
                    <div class="form-check form-switch">
                        <input form="CTAForm" class="form-check-input" name="cta_visible" type="checkbox"
                            id="cta_visible" {{ $setting->cta_visible ? 'checked' : '' }}>
                        <label class="form-check-label" for="cta_visible">Tampilkan</label>
                    </div>
                </div>
                <div class="card-body">
                    <form method="post" action="" enctype="multipart/form-data" id="CTAForm">
                        <div class="form-group">
                            <label class="form-label mb-1" for="cta_title">Judul
                                <span class="text-danger">*</span></label>
                            <textarea id="cta_title" name="cta_title" class="form-control" placeholder="Judul" rows="1">{!! $setting->cta_title !!}</textarea>
                        </div>
                        <div class="form-group">
                            <label class="form-label mb-1" for="cta_btn">Tombol Teks
                                <span class="text-danger">*</span></label>
                            <textarea id="cta_btn" name="cta_btn" class="form-control" placeholder="Tombol Teks" rows="1">{!! $setting->cta_btn !!}</textarea>
                        </div>
                        <div class="form-group">
                            <label class="form-label mb-1" for="cta_btn_link">Tombol Link
                                <span class="text-danger">*</span></label>
                            <input type="url" id="cta_btn_link" name="cta_btn_link" class="form-control"
                                placeholder="Tombol Link" value="{{ $setting->cta_btn_link }}">
                        </div>
                    </form>
                </div>
                <div class="card-footer">
                    <button type="submit" class="btn btn-primary mt-3" form="CTAForm">
                        <li class="fas fa-save mr-1"></li> Simpan
                    </button>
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
