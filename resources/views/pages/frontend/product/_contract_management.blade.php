{{-- for single --}}
@php
    $single = $contract_management['single'];
    $deskripsi = $contract_management['deskripsi'];
    $jml = count($single);
    $looper = [];
    $max = 5;
    if ($jml <= 6) {
        $looper = [[0, 2], [3, 5]];
    } else {
        $loop = ceil($jml / $max);
        $start = 0;
        for ($i = 1; $i <= $loop; $i++) {
            $end = $max * $i - 1;
            $looper[] = [$start, $end];
            $start = $end + 1;
        }
    }
@endphp
<section class="section-60 bg-3-auto">
    <div class="container">
        <h2 class="h4-title mb-4 wow fadeInLeft">{{ $setting->title }}</h2>
        <h3 class="h6-title">{!! $setting->sub_title !!}</h3>

        <div class="row mt-3">
            @foreach ($deskripsi as $v)
                <div class="col-lg-3 mt-1">
                    <h4 class="h6-title wow fadeInRight">{{ $v->nama }}</h4>
                    <p class="paragraf-1 thin wow fadeInDown" data-wow-delay="0.1s">
                        {{ $v->deskripsi }}
                    </p>
                </div>
            @endforeach

            @foreach ($looper as $l)
                <div class="col-lg-3 mt-2">
                    @for ($i = $l[0]; $i <= $l[1]; $i++)
                        @if (isset($single[$i]))
                            <h4 class="h6-title wow fadeInRight">{{ $single[$i]->nama }}</h4>
                        @endif
                    @endfor
                </div>
            @endforeach
        </div>
    </div>
</section>
