<!DOCTYPE html>
<html lang="en">

<head>
    <title>@yield('title') - {{ config('app.name', 'My App') }}</title>
    <meta charset="utf-8">
    <meta name="keywords" content="" />
    <meta name="description" content="" />
    <meta name="author" content="MorexThemes">
    <meta name="robots" content="index, follow" />
    <!-- Mobile specific metas
    ============================================ -->
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <!-- ================== Favicon ================== -->
    <link rel="shortcut icon" href="{{ asset('common/img/yahtajmart_logo_icon.png') }}">

    <x-styles />
</head>

<body class="common-home res layout-1">
    <div id="wrapper" class="wrapper-fluid banners-effect-10">
        <x-header />    <!-- //Header Container  -->
        <x-login-modal /> <!-- //Login Modal -->
        
        <div class="main-container container">
            @yield('content')
        </div>

        <x-footer />
    </div>
    <div class="back-to-top"><i class="fa fa-angle-up"></i></div>
    
    <!-- ================== Include Libs & Plugins ================== -->
    <x-scripts />
    @stack('scripts')
</body>

</html>
