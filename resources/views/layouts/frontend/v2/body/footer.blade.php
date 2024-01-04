<footer class="footer-wrapper footer-layout1">
    <div class="shape-mockup jump d-none d-xxxl-block" data-bottom="0%" data-left="-270px">
        <div class="vs-border-circle"></div>
    </div>
    <div class="widget-area">
        <div class="container">
            <div class="row justify-content-between">
                <div class="col-12">
                    <div class="widget footer-widget">
                        <div class="vs-widget-about">
                            <div class="footer-logo">
                                <a href="{{ url('') }}">
                                    <img src="{{ asset(setting_get(set_front('app.foto_light_landscape_mode'))) }}"
                                        alt="logo">
                                </a>
                            </div>
                            <p class="footer-text text-white" style="max-width:unset">
                                Cempor (Camp Entrepreneur Dispora Kota Bandung) adalah program unggulan dari Dinas
                                Pemuda dan Olahraga Kota Bandung, sesuai dengan UU No 40 Th 2009, PP No 41 Tahun 2011,
                                Perda Kota Bandung No 1 Tahun 2016, Perwal Kota Bandung No 27 Tahun 2022 (Tentang
                                Kepemudaan, Pengembangan Kewirausahaan). <br> Metode pelatihan bersifat berkelanjutan,
                                dimulai dari pelatihan dasar – manajerial skill, inkubasi (pendampingan serta
                                asistensi), hingga expo dan promosi.
                            </p>
                        </div>
                    </div>
                </div>
                {{-- <div class="col-6 col-md-6 col-xl-auto">
                    <div class="widget nav_menu footer-widget">

                        <p class="footer-info">
                            <i class="fab fa-whatsapp"></i>
                            <a class="text-inherit" href="tel:+{{ settings()->get(set_front('app.no_whatsapp')) }}">
                                +{{ settings()->get(set_front('app.no_whatsapp')) }}
                            </a>
                        </p>
                        <p class="footer-info">
                            <i class="fal fa-envelope"></i>
                            <a class="text-inherit" href="mailto:info@cempordigital.com">info@cempordigital.com</a>
                        </p>
                    </div>
                </div> --}}
                <!-- <div class="col-6 col-md-6 col-xl-auto">
                    <div class="widget nav_menu footer-widget">
                        <h3 class="widget_title">Pelatihan Dasar</h3>
                        <div class="menu-all-pages-container footer-menu">
                            <ul class="menu">
                                <li><a href="#">All Courses</a></li>
                                <li><a href="#">Summer Sessions</a></li>
                                <li><a href="#">Best Courses</a></li>
                                <li><a href="#">Hire teachers</a></li>
                                <li><a href="#">Program FAQs</a></li>
                            </ul>
                        </div>
                    </div>
                </div> -->
                <!-- <div class="col-md-6 col-xl-auto">
                    <div class="widget footer-widget">
                        <h3 class="widget_title">Artikel Terbaru</h3>
                        <div class="recent-post-wrap">
                            <div class="recent-course">
                                <div class="media-img">
                                    <a href="#">
                                        <img src="{{ asset('assets/templates/frontend/v2/img/course/recent-course-1-1.jpg') }}"
                                            alt="Blog Image">
                                    </a>
                                </div>
                                <div class="media-body">
                                    <div class="recent-course-meta"><a href="#">BY ANA WATSON</a>
                                    </div>
                                    <h4 class="post-title"><a class="text-inherit" href="#">Web
                                            Coding and
                                            Apache Basics theory</a></h4>
                                </div>
                            </div>
                            <div class="recent-course">
                                <div class="media-img"><a href="#"><img
                                            src="{{ asset('assets/templates/frontend/v2/img/course/recent-course-1-2.jpg') }}"
                                            alt="Blog Image"></a>
                                </div>
                                <div class="media-body">
                                    <div class="recent-course-meta"><a href="#">BY ANA WATSON</a>
                                    </div>
                                    <h4 class="post-title"><a class="text-inherit" href="#">Tadit Soul
                                            Can
                                            Tech Us About Web Docan</a></h4>
                                </div>
                            </div>
                        </div>
                    </div>
                </div> -->
            </div>
        </div>
    </div>
    <div class="copyright-wrap">
        <div class="container">
            <div class="row justify-content-between align-items-center">
                <div class="text-center col-lg-auto">
                    <p class="copyright-text">
                        {!! str_parse(setting_get(set_front('app.copyright')), [
                            ['search' => '__version__', 'replace' => get_version()],
                        ]) !!}
                    </p>
                </div>
            </div>
        </div>
    </div>
</footer>
