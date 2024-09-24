<div class="vertical-menu">

    <div data-simplebar class="h-100">

        <!--- Sidemenu -->
        <div id="sidebar-menu">
            <!-- Left Menu Start -->
            <ul class="metismenu list-unstyled" id="side-menu">
                <li class="menu-title" key="t-menu">Menu</li>

                <li>
                    <a href="{{ url('/dashboard') }}"
                        class="waves-effect {{ Request::is('dashboard*') ? 'mm-active' : '' }}">
                        <i class="bx bx-home-circle"></i>
                        <span key="t-dashboards">Dashboards</span>
                    </a>
                </li>
                <li class="menu-title" key="t-apps">Apps</li>
                @can('country-management-read')
                    <li>
                        <a href="javascript: void(0);"
                            class="has-arrow waves-effect {{ Request::is('country*') ? 'mm-active' : '' }}">
                            <i class="bx bx-flag"></i>
                            <span key="t-wrench">Country Management</span>
                        </a>
                        <ul class="sub-menu" aria-expanded="false">
                            <li class="{{ Request::is('country*') ? 'mm-active' : '' }}"><a href="{{ url('/country') }}"
                                    key="t-tui-calendar">Country</a></li>
                        </ul>
                    </li>
                @endcan

                <li>
                    <a href="javascript: void(0);"
                        class="has-arrow waves-effect {{ Request::is('category*') ? 'mm-active' : '' }}">
                        <i class="bx bx-flag"></i>
                        <span key="t-wrench">Category Management</span>
                    </a>
                    <ul class="sub-menu" aria-expanded="false">
                        <li class="{{ Request::is('category*') ? 'mm-active' : '' }}"><a
                                href="{{ route('admin.category.index') }}" key="t-tui-calendar">Category</a></li>

                    </ul>
                </li>
                <li>
                    <a href="javascript: void(0);"
                        class="has-arrow waves-effect {{ Request::is('product*') ? 'mm-active' : '' }}">
                        <i class="bx bxs-box"></i>
                        <span key="t-wrench">Product Management</span>
                    </a>
                    <ul class="sub-menu" aria-expanded="false">
                        <li class="{{ Request::is('unit*') ? 'mm-active' : '' }}"><a
                            href="{{ route('admin.units.index') }}" key="t-tui-calendar">Units</a></li>
                            <li class="{{ Request::is('brand*') ? 'mm-active' : '' }}"><a
                                href="{{ route('admin.brand.index') }}" key="t-tui-calendar">Brands</a></li>
                        <li class="{{ Request::is('product*') ? 'mm-active' : '' }}"><a
                                href="{{ route('admin.product.index') }}" key="t-tui-calendar">Products</a></li>
                        

                    </ul>
                </li>
                <li>
                    <a href="{{ url('/admission') }}"
                        class="waves-effect {{ Request::is('admission*') ? 'mm-active' : '' }}">
                        <i class="bx bx-book-open"></i>
                        <!-- <span class="badge rounded-pill green float-end" key="t-new">3</span> -->
                        <span key="t-book-open">Course Application</span>
                    </a>
                </li>
                <li>
                    <a href="{{ url('/service') }}"
                        class="waves-effect {{ Request::is('service*') ? 'mm-active' : '' }}">
                        <i class="bx bx-brightness"></i>
                        <span key="t-file-manager">Service Management</span>
                    </a>
                </li>
                <li>
                    <a href="{{ url('/application-service') }}"
                        class="waves-effect {{ Request::is('application-service') ? 'mm-active' : '' }}">
                        <i class="bx bx-file"></i>
                        <span key="t-file">Services Application</span>
                    </a>
                </li>
                <li>
                    <a href="javascript: void(0);"
                        class="has-arrow waves-effect {{ Request::is('expense*') ? 'mm-active' : '' }}">
                        <i class="bx bx-wallet"></i>
                        <span key="t-wrench">Expenses</span>
                    </a>
                    <ul class="sub-menu" aria-expanded="false">
                        <li class="{{ Request::is('expenses*') ? 'mm-active' : '' }}"><a href="{{ url('/expenses') }}"
                                key="t-tui-calendar">Expenses</a></li>
                        <li class="{{ Request::is('expense-category*') ? 'mm-active' : '' }}"> <a href="{{ url('/expense-category') }}"
                                key="t-full-calendar">Expenses Categories</a></li>

                    </ul>
                </li>
                <li>
                    <a href="javascript: void(0);" class="has-arrow waves-effect">
                        <i class="bx bx-flag"></i>
                        <span key="t-wrench">Peoples</span>
                    </a>
                    <ul class="sub-menu" aria-expanded="false">
                        <li class="{{ Request::is('suppliers*') ? 'mm-active' : '' }}"><a
                                href="{{ url('/suppliers') }}" key="t-tui-calendar">Suppliers</a></li>
                        <li class="{{ Request::is('customers*') ? 'mm-active' : '' }}"> <a
                                href="{{ url('/customers') }}" key="t-full-calendar">Customers</a></li>
                        <li class="{{ Request::is('user*') ? 'mm-active' : '' }}"> <a href="{{ url('/user') }}"
                                key="t-full-calendar">Users</a></li>

                    </ul>
                </li>


                <li class="menu-title" key="t-pages">Setting</li>
                @can('settings-read')
                    <li>
                        <a href="{{ route('warehouse.index') }}" class="waves-effect">
                            <i class="bx bx-home"></i>
                            <span key="t-home">Warehouse</span>
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('currency.index') }}" class="waves-effect">
                            <i class="bx bx-dollar"></i>
                            <span key="t-dollar">Currencies</span>
                        </a>
                    </li>
                    <li>
                        <a href="{{ url('/role-permission') }}" class="waves-effect">
                            <i class="bx bx-shield-quarter"></i>
                            <span key="t-shield-quarter">Role & Permission</span>
                        </a>
                    </li>

                    <li>
                        <a href="{{ route('settings.index') }}" class="waves-effect">
                            <i class="bx bx-cog"></i>
                            <span key="t-cog">App Settings</span>
                        </a>
                    </li>
                    <!-- <li>
                                        <a href="javascript: void(0);" class="has-arrow waves-effect">
                                            <i class="bx bx-wrench"></i>
                                            <span key="t-wrench">Setting</span>
                                        </a>
                                        <ul class="sub-menu" aria-expanded="false">
                                            <li><a href="{{ url('/role-permission') }}" key="t-tui-calendar">Role</a></li>
                                            <li><a href="{{ url('/user') }}" key="t-full-calendar">User</a></li>
                                            <li><a href="{{ route('customer.index') }}" key="t-full-calendar">App Customer</a></li>
                                            {{-- <li><a href="{{ route('app.banner') }}" key="t-full-calendar">App Banner</a></li> --}}
                                        </ul>
                                    </li> -->
                @endcan
                <li>
                    <a href="/logout" class="waves-effect">
                        <i class="bx bx-log-out"></i>
                        <span>Logout</span>
                    </a>
                </li>
            </ul>
        </div>
    </div>
</div>
