<section class="about-section" id="aobut-us">
    <div class="bg bg-pattern-13"></div>
    <div class="auto-container">
        <div class="row">
            <div class="content-column col-lg-6 col-md-12 col-sm-12 order-2">
                <div class="sec-title">
                    <h2 class="letters-slide-up text-split">{!! newLineHtml($setting->title) !!}</h2>
                    <h6 class="title wow fadeInRight" data-wow-delay="600ms">
                        {!! newLineHtml($setting->description) !!}
                    </h6>
                    <span class="icon icon-arrow-down-2"></span>
                    <span class="icon-star2"></span>
                </div>
            </div>

            {{-- Image Column --}}
            <div class="image-column col-lg-6 col-md-12 col-sm-12">
                <div class="inner-column wow fadeInLeft">
                    <figure class="image overlay-anim wow fadeInUp"><img class="lazy"
                            data-src="{{ $setting->foto_link }}" alt="About Us">
                    </figure>
                    <figure class="image-2 wow zoom-in">
                        <img class="lazy" data-src="{{ asset('logo.png') }}" alt="Logo">
                    </figure>
                </div>
            </div>
        </div>
    </div>
</section>
