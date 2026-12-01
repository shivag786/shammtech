@php
    $setting=DB::table('about_us')->get();
@endphp
  <meta charset="utf-8">
  <meta http-equiv="x-ua-compatible" content="ie=edge">
  <title>@yield('template_title')</title>
  <meta name="description" content>
  <meta name="viewport" content="width=device-width, initial-scale=1">

  <link href="{{$setting[0]->maindomain}}/{{$setting[0]->logo}}" rel="icon">
   <link href="https://fonts.googleapis.com/css?family=Roboto:100,300,400,700,900" rel="stylesheet">

  <style id="" media="all">
    @font-face {
      font-family: 'Roboto';
      font-style: normal;
      font-weight: 100;
      font-display: swap;
      src: url({{url('/')}}/assets_new/css/fonts/KFOkCnqEu92Fr1MmgVxIIzc.ttf) format('truetype');
    }

    @font-face {
      font-family: 'Roboto';
      font-style: normal;
      font-weight: 300;
      font-display: swap;
      src: url({{url('/')}}/assets_new/css/fonts/KFOlCnqEu92Fr1MmSU5fBBc9.ttf) format('truetype');
    }

    @font-face {
      font-family: 'Roboto';
      font-style: normal;
      font-weight: 400;
      font-display: swap;
      src: url({{url('/')}}/assets_new/css/fonts/KFOmCnqEu92Fr1Mu4mxP.ttf) format('truetype');
    }

    @font-face {
      font-family: 'Roboto';
      font-style: normal;
      font-weight: 700;
      font-display: swap;
      src: url({{url('/')}}/assets_new/css/fonts/KFOlCnqEu92Fr1MmWUlfBBc9.ttf) format('truetype');
    }

    @font-face {
      font-family: 'Roboto';
      font-style: normal;
      font-weight: 900;
      font-display: swap;
      src: url({{url('/')}}/assets_new/css/fonts/KFOlCnqEu92Fr1MmYUtfBBc9.ttf) format('truetype');
    }
  </style>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">

  <link rel="stylesheet" href="{{url('/')}}/assets_new/css/bootstrap.min.css">

  <link rel="stylesheet" href="{{url('/')}}/assets_new/css/font-awesome.min.css">

  <link rel="stylesheet" href="{{url('/')}}/assets_new/css/owl.carousel.css">
  <link rel="stylesheet" href="{{url('/')}}/assets_new/css/owl.theme.css">
  <link rel="stylesheet" href="{{url('/')}}/assets_new/css/owl.transitions.css">

  <link rel="stylesheet" href="{{url('/')}}/assets_new/css/animate.css">

  <link rel="stylesheet" href="{{url('/')}}/assets_new/css/normalize.css">

  <link rel="stylesheet" href="{{url('/')}}/assets_new/css/meanmenu.min.css">

  <link rel="stylesheet" href="{{url('/')}}/assets_new/css/main.css">

  <link rel="stylesheet" href="{{url('/')}}/assets_new/css/educate-custon-icon.css">

  <link rel="stylesheet" href="{{url('/')}}/assets_new/css/morrisjs/morris.css">

  <link rel="stylesheet" href="{{url('/')}}/assets_new/css/scrollbar/jquery.mCustomScrollbar.min.css">

  <link rel="stylesheet" href="{{url('/')}}/assets_new/css/metisMenu/metisMenu.min.css">
  <link rel="stylesheet" href="{{url('/')}}/assets_new/css/metisMenu/metisMenu-vertical.css">

  <link rel="stylesheet" href="{{url('/')}}/assets_new/css/calendar/fullcalendar.min.css">
  <link rel="stylesheet" href="{{url('/')}}/assets_new/css/calendar/fullcalendar.print.min.css">

  <link rel="stylesheet" href="{{url('/')}}/assets_new/css/editor/select2.css">
  <link rel="stylesheet" href="{{url('/')}}/assets_new/css/editor/datetimepicker.css">
  <link rel="stylesheet" href="{{url('/')}}/assets_new/css/editor/bootstrap-editable.css">
  <link rel="stylesheet" href="{{url('/')}}/assets_new/css/editor/x-editor-style.css">

  <link rel="stylesheet" href="{{url('/')}}/assets_new/css/data-table/bootstrap-table.css">
  <link rel="stylesheet" href="{{url('/')}}/assets_new/css/data-table/bootstrap-editable.css">

  <link rel="stylesheet" href="{{url('/')}}/assets_new/css/style.css">

  <link rel="stylesheet" href="{{url('/')}}/assets_new/css/responsive.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-sweetalert/1.0.1/sweetalert.css"  />

  <script src="{{url('/')}}/assets_new/js/vendor/modernizr-2.8.3.min.js"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-sweetalert/1.0.1/sweetalert.min.js" ></script>
  <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
  <link rel="stylesheet" type="text/css" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/css/toastr.min.css">
	<script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/js/toastr.min.js"></script>
  <meta name="robots" content="noindex, nofollow">
  <style>
    .header-top-area {
      left: 231px;
}
    .d-none{
      display: none !important;
    }
    .v-none
    {
      visibility: hidden !important;
    }
    #sidebar {
    background: #fff;
    padding: 7px;
    margin-top: 25px;
    margin-left: 25px;
    border-radius: 10px;
    padding-top: 18px;
}
.span1-active:hover {
    color: white !important;
    font-weight: 700;
}
.sidebar-nav .metismenu a {
    position: relative;
    display: block;
    padding: 13px 30px;
    color: #444;
    outline-width: 0;
    transition: all .3s ease-out;
    font-size: 16px;
    font-weight: 400;
}
.all-content-wrapper {
    margin-left: 274px;
    transition: all .3s;
    background: #f1f1f7;
}
html, body {
    height: 100%;
    font-family: roboto,sans-serif;
    font-weight: 400;
    background: #f1f1f7;
}
.header-top-area {
    background: #e6141e;
}
.red {
    background: #e6141e;
    height: 45%;
    width: 100%;
    /* z-index: 99999; */
    position: fixed;
}
.breadcome-heading .form-control, .sr-input-func .form-control:focus {
    border: 1px solid #ececec;
    font-size: 14px;
    height: 34px;
    color: #303030;
    padding-left: 20px;
    padding-right: 40px;
    background: rgb(255 255 255);
    box-shadow: none;
    border-radius: 3px;
    width: 195px;
    /* margin-left: -27px; */
}
.sidebar-nav {
    background: #fff;
    padding-top: 22px;
}
.sparkline13-list
{
  border-radius: 4px;
}
thead tr
{
  background-color: #666678;
    color: white;
}
.header-right-info ul.header-right-menu li .notification-author {
    left: -232px;
}
.header-right-info ul.header-right-menu li .author-log {
    left: -143px;
}
.header-right-info ul.header-right-menu li .author-message-top {
    left: -196px;
}
.sidebar-nav .metismenu a:hover, .sidebar-nav .metismenu a:focus, .sidebar-nav .metismenu a:active {
    color: #fff;
    text-decoration: none;
    background: #e12503 !important;
    border-radius: 10px;
}
.indicator-nt {
    position: absolute;
    height: 11px;
    width: 11px;
    background: #02ff39;
    border-radius: 50%;
    top: -5px;
    right: -7px;
}
.indicator-ms {
    position: absolute;
    height: 11px;
    width: 11px;
    background: #0bf403;
    border-radius: 50%;
    top: -5px;
    right: -7px;
}
.a-active {
    color: #fff !important;
    text-decoration: none;
    background: #e12503 !important;
    border-radius: 10px;
}
.span-active
{
    color: #fff !important;
}
.span1-active
{
    color: red;
    font-weight: 700;
}
.sidebar-nav .metismenu a:hover, .sidebar-nav .metismenu a:focus, .sidebar-nav .metismenu a:active {
    color: #fff;
    text-decoration: none;
    background: #e12503 !important
    border-radius: 10px;
    font-weight: 700;
}
.br-4
{
    border-radius: 4px;
}
.product-buttons button {
    /*border: none;*/
     background: #666678 !important;
    }
    .course-des1 span
    {
        text-transform: uppercase;
    }
    .text-white
    {
        color:white !important;
    }
    .sidebar-nav {
    background: #fff;
    padding-top: 0px;
}
.sidebar-nav .metismenu a:hover, .sidebar-nav .metismenu a:focus, .sidebar-nav .metismenu a:active {
    color: #fff;
    text-decoration: none;
    background: #57160a !important;
    border-radius: 10px;
}
@media (max-width: 767px)
{
  .all-content-wrapper {
    margin-left: 0;
    }
    .header-right-info .navbar-nav {
        float: unset;
        text-align: center;
        margin: 0 auto;
        max-width: 360px;
    }
    .header-top-area {
        /* left: 231px; */
        left: 0px;
    }
    .red {
   
        height: 70%;
    
    }
}

  </style>
