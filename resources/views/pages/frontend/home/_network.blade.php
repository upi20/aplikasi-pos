<section class="section-60 bg-1">
    <div class="container">
        <h2 class="h2-network h4-title text-white text-center px-lg-5 px-3 px-sm-4 wow fadeInUp">
            {{ $title }}
        </h2>
        <h3 class="network-title text-center mt-32 wow fadeInLeft">{{ $sub_title }}</h3>
        <h4 class="network-title-sub text-center wow fadeInRight">{{ $invite }}</h4>
    </div>
    <img class="lazy network-img wow fadeInDown" data-src="{{ $foto_link }}" alt="{{ $title }}">
    <div class="container">
        <div class="wow fadeInLeft">
            <h5 class="network-title">{{ $paragraf1 }}</h5>
            <span class="network-title-sub">
                {{ $sub_paragraf1 }}
            </span>
        </div>
        <div class="text-end mt-3 wow fadeInRight">
            <h5 class="network-title">{{ $paragraf2 }}</h5>
            <span class="network-title-sub">
                {{ $sub_paragraf2 }}
            </span>
        </div>
    </div>
</section>
