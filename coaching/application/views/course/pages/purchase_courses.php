<div class="wrapper">
<div class="sa4d25">
    <div class="container-fluid">
        <!-- FOR MY COURSES -->
        <div class="row ">
            <div class="col-xl-12 col-lg-8  p-3 mb-3" style="border:2px dashed red;">
                <div class="section3125">
                    <div class="explore_search">
                        <div class="ui search focus">
                            <div class="ui left icon input swdh11">
                                <h2>My Courses</h2>
                                
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-12 mb-3">
                <div class="_14d25">
                    <div class="row">
                        <?php $userCourseData=$this->db->query('select * from transactions  where userId="'.$_SESSION['userId'].'" and paymentStatus="Success" limit 4')->result_array();
                                ?>
                                <?php if(count($userCourseData)>0){
                                    foreach ($userCourseData as $key => $value) { ?>
                                   <?php
                                   // echo $value['courseId'];
                                   $SubjectData=$this->db->query('select * from subject where Id="'.$value['courseId'].'" and status="active"')->result_array();?>
                                        <div class="col-lg-3 col-md-4">
                            <div class="fcrse_1 mt-30 shadow">
                            <?php  $getBooks = $this->db->query('select * from books where subject="'.$SubjectData[0]['Id'].'"')->result_array(); ?>
                            <a href="<?php echo base_url(); ?>book/<?php echo $SubjectData[0]['slug']; ?>" class="fcrse_img">
                                <!--  -->
                            <?php  if($SubjectData[0]['image'] != NULL || $SubjectData[0]['image'] !='
                            ') { ?>
                            <img src="<?php echo base_url(); ?><?php echo $SubjectData[0]['image']; ?>" alt="" style="height:200px;">
                            <?php }else{ ?>
                            <img src="<?php echo base_url(); ?>assets/img/logo.png" alt="" style="height:200px;">
                            <?php } ?>
                            <div class="course-overlay">
                                <!-- <div class="crse_reviews">
                                    <i class="uil uil-star"></i>3.5
                                </div> -->
                                <span class="play_btn1"><i class="uil uil-play"></i></span>
                                <div class="crse_timer">
                                <?php $getLessons = $this->db->query('select * from content where subject="'.$SubjectData[0]['Id'].'"')->result_array();?>
                                <?php echo count($getLessons); ?> lectures
                                </div>
                            </div>
                            </a>
                            <div class="vdtodt ">
                                <span class="vdt14 "><?php echo $SubjectData[0]['views']; ?> views</span>
                            </div>
                            <a href="javascript:void(0)" class="crse14s ">
                            <?php echo $SubjectData[0]['subjectName']; ?>
                            </a>
                            <a href="<?php echo base_url(); ?>book/<?php echo $SubjectData[0]['slug']; ?>" class="crse-cate " style="height: 90px;">
                            <?php echo substr($SubjectData[0]['description'],0,150).'...'; ?>
                            </a>
                            <div class="auth1lnkprce">
                            <p class="cr1fot">By <a href="javascript:void(0)">Admin</a></p>
                            <?php $course_price=$this->db->query('select * from subject where Id="'.$v['Id'].'"')->result_array(); ?>
                                <div class="prce142">
                                <a href="<?php echo base_url(); ?>book/<?php echo $SubjectData[0]['slug']; ?>" class="btn btn-outline-danger">Learn More</a>                  
                                </div>
                            </div>       
                        </div>
                    </div>
                <?php } } ?>
                <!-- loops close for Subject cards -->
                </div>
            </div>
        </div>
            <div class="col-xl-12 mt-1">
                <!-- for all user courses -->
                <a href="<?php echo base_url()?>course/userCourses" class="btn btn-danger btn-lg">View My Courses</a>
            </div>
        </div>
        <!-- FOR PURCHASES COURSES -->
        <div class="row ">
            <div class="col-xl-12 col-lg-8 mt-3  p-3 mb-3"style="border: 2px dashed red ;">
                <div class="section3125">
                    <div class="explore_search">
                        <div class="ui search focus">
                            <div class="ui left icon input swdh11">
                                <h2>Courses</h2>
                                
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-12  mb-3">
                <div class="_14d25">
                    <div class="row">
                        <?php $userCourseData=$this->db->query('select * from transactions where userId='.$_SESSION['userId'].' and paymentStatus="Success" ')->result_array();
                                ?>
                                   <?php $SubjectData=$this->db->query('select * from subject where Id!="'.$value['courseId'].'"and status="active" limit 4 ')->result_array();
                                    if (count($SubjectData)> 0) {
                                    foreach ($SubjectData as $key => $v) {
                    ?>
                                        <div class="col-lg-3 col-md-4">
                            <div class="fcrse_1 mt-30 shadow">
                            <?php  $getBooks = $this->db->query('select * from books where subject="'.$v['Id'].'"')->result_array(); ?>
                            <a href="<?php echo base_url(); ?>book/<?php echo $v['slug']; ?>" class="fcrse_img">
                                <!-- <?php echo base_url(); ?>book/<?php echo $getBooks[0]['slug']; ?> -->
                            <?php  if($v['image'] != NULL) { ?>
                            <img src="<?php echo base_url(); ?><?php echo $v['image']; ?>" alt="" style="height:200px;">
                            <?php }else{ ?>
                            <img src="<?php echo base_url(); ?>assets/img/logo.png" alt="" style="height:200px;">
                            <?php } ?>
                            <div class="course-overlay">
                                <!-- <div class="crse_reviews">
                                    <i class="uil uil-star"></i>3.5
                                </div> -->
                                <span class="play_btn1"><i class="uil uil-play"></i></span>
                                <div class="crse_timer">
                                <?php $getLessons = $this->db->query('select * from content where subject="'.$v['Id'].'"')->result_array();?>
                                <?php echo count($getLessons); ?> lectures
                                </div>
                            </div>
                            </a>
                            <div class="vdtodt ">
                                <span class="vdt14 "><?php echo $getBooks[0]['views']; ?> views</span>
                            </div>
                            <a href="<?php echo base_url(); ?>book/<?php echo $v['slug']; ?>" class="crse14s ">
                            <?php echo $v['subjectName']; ?>
                            </a>
                            <a href="<?php echo base_url(); ?>book/<?php echo $v['slug']; ?>" class="crse-cate " style="height: 90px;">
                            <?php echo substr($v['description'],0,130).'...'; ?>
                            </a>
                            <div class="auth1lnkprce">
                            <p class="cr1fot">By <a href="javascript:void(0)">Admin</a></p>
                            <?php $course_price=$this->db->query('select * from subject where Id="'.$v['Id'].'"')->result_array(); ?>
                                <div class="prce142">                    
                                <?php $puchaseCourse=$this->db->query('select * from transactions where courseId="'.$v['Id'].'"and userId="'.$_SESSION['userId'].'"')->result_array(); ?>
                                <?php if($puchaseCourse[0]['userId'] == $_SESSION['userId']){?>

                                    <i class="fa fa-lock-open" style="color: grey;"></i>
                                    <a href="<?php echo base_url(); ?>book/<?php echo $SubjectData[0]['slug']; ?>" class="crse-cate btn btn-danger " style="height:;font-size:14px;">Learn More</a>

                                <?php }else { ?>
                                    <?php if ($course_price[0]['type']=='Paid') {?>
                                        <i class="fa fa-lock" aria-hidden="true"></i>
                                    <?php }else { ?>
                                                <!-- <i class="fa fa-lock-open" style="color: grey;"></i> -->
                                    <?php } ?>
                                    <?php if ($course_price[0]['type']=='Paid'){ ?>
                                        <i class="fa fa-inr" aria-hidden="true"></i> 
                                    <?php  echo  $course_price[0]['price'];?>
                                    <?php } else { echo  $course_price[0]['type']; } ?>
                                    <?php } ?>
                                </div>
                            </div>       
                        </div>
                    </div>
                <?php } } ?>
                 <!-- loops close for Subject cards -->
                </div>
            </div>
        </div>
        <div class="col-xl-12 mt-1">
                <!-- for all user courses -->
                <a href="<?php echo base_url();?>course/allCourse" class="btn btn-danger btn-lg">View All Courses</a>
            </div>

</div>
</div>    
    </div>
</div>

</div>
