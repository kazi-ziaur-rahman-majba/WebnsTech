<!-- JavaScripts
============================================= -->
<!--<script src="{{ asset('/') }}company/js/plugins.min.js"></script>-->
<!--<script src="{{ asset('/') }}company/js/functions.bundle.js"></script>-->
<!--<script src="{{ asset('/') }}company/js/custom-js.js"></script>-->
<!--<script src="{{ asset('/') }}company/boostrap_5.3/dist/js/bootstrap.min.js"></script>-->
<!--<script src="{{ asset('/') }}company/boostrap_5.3/dist/js/bootstrap.bundle.js"></script>-->
<!--<script src="{{ asset('/') }}company/fontawesome/js/fontawesome.min.js"></script>-->

<!-- JavaScripts
============================================= -->
<script src="{{ asset('/') }}company/js/plugins.min.js"></script>
<script src="{{ asset('/') }}company/js/functions.bundle.js"></script>
@unless(request()->routeIs('cashboi.*', 'home', 'about', 'contact', 'career', 'career.detail', 'home.software.single', 'home.product', 'home.product.landing'))
    <script src="{{ asset('/') }}company/js/custom-js.js"></script>
@endunless

{{--bootstrap--}}
{{--<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>--}}
<script src="{{ asset('/') }}company/bootstrap/js/bootstrap.bundle.js"></script>

{{--fontawesome--}}
@unless(request()->routeIs('home.product.landing'))
    <script defer src="https://kit.fontawesome.com/0f8f8fe80a.js" crossorigin="anonymous"></script>
@endunless

{{--Jquery--}}
<script src="https://code.jquery.com/jquery-3.7.1.min.js" integrity="sha256-/JqT3SQfawRcv/BIHPThkBvs0OEvtFFmqPF/lYI/Cxo=" crossorigin="anonymous"></script>

{{--carousel slider for products--}}
@unless(request()->routeIs('home', 'about', 'contact', 'career', 'career.detail', 'home.software.single', 'home.product', 'home.product.landing'))
<script src="{{ asset('/') }}company/customize/product-carousel/lib/owlcarousel/owl.carousel.min.js"></script>
<script src="{{ asset('/') }}company/customize/product-carousel/lib/counterup/counterup.min.js"></script>
<script src="{{ asset('/') }}company/customize/product-carousel/js/main.js"></script>
@endunless

{{--Share--}}
{{--<script src="https://code.jquery.com/jquery-3.5.1.slim.min.js" integrity="sha256-4+XzXVhsDmqanXGHaHvgh1gMQKX40OUvDEBTu8JcmNs=" crossorigin="anonymous"></script>--}}
{{-- <script src="{{ asset('js/share.js') }}"></script> --}}
