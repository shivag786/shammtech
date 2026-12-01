@push('css_scr_link')
    <style>
        .whyChooseUs {
    background: #edf3ff;
    padding: 40px 0;
    position: relative
}

.whyChooseUs .whyElemt {
    position: absolute;
    bottom: -10%;
    right: 10%
}

@media screen and (max-width: 767px) {
    .whyChooseUs .whyElemt {
        bottom: -3%;
        width: 100px;
    }
}

.whyChooseUs .whyHeroImg {
    margin-top: 10%;
}

@media screen and (max-width: 767px) {
    .whyChooseUs .whyHeroImg {
        margin-top: 0;
        width: 100%;
    }
}

@media screen and (min-width: 1100px) {
    .whyChooseUs {
        padding: 120px 0;
    }
}

.whyChooseUs h2 {
    font-size: 40px;
    font-family: 'Neue Haas Grotesk Display Pro';
    font-weight: normal;
    margin-bottom: 40px
}

@media screen and (max-width: 767px) {
    .whyChooseUs h2 {
        margin-bottom: 0;
        font-size: 25px
    }
}

.whyChooseUs .whyLeftCardBox {
    text-align: right
}

.whyChooseUs .whyLeftCardBox .featuredCard {
    margin-left: auto
}

@media screen and (max-width: 767px) {
    .whyChooseUs .col-md-3.order-md-3 .featuredCard:first-child {
        margin-top: 0 !important
    }
}

.whyChooseUs .featuredCard {
    background: #fff;
    box-shadow: 12px 6px 21px rgba(46, 46, 46, .1215686275);
    border-radius: 17px;
    text-align: center;
    padding: 1.5rem 15px;
    margin: 20px 0 20px;
    max-width: 210px
}

@media screen and (max-width: 767px) {
    .whyChooseUs .featuredCard {
        margin: 30px auto !important;
        max-width: 280px
    }
}

.whyChooseUs .featuredCard h3 {
        font-size: 19px;
    /* font-family: 'Neue Haas Grotesk Display Pro'; */
    /* font-weight: normal; */
    /* margin: 15px 0 5px; */
    line-height: 30px;
}

.whyChooseUs .featuredCard p {
    /*font-size: 11px;*/
    /*font-family: 'Neue Haas Grotesk Display Pro';*/
    /*font-weight: 500;*/
    margin: 0
}
@media screen and (max-width: 767px) {
    .whyChooseUs .featuredCard h3 {
    font-size: 18px;}
    .whyChooseUs .featuredCard p {
    font-size: 15px;}
}

.whyChooseUs .featuredCard .featuredIcon {
    width: 60px;
    height: 65px;
    margin: auto
}
section.whyChooseUs .col-md-6.order-md-2 {
        display: flex
    }

    .whyChooseUs .whyElemt {
        bottom: -6%;
        width: 100px
    }
    </style>
@endpush
<section class="whyChooseUs">
        <div class="container">
            <h2 class="text-center fadeInUp">Why Choose Us</h2>
            <div class="row">
                <div class="col-md-6 order-md-2 d-block ">
                    <img src="{{url('/')}}/front_assets/images/why_choose_us/Untitled.svg" class="whyHeroImg wow pulse" alt="" style="visibility: visible; animation-name: pulse;">
                </div>
                <div class="col-md-3 order-md-1 whyLeftCardBox">
                    <div class="featuredCard wow fadeInLeft" style="visibility: visible; animation-name: fadeInLeft;">
                        <div class="featuredIcon">
                            <img src="{{url('/')}}/front_assets/images/why_choose_us/Accessible.svg" alt="">
                        </div>
                        <div class="featuredCardContent">
                            <h3 class="wow fadeInUp" style="visibility: visible; animation-name: fadeInUp;">Accessible, Anytime, Anywhere</h3>
                            <p class="wow fadeInUp" style="visibility: visible; animation-name: fadeInUp;">Cloud based online software for easy anywhere access</p>
                        </div>
                    </div>
                    <div class="featuredCard me-auto  wow fadeInLeft" style="visibility: visible; animation-name: fadeInLeft;">
                        <div class="featuredIcon">
                            <img src="{{url('/')}}/front_assets/images/why_choose_us/Price.svg" alt="">
                        </div>
                        <div class="featuredCardContent">
                            <h3 class="wow fadeInUp" style="visibility: visible; animation-name: fadeInUp;">Affordable Price</h3>
                            <p class="wow fadeInUp" style="visibility: visible; animation-name: fadeInUp;">No module wise or hidden charges</p>
                        </div>
                    </div>
                    <div class="featuredCard  wow fadeInLeft" style="visibility: visible; animation-name: fadeInLeft;">
                        <div class="featuredIcon">
                            <img src="{{url('/')}}/front_assets/images/why_choose_us/time.svg" alt="">
                        </div>
                        <div class="featuredCardContent">
                            <h3 class="wow fadeInUp" style="visibility: visible; animation-name: fadeInUp;">Efficient Time Management</h3>
                            <p class="wow fadeInUp" style="visibility: visible; animation-name: fadeInUp;">As per schools’ requirement</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-3 order-md-3">
                    <div class="featuredCard wow fadeInRight" style="visibility: visible; animation-name: fadeInRight;">
                        <div class="featuredIcon">
                            <img src="{{url('/')}}/front_assets/images/why_choose_us/Communication.svg" alt="">
                        </div>
                        <div class="featuredCardContent">
                            <h3 class="wow fadeInUp" style="visibility: visible; animation-name: fadeInUp;">Instant Communication</h3>
                            <p class="wow fadeInUp" style="visibility: visible; animation-name: fadeInUp;">Dedicated service managers always ready to help</p>
                        </div>
                    </div>
                    <div class="featuredCard ms-auto wow fadeInRight" style="visibility: visible; animation-name: fadeInRight;">
                        <div class="featuredIcon">
                            <img src="{{url('/')}}/front_assets/images/why_choose_us/transparencies.svg" alt="">
                        </div>
                        <div class="featuredCardContent">
                            <h3 class="wow fadeInUp" style="visibility: visible; animation-name: fadeInUp;">Increase Transparencies</h3>
                            <p class="wow fadeInUp" style="visibility: visible; animation-name: fadeInUp;">With easy UI, management need not to ask anything from their
                                employee</p>
                        </div>
                    </div>
                    <div class="featuredCard wow fadeInRight" style="visibility: visible; animation-name: fadeInRight;">
                        <div class="featuredIcon">
                            <img src="{{url('/')}}/front_assets/images/why_choose_us/Secure_Data.svg" alt="">
                        </div>
                        <div class="featuredCardContent">
                            <h3 class="wow fadeInUp" style="visibility: visible; animation-name: fadeInUp;">Secure Data</h3>
                            <p class="wow fadeInUp" style="visibility: visible; animation-name: fadeInUp;">OTP authentic logins and encrypted passwords</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <img src="{{url('/')}}/front_assets/images/why_choose_us/3.svg" class="whyElemt" alt="">
    </section>