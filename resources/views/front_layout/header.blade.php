<header class="site-header header-style-8">
    <div class="site-header-menu">
        <div class="container-fluid">
            <div class="row">
                <div class="col-md-12">
                    <div class="d-flex align-items-center justify-content-between">
                        <div class="d-flex align-items-center justify-content-between">
                            <div class="site-branding">
                                <a href="{{url('/')}}/">
                                    <img class="logo-img" alt="coworking" src="{{url('/front_assets')}}/images/logo/logo_new.png" />
                                </a>
                            </div>
                            <div class="pbmit-header-social-wrapper">
                                <ul class="pbmit-social-links">
                                    <li class="pbmit-social-li pbmit-social-facebook ">
                                        <a href="{{$setting[13]->value??'#'}}" target="_blank">
                                            <span><i class="pbmit-base-icon-facebook-squared"></i></span>
                                        </a>
                                    </li>
                                    <li class="pbmit-social-li pbmit-social-twitter ">
                                        <a href="{{$setting[12]->value??'#'}}" target="_blank">
                                            <span><i class="pbmit-base-icon-twitter"></i></span>
                                        </a>
                                    </li>
                                    <li class="pbmit-social-li pbmit-social-instagram ">
                                        <a href="{{$setting[11]->value??'#'}}" target="_blank">
                                            <span><i class="pbmit-base-icon-instagram"></i></span>
                                        </a>
                                    </li>
                                    <li class="pbmit-social-li pbmit-social-youtube ">
                                        <a href="{{$setting[10]->value}}" target="_blank">
                                            <span><i class="pbmit-base-icon-youtube-play"></i></span>
                                        </a>
                                    </li>
                                </ul>
                            </div>
                        </div>
                        <div class="site-navigation ms-auto">
                            <nav class="main-menu navbar-expand-xl navbar-light">
                                <div class="navbar-header">

                                    <button class="navbar-toggler" type="button">
                                        <i class="pbmit-base-icon-menu-1"></i>
                                    </button>
                                </div>
                                <div class="pbmit-mobile-menu-bg"></div>
                                <div class="collapse navbar-collapse clearfix show" id="pbmit-menu">
                                    <div class="pbmit-menu-wrap">
                                        <span class="closepanel"><i
                                                class="pbmit-base-icon-close-circular-button-symbol"></i></span>
                                        <ul class="navigation clearfix">
                                            <li>
                                                <a href="{{url('/')}}/">Home</a>
                                            </li>
                                             <li class="d-none"><a href="{{url('/')}}/about-us">About Us</a></li>
                                            <li class="dropdown">
                                                <a href="javascript:void(0);">Services</a>
                                                @php 
                                                    $top_ser=DB::table('our_services')->where('status',1)->limit(5)->get();
                                                @endphp
                                                <ul>
                                                     @foreach ($top_ser as $tser)
                                                        <li><a href="{{url('/')}}/{{str_replace(' ','-',$tser->slug)}}">{{$tser->name}}</a></li>
                                                    @endforeach
                                                </ul>
                                             </li>
                                            
                                            <li><a href="{{url('/')}}/contact-us">Contact Us</a></li>
                                        </ul>
                                    </div>
                                </div>
                            </nav>
                        </div>
                        <div class="pbmit-right-main-box">
                            <div class="pbmit-search-cart-box">
                                <div class="pbmit-header-search-btn">
                                    <a href="#"><i class="pbmit-base-icon-search"></i></a>
                                </div>
                            </div>
                            <div class="pbmit-button-box m-0">
                                <div class="pbmit-header-button2">
                                    <a href="{{url('/')}}/contact-us" class="pbmit-btn">get in touch</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</header>