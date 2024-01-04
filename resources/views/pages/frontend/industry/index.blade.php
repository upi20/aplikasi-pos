@extends('layouts.frontend.bootstrap5.master')
@section('content')
    <!-- hero -->
    <section class="container mt-175">
        <h1 class="product-hero-title wow fadeInLeft">{{ $setting->title }}</h1>
    </section>


    <!-- industries -->
    <section class="container industry-container">
        <div class="industries">
            <!-- item -->
            @foreach ($industries as $industry)
                <div class="item d-md-flex flex-row wow fadeInRight">
                    <img class="lazy" data-src="{{ $industry->fotoUrl() }}" alt="{{ $industry->nama }}">
                    <div>
                        <h3 class="item-title">{{ $industry->nama }}</h3>
                        {!! $industry->deskripsi !!}
                    </div>
                </div>
            @endforeach
        </div>
    </section>
@endsection
