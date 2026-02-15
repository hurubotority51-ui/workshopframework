<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Koleksi Buku</title>

    {{-- STYLE GLOBAL --}}
    <link rel="stylesheet" href="{{ asset('vendors/css/vendor.bundle.base.css') }}">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">

    {{-- STYLE PAGE --}}
    @yield('style-page')
</head>

<body>

<div class="container-scroller">

    {{-- NAVBAR --}}
    @include('layouts.partials.navbar')

    <div class="container-fluid page-body-wrapper">

        {{-- SIDEBAR --}}
        @include('layouts.partials.sidebar')

        {{-- CONTENT --}}
        <div class="main-panel">
            <div class="content-wrapper">
                @yield('content')
            </div>

            {{-- FOOTER --}}
            @include('layouts.partials.footer')

        </div>
    </div>
</div>

{{-- JS GLOBAL --}}
<script src="{{ asset('vendors/js/vendor.bundle.base.js') }}"></script>
<script src="{{ asset('js/off-canvas.js') }}"></script>
<script src="{{ asset('js/template.js') }}"></script>

{{-- JS PAGE --}}
@yield('js-page')

</body>
</html>
