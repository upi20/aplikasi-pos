@extends('layouts.frontend.bootstrap5.master')
@section('content')
    <!-- hero -->
    <section class="container mt-175">
        <h1 class="product-hero-title wow fadeInLeft">Article</h1>
        <h2 class="h6-title text-center">List of articles and other information</h2>
    </section>

    <section class="section-60 container">
        <div class="container">
            <div class="row">
                <div class="col-lg-8 wow fadeInDown">
                    @foreach ($articles as $k => $a)
                        <div class="card article-item-card">
                            <div class="card-body">
                                <div class="blog-img">
                                    <img class="lazy w-100" data-src="{{ $a->fotoUrl() }}" alt="{{ $a->nama }}">
                                </div>
                                <div class="blog-content">
                                    <span class="text-white">
                                        <i class="far fa-calendar-alt me-1"></i>
                                        {{ $a->dateFormat('d') }}
                                        {{ $a->dateFormat('F') }}
                                        {{ $a->dateFormat('Y') }}
                                    </span>
                                    @if (isset($a->user->name))
                                        | <span class="text-white">
                                            <i class="far fa-user me-1"></i>
                                            {{ isset($a->user->name) ? $a->user->name : '' }}
                                        </span>
                                    @endif
                                    <a class="h6-title text-decoration-none d-block my-2"
                                        href="{{ route('article.detail', $a->slug) }}">
                                        {{ $a->nama }}
                                    </a>
                                    <p class="text-white"> {{ $a->excerpt }} </p>
                                    <a href="{{ route('article.detail', $a->slug) }}">
                                        Read More...
                                    </a>
                                </div>
                            </div>
                        </div>
                    @endforeach
                    {!! $articles->links() !!}
                </div>

                <div class="col-lg-4">
                    <div class="card border-0 bg-3 article-card mb-32 wow fadeInRight">
                        <div class="card-body article-search">
                            <h3 class="h6-title">Search Article</h3>
                            <form class="search-form" id="formSearch">
                                @php
                                    $rQuery = unsetByKey($request->query(), ['search', 'page']);
                                @endphp
                                @foreach ($rQuery ?? [] as $name => $value)
                                    <input type="hidden" name="{{ $name }}" value="{{ $value }}">
                                @endforeach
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
                        <div class="card border-0 bg-3 mb-32 rounded-18 wow fadeInRight">
                            <div class="card-body">
                                <h3 class="h6-title">Article Categories</h3>
                                @foreach ($categories as $kategori)
                                    @php
                                        $is_active = $kategori_selected ? $kategori_selected->slug == $kategori->slug : false;
                                        $rQuery = unsetByKey($request->query(), ['kategori']);
                                        $url = route('article', $is_active ? $rQuery : array_merge($rQuery, ['kategori' => $kategori->slug]));
                                    @endphp
                                    <a class="article-filter-item {!! $is_active ? 'active' : '' !!}" href="{{ $url }}">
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
                                    @php
                                        $rQuery = unsetByKey($request->query(), ['tag']);
                                        $is_active = $tag_selected ? $tag_selected->slug == $tag->slug : false;
                                        $url = route('article', $is_active ? $rQuery : array_merge($rQuery, ['tag' => $tag->slug]));
                                    @endphp
                                    <a class="article-filter-item {!! $is_active ? 'active' : '' !!}" href="{{ $url }}">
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
