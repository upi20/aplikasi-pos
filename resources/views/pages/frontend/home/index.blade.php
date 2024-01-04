@extends('layouts.frontend.bootstrap5.master')
@section('content')
    {{-- hero --}}
    @if ($hero['visible'])
        @include('pages.frontend.home._hero', $hero)
    @endif

    {{-- intro --}}
    @if ($hero['intro']['visible'])
        @include('pages.frontend.home._intro', $hero['intro'])
    @endif

    {{-- support --}}
    @if ($support->setting->visible)
        @include('pages.frontend.home._support', [
            'supports' => $support->datas,
            'setting' => $support->setting,
        ])
    @endif

    {{-- support --}}
    @if ($network['visible'])
        @include('pages.frontend.home._network', $network)
    @endif

    {{-- service --}}
    @if ($service->setting->visible)
        @include('pages.frontend.home._service', [
            'services' => $service->datas,
            'setting' => $service->setting,
        ])
    @endif

    {{-- testimonial --}}
    @if ($testimonial->setting->visible)
        @include('pages.frontend.home._testimonial', [
            'testimonials' => $testimonial->datas,
            'setting' => $testimonial->setting,
        ])
    @endif

    {{-- client --}}
    @if ($client->setting->visible)
        @include('pages.frontend.home._client', [
            'clients' => $client->datas,
            'setting' => $client->setting,
        ])
    @endif

    {{-- journey --}}
    @if ($journey->setting->visible)
        @include('pages.frontend.home._journey', [
            'journeys' => $journey->datas,
            'setting' => $journey->setting,
        ])
    @endif

    @if ($contribution->setting->visible)
        <section class="section-60 bg-1 contribution-container">
            <div class="container">
                <h2 class="network-title text-center wow fadeInDown">{{ $contribution->setting->title }}</h2>
                <div class="d-flex flex-row-reverse wow fadeInRight">
                    <div class="type">
                        <span id="type-worker">Worker</span><span class="active" id="type-company">Company</span>
                    </div>
                </div>
                <form id="contributionForm">
                    <input type="hidden" id="type" name="type" value="Company">
                    <div class="row">
                        <div class="col-lg-8 col-md-10 mx-auto text-center wow fadeInDown">
                            <div class="row justify-content-center">
                                <div class="col-md-6">
                                    <label for="name" class="form-label">NAME</label>
                                    <input type="text" class="form-control text-white" id="name"
                                        name="name"required>
                                </div>
                                <div class="col-md-6">
                                    <label for="company" class="form-label">COMPANY</label>
                                    <input type="text" class="form-control text-white" id="company" name="company"
                                        required>
                                </div>
                                <div class="col-md-6">
                                    <label for="industry" class="form-label">INDUSTRY</label>
                                    <input type="text" class="form-control text-white" id="industry" name="industry"
                                        required>
                                </div>
                                <div class="col-md-6">
                                    <label for="website_company" class="form-label">WEBSITE COMPANY</label>
                                    <input type="text" class="form-control text-white" id="website_company"
                                        name="website_company" required>
                                </div>
                                <div class="col-md-6">
                                    <label for="email" class="form-label">EMAIL</label>
                                    <input type="email" class="form-control text-white" id="email" name="email"
                                        required>
                                </div>
                                <div class="col-md-6">
                                    <label for="whatsapp" class="form-label">WHATSAPP</label>
                                    <input type="text" class="form-control text-white" id="whatsapp" name="whatsapp"
                                        required>
                                </div>
                                <div class="col-md-6">
                                    <label for="position" class="form-label">POSITION NEEDED</label>
                                    <input type="text" class="form-control text-white" id="position" name="position"
                                        required>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-lg-8 col-md-10 mx-auto text-center wow fadeInDown mt-3">
                            <div class="row justify-content-center">
                                <div class="col-md-6">
                                    <button class="btn btn-contribution" type="submit">Submit</button>
                                </div>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
            <img class="bg-imag" src="{{ $contribution->setting->foto_link }}" alt="bg-contribution" />
        </section>
    @endif
@endsection

@section('stylesheet')
    <style>
        .particles-js-canvas-el {
            position: absolute;
            z-index: -2;
        }
    </style>
@endsection

@section('javascript')
    @if ($contribution->setting->visible)
        <script src="{{ asset_admin('plugins/sweet-alert/sweetalert2.all.js', name: 'sash') }}"></script>
    @endif
    <script src="{{ resource_loader('pages/frontend/home.js') }}"></script>
    @if ($hero['particle'])
        <script src="{{ asset('assets/frontend/plugins/particle.js/particles.min.js') }}"></script>
        <script>
            particlesJS('hero-container',

                {
                    "particles": {
                        "number": {
                            "value": 80,
                            "density": {
                                "enable": true,
                                "value_area": 800
                            }
                        },
                        "color": {
                            "value": "#ffffff"
                        },
                        "shape": {
                            "type": "circle",
                            "stroke": {
                                "width": 0,
                                "color": "#000000"
                            },
                            "polygon": {
                                "nb_sides": 5
                            },
                            "image": {
                                "src": "img/github.svg",
                                "width": 100,
                                "height": 100
                            }
                        },
                        "opacity": {
                            "value": 0.5,
                            "random": false,
                            "anim": {
                                "enable": false,
                                "speed": 1,
                                "opacity_min": 0.1,
                                "sync": false
                            }
                        },
                        "size": {
                            "value": 5,
                            "random": true,
                            "anim": {
                                "enable": false,
                                "speed": 40,
                                "size_min": 0.1,
                                "sync": false
                            }
                        },
                        "line_linked": {
                            "enable": true,
                            "distance": 150,
                            "color": "#ffffff",
                            "opacity": 0.4,
                            "width": 1
                        },
                        "move": {
                            "enable": true,
                            "speed": 6,
                            "direction": "none",
                            "random": false,
                            "straight": false,
                            "out_mode": "out",
                            "attract": {
                                "enable": false,
                                "rotateX": 600,
                                "rotateY": 1200
                            }
                        }
                    },
                    "interactivity": {
                        "detect_on": "window",
                        "events": {
                            "onhover": {
                                "enable": true,
                                "mode": "grab"
                            },
                            "onclick": {
                                "enable": true,
                                "mode": "repulse"
                            },
                            "resize": true
                        },
                        "modes": {
                            "grab": {
                                "distance": 400,
                                "line_linked": {
                                    "opacity": 1
                                }
                            },
                            "bubble": {
                                "distance": 400,
                                "size": 40,
                                "duration": 2,
                                "opacity": 8,
                                "speed": 3
                            },
                            "repulse": {
                                "distance": 50,
                                "duration": 0.4
                            },
                            "push": {
                                "particles_nb": 4
                            },
                            "remove": {
                                "particles_nb": 2
                            }
                        }
                    },
                    "retina_detect": true,
                    "config_demo": {
                        "hide_card": false,
                        "background_color": "#b61924",
                        "background_image": "",
                        "background_position": "50% 50%",
                        "background_repeat": "no-repeat",
                        "background_size": "cover"
                    }
                }

            );
        </script>
    @endif
@endsection
