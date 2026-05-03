<div class="sidebar" id="sidebar">
    <div class="sidebar-inner slimscroll">
        <div id="sidebar-menu" class="sidebar-menu">
            <ul>
                <!-- Dashboard -->
                <li class="submenu">
                    <a href="#">
                        <i class="la la-dashboard"></i>
                        <span> Dashboard</span>
                    </a>
                </li>

                <!-- Categories -->
                <li class="submenu">
                    <a href="javascript:void(0);">
                        <i class="la la-cube"></i>
                        <span>Categories</span>
                        <span class="menu-arrow"></span>
                    </a>
                    <ul style="display: none;">
                        <li><a href="{{ Route('categories.index') }}">Category</a></li>
                        <li><a href="{{ Route('categories.create') }}">Create New</a></li>
                    </ul>
                </li>

                <!-- Sub Categories -->
                <li class="submenu">
                    <a href="javascript:void(0);">
                        <i class="la la-cube"></i>
                        <span>Sub Categories</span>
                        <span class="menu-arrow"></span>
                    </a>
                    <ul style="display: none;">
                        <li><a href="{{ route('subcategories.index') }}">Sub Categories</a></li>
                        <li><a href="{{ route('subcategories.create') }}">Create New</a></li>
                    </ul>
                </li>

                <!-- Brands -->
                <li class="submenu">
                    <a href="javascript:void(0);">
                        <i class="la la-cube"></i>
                        <span>Brands</span>
                        <span class="menu-arrow"></span>
                    </a>
                    <ul style="display: none;">
                        <li><a href="{{ route('brands.index') }}">Brands</a></li>
                        <li><a href="{{ route('brands.create') }}">Create New</a></li>
                    </ul>
                </li>

                <!-- Products -->
                <li class="submenu">
                    <a href="javascript:void(0);">
                        <i class="la la-cube"></i>
                        <span>Products</span>
                        <span class="menu-arrow"></span>
                    </a>
                    <ul style="display: none;">
                        <li><a href="{{ route('products.index') }}">Products</a></li>
                        <li><a href="{{ route('products.create') }}">Create New</a></li>
                    </ul>
                </li>

                <!-- Users -->
                <li class="submenu">
                    <a href="#" class="noti-dot">
                        <i class="la la-user"></i>
                        <span>Users</span>
                        <span class="menu-arrow"></span>
                    </a>
                    <ul style="display: none;">
                        <li><a href="{{ route('users.index') }}">Users</a></li>
                        <li><a href="{{ route('users.create') }}">Create New</a></li>
                    </ul>
                </li>

                <li class="submenu">
                    <a href="#">
                        <i class="la la-crosshairs"></i>
                        <span> Goals </span>
                        <span class="menu-arrow"></span>
                    </a>
                    <ul style="display: none;">
                        <li><a href="goal-tracking.html"> Goal List </a></li>
                        <li><a href="goal-type.html"> Goal Type </a></li>
                    </ul>
                </li>
            </ul>
        </div>
    </div>
</div>
