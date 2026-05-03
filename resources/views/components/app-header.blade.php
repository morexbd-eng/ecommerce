<!-- Header -->
<div class="header">

    <!-- Logo -->
    <div class="header-left">
        <div class="logo logo-wrapper"> <!-- 🔥 এখানে logo class add করো -->

            <!-- Full Logo -->
            <a href="{{ url('/') }}" class="logo-full">
                <img src="{{ asset('/common/img/logo.png') }}" alt="Logo">
            </a>

            <!-- Small Logo -->
            <a href="{{ url('/') }}" class="logo-small">
                <img src="{{ asset('/common/img/favicon.png') }}" alt="Favicon">
            </a>

        </div>
    </div>
    <!-- /Logo -->

    <a id="toggle_btn" href="javascript:void(0);">
        <span class="bar-icon">
            <span></span>
            <span></span>
            <span></span>
        </span>
    </a>

    <!-- Header Title -->
    <div class="page-title-box">
        <h3>@yield('title')</h3>
    </div>
    <!-- /Header Title -->

    <a id="mobile_btn" class="mobile_btn" href="#sidebar"><i class="fa fa-bars"></i></a>

    <!-- Header Menu -->
    <ul class="nav user-menu">

        <!-- Search -->
        <li class="nav-item">
            <div class="top-nav-search">
                <a href="javascript:void(0);" class="responsive-search">
                    <i class="fa fa-search"></i>
                </a>
                <form action="search.html">
                    <input class="form-control" type="text" placeholder="Search here">
                    <button class="btn" type="submit"><i class="fa fa-search"></i></button>
                </form>
            </div>
        </li>
        <!-- /Search -->

        @include('admin.include.userMenu')
    </ul>
    <!-- /Header Menu -->

    <!-- Mobile Menu -->
    @include('admin.include.mobileUserMenu')
    <!-- /Mobile Menu -->

</div>
<!-- /Header -->
<script>
    document.getElementById('toggle_btn').addEventListener('click', function () {
        document.body.classList.toggle('sidebar-collapsed');
    });
</script>