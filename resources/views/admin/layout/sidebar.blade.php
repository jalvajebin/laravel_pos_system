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
                        <li class="{{ Request::is('state*') ? 'mm-active' : '' }}"> <a href="{{ url('/state') }}"
                                key="t-full-calendar">State</a></li>

                    </ul>
                </li>
                @endcan
                @can('university-management-read')
                <li>
                    <a href="javascript: void(0);"
                        class="has-arrow waves-effect {{ Request::is('university-management*') ? 'mm-active' : '' }}">
                        <i class="bx bx-buildings"></i>
                        <span key="t-wrench">University Management</span>
                    </a>
                    <ul class="sub-menu" aria-expanded="false">
                        <li class="{{ Request::is('affiliations*') ? 'mm-active' : '' }}"><a
                                href="{{ url('/affiliations') }}" key="t-tui-calendar">Affiliations</a></li>
                        <li class="{{ Request::is('university-management*') ? 'mm-active' : '' }}"><a
                                href="{{ route('university.index') }}" key="t-tui-calendar">University</a></li>
                        <li class="{{ Request::is('gallery*') ? 'mm-active' : '' }}"> <a href="{{ url('/gallery') }}"
                                key="t-full-calendar">Gallery</a></li>
                        <li class="{{ Request::is('university-enquiry*') ? 'mm-active' : '' }}"><a
                                href="{{ url('/university-enquiry') }}" key="t-tui-calendar">Enquiries</a></li>
                        <li class="{{ Request::is('university-management/accommodation*') ? 'mm-active' : '' }}"><a
                                href="{{ route('accommodations') }}" key="t-tui-calendar">Accommodations</a></li>
                    </ul>
                </li>
                @endcan
                @can('course-management-read')
                <li>
                    <a href="javascript: void(0);"
                        class="has-arrow waves-effect {{ Request::is('course*') ? 'mm-active' : '' }}">
                        <i class="bx bx-book"></i>
                        <span key="t-wrench">Course Management</span>
                    </a>
                    <ul class="sub-menu" aria-expanded="false">
                        <li class="{{ Request::is('stream*') ? 'mm-active' : '' }}"><a href="{{ url('/stream') }}"
                                key="t-full-calendar">Specialisation</a></li>
                        <li class="{{ request()->path() == 'courses-type' ? 'mm-active' : '' }}"><a
                                href="{{ route('course_type') }}" key="t-full-calendar">Course Type</a></li>
                        <li class="{{ request()->path() == 'course' ? 'mm-active' : '' }}"><a
                                href="{{ url('/course') }}" key="t-tui-calendar">Courses</a></li>

                        <li class="{{ Request::is('enquiry*') ? 'mm-active' : '' }}"><a href="{{ url('/enquiry') }}"
                                key="t-tui-calendar">Enquiries</a></li>
                    </ul>
                </li>
                @endcan
                @can('course-application-read')
                <li>
                    <a href="{{ url('/admission') }}"
                        class="waves-effect {{ Request::is('admission*') ? 'mm-active' : '' }}">
                        <i class="bx bx-book-open"></i>
                        <!-- <span class="badge rounded-pill green float-end" key="t-new">3</span> -->
                        <span key="t-book-open">Course Application</span>
                    </a>
                </li>
                @endcan
                @can('service-management-read')
                <li>
                    <a href="{{ url('/service') }}"
                        class="waves-effect {{ Request::is('service*') ? 'mm-active' : '' }}">
                        <i class="bx bx-brightness"></i>
                        <span key="t-file-manager">Service Management</span>
                    </a>
                </li>
                @endcan


                @can('service-application-read')
                <li>
                    <a href="{{ url('/application-service') }}"
                        class="waves-effect {{ Request::is('application-service') ? 'mm-active' : '' }}">
                        <i class="bx bx-file"></i>
                        <span key="t-file">Services Application</span>
                    </a>
                </li>
                @endcan
                @can('App-Customer-read')
                <li>
                    <a href="{{ route('customer.index') }}"
                        class="waves-effect  {{ Request::is('customers*') ? 'mm-active' : '' }}">
                        <i class="bx bx-user"></i>
                        <span key="t-file-manager">App Customer</span>
                    </a>
                </li>
                @endcan

                 
                <li>
                    <a href="javascript: void(0);"
                        class="has-arrow waves-effect">
                        <i class="bx bx-flag"></i>
                        <span key="t-wrench">Peoples</span>
                    </a>
                    <ul class="sub-menu" aria-expanded="false">
                        <li class="{{ Request::is('suppliers*') ? 'mm-active' : '' }}"><a href="{{ url('/suppliers') }}"
                                key="t-tui-calendar">Suppliers</a></li>
                        <li class="{{ Request::is('customers*') ? 'mm-active' : '' }}"> <a href="{{ url('/customers') }}"
                                key="t-full-calendar">Customers</a></li>
                        <li class="{{ Request::is('user*') ? 'mm-active' : '' }}"> <a href="{{ url('/user') }}"
                                    key="t-full-calendar">Users</a></li>

                    </ul>
                </li>
               




                <li class="menu-title" key="t-pages">Setting</li>
                @can('settings-read')
                <li>
                    <a href="{{ route('warehouse.index') }}"
                        class="waves-effect">
                        <i class="bx bx-home"></i>
                        <span key="t-home">Warehouse</span>
                    </a>
                </li>
                <li>
                    <a href="{{ route('currency.index') }}"
                        class="waves-effect">
                        <i class="bx bx-dollar"></i>
                        <span key="t-dollar">Currencies</span>
                    </a>
                </li>
                <li>
                    <a href="{{ url('/role-permission') }}"
                        class="waves-effect">
                        <i class="bx bx-shield-quarter"></i>
                        <span key="t-shield-quarter">Role & Permission</span>
                    </a>
                </li>

                <li>
                    <a href="{{ route('settings.index') }}"
                        class="waves-effect">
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
                        <li><a href="{{ route('app.banner') }}" key="t-full-calendar">App Banner</a></li>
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