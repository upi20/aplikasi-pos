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
    animation: customUp 0.5s ease-in-out forwards;
    animation-delay: 5s;
    transform: translate(0, 130%);
    opacity: 0;
    top: 16px;
  }

  .form-img-2 {
    position: absolute;
    width: 100%;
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
    margin-top: 64px;
  }

  .form-section .form-control{
    background-color: rgba(0, 0, 0, 0);
    padding: 16px;
    padding-left: 0;
    height: 32px;
    border-top: none;
    border-left: none;
    border-right: none;
    border-bottom: 1px solid #808080;
    border-radius: 0;
  }

  .form-section .form-control:focus{
    border-bottom: 1px solid #fafafa;
  }

  .form-section .container-full {
    padding: 90px 16px;
  }

  .btn-submit{
    background-color: #808080;
    margin-top: 24px;
    border-radius: 24px;
    padding: 6px 24px;
  }

  .btn-submit:hover{
    background-color: #fafafa;
  }
</style>

<section class="form-section" id="contact-us">
  <img class="form-bg-left wow fadeInLeft lazy" data-src="{{asset('upload/landing_page/form-background.webp')}}" alt="Background">
  <div class="container-full">
    <div class="row">
      <div class="col-lg-2 d-none d-lg-block"></div>
      <div class="col-lg-6 col-md-6 position-relative">
        <div class="form-img-1 d-flex justify-content-center">
          <img class="lazy" data-src="{{ asset('upload/landing_page/kurung-atas.png') }}" alt="Kurung Atas">
        </div>
        <h1 class="form-title fw-bold" id="form-title">
          {!!$setting->title!!}
        </h1>
        <div class="form-img-2  d-flex justify-content-center">
          <img class="lazy" data-src="{{ asset('upload/landing_page/kurung-bawah.png') }}" alt="Kurung Bawah">
        </div>
      </div>
      <div class="col-lg-4 col-md-6" style="z-index: 1">
        <div class="d-block d-md-none">
          <br>
          <br>
          <br>
          <br>
        </div>
        <form id="contactForm">
          <div class="form-group mb-2">
            <label for="name" class="form-label fw-bold mb-0">{!!$setting->name_label!!}</label>
            <input type="text" class="form-control" id="name" name="name" required>
          </div>
          <div class="form-group mb-2">
            <label for="email" class="form-label fw-bold mb-0">{!!$setting->email_label!!}</label>
            <input type="email" class="form-control" id="email" name="email" required>
          </div>
          <div class="form-group mb-2">
            <label for="phone_number" class="form-label fw-bold mb-0">{!!$setting->phone_label!!}</label>
            <input type="text" class="form-control" id="phone_number" name="phone_number" inputmode="numeric" required>
          </div>
          <div class="text-end">
            <button class="btn btn-submit fw-bold" type="submit">{!!$setting->submit_label!!}</button>
          </div>
        </form>
      </div>
    </div>
  </div>
</section>