@extends('layouts.admin.master')

@section('content')
    <div class="grid">
        <div class="grid-sizer col-md-4 col-lg-3 px-2"></div>
        @foreach ($templates as $template)
            <div class="grid-item col-md-4 col-lg-3 px-2">
                <a href="{!! $template->templateLink($peserta) !!}">
                    <div class="card">
                        <div class="card-body">
                            <h6 class="mt-2">{{ $template->nama }}</h6>
                            <span>
                                {!! $template->templateTemplateText($peserta, true) !!}
                            </span>
                        </div>
                    </div>
                </a>
            </div>
        @endforeach
    </div>
@endsection

@section('javascript')
    <script src="{{ asset_admin('plugins/mansory.min.js', name: 'sash') }}"></script>
    <script>
        $(document).ready(function() {
            var msnry = new Masonry(document.querySelector('.grid'), {
                itemSelector: '.grid-item',
                columnWidth: '.grid-sizer'
            });
        })
    </script>
@endsection
