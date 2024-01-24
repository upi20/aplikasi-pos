<section class="banner-section" id="home">
    <div class="bg bg-pattern-1"></div>

    <div class="auto-container custom">
        <div class="content-box">
            <h1 class="title-anim">
                <span class="line-1">{!!newLineHtml($setting->title)!!}</span>
            </h1>
            <h2 class="hero-sub-title wow fadeInLeft" data-wow-delay="1500ms">{!!newLineHtml($setting->sub_title)!!}</h2>
            <span class="sub-title wow fadeInUp text-warning" data-wow-delay="1500ms" id="sub-title">
                {!!newLineHtml($setting->description)!!}
            </span>
        </div>
        <div class="image-box custom">
            <figure class="image-banner-figure image wow fadeIn" data-wow-delay="600ms">
                {{-- sm --}}
                <img class="image-banner d-block d-md-none" src="{{ $setting->foto_link_sm }}" alt="Hero Small">
                {{-- md --}}
                <img class="image-banner d-none d-md-block d-lg-none" src="{{ $setting->foto_link_md }}" alt="Hero Medium">
                {{-- lg --}}
                <img class="image-banner d-none d-md-none d-lg-block d-xl-none" src="{{ $setting->foto_link_lg }}" alt="Hero Large">
                {{-- xl --}}
                <img class="image-banner d-none d-md-none d-lg-none d-xl-block d-xxl-none" src="{{ $setting->foto_link_xl }}" alt="Hero Extra large">
                {{-- xxl --}}
                <img class="image-banner d-none d-md-none d-lg-none d-xl-none d-xxl-block" src="{{ $setting->foto_link_xxl }}" alt="Hero Extra extra large">
            </figure>
        </div>
    </div>
</section>