<!-- start hero -->
<section class="hero-section hero-bg-bg1 bg-gradient dark-bg1" id="home">
    <div class="text-block">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-8">
                    <div class="common-heading ptag">
                        <span>See the exams</span>
                        <h2><?php echo $detail[0]['sub_category_name']; ?> </h2>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-lg-6 v-center">
                    <div class="header-heading">
                        <h3 class="wow fadeInUp text-left" data-wow-delay=".2s">One Destination for Complete Exam Preparation</h3>
                        <p class="wow fadeInUp text-left" data-wow-delay=".4s">Start your preparation for selections. For Free!.</p>
                        <a href="#contact" class="btn-main bg-btn lnk wow fadeInUp" data-wow-delay=".6s">Get Started For Free <i class="fas fa-chevron-right fa-icon"></i><span class="circle"></span></a>
                    </div>
                </div>
                <div class="col-lg-6 v-center">
                    <div class="single-image wow fadeIn" data-wow-delay=".5s">
                        <img src="images/home-banner__illust.svg" alt="web development" class="img-fluid" />
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="service-section web-servic pad-tb" id="services">
    <div class="container">
        <div class="row upset link-hover shape-num justify-content-center">
            <?php 
                if(count($test_series) > 0)
                {
                    foreach($test_series as $key=>$value)
                    {
            ?>
            <div class="col-lg-3 col-sm-6 mt30 shape-loc wow fadeInUp" data-wow-delay="0.2s">
                <div class="s-block" data-tilt data-tilt-max="5" data-tilt-speed="1000">
                <div class="s-card-icon"><img src="<?php echo base_url(); ?>upload/<?php echo $value['image']; ?>" alt="service" class="img-fluid"/></div>
                    <h4><?php echo $value['name']; ?></h4>
                    <br>
                    <div class="pricingoffers">
                        <!--<ul class="list-ul ul-check">-->
                        <!--    <li>39 2022 Exam Analysis</li>-->
                        <!--    <li>17 IBPS Pattern Test</li>-->
                        <!--    <li>24 Sectional Test</li>-->
                        <!--</ul>-->
                        <div><?php echo $value['description']; ?></div>
                    </div>
                    <a href="<?php echo base_url(); ?>series-wise-exams/<?php echo $value['slug']; ?>">View Exams<i class="fas fa-chevron-right fa-icon"></i></a>
                </div>
            </div>
            <?php 
                    }
                }
                else
                { 
            ?>
            <h4>No Exams Found</h4>
            <?php 
                } 
            ?>
        </div>
    </div>
    <div class="-cta-btn mt70">
        <div class="free-cta-title v-center wow zoomInDown" data-wow-delay=".9s">
            <a href="#" class="btn-main bg-btn2 lnk">Explore All Test  Series<i class="fas fa-chevron-right fa-icon"></i><span class="circle"></span></a>
        </div>
    </div>
</section>