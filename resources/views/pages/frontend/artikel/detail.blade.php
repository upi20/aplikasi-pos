@extends('layouts.frontend.bootstrap5.master')
@section('content')
    <!-- hero -->
    <section class="container mt-175">
        <h1 class="product-hero-title wow fadeInLeft">Article Detail</h1>
        <h2 class="h6-title text-center">{{ $page_attr['title'] }}</h2>
    </section>

    <section class="section-60 container">
        <div class="container">
            <div class="row">
                <div class="col-lg-8 wow fadeInDown">
                    <div class="card article-item-card">
                        <div class="card-body">
                            <div class="blog-content">
                                <span>
                                    <i class="far fa-calendar-alt me-1"></i>
                                    {{ $model->dateFormat('d') }}
                                    {{ $model->dateFormat('F') }}
                                    {{ $model->dateFormat('Y') }}
                                </span>
                                @if (isset($model->user->name))
                                    | <span>
                                        <i class="far fa-user me-1"></i>
                                        {{ isset($model->user->name) ? $model->user->name : '' }}
                                    </span>
                                @endif
                                <a class="h6-title text-decoration-none d-block my-2"
                                    href="{{ route('article.detail', $model->slug) }}">
                                    {{ $model->nama }}
                                </a>
                                <p>
                                    {!! $model->detail !!}
                                </p>
                            </div>
                            <div class="p-3">
                                <span>Tags: </span>
                                @foreach ($tags as $tag)
                                    <a class="article-filter-item" href="{{ route('article', ['slug' => $tag->slug]) }}">
                                        {{ $tag->nama }}
                                    </a>
                                @endforeach
                            </div>

                            <div class="p-3">
                                <span>Share: </span>
                                <a class="article-filter-item" target="_blank"
                                    href="https://www.facebook.com/sharer.php?u={{ route('article.detail', $model->slug) }}"
                                    title="Share To Facebook">
                                    <i class="fab fa-facebook-f"></i>
                                </a>
                                <a class="article-filter-item" target="_blank"
                                    href="https://api.whatsapp.com/send?text={{ route('article.detail', $model->slug) }} {{ $model->nama }}"
                                    title="Share To Whatsapp">
                                    <i class="fab fa-whatsapp"></i>
                                </a>
                                <a class="article-filter-item" target="_blank"
                                    href="https://twitter.com/share?url={{ route('article.detail', $model->slug) }}&text={{ $model->nama }}"
                                    title="Share To Twitter">
                                    <i class="fab fa-twitter"></i></a>
                                <a class="article-filter-item" target="_blank"
                                    href="https://www.linkedin.com/shareArticle?mini=true&url={{ route('article.detail', $model->slug) }}&title={{ $model->nama }}&summary={{ $model->excerpt }}"
                                    title="Share To Linkedin">
                                    <i class="fab fa-linkedin-in"></i>
                                </a>
                                <a class="article-filter-item" target="_blank"
                                    href="https://pinterest.com/pin/create/button/?url={{ route('article.detail', $model->slug) }}&media={{ asset($model->foto) }}&description={{ $model->nama }}"
                                    title="Share To Pinterest">
                                    <i class="fab fa-pinterest"></i>
                                </a>
                                <a class="article-filter-item" target="_blank"
                                    href="https://telegram.me/share/url?url={{ route('article.detail', $model->slug) }}&text={{ $model->nama }}"
                                    title="Share To Telegram">
                                    <i class="fab fa-telegram-plane"></i>
                                </a>
                                <a class="article-filter-item" target="_blank"
                                    href="mailto:?subject={{ $model->nama }}&body=Check out this site: {{ route('article.detail', $model->slug) }}"
                                    title="Share by Email';" title="Share Via Email">
                                    <i class="far fa-envelope"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                    <div class="card bg-3 rounded-18 mb-3 bg-white ">
                        <div class="card-body ">
                            <h2 class="h6-title text-dark">Komentar</h2>
                            <!-- post comments -->
                            <div id="disqus_thread"></div>
                            <noscript>
                                Please enable JavaScript to view the
                                <a href="https://disqus.com/?ref_noscript">comments powered by Disqus.</a>
                            </noscript>
                        </div>
                    </div>
                </div>

                <div class="col-lg-4">
                    <div class="card border-0 bg-3 article-card mb-32 wow fadeInRight">
                        <div class="card-body article-search">
                            <h3 class="h6-title">Search Article</h3>
                            <form class="search-form" id="formSearch" action="{{ route('article') }}">
                                <div class="input-group mb-3">
                                    <input type="search" class="form-control" placeholder="Keyword" aria-label="Keyword"
                                        aria-describedby="search" name="search" value="{{ request()->search }}">
                                    <button class="btn btn-outline-secondary" form="formSearch" type="submit"
                                        id="search">
                                        <i class="fas fa-search"></i>
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>

                    @if ($categories->count())
                        <div class="card border-0 article-card mb-32 wow fadeInRight">
                            <div class="card-body">
                                <h3 class="h6-title">Article Categories</h3>
                                @foreach ($categories as $kategori)
                                    <a class="article-filter-item"
                                        href="{{ route('article', ['kategori' => $kategori->slug]) }}">
                                        {{ $kategori->artikel }}
                                    </a>
                                @endforeach
                            </div>
                        </div>
                    @endif

                    @if ($tags->count())
                        <div class="card border-0 article-card mb-32 wow fadeInRight">
                            <div class="card-body">
                                <h3 class="h6-title">Article Tags</h3>
                                @foreach ($tags as $tag)
                                    <a class="article-filter-item" href="{{ route('article', ['tag' => $tag->slug]) }}">
                                        {{ $tag->nama }}
                                    </a>
                                @endforeach
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </section>
@endsection

@section('stylesheet')
    <style>
        div#disqus_thread {
            background: #fff;
            padding: 15px;
        }
    </style>
@endsection

@section('javascript')
    <script id="dsq-count-scr" src="//simpel-2.disqus.com/count.js" async></script>
    <script src="https://simpel-2.disqus.com/embed.js" data-timestamp="{{ time() * 1000 }}"></script>
@endsection
