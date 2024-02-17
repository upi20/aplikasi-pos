<style>
  .form-section {
    position: relative;
  }

  .form-bg-left {
    width: 100%;
    height: 100%;
    position: absolute;
    object-fit: cover;
    object-position: left bottom;
  }

  .form-img-1 {
    position: absolute;
    width: 100%;
    top: -47px;
    animation: customUp 0.5s ease-in-out forwards;
    animation-delay: 5s;
    transform: translate(0, 130%);
    opacity: 0;
  }

  .form-img-2 {
    position: absolute;
    width: 100%;
    top: 122px;
    animation: customDown 0.5s ease-in-out forwards;
    animation-delay: 5s;
    transform: translate(0, -130%);
    opacity: 0;
  }

  .form-img-1 img {
    width: 200px;
    margin-right: 24px;
  }


  .form-img-2 img {
    width: 200px;
    margin-right: 24px;
  }

  .home-image-checklist {
    position: absolute;
    width: 100%;
    top: -212px;
  }

  .home-image-checklist img {
    width: 620px;
    margin-left: 198px;
    opacity: 0;
    animation: eraseAnimation 0.5s ease-in-out forwards;
    animation-delay: 5s;
  }

  @keyframes eraseAnimation {
    0% {
      opacity: 0;
    }

    100% {
      opacity: 0.15;
    }
  }

  .form-title {
    font-size: 38px;
    text-align: center;
    font-weight: 100;
    font-family: 'Poppins';
  }
</style>
<section class="form-section" id="form">
  <img src="{{asset('upload/landing_page/form-background.webp')}}" class="form-bg-left wow fadeInLeft" alt="Background">
  <div class="container">
    <div class="row">
      <div class="col-lg-2 d-none d-lg-block"></div>
      <div class="col-lg-5 col-md-6 position-relative">
        <div class="form-img-1 d-flex justify-content-center">
          <img src="{{ asset('upload/landing_page/kurung-atas.png') }}" alt="Kurung Atas">
        </div>
        <h1 class="form-title fw-bold" id="hero-title">
          LETS'S MAKE<br>SOMETHING GREAT<br>TOGETHER!
        </h1>
        <div class="form-img-2  d-flex justify-content-center">
          <img src="{{ asset('upload/landing_page/kurung-bawah.png') }}" alt="Kurung Bawah">
        </div>
      </div>
      <div class="col-lg-5 col-md-6"></div>
    </div>

  </div>
</section>