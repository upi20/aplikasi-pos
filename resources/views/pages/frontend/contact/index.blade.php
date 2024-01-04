@extends('layouts.frontend.bootstrap5.master')

@section('content')
    <section class="container mt-175">
        <h1 class="product-hero-title wow fadeInLeft">{!! setting_get('setting.contact.message.title') !!}</h1>
        <h2 class="h6-title text-center wow fadeInDown">{!! setting_get('setting.contact.message.sub_title') !!}</h2>
    </section>

    <section class="section-60 container">
        <div class="container">
            <div class="row">
                <div class="mx-auto col-lg-8 wow fadeInDown">
                    <form id="message_form">
                        <div class="form-group mt-2">
                            <input type="text" name="nama" id="nama"
                                placeholder="{{ setting_get('setting.contact.message.name_placeholder') }}" required>
                        </div>
                        <div class="form-group mt-2">
                            <input name="email" type="email"
                                placeholder="{{ setting_get('setting.contact.message.email_placeholder') }}" required>
                        </div>
                        <div class="form-group mt-2">
                            <textarea name="message" id="message" rows="7"
                                placeholder="{{ setting_get('setting.contact.message.message_placeholder') }}"required></textarea>
                        </div>
                        <button type="submit" class="btn btn-outline-primary w-100">
                            {{ setting_get('setting.contact.message.button_text') }}
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </section>

    <section class="section-60 container">
        <div class="container">
            <iframe class="maps" src="{{ setting_get('setting.contact.message.map_url') }}" height="450" width="600"
                style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
        </div>
    </section>
@endsection

@section('javascript')
    <script src="{{ asset_admin('plugins/sweet-alert/sweetalert2.all.js', name: 'sash') }}"></script>
    <script src="{{ resource_loader('pages/frontend/contact.js') }}"></script>
@endsection
