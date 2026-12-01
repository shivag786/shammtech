@php
    $setting = DB::table('settings')->get();
    $url_L=url('/').'/'.$setting[6]->value;
@endphp
<!doctype html>
<html class="no-js" lang="en">


<head>
    @include('front_layout.head')
    @stack('css_scr_link')
</head>

<body>

    <div class="page-wrapper pbmit-bg-color-light">

        @include('front_layout.header')


        @yield('content')


        @include('front_layout.footer')

    </div>


    <div class="pbmit-search-overlay">
        <div class="pbmit-icon-close"></div>
        <div class="pbmit-search-outer">
            <form class="pbmit-site-searchform">
                <input type="search" class="form-control field searchform-s" name="s"
                    placeholder="Type Word Then Press Enter">
                <button type="submit"><i class="pbmit-base-icon-search-1"></i></button>
            </form>
        </div>
    </div>
    <div class="modal fade bg-dark" id="imageModal" tabindex="-1" aria-labelledby="imageModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title text-white" id="imageModalLabel">Our works</h5>
                    <button type="button" class="btn-close text-white" data-bs-dismiss="modal" aria-label="Close" style="background: white;color: black !important;
    text-align: center;opacity: 1; font-size: 21px;">X</button>
                </div>
                <div class="modal-body">
                    <button class="btn" id="prevBtn">&lt; Prev</button>
                    <img id="modalImage" src="" alt="Image" class="img-fluid mx-auto d-block">
                    <button class="btn" id="nextBtn">Next &gt;</button>
                </div>
            </div>
        </div>
    </div>


    @include('front_layout.script')
    @yield('script')    
</body>


</html>