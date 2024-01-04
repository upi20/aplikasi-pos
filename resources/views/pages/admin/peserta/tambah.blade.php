@extends('layouts.admin.master')

@section('content')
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
                <input type="hidden" id="id" name="id" value="{{ $peserta->id }}">
                <h6 class="text-uppercase text-primary">Biodata</h6>
                <div class="row g-3">
                    <div class="col-xl-4 col-md-6">
                        <div class="form-group">
                            <label class="form-label fw-bold mb-1" for="nik">
                                {{ __('peserta.item.nik') }}<span class="text-danger">*</span></label>
                            <input type="text" id="nik" name="nik" class="form-control"
                                placeholder="{{ __('peserta.item.nik') }}" value="{{ $peserta->nik }}"
                                {{ $peserta->nik != null ? 'readonly' : '' }} />
                        </div>
                    </div>
                    <div class="col-xl-4 col-md-6">
                        <div class="form-group">
                            <label class="form-label fw-bold mb-1" for="nama">
                                {{ __('peserta.item.nama') }}<span class="text-danger">*</span></label>
                            <input type="text" id="nama" name="nama" class="form-control"
                                placeholder="{{ __('peserta.item.nama') }}" value="{{ $peserta->nama }}" />
                        </div>
                    </div>
                    <div class="col-lg-3 col-xl-2 col-md-6">
                        <div class="form-group">
                            <label class="form-label fw-bold mb-1" for="nopeserta">
                                No Peserta<span class="text-danger">*</span>
                            </label>
                            <select id="nopeserta" name="nopeserta" class="form-control">
                                @foreach ($kodes as $kode)
                                    <option value="{{ $kode->nopeserta }}" {{ $peserta->nopeserta == $kode->nopeserta }}>
                                        {{ $kode->nopeserta }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="col-lg-3 col-xl-2 col-md-6">
                        <div class="form-group">
                            <label class="form-label fw-bold mb-1" for="tempat_lahir">{{ __('peserta.item.tempat_lahir') }}
                                <span class="text-danger">*</span></label>
                            <input type="text" id="tempat_lahir" name="tempat_lahir" class="form-control"
                                placeholder="{{ __('peserta.item.tempat_lahir') }}"
                                value="{{ $peserta->tempat_lahir }}" />
                        </div>
                    </div>
                    <div class="col-lg-3 col-xl-2 col-md-6">
                        <div class="form-group">
                            <label class="form-label fw-bold mb-1" for="tanggal_lahir">
                                {{ __('peserta.item.tanggal_lahir') }}
                                <span class="text-danger">*</span></label>
                            <input type="date" id="tanggal_lahir" name="tanggal_lahir"
                                class="form-control date-input-str" placeholder="Tanggal Lahir"
                                value="{{ $peserta->tanggal_lahir }}" />
                        </div>
                    </div>
                    <div class="col-lg-3 col-xl-2 col-md-6">
                        <div class="form-group">
                            <label class="form-label fw-bold mb-1" for="usia_saat_daftar">
                                Usia Saat Daftar
                                <span class="text-danger">*</span></label>
                            <input type="number" id="usia_saat_daftar" name="usia_saat_daftar" class="form-control"
                                placeholder="Usia Saat Daftar" value="{{ $peserta->usia_saat_daftar }}" />
                        </div>
                    </div>
                    <div class="col-lg-3 col-xl-2 col-md-6">
                        <div class="form-group">
                            <label class="form-label fw-bold mb-1" for="jenis_kelamin">
                                {{ __('peserta.item.jenis_kelamin') }}
                                <span class="text-danger">*</span></label>
                            <select id="jenis_kelamin" name="jenis_kelamin" class="form-control">
                                <option value="">Pilih Jenis Kelamin</option>
                                <option value="Laki-Laki"
                                    {{ strtolower($peserta->jenis_kelamin) == strtolower('Laki-Laki') ? 'selected' : '' }}>
                                    Laki-Laki
                                </option>
                                <option value="Perempuan"
                                    {{ strtolower($peserta->jenis_kelamin) == strtolower('Perempuan') ? 'selected' : '' }}>
                                    Perempuan
                                </option>
                            </select>
                        </div>
                    </div>
                    <div class="col-lg-3 col-xl-2 col-md-6">
                        <div class="form-group">
                            <label class="form-label fw-bold mb-1" for="agama">Agama <span
                                    class="text-danger">*</span></label>
                            <select id="agama" name="agama" class="form-control">
                                <option value="">Pilih Agama</option>
                                @foreach ($agamas as $agama)
                                    <option value="{{ $agama }}"
                                        {{ strtolower($peserta->agama) == strtolower($agama) ? 'selected' : '' }}>
                                        {{ $agama }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="col-lg-3 col-xl-2 col-md-6">
                        <div class="form-group">
                            <label class="form-label fw-bold mb-1" for="pendidikan_terakhir">
                                {{ __('peserta.item.pendidikan_terakhir') }}
                                <span class="text-danger">*</span></label>
                            <select id="pendidikan_terakhir" name="pendidikan_terakhir" class="form-control">
                                <option value="">Pilih Pendidikan Terakhir</option>
                                @foreach ($pendidikans as $pendidikan)
                                    <option value="{{ $pendidikan }}"
                                        {{ $peserta->pendidikan_terakhir == $pendidikan ? 'selected' : '' }}>
                                        {{ $pendidikan }}
                                    </option>
                                @endforeach
                            </select>
                            </select>
                        </div>
                    </div>
                    <div class="col-lg-3 col-xl-2 col-md-6">
                        <div class="form-group">
                            <label class="form-label fw-bold mb-1" for="ktp_ada">
                                {{ __('peserta.item.ktp_ada') }}
                                <span class="text-danger">*</span></label>
                            <select id="ktp_ada" name="ktp_ada" class="form-control">
                                <option value="0" {{ $peserta->ktp_ada == '0' ? 'selected' : '' }}>
                                    Tidak Ada
                                </option>
                                <option value="1" {{ $peserta->ktp_ada == '1' ? 'selected' : '' }}>
                                    Ada
                                </option>
                            </select>
                        </div>
                    </div>
                    <div class="col-lg-3 col-xl-2 col-md-6">
                        <div class="form-group">
                            <div class="flex">
                                <label class="form-label fw-bold mb-1" for="ktp_file">Foto KTP</label>
                                <span class="badge bg-success" id="ktp_file-foto"
                                    onclick="viewImage('{{ $peserta->ktpFileUrl() }}', 'Foto KTP')">
                                    Lihat
                                </span>
                            </div>
                            <input type="hidden" id="ktp_file_old" name="ktp_file_old"
                                value="{{ $peserta->ktp_file }}" />
                            <input type="file" id="ktp_file" name="ktp_file" class="form-control" accept="image/*"
                                placeholder="Foto KTP" />
                        </div>
                    </div>
                    <div class="col-lg-3 col-xl-2 col-md-6">
                        <div class="form-group">
                            <div class="flex">
                                <label class="form-label fw-bold mb-1" for="kk_file">Foto KK</label>
                                <span class="badge bg-success" id="kk_file-foto"
                                    onclick="viewImage('{{ $peserta->kkFileUrl() }}', 'Foto KK')">
                                    Lihat
                                </span>
                            </div>
                            <input type="hidden" id="kk_file_old" name="kk_file_old"
                                value="{{ $peserta->kk_file }}" />
                            <input type="file" id="kk_file" name="kk_file" class="form-control" accept="image/*"
                                placeholder="Foto KK" />
                        </div>
                    </div>
                </div>

                <hr class="mt-2">
                <h6 class="text-uppercase text-primary">Alamat</h6>
                <div class="row">
                    <div class="col-lg-3 col-md-6">
                        <div class="form-group">
                            <label class="form-label fw-bold mb-1" for="domisili">KTP Kota Bandung <span
                                    class="text-danger">*</span></label>
                            <select id="domisili" name="domisili" class="form-control">
                                <option value="1" {{ $peserta->domisili == '1' ? 'selected' : '' }}>
                                    Ya
                                </option>
                                <option value="0" {{ $peserta->domisili == '0' ? 'selected' : '' }}>
                                    Tidak
                                </option>
                            </select>
                        </div>
                    </div>
                </div>

                <h6>Alamat Berdasarkan KTP</h6>
                <div class="row">
                    <div class="col-lg-3 col-md-6">
                        <div class="form-group">
                            <label class="form-label fw-bold mb-1" for="ktp_provinsi_id">
                                {{ __('peserta.item.ktp_provinsi_id') }}
                                <span class="text-danger">*</span>
                            </label>
                            <select id="ktp_provinsi_id" name="ktp_provinsi_id" class="form-control select2">
                                @foreach ($provinsis as $provinsi)
                                    @php
                                        $selected = $peserta->ktp_provinsi == null ? $provinsi_id : $peserta->ktp_provinsi->id;
                                    @endphp
                                    <option value="{{ $provinsi->id }}"
                                        {{ $provinsi->id == $selected ? 'selected' : '' }}>
                                        {{ $provinsi->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-6">
                        <div class="form-group">
                            <label class="form-label fw-bold mb-1" for="ktp_kab_kot_id">
                                {{ __('peserta.item.ktp_kab_kot_id') }}
                                <span class="text-danger">*</span>
                            </label>
                            <select id="ktp_kab_kot_id" name="ktp_kab_kot_id" class="form-control">
                                @php
                                    $selected = $peserta->ktp_kab_kot == null ? null : $peserta->ktp_kab_kot->id;
                                @endphp

                                @if ($selected == null)
                                    <option value="{{ $kota_bandung->id }}">
                                        {{ $kota_bandung->name }}
                                    </option>
                                @else
                                    <option value="{{ $peserta->ktp_kab_kot->id }}">
                                        {{ $peserta->ktp_kab_kot->name }}
                                    </option>
                                @endif
                            </select>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-6">
                        <div class="form-group">
                            <label class="form-label fw-bold mb-1" for="ktp_kecamatan_id">
                                {{ __('peserta.item.ktp_kecamatan_id') }}
                                <span class="text-danger">*</span>
                            </label>
                            <select id="ktp_kecamatan_id" name="ktp_kecamatan_id" class="form-control">
                                <option value="{{ $peserta->ktp_kecamatan ? $peserta->ktp_kecamatan->id : '' }}">
                                    {{ $peserta->ktp_kecamatan ? $peserta->ktp_kecamatan->name : '' }}
                                </option>
                            </select>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-6">
                        <div class="form-group">
                            <label class="form-label fw-bold mb-1" for="ktp_des_kel_id">
                                {{ __('peserta.item.ktp_des_kel_id') }}
                                <span class="text-danger">*</span>
                            </label>
                            <select id="ktp_des_kel_id" name="ktp_des_kel_id" class="form-control">
                                <option value="{{ $peserta->ktp_des_kel ? $peserta->ktp_des_kel->id : '' }}">
                                    {{ $peserta->ktp_des_kel ? $peserta->ktp_des_kel->name : '' }}
                                </option>
                            </select>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-6">
                        <div class="form-group">
                            <label class="form-label fw-bold mb-1" for="ktp_rt">
                                {{ __('peserta.item.ktp_rt') }}
                                <span class="text-danger">*</span>
                            </label>
                            <input type="number" id="ktp_rt" name="ktp_rt" class="form-control"
                                value="{{ $peserta->ktp_rt }}">
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-6">
                        <div class="form-group">
                            <label class="form-label fw-bold mb-1" for="ktp_rw">
                                {{ __('peserta.item.ktp_rw') }}
                                <span class="text-danger">*</span>
                            </label>
                            <input type="number" id="ktp_rw" name="ktp_rw"
                                class="form-control"value="{{ $peserta->ktp_rw }}">
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-6">
                        <div class="form-group">
                            <label class="form-label fw-bold mb-1" for="ktp_alamat_lengkap">
                                {{ __('peserta.item.ktp_alamat_lengkap') }}
                                <span class="text-danger">*</span>
                            </label>
                            <input type="text" id="ktp_alamat_lengkap" name="ktp_alamat_lengkap" class="form-control"
                                placeholder="Contoh: Blok A5, Perumahan ABC" value="{{ $peserta->ktp_alamat_lengkap }}">
                        </div>
                    </div>
                </div>
                <div id="alamat-domisili-container">
                    <hr class="mt-2">
                    <h6 class="text-uppercase text-primary">Alamat Berdasarkan Domisili</h6>
                    <div class="row">
                        <div class="col-lg-3 col-md-6">
                            <div class="form-group">
                                <label class="form-label fw-bold mb-1" for="domisili_provinsi_id">
                                    {{ __('peserta.item.domisili_provinsi_id') }}
                                    <span class="text-danger">*</span>
                                </label>
                                <select id="domisili_provinsi_id" name="domisili_provinsi_id"
                                    class="form-control select2">
                                    @foreach ($provinsis as $provinsi)
                                        @php
                                            $selected = $peserta->domisili_provinsi == null ? $provinsi_id : $peserta->domisili_provinsi->id;
                                        @endphp
                                        <option value="{{ $provinsi->id }}"
                                            {{ $provinsi->id == $selected ? 'selected' : '' }}>
                                            {{ $provinsi->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <div class="col-lg-3 col-md-6">
                            <div class="form-group">
                                <label class="form-label fw-bold mb-1" for="domisili_kab_kot_id">
                                    {{ __('peserta.item.domisili_kab_kot_id') }}
                                    <span class="text-danger">*</span>
                                </label>
                                <select id="domisili_kab_kot_id" name="domisili_kab_kot_id" class="form-control">
                                    @php
                                        $selected = $peserta->domisili_kab_kot == null ? null : $peserta->domisili_kab_kot->id;
                                    @endphp

                                    @if ($selected == null)
                                        <option value="{{ $kota_bandung->id }}">
                                            {{ $kota_bandung->name }}
                                        </option>
                                    @else
                                        <option value="{{ $peserta->domisili_kab_kot->id }}">
                                            {{ $peserta->domisili_kab_kot->name }}
                                        </option>
                                    @endif
                                </select>
                            </div>
                        </div>
                        <div class="col-lg-3 col-md-6">
                            <div class="form-group">
                                <label class="form-label fw-bold mb-1" for="domisili_kecamatan_id">
                                    {{ __('peserta.item.domisili_kecamatan_id') }}
                                    <span class="text-danger">*</span>
                                </label>
                                <select id="domisili_kecamatan_id" name="domisili_kecamatan_id" class="form-control">
                                    <option
                                        value="{{ $peserta->domisili_kecamatan ? $peserta->domisili_kecamatan->id : '' }}">
                                        {{ $peserta->domisili_kecamatan ? $peserta->domisili_kecamatan->name : '' }}
                                    </option>
                                </select>
                            </div>
                        </div>
                        <div class="col-lg-3 col-md-6">
                            <div class="form-group">
                                <label class="form-label fw-bold mb-1" for="domisili_des_kel_id">
                                    {{ __('peserta.item.domisili_des_kel_id') }}
                                    <span class="text-danger">*</span>
                                </label>
                                <select id="domisili_des_kel_id" name="domisili_des_kel_id" class="form-control">
                                    <option
                                        value="{{ $peserta->domisili_des_kel ? $peserta->domisili_des_kel->id : '' }}">
                                        {{ $peserta->domisili_des_kel ? $peserta->domisili_des_kel->name : '' }}
                                    </option>
                                </select>
                            </div>
                        </div>
                        <div class="col-lg-3 col-md-6">
                            <div class="form-group">
                                <label class="form-label fw-bold mb-1" for="domisili_rt">
                                    {{ __('peserta.item.domisili_rt') }}
                                    <span class="text-danger">*</span>
                                </label>
                                <input type="number" id="domisili_rt" name="domisili_rt"
                                    class="form-control"value="{{ $peserta->domisili_rt }}">
                            </div>
                        </div>
                        <div class="col-lg-3 col-md-6">
                            <div class="form-group">
                                <label class="form-label fw-bold mb-1" for="domisili_rw">
                                    {{ __('peserta.item.domisili_rw') }}
                                    <span class="text-danger">*</span>
                                </label>
                                <input type="number" id="domisili_rw" name="domisili_rw"
                                    class="form-control"value="{{ $peserta->domisili_rw }}">
                            </div>
                        </div>
                        <div class="col-lg-3 col-md-6">
                            <div class="form-group">
                                <label class="form-label fw-bold mb-1" for="domisili_alamat_lengkap">
                                    {{ __('peserta.item.domisili_alamat_lengkap') }}
                                    <span class="text-danger">*</span>
                                </label>
                                <input type="text" id="domisili_alamat_lengkap" name="domisili_alamat_lengkap"
                                    class="form-control" placeholder="Contoh: Blok A5, Perumahan ABC"
                                    value="{{ $peserta->domisili_alamat_lengkap }}">
                            </div>
                        </div>
                        <div class="col-lg-3 col-md-6">
                            <div class="form-group">
                                <div class="flex">
                                    <label class="form-label fw-bold mb-1" for="domisili_file">Surat
                                        Domisili</label>
                                    <span class="badge bg-success" id="domisili_file-foto"
                                        onclick="viewImage('{{ $peserta->domisiliFileUrl() }}', 'Surat Domisili')">
                                        Lihat
                                    </span>
                                </div>
                                <input type="hidden" id="domisili_file_old" name="domisili_file_old"
                                    value="{{ $peserta->domisili_file }}" />
                                <input type="file" id="domisili_file" name="domisili_file" class="form-control"
                                    accept="image/*" placeholder="Surat Domisili" />
                            </div>
                        </div>
                    </div>
                </div>

                <hr class="mt-2">
                <h6 class="text-uppercase text-primary">{{ __('peserta.kategori.ba') }}</h6>
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label class="form-label fw-bold mb-1" for="alasan">
                                {{ __('peserta.item.alasan') }}
                                <span class="text-danger">*</span></label>
                            <textarea class="form-control" name="alasan" id="alasan" rows="3">{{ $peserta->alasan }}</textarea>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label class="form-label fw-bold mb-1" for="usaha">
                                {{ __('peserta.item.usaha') }}
                                <span class="text-danger">*</span></label>
                            <div class="form-check">
                                <input class="form-check-input" type="radio" name="usaha" id="usaha-sudah"
                                    {{ $peserta->usaha == 'Sudah' ? 'checked' : '' }} value="Sudah">
                                <label class="form-check-label" for="usaha-sudah">
                                    Sudah
                                </label>
                            </div>
                            <div class="form-check form-check-warning">
                                <input class="form-check-input" type="radio" name="usaha" id="usaha-belum"
                                    {{ $peserta->usaha == 'Belum' ? 'checked' : '' }} value="Belum">
                                <label class="form-check-label" for="usaha-belum">
                                    Belum
                                </label>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label class="form-label fw-bold mb-1" for="kendala_usaha">
                                {{ __('peserta.item.kendala_usaha') }}
                            </label>
                            <textarea class="form-control" name="kendala_usaha" id="kendala_usaha" rows="3">{{ $peserta->kendala_usaha }}</textarea>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label class="form-label fw-bold mb-1" for="sekilas_usaha">
                                {{ __('peserta.item.sekilas_usaha') }}
                            </label>
                            <textarea class="form-control" name="sekilas_usaha" id="sekilas_usaha" rows="3">{{ $peserta->sekilas_usaha }}</textarea>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <div class="flex">
                                <label class="form-label fw-bold mb-1" for="produk">
                                    Jika ada, upload foto produk (Ukuran max file:5MB)
                                </label>
                                <span class="badge bg-success" id="produk-foto"
                                    onclick="viewImage('{{ $peserta->produkFileUrl() }}', 'Foto PRoduk')">
                                    Lihat
                                </span>
                            </div>
                            <input type="hidden" id="produk_old" name="produk_old" value="{{ $peserta->produk }}" />
                            <input type="file" id="produk" name="produk" class="form-control" accept="image/*"
                                placeholder="Produk" />
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label class="form-label fw-bold mb-1" for="pelatihan_dispora_sebelumnya">
                                {{ __('peserta.item.pelatihan_dispora_sebelumnya') }}
                                <span class="text-danger">*</span></label>
                            </label>
                            <input type="text" id="pelatihan_dispora_sebelumnya" name="pelatihan_dispora_sebelumnya"
                                class="form-control" placeholder="Jika belum pernah silahkan isi dengan: belum pernah"
                                value="{{ $peserta->pelatihan_dispora_sebelumnya }}" />
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label class="form-label fw-bold mb-1" for="pelatihan_lainnya">
                                {{ __('peserta.item.pelatihan_lainnya') }}
                                <span class="text-danger">*</span></label>
                            </label>
                            <input type="text" id="pelatihan_lainnya" name="pelatihan_lainnya" class="form-control"
                                placeholder="Jika belum pernah silahkan isi dengan: belum pernah"
                                value="{{ $peserta->pelatihan_lainnya }}" />
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label class="form-label fw-bold mb-1" for="komunitas">
                                {{ __('peserta.item.komunitas') }}
                            </label>
                            <input type="text" id="komunitas" name="komunitas" class="form-control"
                                placeholder="boleh dikosongkan jika tidak tergabung dengan komunitas tertentu"
                                value="{{ $peserta->komunitas }}" />
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label class="form-label fw-bold mb-1" for="ig_komunitas">
                                {{ __('peserta.item.ig_komunitas') }}
                            </label>
                            <input type="text" id="ig_komunitas" name="ig_komunitas" class="form-control"
                                placeholder="boleh dikosongkan jika tidak tergabung dengan komunitas tertentu"
                                value="{{ $peserta->ig_komunitas }}" />
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label class="form-label fw-bold mb-1" for="profil_komunitas">
                                {{ __('peserta.item.profil_komunitas') }}
                            </label>
                            <input type="text" id="profil_komunitas" name="profil_komunitas" class="form-control"
                                placeholder="boleh dikosongkan jika tidak tergabung dengan komunitas tertentu"
                                value="{{ $peserta->profil_komunitas }}" />
                        </div>
                    </div>
                </div>

                <hr class="mt-2">
                <h6 class="text-uppercase text-primary">{{ __('peserta.kategori.sa') }}</h6>
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label class="form-label fw-bold mb-1" for="tentang_diri">
                                {{ __('peserta.item.tentang_diri') }}
                                <span class="text-danger">*</span></label>
                            <textarea class="form-control" name="tentang_diri" id="tentang_diri" rows="3">{{ $peserta->tentang_diri }}</textarea>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label class="form-label fw-bold mb-1" for="plus_minus_diri">
                                {{ __('peserta.item.plus_minus_diri') }}
                                <span class="text-danger">*</span></label>
                            <textarea class="form-control" name="plus_minus_diri" id="plus_minus_diri" rows="3">{{ $peserta->plus_minus_diri }}</textarea>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label class="form-label fw-bold mb-1" for="prestasi_diri">
                                {{ __('peserta.item.prestasi_diri') }}
                                <span class="text-danger">*</span></label>
                            <textarea class="form-control" name="prestasi_diri" id="prestasi_diri" rows="3">{{ $peserta->prestasi_diri }}</textarea>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label class="form-label fw-bold mb-1" for="kegagalan">
                                {{ __('peserta.item.kegagalan') }}
                                <span class="text-danger">*</span></label>
                            <textarea class="form-control" name="kegagalan" id="kegagalan" rows="3">{{ $peserta->kegagalan }}</textarea>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label class="form-label fw-bold mb-1" for="impian">
                                {{ __('peserta.item.impian') }}
                                <span class="text-danger">*</span></label>
                            <textarea class="form-control" name="impian" id="impian" rows="3">{{ $peserta->impian }}</textarea>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label class="form-label fw-bold mb-1" for="wawasan_latsar">
                                {{ __('peserta.item.wawasan_latsar') }}
                                <span class="text-danger">*</span></label>
                            <textarea class="form-control" name="wawasan_latsar" id="wawasan_latsar" rows="3">{{ $peserta->wawasan_latsar }}</textarea>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label class="form-label fw-bold mb-1" for="komitmen">
                                {{ __('peserta.item.komitmen') }}
                                <span class="text-danger">*</span></label>
                            <div class="form-check">
                                <input class="form-check-input" type="radio" name="komitmen" id="komitmen-bersedia"
                                    value="Bersedia" {{ $peserta->komitmen == 'Bersedia' ? 'checked' : '' }}>
                                <label class="form-check-label" for="komitmen-bersedia">
                                    Bersedia
                                </label>
                            </div>
                            <div class="form-check form-check-danger">
                                <input class="form-check-input" type="radio" name="komitmen" id="komitmen-tidak"
                                    value="Tidak" {{ $peserta->komitmen == 'Tidak' ? 'checked' : '' }}>
                                <label class="form-check-label" for="komitmen-tidak">
                                    Tidak
                                </label>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="form-label fw-bold mb-1" for="anak_ke_berapa">
                                        {{ __('peserta.item.anak_ke_berapa') }}
                                        <span class="text-danger">*</span>
                                    </label>
                                    <input type="number" id="anak_ke_berapa" name="anak_ke_berapa" class="form-control"
                                        placeholder="Anak Ke" value="{{ $peserta->anak_ke_berapa }}" min="1" />
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="form-label fw-bold mb-1" for="anak_ke_berapa_dari">
                                        {{ __('peserta.item.anak_ke_berapa_dari') }}
                                        <span class="text-danger">*</span>
                                    </label>
                                    <input type="number" id="anak_ke_berapa_dari" name="anak_ke_berapa_dari"
                                        class="form-control" placeholder="Dari berapa anak"
                                        value="{{ $peserta->anak_ke_berapa_dari }}" min="1" />
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label class="form-label fw-bold mb-1" for="harapan">
                                {{ __('peserta.item.harapan') }}
                                <span class="text-danger">*</span></label>
                            <textarea class="form-control" name="harapan" id="harapan" rows="3">{{ $peserta->harapan }}</textarea>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label class="form-label fw-bold mb-1" for="pengertian_pengusaha">
                                {{ __('peserta.item.pengertian_pengusaha') }}
                                <span class="text-danger">*</span></label>
                            <textarea class="form-control" name="pengertian_pengusaha" id="pengertian_pengusaha" rows="3">{{ $peserta->pengertian_pengusaha }}</textarea>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label class="form-label fw-bold mb-1" for="satusatunya">
                                {{ __('peserta.item.satusatunya') }}
                                <span class="text-danger">*</span></label>
                            <textarea class="form-control" name="satusatunya" id="satusatunya" rows="3">{{ $peserta->satusatunya }}</textarea>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label class="form-label fw-bold mb-1" for="cocok_pengusaha">
                                {{ __('peserta.item.cocok_pengusaha') }}
                                <span class="text-danger">*</span></label>
                            <textarea class="form-control" name="cocok_pengusaha" id="cocok_pengusaha" rows="3">{{ $peserta->cocok_pengusaha }}</textarea>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label class="form-label fw-bold mb-1" for="jika_tidak_jadi_pengusaha">
                                {{ __('peserta.item.jika_tidak_jadi_pengusaha') }}
                                <span class="text-danger">*</span></label>
                            <textarea class="form-control" name="jika_tidak_jadi_pengusaha" id="jika_tidak_jadi_pengusaha" rows="3">{{ $peserta->jika_tidak_jadi_pengusaha }}</textarea>
                        </div>
                    </div>
                    <div class="col-12">
                        <div class="form-group">
                            <label class="form-label fw-bold mb-1" for="bidang">
                                {{ __('peserta.item.bidang') }}
                                <span class="text-danger">*</span></label>
                            <div class="d-md-flex align-items-center gap-3">
                                @php
                                    $peserta_bidang = explode(', ', $peserta->bidang);
                                @endphp
                                @foreach ($bidangs as $bidang)
                                    <div class="form-check form-check">
                                        <input class="form-check-input" type="checkbox" name="bidang[]"
                                            value="{{ $bidang }}" id="bidang-{{ $bidang }}"
                                            {{ in_array($bidang, $peserta_bidang) ? 'checked' : '' }}>
                                        <label class="form-check-label" for="bidang-{{ $bidang }}">
                                            {{ $bidang }}
                                        </label>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                    <div class="col-12">
                        <div class="form-group">
                            <label class="form-label fw-bold mb-1" for="bidang_spesifik">
                                {{ __('peserta.item.bidang_spesifik') }}
                                <span class="text-danger">*</span></label>
                            <div class="d-md-flex align-items-center gap-3">
                                @php
                                    $peserta_bidang_spesifik = explode(', ', $peserta->bidang_spesifik);
                                @endphp
                                @foreach ($bidang_spesifik as $bidang)
                                    <div class="form-check form-check">
                                        <input class="form-check-input" type="checkbox" name="bidang_spesifik[]"
                                            value="{{ $bidang }}" id="bidang_spesifik-{{ $bidang }}"
                                            {{ in_array($bidang, $peserta_bidang_spesifik) ? 'checked' : '' }}>
                                        <label class="form-check-label" for="bidang_spesifik-{{ $bidang }}">
                                            {{ $bidang }}
                                        </label>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                    <div class="col-12">
                        <div class="form-group">
                            <label class="form-label fw-bold mb-1" for="pekerjaan_saat_ini">
                                {{ __('peserta.item.pekerjaan_saat_ini') }}
                                <span class="text-danger">*</span>
                            </label>
                            <input type="text" id="pekerjaan_saat_ini" name="pekerjaan_saat_ini" class="form-control"
                                value="{{ $peserta->pekerjaan_saat_ini }}">
                        </div>
                    </div>
                </div>

                <hr class="mt-2">
                <h6 class="text-uppercase text-primary">Kontak</h6>
                <div class="row">
                    <div class="col-lg-xl-2 col-lg-3 col-md-4 col-sm-6">
                        <div class="form-group">
                            <label class="form-label fw-bold mb-1" for="email">
                                Email
                                <span class="text-danger">*</span>
                            </label>
                            <input type="email" id="email" name="email" class="form-control"
                                value="{{ $peserta->email }}" required>
                        </div>
                    </div>
                    <div class="col-lg-xl-2 col-lg-3 col-md-4 col-sm-6">
                        <div class="form-group">
                            <label class="form-label fw-bold mb-1" for="no_whatsapp">
                                {{ __('peserta.item.no_whatsapp') }}
                                <span class="text-danger">*</span>
                            </label>
                            <div class="input-group mb-3">
                                <span class="input-group-text" id="label-no_whatsapp">+62</span>
                                <input type="number" name="no_whatsapp" id="no_whatsapp" class="form-control"
                                    class="form-control" placeholder="No Whatsapp" aria-label="No Whatsapp"
                                    aria-describedby="label-no_whatsapp" value="{{ $peserta->no_whatsapp }}" required>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-xl-2 col-lg-3 col-md-4 col-sm-6">
                        <div class="form-group">
                            <label class="form-label fw-bold mb-1" for="instagram">
                                {{ __('peserta.item.instagram') }}
                            </label>
                            <div class="input-group mb-3">
                                <span class="input-group-text" id="label-instagram">@</span>
                                <input type="text" name="instagram" id="instagram" class="form-control"
                                    class="form-control" placeholder="Username Instagram" aria-label="Username Instagram"
                                    aria-describedby="label-instagram" value="{{ $peserta->instagram }}">
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-xl-2 col-lg-3 col-md-4 col-sm-6">
                        <div class="form-group">
                            <label class="form-label fw-bold mb-1" for="twitter">
                                {{ __('peserta.item.twitter') }}
                            </label>
                            <input type="text" id="twitter" name="twitter"
                                class="form-control"value="{{ $peserta->twitter }}">
                        </div>
                    </div>
                    <div class="col-lg-xl-2 col-lg-3 col-md-4 col-sm-6">
                        <div class="form-group">
                            <label class="form-label fw-bold mb-1" for="facebook">
                                {{ __('peserta.item.facebook') }}
                            </label>
                            <input type="text" id="facebook" name="facebook"
                                class="form-control"value="{{ $peserta->facebook }}">
                        </div>
                    </div>
                </div>


                <hr class="mt-2">
                <h6 class="text-uppercase text-primary">Lainnya</h6>
                <div class="row">
                    <div class="col-lg-xl-2 col-lg-3 col-md-4 col-sm-6">
                        <div class="form-group">
                            <label class="form-label fw-bold mb-1" for="nib">
                                Nomor Induk Berusaha
                                <span class="text-danger">*</span>
                            </label>
                            <input type="number" id="nib" name="nib" class="form-control"
                                value="{{ $peserta->nib }}">
                        </div>
                    </div>
                    <div class="col-lg-xl-2 col-lg-3 col-md-4 col-sm-6">
                        <div class="form-group">
                            <div class="flex">
                                <label class="form-label fw-bold mb-1" for="compro">Company Profile</label>
                                @if ($peserta->compro)
                                    <a class="badge bg-success" href="{{ $peserta->comproUrl() }}">Download</a>
                                @endif
                            </div>
                            <input type="hidden" id="compro_old" name="compro_old" value="{{ $peserta->compro }}" />
                            <input type="file" id="compro" name="compro" class="form-control"
                                placeholder="Company Profile" />
                        </div>
                    </div>
                    <div class="col-lg-xl-2 col-lg-3 col-md-4 col-sm-6">
                        <div class="form-group">
                            <div class="flex">
                                <label class="form-label fw-bold mb-1" for="tahapan_daftar">
                                    Tahapan Pendaftaran
                                </label>
                            </div>
                            <select id="tahapan_daftar" name="tahapan_daftar" class="form-control">
                                <option value="" {{ $peserta->tahapan_daftar == null ? 'selected' : '' }}>
                                    Selesai
                                </option>
                                <option value="1" {{ $peserta->tahapan_daftar == 1 ? 'selected' : '' }}>
                                    Verifikasi Email
                                </option>
                                <option value="2" {{ $peserta->tahapan_daftar == 2 ? 'selected' : '' }}>
                                    Update Biodata
                                </option>
                                <option value="3" {{ $peserta->tahapan_daftar == 3 ? 'selected' : '' }}>
                                    Daftar Pelatihan Dasar
                                </option>
                            </select>
                        </div>
                    </div>
                    <div class="col-lg-xl-2 col-lg-3 col-md-4 col-sm-6">
                        <div class="form-group">
                            <div class="flex">
                                <label class="form-label fw-bold mb-1" for="kurasi_pernah_lulus">
                                    Pernah Lulus Kurasi
                                </label>
                            </div>
                            <select id="kurasi_pernah_lulus" name="kurasi_pernah_lulus" class="form-control"
                                onchange="refreshPenahLulusKurasi()">
                                <option value="0" {{ $peserta->kurasi_pernah_lulus == 0 ? 'selected' : '' }}>
                                    Belum
                                </option>
                                <option value="1" {{ $peserta->kurasi_pernah_lulus == 1 ? 'selected' : '' }}>
                                    Sudah
                                </option>
                            </select>
                        </div>
                    </div>
                    <div class="col-lg-xl-2 col-lg-3 col-md-4 col-sm-6">
                        <div class="form-group">
                            <label class="form-label fw-bold mb-1" for="kurasi_latsar">
                                Pernah Lulus Kurasi Latsar
                                <span class="text-danger">*</span>
                            </label>
                            <input type="text" id="kurasi_latsar" name="kurasi_latsar" class="form-control"
                                value="{{ $peserta->kurasi_latsar }}">
                        </div>
                    </div>
                    <div class="col-lg-xl-2 col-lg-3 col-md-4 col-sm-6">
                        <div class="form-group">
                            <label class="form-label fw-bold mb-1" for="kurasi_angkatan">
                                Pernah Lulus Kurasi Angkatan
                                <span class="text-danger">*</span>
                            </label>
                            <input type="number" id="kurasi_angkatan" name="kurasi_angkatan" class="form-control"
                                value="{{ $peserta->kurasi_angkatan }}">
                        </div>
                    </div>
                </div>

                <div class="col-12 mt-4">
                    <div class="d-flex align-items-center gap-3">
                        <button class="btn btn-success px-4" type="submit" id="btn-submit">
                            Submit
                        </button>
                    </div>
                </div>
            </form>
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
    <script src="{{ asset_admin('plugins/loading/loadingoverlay.min.js', name: 'sash') }}"></script>
    <script src="{{ asset_admin('plugins/sweet-alert/sweetalert2.all.js', name: 'sash') }}"></script>
    <script src="{{ asset_admin('plugins/select2/js/select2.min.js') }}"></script>
    <script src="{{ asset_admin('plugins/select2/js/select2-custom.js') }}"></script>
    @php $resource = resource_loader(blade_path: $view, params:['kab_kot_id' => $kab_kot_id, 'isTambah' => $isTambah ? 'true' : 'false'] ); @endphp
    <script src="{{ $resource }}"></script>
@endsection
