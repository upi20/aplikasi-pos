<section class="section-60 testimonial-section">
    <div class="container">
        <h2 class="h2-title wow fadeInLeft text-center text-md-start">{{ $setting->title }}</h2>
        <h3 class="h6-title wow fadeInLeft text-center text-md-start" data-wow-delay="0.1s">
            {{ $setting->sub_title }}
        </h3>

        <div class="gap-32"></div>
        <div class="owl-carousel owl-theme wow fadeInRight" id="testimonial">
            @foreach ($testimonials as $testimoni)
                <div class="item">
                    <div class="card testimonial">
                        <div class="card-body d-lg-flex">
                            <img class="owl-lazy" data-src="{{ $testimoni->fotoUrl() }}" alt="Mike">
                            <div class="ps-lg-4 mt-3 mt-lg-0">
                                <h2>{{ $testimoni->nama }}</h2>
                                <h3>{{ $testimoni->jabatan }}</h3>
                                <p>{{ $testimoni->testimoni }}</p>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>
