<!doctype html>
<html lang="en">
    <head>
        @include('front-end.layout.head')
        @yield('styles')
    </head>
<body>
    <!-- Google Tag Manager (noscript) -->
    <noscript><iframe src="https://www.googletagmanager.com/ns.html?id=GTM-TC2ZRBMT"
       height="0" width="0" style="display:none;visibility:hidden"></iframe></noscript>
    <!-- End Google Tag Manager (noscript) -->
    <div class="main-page">
        @include('front-end.layout.header')
        @yield('content')
        @include('front-end.layout.footer')
        @include('front-end.layout.afterpay-modal')
    </div> 
</body>
@include('front-end.layout.script')
@yield('scripts')
</body>
</html>
