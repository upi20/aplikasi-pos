<style>
  .project-section h2.project-head-title {
    font-family: 'Montserrat', sans-serif;
    font-weight: 600;
    font-size: 24px;
    color: rgba(255, 255, 255, 0.6)
  }

  .project-section {
    padding: 0;
    margin: 0;
  }

  .project-bg-left {
    height: 100%;
    width: 100%;
    position: absolute;
    object-fit: cover;
    z-index: -1;
  }

  .project-section .foot {
    width: 100%;
    animation: pulse 2s ease-in-out forwards;
    padding: 32px 0;
  }

  @keyframes pulse {
    0% {
      background-color: rgba(255, 0, 0, 0);
    }

    100% {
      background-color: rgba(255, 0, 0, 0.2);
    }
  }

  .project-section .client {
    max-height: 50px;
    margin-bottom: 16px;
  }

  .project-section h4.project-title {
    font-family: 'Montserrat', sans-serif;
    font-weight: 900;
    font-size: 18px;
  }
  
  .project-section h4.project-subtitle {
    font-family: 'Montserrat', sans-serif;
    font-weight: 600;
    font-size: 18px;
    margin-bottom: 6px;
  }

  .project-section p.project-desc {
    font-family: 'Montserrat', sans-serif;
    font-weight: 400;
    font-size: 14px;
    margin-bottom: 12px;
    line-height: 16px;
  }

  .project-section p.project-desc.venue {
    border-bottom: 1px solid #808080;
    padding-bottom: 8px;
  }
</style>

<style>
    .services-client {
      background-color: #000000;
      padding-top: 60px;
  }

  .services-client .text-start .divider {
      height: 10px;
  }

  .services-client .text-start {
      color: #000000;
      background-color: #3C3C3C;
      width: 100%;
      line-height: 40px;
  }

  .services-client .body{
      background-color: #1B1B1B;
      padding: 60px 0;
  }
  .services-client .suuuuu{
      background-color: #3C3C3C;
      height: 32px;
      position: absolute;
      top: 30px;
  }
</style>

<section class="services-client" id="project">
  <div class="body">
      <div class="auto-container">
          <div class="client-list owl-carousel owl-theme wow fadeInRight" id="galery-slider">
              @foreach ($clients as $client)
              <div class="item client-item" data-client_id="{{ $client->id }}">
                  <div class="card wow fadeInRight" data-wow-delay="0.1s">
                      <div class="card-body">
                          <img class="owl-lazy" data-src="{{ $client->fotoUrl() }}" alt="{{ $client->title }}">
                      </div>
                  </div>
              </div>
              @endforeach
          </div>
      </div>
  </div>
</section>

<section class="project-section">
  <img src="{{asset('upload/frontend/services/bg-atas.webp')}}" class="project-bg-left wow fadeInLeft" alt="Background">

  <div class="container-full service-body mb-0">
    <h2 class="project-head-title text-center wow fadeInDown pb-5 m-0">
      ELEVATING CONCEPT TO UNFORGETTABLE EVENT
    </h2>


    {{-- footer --}}
    <div class="foot">
      <div class="container">
        <div class="row">
          <div class="col-md-4">
            <img src="{{asset('upload/landing_page/client/trans-720240124001204.png')}}" alt="Client" class="client">
            <div id="project-title"></div>
          </div>

          <div class="col-md-8 row">
            <div class="col-md-4">
              <h4 class="project-subtitle">VENUE</h4>
              <div id="venue"></div>
              <br>
              <h4 class="project-subtitle">AUDIENCE</h4>
              <div id="audience"></div>
            </div>
            <div class="col-md-4">
              <h4 class="project-subtitle">CONTENT</h4>
              <div id="content"></div>
            </div>
            <div class="col-md-4">
              <h4 class="project-subtitle">TALENT</h4>
              <div id="talent"></div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<script>
  const clients = JSON.parse(`@json($clients)`);
  $(document).ready(() => {
      const owl = $('#galery-slider');
      owl.owlCarousel({
          nav: true,
          // loop: true,
          responsiveClass: true,
          navText: [`<div class="nav-button owl-prev"><</div>`, `<div class="nav-button owl-next">></div>`],
          responsive: {
              0: {
                  items: 1,
              },
          },
          autoplay: true,
          autoplayTimeout: 5000,
          autoplayHoverPause: true,
          lazyLoad: true,
      });

      owl.on('changed.owl.carousel', function(event) {
          setGalery(event.item.index);
      })


      function setGalery(index){
        const client = clients[index];
        // image
        $('img.client').attr('src', client.foto_link);

        // title
        $('#project-title').html('');
        const title = `NONTON BARENG<br>SUPERBIKE CHAMPIONSHIP`;
        String(title).split(/\r?\n/).forEach(e => {
          $('#project-title').append(`<h4 class="project-title">${e}</h4>`);
        });

        // venue
        $('#venue').html('');
        const venue = `PLAZA BANDUNG SUPERMALL`;
        String(venue).split(/\r?\n/).forEach(e => {
          $('#venue').append(`<p class="project-desc venue">${e}</p>`);
        });

        // audience
        $('#audience').html('');
        const audience = `500 Person Flow`;
        String(audience).split(/\r?\n/).forEach(e => {
          $('#audience').append(`<p class="project-desc">${e}</p>`);
        });

        // content
        $('#content').html('');
        const content = `LIVE MUSIC
MISS SUPERBIKE CONTEST
MODEREN DANCE COMPETITION
DANCE PERFORMS`;
        String(content).split(/\r?\n/).forEach(e => {
          $('#content').append(`<p class="project-desc">${e}</p>`);
        });

        // talent
        $('#talent').html('');
        const talent = `WINDA & EMIL URBANS
DIVA'S PERCUSION
EBITH BEAT A
BLITZ BAND
EWUAL DANCERS`;
        String(talent).split(/\r?\n/).forEach(e => {
          $('#talent').append(`<p class="project-desc">${e}</p>`);
        });
      }

      setGalery(0);
      
      
  });
</script>