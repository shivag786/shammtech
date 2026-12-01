<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/lottie-web/5.12.1/lottie.min.js"></script>
<style>
    .overlay { display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0, 0, 0, 0.5); backdrop-filter: blur(1px);z-index: 8888; }
     .popup_co { display: none; position: fixed; top: 50%; left: 50%; transform: translate(-50%, -50%);
 width: 22rem; background: white; padding: 20px; border-radius: 8px; box-shadow: 0 0 10px rgba(0,0,0,0.3);z-index:9999}
        .popup_co h2 { margin-top: 0; }
        .coupon-list { list-style: none; padding: 0; }
        .coupon-item { display: flex; justify-content: space-between; margin: 5px 0; padding: 8px; background: #f1f1f1; border-radius: 4px;border: 2px dashed; }
        .close-btn_co, .apply-btn_co { background: red; color: white; border: none; padding: 5px 10px; cursor: pointer; border-radius: 4px; }
        .apply-btn_co { background: green; }
        .cppp
        {
            cursor: pointer;
    color: cyan;
    font-weight: 700;
        }
        .v-none {
    visibility: hidden !important;
}
    .owl-item img{
        height: 150px!important;
    }
    .owl-carousel .owl-dots{
        padding: 0;
    }
    .testimonial-section {
        text-align: center;
        padding: 50px 0;
    }
    .testimonial-card {
        background: #fff;
        border-radius: 10px;
        padding: 20px;
        box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
        min-height: 280px;
    }
    .testimonial-text {
        font-size: 1rem;
        color: #333;
        margin-bottom: 15px;
    }
    .testimonial-author {
        font-weight: bold;
        color: #0056b3;
        margin-top: 10px;
    }
    .testimonial-role {
        color: gray;
        font-size: 0.9rem;
    }
    .testimonial-img {
        width: 50px;
        height: 50px;
        border-radius: 50%;
        object-fit: cover;
        margin-top: 10px;
    }
</style>
<style>
    .disabled{
        pointer-events: none;
    }
    .stats-section {
        background-color: #0d487a;
        color: white;
        padding: 20px 0;
    }
    .stat-box h4{
        color: white;
    }
    .stat-box {
        text-align: center;
        padding: 15px;
        color: white;
    }
    .stat-box i {
        font-size: 30px;
        margin-bottom: 10px;
    }

    .hero-text {
        text-align: center;
    }
    .hero-text h1 {
        color: red;
        font-weight: bold;
    }
    .info-btn {
        background-color: red;
        color: white;
        padding: 10px 20px;
        text-decoration: none;
        border-radius: 5px;
        display: inline-block;
    }
    .info-btn:hover {
        background-color: darkred;
    }
    .form-card {
        background: white;
        padding: 20px;
        border-radius: 10px;
        box-shadow: 0px 0px 10px rgba(0, 0, 0, 0.1);
    }

    .form-card .form-check-label{
        line-height: 1.4rem;
    }

    .form-card a{
        color:red;
        text-decoration: underline;
    }

    .form-header {
        background-color: red;
        color: white;
        padding: 10px;
        text-align: center;
        border-radius: 10px 10px 0 0;
    }
    .form-header h5{
        color: white;
    }
</style>
<style>
    .bg-gradient122
    {
        background: linear-gradient(to right, #3f36b9, #20206b, #20206b)!important;
    }
    .f-s-12
    {
        font-size: 12px !important;
        
        line-height: 18px;

    }
    .n_btn
    {
        padding: 3px 11px;
        line-height: 30px;
        border-radius: 6px;
        margin-top: 3px;
        background: #1c0aa8;
    }
    .n_btn2{
        
        background: #2196F3 !important;
    }
    .n_btn1{
        
        background: #FF5722 !important;
    }
</style>
 <style>
      
      .new_service_box_height{
          height: 170px;!important;
      }
  </style>
     
    <style>
    .faq-header {
        text-align: center;
        margin: 20px 0;
    }
    .card {
        margin-bottom: 15px;
    }
    .card-header {
        background-color: #f8f9fa;
        font-weight: bold;
    }
    .card-header button {
        text-align: left;
        width: 100%;
        font-size: 16px;
        color: #000;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }
    .card-header button .fas {
        transition: transform 0.3s ease;
    }
    .card-header button.collapsed .fas {
        transform: rotate(0);
    }
    .card-header button:not(.collapsed) .fas {
        transform: rotate(180deg);
    }
    .card-header button:focus {
        outline: none;
        box-shadow: none;
    }
    .card-header .btn-link1:hover {
        color: #0d0d0d;
        text-decoration: none;
        font-weight: 500;
    }
    .section-title {
        text-align: center;
        font-size: 32px;
        font-weight: bold;
        margin-top: 20px;
        margin-bottom: 30px;
    }
    .teacher-card {
        border: none;
        border-radius: 10px;
        box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        overflow: hidden;
        transition: transform 0.3s ease, box-shadow 0.3s ease;
    }
    .teacher-card:hover {
        transform: translateY(-10px);
        box-shadow: 0 8px 12px rgba(0, 0, 0, 0.2);
    }
    .teacher-card img {
        width: 100%;
        max-height: 200px;
        min-height: 200px;
    }
    .teacher-card-body {
        padding: 5px 0px;
        text-align: center;
    }
    .teacher-card-body h5 {
        font-size: 18px;
        font-weight: bold;
        line-height: inherit;
    }
    .teacher-card-body p {
       margin: 0;
        font-size: 14px;
        color: black;
        font-weight: 700;
       
    }
    .custom-card {
        background-color: #d7e8ff;
        border-radius: 10px;
        padding: 20px;
        text-align: left;
    }
    .btn-primary {
        background-color: #0066ff;
        border: none;
    }
    .icon {
        font-size: 30px;
    }
    .lotti_width_height
    {
        width: 400px;
    }
    .bg-cus-1
    {
         background-color: antiquewhite !important;
    }
</style>
 <!--Start Hero-->
      <section class="hero-card-web bg-gradient122 shape-bg3">
         <div class="hero-main-rp container-fluid">
             <?php
             $settings=$this->db->query('select * from about_us')->result_array();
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
                     <span>🌟 Unlock Your Potential with Our Premier JEE & NEET Coaching! 🌟</span>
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
     
     <div class="container mt-5">
        <h5 class="text-dark font-weight-bold">🎯 Your Path to Success – JEE | NEET | OUAT | CBSE | NEST Coaching</h5>
        <div class="row mt-4">
            <div class="col-md-6" style="    text-align: -webkit-center;">
                <div id="lottie-animation0" class="lotti_width_height lotti1"></div>
            </div>
            <div class="col-md-6 mt-md-2">
                
                <div class="custom-card mb-3 bg-cus-1">
                    <h5>  Course Details</h5>
                    <p class="f-s-12 font-weight-bold">Join our expert-led coaching programs for JEE, NEET, OUAT, CBSE, and NEST. Our structured courses include live interactive classes, doubt-solving sessions, and a strategic study plan to help you excel in your exams. Personalized mentorship ensures you stay on track for success!</p>
                    <a href="#our_cor" class="btn btn-primary mt-2 n_btn n_btn1">📝 View Course Details</a>
                    
                </div>
                <div class="custom-card mb-3">
                    <h5> Course Material</h5>
                    <p class="f-s-12 font-weight-bold">Gain access to comprehensive study materials covering all subjects with:<br>
                    📌 Previous Year Question Papers (PYQ) – Practice with real exam questions for better understanding and accuracy.<br>
                    📌 Topic-wise Exercises – Strengthen problem-solving skills with carefully curated questions for each chapter.<br>
                    📌 Detailed Theory Notes (PDFs) – In-depth explanations, important formulas, and key concepts to build a strong foundation.</p>
                    <a href="#our_cor" class="btn btn-primary mt-2 n_btn n_btn2">📚 Download Study Material</a>
                    
                </div>
            </div>
        </div>
    </div>
    <div class="container mt-5">
        <h4 class="text-dark font-weight-bold">📝 Smart Practice & Online Exams – Boost Your Success!</h4>
        <div class="row mt-4">
            
            <div class="col-md-6">
                
                <div class="custom-card mb-3 bg-cus-1">
                    <h5>Self-Practice & Custom Exams</h5>
                    <p class="f-s-12 font-weight-bold">Take control of your preparation! Create your own customized exams by selecting your course, subjects, and timing. Practice at your own pace with real-time performance analysis to improve your accuracy and speed.
                    </p>
                    <a href="<?=base_url()?>home/my_activity" class="btn btn-primary mt-2 n_btn n_btn2">🎯 Start Practice Now</a>
                    
                </div>
                <div class="custom-card mb-3">
                    <h5>Online Exams by <?=$settings[0]['value']?></h5>
                    <p class="f-s-12 font-weight-bold">Get exam-ready with full-length tests conducted by <?=$settings[0]['value']?>. Our institute-designed exams follow the latest pattern, helping students analyze their strengths and weaknesses for the best preparation.</p>
                    <a href="<?=base_url()?>home/my_activity" class="btn btn-primary mt-2 n_btn n_btn1">🏆 Take Institute Exam</a>
                    
                </div>
            </div>
            <div class="col-md-6" style="    text-align: -webkit-center;">
                <div id="lottie-animation0" class="lotti_width_height lotti2"></div>
            </div>
        </div>
    </div>
      <section class="service-section-prb pad-tb" style="margin-top:10px" id="our_cor">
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
            <div class="row text-center stats-section">
                <div class="col-md-3 stat-box">
                    <i class="fas fa-user-graduate"></i>
                    <h4>3500+</h4>
                    <p>Happy Students</p>
                </div>
                <div class="col-md-3 stat-box">
                    <i class="fas fa-graduation-cap"></i>
                    <h4>27+</h4>
                    <p>Experience Teachers</p>
                </div>
                <div class="col-md-3 stat-box">
                    <i class="fas fa-user-md"></i>
                    <h4>6+</h4>
                    <p>Courses</p>
                </div>
                <div class="col-md-3 stat-box">
                    <i class="fas fa-percentage"></i>
                    <h4>6+</h4>
                    <p>Popular Exams</p>
                </div>
            </div>
         </div>
      </section>
      <!--End why choose-->

      <div class="container my-5">
    <div class="row">
        <!-- Left Content -->
        <div class="col-md-6">
            <div class="hero-text">
                <h1>Admissions Open For 2025</h1>
                <h4 class="mt-2">Welcome To <?=$settings[0]['value']?> - Best Coaching Institute in Odisha</h4>
                <p class="mt-2">
                    The Best Coaching Institute in Odisha offers preparation for NEET, JEE, OUAT, and NEST exams. Join us to excel in these competitive tests! Start preparing for entrance exams with <?=$settings[0]['value']?>, where our experienced and knowledgeable teachers will g.
                </p>
                <a href="<?=base_url().$settings[0]['booklet_link']??''?>" class="info-btn mt-3 text-white" target="_blank">Information Booklet 2025</a>
            </div>
        </div>

        <!-- Right Form -->
        <div class="col-md-6">
            <div class="form-card">
                <div class="form-header">
                    <h5><i class="fa fa-graduation-cap"></i> Enquiry Form</h5>
                </div>
                <form id="enquiryForm">
                    <div class="row">
                        <div class="col-12 col-md-6 mt-3">
                            <label class="text-dark"><b>Student Name</b></label>
                            <input type="text" class="form-control" name="Name" placeholder="Student Name">
                        </div>
                        <div class="col-12 col-md-6 mt-3">
                            <label class="text-dark"><b>Mobile Number</b></label>
                            <div class="input-group w-100">
                              <span class="input-group-text" id="basic-addon1">+91</span>
                              <input type="number" name="mobileNumber" class="form-control" required placeholder="Mobile Number" aria-label="Mobile Number" aria-describedby="basic-addon1">
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-12 col-md mt-3">
                            <label class="text-dark"><b>Select Interested Course</b></label>
                            <select name="interestedCourse" class="form-control" required>
                                <option value="">Select Interested Course</option>
                                <option value="JEE">JEE</option>
                                <option value="NEET">NEET</option>
                                <option value="OUAT">OUAT</option>
                                <option value="NEST">NEST</option>
                                <option value="CRASH COURSE">CRASH COURSE</option>
                                <option value="REGULAR COURSE">REGULAR COURSE</option>
                                <option value="INTEGRATED COURSE FOR 11TH">INTEGRATED COURSE CLASS FOR 11TH</option>
                                <option value="INTEGRATED COURSE FOR 12TH">INTEGRATED COURSE CLASS FOR 12TH</option>
                                <option value="TEST SERIES">TEST SERIES</option>
                            </select>  
                        </div>
                        <div class="col-12 col-md mt-3">
                            <label class="text-dark"><b>Select Mode Of Course</b></label>
                            <select class="form-control" name="modeOfCourse" required>
                                <option value="">Select Mode Of Course</option>
                                <option value="online">Online</option>
                                <option value="offline">Offline</option>
                                <option value="both">Both</option>
                            </select>
                        </div>
                    </div>
                    <div class="form-check  mt-3">
                        <input type="checkbox" id="terms" class="form-check-input" required onclick="enableBtnSubmit(this)">
                        <label for="terms" class="form-check-label d-md-block d-none">
                            I agree to the <a href="<?= base_url(); ?>Terms-and-conditions">Terms and Conditions</a> and <br><a class="mt-3" href="<?= base_url(); ?>privacy-policy">Privacy Policy</a>
                        </label>
                        <label for="terms" class="form-check-label d-md-none d-block">
                            I agree to the <a href="<?= base_url(); ?>Terms-and-conditions">Terms and Conditions</a> and <a class="mt-3" href="<?= base_url(); ?>privacy-policy">Privacy Policy</a>
                        </label>
                    </div>
                    <button type="submit" id="btnSubmit" class="btn btn-danger disabled w-100 mt-3">Submit</button>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- START SECTION -->
   <section class=" about-dg-2 pb120 pt60 bg-flat1 m-t-c">
         <div class="container">
       
            <div class="row">
               
               <div class="col-lg-12 v-center">
                  <div class="common-heading-2 text-l">
                     <!-- <span class="text-effect-1">Enroll in Test Series for 370+ exams with</span> -->
                     <h2 class="mb20">Why <?=$settings[0]['value']?> Exam?</h2>
                     <p>Henry's Classes Exam is a test that measures students' understanding and knowledge of the 
material covered in their courses. It helps assess their academic progress and readiness for the next level of study.
</p>
                  </div>
               </div>
               <!-- four box star -->
               <div class="col-lg-12 v-center">
                   <div class="row justify-content-center1">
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
                                <p>Exams allow instructors to measure students� comprehension of the material. By testing their knowledge,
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
<section class="element-page pad-tb d-none">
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
                    <div class="card  nn-card-set" style="width:; heightq: 30rem;">
                        <img class="card-img-top p-1 thumbnill-img" src="<?php echo base_url()?><?php echo $value['image'];?>" alt="Card image cap "
                        style="width:100%;height:40%;">
                        <div class="card-body">
                            <h6 class="card-title d-flex align-items-left" style="height:10%;">
                               <?php echo $course[0]['className']; ?> | <?php echo $value['subjectName'] ?>
                            </h6>
                            <p class="card-text d-flex1 text-justify d-none" style="1:68%;font-size: 0.9rem;    line-height: 1.6;">
                                <?php echo substr($value['description'],0,200) ;?>
                            </p>
                            
                            <p>
                                <?php 
                                    $cop_del=$this->db->query('select * from coupons where   course_id='.$value['Id'].' and course_cat_id='.$value['class'])->result_array();
                                    if ($value['type']=='Paid')
                                    { 
                                ?>
                                    <label class="mb-0 rupee-size color2"><i class="fa fa-rupee cut"></i> 
                                    <s class="cut"> <?php echo  $value['price']+2000; ?>  </s>   &nbsp; <i class="fa fa-rupee" style="color:#ff3030;font-weight:bold;"></i> 
                                     <span class="c_price" style="color:#ff3030;font-weight:bold;"><?php echo  $value['price']; ?></span>  
                                     <p class="cppp <?=(count($cop_del)>0) ? 'ppp' : 'd-none'?>" style="color:cornflowerblue;"><u><?=count($cop_del)?> Coupon Available</u></p>
                                     <p class="cop_del_p"></p>
                                     </label> 
                                    
                                <?php } else { ?>
                                <?php } ?>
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
                    <div class="card " style="width:; heightq: 25rem;">
                        <div class="embed-responsive embed-responsive-16by9">
                            <iframe class="embed-responsive-item" src="<?php echo $finalLink; ?>" allowfullscreen></iframe>
                        </div>      
                        </iframe>
                        <div class="card-body">
                            <?php $course=$this->db->query('select * from class where Id='.$courseDemo['class'])->result_array();  ?>
                            <h6 class="card-title d-flex align-items-left" style="height:20%;">
                               <?php echo $course[0]['className']; ?> | <?php echo $courseDemo['subjectName'] ?>
                            </h6>
                            <p class="card-text d-flex1 align-items-left d-none" style="height1:50%;">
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
        <section class=" work-category pad-tb d-none">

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
<div class="container">
    <h2 class="section-title">Meet Our Expert Teachers</h2>
    <div class="row">
             <?php
                $teachers = $this->db->query('SELECT * FROM teachers WHERE status = 1 ORDER BY id ASC LIMIT 4')->result_array();
               
            ?>
             <?php foreach ($teachers as $kt1=>$th): ?>
                <div class="col-md-3">
                    <div class="card teacher-card">
                        <img src="<?=base_url().$th['img']?>" alt="<?=$th['name']?>">
                        <div class="card-body teacher-card-body">
                            <h5><?=$th['name']?></h5>
                            <p class="text-dark"><b>( <?=$th['subject']?> Faculty )</b></p>
                            <p><b><?=$th['qualification']?></b></p>
                            <p><?=$th['des']?></p>
                        </div>
                    </div>
                </div>
                 <?php endforeach; ?>
           
        </div>
</div>
<div class="row">
    <div class="col-12 m-4 text-center">
        <a href="<?=base_url()?>our-teachers/faculty" class="btn btn-primary ">  View More  </a>
    </div>
</div>

<?php 
    $getTestimonial = $this->db->query('select * from testimonial')->result_array();
    if(count($getTestimonial) > 0)
    {
?>
<div class="container testimonial-section">
    <h2 class="fw-bold">Words of Admiration</h2>
    <p class="text-muted mt-3">As we set on a new journey, here are a few prominent voices that reflect our commitment and dedication.</p>

    <div class="row justify-content-center mx-2">
        <?php 
            foreach($getTestimonial as $k=>$v)
            {
        ?>
        <div class="col-md-4 mt-4">
            <div class="testimonial-card flex-fill d-flex align-items-center">
                <p class="testimonial-text">"<?= $v['details']; ?>"</p>
            </div>
            <div class="row align-items-center">
                <div class="col-2">
                    <img src="<?= base_url().''.$v['image']; ?>" class="testimonial-img" alt="<?= $v['name']; ?>">  
                </div>
                <div class="col-10 text-left">
                    <p class="testimonial-author"><?= $v['name']; ?></p>  
                </div>
            </div>
        </div>
        <?php } ?>
    </div>
</div>
<?php } ?>

<div class="container">
    <h2 class="faq-header">Frequently Asked Questions</h2>
    <div class="row">
        <div class="col-md-6">
            <div id="faqAccordion_1">
                <?php
                    $faqs = $this->db->query('SELECT ROW_NUMBER() OVER (ORDER BY id) AS sn, id,question,answer,status FROM faq_home WHERE status = 1 ORDER BY id ASC')->result_array();
                    $kf=0;
                ?>
                <?php foreach ($faqs as $kf1=>$fq): ?>
                    <?php 
                    $kf=$fq['sn'];
                    if($kf%2 ==1)
                    {
                        continue;
                    }
                    if($kf > 10)
                    {
                        break;
                    }
                    $show='s';$fup='down';$fcl='collapsed';$ftr='flase';
                    
                    if($kf==2)
                    {
                        $show='show';
                        $fup='down';
                        $fcl='c1';$ftr='true';
                    }
                    ?>
                    <div class="card ">
                        <div class="card-header" id="heading_<?= $fq['id'] ?>">
                            <h5 class="mb-0">
                                <button class="btn btn-link1 <?=$fcl?>" type="button" data-toggle="collapse" data-target="#collaps_<?= $fq['id'] ?>" aria-expanded="<?=$ftr?>" aria-controls="collaps_<?= $fq['id'] ?>">
                                   <?= $fq['question'] ?> 
                                    <i class="fas fa-chevron-<?=$fup??'up'?>"></i>
                                </button>
                            </h5>
                        </div>
                        <div id="collaps_<?= $fq['id'] ?>" class="collapse <?=$show?>" aria-labelledby="heading_<?= $fq['id'] ?>" data-parent="#faqAccordion_1">
                            <div class="card-body">
                                <?= $fq['answer'] ?>
                            </div>
                        </div>
                    </div>
               <?php endforeach; ?>
        
            </div>
        </div>
        <div class="col-md-6">
            <div id="faqAccordion_2">
                
                <?php foreach ($faqs as $kf1=>$fq): ?>
                    <?php 
                    $kf=$fq['sn'];
                    if($kf%2 ==0)
                    {
                        continue;
                    }
                    if($kf > 10)
                    {
                        break;
                    }
                   $show='s';$fup='down';$fcl='collapsed';$ftr='flase';
                   
                    if($kf==2)
                    {
                        $show='show';
                        $fup='down';
                        $fcl='c1';$ftr='true';
                    }
                    
                    
                    ?>
                    <div class="card ">
                        <div class="card-header" id="heading_<?= $fq['id'] ?>">
                            <h5 class="mb-0">
                                <button class="btn btn-link1 <?=$fcl?>" type="button" data-toggle="collapse" data-target="#collaps_<?= $fq['id'] ?>" aria-expanded="<?=$ftr?>" aria-controls="collaps_<?= $fq['id'] ?>">
                                   <?= $fq['question'] ?>
                                    <i class="fas fa-chevron-<?=$fup??'up'?>"></i>
                                </button>
                            </h5>
                        </div>
                        <div id="collaps_<?= $fq['id'] ?>" class="collapse <?=$show?>" aria-labelledby="heading_<?= $fq['id'] ?>" data-parent="#faqAccordion_2">
                            <div class="card-body">
                                <?= $fq['answer'] ?>
                            </div>
                        </div>
                    </div>
               <?php endforeach; ?>
                
            </div>
        </div>
    </div>
</div>
<div class="row">
    <div class="col-12 m-4 text-center">
        <a href="<?=base_url()?>faqs-home/Faq" class="btn btn-primary ">  View More  </a>
    </div>
</div>
<div class="overlay" id="overlay" ></div>
<div class="popup_co" id="couponPopup">
        <h4 class="mb-3"> Available Coupons</h4>
        <ul class="coupon-list" id="couponList"></ul>
        <input type="text" id="couponInput" placeholder="Enter coupon code" class=" d-none">
        <button class="apply-btn_co d-none" onclick="addAndApplyCoupon()">Add & Apply</button>
        <button class="close-btn_co mt-3" onclick="closePopup()">Close</button>
    </div>
<script>
    lottie.loadAnimation({
        container: document.querySelector('.lotti1'),
        renderer: 'svg', // SVG format me render karne ke liye
        path: "<?=base_url()?>assets/img/boy_reading_book.json"
    });
    lottie.loadAnimation({
        container: document.querySelector('.lotti2'),
        renderer: 'svg', // SVG format me render karne ke liye
        path: "<?=base_url()?>assets/img/online_test_animation.json"
    });
</script>
<script src="//cdn.jsdelivr.net/npm/sweetalert2@11"></script>


<script>
    
    function enableBtnSubmit(ele)
    {
        if($(ele).is(':checked'))
        {
            $('#btnSubmit').removeClass('disabled');
        }else{
            $('#btnSubmit').addClass('disabled');
        }
    }
  
    $('#enquiryForm').on('submit',function(e)
    {
        e.preventDefault();
        let data = $(this).serialize();
        $.ajax({
            url:'<?= base_url(); ?>Home/saveHomeEnquiry',
            data:data,
            type:'POST',
            success:function(res)
            {
                Swal.fire(
                    'Success',
                    'Thank You For Enqiry  We Will revert you Soon . ',
                    'success'
                ).then(() => {
                    window.location.reload();  
                })
            }
        })
    })
    
    function showPopup() {
        document.getElementById("couponPopup").style.display = "block";
        document.getElementById("overlay").style.display = "block";
        let couponList = document.getElementById("couponList");
        couponList.innerHTML = "";
        
        availableCoupons.forEach((coupon, index) => {
            let li = document.createElement("li");
            li.className = "coupon-item";
            let camt = coupon.split("&#8377")[1];
            li.innerHTML = `${coupon} <button class='apply-btn_co' onclick='applyCoupon(${index},this)' data-amt='${camt}'>Apply</button>`;
            couponList.appendChild(li);
        });
        $('.cop_del_p').html('');
        if(appliedCoupons.length > 0)
        {
            $('.cop_del_p').html(appliedCoupons.length+ ' Coupon Applied');
        }
    }
    
    function closePopup() {
        document.getElementById("couponPopup").style.display = "none";
        document.getElementById("overlay").style.display = "none";
        // if(appliedCoupons.length > 0)
        // {
        //     $('.by1').addClass('d-none');
        //     $('.by2').removeClass('d-none');
        // }
        // else
        // {
        //     $('.by1').removeClass('d-none');
        //     $('.by2').addClass('d-none');
        // }
    }
</script>