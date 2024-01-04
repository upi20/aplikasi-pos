<!-- Main Footer -->
<footer class="main-footer">
    <div class="bg bg-pattern-6"></div>
    <!-- Footer Uppper -->
    <div class="footer-upper">
        <div class="auto-container">
            <div class="row">
                <!-- Contact info Block -->
                <div class="contact-info-block col-lg-4 col-md-6">
                    <div class="inner">
                        <i class="icon lnr-icon-map"></i>
                        <div class="text">Jl. Tamansari No. 76 40132<br>Bandung Jawa Barat</div>
                    </div>
                </div>
                <!-- Contact info Block -->
                <div class="contact-info-block col-lg-4 col-md-6">
                    <div class="inner">
                        <i class="icon lnr-icon-envelope1"></i>
                        <div class="text">
                            <a href="mailto:info@cempor.com">info@cempor.com</a>
                            <a href="tel:{{ setting_get(set_front('app.no_whatsapp')) }}">
                                {{ setting_get(set_front('app.no_whatsapp')) }}
                            </a>
                        </div>
                    </div>
                </div>
                <!-- Contact info Block -->
                <div class="contact-info-block col-lg-4 col-md-6">
                    <div class="inner">
                        <i class="icon lnr-icon-clock"></i>
                        <div class="text">Sen - Jum: 8:00 am s/d 6:00 pm <br>Sabtu: TUTUP</div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Widgets Section -->
    <div class="widgets-section">
        <div class="auto-container">
            <div class="row">
                <!-- Footer COlumn -->
                <div class="footer-column col-xl-3 col-lg-3 col-md-6 col-sm-12">
                    <div class="footer-widget about-widget">
                        <h5 class="widget-title">Tentang</h5>
                        <div class="widget-content">
                            <div class="text">
                                Cempor adalah Camp Enteurpreneur Dispora, program unggulan Dispora Kota Bandung dibawah
                                bidang PIK (Pengembangan Infrastruktur Kepemudaan) Dispora Kota Bandung
                            </div>
                            <ul class="social-icon-two">
                                @foreach ($getSosmed_val as $sosmed)
                                    <li><a href="{{ $sosmed['url'] }}" target="_blank">
                                            <i class="{{ $sosmed['icon'] }}"></i>
                                        </a>
                                    </li>
                                @endforeach
                            </ul>
                        </div>
                    </div>
                </div>

                <!-- Footer COlumn -->
                <div class="footer-column col-xl-2 col-lg-2 col-md-6 col-sm-12">
                    <div class="widget links-widget">
                        <h6 class="widget-title">Latsar</h6>
                        <div class="widget-content">
                            <ul class="user-links">
                                <li><a href="#">Animasi</a></li>
                                <li><a href="#">Barbershop</a></li>
                                <li><a href="#">Body Care</a></li>
                                <li><a href="#">Barista</a></li>
                            </ul>
                        </div>
                    </div>
                </div>


                <!-- Footer COlumn -->
                <div class="footer-column col-xl-3 col-lg-3 col-md-6 col-sm-12">
                    <div class="widget gallery-widget">
                        <h6 class="widget-title">Galeri</h6>
                        <div class="widget-content">
                            <div class="outer">
                                @for ($i = 18; $i <= 27; $i++)
                                    <figure class="image">
                                        <a href="#">
                                            <img data-src="{{ asset('upload/galeri/Rectangle ' . $i . '.png') }}"
                                                class="lazy" alt="Foto galeri">
                                        </a>
                                    </figure>
                                @endfor
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Footer COlumn -->
                <div class="footer-column col-xl-4 col-lg-4 col-md-6 col-sm-12">
                    <div class="widget newsletter-widget">
                        <h6 class="widget-title">Artikel dan berita</h6>
                        <div class="widget-content">
                            <div class="text">Ikuti berita dan artikel terbaru dari kami.</div>
                            <div class="subscribe-form">
                                <form method="post" action="#">
                                    <div class="form-group">
                                        <input type="email" name="email" class="email" value=""
                                            placeholder="Alamat Email" required="">
                                        <button type="button" class="theme-btn"><i
                                                class="fa fa-paper-plane"></i></button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>


    <!--  Footer Bottom -->
    <div class="footer-bottom">
        <div class="auto-container">
            <div class="row">
                <div class="logo-column col-lg-4 col-md-4 order-2">
                    <div class="footer-logo">
                        <img class="lazy" alt="Logo" style="max-height: 50px"
                            data-src="{{ asset(setting_get(set_front('app.foto_light_landscape_mode'))) }}">
                    </div>
                </div>
                <div class="links-column col-lg-4 col-md-4 order-3">
                    <ul class="footer-links">
                        <li><a href="#">Terms of Use</a></li>
                        <li><a href="#">Privacy Policy</a></li>
                    </ul>
                </div>
                <div class="col-lg-4 col-md-4">
                    <p class="copyright-text">{!! str_parse(setting_get(set_front('app.copyright')), [
                        ['search' => '__version__', 'replace' => get_version()],
                    ]) !!}</p>
                </div>
            </div>
        </div>
    </div>
</footer>
<!--End Main Footer -->
