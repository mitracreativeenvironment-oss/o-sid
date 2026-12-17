@if(isset($halaman))
    @include("theme::partials.{$halaman}")
@else
    @include('theme::commons.not_found')
@endif