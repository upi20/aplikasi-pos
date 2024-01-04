<section class="hero-container d-lg-flex align-items-center" id="hero-container">
    <div class="container-md">
        <div class="hero-text">
            <h1 class="hero-title wow fadeInLeft" data-wow-duration="1s" data-wow-delay="0s">
                {{ $title }}
            </h1>
            <h2 class="hero-sub-title wow fadeInUp" data-wow-duration="1s" data-wow-delay="0s">
                {{ $sub_title }}
            </h2>
        </div>
    </div>
    <img data-src="{{ $foto_link }}" alt="hero-image" class="hero-image lazy wow fadeInRight"
        data-wow-duration="0.5s" data-wow-delay="0s">
</section>
