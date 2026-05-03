<div>
    <!-- Breadcrumbs -->
    <section class="comp-section" id="comp_breadcrumbs">
        <div class="row align-items-center">
            <div class="col">
                <ul class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
                    <li class="breadcrumb-item active">@yield('title')</li>
                    <div class="col-auto float-right ml-auto">
                        <a href="@yield('btnLink')" class="btn add-btn btn-sm">
                            <i class="fa fa-plus"></i> 
                           <span>@yield('btnTitle')</span>
                        </a>
                    </div>
                </ul>
            </div>
        </div>
        
    </section>
    <!-- /Breadcrumbs -->
</div>
