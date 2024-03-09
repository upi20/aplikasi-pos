<style>
    .bg-pattern-22 {
        background-image: url(/upload/landing_page/bg-home.webp);
    }

    .home-title {
        font-size: 50px;
        text-align: center;
        font-weight: 100;
        font-family: 'Poppins';
    }

    .home-title span {
        font-family: 'Poppins', sans-serif;
        font-weight: 700;
    }

    .auto-container.custom {
        padding-top: 340px;
    }

    .container-left-3 {
        top: -335px;
        top: 45%;
        transform: rotate(-90deg);
        position: absolute;
        left: -235px;
    }

    .left-3 {
        text-align: right;
        letter-spacing: 13px;
        color: white;
        font-size: 12px;
        transform: translate(0, -35px);
    }

    .left-3.anim{
        animation: left3 0.5s ease-in-out forwards;
    }

    @keyframes left3 {
        0% {
            transform: translate(0, -35px);
        }

        100% {
            transform: translate(0, 0);
        }
    }

    .left-2 {
        position: absolute;
        text-align: left;
        letter-spacing: 14px;
        margin-right: 600px;
        color: white;
        font-size: 12px;
        bottom: 48px;
        left: 16px;
        width: 100%;
        transform: translate(0, 50px);
        opacity: 0;
    }

    .left-2.anim{
        animation: left2 0.5s ease-in-out forwards;
    }

    @keyframes left2 {
        0% {
            transform: translate(0, 50px);
            opacity: 0;
        }

        100% {
            transform: translate(0, 0);
            opacity: 1;
        }
    }

    #home .desc {
        max-width: 420px;
        line-height: 24px;
        margin-top: 84px;
    }

    .btn-home {
        margin-top: 120px;
        padding: 8px 32px;
        border: none;
        border-radius: 24px;
        font-family: 'Poppins', sans-serif;
        font-weight: 700;
        background-color: #808080;
        color: black;
    }

    .btn-home:hover {
        background-color: #fafafa;
    }

    .home-img-1 {
        position: absolute;
        width: 100%;
        top: -80px;
        transform: translate(0, 130%);
        opacity: 0;
    }

    .home-img-1.anim{
        animation: customUp 0.5s ease-in-out forwards;
    }

    @keyframes customUp {
        0% {
            transform: translate(0, 130%);
            opacity: 0;
            /* y x */
        }

        100% {
            transform: translate(0, 0);
            opacity: 1;
        }
    }

    .home-img-2 {
        position: absolute;
        width: 100%;
        top: 90px;
        transform: translate(0, -130%);
        opacity: 0;
    }

    .home-img-2.anim{
        animation: customDown 0.5s ease-in-out forwards;
    }

    @keyframes customDown {
        0% {
            transform: translate(0, -130%);
            opacity: 0;
            /* y x */
        }

        100% {
            transform: translate(0, 0);
            opacity: 1;
        }
    }

    .home-img-1 img {
        width: 200px;
    }


    .home-img-2 img {
        width: 200px;
    }

    .home-image-checklist-top {
        position: absolute;
        width: 100%;
        top: -212px;
    }

    .home-image-checklist-top img {
        width: 620px;
        margin-left: 198px;
        opacity: 0;
        
    }

    .home-image-checklist-top img.anim{
        animation: eraseAnimation 0.5s ease-in-out forwards;
    }

    @keyframes eraseAnimation {
        0% {
            opacity: 0;
        }

        100% {
            opacity: 0.15;
        }
    }

    .btn-colaborate{
        transform: translate(0, -35px);
        opacity: 0;
    }

    .btn-colaborate.anim{
        animation: btncolaborate 0.5s ease-in-out forwards;
    }

    @keyframes btncolaborate {
        0% {
            transform: translate(0, -35px);
            opacity: 0;
        }

        100% {
            transform: translate(0, 0);
            opacity: 1;
        }
    }

    @media(max-width: 768px){
        .btn-home {
            margin-top: 90px;
        }

        .home-img-2 {
            top: 145px;
        }
    }

    @media(max-width: 576px){
        .auto-container.custom {
            padding-top: 220px;
        }

        .btn-home {
            margin-top: 90px;
        }

        .home-title {
            font-size: 45px;
        }

        .home-img-2 {
            top: 200px;
        }

        .home-img-1 {
            top: -45px;
        }

        .home-img-2 {
            top: 160px;
        }

        .home-image-checklist-top {
            position: absolute;
            width: 100%;
            top: -60px;
        }

        .home-image-checklist-top img {
            width: 996px;
            margin-left: 60px;
        }
    }

    @media(max-width: 576px){
        
    }
</style>

<section class="banner-section" id="home">
    <div class="bg bg-pattern-22"></div>


    <div class="container-left-3 d-none d-md-block">
        <h4 class="left-3">BRINGING YOUR IDEAS TO LIFE</h4>
    </div>

    <h4 class="left-2  d-none d-md-block">BEYOND EXPECTATION</h4>
    <div class="auto-container custom">
        <div class="content-box">
            <div class="home-img-1 d-flex justify-content-center">
                <img src="{{ asset('upload/landing_page/kurung-atas.png') }}" alt="Kurung Atas">
            </div>
            <h1 class="home-title" id="hero-title">
                BRING <span>SEAMLESS</span> AND <span>MEMORABLE</span> EVENT
            </h1>
            <div class="home-image-checklist-top d-flex justify-content-center">
                <img src="{{ asset('upload/landing_page/checklist.png') }}" alt="Checklist">
            </div>
            <div class="home-img-2 d-flex justify-content-center">
                <img src="{{ asset('upload/landing_page/kurung-bawah.png') }}" alt="Kurung Bawah">
            </div>

            <div class="d-flex justify-content-center w-100 btn-colaborate">
                <a href="https://wa.me/+{{ setting_get(set_front('app.no_whatsapp')) }}" target="_blank" class="btn-home">LET'S COLLABORATE</a>
            </div>
        </div>
    </div>
</section>
