<section class="section-60 journey-section">
    <div class="container">
        <h2 class="h2-title text-center wow fadeInDown">{{ $setting->title }}</h2>
        <h3 class="paragraf-1 text-center wow fadeInDown" data-wow-delay="0.1s">
            {{ $setting->sub_title }}
        </h3>

        <div class="journey-list paragraf-1">
            @foreach ($journeys as $k => $journey)
                <div class="wow {{ ($k + 1) % 2 == 0 ? 'fadeInRight' : 'fadeInLeft' }}">
                    <ul>
                        @foreach ($journey->items as $item)
                            <li>{{ $item->nama }}</li>
                        @endforeach
                    </ul>
                </div>
            @endforeach
        </div>
    </div>
</section>
