<section class="services-section mb-60" id="client">
    <div class="auto-container">
        <div class="sec-title mb-15">
            <div class="row">
                <div class="col-lg-6 col-md-6">
                    <h2 class="words-rotate-in text-split">Our <span class="color1">Clients</span></h2>
                </div>
                <div class="col-lg-6 col-md-6 d-flex justify-content-end wow fadeInRight" data-wow-delay="600ms">
                    <div class="text">Building Trust, Creating Experiences: <br>Your Events, Our Commitment.
                    </div>
                </div>
            </div>
        </div>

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
</section>

<script>
    $(document).ready(() => {
        $('#client-slider').owlCarousel({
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
            autoplayTimeout: 5000,
            autoplayHoverPause: true,
            lazyLoad: true,
        });

        const clients = JSON.parse(`@json($clients)`);
        $('.client-item').click(function(params) {
            showClient(this.dataset.client_id);
        })
        function showClient(id) {
            $('#modalClient').modal('show');
            $('#modalClientLabel').html('');
            $('#modalClientBody').html('');
            const client = clients.find(e => e.id == id);
            if (client) {
                $('#modalClientLabel').html(client.title);
                client.projects.forEach(project => {
                    $('#modalClientBody').append(`<h6 class="mb-1 text-white">${project.title}</h6>
                    <img src="${project.foto_url}" alt="${project.title}" class="w-100 mb-5">`);
                });
            }
        }
    });
</script>
