<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@200;300;400;700;900&display=swap" rel="stylesheet">
<style>
    .about-section {
        background-color: black;
        padding: 0;
        margin: 0;
    }

    .about-bg-left {
        height: 100%;
        background-color: #373735;
        width: 20%;
        position: absolute;
    }

    .about-bg-right {
        height: 100%;
        width: 50%;
        right: 0;
        bottom: 0;
        position: absolute;
        object-fit: contain;
        object-position: right bottom;
    }

    .about-title {
        font-family: 'Montserrat', sans-serif;
        font-weight: 900;
        margin-bottom: 32px;
    }

    .about-section>.container {
        padding-top: 60px;
        padding-bottom: 0;
        position: relative;
    }

    .about-text-1 {
        background-color: #000;
        padding: 32px 24px;
        margin: 0;
        border-right: 2px solid #373735;
        height: 100%;
    }

    .about-text-2 {
        background-color: #000;
        padding: 32px 24px;
        margin: 0;
        border-right: 2px solid #373735;
        height: 100%;
    }

    /* bayangan belakang */
    .about-text-bottom-1 {
        padding: 48px 0;
        text-align: center;
        width: 100%;
        background-color: #000;
        position: absolute;
        bottom: 0;
        color: #000 !important;
        margin: 0;
    }

    .about-text-bottom-2 {
        padding: 48px 0;
        text-align: center;
        width: 100%;
        margin: 0;
        /* background-color: #000; */
        z-index: 2;
        font-family: 'Montserrat', sans-serif;
        font-weight: 400;
        color: #373735 !important;
    }

    .padding-0 {
        padding: 0;
    }

    .about-icon {
        max-width: 50px;
    }

    .about-text-2 {
        text-align: center;
    }

    .about-text-2>h5 {
        font-family: 'Montserrat', sans-serif;
        font-weight: 800;
        margin-bottom: 32px;
    }

    .about-text-2 h6 {
        margin-top: 8px;
        font-size: 14px;
        color: #BDBDBD !important;
    }

    .about-row{
        position: relative;
        z-index: 1;
    }
</style>
<section class="about-section" id="aobut-us">
    <div class="about-bg-left wow fadeInLeft"></div>
    <div class="container">
        <h2 class="about-title wow fadeInDown">
            ABOUT US
        </h2>
        <div class="row about-row">
            <div class="col-lg-4 col-md-6 p-0 m-0">
                <div class="about-text-1">
                    <span class="wow fadeInLeft">
                        Starting from a common vision, mission and activities as event workers, was formed as a forum to optimize communication, creativity, totality and work professionalism. Therefore, we can realize the vision and mission of becoming a reliable and trusted partner by always looking for new innovations and upholding professionalism in carrying out your trust.
                    </span> 
                </div>
            </div>
            <div class="col-lg-4 col-md-6 p-0 m-0">
                <div class="about-text-2">
                    <h5 class="wow fadeInDown">OUR SPECIALIZATION</h5>
                    <div class="row">
                        <div class="col-lg-4 col-6 wow fadeInRight">
                            <img class="about-icon" src="{{asset('upload/landing_page/about/1.png')}}"
                                alt="Live Concert">
                            <h6>LIVE CONCERT</h6>
                        </div>
                        <div class="col-lg-4 col-6 wow fadeInRight" data-wow-delay="100ms">
                            <img class="about-icon" src="{{asset('upload/landing_page/about/2.png')}}"
                                alt="EXHBITION">
                            <h6>EXHBITION</h6>
                        </div>
                        <div class="col-lg-4 col-6 wow fadeInRight" data-wow-delay="200ms">
                            <img class="about-icon" src="{{asset('upload/landing_page/about/3.png')}}"
                                alt="GATHERING">
                            <h6>GATHERING</h6>
                        </div>
                        <div class="col-lg-4 col-6 wow fadeInRight" data-wow-delay="300ms">
                            <img class="about-icon" src="{{asset('upload/landing_page/about/4.png')}}"
                                alt="GATHERING">
                            <h6>MANPOWER SERVICES</h6>
                        </div>
                        <div class="col-lg-4 col-6 wow fadeInRight" data-wow-delay="400ms">
                            <img class="about-icon" src="{{asset('upload/landing_page/about/5.png')}}"
                                alt="DIGITAL CAPIGN">
                            <h6>DIGITAL CAPIGN</h6>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-4 col-md-6 d-lg-block d-none"></div>
        </div>
        <div class="row">
            <div class="col-12 p-0 m-0">
                <div class="about-text-bottom-container">
                    <h3 class="about-text-bottom-1">WE TURN IDEA INTO A WORKS OF ART</h3>
                    <h3 class="about-text-bottom-2 wow fadeInDown">WE TURN IDEA INTO A WORKS OF ART</h3>
                </div>
            </div>
        </div>

    </div>
    <img class="about-bg-right wow fadeInRight" src="{{asset('upload/landing_page/about-bg-right.png')}}" class="About bg right">
</section>