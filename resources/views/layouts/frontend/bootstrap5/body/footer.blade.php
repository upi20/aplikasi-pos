<footer>
    <div class="bottom-left-container">
        <button class="btn-float-footer switch-mode d-flex d-lg-none" target="_blank" title="Switch Mode">
            <i class="far fa-sun"></i>
        </button>
        <a class="btn-float-footer btn-wa" href="https://wa.me/{{ setting_get(set_front('app.no_whatsapp')) }}"
            target="_blank" title="Contact via Whatsapp">
            <i class="fab fa-whatsapp" style="font-size: 1.5em"></i>
        </a>
    </div>
    <!-- footer section -->
    <section class="footer-container">
        <div class="container">
            <div class="row">
                <div class="col-lg-3 wow fadeInRight">
                    <div class="footer-logo">
                        <img class="lazy"
                            data-src="{{ asset(setting_get(set_front('app.foto_dark_landscape_mode'))) }}"
                            alt="Logo">
                    </div>
                    <p class="sub-logo">#sesimpelitu</p>
                    @php
                        $feSocialMedia = feSocialMedia();
                    @endphp

                    @if ($feSocialMedia->setting->visible)
                        <br>
                        <p class="sosmed-title">{{ $feSocialMedia->setting->title }}</p>
                        <div class="footer-sosmed">
                            @foreach ($feSocialMedia->datas as $socialMedia)
                                <a href="{{ $socialMedia->link }}" target="_blank">
                                    <img class="lazy" data-src="{{ $socialMedia->fotoUrl() }}"
                                        alt="{{ $socialMedia->nama }}">
                                </a>
                            @endforeach
                        </div>
                    @endif
                    <div class="tnc">
                        <a href="{{ route('tnc') }}">Terms and conditions</a>
                        {{-- <p>Cookie settings</p> --}}
                    </div>
                </div>


                @php
                    $feFooterLinkList = feFooterLinkList();
                    $items = $feFooterLinkList->datas;
                    $jml = $items->count();
                    $looper = [];
                    $max = $feFooterLinkList->setting->max_per_line;
                    $loop = ceil($jml / $max);
                    $start = 0;
                    for ($i = 1; $i <= $loop; $i++) {
                        $end = $max * $i - 1;
                        $looper[] = [$start, $end];
                        $start = $end + 1;
                    }
                @endphp

                @foreach ($looper as $l)
                    <div class="col-lg-3 wow fadeInRight">
                        @for ($i = $l[0]; $i <= $l[1]; $i++)
                            @if (isset($items[$i]))
                                <a href="{{ $items[$i]->link ?? '#' }}"
                                    class="footer-link">{{ $items[$i]->nama }}</a>
                            @endif
                        @endfor
                    </div>
                @endforeach

                <div class="col-lg-3 address wow fadeInRight" data-wow-delay="0.2">
                    <h3>Address</h3>
                    <h4>
                        {{ setting_get(set_front('app.address')) }}
                    </h4>
                    <h3>Contact</h3>
                    <h4>
                        <a href="mailto:{{ setting_get(set_front('app.email')) }}"
                            class="text-white text-decoration-none">
                            {{ setting_get(set_front('app.email')) }}
                        </a>
                    </h4>
                    <h4>
                        <a href="https://wa.me/{{ setting_get(set_front('app.no_whatsapp')) }}"
                            class="text-white text-decoration-none">
                            +{{ setting_get(set_front('app.no_whatsapp')) }}
                        </a>
                    </h4>
                </div>
            </div>

        </div>
    </section>

    <section class="footer-copyright bg-3">
        <div class="container">
            <p class="mb-0 text-center">{!! str_parse(setting_get(set_admin('app.copyright')), [
                ['search' => '__version__', 'replace' => get_version()],
            ]) !!}</p>
        </div>
    </section>
</footer>
