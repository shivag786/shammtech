<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
<style>
    .bg-gradient122
    {
        background: linear-gradient(to right, #3f36b9, #20206b, #20206b)!important;
    }
</style>
 <style>
          
          .new_service_box_height{
              height: 170px;!important;
          }
      </style>
 <!--Start Hero-->
      <section class="hero-card-web bg-gradient122 shape-bg3">
         <div class="hero-main-rp container-fluid">
             <?php
        $getheading=$this->db->query('select * from home_page')->result_array();
        $getheading_new=$this->db->query('select * from home_page_slider')->result_array();
            ?>
            <div class="row">
               <div class="col-lg-5">
                  <div class="hero-heading-sec">
                     <h2 class="wow fadeIn" data-wow-delay="0.3s"><span><?php echo $getheading_new[0]['heading_1']; ?></span></h2>
                     <p class="wow fadeIn" data-wow-delay="0.6s"><?php echo $getheading_new[0]['para_1'];?>.</p>
                     <a href="<?php echo base_url()?>course" class=" btn-main bg-btn3 lnk nav-link wow fadeInUp mt-2" data-wow-delay=".6s">
                        <?php echo $getheading_new[0]['btn_name']??'Learn'?>
                        <i class="fas fa-chevron-right fa-icon"></i>
                        <span class="circle"></span>
                    </a> 
                  </div>
               </div>
               <div class="col-lg-7">
                  <div class="hero-content-sec wow fadeIn" data-wow-delay="0.8s">
                     <div class="video-intro-pp"><a class="video-link play-video" href="<?php echo $getheading_new[0]['v_link']; ?>"><span class="triangle-play"></span></a></div>
                     <div class="title-hero-oth">
                        <p><?php echo $getheading_new[0]['v_heading']; ?> <span><?php echo $getheading_new[0]['v_para']; ?></span></p>
                     </div>
                  </div>
                  <div class="hero-right-scmm">
                     <div class="hero-service-cards wow fadeInRight" data-wow-duration="2s">
                        <div class="owl-carousel service-card-prb">
                           
                           <?php
                                $data_img=explode(",",$getheading_new[0]['images']);
                                
                                foreach($data_img as $key=>$dataGallery)
                                {
                                    ?>
                                        <div class="service-slide card-bg-b" data-tilt data-tilt-max="10" data-tilt-speed="1000" style="background:#680cd1!important">
                                          <a href="javascript:void(0);">
                                             <div class="service-card-hh">
                                                <div class="image-sr-mm">
                                                   <img alt="custom-sport" src="<?php echo base_url()?><?php echo $dataGallery; ?>" style="width:100%!important">
                                                </div>
                                                
                                             </div>
                                          </a>
                                       </div>
                                    <?php
                                }
                           ?>
                           
                        </div>
                     </div>
                  </div>
               </div>
            </div>
         </div>
      </section>
      <!--End Hero-->
 <!--Start About-->
      <section class="about-sec-rpb pad-tb">
         <div class="container">
            <div class="row justify-content-center text-center">
               <div class="col-lg-10">
                  <div class="common-heading">
                     <span>ðŸŒŸ Unlock Your Potential with Our Premier JEE & NEET Coaching! ðŸŒŸ</span>
                     <!--<h1 class="mb30"><span class="text-second">Top-rated</span> Web And Mobile App Development Company</h1>-->
                     
                     <p>Are you ready to embark on a journey towards your dream career in engineering or medicine? Look no further!
                     Our coaching institute is dedicated to providing top-notch guidance and support to aspiring students like you, aiming to crack the prestigious <span class="text-radius text-light text-animation bg-b"> JEE, NEET & Other examinations</span>.</p>
                     
                    
                  </div>
               </div>
            </div>
         </div>
      </section>
      <!--End About-->
      <style>
          /* mouse over link */
.a_s:hover {
  color: #e31e24;
}

/* selected link */
.a_s:active {
  color: #393185;
}
      </style>
      <!--Start Service-->
     
      <section class="service-section-prb pad-tb" style="margin-top:10px">
         <div class="container">
            <div class="row upset">
               <div  data-tilt data-tilt-max="5" data-tilt-speed="1000" class="col-lg-6-cus wow fadeInUp" data-wow-delay=".2s">
                  <div class="service-sec-brp srvc-bg-nx bg-gradient13 text-w new_service_box_height" >
                     <h4 class="mb10">Our Courses</h4>
                     <p>Join Us Today and Let Your Dreams Take Flight!</p>
                     <a href="<?php echo base_url(); ?>course" class="mt20 link-prb">Learn More <i class="fas fa-chevron-right fa-icon"></i></a>
                  </div>
               </div>
               
               <!--course calling-->
                 <?php $getsub= $this->db->query('select * from class limit 5')->result_array();
                        if (count($getsub)>0){
                            
                            $count_color=0;
                            $delay_count=2;
                        foreach ($getsub as $key => $value) { 
                        $count_color=$count_color+1;
                        $delay_count=$delay_count+2;
                        if($count_color == 6)
                        {
                            $count_color=1;
                        }
                        ?>
               
               <div  data-tilt data-tilt-max="5" data-tilt-speed="1000" class="col-lg-3-cus
               <?php if($count_color >2)
                        { ?>
                         mt30-  
                    <?php    }?>
               wow fadeInUp" data-wow-delay=".<?php echo $delay_count; ?>s">
                  <div class="service-sec-list srvc-bg-nx srcl<?php echo $count_color; ?> new_service_box_height">
                     <!--<img src="images/icons/development.svg" alt="service">-->
                    
                     <h5 class="mb10"><?php echo $value['className'] ?></h5>
                    
                           <ul class="-service-list">
                        <li> <a href="<?php echo base_url()?>home/course_detail/<?php echo $value['slug'] ?>" class="a_s">Course Details </a> </li>
                        <li> <a href="<?php echo base_url()?>home/course_page/<?php echo $value['slug'] ?>" class="a_s">Material</a> </li>
               
                     </ul>
                    
                  </div>
               </div>
               <?php } } ?>
               
              
            </div>
            <div class="-cta-btn mt70">
               <div class="free-cta-title v-center zoomInDown wow" data-wow-delay="1.4s">
                  <p>Apply For <span>Scholarship Test</span></p>
                  <a href="<?php echo base_url(); ?>apply/scholarship-test-apply-list" class="btn-main bg-btn2 lnk">Click Here<i class="fas fa-chevron-right fa-icon"></i><span class="circle"></span></a>
               </div>
            </div>
         </div>
      </section>
      <!--End Service-->
      
      <!--why choose-->
      <section class="why-choos-lg pad-tb deep-dark">
         <div class="container">
            <div class="row">
               <div class="col-lg-6">
                  <div class="common-heading text-l">
                     <span>why you choose Henry</span>
                     <!--<h2 class="mb20"><?php echo $getheading[0]['heading3'];?></h2>-->
                     <!--<p><?php echo $getheading[0]['paragraph3'];?></p>-->
                     <p class="text-justify">At Henry, we are a premier coaching institute for JEE, NEET, OUAT, NEST, CBSE XI, and XII. Known for our top-notch exam prep and consistent results, 
                     we focus on building strong knowledge foundations for student success. Our dedication to academic support and personal care helps students achieve their career goals. Rooted in core values like determination, honesty, and integrity, we offer holistic learning experiences. With highly qualified faculty and a commitment to student development, 
                     we provide value-based education and individual attention. As parents, we instill ethical leadership qualities in our children. And to society, we offer a lifelong commitment to ethics and excellence.</p>
                     <div class="itm-media-object mt40 tilt-3d">
                        <div class="media">
                           <div class="img-ab- base" data-tilt data-tilt-max="20" data-tilt-speed="1000"><img src="images/icons/computers.svg" alt="icon" class="layer"></div>
                           <div class="media-body">
                              <h4>Expert Faculty</h4>
                              <p>At Henry Classes, our faculty are experts in their fields, dedicated to guiding students toward success, With their knowledge and experience, they ensure quality education, Creating a supportive environment for effective learning.</p>
                           </div>
                        </div>
                        <div class="media mt40">
                           <div class="img-ab- base" data-tilt data-tilt-max="20" data-tilt-speed="1000"><img src="images/icons/worker.svg" alt="icon" class="layer"></div>
                           <div class="media-body">
                              <h4>Interactive Learning</h4>
                              <p>At Henry Classes, interactive learning is at the core of our teaching approach. Through engaging activities and discussions, we encourage active participation from students. Our interactive learning methods ensure that students grasp concepts thoroughly and retain information effectively. At Henry Classes, we believe in making learning enjoyable and impactful through hands-on experiences and collaborative learning opportunities.</p>
                           </div>
                        </div>
                        <div class="media mt40">
                           <div class="img-ab- base" data-tilt data-tilt-max="20" data-tilt-speed="1000"> <img src="images/icons/deal.svg" alt="icon" class="layer"></div>
                           <div class="media-body">
                              <h4>Individualized Support</h4>
                              <p>At Henry Classes, we provide individualized support for each student. Our dedicated faculty members offer personalized guidance to address the unique needs of every student. Whether it's academic assistance, mentoring, or emotional support, we are here to help each student thrive. At Henry Classes, we prioritize the success and well-being of every individual student.</p>
                           </div>
                        </div>
                     </div>
                  </div>
               </div>
               <div class="col-lg-6">
                  <div  data-tilt data-tilt-max="5" data-tilt-speed="1000" class="single-image  wow fadeIn" data-wow-duration="2s">
                      <img src="<?php echo base_url()?><?php echo $getheading[0]['image3'];  ?>" alt="image" class="img-fluid"></div>
                
               </div>
            </div>
         </div>
      </section>
      <!--End why choose-->

<!-- START SECTION -->
   <section class=" about-dg-2 pb120 pt60 bg-flat1 m-t-c">
         <div class="container">
       
            <div class="row">
               
               <div class="col-lg-12 v-center">
                  <div class="common-heading-2 text-l">
                     <!-- <span class="text-effect-1">Enroll in Test Series for 370+ exams with</span> -->
                     <h2 class="mb20">Why Henry Classes Exam?</h2>
                     <p>Henry's Classes Exam is a test that measures students' understanding and knowledge of the 
material covered in their courses. It helps assess their academic progress and readiness for the next level of study.
</p>
                  </div>
               </div>
               <!-- four box star -->
               <div class="col-lg-12 v-center">
                   <div class="row justify-content-center">
               <div class="col-lg-6 col-sm-6 mt30  wow fadeIn" data-wow-delay=".2s">
                  <div class="s-block wide-sblock">
                     <div class="s-card-icon"><img src="images/icons/research.svg" alt="service" class="img-fluid"></div>
                     <div class="s-block-content">
                        <h4>Motivation and Accountability </h4>
                        <p>Exams can serve as a motivator by holding students accountable for their learning. Knowing that their understanding will be evaluated encourages
                        students to take their studies seriously and strive for higher performance, fostering a sense of responsibility towards their education.</p>
                     </div>
                  </div>
               </div>
               <div class="col-lg-6 col-sm-6 mt30 wow fadeIn" data-wow-delay=".5s">
                  <div class="s-block wide-sblock">
                     <div class="s-card-icon"><img src="images/icons/monitor.svg" alt="service" class="img-fluid"></div>
                     <div class="s-block-content">
                        <h4>Assessment of Understanding </h4>
                        <p>Exams allow instructors to measure students’ comprehension of the material. By testing their knowledge,
                        teachers can determine if students have effectively grasped the concepts and identify areas where they may need additional support or instruction.</p>
                     </div>
                  </div>
               </div>
               <div class="col-lg-6 col-sm-6 mt30 wow fadeIn" data-wow-delay=".8s">
                  <div class="s-block wide-sblock">
                     <div class="s-card-icon"><img src="images/icons/worker.svg" alt="service" class="img-fluid"></div>
                     <div class="s-block-content">
                        <h4>Encouragement of Consistent Study</h4>
                        <p>Regular exams motivate students to study consistently rather than cramming all the material at once. 
                        This promotes better retention and understanding, as students engage with the content on a more continuous basis.</p>
                     </div>
                  </div>
               </div>
               <div class="col-lg-6 col-sm-6 mt30 wow fadeIn" data-wow-delay="1.1s">
                  <div class="s-block wide-sblock">
                     <div class="s-card-icon"><img src="images/icons/explore-pass__illust.svg" alt="service" class="img-fluid"></div>
                     <div class="s-block-content">
                        <h4>Feedback for Improvement</h4>
                        <p>Exams provide valuable feedback to both students and teachers. Students can understand their strengths and weaknesses, 
                        which helps them focus on improving specific areas. Teachers can use exam results to adjust their teaching methods or address common misconceptions. </p>
                     </div>
                  </div>
               </div>
                  <!-- four box end -->
               </div>
            </div>
         </div>
      </section>
<!-- END SECTION -->

<!--Start Enquire Form-->
<section class="element-page pad-tb">
<div class="container">

<div class="row card-list">
  <div class="col-lg-4 col-md-6 grid-sizer"></div>
        <div class="col-lg-4 col-sm-6 single-card-item app">
          <div class="isotope_item hover-scale">
            <div class="item-image">
              <a href="javascript:void(0);"><img src="images/portfolio/IMG-20240229-WA0001.jpg" alt="portfolio" class="img-fluid"/> </a>
            </div>
            
          </div>
        </div>
        <div class="col-lg-4 col-sm-6 single-card-item graphic">
          <div class="isotope_item hover-scale">
            <div class="item-image">
              <a href="javascript:void(0);"><img src="images/portfolio/IMG-20240229-WA0002.jpg" alt="image" class="img-fluid"/> </a>
            </div>
           
          </div>
        </div>
        <div class="col-lg-4 col-sm-6 single-card-item website">
          <div class="isotope_item hover-scale">
            <div class="item-image">
              <a href="javascript:void(0);"><img src="images/portfolio/IMG-20240229-WA0003.jpg" alt="image" class="img-fluid"/> </a>
            </div>
          
          </div>
        </div>
    </div>
</div>
</section>



<!--start section-->

<section class="color20"> 
<div class="container">
<?php $filter =$this->db->query('select * from filters')->result_array();
    foreach ($filter as $filt) {
    $content_data=$this->db->query('select * from subject where filter="'.$filt['filter_name'].'"and status="active"')->result_array();
    if (count($content_data) > 0) {
    ?>  
       <div class="row">
        <div class="col-xl-12 col-lg-12 p-4">
            <div class="row d-flex align-items-center justify-content-center m-4">
                <h3 class="item_title v-center " style="text-transform: uppercase;">
                    <?php echo $filt['filter_name'];?> courses
                </h3>
                <p></p>
            </div>
            <div class="owl-carousel  owl-theme">
            <?php $subject=$this->db->query('select * from subject where filter ="'.$filt['filter_name'].'"')->result_array(); ?>
                <?php if (count($subject)>0) { foreach ($subject as $key => $value) {  ?>
                <?php $course=$this->db->query('select * from class where Id='.$value['class'])->result_array();  ?>
                <div class="item ">
                    <div class="card  nn-card-set" style="width:; height: 30rem;">
                        <img class="card-img-top p-1 thumbnill-img" src="<?php echo base_url()?><?php echo $value['image'];?>" alt="Card image cap "
                        style="width:100%;height:40%;">
                        <div class="card-body">
                            <h6 class="card-title d-flex align-items-left" style="height:10%;">
                               <?php echo $course[0]['className']; ?> | <?php echo $value['subjectName'] ?>
                            </h6>
                            <p class="card-text d-flex text-justify" style="height:68%;font-size: 0.9rem;
    line-height: 1.6;">
                                <?php echo substr($value['description'],0,200) ;?>
                            </p>
                            
                            <style>
                            
                                .btn-style-four {
    position: relative;
    color: #fff;
    font-size: 16px;
    line-height: 26px;
    font-weight: 600;
    padding: 12px 35px;
    border-radius: 3px;
    background-color: #403ab4;
    box-shadow: 0 11px 21.25px 3.75px rgba(194, 191, 255, .65);
    
}
                            </style>
                            <div class="mt-2 text-center" >
                                <a href="<?php echo base_url()?>view-course/<?php echo $value['slug']?>" class="btn btn-primary mb-2 btn-style-four">
                                View More
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
                <?php }} ?>
            </div>            
        </div>
    </div>
        <?php }} ?>
       <div class="row">
<?php $demoCoursevideo=$this->db->query('select * from subject where demoVideo <>"null" and demovideo <> " "')->result_array(); ?>
             <?php if (count($demoCoursevideo)>0) { ?>   
            <div class="col-lg-12 col-md-12">
                <div class="row  m-4">
                    <div class="col-lg-12 col-sm-12 col-md-12 ">
                        <h3 class="item_title v-center d-flex align-items-center justify-content-center " style="text-transform: uppercase;">
                            Demo Videos  
                        </h3>
                    </div>
                </div>
            </div>
            <div class="owl-carousel  owl-theme">
                <?php 
                    foreach ($demoCoursevideo as $key => $courseDemo) {  
                        if($courseDemo['demoVideo'] != NULL || $courseDemo['demoVideo'] != '')
                        {
                            $split = explode('/watch?v=',$courseDemo['demoVideo']);
                            if(count($split) >= 1)
                            {
                                $finalLink = $split[0].'/embed/'.$split[1];
                            }else{
                                $finalLink = $courseDemo['demoVideo'];
                            }
                        }else{
                            $finalLink = '';
                        }
                ?>
                <?php $bookdetails=$this->db->query('select * from books where subject="'.$courseDemo['Id'].'"and status="active"')->result_array();  ?>
                <?php 
                        if($finalLink != ''){
                        ?>
                        
                    
                <div class="item ">
                    <div class="card " style="width:; height: 25rem;">
                        <div class="embed-responsive embed-responsive-16by9">
                            <iframe class="embed-responsive-item" src="<?php echo $finalLink; ?>" allowfullscreen></iframe>
                        </div>      
                        </iframe>
                        <div class="card-body">
                            <?php $course=$this->db->query('select * from class where Id='.$courseDemo['class'])->result_array();  ?>
                            <h6 class="card-title d-flex align-items-left" style="height:20%;">
                               <?php echo $course[0]['className']; ?> | <?php echo $courseDemo['subjectName'] ?>
                            </h6>
                            <p class="card-text d-flex align-items-left " style="height:50%;">
                                    <?php echo substr($courseDemo['description'],0,70) ;?>
                            
                            </p>
                            <div class="mt-2">
                                <a href="<?php echo base_url()?>view-course/<?php echo $courseDemo['slug']?>" class="btn btn-primary mb-2">
                                View More
                                </a>
                            </div>
                        </div>
                     <?php }?>
                    </div>
                </div>
                <?php  } ?>
            </div>


            </div>
            </div>
            <div class="row ">
                <div class="-cta-btn mt-4 ">
                <div class="free-cta-title v-center wow zoomInDown" data-wow-delay=".9s">
                <a href="<?php echo base_url()?>home/seeallDemo" class="btn-main bg-btn5 lnk mt40 mb-4 v-center">Explore More Video<i class="fas fa-chevron-right fa-icon"></i><span class="circle"></span></a>
                </div>
                </div>
                
            <?php } ?>
        </div> 
    </div>
</section>


<!--Start work-category-->
        <section class=" work-category pad-tb">

            <div class="container" id="pop">
                <div class="row justify-content-center">
                    <div class="col-lg-8">
                        <div class="common-heading ptag">
                            <!--<span>We Have Worked Across Multiple Industries</span>-->
                            <h2>POPULAR EXAMS</h2>
                            <p>We offer complete and useful materials to aspirant students preparing for admission exams  likeJEE, OUAT, NEST and NEET. Our purpose is to support students in achieving theirobjectives..</p>
                        </div>
                    </div>
                </div>
                <div class="row mt30">
                    <div class="col-lg-12 shadow " style="box-shadow:0px 2px 3px lightgrey;border-radius:5px;padding:2rem;background:white;">
                        <style>
                            .carousel{
                              width:90%;
                              margin:0px auto;
                            }
                            .slick-slide{
                              margin:10px;
                            }
                            .wow{
                                visibility:visible!important;
                            }
                            .slick-slide img{
                              width:100%;
                              border: 2px solid #fff;
                            }
                            .slick-prev::before,.slick-next::before{
                                color:grey;
                            }
                            .slick-dots li button:before {
                              font-size:20px;
                              color:white;
                            }
                            .parent{
                                display:flex;
                                flex-wrap:wrap;
                            }
                        </style>
                        <div class="carousel">
                            <?php $cate=$this->db->query('select * from class')->result_array(); ?>
                            <?php
                            $i=0;
                            foreach($cate as $ct) { ?>
                                
                            <a href="javascript:void(0)" class="btn btn-outline-primary <?php if($i==0){ echo "active"; } ?>"  onclick="showAccordingly(this,'<?php echo $ct['id']; ?>',<?php echo $i; ?>)" style="border-radius:25px;"><?php echo $ct['className']; ?></a>    
                        <?php   $i++;
                        }
                            ?>
                            
                           
                        </div>
                    </div>
                    <script>
                        function showAccordingly(ele,type,index)
                        {
                            $('.carousel a').removeClass('active');
                            $(ele).addClass('active');
                            let parent = $('.exam-content').find('.parent');
                            for(let i=0;i<parent.length;i++)
                            {
                                if(i !=index)
                                {
                                    $(parent[i]).addClass('d-none');
                                    
                                }else
                                {
                                    $(parent[i]).removeClass('d-none');
                                }
                            }
                        }
                        
                    </script>
                </div>
                <div class="row mt30">
                    <div class="exam-content" style="width:100%;">
                        <?php
                            $i=0;
                            foreach($cate as $ctt) {
                                
                            ?>
                        <div style="width:100%;" class=" parent <?php echo $ctt['id']; ?> <?php if($i !=0){ echo "d-none"; } ?>">
                            <?php  
                                $sub_cate=$this->db->query('select * from subject where class="'.$ctt['Id'].'"and status="active"')->result_array(); 
                                foreach($sub_cate as $sc) { 
                            ?>
                            <div class="col-lg-3 col-sm-6 col-6 wow fadeIn " data-wow-delay="0.1s"> 
                                <a href="<?php echo base_url(); ?>test-series/<?php echo $sc['slug']; ?>">
                                    <div class="industry-workfor hoshd shadow">
                                        <img src="<?php echo base_url(); ?><?php echo $sc['image']; ?>" alt="img" style="width: 4rem; height:4rem;">
                                        <h6><?php echo $sc['subjectName']; ?></h6>
                                    </div>
                                 </a>
                            </div>
                            <?php } ?>
                        </div>    
                        <?php $i++; }  ?>
                    </div>
                </div>
            </section>
            <!--End  work-category-->
            

<script src="https://cdn.jsdelivr.net/npm/swiper@8/swiper-bundle.min.js"></script>

<section class="work-category pad-tb d-none" >
    <div class="container">
    <div class="row upset link-hover shape-num justify-content-center">
        <h3 style="word-spacing:4px;">
        Offline Courses
        </h3>
    </div>
    <div class="row upset link-hover shape-num justify-content-center slider">
        <?php
            $getcoure = $this->db->query('select * from  frenchise_details ')->result_array();
            if(count($getcoure) > 0)
           {
            foreach ($getcoure as $key => $value) {
            
        ?>
        
        <div class="col-lg-4 col-sm-6 mt30 shape-loc wow fadeInUp" data-wow-delay="0.2s" >
        <div class="card" style="width:16rem; height:27rem;">
            <?php 
                if($value['image']!=null && file_exists($value['image'])){
                ?>
                <img class="card-img-top" style="height:10rem;" src="<?php echo base_url(); ?><?php echo $value['image']; ?>" alt="Card image cap">
                <?php }else{ ?>
                    <img class="card-img-top" style="height:10rem;" src="<?php echo base_url(); ?>upload/logo/1.png" alt="">
                <?php } ?>
                <div class="card-body">
                    <h5 class="card-title" style="height:3rem;">
                        <?php echo $value['name']?>
                    </h5>
                    <p class="card-text text-justify" style="height:6rem;">
                        <?php echo substr($value['paragraph'],0,100)."...." ?> .
                    </p>
                    <a href="<?php echo base_url()?>offline-course/<?php echo $value['slug'];?>"style="height:; color:#ff1f8e;" class=" mt-5">
                        View More <i class="fas fa-chevron-right fa-icon"></i>
                    </a>
                </div>
        </div>
    </div> 
       
    <?php } } ?>

</div>
<div class="-cta-btn mt70">
<div class="free-cta-title v-center wow zoomInDown" data-wow-delay=".9s">
    <a href="<?php echo base_url()?>home/MoreOffline" class="btn-main bg-btn5 lnk mt40 mb-4 v-center">More Offline Courses<i class="fas fa-chevron-right fa-icon"></i><span class="circle"></span></a>
</div>
</div>
</div>
</section>
