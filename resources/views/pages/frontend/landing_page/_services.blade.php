<style>
    .services-section {
        padding: 0;
        margin: 0;
    }

    .services-bg-left {
        height: 100%;
        width: 100%;
        position: absolute;
        object-fit: cover;
        z-index: -1;
    }

    .service-body {
        padding-top: 60px;
        margin-bottom: 60px;
    }

    /* Default styles for all screen sizes */
    .column {
        width: 100%;
        box-sizing: border-box;
        float: left;
    }

    /* Extra-extra-large screens (xxl) */
    @media (min-width: 1200px) {
        .column {
            width: 20%;
        }
    }

    /* Extra-large screens (xl) */
    @media (min-width: 992px) and (max-width: 1199px) {
        .column {
            width: 25%;
        }
    }

    /* Medium screens (md) */
    @media (min-width: 768px) and (max-width: 991px) {
        .column {
            width: 50%;
        }
    }

    /* Small screens (sm) */
    @media (max-width: 767px) {
        .column {
            width: 100%;
        }
    }

    .column .foot{
        padding: 24px 16px 8px 16px;
    }

    .column1 .head{
        background-color: #BDBDBD;
        height: 32px;
    }
    .column1 .body{
        background-color: #841D20;
    }
    .column1 .foot{
        background-color: #692122;
        color: white;
    }

    .column2 .head{
        background-color: #949494;
        height: 32px;
    }
    .column2 .body{
        background-color: #711D1D;
    }
    .column2 .foot{
        background-color: #4B1E1B;
        color: white;
    }

    .column3 .head{
        background-color: #7A7A7A;
        height: 32px;
    }
    .column3 .body{
        background-color: #631B1C;
    }
    .column3 .foot{
        background-color: #391A17;
        color: white;
    }

    .column4 .head{
        background-color: #545452;
        height: 32px;
    }
    .column4 .body{
        background-color: #4C1713;
    }
    .column4 .foot{
        background-color: #211008;
        color: white;
    }

    .column5 .head{
        background-color: #3B3D3C;
        height: 32px;
    }
    .column5 .body{
        background-color: #3C110B;
    }
    .column5 .foot{
        background-color: #110600;
        color: white;
    }

    .clear{
        clear: both;
    }

    .column .body{
        position: relative;
        height: 300px;
    }
    .column .body h3{
        font-size: 24px;
        padding-top: 24px;
    }

    .column .body img.bgbody{
        width: 100%;
        height: 300px;
        left: 0;
        top: 0;
        position: absolute;
        object-fit: cover;
    }

    .column .body img.iconbody{
        height: 200px;
        position: relative;
        object-fit: cover;
    }
</style>
<section class="services-section" id="services">
    <img class="services-bg-left wow fadeInLeft lazy" data-src="{{asset('upload/frontend/services/bg-atas.webp')}}" alt="Background">
    <div class="container-full service-body mb-0">
        <h2 class="about-title text-center wow fadeInDown">
            OUR SERVICE
        </h2>

        <div class="column column1 text-center wow fadeInLeft" data-wow-delay="0.1s">
            <div class="head"></div>
            <div class="body">
                <img class="bgbody lazy" data-src="{{asset('upload/frontend/services/live concert-03.webp')}}" alt="Background">
                <h3>LIVE CONCERT</h3>
                <img class="iconbody lazy" data-src="{{asset('upload/frontend/services/1.png')}}" alt="Icon Body" >
            </div>
            <div class="foot">
                We bringing yout the live concert createive concept and execution that also can bringin new exprerience for you target audience.
            </div>
        </div>
        <div class="column column2 text-center wow fadeInLeft" data-wow-delay="0.2s">
            <div class="head"></div>
            <div class="body">
                <img class="bgbody lazy" data-src="{{asset('upload/frontend/services/exhibition-08.webp')}}" alt="Background">
                <h3>EXHIBITION</h3>
                <img class="iconbody lazy" data-src="{{asset('upload/frontend/services/2.png')}}" alt="Icon Body" >
            </div>
            <div class="foot">
                We create a unique public display, regarding to your objectives.
            </div>
        </div>
        <div class="column column3 text-center wow fadeInLeft" data-wow-delay="0.3s">
            <div class="head"></div>
            <div class="body">
                <img class="bgbody lazy" data-src="{{asset('upload/frontend/services/gathering-12.webp')}}" alt="Background">
                <h3>GATHERING</h3>
                <img class="iconbody lazy" data-src="{{asset('upload/frontend/services/3.png')}}" alt="Icon Body" >
            </div>
            <div class="foot">
                We bring the creative gathering concept and take a deep look about your company value to make it fit with the gathering activity.
            </div>
        </div>
        <div class="column column4 text-center wow fadeInLeft" data-wow-delay="0.4s">
            <div class="head"></div>
            <div class="body">
                <img class="bgbody lazy" data-src="{{asset('upload/frontend/services/pic - manpower-16.webp')}}" alt="Background">
                <h3>MANPOWER SERVICES</h3>
                <img class="iconbody lazy" data-src="{{asset('upload/frontend/services/4.png')}}" alt="Icon Body" >
            </div>
            <div class="foot">
                We provide you the best team to handle your event.
            </div>
        </div>
        <div class="column column5 text-center wow fadeInLeft" data-wow-delay="0.5s">
            <div class="head"></div>
            <div class="body">
                <img class="bgbody lazy" data-src="{{asset('upload/frontend/services/pic - digital arketing-20.webp')}}" alt="Background">
                <h3>DIGITAL CAMPAIGN</h3>
                <img class="iconbody lazy" data-src="{{asset('upload/frontend/services/5.png')}}" alt="Icon Body" >
            </div>
            <div class="foot">
                We bring the campaign's objectives include increasing brand awerness generating leads, promoting a particular product and new store involes social media platform instagram and TikTok.
            </div>
        </div>
        <div class="clear"></div>
    </div>
</section>