<style>
  .toast_container{
  font-family: 'Poppins', sans-serif;
  padding:3rem;
  margin:0 auto;
  width:700px;
  height:500px;
/*  border-radius:0.5rem;*/
  background-color:#edf1fd !important;
}
.toast-success,.toast-info,.toast-warning,.toast-error{
  width:400px !important;
   font-family: 'Poppins', sans-serif;
   font-size:0.75rem;
   border-radius:1rem !important;
  background-color:#edf1fd !important;
  color:#01081e !important;
  border-color:transparent !important;
  opacity: 1 !important;
}
.toast-close-button
{
  color: black !important;
}
/*change close button design customize*/
.closebtn{
  width:25px;
  height:25px;
  border-radius:50%;
  background-color:#ccd7fc !important;
}

.closebtn>i{
  color:#000617;
  font-weight:500;
}

#toast-container>.toast-success {
  background-image:  url('data:image/png;base64,iVBORw0KGgoAAAANSUhEUgAAABwAAAAcCAYAAAByDd+UAAAACXBIWXMAAAsTAAALEwEAmpwYAAAAAXNSR0IArs4c6QAAAARnQU1BAACxjwv8YQUAAAKLSURBVHgBzZZNbtpAFMffjMFRQY28hFKpzg1gGZFKWGkqdZX2BHVOUHIC4AQ0J6g5QZVVpDTUqC10V3GDelGqSF3UG1cqgZm+GYIVbPAHoCp/CWY89sxP78289wbgP4tAShW+XugwyeiiP6Xc/VV9PkwzPxao2e+1fHbXBEqOgfEyztDCq5AecN4ZVQ+tuPUigY8H9hvOWHMpZLkc/LWiwEuBwqqcqrUJMBPWk+WN6alrGG4sULpQfWjjqzJsJDL0xsQIQmnws7y6294cJsTLeZW1g6MLwFK/a2JjwvZkFgfd+kogqgFbFuXQ0GxbCwFvrdNhHXHew3+Lz05pUNqD7MQMAYGT17AebTg6eGZMx+PWqhijVDme9zP+KOE1SItCixhVXom+oqp4sld4iHP/EEoLS/3LcsSqrnQVtsFXaFHret9wHvXtBkRvh1b81n3iA6eMrM4kBNw/Y1qZKrSyuEf8TGSUwucPNUwQTYiR4rE9HxgjPb/DGsISytiJRCHYyynNgn2hK5S+gxSaATMZJ/IrDvXip6uXP54e9QjjZ4xSw60YLu5bnCt9/cXKIlr/YGFY/MYmKkm7eBIr18YLRzzIxM7ZW0godL9k3Q2LuLqmKTs70n3ClbKKJBWRcQqLQJiex07kvFYafLRlCCQvWcKYjs+ed3RMPzcq+w6QYqEkLDxgP6uHe/Nn30JHlBEOLdiyRKwGnhdV+nJl4ZVhzTQXkoWH5eTuQCgOszdKXRRP2Fh86OXoaXA0BBSuzWKlFpciWJvFO5gYZKwGX0VeokTJwk1vkKRlS+Zb1hodHK2Mz0T3UlkrRflaVlEkhOMWkHMvT61lVqUGLsIvy+Q22WcyE8fZn2Wee6t/lXrvcWjggekAAAAASUVORK5CYII=')!important;
}

