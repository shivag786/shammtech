@php
    $setting=DB::table('about_us')->get();
@endphp
<!doctype html>
<html class="no-js" lang="en">
<head>
@include('layout_admin.head')
@stack('css_or_link')
</head>

<body>

  <div class="red"></div>
  @include('layout_admin.sidebar')


  <div class="all-content-wrapper">
    @include('layout_admin.header')
    @yield('content')
    

    @include('layout_admin.footer')
  </div>
@include('layout_admin.script')
@yield('script1')
</body>

@yield('script')

</html>