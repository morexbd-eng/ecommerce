<!DOCTYPE HTML>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="Morex BD -- Multipurpose eCommerce Industry In Bangladesh">
    <meta name="author" content="Morex Tech">

    <title>@yield('title') - {{ config('app.name', 'My App') }}</title>

    <!-- FinalCSS -->
    <link href="{{ asset('front/css/final.css') }}" rel="stylesheet" type="text/css" />
    <link href="{{ asset('front/css/final.min.css') }}" rel="stylesheet" type="text/css" />
    <link href="{{ asset('front/css/custom.css') }}" rel="stylesheet" type="text/css" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css" rel="stylesheet">
</head>

<body>
    <x-header />
    {{-- Header End --}}

    <x-header-nav />
    <!-- header-nav end.//-->

    
    <main class="py-4">
        @yield('content')
    </main>

    <!-- ============== FOOTER BEGIN ============== -->
    <x-footer />
    <!-- ============== FOOTER ENDS ============== -->
</body>

</html>
