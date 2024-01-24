<section class="services-section" id="services">
    <div class="bg bg-pattern-15"></div>
    <div class="auto-container">
        <div class="sec-title">
            <div class="row">
                <div class="col-lg-6 col-md-6">
                    <h2 class="words-rotate-in text-split">{!! newLineHtml($setting->title) !!}</h2>
                </div>
                <div class="col-lg-6 col-md-6 d-flex justify-content-end wow fadeInRight" data-wow-delay="600ms">
                    <div class="text">{!! newLineHtml($setting->sub_title) !!}</div>
                </div>
            </div>
        </div>
        <div class="row">
            @foreach ($services as $service)
                <div class="service-block col-xl-3 col-lg-4 col-md-6 col-sm-12 wow fadeInUp">
                    <div class="inner-box">
                        <figure class="image">
                            <img class="lazy" data-src="{{ asset('assets/service-2.jpg') }}"
                                alt="Service Background">
                        </figure>
                        <div class="content">
                            <div class="inner">
                                <i class="icon flaticon-ux-design"></i>
                                <h4 class="title"><a href="javascript:void(0)">{!! newLineHtml($service->title) !!}</a></h4>
                                <div class="text">{!! newLineHtml($service->description) !!}</div>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>
