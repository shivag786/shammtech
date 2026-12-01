<style>
marquee a:visited {
  color: yellow;
}
</style>
<div class="wrapper">
    <div class="sa4d25">
        <div class="container-fluid">
            
        <div class="row mb-3 p-1 rounded d-none">
            <p class="mr-3">Download Application For Live Classes</p>
            <a href="https://play.google.com/store/apps/details?id=co.groot.khtsl " target="_blank"  class="btn btn-warning rounded" style="color:white;">Download</a>
            
        </div>
        <div class="row mb-3 p-1 bg-danger rounded">
            
        <div class="col-md-12 rounded p-1"style="border: 2px dashed white ;">       <marquee style="color: white;font-size: 1.5rem;" height="20" >
                 
            <?php
            $value=''; 
            $purchases_course=$this->db->query('select * from transactions where userId="'.$_SESSION['userId'].'"and paymentStatus="Success"')->result_array();
                foreach ($purchases_course as $key => $value) {
                    $value=$value['courseId'];
                    $class=$this->db->query('select * from live_class__link where course="'.$value.'"')->result_array();
                    $newDate = date("Y-m-d", strtotime($class[0]['time']));      
                    $currentdate =date('Y-m-d');
                    $courseName=$this->db->query('select * from subject where Id="'.$value.'"')->result_array();
                ?>
            <?php if($currentdate <= $newDate){ ?>    
                   Notification For <?php echo $courseName[0]['subjectName']; ?> Live Class :
                    <a href="<?php echo $class[0]['link']; ?>" class="link-light" target="_blank "style="font-size:1rem;"><?php echo $class[0]['notification']; ?></a>
                        &nbsp;&nbsp;&nbsp;               
             <?php }else{} ?>
            <?php   }
                 ?> 
             </marquee>
            </div>
            
            </div>
                   
            <div class="row">
                <div class="col-xl-9 col-lg-8">
                    <?php 
                        $getSubjects = $this->db->query('select * from class')->result_array();
                        if(count($getSubjects) > 0)
                        {
                    ?>
                     <div class="section3125">
                        <h4 class="item_title">Categories</h4>
                        <!-- <a href="<?php echo base_url(); ?>view-all-subjects" class="see150">See all</a> -->
                        <div class="la5lo1">
                            <div class="owl-carousel live_stream owl-theme">
                                <?php 
                                    foreach($getSubjects as $k=>$v)
                                    {
                                ?>
                                <div class="item">
                                    <div class="stream_1">
                                        <a href="<?php echo base_url(); ?>course/viewBooks/<?php echo $v['slug']; ?>" class="stream_bg">
                                            <h4><?php echo $v['className']; ?></h4>
                                            <!-- <p><span></span></p> -->
                                        </a>
                                    </div>
                                </div>
                                <?php } ?>
                            </div>
                        </div>
                    </div>
                     <?php } ?>
                    <?php 
                        $getBooks = $this->db->query("select * from subject where status='active' and class=". $_SESSION['class'])->result_array();
                        if(count($getBooks) > 0)
                        {
                    ?>
                    <div class="section3125 mt-50">
                        <h4 class="item_title">Courses</h4>

                        <!-- <a href="<?php echo base_url(); ?>course/view_more" class="see150">See all</a> -->
                       
                        <div class="la5lo1">
                            <div class="owl-carousel featured_courses owl-theme">
                                <?php 
                                    foreach($getBooks as $k=>$v)
                                    {
                                        $getLessons = $this->db->query('select * from content where subject='.$v['Id'])->result_array();
                                ?>
                                <div class="item">
                                    <div class="fcrse_1 mb-20">
                                        <a href="<?php echo base_url(); ?>book/<?php echo $v['slug']; ?>" class="fcrse_img">
                                            <?php 
                                                if($v['image'] != NULL)
                                                {
                                            ?>
                                                <img src="<?php echo base_url(); ?><?php echo $v['image']; ?>" alt="" style="height:200px;">
                                            <?php }else{ ?>
                                                <img src="<?php echo base_url(); ?>assets/img/logo.png" alt="" style="height:200px;">
                                            <?php } ?>
                                            <div class="course-overlay">
                                                <!-- <div class="badge_seller">Bestseller</div>
                                                <div class="crse_reviews">
                                                    <i class='uil uil-star'></i>4.5
                                                </div> -->
                                                <span class="play_btn1"><i class="uil uil-play"></i></span>
                                                <div class="crse_timer">
                                                    <?php echo count($getLessons); ?> lectures
                                                </div>
                                            </div>
                                        </a>
                                        <div class="fcrse_content">
                                            <div class="vdtodt">
                                                <span class="vdt14"><?php echo $v['views']; ?> views</span>
                                                <!--<span class="vdt14">15 days ago</span>-->
                                            </div>
                                            <!--  <?php $course_price=$this->db->query('select * from class where Id="'.$v['class'].'"')->result_array(); ?>
                                             --><a href="<?php echo base_url(); ?>book/<?php echo $v['slug']; ?>" class="crse14s">
                                                    <?php echo $course_price[0]['className']; ?> | <?php echo $v['subjectName']; ?>
                                            </a>
                                            <p class="cr1fot"><?php echo substr($v['description'],0,100); ?></p>

                                            <div class="auth1lnkprce">
                                                <p class="cr1fot">By <a href="javascript:void(0)">Admin</a></p>

                                               <!--  <a class="shrt-cart-btn" href="<?php echo base_url(); ?>book/<?php echo $v['slug']; ?>" title="View Book"><i class="uil uil-eye"></i></a>
                                                -->
                                           
                                            <div class="prce142">
                                                <?php if ($v['type']=='Paid') {
                                                ?>
                                                <i class="fa fa-lock" aria-hidden="true"></i>
                                                <?php }else { ?>
                                                <!-- <i class="fa fa-lock-open" style="color: grey;"></i> -->
                                                <?php } ?>
                                                <?php if ($v['type']=='Paid'){ ?>
                                                 <i class="fa fa-inr" aria-hidden="true"></i>  
                                                 <?php echo  $v['price']; ?>
                                                <?php } else { ?>
                                                
                                                <?php } ?>
                                            </div>

                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <?php } ?>
                            </div>
                        </div>
                    </div>
                    <?php } ?>

                    <div class="section3125 mt-50">
                        
               <?php 
            $filter =$this->db->query('select * from filters')->result_array();
            foreach ($filter as $filt) {
                $content_data=$this->db->query('select * from subject where filter="'.$filt['filter_name'].'"and status="active"')->result_array();
                if (count($content_data) > 0) { ?>            
                <h4 class="item_title"> <?php echo $filt['filter_name'];?>  courses</h4>
                <a href="<?php echo base_url(); ?>course/view_more/<?php echo $filt['filter_name'];?>" class="see150">See all</a>
                <div class="la5lo1">
                <div class="owl-carousel featured_courses owl-theme">
                <?php 
                    foreach($content_data as $k=>$v) { 
                        $class_nm=$this->db->query('select * from class where Id='.$v['class'])->result_array(); 
                        $getLessons = $this->db->query('select * from content where subject='.$v['Id'])->result_array(); 
                ?>
                <div class="item">
                    <div class="fcrse_1 mb-20">
                        <a href="<?php echo base_url(); ?>book/<?php echo $v['slug']; ?>" class="fcrse_img">
                        <?php  if($v['image'] != NULL) { ?>
                            <img src="<?php echo base_url(); ?><?php echo $v['image']; ?>" alt="" style="height:200px;">
                        <?php }else{ ?>
                            <img src="<?php echo base_url(); ?>assets/img/logo.png" alt="" style="height:200px;">
                        <?php } ?>
                        <div class="course-overlay">
                            <div class="badge_seller"><?php echo $filt['filter_name'];?></div>
                            <span class="play_btn1"><i class="uil uil-play"></i></span>
                            <div class="crse_timer">
                                <?php echo count($getLessons); ?> lectures
                            </div>
                        </div>
                        </a>
                        <div class="fcrse_content">
                            <div class="vdtodt">
                                <span class="vdt14"><?php echo $v['views']; ?> views</span>
                                <!--<span class="vdt14">15 days ago</span>-->
                            </div>
                            <a href="<?php echo base_url(); ?>book/<?php echo $v['slug']; ?>" class="crse14s">
                            <?php echo $class_nm[0]['className']; ?> | <?php echo $v['subjectName'] ?>
                            </a>
                            <p class="cr1fot"><?php echo substr($v['description'],0,100); ?></p>

                            <div class="auth1lnkprce">
                                <p class="cr1fot">By <a href="javascript:void(0)">Admin</a></p>
                                <?php $course_price=$this->db->query('select * from subject where Id="'.$v['Id'].'"')->result_array(); ?>
                                <div class="prce142">
                                    <?php if ($course_price[0]['type']=='Paid') { ?>
                                        <i class="fa fa-lock" aria-hidden="true"></i>
                                    <?php }else{ ?>
                            <!--    <i class="fa fa-lock-open" style="color: grey;"></i> -->
                                    <?php } ?>
                                    <?php if ($course_price[0]['type']=='Paid'){ ?>
                                        <i class="fa fa-inr" aria-hidden="true"></i>  
                                    <?php echo  $course_price[0]['price']; ?>
                                    <?php } else { ?> <?php } ?>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            <?php } ?>
        </div>
    </div>
<?php } } ?>
</div>

                    <div class="section3126">
                        <div class="row">
                            <div class="col-xl-6 col-lg-12 col-md-6">
                                <div class="value_props">
                                    <div class="value_icon">
                                        <i class='uil uil-history'></i>
                                    </div>
                                    <div class="value_content">
                                        <h4>Go at your own pace</h4>
                                        <p>Enjoy lifetime access to courses on Edututs+'s website</p>
                                    </div>
                                </div>
                            </div>
                            <div class="col-xl-6    col-lg-12 col-md-6">
                                <div class="value_props">
                                    <div class="value_icon">
                                        <i class='uil uil-user-check'></i>
                                    </div>
                                    <div class="value_content">
                                        <h4>Learn from industry experts</h4>
                                        <p>Select from top instructors around the world</p>
                                    </div>
                                </div>
                            </div>
                            <div class="col-xl-6 col-lg-12 col-md-6">
                                <div class="value_props">
                                    <div class="value_icon">
                                        <i class='uil uil-play-circle'></i>
                                    </div>
                                    <div class="value_content">
                                        <h4>Find video courses on almost any topic</h4>
                                        <p>Build your library for your career and personal growth</p>
                                    </div>
                                </div>
                            </div>
                            <div class="col-xl-6 col-lg-12 col-md-6">
                                <div class="value_props">
                                    <div class="value_icon">
                                        <i class='uil uil-presentation-play'></i>
                                    </div>
                                    <div class="value_content">
                                        <h4>100,000 online courses</h4>
                                        <p>Explore a variety of fresh topics</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                
                </div>
                <div class="col-xl-3 col-lg-4">
                    <div class="right_side">
                        <div class="fcrse_2 mb-30">
                            <div class="tutor_img">
                                <?php

                                    if ($_SESSION['image'] == null) {
                                
                                ?>
                                <a href="<?php echo base_url()?>"><img src="<?php echo base_url(); ?>assets/course/images/left-imgs/img-10.jpg" alt=""></a>
                                <?php }else{ ?>
                                <a href="javascript:void(0)">
                                    <img src="<?php echo base_url(); ?><?php echo $_SESSION['image'] ;?>" alt="">
                                </a>
                                <?php }?>
                            </div>
                            <div class="tutor_content_dt">
                                <div class="tutor150">
                                    <a href="javascript:void(0)" class="tutor_name"><?php echo $_SESSION['name']?></a>
                                    <div class="mef78" title="Verify">
                                        <i class="uil uil-check-circle"></i>
                                    </div>
                                </div>
                                <!-- <div class="tutor_cate">class: <?php 
                                            $get_name=$this->db->query('select className from class where Id='.$_SESSION['class'].'')->result_array();
                                            echo $get_name[0]['className'];
                                 ?></div>
                            -->
                                <!-- <a href="<?php echo base_url()?>course/profile" class="live_link">Go To Profile</a>  -->
                            </div>
                        </div>
                        <div class="fcrse_3 rounded d-none">
                            <div class="cater_ttle bg-dark rounded">
                                <h4 class="text-light">Refferal Link</h4>
                            </div>
                            <div class="live_text">
                                <!-- <div class="live_icon"><i class="uil uil-book-open"></i></div> -->
                                <img src="<?php echo base_url() ?>assets/course/images/refferal.png" style="width:16rem;">
                                <div class="live-content">
                                    <p></p>
                                    <p>
                                        <label>Code</label>
                                        <input type="text" value="<?php echo base_url()?>/home/newRegistration/<?php echo $_SESSION['userId'] ?>" id="myInput" class="form-control" readonly>
                                        </p>
                                    <!-- <a class="live_link" href="<?php echo base_url()?>course/courseexam">View Refferal</a> -->
                                    <?php 
                                        $url = base_url().'home/newRegistration/'.$_SESSION['userId'];
                                    ?>
                                    <a href="whatsapp://send?text=<?php echo $url; ?>" data-action="share/whatsapp/share" class="live_link">Refferal  code</a>
                                    <!-- <button onclick="myFunction()"  id="copybtn" class="live_link">Refferal Code</button> -->
                                </div>
                            </div>
                        </div>
                        <!-- <div class="get1452">
                            <h4>Get personalized recommendations</h4>
                            <p>Answer a few questions for your top picks</p>
                            <button class="Get_btn" onclick="window.location.href = '#';">Get Started</button>
                        </div> -->
                        <!-- <div class="fcrse_3">
                            <div class="cater_ttle">
                                <h4>Top Categories</h4>
                            </div>
                            <ul class="allcate15">
                                <li><a href="#" class="ct_item"><i class='uil uil-arrow'></i>Development</a></li>
                                <li><a href="#" class="ct_item"><i class='uil uil-graph-bar'></i>Business</a></li>
                                <li><a href="#" class="ct_item"><i class='uil uil-monitor'></i>IT and Software</a></li>
                                <li><a href="#" class="ct_item"><i class='uil uil-ruler'></i>Design</a></li>
                                <li><a href="#" class="ct_item"><i class='uil uil-chart-line'></i>Marketing</a></li>
                                <li><a href="#" class="ct_item"><i class='uil uil-book-open'></i>Personal Development</a></li>
                                <li><a href="#" class="ct_item"><i class='uil uil-camera'></i>Photography</a></li>
                                <li><a href="#" class="ct_item"><i class='uil uil-music'></i>Music</a></li>
                            </ul>
                        </div> -->
                       <!--  <div class="strttech120">
                            <h4>Become an Instructor</h4>
                            <p>Top instructors from around the world teach millions of students on Cursus. We provide the tools and skills to teach what you love.</p>
                            <button class="Get_btn" onclick="window.location.href = '#';">Start Teaching</button>
                        </div> -->
                    </div>
                </div>
                <?php $testimonial=$this->db->query('select * from testimonial')->result_array();  ?>
                <?php if (count($testimonial)>0) { ?>
                <div class="col-xl-12 col-lg-12">
                    <div class="section3125 mt-30">
                        <h4 class="item_title">What Our Student Have Today</h4>
                        <div class="la5lo1">
                            <div class="owl-carousel Student_says owl-theme">
                                <?php foreach ($testimonial as $key => $value) {  ?>
                                <div class="item">
                                    <div class="fcrse_4 mb-20 shadow"style="height:15rem;">
                                        <div class="say_content">
                                            <p class="" style="height:6rem;">
                                                <?php echo $value['details']; ?>
                                            </p>
                                        </div>
                                        <div class="st_group">
                                            <div class="stud_img">
                                                <?php if ($value['image']=='') { ?>
                                                    <img src="<?php echo base_url()?>assets/img/logo-1.jpg" alt="web development" class="img-fluid" width="100%" />
                                                <?php }else{ ?>

                                                <img src="<?php echo base_url(); ?><?php echo $value['image']?>" alt="">

                                                <?php } ?>
                                            </div>
                                            <h4><?php echo $value['name']?></h4>
                                        </div>
                                    </div>
                                </div>
                                <?php } ?>
                            </div>
                        </div>
                    </div>
                </div>
                <?php }?>
            </div>
        </div>
    </div>
    <script>
function myFunction() {
  // Get the text field
  var copyText = document.getElementById("myInput");

  // Select the text field
  copyText.select();
  copyText.setSelectionRange(0, 99999); // For mobile devices

  // Copy the text inside the text field
  navigator.clipboard.writeText(copyText.value);
  
  // Alert the copied text
  alert("Copied the refferal link: " + copyText.value);
  document.getElementById("copyy").innerHTML = "url copied !"; 
  
}
</script>
<script >
    $(function() {
    $('marquee').mouseover(function() {
        $(this).attr('scrollamount',0);
    }).mouseout(function() {
         $(this).attr('scrollamount',5);
    });
});
</script>
