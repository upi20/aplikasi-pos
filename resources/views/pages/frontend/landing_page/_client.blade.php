<style>
    .owl-nav {
        position: absolute;
        width: 100%;
        top: 50px;
        display: flex;
        justify-content: space-between;
    }

    .owl-nav .nav-button {
        font-size: 48px;
    }

    .nav-button.owl-next {
        margin-right: -64px;
        text-align: right;
    }

    .nav-button.owl-prev {
        margin-left: -64px;
    }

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

    .owl-theme .owl-dots .owl-dot.active span, .owl-theme .owl-dots .owl-dot:hover span{
        background: var(--theme-color2);
    }
</style>
<section class="services-client" id="client">
    <h2 class="about-title text-start mb-0 wow fadeInDown">
        <div class="auto-container">
            <span>OUR</span>
            <div class="divider"></div>
            <span>CLIENT</span>
        </div>
    </h2>
    <div class="body">
        <div class="auto-container">
            <div class="client-list owl-carousel owl-theme wow fadeInRight" id="client-slider">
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

<script>
    $(document).ready(() => {
        $('#client-slider').owlCarousel({
            // nav: true,
            loop: true,
            responsiveClass: true,
            navText: [`<div class="nav-button owl-prev"><</div>`, `<div class="nav-button owl-next">></div>`],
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
            autoplayTimeout: 5000,
            autoplayHoverPause: true,
            lazyLoad: true,
        });

        // const clients = JSON.parse(`@json($clients)`);
        // $('.client-item').click(function(params) {
        //     showClient(this.dataset.client_id);
        // })
        // function showClient(id) {
        //     $('#modalClient').modal('show');
        //     $('#modalClientLabel').html('');
        //     $('#modalClientBody').html('');
        //     const client = clients.find(e => e.id == id);
        //     if (client) {
        //         $('#modalClientLabel').html(client.title);
        //         client.projects.forEach(project => {
        //             $('#modalClientBody').append(`<h6 class="mb-1 text-white">${project.title}</h6>
        //             <img src="${project.foto_url}" alt="${project.title}" class="w-100 mb-5">`);
        //         });
        //     }
        // }

        // owl.on('changed.owl.carousel', function(event) {
        //     console.log(event);
        // })
    });
</script>