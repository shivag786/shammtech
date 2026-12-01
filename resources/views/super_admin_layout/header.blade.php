<div class="header">

    <div class="header-left">
        <a href="{{url('/admin/dashboard')}}" class="logo">
            <img src="{{ url('/') }}/{{ $setting[6]->value }}" alt="Logo">
            <span style="font-size: 18px; color: #03579e; font-weight: 600;">{{ $setting[0]->value }}</span>
        </a>
        <a href="{{url('/admin/dashboard')}}" class="logo logo-small">
            <img src="{{ url('/') }}/{{ $setting[6]->value }}" alt="Logo" width="30" height="30">
        </a>
    </div>

    <a href="javascript:void(0);" id="toggle_btn">
        <i class="fe fe-text-align-left"></i>
    </a>
    <div class="top-nav-search ">
        <h4 class="mt-3">{{ Session::get('key')->name ?? 'Admin' }}</h4>
        <form class="d-none">
            <input type="text" class="form-control" placeholder="Search here">
            <button class="btn" type="submit"><i class="fa fa-search"></i></button>
        </form>
    </div>

    <a class="mobile_btn" id="mobile_btn">
        <i class="fa fa-bars"></i>
    </a>


    <ul class="nav user-menu">

        <li class="nav-item dropdown noti-dropdown">
            <a href="#" class="dropdown-toggle nav-link" data-bs-toggle="dropdown">
                <i class="fe fe-bell"></i> <span class="badge rounded-pill bell_mess">0</span>
            </a>
            <div class="dropdown-menu notifications">
                <div class="topnav-dropdown-header">
                    <span class="notification-title">Notifications</span>
                    <a href="javascript:void(0)" class="clear-noti"> Clear All </a>
                </div>
                <div class="noti-content">
                    <ul class="notification-list live-noti-list">
                        <li class="notification-message">
                            <a href="#">
                                <div class="notify-block d-flex">
                                    <span class="avatar avatar-sm flex-shrink-0">
                                        <img class="avatar-img rounded-circle" alt="User Image"
                                            src="{{ url('/') }}/med_store_panel/img/doctors/doctor-thumb-01.jpg">
                                    </span>
                                    <div class="media-body flex-grow-1">
                                        <p class="noti-details"><span class="noti-title">Dr. Ruby Perrin</span>
                                            Schedule <span class="noti-title">her appointment</span></p>
                                        <p class="noti-time"><span class="notification-time">4 mins ago</span>
                                        </p>
                                    </div>
                                </div>
                            </a>
                        </li>

                    </ul>
                </div>
                <div class="topnav-dropdown-footer">
                    <a href="{{ url('/pending-request') }}">View all Notifications</a>
                </div>
            </div>
        </li>


        <li class="nav-item dropdown has-arrow">
            <a href="#" class="dropdown-toggle nav-link" data-bs-toggle="dropdown">
                <span class="user-img"><img class="rounded-circle" src="{{ url('/') }}/{{ $setting[6]->value }}"
                        width="31" alt="Ryan Taylor"></span>
            </a>
            <div class="dropdown-menu">
                <div class="user-header">
                    <div class="avatar avatar-sm">
                        <img src="{{ url('/') }}/{{ $setting[6]->value }}" alt="User Image"
                            class="avatar-img rounded-circle">
                    </div>
                    <div class="user-text">
                        <h6>{{ Session::get('key')->name ?? 'Admin' }}</h6>
                        <p class="text-muted mb-0">Admin</p>
                    </div>
                </div>
                <a class="dropdown-item admin-profile" href="{{ url('/admin-profile') }}">My Profile</a>
                <a class="dropdown-item settings" href="{{ url('/admin/settings') }}">Settings</a>
                <a class="dropdown-item" href="{{ url('logout') }}">Logout</a>
            </div>
        </li>

    </ul>

</div>


