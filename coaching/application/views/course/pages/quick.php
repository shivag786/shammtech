<div class="wrapper">
    <div class="sa4d25">
        <div class="container-fluid">
            <div class="row">
                <div class="col-xl-9 col-lg-8">
                    <?php 
                        $getSubjects = $this->db->query('select * from subject where class='.$_SESSION['class'])->result_array();
                        if(count($getSubjects) > 0)
                        {
                    ?>
                    <div class="section3125">
                        <h4 class="item_title">Subjects</h4>
                        <a href="<?php echo base_url(); ?>view-all-subjects" class="see150">See all</a>
                        <div class="la5lo1">
                            <div class="owl-carousel live_stream owl-theme">
                                <?php 
                                    foreach($getSubjects as $k=>$v)
                                    {
                                ?>
                                <div class="item">
                                    <div class="stream_1">
                                        <a href="<?php echo base_url(); ?>view-books/<?php echo $v['slug']; ?>" class="stream_bg">
                                            <h4><?php echo $v['subjectName']; ?></h4>
                                            <p>live<span></span></p>
                                        </a>
                                    </div>
                                </div>
                                <?php } ?>
                            </div>
                        </div>
                    </div>
                    <?php } ?>
                    <?php 
                        $getBooks = $this->db->query('select * from books where class='.$_SESSION['class'])->result_array();
                        if(count($getBooks) > 0)
                        {
                    ?>
                    <div class="section3125 mt-50">
                        <h4 class="item_title">Featured Books</h4>
                        <a href="#" class="see150">See all</a>
                        <div class="la5lo1">
                            <div class="owl-carousel featured_courses owl-theme">
                                <?php 
                                    foreach($getBooks as $k=>$v)
                                    {
                                        $getLessons = $this->db->query('select * from lessons where book='.$v['Id'].' and class='.$_SESSION['class'])->result_array();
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
                                                <img src="<?php echo base_url(); ?>assets/logo.webp" alt="" style="height:200px;">
                                            <?php } ?>
                                            <div class="course-overlay">
                                                <div class="badge_seller">Bestseller</div>
                                                <div class="crse_reviews">
                                                    <i class='uil uil-star'></i>4.5
                                                </div>
                                                <span class="play_btn1"><i class="uil uil-play"></i></span>
                                                <div class="crse_timer">
                                                    <?php echo count($getLessons); ?> Lessons
                                                </div>
                                            </div>
                                        </a>
                                        <div class="fcrse_content">
                                            <div class="eps_dots more_dropdown">
                                                <a href="#"><i class='uil uil-ellipsis-v'></i></a>
                                                <div class="dropdown-content">
                                                    <span><i class='uil uil-share-alt'></i>Share</span>
                                                    <span><i class="uil uil-heart"></i>Save</span>
                                                    <span><i class='uil uil-ban'></i>Not Interested</span>
                                                    <span><i class="uil uil-windsock"></i>Report</span>
                                                </div>
                                            </div>
                                            <div class="vdtodt">
                                                <span class="vdt14"><?php echo $v['views']; ?> views</span>
                                                <!--<span class="vdt14">15 days ago</span>-->
                                            </div>
                                            <a href="<?php echo base_url(); ?>book/<?php echo $v['slug']; ?>" class="crse14s"><?php echo $v['bookName']; ?></a>
                                            <div class="auth1lnkprce">
                                                <p class="cr1fot">By <a href="javascript:void(0)">Admin</a></p>
                                                <a class="shrt-cart-btn" href="<?php echo base_url(); ?>book/<?php echo $v['slug']; ?>" title="View Book"><i class="uil uil-eye"></i></a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <?php } ?>
                            </div>
                        </div>
                    </div>
                    <?php } ?>
                    <div class="section3125 mt-30">
                        <?php 
                            if(count($getSubjects) > 0)
                            {
                                foreach($getSubjects as $k=>$v)
                                {
                                    $getBooks = $this->db->query('select * from books where subject='.$v['Id'].' and class='.$_SESSION['class'])->result_array(); 
                                    if(count($getBooks) > 0)
                                    {
                        ?>
                        <h4 class="item-title"><?php echo $v['subjectName']; ?></h4>
                        <div class="la5lo1">
                            <div class="owl-carousel featured_courses owl-theme">
                            <?php 
                                foreach($getBooks as $k=>$v)
                                {
                                    $getLessons = $this->db->query('select * from lessons where book='.$v['Id'].' and class='.$_SESSION['class'])->result_array();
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
                                                <img src="<?php echo base_url(); ?>assets/logo.webp" alt="" style="height:200px;">
                                            <?php } ?>
                                            <div class="course-overlay">
                                                <div class="badge_seller">Bestseller</div>
                                                <div class="crse_reviews">
                                                    <i class='uil uil-star'></i>4.5
                                                </div>
                                                <span class="play_btn1"><i class="uil uil-play"></i></span>
                                                <div class="crse_timer">
                                                    <?php echo count($getLessons); ?> Lessons
                                                </div>
                                            </div>
                                        </a>
                                        <div class="fcrse_content">
                                            <div class="eps_dots more_dropdown">
                                                <a href="#"><i class='uil uil-ellipsis-v'></i></a>
                                                <div class="dropdown-content">
                                                    <span><i class='uil uil-share-alt'></i>Share</span>
                                                    <span><i class="uil uil-heart"></i>Save</span>
                                                    <span><i class='uil uil-ban'></i>Not Interested</span>
                                                    <span><i class="uil uil-windsock"></i>Report</span>
                                                </div>
                                            </div>
                                            <div class="vdtodt">
                                                <span class="vdt14"><?php echo $v['views']; ?> views</span>
                                                <!--<span class="vdt14">15 days ago</span>-->
                                            </div>
                                            <a href="<?php echo base_url(); ?>book/<?php echo $v['slug']; ?>" class="crse14s"><?php echo $v['bookName']; ?></a>
                                            <div class="auth1lnkprce">
                                                <p class="cr1fot">By <a href="javascript:void(0)">Admin</a></p>
                                                <a class="shrt-cart-btn" href="<?php echo base_url(); ?>book/<?php echo $v['slug']; ?>" title="View Book"><i class="uil uil-eye"></i></a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            <?php } ?>
                            </div>
                        </div>
                        <?php } ?>
                        <?php } } ?>
                    </div>
                    <!-- exam slider for student class related -->
                    <?php 
                        $getexam = $this->db->query('select * from exam_class_wise_tbl where class='.$_SESSION['class'])->result_array();
                        if(count($getexam) > 0)
                        {
                    ?>
                    <div class="section3125 mt-50">
                        <h4 class="item_title">Class Related Exams</h4>
                        <a href="#" class="see150">See all</a>
                        <div class="la5lo1">
                            <div class="owl-carousel featured_courses owl-theme">
                                <?php 
                                    foreach($getexam as $k=>$v)
                                    {
                                        
                                ?>
                                <div class="item">
                                    <div class="fcrse_1 mb-20">
                                        <a href="<?php echo base_url(); ?>exam/<?php echo $v['slug']; ?>" class="fcrse_img">
                                            <?php 
                                                if($v['examImage'] != NULL)
                                                {
                                            ?>
                                                <img src="<?php echo base_url(); ?><?php echo $v['examImage']; ?>" alt="" style="height:200px;">
                                            <?php }else{ ?>
                                                <img src="<?php echo base_url(); ?>assets/logo.webp" alt="" style="height:200px;">
                                            <?php } ?>
                                            <div class="course-overlay">
                                                <!-- <div class="badge_seller">Bestseller</div> -->
                                              <!--   <div class="crse_reviews">
                                                    <i class='uil uil-star'></i>4.5
                                                </div> -->
                                                <!-- <span class="play_btn1"><i class="uil uil-play"></i></span> -->
                                                <div class="crse_timer">
                                                    <?php echo count($getLessons); ?> Lessons
                                                </div>
                                            </div>
                                        </a>
                                        <div class="fcrse_content">
                                             <!--    <div class="eps_dots more_dropdown">
                                                    <a href="#"><i class='uil uil-ellipsis-v'></i></a>
                                                    <div class="dropdown-content">
                                                        <span><i class='uil uil-share-alt'></i>Share</span>
                                                        <span><i class="uil uil-heart"></i>Save</span>
                                                        <span><i class='uil uil-ban'></i>Not Interested</span>
                                                        <span><i class="uil uil-windsock"></i>Report</span>
                                                    </div>
                                                </div> -->
                                            <div class="vdtodt">
                                                <span class="vdt14"><?php echo $v['views']; ?> views</span>
                                                <span class="vdt14"><?php echo $v['ex_time_limit'];?> mintues</span>
                                            </div>
                                            <a href="<?php echo base_url(); ?>book/<?php echo $v['slug']; ?>" class="crse14s"><?php echo $v['bookName']; ?></a>
                                            <h3><?php echo $v['ex_title']?></h3>
                                            <div class="auth1lnkprce">
                                                <p>
                                                    <?php echo $v['ex_description']?>
                                                </p>
                                                <p class="cr1fot">By <a href="javascript:void(0)">Admin</a></p>
                                                <a class="shrt-cart-btn" href="<?php echo base_url(); ?>book/<?php echo $v['slug']; ?>" title="View Book"><i class="uil uil-eye"></i></a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <?php } ?>
                            </div>
                        </div>
                    </div>
                    <?php } ?>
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
                            <div class="col-xl-6 col-lg-12 col-md-6">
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
                                <a href="my_instructor_profile_view.html"><img src="<?php echo base_url(); ?>assets/course/images/left-imgs/img-10.jpg" alt=""></a>
                            </div>
                            <div class="tutor_content_dt">
                                <div class="tutor150">
                                    <a href="my_instructor_profile_view.html" class="tutor_name"><?php echo $_SESSION['name']?></a>
                                    <div class="mef78" title="Verify">
                                        <i class="uil uil-check-circle"></i>
                                    </div>
                                </div>
                                <div class="tutor_cate"><?php 
                                            $get_name=$this->db->query('select className from class where Id='.$_SESSION['class'].'')->result_array();
                                            echo $get_name[0]['className'];
                                 ?></div>
                                <ul class="tutor_social_links">
                                    <li><a href="#" class="fb"><i class="fab fa-facebook-f"></i></a></li>
                                    <li><a href="#" class="tw"><i class="fab fa-twitter"></i></a></li>
                                    <li><a href="#" class="ln"><i class="fab fa-linkedin-in"></i></a></li>
                                    <li><a href="#" class="yu"><i class="fab fa-youtube"></i></a></li>
                                </ul>
                               <!--  <div class="tut1250">
                                    <span class="vdt15">615K Students</span>
                                    <span class="vdt15">12 Courses</span>
                                </div> -->
                                <a href="<?php echo base_url()?>course/profile" class="prfle12link">Go To Profile</a>
                            </div>
                        </div>
                        <div class="fcrse_3">
                            <div class="cater_ttle">
                                <h4>Live Streaming</h4>
                            </div>
                            <div class="live_text">
                                <div class="live_icon"><i class="uil uil-kayak"></i></div>
                                <div class="live-content">
                                    <p>Set up your channel and stream live to your students</p>
                                    <button class="live_link" onclick="window.location.href = 'add_streaming.html';">Get Started</button>
                                    <span class="livinfo">Info : This feature only for 'Instructors'.</span>
                                </div>
                            </div>
                        </div>
                        <div class="get1452">
                            <h4>Get personalized recommendations</h4>
                            <p>Answer a few questions for your top picks</p>
                            <button class="Get_btn" onclick="window.location.href = '#';">Get Started</button>
                        </div>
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

                    <!-- exam realted with class end -->
                    <div class="col-xl-12 col-lg-12">
                    <div class="section3125 mt-30">
                        <h3 class="item_title">
                            Exams related class
                        </h3>
                        <div class="la5lo1">
                            <div class="owl-carousel Student_says owl-theme">
                                <div class="item">
                                    <div class="fcrse_4 mb-20">
                                        <div class="say_content">
                                            <p>"Donec ac ex eu arcu euismod feugiat. In venenatis bibendum nisi, in placerat eros ultricies vitae. Praesent pellentesque blandit scelerisque. Suspendisse potenti."</p>
                                        </div>
                                        <div class="st_group">
                                            <div class="stud_img">
                                                <img src="<?php echo base_url(); ?>assets/course/images/left-imgs/img-4.jpg" alt="">
                                            </div>
                                            <h4>Jassica William</h4>
                                        </div>
                                    </div>
                                </div>
                                <div class="item">
                                    <div class="fcrse_4 mb-20">
                                        <div class="say_content">
                                            <p>"Cras id enim lectus. Fusce at arcu tincidunt, iaculis libero quis, vulputate mauris. Morbi facilisis vitae ligula id aliquam. Nunc consectetur malesuada bibendum."</p>
                                        </div>
                                        <div class="st_group">
                                            <div class="stud_img">
                                                <img src="<?php echo base_url(); ?>assets/course/images/left-imgs/img-1.jpg" alt="">
                                            </div>
                                            <h4>Rock Smith</h4>
                                        </div>
                                    </div>
                                </div>
                                <div class="item">
                                    <div class="fcrse_4 mb-20">
                                        <div class="say_content">
                                            <p>"Lorem ipsum dolor sit amet, consectetur adipiscing elit. Class aptent taciti sociosqu ad litora torquent per conubia nostra, per inceptos himenaeos eros ac, sagittis orci."</p>
                                        </div>
                                        <div class="st_group">
                                            <div class="stud_img">
                                                <img src="<?php echo base_url(); ?>assets/course/images/left-imgs/img-7.jpg" alt="">
                                            </div>
                                            <h4>Luoci Marchant</h4>
                                        </div>
                                    </div>
                                </div>
                                <div class="item">
                                    <div class="fcrse_4 mb-20">
                                        <div class="say_content">
                                            <p>"Nulla bibendum lectus pharetra, tempus eros ac, sagittis orci. Suspendisse posuere dolor neque, at finibus mauris lobortis in. Pellentesque vitae laoreet tortor."</p>
                                        </div>
                                        <div class="st_group">
                                            <div class="stud_img">
                                                <img src="<?php echo base_url(); ?>assets/course/images/left-imgs/img-6.jpg" alt="">
                                            </div>
                                            <h4>Poonam Sharma</h4>
                                        </div>
                                    </div>
                                </div>
                                <div class="item">
                                    <div class="fcrse_4 mb-20">
                                        <div class="say_content">
                                            <p>"Curabitur placerat justo ac mauris condimentum ultricies. In magna tellus, eleifend et volutpat id, sagittis vitae est. Pellentesque vitae laoreet tortor."</p>
                                        </div>
                                        <div class="st_group">
                                            <div class="stud_img">
                                                <img src="<?php echo base_url(); ?>assets/course/images/left-imgs/img-3.jpg" alt="">
                                            </div>
                                            <h4>Davinder Singh</h4>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>