<section class="section-60 methodology-container">
    <div class="container">

        <h2 class="h4-title mb-4 text-center wow fadeInLeft">{{ $setting->title }}</h2>
        <div class="row justify-content-center">
            @foreach ($methodologies as $k => $methodology)
                <div class="col-lg-3 col-md-6">
                    <div class="methodology card shadow-lg service-card service-{{ ($k + 1) % 2 == 0 ? 1 : 0 }} wow fadeInRight"
                        data-wow-delay="{{ ($k + 1) / 10 }}s">
                        <div class="card-body">
                            <div class="service-card-header methodology-product-card">
                                <h4>{{ $methodology->nama }}</h4>
                            </div>
                            <ul class="text-center">
                                @foreach ($methodology->items as $item)
                                    <li>{{ $item->nama }}</li>
                                @endforeach
                            </ul>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>
