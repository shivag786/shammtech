@php
    $setting=DB::table('about_us')->get();
@endphp
<div class="left-sidebar-pro">
    <nav id="sidebar" class>
      <div class="sidebar-header">
        <a href="https://henryclasses.com/"><img src="{{$setting[0]->maindomain}}/{{$setting[0]->logo}}" alt="Logo" style="    height: 63px; width: 90px;" /></a>
        <strong><a href="https://henryclasses.com/"><img src="{{$setting[0]->maindomain}}/{{$setting[0]->logo}}" alt="Logo" style="    height: 63px; width: 90px;" /></strong>
      </div>
      <div class="left-custom-menu-adp-wrap comment-scrollbar">
        <nav class="sidebar-nav left-sidebar-menu-pro">
          <ul class="metismenu" id="menu1">
            <li class="dashboard">
              <a class="has-arrow" href="#">
                <span class="fa fa-home icon-wrap"></span>
                <span class="mini-click-non">Scholarship Question</span>
              </a>
              <ul class="submenu-angle" aria-expanded="true">
                <li>
                    <a title="Admin Dashboard" href="{{url('/')}}/upload-question">
                        <span  class="mini-sub-pro dashboard1">Upload By MSWord</span>
                    </a>
                </li>
                <li>
                    <a title="Question List" href="{{url('/')}}/upload-question-list">
                      <span  class="mini-sub-pro dashboard2">Question List</span>
                    </a>
                </li>
                
                
              </ul>
            </li>
            <li class="dpt">
              <a class="has-arrow" href="#">
                <span class="fa fa-table icon-wrap"></span>
                <span class="mini-click-non"> DPT Question</span>
              </a>
              <ul class="submenu-angle" aria-expanded="true">
                <li>
                    <a title="Admin Dashboard" href="{{url('/')}}/dpt-upload-question">
                        <span  class="mini-sub-pro dpt1">Upload By MSWord</span>
                    </a>
                </li>
                <li>
                    <a title="Question List" href="{{url('/')}}/dpp-create-question">
                      <span  class="mini-sub-pro dpt3">Create DPT Question </span>
                    </a>
                </li>
                <li>
                    <a title="Question List" href="{{url('/')}}/dpt-upload-question-list">
                      <span  class="mini-sub-pro dpt2">DPT Question List</span>
                    </a>
                </li>
                
                
              </ul>
            </li>
            
            

            
          </ul>
        </nav>
      </div>
    </nav>
  </div>