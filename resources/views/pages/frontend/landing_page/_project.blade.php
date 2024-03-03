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
<section class="project-section" id="project">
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
            <h4 class="project-title">NONTON BARENG<br>SUPERBIKE CHAMPIONSHIP</h4>
          </div>

          <div class="col-md-8 row">
            <div class="col-md-4">
              <h4 class="project-subtitle">VENUE</h4>
              <p class="project-desc venue">PLAZA BANDUNG SUPERMALL</p>
              <br>
              <h4 class="project-subtitle">AUDIENCE</h4>
              <p class="project-desc">500 Person Flow</p>
            </div>
            <div class="col-md-4">
              <h4 class="project-subtitle">CONTENT</h4>
              <p class="project-desc">LIVE MUSIC</p>
              <p class="project-desc">MISS SUPERBIKE CONTEST</p>
              <p class="project-desc">MODEREN DANCE COMPETITION</p>
              <p class="project-desc">DANCE PERFORMS</p>
            </div>
            <div class="col-md-4">
              <h4 class="project-subtitle">TALENT</h4>
              <p class="project-desc">WINDA & EMIL URBANS</p>
              <p class="project-desc">DIVA'S PERCUSION</p>
              <p class="project-desc">EBITH BEAT A</p>
              <p class="project-desc">BLITZ BAND</p>
              <p class="project-desc">EWUAL DANCERS</p>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>