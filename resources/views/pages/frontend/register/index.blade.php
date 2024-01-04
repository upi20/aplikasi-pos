@extends('layouts.frontend.bootstrap5.master')
@section('content')
    <!-- hero -->
    <section class="container mt-175">
        <h1 class="product-hero-title wow fadeInLeft">{!! $setting->title !!}</h1>
    </section>

    <section class="container product-description-container wow fadeInUp">
        <div class="item">
            <div class="desc">
                {!! $setting->html !!}
            </div>
        </div>
        <div class="gap-32"></div>
    </section>
@endsection