<div class="sidebar" id="sidebar">
    <div class="sidebar-inner slimscroll">
        <div id="sidebar-menu" class="sidebar-menu">
            <ul>
                <li class="menu-title">
                    <span>ADMIN</span>
                </li>
                <li class="dashboard dd">
                    <a href="{{url('/admin/dashboard')}}"><i class="fe fe-home"></i> <span>Dashboard</span></a>
                </li>
                 <li class="contact-list">
                    <a href="{{ url('/admin/contact-list') }}"><i class="fe fe-users"></i>
                        <span>Contact List</span></a>
                </li>
                <li class="testinomial-list">
                    <a href="{{ url('/admin/testinomial-list') }}"><i class="fe fe-users"></i>
                        <span>Testinomial</span></a>
                </li>
                <li class="submenu">
                    <a href="#" class="sm blog-list add-blog edit-blog add-blog-categories edit-blog-categories blog-category-list"><i
                            class="fa fa-blog"></i> <span> Blogs</span> <span class="menu-arrow"></span></a>
                    <ul style="display: none;">
                        <li><a class="add-blog-categories" href="{{ url('/admin/add-blog-categories') }}">Add Blog Categories</a></li>
                        <li><a class="add-blog" href="{{ url('/admin/add-blog') }}">Add Blog</a></li>
                    </ul>
                </li>
                <li class="submenu">
                    <a href="#" class="sm update-limit quality-logs"><i class="fa-solid fa-file-lines"></i> <span> Quality Logs & limit</span> <span class="menu-arrow"></span></a>
                    <ul style="display: none;">
                        <li><a class="update-limit" href="{{ url('/admin/update-limit') }}">Fetch Limit</a></li>
                        <li><a class="quality-logs" href="{{ url('/admin/quality-logs') }}">Logs</a></li>
                    </ul>
                </li>
                <li class="service-list service-add service-edit">
                    <a href="{{ url('/admin/service-list') }}"><i class="fe fe-gear"></i>
                        <span>Service Management</span></a>
                </li>
                <li class="user-management">
                    <a href="{{ url('/admin/user-management') }}"><i class="fe fe-user"></i>
                        <span>User Management</span></a>
                </li>
                <li class="team-management">
                    <a href="{{ url('/admin/team-management') }}"><i class="fe fe-users"></i>
                        <span>Team Management</span></a>
                </li>
                <li class="bulk-email">
                    <a href="{{ url('/admin/bulk-email') }}"><i class="fa fa-envelope"></i>
                        <span>Bulk Email</span></a>
                </li>
                <li class="submenu">
                    <a href="#" class="sm portfolio-category-list add-service-category portfolio-category-edit portfolio-management portfolio-management-list works"><i
                            class="fa fa-gear"></i> <span> Portfolio</span> <span class="menu-arrow"></span></a>
                    <ul style="display: none;">
                        <li><a class="add-service-category" href="{{ url('/admin/add-service-category') }}">Add Portfolio Categories</a></li>
                        <li><a class="portfolio-category-list" href="{{ url('/admin/portfolio-category-list') }}">Portfolio Category List</a></li>
                        <li><a class="portfolio-management" href="{{ url('/admin/portfolio-management') }}">Portfolio Management</a></li>
                        <li><a class="portfolio-management-list" href="{{ url('/admin/portfolio-management-list') }}">Portfolio Management List</a></li>
                    </ul>
                </li>
                <li class="submenu">
                    <a href="#" class="sm settings admin-add-new-page admin-banners manage-language"><i
                            class="fe fe-vector"></i> <span> Settings</span> <span class="menu-arrow"></span></a>
                    <ul style="display: none;">
                        {{-- <li>
                            <a href="{{ url('/admin-banners') }}" class="admin-banners"> Banners Management </a>
                        </li>
                        <li><a class="manage-language" href="{{ url('/admin/manage-language') }}">Language
                                Management</a></li> --}}
                        <li><a class="settings" href="{{ url('/admin/settings') }}">Web Page Setting</a></li>
                        {{-- <li><a class="admin-add-new-page" href="{{ url('/admin-add-new-page') }}">Manage Pages</a>
                        </li> --}}
                    </ul>
                </li>
            </ul>
        </div>
    </div>
</div>