#toast-container>.toast-info {
  background-image: url('data:image/png;base64,iVBORw0KGgoAAAANSUhEUgAAABwAAAAcCAYAAAByDd+UAAAACXBIWXMAAAsTAAALEwEAmpwYAAAAAXNSR0IArs4c6QAAAARnQU1BAACxjwv8YQUAAAJaSURBVHgBvVZNbtNQEJ55idd4hSphKnOCkhM0PQHpCUhuADsWLTgkQuwQJyCcoOEEpSfAnKBW6cK0m6wb+U1nXu04bdLkTRT1kxLnOR5/b/7eNwge2Dn61ybEN4agbRFiBAjlPgFM+HfK1xSJfuXDl7/XvQtXEh1fdvnyiT8xeAEzgKKfD3ZHjz6xlOjDeYzN4IQQXsNGYOLpzUH+9VX28B+zQPbx8i0FwZ/NyQQUI7/j+dFFZ2Er8wt5wKA5gW0CoZt/jn7WyxISRvGsKojt8cGEptNWFd46pEFw6kfG+SE6KBrQ4kW27mmu4FDqoVo7wrIaY/AB2Z6U/3USpZbsey8Troed44vujBDuSt8LSDgrJs63IvwNx4HS1IB46msmObEAfUR8RkTvVDnnVDTZoEPgD5cTgG9svPrUWG7babLZntJowl8Ze5hKv/Gttr817htdg+MIucT/D6NWPnjR4/PzLyhg+Bw2ur6jLrfPj9lKH53QgBI07xVqwnkH43KiACKlcnXVrYRUuOHvTGNUFMYRsj6qD3fRTWMsnfkayA6vv0RpudoHJSQdEtKxtwHvsGZ3LaECb3hsyrEg8zGoCiZMzkMkrV5iJlxVlfa9TCym9W5xLB/wRuE4HGE+iEZ8AKRrbRpl3ibirf1OQJ5esnflnFMLcMICXGxfgN1k12ABTh4IsNxA8NM3FaHoZ1IPU/dOGnGbRfVQexgsJXLvsL2r4e69PC8fEzm8UASikTFsAK7glJrTw3nPVhLOiJ9qEF4gllGfxZPbYE/kbH7UF23kX2fS1D6j/i3BTfaqkKQ1ngAAAABJRU5ErkJggg==')!important;
}
#toast-container>.toast-warning {
  background-image:  url('data:image/png;base64,iVBORw0KGgoAAAANSUhEUgAAABwAAAAcCAYAAAByDd+UAAAACXBIWXMAAAsTAAALEwEAmpwYAAAAAXNSR0IArs4c6QAAAARnQU1BAACxjwv8YQUAAAHbSURBVHgBxZZPTsJAFMa/NxDEjYJE1/UGcgOP4BEwARNXeAP0BMSVCzWNJxBPIDfQG8COhSSwJBH7fFNbaKV/ZsA/vwVppzPz5Zt58zHAH0OwZOCisjNHgxWmBYVe9RRTm/FWgiMXzpZHz/LoBE1DUly3EVWwoOSpTkRM43hzXMACY4eBu0HCp6m4PDR1aeywzOSmfKrYuDQSHN9LkTCOFw3Mr/I7DF9JUXt0E1vqzQQVqBN5ne41UdfFop+DtkqppDpmc+Wg3SFeKL5IsGeLfSNw4+02sgrrCn5zl0mhkN83U3DiqjZgtjc+ss95LlMF9TFgj63OmCbPZapgGZbuQsRlsO/mguu6W05KnYlkbvK3BIII24TUyFsR1O50iWNDdBgkuVwR/AF3IYmRFwtvXdIF5f/9ZOGH9UwmlDB/0RPn9Y0Ge8yhiLnIp8IiZCDm9/U81Y02LBzqUpbqMhG0Zv7B9YMz6MBfOrSJMDkyV8z8YNq/WKTuUgeJAZ2hxk+1Fi5rTTSIuWc2Zhl5Sh8DG3dQtLuYh+jIdFgYeTS+w4kieoQdQ3wVTF7RxNhmdopSNlaDAhyswexd8kDfLRG5LvwWUmTX1XO5VoYNemmJYbwnNnhAf7+FPv6DT2e/n0VFnPgUAAAAAElFTkSuQmCC')!important;
}
#toast-container>.toast-error {
  background-image:  url('data:image/png;base64,iVBORw0KGgoAAAANSUhEUgAAABwAAAAcCAYAAAByDd+UAAAACXBIWXMAAAsTAAALEwEAmpwYAAAAAXNSR0IArs4c6QAAAARnQU1BAACxjwv8YQUAAAIlSURBVHgB3VbBbtNAEH2zTugFFIPgwAlzA4mK8AdrvgC+APiSKl/S9AvoH8SfEEQP3PCNAwjcA6IQeYcdYxtvbK/jNr30SVG86519npk3swvcdNCuC7880dF0Ck1QzxVMKHMGKmOYD5sNkoefknSXfQYJvz7TekJ0xIAe2CjJwSf3PybLgXXd+BzpcHZHHQP8CiPAoOWfjVn0edxJKOE7mNLKPka4HNLfG467SOkayGpSCvjF3XWSNSfV9qpbU3W0BzJBxLmkxIXj4bdD/VaBjrFH5Mzxg7MkqcaOhwHwBuOR+V4GVuHNcU0oubMK032GNh+P5Wdjsq4nGet6vh/619OXj1qEUtQeI/EiswJISXFckArZhGMRxcUFvPhJJm4REmPusQnZ0OrHXIdCIKQVmdTrwYTee2xBStV7T/7PIvQZWY/mJWlcSb1oDrdtCZH3Y6HIzOpnjIFxh2E4eofGcvarrZkz8awZXkdIXd/J6rxFyH6jzJK9rsgkjNs5hac8mMy6RRgESDyEECU6OStzKuVk30lwezXQ3NvpNN8Pte2h/bVYeuEX1zYYyb2zVbssBDljMWA+jszCEJ80xw7hv57Hp9gTCLzcPpBboqYA7+xfiqsjtc25FbEWYaG6oFBdiiuQyR7SCgcJS9LCgOHGfxfYMJ6WB2/a/X4AxRnJ9tgir3oLNdpL1KJ59l2KsIIt8ijP7TWRixqcldbn0jDGXBNvPv4C3QjuTqveJGAAAAAASUVORK5CYII=')!important;
}
</style>
<script>
  toastr.options = {
				'closeButton': true,
				'debug': false,
				'newestOnTop': true,
				'progressBar': false,
				'positionClass': 'toast-top-right',
				'preventDuplicates': false,
				'showDuration': '1000',
				'hideDuration': '1000',
				'timeOut': '5000',
				'extendedTimeOut': '1000',
				'showEasing': 'swing',
				'hideEasing': 'linear',
				'showMethod': 'fadeIn',
				'hideMethod': 'fadeOut',
			}

</script>