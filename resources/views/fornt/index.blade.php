@extends('front_layout.main')
@section('title','Shammtech It Solution Jhansi')
@section('content')
@php
    $setting = DB::table('settings')->get();
    $url_L=url('/').'/'.$setting[6]->value;
@endphp

    <div class="page-content">

        <section class="banner-section-home8">
            <div class="container">
                <div class="row align-items-center">
                    <div class="col-xl-6 col-md-12">
                        <div class="pbmit-text-style-8">
                            {{-- <h6 class="pbmit-subtitle">
                                <span class="pbmit-text-style-global">Become a viral success</span>
                            </h6> --}}
                            <h2 class="pbmit-title">Transforming  Ideas into Digital Reality</h2>
                            <p>Discover Unmatched Excellence in Web and Mobile Development.</p>
                        </div>
                        <div>
                            <a href="{{url('/')}}/about-us" class="pbmit-btn pbmit-btn-hover-secondary me-2 d-none">Read more</a>
                            <a href="{{url('/')}}/contact-us" class="pbmit-btn">Contact us</a>
                        </div>
                    </div>
                    <div class="col-xl-6 col-md-12 d-md-block d-none">
                        <img src="{{url('/front_assets')}}/i3.webp" alt="" class="w-100" style="border-radius: 34px; height:23rem;   padding: 24px;">
                    </div>
                </div>
            </div>
        </section>


        <section>
            <div class="container">
                <div class="row">
                    <div class="col-xl-3 col-lg-6">
                        <div class="pbmit-ihbox-style-5">
                            <div class="pbmit-ihbox-headingicon d-flex align-items-center">
                                <div class="pbmit-ihbox-icon">
                                    <div class="pbmit-ihbox-icon-wrapper pbmit-ihbox-icon-type-image">
                                        <img src="{{url('/front_assets')}}/images/creative/megaphone.png" class="img-fluid"
                                            alt="Compensation" />
                                    </div>
                                </div>
                                <div class="pbmit-ihbox-contents">
                                    <h2 class="pbmit-element-title">Compensation</h2>
                                    <div class="pbmit-heading-desc">Praesent neque hendr facilisis elit mattis.
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-3 col-lg-6">
                        <div class="pbmit-ihbox-style-5">
                            <div class="pbmit-ihbox-headingicon d-flex align-items-center">
                                <div class="pbmit-ihbox-icon">
                                    <div class="pbmit-ihbox-icon-wrapper pbmit-ihbox-icon-type-image">
                                        <img src="{{url('/front_assets')}}/images/creative/flipchart.png" class="img-fluid"
                                            alt="Compensation" />
                                    </div>
                                </div>
                                <div class="pbmit-ihbox-contents">
                                    <h2 class="pbmit-element-title">Development</h2>
                                    <div class="pbmit-heading-desc">Donec finibus elit velit imperdiet tempor.</div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-3 col-lg-6">
                        <div class="pbmit-ihbox-style-5">
                            <div class="pbmit-ihbox-headingicon d-flex align-items-center">
                                <div class="pbmit-ihbox-icon">
                                    <div class="pbmit-ihbox-icon-wrapper pbmit-ihbox-icon-type-image">
                                        <img src="{{url('/front_assets')}}/images/creative/target.png" class="img-fluid"
                                            alt="Compensation" />
                                    </div>
                                </div>
                                <div class="pbmit-ihbox-contents">
                                    <h2 class="pbmit-element-title">Social Media</h2>
                                    <div class="pbmit-heading-desc">Maecenas facilisis   malesuada.</div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-3 col-lg-6">
                        <div class="pbmit-ihbox-style-5">
                            <div class="pbmit-ihbox-headingicon d-flex align-items-center">
                                <div class="pbmit-ihbox-icon">
                                    <div class="pbmit-ihbox-icon-wrapper pbmit-ihbox-icon-type-image">
                                        <img src="{{url('/front_assets')}}/images/creative/medal.png" class="img-fluid" alt="Compensation" />
                                    </div>
                                </div>
                                <div class="pbmit-ihbox-contents">
                                    <h2 class="pbmit-element-title">Marketing</h2>
                                    <div class="pbmit-heading-desc">Suspendisse ac varius tellus non aliquam.</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        
        <section class="mt-4 mb-4">
            <div class="container">
                <div class="row">
                    <div class="col-12"><h4 class="pbmit-subtitle text-center">Our Clients</h4></div>
                </div>
                <div class="row">
                    <div class="marquee-container">
                        <div class="marquee-content">
                            @foreach ($our_client as $cl)                               
                                <div class="news-item">
                                    <div class="w_166_55">
                                        <img class="w-100" src="{{url('/')}}/{{$cl->logo_img}}" alt="{{$cl->alt}}" title="{{$cl->alt}}" />
                                    </div>
                                </div>
                            @endforeach
                            @foreach ($our_client as $cl)                               
                                <div class="news-item">
                                    <div class="w_166_55">
                                        <img class="w-100" src="{{url('/')}}/{{$cl->logo_img}}" alt="{{$cl->alt}}"title="{{$cl->alt}}" />
                                    </div>
                                </div>
                            @endforeach
                            
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <section class="section-lgb offer-section-bg-homes8" style="position: initial;">
            <div class="container">
                <div class="row align-items-center">
                    <div class="col-xl-7 col-md-12">
                        <img src="{{url('/front_assets')}}/i2.webp" alt="" class="w-100" style="border-radius: 34px;    padding: 24px;">
                    </div>
                    <div class="col-xl-5 col-md-12">
                        <div class="pbmit-heading-subheading-style-7">
                            <h4 class="pbmit-subtitle">WHAT WE OFFER</h4>
                            <h2 class="pbmit-title">We Offer Expert SEO and Marketing.</h2>
                        </div>
                        <div>We are a experienced developers who are passionate about their work. Corporations and
                            startups, helped us to build diverse portfolio.</div>
                        <div class="pbmit-ihbox-style-6">
                            <div class="pbmit-ihbox-box">
                                <div class="pbmit-ihbox-headingicon d-flex align-items-center">
                                    <div class="pbmit-ihbox-icon">
                                        <div class="pbmit-ihbox-icon-wrapper">
                                            <div class="pbmit-icon-wrapper pbmit-icon-type-icon">
                                                <i class="pbmit-xido-icon-boost"></i>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="pbmit-ihbox-contents">
                                        <h2 class="pbmit-element-title"> Great Design Proposals</h2>
                                        <div class="pbmit-heading-desc">Praesent at neque hendrerit facilisis augue
                                            mattis neque.</div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="pbmit-ihbox-style-6">
                            <div class="pbmit-ihbox-box">
                                <div class="pbmit-ihbox-headingicon d-flex align-items-center">
                                    <div class="pbmit-ihbox-icon">
                                        <div class="pbmit-ihbox-icon-wrapper">
                                            <div class="pbmit-icon-wrapper pbmit-icon-type-icon">
                                                <i class="pbmit-xido-icon pbmit-xido-icon-local-network"></i>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="pbmit-ihbox-contents">
                                        <h2 class="pbmit-element-title"> Over 500 Happy Clients</h2>
                                        <div class="pbmit-heading-desc">Vestibulum ante ipsum primis in faucibus
                                            ultrice posuere.</div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="row d-none">
                    <div class="col-xl-4 col-md-6">
                        <div class="pbmit-ihbox pbmit-ihbox-style-7">
                            <div class="pbmit-ihbox-box">
                                <div class="pbmit-ihbox-icon">
                                    <div class="pbmit-ihbox-icon-wrapper pbmit-ihbox-icon-type-text">01</div>
                                </div>
                                <div class="pbmit-ihbox-contents">
                                    <h2 class="pbmit-element-title"> Branded eCommerce </h2>
                                    <div class="pbmit-heading-desc">
                                        Duis malesuada bibendum facilisis elit aliquam fringilla ligula, non finibus
                                        eget sapien nullam vehicula convallis.
                                        <ul>
                                            <li>BRAND Experience</li>
                                            <li>Platform &amp; positioning</li>
                                            <li>Trends &amp; insights</li>
                                            <li>Marketing Strategy</li>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-4 col-md-6">
                        <div class="pbmit-ihbox pbmit-ihbox-style-7">
                            <div class="pbmit-ihbox-box">
                                <div class="pbmit-ihbox-icon">
                                    <div class="pbmit-ihbox-icon-wrapper pbmit-ihbox-icon-type-text">02</div>
                                </div>
                                <div class="pbmit-ihbox-contents">
                                    <h2 class="pbmit-element-title">
                                        Digital <br>Experience
                                    </h2>
                                    <div class="pbmit-heading-desc">
                                        Mauris nec tellus imperdiets venenatis pretium ornareis suspendisse quam in
                                        rhoncus dolor libero eget mauris.
                                        <ul>
                                            <li>BRAND Experience</li>
                                            <li>Platform &amp; positioning</li>
                                            <li>Trends &amp; insights</li>
                                            <li>Marketing Strategy</li>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-4 col-md-6">
                        <div class="pbmit-ihbox pbmit-ihbox-style-7">
                            <div class="pbmit-ihbox-box">
                                <div class="pbmit-ihbox-icon">
                                    <div class="pbmit-ihbox-icon-wrapper pbmit-ihbox-icon-type-text">03</div>
                                </div>
                                <div class="pbmit-ihbox-contents">
                                    <h2 class="pbmit-element-title">
                                        Improve Productivity
                                    </h2>
                                    <div class="pbmit-heading-desc">
                                        Suspendisse cursus fringilla dignissims molesties malesuada ligula laoreet
                                        nec donec praesent ultricies egestas.
                                        <ul>
                                            <li>BRAND Experience</li>
                                            <li>Platform &amp; positioning</li>
                                            <li>Trends &amp; insights</li>
                                            <li>Marketing Strategy</li>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>


        <section class="service-section-home8 pt-2">
            <div class="container">
                <div class="pbmit-heading-subheading-style-7 text-center">
                    <h4 class="pbmit-subtitle">OUR SERVICES</h4>
                    <h2 class="pbmit-title">We Develop Digital Future</h2>
                </div>
                <div class="swiper-slider" data-arrows-class="home3-team-arrow" data-autoplay="false"
                    data-dots="true" data-arrows="false" data-columns="3" data-margin="30" data-effect="slide">
                    <div class="swiper-wrapper">
                        @foreach ($our_services as $ser)
                            <div class="swiper-slide">

                                <article class="pbmit-service-style-2">
                                    <div class="pbminfotech-post-item">
                                        <div class="pbmit-service-image-wrapper">
                                            <div class="pbmit-featured-img-wrapper">
                                                <div class="pbmit-featured-wrapper">
                                                    <a href="{{url('/')}}/{{str_replace(' ','-',$ser->slug)}}">
                                                    <img src="{{url('/')}}/{{$ser->img}}" class="img-fluid" alt="{{$ser->name}}" onerror="this.src='{{$url_L}}'" style="    height: 13rem;"/>
                                                </a>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="pbminfotech-box-content">
                                            <div class="pbmit-service-cat">
                                                <h4>
                                                    <a href="#" rel="tag">{{$ser->cat_name}}</a>
                                                </h4>
                                            </div>
                                            <h3 class="pbmit-service-title">
                                                <a href="{{url('/')}}/{{str_replace(' ','-',$ser->slug)}}">{{$ser->name}}</a>
                                            </h3>
                                        </div>
                                    </div>
                                </article>
                            </div>
                            
                            
                        @endforeach
                    </div>
                </div>
            </div>
        </section>
        <section class="mt-4 mb-4">
            <div class="container">
                <div class="row">
                    <div class="col-12"><h4 class="pbmit-subtitle text-center">Our  Works</h4></div>
                </div>
                <div class="row">
                    @foreach ($our_client_works as $k1=>$clw)
                        @php
                            if($k1 >= 8)
                            {
                                continue;
                            }
                        @endphp
                        <div class="col-md-3 mb-4">
                            <div class="card p-1">
                                {{-- <img src="{{url('/')}}/{{$clw->img}}" alt=""> --}}
                                <div class="h-120">
                                    <img src="{{url('/')}}/{{$clw->img}}" data-id="{{$k1}}" class="card-img-top" alt="Image 1" data-bs-toggle="modal" data-bs-target="#imageModal" data-src="{{url('/')}}/{{$clw->img}}">
                                </div>
                                <hr>
                                
                                <i class="p-2" style="color: #1e266d;    font-size: 1.2rem;">{{$clw->name}}</i>
                                <div class="over-hidden p-2 mb-0 d-none">
                                    <p class=" mb-0">{{$clw->descr}}.</p>
                                </div>
                                <a href="tel:{{$setting[3]->value}}" class="p-2">Call now</a>
                            </div>
                        </div>
                    @endforeach
                    
                    
                </div>
                
            </div>
        </section>

        <section class="pbmit-bg-color-white d-none">
            <div class="container">
                <div class="row align-items-center">
                    <div class="col-xl-5 col-md-12">
                        <div class="pbmit-heading-subheading-style-7">
                            <h4 class="pbmit-subtitle">MARKETING AGENCY</h4>
                            <h2 class="pbmit-title">A Digital Agency That Helps You Succeed.</h2>
                        </div>
                        <div>We are a experienced developers who are passionate about their work. Corporations
                            helped us to build diverse portfolio.</div>
                        <div class="progressbar">
                            <span class="progress-label">Experience</span>
                            <div class="progress progress-lg progress-percent-bg">
                                <div class="progress-bar aos aos-init aos-animate" data-aos="slide-right"
                                    data-aos-delay="200" data-aos-duration="1000" data-aos-easing="ease-in-out"
                                    role="progressbar" aria-valuenow="80" aria-valuemin="0" aria-valuemax="100"
                                    style="width:80%">
                                    <span class="progress-percent">80%</span>
                                </div>
                            </div>
                        </div>
                        <div class="progressbar progressbarone">
                            <span class="progress-label">App Development</span>
                            <div class="progress progress-lg progress-percent-bg">
                                <div class="progress-bar aos aos-init aos-animate" data-aos="slide-right"
                                    data-aos-delay="200" data-aos-duration="1000" data-aos-easing="ease-in-out"
                                    role="progressbar" aria-valuenow="70" aria-valuemin="0" aria-valuemax="100"
                                    style="width:70%">
                                    <span class="progress-percent">70%</span>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-7 col-md-12">
                        <img src="{{url('/front_assets')}}/i1.webp" alt="" class="w-100" style="border-radius: 34px;    padding: 24px;">
                    </div>
                </div>
            </div>
        </section>


        <section class="testimonial-section-bg-homse8">
            <div class="container-fluid">
                <div class="pbmit-heading-subheading-style-7 text-center">
                    <h4 class="pbmit-subtitle">TESTIMONIALS</h4>
                    <h2 class="pbmit-title">What Client Say About us</h2>
                </div>
                <div class="swiper-slider" data-autoplay="true" data-loop="true" data-center="true" data-dots="true"
                    data-arrows="false" data-columns="4.5" data-margin="14" data-effect="slide">
                    <div class="swiper-wrapper">
                        @foreach ($testinomials as $tes)
                            
                        
                        <div class="swiper-slide">

                            <article class="pbmit-testimonial-style-4">
                                <div class="pbminfotech-post-item">
                                    <div class="pbminfotech-star-ratging-box d-none">
                                        <div class="pbminfotech-box-star-ratings">
                                            <i class="pbmit-base-icon-star pbmit-active"></i>
                                            <i class="pbmit-base-icon-star pbmit-active"></i>
                                            <i class="pbmit-base-icon-star pbmit-active"></i>
                                            <i class="pbmit-base-icon-star pbmit-active"></i>
                                            <i class="pbmit-base-icon-star pbmit-active"></i>
                                        </div>
                                    </div>
                                    <div class="pbminfotech-box-content">
                                        <div class="pbminfotech-box-desc">
                                            <blockquote class="pbminfotech-testimonial-text">
                                                <p>{{$tes->descr}}</p>
                                            </blockquote>
                                        </div>
                                        <div class="pbminfotech-author-wrapper d-flex align-items-center">
                                            <div class="pbminfotech-box-img">
                                                <div class="pbmit-featured-img-wrapper">
                                                    <div class="pbmit-featured-wrapper">
                                                        @if ($tes->img==null || $tes->img =='')
                                                            <p class="team_ch">{{substr($tes->name,0,1)}}</p>
                                                        @else
                                                            <img src="{{url('/front_assets')}}/images/creative/testimonial/testimonial-01.jpg"
                                                            class="img-fluid w-100" alt="" />
                                                        @endif
                                                        
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="pbminfotech-box-author">
                                                <h3 class="pbminfotech-box-title">{{$tes->name}}</h3>
                                                <div class="pbminfotech-testimonial-detail">{{$tes->designation}}</div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </article>
                        </div>
                        @endforeach
                        
                    </div>
                </div>
            </div>
        </section>


        <section class="section-lg d-none">
            <div class="container">
                <div class="row">
                    <div class="col-xl-5 col-md-12">
                        <div class="pbmit-heading-subheading-style-7">
                            <h4 class="pbmit-subtitle">LATEST NEWS</h4>
                            <h2 class="pbmit-title">What's new?<br>
                                My Blog And News.</h2>
                        </div>
                        <a href="{{url('/')}}/blog-grid-view" class="pbmit-btn">View All</a>
                    </div>
                    <div class="col-xl-7 col-md-12">
                        <article class="pbmit-blog-style-5">
                            <div class="post-item">
                                <div class="pbminfotech-box-content">
                                    <div class="pbmit-meta-container">
                                        <span class="pbmit-date-wrapper">
                                            <span class="pbmit-post-date pbmit-meta-line">May 17</span>
                                        </span>
                                        <span class="pbmit-meta-category pbmit-meta-line">
                                            <a href="#" rel="category tag">Agreements</a>
                                        </span>
                                    </div>
                                    <div class="pbmit-content-wrapper">
                                        <h3 class="pbmit-post-title">
                                            <a href="{{url('/')}}/blog-single-details-two">Easy ways to implement wellbeing
                                                programs</a>
                                        </h3>
                                    </div>
                                    <div class="pbmit-read-more-link">
                                        <a href="{{url('/')}}/blog-single-details-two"><span class="pbmit-arrow"></span>
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </article>
                        <article class="pbmit-blog-style-5">
                            <div class="post-item">
                                <div class="pbminfotech-box-content">
                                    <div class="pbmit-meta-container">
                                        <span class="pbmit-date-wrapper">
                                            <span class="pbmit-post-date pbmit-meta-line">Apr 25</span>
                                        </span>
                                        <span class="pbmit-meta-category pbmit-meta-line">
                                            <a href="#" rel="category tag">coworking</a>
                                        </span>
                                    </div>
                                    <div class="pbmit-content-wrapper">
                                        <h3 class="pbmit-post-title">
                                            <a href="{{url('/')}}/blog-single-details-two">Things Can Help Any coworking
                                                Flourish Again</a>
                                        </h3>
                                    </div>
                                    <div class="pbmit-read-more-link">
                                        <a href="{{url('/')}}/blog-single-details-two"><span class="pbmit-arrow"></span>
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </article>
                        <article class="pbmit-blog-style-5">
                            <div class="post-item">
                                <div class="pbminfotech-box-content">
                                    <div class="pbmit-meta-container">
                                        <span class="pbmit-date-wrapper">
                                            <span class="pbmit-post-date pbmit-meta-line">Apr 08</span>
                                        </span>
                                        <span class="pbmit-meta-category pbmit-meta-line">
                                            <a href="#" rel="category tag">Leadership</a>
                                        </span>
                                    </div>
                                    <div class="pbmit-content-wrapper">
                                        <h3 class="pbmit-post-title">
                                            <a href="{{url('/')}}/blog-single-details-two">Five Ways Elevate Your Employees
                                                Workplace</a>
                                        </h3>
                                    </div>
                                    <div class="pbmit-read-more-link">
                                        <a href="{{url('/')}}/blog-single-details-two"><span class="pbmit-arrow"></span>
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </article>
                    </div>
                </div>
            </div>
        </section>
        @include('fornt.whychoose')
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

    @endsection
   @section('script')
       

    <script>
        var images=[];
    </script>
    @foreach ($our_client_works as $k1=>$clw)

    <script>
        images.push("{{$clw->img}}");
    </script>
    @endforeach
    <script>
        $(document).ready(function() {
            // var images = [
            //     'image1.jpg',
            //     'image2.jpg',
            //     'image3.jpg'
            // ];
             
            var currentIndex = 0;
    
            // When any image in the gallery is clicked, open the modal and display the clicked image
            $('img[data-bs-toggle="modal"]').on('click', function() {
                var src = $(this).data('src');
                currentIndex = $(this).attr('data-id');
                //alert($(this).attr('data-id'))
                $('#modalImage').attr('src', src);
            });
    
            // Show previous image
            $('#prevBtn').on('click', function() {
                if (currentIndex > 0) 
                {
                    currentIndex--;
                    $('#modalImage').attr('src', images[currentIndex]);
                }
            });
    
            // Show next image
            $('#nextBtn').on('click', function() {
                if (currentIndex < images.length - 1) 
                {
                    currentIndex++;
                    $('#modalImage').attr('src', images[currentIndex]);
                }
            });
        });
    </script>
   @endsection