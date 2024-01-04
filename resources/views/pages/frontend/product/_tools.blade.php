<section class="section-60">
    <div class="container service-container">

        <h2 class="h4-title mb-4 text-center wow fadeInLeft">{{ $setting->title }}</h2>
        <div class="row justify-content-center">
            @foreach ($tools as $k => $tool)
                <div class="col-lg-3 col-md-6">
                    <div class="tool card service-card service-{{ ($k + 1) % 2 == 0 ? 1 : 0 }} wow fadeInRight"
                        data-wow-delay="{{ ($k + 1) / 10 }}s">
                        <div class="card-body">
                            <div class="service-card-header tool-product-card">
                                <h4>{{ $tool->nama }}</h4>
                            </div>
                            <ul class="text-center">
                                @foreach ($tool->items as $item)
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
