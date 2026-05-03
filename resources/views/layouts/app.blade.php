<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <!-- Favicon -->
    <link rel="shortcut icon" href="{{ asset('common/img/yahtajmart_logo_icon.png') }}">
    <!-- CSRF Token -->
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <!-- Title -->
    <title> @yield('title') - {{ config('app.name', 'Laravel') }}</title>
    <!-- Styles -->
    <x-app-style />
</head>

<body>
    @auth
        <!-- Main Wrapper -->
        <div class="main-wrapper">
            <!-- App Header -->
            <x-app-header />

            <!-- App Sidebar -->
            <x-app-sidebar />

            <div class="page-wrapper">
                @yield('content')
            </div>
        </div>
    @endauth

    @guest
        <div class="account-content">
            <div class="container">
                <div class="account-box">
                    <div class="account-wrapper">
                        <!-- Logo -->
                        <x-application-logo width="150" height="40" maxWidth="80" />
                        @yield('content')
                    </div>
                </div>
            </div>
        </div>
    @endguest

    {{-- Scripts --}}
    <x-app-script />
    @stack('scripts')
    @yield('scripts')
</body>

</html>
