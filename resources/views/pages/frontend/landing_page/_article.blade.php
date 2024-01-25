<style>
    .news-block .date {
        left: 0;
        top: 0;
    }

    .image-box .yt-embed {
        position: absolute;
        top: 40px;
        width: 100%;
        height: 160px;
    }

    /* Extra small devices (portrait phones) */
    @media (max-width: 575.98px) {
        .image-box .yt-embed {
            top: 35px;
            height: 355px;
        }
    }

    /* Small devices (landscape phones) */
    @media (min-width: 576px) and (max-width: 767.98px) {
        .image-box .yt-embed {
            top: 35px;
            height: 355px;
        }
    }

    /* Medium devices (tablets) */
    @media (min-width: 768px) and (max-width: 991.98px) {
        .image-box .yt-embed {
            top: 40px;
            height: 320px;
        }
    }

    /* Large devices (desktops) */
    @media (min-width: 992px) and (max-width: 1199.98px) {
        .image-box .yt-embed {
            top: 40px;
            height: 190px;
        }
    }

    /* Extra large devices (large desktops) */
    @media (min-width: 1200px) {
        .image-box .yt-embed {
            top: 40px;
            height: 190px;
        }
    }
</style>
<section class="news-section style-two" id="article">
    <div class="bg bg-pattern-15"></div>
    <div class="auto-container">
        <div class="sec-title">
            <span class="sub-title">{!! newLineHtml($setting->title) !!}</span>
            <h2 class="letters-slide-up text-split">{!! newLineHtml($setting->sub_title) !!}</h2>
            <span class="icon-star2"></span>
        </div>

        <div class="row">
            @foreach ($articles as $article)
                <div class="news-block col-lg-4 col-md-6 col-sm-12 wow fadeInUp">
                    <div class="inner-box">
                        <div class="image-box">
                            <figure class="image">
                                <img class="lazy" data-src="{{ asset('assets/frontend/images/resource/news-2.jpg') }}" altArticle="{{$article->title}}">
                                <div class="article-yt-item" data-yt_id="{{get_youtube_id($article->link)}}"></div>
                                <span class="date">{{carbon_parse($article->date, 'd M Y')}}</span>
                            </figure>
                        </div>
                        <div class="content-box">
                            <h5 class="title">
                                <a href="{{$article->link}}" target="_blank">
                                    {{$article->title}}
                                </a>
                            </h5>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>
<script>
    $(window).on('load', function(){
        $('.article-yt-item').each(function(){
            this.innerHTML = `<iframe class="yt-embed" src="https://www.youtube.com/embed/${this.dataset.yt_id}" frameborder="0" allowfullscreen></iframe>`;
        });
    });
</script>