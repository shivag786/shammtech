<footer class="pbmit-bg-color-secondary footer footer-style-2 site-footer">
    <div class="footer-wrap pbmit-footer-big-area">
        <div class="container">
            <div class="row">
                <div class="col-md-9 col-sm-12">
                    <h3>Business management tools are all the systems,
                        application controls, calculating solutions.</h3>
                </div>
                <div class="col-md-3 col-sm-12">
                    <div class="pbmit-footer-logo">
                        <img class="pbmit-main-logo" src="{{url('/front_assets')}}/images/logo/logo_new.png" alt="coworking" />
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="pbmit-footer-widget-area">
        <div class="container">
            <div class="row">
                <div class="col-md-6 col-lg-3">
                </div>
                <div class="col-md-6 col-lg-3">
                    <div class="widget pbmit-two-column-menu">
                        <h3 class="widget-title">Our Company</h3>
                        <div class="textwidget">
                            <ul>
                                <li><a href="#">Contact Us</a></li>
                                <li><a href="#">FAQ</a></li>
                                <li><a href="#">Report A Bug</a></li>
                                <li><a href="#">Careers</a></li>
                                <li><a href="#">About Us</a></li>
                                <li><a href="#">Home</a></li>
                                <li><a href="#">Product</a></li>
                                <li><a href="#">Our Blog</a></li>
                                <li><a href="#">Hiring</a></li>
                            </ul>
                        </div>
                    </div>
                </div>
                <div class="col-md-6 col-lg-3">
                    <div class="widget">
                        <h3 class="widget-title">Need Help?</h3>
                        <div class="pbmit-footer-contact">
                            <div class="pbmit-footer-contact-info d-none">
                                <div class="pbmit-content-box">Customer Care</div>
                                <div class="pbmit-contact-box">
                                    <a href="tel:{{$setting[3]->value}}">{{$setting[3]->value}}</a>
                                </div>
                            </div>
                            <div class="pbmit-footer-contact-info">
                                <div class="pbmit-content-box">Need live support?</div>
                                <div class="pbmit-contact-box">
                                    <a
                                        href="mailto:{{$setting[2]->value}}"><span
                                            class="__cf_email__"
                                            data-cfemail="{{$setting[2]->value}}">{{$setting[2]->value}}</span></a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-6 col-lg-3">
                    <div class="widget">
                        <h3 class="widget-title">Keep in touch</h3>
                        <div class="mc4wp-form-fields">
                            <div class="pbmit-footer-newsletter">
                                <input type="email" name="EMAIL" placeholder="Get news &amp; updates">
                                <button type="submit" value="Sign up"><i
                                        class="pbmit-base-icon-arroba"></i></button>
                            </div>
                            Our expertise, as well as our passion for web design sets us apart from other
                            agencies
                        </div>
                        <ul class="pbmit-social-links">
                            <li class="pbmit-social-li pbmit-social-facebook ">
                                <a href="#" target="_blank" rel="noopener">
                                    <span><i class="pbmit-base-icon-facebook-squared"></i></span>
                                </a>
                            </li>
                            <li class="pbmit-social-li pbmit-social-twitter ">
                                <a href="#" target="_blank" rel="noopener">
                                    <span><i class="pbmit-base-icon-twitter"></i></span>
                                </a>
                            </li>
                            <li class="pbmit-social-li pbmit-social-instagram ">
                                <a href="#" target="_blank" rel="noopener">
                                    <span><i class="pbmit-base-icon-instagram"></i></span>
                                </a>
                            </li>
                            <li class="pbmit-social-li pbmit-social-youtube ">
                                <a href="#" target="_blank" rel="noopener">
                                    <span><i class="pbmit-base-icon-youtube-play"></i></span>
                                </a>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class=" pbmit-footer-text-area">
        <div class="container">
            <div class="pbmit-footer-text-inner">
                <div class="row">
                    <div class="col-md-6">
                        <div class="pbmit-footer-copyright-text-area"> Copyright © {{date('Y')}}
                            <a href="#">{{$setting[0]->value}}</a>, All Rights Reserved.
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class=" pbmit-footer-menu-area">
                            <div class="menu-copyright-menu-container">
                                <ul class="pbmit-footer-menu">
                                    <li class="menu-item">
                                        <a href="{{ URL::to('/') }}/privacy-policy">Privacy Policy</a>
                                    </li>
                                    <li class="menu-item">
                                        <a href="{{ URL::to('/') }}/refund-policy">Refund Policy</a>
                                    </li>
                                    <li class="menu-item">
                                        <a href="{{ URL::to('/') }}/cookies-policy">Cookies Policy</a>
                                    </li>
                                    <li class="menu-item">
                                        <a href="{{ URL::to('/') }}/disclaimer">Disclaimer</a>
                                    </li>
                                    <li class="menu-item">
                                        <a href="{{ URL::to('/') }}/terms">Terms & Conditions</a>
                                    </li>
                                    <li class="menu-item">
                                        <a href="#">Contact</a>
                                    </li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</footer>