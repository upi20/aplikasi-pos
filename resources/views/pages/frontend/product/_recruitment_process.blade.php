<section class="section-60 recruitment-process" data-wow-delay="0.4s">
    <div class="container">
        <div class="wow fadeInUp">
            <h2 class="h4-title mb-3">{{ $setting->title }}</h2>
        </div>

        <div class="items">
            @foreach ($recruitment_processs as $item)
                <div class="item wow fadeInUp">
                    <h2 class="h5-title mt-32">{{ $item->nama }}</h2>
                    <div class="h6-title">{!! $item->deskripsi !!}</div>
                </div>
            @endforeach
        </div>
    </div>
</section>
