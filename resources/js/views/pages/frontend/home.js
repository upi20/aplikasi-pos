$(function () {

  $('#testimonial').owlCarousel({
    nav: false,
    loop: true,
    responsiveClass: true,
    responsive: {
      0: {
        margin: 8,
        items: 1,
      },
      1200: {
        items: 2,
        margin: 24,
      },
    },
    autoplay: true,
    autoplayTimeout: 5000,
    autoplayHoverPause: true,
    lazyLoad: true,
  });

  $('#client').owlCarousel({
    nav: false,
    loop: true,
    responsiveClass: true,
    responsive: {
      0: {
        margin: 8,
        items: 1,
      },
      400: {
        margin: 12,
        items: 2,
      },
      700: {
        items: 3,
        margin: 14,
      },
      1200: {
        items: 4,
        margin: 16,
      },
    },
    autoplay: true,
    autoplayTimeout: 1500,
    autoplayHoverPause: true,
    lazyLoad: true,
  });

  // worker switch
  const worker = $('#type-worker');
  const company = $('#type-company');
  const contribType = (type) => {
    if (type == 'Worker') {
      company.removeClass('active');
      worker.addClass('active');
    } else {
      worker.removeClass('active');
      company.addClass('active');
    }
    $('#type').val(type);
  };

  worker.click(() => contribType('Worker'));
  company.click(() => contribType('Company'));


  // card heig auto service
  {
    const autoHeight = ['.service-card-header', '.card.service-card', '.service-card-desc'];
    for (element of autoHeight) {
      let height = 0;
      $(element).each((i, e) => {
        height = height < e.offsetHeight ? e.offsetHeight : height;
      })
      $(element).height(height);
    }
  }

  $('#contributionForm').submit(function (e) {
    e.preventDefault();
    var formData = new FormData(this);
    setBtnLoading('button[type=submit]', 'Submit');
    $.ajax({
      type: "POST",
      url: "{{ route('home.contribution') }}",
      headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
      data: formData,
      cache: false,
      contentType: false,
      processData: false,
      success: (data) => {
        $('#contributionForm').trigger("reset");
        Swal.fire({ position: 'center', icon: 'success', title: 'Data saved successfully', showConfirmButton: false, timer: 1500 });
      },
      error: function (data) {
        const res = data.responseJSON ?? {};
        Swal.fire({
          position: 'center',
          icon: 'error',
          title: res.message ?? 'Something went wrong',
          showConfirmButton: false,
          timer: 1500
        })
      },
      complete: function () {
        setBtnLoading('button[type=submit]', 'Submit', false);
      }
    });
  });
});