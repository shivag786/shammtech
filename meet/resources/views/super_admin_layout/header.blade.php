<div class="header">

  <div class="header-left">
      <a href="{{URL::Current()}}" class="logo">
          <img src="{{$setting[8]->value}}/{{$setting[6]->value}}" alt="Logo">
          <span style="font-size: 18px; color: #03579e; font-weight: 600;">{{$setting[0]->value}}</span>
      </a>
      <a href="{{URL::Current()}}" class="logo logo-small">
          <img src="{{$setting[8]->value}}/{{$setting[6]->value}}" alt="Logo" width="30" height="30">
      </a>
  </div>

  <a href="javascript:void(0);" id="toggle_btn">
      <i class="fe fe-text-align-left"></i>
  </a>
  <div class="top-nav-search ">
    <h4 class="mt-3">{{Session::get('key')->name??'Admin'}}</h4>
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
                                        src="{{url('/')}}/med_store_panel/img/doctors/doctor-thumb-01.jpg">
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
                  <a href="{{url('/pending-request')}}">View all Notifications</a>
              </div>
          </div>
      </li>


      <li class="nav-item dropdown has-arrow">
          <a href="#" class="dropdown-toggle nav-link" data-bs-toggle="dropdown">
              <span class="user-img"><img class="rounded-circle" src="{{$setting[8]->value}}/{{$setting[6]->value}}"
                      width="31" alt="Ryan Taylor"></span>
          </a>
          <div class="dropdown-menu">
              <div class="user-header">
                  <div class="avatar avatar-sm">
                      <img src="{{$setting[8]->value}}/{{$setting[6]->value}}" alt="User Image"
                          class="avatar-img rounded-circle">
                  </div>
                  <div class="user-text">
                      <h6>{{Session::get('key')->name??'Admin'}}</h6>
                      <p class="text-muted mb-0">Admin</p>
                  </div>
              </div>
              <a class="dropdown-item admin-profile d-none" href="{{url('/logout')}}" >My Profile</a>
              <a class="dropdown-item settings d-none" href="{{url('/logout')}}">Settings</a>
              <a class="dropdown-item" href="{{url('logout')}}">Logout</a>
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
                    <a href="{{url('logout')}}"><i class="fe fe-home"></i> <span>Go TO Dashboard</span></a>
                </li>
                <li class="meeting-list">
                    <a href="{{url('/meeting-list')}}"><i class="fe fe-users"></i> <span>Meeting List</span></a>
                </li>
                <li class="batch-meeting-create">
                    <a href="{{url('/batch-meeting-create')}}"><i class="fe fe-users"></i> <span>Create Batch Meeting</span></a>
                </li>
                
          </ul>
      </div>
  </div>
</div>