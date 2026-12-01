@php
    $setting = DB::table('settings')->get();
    $url_L=url('/').'/'.$setting[6]->value;
@endphp
<!doctype html>
<html class="no-js" lang="en">


<head>
    @include('new_front_layout.head')
    @stack('css_scr_link')
</head>

<body>

    <div class="page-wrapper pbmit-bg-color-light">

        @include('new_front_layout.header')


        @yield('content')


        @include('new_front_layout.footer')

    </div>
    @include('new_front_layout.script')
    @yield('script')    
</body>


</html>