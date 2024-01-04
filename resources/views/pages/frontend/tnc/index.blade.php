@extends('layouts.frontend.bootstrap5.master')
@section('content')
    <!-- hero -->
    <section class="container mt-175">
        <h1 class="product-hero-title wow fadeInLeft">{!! $setting->title !!}</h1>
    </section>

    <section class="section-60 container">
        <div class="container">
            <div class="row">
                <div class="col-lg-8 wow fadeInDown mx-auto">
                    <div class="card article-item-card">
                        <div class="card-body">
                            <div class="blog-content">
                                {!! $setting->html !!}
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
