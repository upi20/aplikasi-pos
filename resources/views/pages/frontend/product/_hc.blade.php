<!-- headcounter -->
<section class="section-60 container">
    <h2 class="h4-title text-center wow fadeInLeft">{{ $setting->title }}</h2>
    <h3 class="h6-title text-center thin w-720 mx-auto mb-32 wow fadeInDown">{!! $setting->sub_title !!}</h3>

    <div class="row  justify-content-center">
        @foreach ($hc as $k => $h)
            <div class="col-lg-3 col-md-6">
                <div class="hc card service-card service-{{ ($k + 1) % 2 == 0 ? 1 : 0 }} wow fadeInRight"
                    data-wow-delay="{{ ($k + 1) / 10 }}s">
                    <div class="card-body">
                        <div class="hc-head">
                            <div class="service-card-header hc-product-card">
                                <h4 class="h6-title text-center">{{ $h->nama }}</h4>
                            </div>
                            <p class="text-center"> {{ $h->deskripsi }} </p>
                        </div>
                        <hr>
                        <ul class="text-center">
                            @foreach ($h->items as $item)
                                <li>{{ $item->nama }}</li>
                            @endforeach
                        </ul>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
</section>
