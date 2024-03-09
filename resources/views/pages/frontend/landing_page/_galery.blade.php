<style>
    .galery-section h2.galery-head-title {
        font-family: 'Montserrat', sans-serif;
        font-weight: 600;
        font-size: 24px;
        color: rgba(255, 255, 255, 0.6)
    }

    .galery-section {
        padding: 0;
        margin: 0;
    }

    .galery-bg-left {
        height: 100%;
        width: 100%;
        position: absolute;
        object-fit: cover;
        z-index: -1;
    }

    .galery-section .foot {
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

    .galery-section .client {
        max-height: 50px;
        margin-bottom: 16px;
    }

    .galery-section h4.galery-title {
        font-family: 'Montserrat', sans-serif;
        font-weight: 900;
        font-size: 18px;
    }

    .galery-section h4.galery-subtitle {
        font-family: 'Montserrat', sans-serif;
        font-weight: 600;
        font-size: 18px;
        margin-bottom: 6px;
    }

    .galery-section p.galery-desc {
        font-family: 'Montserrat', sans-serif;
        font-weight: 400;
        font-size: 14px;
        margin-bottom: 12px;
        line-height: 16px;
    }

    .galery-section p.galery-desc.venue {
        border-bottom: 1px solid #808080;
        padding-bottom: 8px;
    }
</style>

<style>
    .galery-client {
        background-color: #000000;
    }

    .galery-client .text-start .divider {
        height: 10px;
    }

    .galery-client .text-start {
        color: #000000;
        background-color: #3C3C3C;
        width: 100%;

        line-height: 40px;
    }

    .galery-client .body {
        background-color: #000000;
        padding: 60px 0;
        padding-top: 0;
    }

    .galery-client .suuuuu {
        background-color: #3C3C3C;
        height: 32px;
        position: absolute;
        top: 30px;
    }

    .galery-item {
        padding: 0;
        background-color: rgba(255, 0, 0, 0);
    }
</style>

<section class="galery-client" id="galery">
    <div class="body">
        <div class="galery-list owl-carousel owl-theme wow fadeInRight" id="galery2-slider">
            @foreach ($galerys as $galery)
                <div class="item" data-client_id="{{ $galery['id'] }}">
                    <div class="galery-item card wow fadeInRight" data-wow-delay="0.1s">
                        <div class="card-body p-0 border-0">
                            <img class="owl-lazy" data-src="{{ $galery['foto_url'] }}" alt="{{ $galery['title'] }}">
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>

<script>
    $(document).ready(() => {
        const owl = $('#galery2-slider');
        owl.owlCarousel({
            // nav: true,
            loop: true,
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
        console.log(owl);
    });
</script>
