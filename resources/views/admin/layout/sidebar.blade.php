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
                <li>
                    <a href="javascript: void(0);"
                        class="has-arrow waves-effect {{ Request::is('category*') ? 'mm-active' : '' }}">
                        <i class='bx bx-list-ul'></i>
                        <span key="t-wrench">Category Management</span>
                    </a>
                    <ul class="sub-menu" aria-expanded="false">
                        <li class="{{ Request::is('category*') ? 'mm-active' : '' }}">
                            <a href="{{ route('admin.category.index') }}" key="t-tui-calendar">Category</a>
                        </li>
                    </ul>
                </li>
                <li>
                    <a href="javascript: void(0);"
                        class="has-arrow waves-effect {{ Request::is('product*') ? 'mm-active' : '' }}">
                        <i class='bx bxs-package' ></i>
                        <span key="t-package">Product Management</span>
                    </a>
                    <ul class="sub-menu" aria-expanded="false">
                        <li class="{{ Request::is('unit*') ? 'mm-active' : '' }}">
                            <a href="{{ route('admin.units.index') }}" key="t-tui-calendar">Units</a>
                        </li>
                        <li class="{{ Request::is('brand*') ? 'mm-active' : '' }}">
                            <a href="{{ route('admin.brand.index') }}" key="t-tui-calendar">Brands</a>
                        </li>
                        <li class="{{ Request::is('product*') ? 'mm-active' : '' }}">
                            <a href="{{ route('admin.product.index') }}" key="t-tui-calendar">Products</a>
                        </li>
                        <li class="{{ Request::is('print-barcode*') ? 'mm-active' : '' }}">
                            <a href="{{ route('admin.print.index') }}" key="t-tui-calendar">Print Barcode</a>
                        </li>
                    </ul>
                </li>
                <li class="{{ Request::is('quotation*') ? 'mm-active' : '' }}">
                    <a href="{{ route('admin.quotations.index') }}" class="waves-effect">
                        <i class="bx bx-flag"></i>
                        <span key="t-flag">Quotation</span>
                    </a>
                </li>
                <li>
                    <a href="javascript: void(0);"
                        class="has-arrow waves-effect {{ Request::is('category*') ? 'mm-active' : '' }}">
                        <i class='bx bx-purchase-tag'></i>
                        <span key="t-wrench">Purchases</span>
                    </a>
                    <ul class="sub-menu" aria-expanded="false">
                        <li>
                            <a href="{{ route('admin.purchases.index') }}" key="t-tui-calendar">Purchases</a>
                        </li>
                        <li>
                            <a href="{{ route('admin.purchase-returns.index') }}" key="t-tui-calendar">Purchases Returns</a>
                        </li>
                    </ul>
                </li>
                <li>
                    <a href="javascript: void(0);"
                        class="has-arrow waves-effect {{ Request::is('sale*') ? 'mm-active' : '' }}">
                        <i class="bx bx-cart"></i>
                        <span key="t-wrench">Sales</span>
                    </a>
                    <ul class="sub-menu" aria-expanded="false">
                        <li>
                            <a href="{{ route('admin.sales.index') }}" key="t-tui-calendar">Sales</a>
                        </li>
                        <li>
                            <a href="{{ route('admin.sale-returns.index') }}" key="t-tui-calendar">Sale Returns</a>
                        </li>
                    </ul>
                </li>
                <!-- <li>
                    <a href="{{ url('/admission') }}"
                        class="waves-effect {{ Request::is('admission*') ? 'mm-active' : '' }}">
                        <i class="bx bx-book-open"></i>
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
                </li> -->
                <li>
                    <a href="javascript: void(0);"
                        class="has-arrow waves-effect {{ Request::is('expense*') ? 'mm-active' : '' }}">
                        <i class="bx bx-wallet"></i>
                        <span key="t-wrench">Expenses</span>
                    </a>
                    <ul class="sub-menu" aria-expanded="false">
                        <li class="{{ Request::is('expenses*') ? 'mm-active' : '' }}">
                            <a href="{{ url('/expenses') }}" key="t-tui-calendar">Expenses</a>
                        </li>
                        <li class="{{ Request::is('expense-category*') ? 'mm-active' : '' }}">
                            <a href="{{ url('/expense-category') }}" key="t-full-calendar">Expenses Categories</a>
                        </li>
                    </ul>
                </li>
                <li>
                    <a href="javascript: void(0);" class="has-arrow waves-effect">
                        <i class='bx bxs-user'></i>
                        <span key="t-wrench">Peoples</span>
                    </a>
                    <ul class="sub-menu" aria-expanded="false">
                        <li class="{{ Request::is('suppliers*') ? 'mm-active' : '' }}">
                            <a href="{{ url('/suppliers') }}" key="t-tui-calendar">Suppliers</a>
                        </li>
                        <li class="{{ Request::is('customers*') ? 'mm-active' : '' }}">
                            <a href="{{ url('/customers') }}" key="t-full-calendar">Customers</a>
                        </li>
                        <li class="{{ Request::is('user*') ? 'mm-active' : '' }}">
                            <a href="{{ url('/user') }}" key="t-full-calendar">Users</a>
                        </li>
                    </ul>
                </li>
                <li class="{{ Request::is('reports*') ? 'mm-active' : '' }}">
                    <a href="{{ route('admin.reports.index') }}" class="waves-effect">
                        <i class="bx bx-flag"></i>
                        <span key="t-flag">Reports</span>
                    </a>
                </li>
                {{-- <li>
                    <a href="javascript: void(0);"
                        class="has-arrow waves-effect {{ Request::is('reports*') ? 'mm-active' : '' }}">
                        <i class='bx bxs-package'></i>
                        <span key="t-package">Reports</span>
                    </a>
                    <ul class="sub-menu" aria-expanded="false">
                        <li class="{{ Request::is('sales*') ? 'mm-active' : '' }}">
                            <a href="{{ route('admin.reports.index') }}" key="t-tui-calendar">Sales</a>
                        </li>
                        <li class="{{ Request::is('brand*') ? 'mm-active' : '' }}">
                            <a href="{{ route('admin.brand.index') }}" key="t-tui-calendar">Sales Returns</a>
                        </li>
                        <li class="{{ Request::is('product*') ? 'mm-active' : '' }}">
                            <a href="{{ route('admin.product.index') }}" key="t-tui-calendar">Purchase</a>
                        </li>
                        <li class="{{ Request::is('print-barcode*') ? 'mm-active' : '' }}">
                            <a href="{{ route('admin.print.index') }}" key="t-tui-calendar">Purchase Returns</a>
                        </li>
                    </ul>
                </li> --}}
                <li class="menu-title" key="t-pages">Setting</li>

                <li class="{{ Request::is('country*') ? 'mm-active' : '' }}">
                    <a href="{{ url('/country') }}" class="waves-effect">
                        <i class="bx bx-flag"></i>
                        <span key="t-flag">Country</span>
                    </a>
                </li>
                <li class="{{ Request::is('warehouse*') ? 'mm-active' : '' }}">
                    <a href="{{ route('warehouse.index') }}" class="waves-effect">
                        <i class="bx bx-home"></i>
                        <span key="t-home">Warehouse</span>
                    </a>
                </li>
                <li class="{{ Request::is('currency*') ? 'mm-active' : '' }}">
                    <a href="{{ route('currency.index') }}" class="waves-effect">
                        <i class="bx bx-dollar"></i>
                        <span key="t-dollar">Currencies</span>
                    </a>
                </li>
                <li class="{{ Request::is('role-permission*') ? 'mm-active' : '' }}">
                    <a href="{{ url('/role-permission') }}" class="waves-effect">
                        <i class="bx bx-shield-quarter"></i>
                        <span key="t-shield-quarter">Role & Permission</span>
                    </a>
                </li>
                <li class="{{ Request::is('settings*') ? 'mm-active' : '' }}">
                    <a href="{{ route('settings.index') }}" class="waves-effect">
                        <i class="bx bx-cog"></i>
                        <span key="t-cog">App Settings</span>
                    </a>
                </li>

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
