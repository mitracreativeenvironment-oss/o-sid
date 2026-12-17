@extends('theme::layouts.full-content')

@section('content')
    <div class="pagestyle">
        <div class="header trans-h">
            <div class="headerbg trans-h">
                <div class="headerbg-image trans-h" style="background-image: url('{{ base_url(theme_path() . '/assets/images/head/artikel.webp') }}');"></div>
            </div>
            @include('theme::partials.header')
        </div>
        <div class="pagedata mt30">
            <div class="main-container">
                @include('theme::partials.not_found')
            </div>
        </div>
    </div>
@endsection

