<!doctype html>
<html lang="en" dir="ltr">
<meta http-equiv="content-type" content="text/html;charset=UTF-8" />

<head>

    <!-- META DATA -->
    <meta charset="UTF-8">
    <meta name='viewport' content='width=device-width, initial-scale=1.0, user-scalable=0'>
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="description" content="">
    <meta name="author" content="">
    <meta name="keywords" content="">

    <!-- TITLE -->
    <title>@yield('title')</title>

    @include('admin.include.css')

    <style>
        .slide-item,
        .sub-slide-item,
        .side-menu__label,
        .side-menu__item {
            color: #000000 !important;
            opacity: 1 !important;
        }
        .slide-item.active,
        .side-menu__item.active,
        .side-menu__item.active .side-menu__label {
            color: #f7941d !important;
        }
        .card-body,
        .card-body label,
        .card-body .form-label,
        .card-body .form-control,
        .card-body .form-select,
        .card-body input,
        .card-body textarea,
        .card-body select,
        .card-body h3,
        .card-body h5,
        .card-header h3,
        .card-header .card-title {
            color: #000000 !important;
            opacity: 1 !important;
        }
        .card-body .form-control::placeholder {
            color: #555555 !important;
            opacity: 1 !important;
        }
        /* Compact form & card spacing across admin panel */
        .main-content .card {
            margin-bottom: 1rem !important;
        }
        .main-content .card-header,
        .main-content .card-footer {
            padding: 0.75rem 1.25rem !important;
        }
        .main-content .card-body {
            padding: 1rem 1.25rem !important;
        }
        .main-content .card-body .form-group,
        .main-content .card-body .mb-3,
        .main-content .card-body .mb-4 {
            margin-bottom: 0.75rem !important;
        }
        .main-content .card-body .form-label,
        .main-content .card-body label {
            margin-bottom: 0.25rem !important;
        }
        .main-content .card-body .row.g-3,
        .main-content .card-body .row.g-4 {
            --bs-gutter-y: 0.75rem !important;
            --bs-gutter-x: 0.75rem !important;
        }
        .main-content .card-body hr {
            margin: 1rem 0 !important;
        }
        .main-content,
        .app-content {
            padding-bottom: 5.5rem !important;
        }
    </style>
</head>
<body class="ltr app sidebar-mini">

<!-- GLOBAL-LOADER -->
<div id="global-loader">
    <img src="{{asset('/')}}admin/images/loader.svg" class="loader-img" alt="Loader">
</div>
<!-- /GLOBAL-LOADER -->

<!-- PAGE -->
<div class="page">

    <div class="page-main">

        <!-- app-Header -->
        @include('admin.include.header')
        <!-- /app-Header -->

        <!--APP-SIDEBAR-->
        @include('admin.include.left-side-menu')
        <!--/APP-SIDEBAR-->

        <!--app-content open-->
        <div class="app-content main-content mt-0">
            <div class="side-app" style="padding-top: 10px;">

                <!-- CONTAINER -->
                @yield('content')

            </div>
        </div>
    <!-- CONTAINER CLOSED -->
    </div>

    <!-- FOOTER -->
    @include('admin.include.footer')
    <!-- FOOTER CLOSED -->

</div>
<!-- page -->

<!-- BACK-TO-TOP -->
<a href="#top" id="back-to-top"><i class="fa fa-long-arrow-up"></i></a>

@include('admin.include.js')
@include('include.toasts', ['interactive' => request()->routeIs('team-members.create', 'team-members.edit')])

</body>
</html>
