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
    .project-client {
        background-color: #000000;
        padding-top: 60px;
    }

    .project-client .text-start .divider {
        height: 10px;
    }

    .project-client .text-start {
        color: #000000;
        background-color: #3C3C3C;
        width: 100%;

        line-height: 40px;
    }

    .project-client .body {
        background-color: #000000;
        padding: 60px 0;
        padding-top: 0;
    }

    .project-client .suuuuu {
        background-color: #3C3C3C;
        height: 32px;
        position: absolute;
        top: 30px;
    }

    .project-item{
      padding: 0;
      background-color: rgba(255, 0, 0, 0);
    }
</style>

<section class="project-client" id="project">
    <div class="body">
        <div class="auto-container">
            <div class="project-list owl-carousel owl-theme wow fadeInRight" id="galery-slider">
                @foreach ($projects as $project)
                    <div class="item" data-client_id="{{ $project['id'] }}">
                        <div class="project-item card wow fadeInRight" data-wow-delay="0.1s">
                            <div class="card-body p-0 border-0">
                                <img class="owl-lazy" data-src="{{ $project['foto_url'] }}"
                                    alt="{{ $project['title'] }}">
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</section>

<section class="project-section">
    <img src="{{ asset('upload/frontend/services/bg-atas.webp') }}" class="project-bg-left wow fadeInLeft"
        alt="Background">

    <div class="container-full service-body mb-0">
        <h2 class="project-head-title text-center wow fadeInDown pb-5 m-0">
            ELEVATING CONCEPT TO UNFORGETTABLE EVENT
        </h2>


        {{-- footer --}}
        <div class="foot">
            <div class="container">
                <div class="row">
                    <div class="col-md-4">
                        <img src="{{ $projects[0]['client']['foto_link'] }}" alt="Client" class="client">
                        <div id="project-title"></div>
                    </div>

                    <div class="col-md-8 row">
                        <div class="col-md-4">
                            <div>
                                <h4 class="project-subtitle">VENUE</h4>
                                <div id="venue"></div>
                                <br>
                            </div>
                            <div>
                                <h4 class="project-subtitle">AUDIENCE</h4>
                                <div id="audience"></div>
                            </div>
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
    $(document).ready(() => {

        function setGalery(index) {
            if (projects == null) return;
            const project = projects[index];
            // image
            $('img.client').attr('src', project.client.foto_link);

            // title
            const title = $('#project-title');
            if (project.title) title.parent().fadeIn();
            else title.parent().hide();
            $('#project-title').html('');
            String(project.title).split(/\r?\n/).forEach(e => {
                title.append(`<h4 class="project-title">${e}</h4>`);
            });

            // venue
            const venue = $('#venue');
            if (project.venue) venue.parent().fadeIn();
            else venue.parent().hide();
            venue.html('');
            String(project.venue).split(/\r?\n/).forEach(e => {
                venue.append(`<p class="project-desc venue">${e}</p>`);
            });

            // audience
            const audience = $('#audience');
            if (project.audience) audience.parent().fadeIn();
            else audience.parent().hide();
            audience.html('');
            String(project.audience).split(/\r?\n/).forEach(e => {
                audience.append(`<p class="project-desc">${e}</p>`);
            });

            // content
            const content = $('#content');
            if (project.content) content.parent().fadeIn();
            else content.parent().hide();
            content.html('');
            String(project.content).split(/\r?\n/).forEach(e => {
                content.append(`<p class="project-desc">${e}</p>`);
            });

            // talent
            const talent = $('#talent');
            if (project.talent) talent.parent().fadeIn();
            else talent.parent().hide();
            talent.html('');
            String(project.talent).split(/\r?\n/).forEach(e => {
                talent.append(`<p class="project-desc">${e}</p>`);
            });
        }

        $.ajax({
            type: "GET",
            url: `{{ route('home.projects') }}`,
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            success: (data) => {
                const owl = $('#galery-slider');
                owl.owlCarousel({
                    // nav: true,
                    // loop: true,
                    responsiveClass: true,
                    navText: [`<div class="nav-button owl-prev"><</div>`,
                        `<div class="nav-button owl-next">></div>`
                    ],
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
                projects = data;
                setGalery(0);
            },
        });
    });
</script>
