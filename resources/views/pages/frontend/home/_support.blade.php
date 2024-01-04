<section class="section-60">
    <div class="container">
        <h2 class="h3-title text-center px-lg-5 px-3 px-sm-4 wow fadeInUp" data-wow-duration="1s" data-wow-delay="0s">
            {{ $setting->title }}
        </h2>

        <!-- support items -->
        <div class="row support-item-container px-3 px-md-0">
            <!-- support item -->
            @foreach ($supports as $k => $support)
                <div class="col-lg-3 col-md-6 wow fadeInRight" data-wow-delay="{{ ($k + 1) / 10 }}s">
                    <h3 class="text-center support-item-title">{{ $support->nama }}</h3>
                    <ul class="support-item-lists">
                        @foreach ($support->items as $item)
                            <li>{{ $item->nama }}</li>
                        @endforeach
                    </ul>
                </div>
            @endforeach
        </div>
        <p class="text-end support-text-end wow fadeInUp">
            {{ $setting->sub_title }}
        </p>
    </div>
</section>
