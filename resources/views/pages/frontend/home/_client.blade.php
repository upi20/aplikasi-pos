<section class="section-60 container text-center text-md-start">
    <h2 class="h2-title text-white wow fadeInLeft">{{ $setting->title }}</h2>
    <h3 class="h6-title text-white wow fadeInLeft">
        {{ $setting->sub_title }}
    </h3>

    <div class="client-list owl-carousel owl-theme wow fadeInRight" id="client">
        @foreach ($clients as $client)
            <div class="item">
                <div class="card wow fadeInRight" data-wow-delay="0.1s">
                    <div class="card-body">
                        <img class="owl-lazy" data-src="{{ $client->fotoUrl() }}" alt="{{ $client->nama }}">
                    </div>
                </div>
            </div>
        @endforeach
    </div>
</section>
