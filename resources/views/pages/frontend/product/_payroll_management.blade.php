<!-- payrol management -->
<section class="section-60 bg-3-auto">
    <div class="container">
        <h2 class="h4-title mb-4 wow fadeInLeft">{{ $setting->title }}</h2>
        <h3 class="h6-title">{!! $setting->sub_title !!}</h3>

        <div class="row mt-lg-5">
            @foreach ($payroll_management as $v)
                <div class="col-md-6 wow fadeInRight">
                    <h4 class="h6-title text-center">{{ $v->nama }}</h4>
                    <h5 class="h6-title text-white">
                        {!! $v->deskripsi !!}
                    </h5>
                </div>
            @endforeach
        </div>
    </div>
</section>
