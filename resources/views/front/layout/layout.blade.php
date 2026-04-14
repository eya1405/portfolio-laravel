<!DOCTYPE html>
<html>
<head>
    <title>@yield('title')</title>

    <!-- Vendor CSS Files -->
    <link href="{{ asset('build/assets/vendor/bootstrap/css/bootstrap.min.css') }}" rel="stylesheet">
    <link href="{{ asset('build/assets/vendor/aos/aos.css') }}" rel="stylesheet">
    <link href="{{ asset('build/assets/vendor/swiper/swiper-bundle.min.css') }}" rel="stylesheet">
    <link href="{{ asset('build/assets/vendor/glightbox/css/glightbox.min.css') }}" rel="stylesheet">

    <!-- Main CSS -->
    <link href="{{ asset('build/assets/css/main.css') }}" rel="stylesheet">
</head>

<body>

<!-- ✅ Preloader (IMPORTANT) -->
@include('front.layout.preloader')

<!-- ✅ Header -->
@include('front.layout.header')

<main>
    @yield('content')
</main>

<!-- ✅ Footer -->
@include('front.layout.footer')

<!-- ✅ Scroll to top (MUST be inside body) -->
@include('front.layout.scroll-to-top')

<!-- Vendor JS Files -->
<script src="{{ asset('build/assets/vendor/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
<script src="{{ asset('build/assets/vendor/php-email-form/validate.js') }}"></script>
<script src="{{ asset('build/assets/vendor/aos/aos.js') }}"></script>
<script src="{{ asset('build/assets/vendor/waypoints/noframework.waypoints.js') }}"></script>
<script src="{{ asset('build/assets/vendor/purecounter/purecounter_vanilla.js') }}"></script>
<script src="{{ asset('build/assets/vendor/swiper/swiper-bundle.min.js') }}"></script>
<script src="{{ asset('build/assets/vendor/glightbox/js/glightbox.min.js') }}"></script>
<script src="{{ asset('build/assets/vendor/imagesloaded/imagesloaded.pkgd.min.js') }}"></script>
<script src="{{ asset('build/assets/vendor/isotope-layout/isotope.pkgd.min.js') }}"></script>

<!-- ✅ Main JS (VERY IMPORTANT for preloader) -->
<script src="{{ asset('build/assets/js/main.js') }}"></script>

</body>
</html>