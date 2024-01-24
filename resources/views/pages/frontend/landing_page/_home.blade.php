<section class="banner-section" id="home">
  <div class="bg bg-pattern-1"></div>

  <div class="auto-container custom">
      <div class="content-box">
          <h1 class="title-anim">
              <span class="line-1">Silhouette<span class="text-danger">X</span></span>
          </h1>
          <h2 class="hero-sub-title wow fadeInLeft" data-wow-delay="1500ms">EVENT ORGANIZER</h2>
          <span class="sub-title wow fadeInUp text-warning" data-wow-delay="1500ms" id="sub-title">Bringing
              Your Ideas to Life <br>Beyond Expectations</span>
      </div>
      <div class="image-box custom">
          <figure class="image-banner-figure image wow fadeIn" data-wow-delay="600ms">
              {{-- sm --}}
              <img class="image-banner d-block md-none"
                  src="{{ asset('assets/frontend/images/main-slider/1.jpg') }}" alt="Hero Small">
              {{-- md --}}
              <img class="image-banner d-none md-block lg-none"
                  src="{{ asset('assets/frontend/images/main-slider/1.jpg') }}" alt="Hero Medium">
              {{-- lg --}}
              <img class="image-banner d-none md-none lg-block xl-none"
                  src="{{ asset('assets/frontend/images/main-slider/1.jpg') }}" alt="Hero Large">
              {{-- xl --}}
              <img class="image-banner d-none md-none lg-none xl-block xxl-none"
                  src="{{ asset('assets/frontend/images/main-slider/1.jpg') }}" alt="Hero Extra large">
              {{-- xxl --}}
              <img class="image-banner d-none md-none lg-none xl-none xxl-block"
                  src="{{ asset('assets/frontend/images/main-slider/1.jpg') }}"
                  alt="Hero Extra extra large">
          </figure>
      </div>
  </div>
</section>