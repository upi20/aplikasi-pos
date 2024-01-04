<section class="section-60 service-section">
    <div class="container service-container">
        <div class="h1-title text-center wow fadeInDown">
            <h2 class="h2-title">{!! $setting->title !!}</h2>
        </div>
        <h6 class="h6-title text-center wow fadeInDown" data-wow-delay="0.2s">
            {!! $setting->sub_title !!}
        </h6>
        <div class="row justify-content-center">
            @foreach ($services as $k => $service)
                <div class="col-lg-3 col-md-6">
                    <div class="card service-card service-{{ ($k + 1) % 2 == 0 ? 1 : 0 }} wow fadeInRight shadow-lg"
                        data-wow-delay="{{ ($k + 1) / 10 }}s">
                        <div class="card-body">
                            <div class="service-card-header">
                                <h4>{{ $service->nama }}</h4>
                            </div>
                            <div class="service-card-desc">
                                <p>{{ $service->deskripsi }}</p>
                            </div>
                            <ul>
                                @foreach ($service->items as $item)
                                    <li>{{ $item->nama }}</li>
                                @endforeach
                            </ul>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        <div class="service-desc">
            <div class="row">
                <div class="col-md-5 wow fadeInRight" data-wow-delay="0.2s">
                    {!! $setting->footer !!}
                </div>
            </div>
        </div>
    </div>
</section>
