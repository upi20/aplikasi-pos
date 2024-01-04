<section class="container solution-container">
    <h2 class="wow fadeInLeft">{{ $setting->title }}</h2>
    <h3 class="desc wow fadeInDown" data-wow-delay="0.2s">
        {!! $setting->title !!}
    </h3>

    <div class="gap-32"></div>

    <ul class="p-0 m-0 solution-table">
        @foreach ($solutions as $solution)
            <li class="wow fadeInRight" data-wow-delay="0.1s">
                <h3 class="title">{{ $solution->nama }}</h3>
                <div class="row">
                    <div class="col-lg-6">
                        <span class="desc">
                            {{ $solution->deskripsi }}
                        </span>
                    </div>
                    <div class="col-lg-6">
                        @foreach ($solution->items as $item)
                            <span class="badge bg-secondary rounded-full">{{ $item->nama }}</span>
                        @endforeach
                    </div>
                </div>
            </li>
        @endforeach
    </ul>
</section>
