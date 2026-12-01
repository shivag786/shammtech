@extends('front_layout.main')
@section('title','Service Details')
@section('content')
@push('css_scr_link')
    <style>
        .pbmit-title-bar-content .pbmit-tbar-title
        {
            font-size: 30px;
        }
        tbody, td, tfoot, th, thead, tr {
    /* border-color: inherit; */
    border-style: solid;
    border-width: 1px;
    text-align: center;
}

    </style>
@endpush
    <div class="pbmit-title-bar-wrapper">
        <div class="container">
            <div class="pbmit-title-bar-content min-h-0 pt-3 pb-3">
                <div class="pbmit-title-bar-content-inner">
                    <div class="pbmit-tbar">
                        <div class="pbmit-tbar-inner container">
                            <h4 class="pbmit-tbar-title">{{$ser_del->name}}</h4>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>


    <div class="page-content">

        <section class="section-lgx1">
            <div class="container">
                <div class="row">
                    <div class="col-lg-4 service-left-col order-2 order-lg-1">
                        <aside class="service-sidebar">
                            <aside class="widget post-list">
                                <h2 class="widget-title">All Service</h2>
                                <div class="all-post-list">
                                    @php
                                        $category = DB::table('our_services')->where('status',1)->get();
                                    @endphp
                                    
                                    
                                    <ul>
                                        @foreach ($category as $kk=>$c)
                                            @if ($ser_del->id==$c->id)
                                                <li class="post-active"><a href="{{url('/')}}/{{strtolower(str_replace(' ','-',$c->slug))}}">{{ucwords($c->name)}}</a></li>
                                            @else
                                            <li><a href="{{url('/')}}/{{strtolower(str_replace(' ','-',$c->name))}}">{{ucwords($c->name)}}</a></li>
                                            @endif
                                            
                                        @endforeach
                                        
                                        
                                       
                                    </ul>
                                </div>
                            </aside>
                            <aside class="widget pbmit-htmlbgcolor">
                                <div class="widget_text widget-as-link ">
                                    <div class="textwidget custom-html-widget">
                                        <div class="pbmit-download">
                                            <div class="pbmit-item-download">
                                                <a href="#" target="_blank" rel="noopener noreferrer">
                                                    <i class="pbmit-xido-icon pbmit-xido-icon-doc"></i>Download our
                                                    Brochures
                                                    <i
                                                        class="industrey-base-icons tstk-rightpostn tstk-base-icon-download"></i>
                                                </a>
                                            </div>
                                            <div class="pbmit-item-download">
                                                <a href="#" target="_blank" rel="noopener noreferrer">
                                                    <i class="pbmit-xido-icon pbmit-xido-icon-pdf"></i> Our company
                                                    details
                                                    <i
                                                        class="industrey-base-icons tstk-rightpostn tstk-base-icon-download"></i>
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </aside>
                            
                        </aside>
                    </div>
                    <div class="col-lg-8 service-right-col order-1">
                        <img src="images/coworking/services/service-01.jpg" class="w-100" alt="" />
                        <div class="service-details">
                            <h4 class="pbmit-title"> {{ucwords($ser_del->name)}}</h4>
                            <div>
                                <span class="dropcap d-none">M</span>
                                {!!$ser_del->descr!!}
                            </div>
                            
                            <div class="service-page-infobox d-none">
                                <div class="row">
                                    <div class="col-md-4 col-sm-12">
                                        <div class="pbmit-ihbox-style-18">
                                            <div class="pbmit-ihbox-box">
                                                <div class="pbmit-ihbox-contents">
                                                    <div class="pbmit-ihbox-icon">
                                                        <div class="pbmit-ihbox-icon-wrapper">
                                                            <div class="pbmit-icon-wrapper pbmit-icon-type-icon">
                                                                <i class="pbmit-xido-icon-global-marketing"></i>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <h2 class="pbmit-element-title">Market analysis</h2>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-4 col-sm-12">
                                        <div class="pbmit-ihbox-style-18">
                                            <div class="pbmit-ihbox-box">
                                                <div class="pbmit-ihbox-contents">
                                                    <div class="pbmit-ihbox-icon">
                                                        <div class="pbmit-ihbox-icon-wrapper">
                                                            <div class="pbmit-icon-wrapper pbmit-icon-type-icon">
                                                                <i
                                                                    class="pbmit-xido-icon pbmit-xido-icon-customer-behavior"></i>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <h2 class="pbmit-element-title">Digital Agency</h2>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-4 col-sm-12">
                                        <div class="pbmit-ihbox-style-18">
                                            <div class="pbmit-ihbox-box">
                                                <div class="pbmit-ihbox-contents">
                                                    <div class="pbmit-ihbox-icon">
                                                        <div class="pbmit-ihbox-icon-wrapper">
                                                            <div class="pbmit-icon-wrapper pbmit-icon-type-icon">
                                                                <i
                                                                    class="pbmit-xido-icon pbmit-xido-icon-paid-articles"></i>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <h2 class="pbmit-element-title"> Work material</h2>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="portfolio-challange d-none">
                                <div class="row">
                                    <div class="col-md-6">
                                        <h5>Planning Strategy</h5>
                                        <p>Vitae proin sagittis nisl rhoncus. Sagittis nisl rhoncus mattis rhoncus
                                            urna. Mauris vitae ultricies leo integer. Elit eget gravida cum.</p>
                                        <ul class="list-group list-group-borderless">
                                            <li class="list-group-item">
                                                <i class="fa fa-check-circle"></i> Research beyond the business
                                                plan
                                            </li>
                                            <li class="list-group-item">
                                                <i class="fa fa-check-circle"></i> Marketing options and rates
                                            </li>
                                            <li class="list-group-item">
                                                <i class="fa fa-check-circle"></i> The ability to turnaround
                                                consulting
                                            </li>
                                            <li class="list-group-item">
                                                <i class="fa fa-check-circle"></i> Customer engagement matters
                                            </li>
                                        </ul>
                                    </div>
                                    <div class="col-md-6 portfolio-challange-bg">
                                    </div>
                                </div>
                            </div>
                            <div class="d-none">
                                <h5> We hope you find what you are looking for. </h5>
                                <div>Posuere morbi leo urna molestie at. Ipsum dolor sit amet consectetur adipiscing
                                    elit pellentesque habitant morbi. Odio ut enim blandit volutpat maecenas
                                    volutpat. Tristique magna sit amet purus gravida. Vitae proin sagittis nisl
                                    rhoncus. Sagittis nisl rhoncus mattis rhoncus urna. Mauris vitae ultricies leo
                                    integer. Elit eget gravida cum sociis natoque Amet consectetur adipiscing elit
                                    ut aliquam purus sit amet luctus.</div>
                            </div>
                        </div>
                    </div>

                </div>
                <div class="row mt-4 d-none" style="border-radius: 10px;">
                    <div class="pbmit-single-project-details-list">
                        <div class="pbmit-portfolio-lines-wrapper">
                            <ul class="pbmit-portfolio-lines-ul">
                                <li class="pbmit-portfolio-line-li">
                                    <span class="pbmit-portfolio-line-title">Client: </span>
                                    <span class="pbmit-portfolio-line-value">Michael Daniel</span>
                                </li>
                                <li class="pbmit-portfolio-line-li">
                                    <span class="pbmit-portfolio-line-title">Team: </span>
                                    <span class="pbmit-portfolio-line-value">Raelyn Esme, Richard Edward</span>
                                </li>
                                <li class="pbmit-portfolio-line-li">
                                    <span class="pbmit-portfolio-line-title">Service: </span>
                                    <span class="pbmit-portfolio-line-value">coworking Spaces, Global Movement</span>
                                </li>
                                <li class="pbmit-portfolio-line-li">
                                    <span class="pbmit-portfolio-line-title">Category: </span>
                                    <span class="pbmit-portfolio-line-value">
                                        <a href="#" rel="tag">Lifestyle</a>
                                    </span>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </section>

    </div>
@endsection
@section('script')
    <script>
        $('p a').attr('target', '_blank');
    </script>
@endsection