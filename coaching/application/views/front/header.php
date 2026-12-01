<?php
    if(isset($_SESSION['userId']))
    {
        $uidlog=$_SESSION['userId'];
        $getIfAlready = $this->db->query("select * from users where Id='$uidlog'")->result_array();
        if($getIfAlready[0]['institute_approved'] ==1)
		{
		    //$url= $_SESSION['previousURl'];   
		    $url_in='home/my_activity';
		}
		else
		{
		    $url_in= base_url().'course';
		}
        
    }
?>
<body style="font-family:Google Sans,Roboto,RobotoDraft,Helvetica,Arial,sans-serif!important">
<section id="ads" class="d-none">
    <div class="container-fluid bg-black ">
    </div>
    <div class="container-fluid popup-bg ">
        <div class="close-popup ">
            <a href="javascript:void(0)" id="closebtn" onclick="closeAd()">
                <b>X</b>
            </a>
        </div>
        <div class="row p-5">
            <div class="col-md-12 col-ml-12 col-xl-12 ads-content text-center popup-contant ">
                <?php $popup=$this->db->query('select * from pop_up')->result_array();?>
                <a href="<?php echo $popup[0]['url']; ?>" target="_blank">
                    <img src="<?php echo $popup[0]['images'];?>" class="rounded p-5">
                </a>
            </div>
        </div>
    </div>
    </div>
</section>
<script>
function closeAd(){
    $(document).ready(function(){
    $('#closebtn').click(function(){
        $('#ads').addClass('d-none');
        });    
    });  
} 
</script>



    <script>
        document.addEventListener("DOMContentLoaded", function(){
        // make it as accordion for smaller screens
        if (window.innerWidth < 992) {
        
          // close all inner dropdowns when parent is closed
          document.querySelectorAll('.navbar .dropdown').forEach(function(everydropdown){
            everydropdown.addEventListener('hidden.bs.dropdown', function () {
              // after dropdown is hidden, then find all submenus
                this.querySelectorAll('.submenu').forEach(function(everysubmenu){
                  // hide every submenu as well
                  everysubmenu.style.display = 'none';
                });
            })
          });
        
          document.querySelectorAll('.dropdown-menu a').forEach(function(element){
            element.addEventListener('click', function (e) {
                let nextEl = this.nextElementSibling;
                if(nextEl && nextEl.classList.contains('submenu')) {    
                  // prevent opening link if link needs to open dropdown
                  e.preventDefault();
                  if(nextEl.style.display == 'block'){
                    nextEl.style.display = 'none';
                  } else {
                    nextEl.style.display = 'block';
                  }
        
                }
            });
          })
        }
        // end if innerWidth
        }); 
    </script>
    <style>
        @media all and (min-width: 992px) {
    .dropdown-menu li{ position: relative;  }
    .nav-item .submenu{ 
        display: none;
        position: absolute;
        left:100%; top:-7px;
    }
    .nav-item .submenu-left{ 
        right:100%; left:auto;
    }
    .dropdown-menu > li:hover{ background-color: #f1f1f1 }
    .dropdown-menu > li:hover > .submenu{ display: block; }
}   
/* ============ desktop view .end// ============ */

/* ============ small devices ============ */
@media (max-width: 991px) {
  .dropdown-menu .dropdown-menu{
      margin-left:0.7rem; margin-right:0.7rem; margin-bottom: .5rem;
  }
}   

    </style>
    <header class="top-header header-pr ">
      <nav class="navbar bg-light navbar-expand-lg navbar-light justify-content-right navbar-mobile fixed-top navfix">
        <div class="container">
          <a class="navbar-brand" href="">
            <?php $logo= $this->db->query('select * from about_us')->result_array();  ?>
            <img src="<?php echo base_url(); ?><?php echo $logo[0]['logo']?>" alt="Logo" style="    height: 63px; width: 90px;" />
            <!-- <label>HD Exam</label> -->
        </a>
          <button class="navbar-toggler mobile-none" type="button" data-toggle="collapse" data-target="#navbar4" aria-controls="navbar4" aria-expanded="false" aria-label="Toggle navigation"><span class="navbar-toggler-icon"></span></button>
          <div class="collapse navbar-collapse animate slideIn mobile-none" id="navbar4">
          <ul class="mr-auto"></ul>
          <ul class="navbar-nav d-menu">
           <!--    <li class="nav-item">
                  <div id="google_translate_element"></div>

<script type="text/javascript">
function googleTranslateElementInit() {
  new google.translate.TranslateElement({pageLanguage: 'en'}, 'google_translate_element');
}
</script>

<script type="text/javascript" src="//translate.google.com/translate_a/element.js?cb=googleTranslateElementInit"></script>
              </li> -->

            </li>
            
             <?php
                        if($_SESSION['name'] == '')
                        {
                    ?>
            <li class="nav-item ">
                <a class="nav-link " href="<?php echo base_url()?>">Home</a>
            </li>
              <!-- <li class="nav-item"> <a class="nav-link" href="<?php echo base_url()?>live_challenges">Live Test</a> </li> -->
                <!--<li class="nav-item"> <a class="nav-link" href="<?php echo base_url()?>course">Courses</a> </li>-->
                
                
        <li class="nav-item dropdown d-none" id="mycourses">
              <a class="nav-link dropdown-toggle" href="javascript:void(0);" data-bs-toggle="dropdown">Courses</a>
              <ul class="dropdown-menu">
                  <?php 
                    $getCategory = $this->db->query('select * from class')->result_array();
                    if(count($getCategory) > 0)
                    {
                        foreach($getCategory as $key=>$value)
                        {
                            $getSubCategories = $this->db->query('select * from subject where class="'.$value['Id'].'"and status="active"')->result_array();
                  ?>
                    <li> 
                        <a class="dropdown-item" href="javascript:void(0)"><?php echo $value['className']; ?> &raquo;</a>
                        <ul class="submenu dropdown-menu">
                            <li class="d-none">
                                <a class="dropdown-item" href="<?php echo base_url(); ?>home/course_page/<?php echo $value['slug']; ?>">Course Material</a>
                            </li>
                            <li>
                                <a class="dropdown-item" href="<?php echo base_url(); ?>home/course_detail/<?php echo $value['slug']; ?>">Course Detail</a>
                            </li>
                        </ul>
                    </li>
                    <?php } }?>
                </ul>
        </li>
                
        <li class="nav-item dropdown" id="mycourses">
              <a class="nav-link dropdown-toggle" href="javascript:void(0);" data-bs-toggle="dropdown">Courses</a>
              <ul class="dropdown-menu">
                  <?php 
                    $getCategory = $this->db->query('select * from class')->result_array();
                    if(count($getCategory) > 0)
                    {
                        foreach($getCategory as $key=>$value)
                        {
                            $getSubCategories = $this->db->query('select * from subject where class="'.$value['Id'].'"and status="active"')->result_array();
                  ?>
                    <li> 
                        <a class="dropdown-item" href="<?php echo base_url(); ?>home/course_detail/<?php echo $value['slug']; ?>"><?php echo $value['className']; ?></a>
                    </li>
                    <?php } }?>
                </ul>
        </li>        
                
                                
                <li class="nav-item dropdown d-none" id="myDropdown">
              <a class="nav-link dropdown-toggle" href="javascript:void(0);" data-bs-toggle="dropdown">Exams</a>
              <ul class="dropdown-menu">
                  <?php 
                    $getCategory = $this->db->query('select * from class')->result_array();
                    if(count($getCategory) > 0)
                    {
                        foreach($getCategory as $key=>$value)
                        {
                            $getSubCategories = $this->db->query('select * from subject where class="'.$value['Id'].'"and status="active"')->result_array();
                  ?>
                <li> <a class="dropdown-item" href="javascript:void(0)"><?php echo $value['className']; ?> <?php if(count($getSubCategories) > 0){ echo "&raquo;"; } ?></a>
                    <?php 
                        if(count($getSubCategories) > 0){ 
                    ?>
                    <ul class="submenu dropdown-menu">
                        <?php 
                            foreach($getSubCategories as $k=>$getcourses)
                            {
                                $getTestSeries = $this->db->query('select * from exam_tbl where subcategory="'.$getcourses['Id'].'" and status ="active"')->result_array();
                        ?>
                        <li>
                            <a class="dropdown-item" href="<?php echo base_url(); ?>test-series/<?php echo $getcourses['slug']; ?>"><?php echo $getcourses['subjectName']; ?> <?php if(count($getTestSeries) > 0)  ?></a>
                            <!-- <?php 
                                if(count($getTestSeries) > 0){ 
                            ?>
                            <ul class="submenu dropdown-menu">
                                <?php 
                                    foreach($getTestSeries as $k1=>$v1)
                                    {
                                ?>
                                <li>
                                    <a class="dropdown-item" href="<?php echo base_url(); ?>series-wise-exams/<?php echo $v1['slug']; ?>"><?php echo $v1['ex_title']; ?></a> 
                                </li>
                                <?php } ?>
                            </ul>
                            <?php } ?> -->
                        </li>
                        <?php } ?>
                    </ul>
                    <?php } ?>
                </li>
                <?php } } ?>
              </ul>
            </li>
                <li class="nav-item"> <a class="nav-link" href="<?php echo base_url()?>explore">Explore</a> </li>
                <!-- <li class="nav-item"> <a class="nav-link" href="<?php echo base_url()?>course">Courses</a> </li> -->
                
                <li class="nav-item dropdown d-none" id="myDropdown">
                    <a class="nav-link dropdown-toggle" href="#" data-bs-toggle="dropdown">Offline Courses</a>
                        <ul class="dropdown-menu">
                            <?php $getCategory = $this->db->query('select * from frenchise_details')->result_array();
                            if(count($getCategory) > 0)
                            {
                            foreach($getCategory as $key=>$value)
                            {
                            ?>
                            <li>
                                <a class="dropdown-item" href="<?php echo base_url()?>offline-course/<?php echo $value['slug']; ?>"><?php echo $value['name']; ?></a>
                            </li>
                            <?php } } ?>
                
                        </ul>
                        </li>

                <!--<li class="nav-item"> <a class="nav-link" href="<?php echo base_url()?>contact-us">Contact Us</a> </li>-->
                <!--<li class="nav-item"> <a class="nav-link" href="<?php echo base_url()?>about-us">About Us</a> </li>-->
                <li class="nav-item"> <a class="nav-link" href="<?php echo base_url()?>apply/scholarship-test-apply-list">Scholarship </a> </li>
                <li class="nav-item"> <a class="nav-link" href="<?php echo base_url()?>blogs">Blogs</a> </li>
    
    
                    <li class="nav-item">
                        <a class="nav-link" href="<?php echo base_url(); ?>home/new_login">Signin</a>
                    </li>
                    <?php }  else {?>
                    <li class="nav-item ">
              <a class="nav-link " href="<?php echo base_url()?>" >Home</a>
              </li>
              <!-- <li class="nav-item ">
              <a class="nav-link " href="<?php echo base_url(); ?>exam-History" >Exam History</a>
              </li> -->
              <li class="nav-item dropdown" id="mycourses">
              <a class="nav-link dropdown-toggle" href="javascript:void(0);" data-bs-toggle="dropdown">Courses</a>
              <ul class="dropdown-menu">
                  <?php 
                    $getCategory = $this->db->query('select * from class')->result_array();
                    if(count($getCategory) > 0)
                    {
                        foreach($getCategory as $key=>$value)
                        {
                            $getSubCategories = $this->db->query('select * from subject where class="'.$value['Id'].'"and status="active"')->result_array();
                  ?>
                    <li> 
                        <a class="dropdown-item" href="javascript:void(0)"><?php echo $value['className']; ?> &raquo;</a>
                        <ul class="submenu dropdown-menu">
                            
                            <li>
                                <a class="dropdown-item" href="<?php echo base_url(); ?>home/course_detail/<?php echo $value['slug']; ?>">Course Detail</a>
                            </li>
                            <li>
                                <a class="dropdown-item" href="<?php echo base_url(); ?>home/course_page/<?php echo $value['slug']; ?>">Course Material</a>
                            </li>
                        </ul>
                    </li>
                    <?php } }?>
                </ul>
        </li>
              <li class="nav-item dropdown" id="myDropdown">
              <a class="nav-link dropdown-toggle" href="#" data-bs-toggle="dropdown">Exams</a>
              <ul class="dropdown-menu">
                  <?php 
                    $getCategory = $this->db->query('select * from class')->result_array();
                    if(count($getCategory) > 0)
                    {
                        foreach($getCategory as $key=>$value)
                        {
                            $getSubCategories = $this->db->query('select * from subject where class="'.$value['Id'].'"and status="active"')->result_array();
                  ?>
                <li> <a class="dropdown-item" href="javascript:void(0)"><?php echo $value['className']; ?> <?php if(count($getSubCategories) > 0){ echo "&raquo;"; } ?></a>
                    <?php 
                        if(count($getSubCategories) > 0){ 
                    ?>
                    <ul class="submenu dropdown-menu">
                        <?php 
                            foreach($getSubCategories as $k=>$getcourses)
                            {
                                $getTestSeries = $this->db->query('select * from exam_tbl where subcategory="'.$getcourses['Id'].'" and status ="active"')->result_array();
                        ?>
                        <li>
                            <a class="dropdown-item" href="<?php echo base_url(); ?>test-series/<?php echo $getcourses['slug']; ?>"><?php echo $getcourses['subjectName']; ?> <?php if(count($getTestSeries) > 0)  ?></a>
                            <!-- <?php 
                                if(count($getTestSeries) > 0){ 
                            ?>
                            <ul class="submenu dropdown-menu">
                                <?php 
                                    foreach($getTestSeries as $k1=>$v1)
                                    {
                                ?>
                                <li>
                                    <a class="dropdown-item" href="<?php echo base_url(); ?>series-wise-exams/<?php echo $v1['slug']; ?>"><?php echo $v1['ex_title']; ?></a> 
                                </li>
                                <?php } ?>
                            </ul>
                            <?php } ?> -->
                        </li>
                        <?php } ?>
                    </ul>
                    <?php } ?>
                </li>
                <?php } } ?>
              </ul>
            </li>
                
              <li class="nav-item dropdown d-none" id="myDropdown">
                    <a class="nav-link dropdown-toggle" href="#" data-bs-toggle="dropdown">Offline Courses</a>
                        <ul class="dropdown-menu">
                            <?php $getCategory = $this->db->query('select * from frenchise_details')->result_array();
                            if(count($getCategory) > 0)
                            {
                            foreach($getCategory as $key=>$value)
                            {
                            ?>
                            <li>
                                <a class="dropdown-item" href="<?php echo base_url()?>offline-course/<?php echo $value['slug']; ?>"><?php echo $value['name']; ?></a>
                            </li>
                            <?php } } ?>
                
                        </ul>
                        </li> 
                <!--<li class="nav-item"> <a class="nav-link" href="<?php echo base_url()?>contact-us">Contact Us </a> </li>-->
                <!--<li class="nav-item"> <a class="nav-link" href="<?php echo base_url()?>about-us">About Us</a> </li>-->
                <li class="nav-item"> <a class="nav-link" href="<?php echo base_url()?>apply/scholarship-test-apply-list">Scholarship </a> </li>
                <li class="nav-item"> <a class="nav-link" href="<?php echo base_url()?>blogs">Blogs</a> </li>
    
    
              <!-- <li class="nav-item dropdown" id="myDropdown">
                  <a class="nav-link dropdown-toggle" href="#" data-bs-toggle="dropdown">Test</a>
                    <ul class="dropdown-menu">
                        <li> <a class="dropdown-item" href="<?php echo base_url()?>home/waiting_room">Waiting Room</a></li>
                        <li> <a class="dropdown-item" href="<?php echo base_url()?>create_challenge">Create Test</a></li>
                        <li> <a class="dropdown-item" href="<?php echo base_url()?>live_challenges">Live Test</a></li>
                        <li> <a class="dropdown-item" href="<?php echo base_url()?>home/completed_challenges">Completed Test</a></li>
                    </ul>
                </li> -->
                <!-- <li class="nav-item"> <a class="nav-link" href="<?php echo base_url()?>home/refferal">Refferal</a> </li> -->
               <!-- <li class="nav-item"> <a class="nav-link" href="<?php echo base_url()?>course">Courses</a> </li> -->
               <li class="nav-item">
                    <a href="<?= base_url(); ?><?=$url_in?>" class="btn-br bg-btn3 btshad-b2 lnk nav-link " style="color:white;  padding: 3px 11px;
                        line-height: 24px;    border-radius: 6px;    margin-top: 10px;">Go To Portal</a>
                </li>
                <li class="nav-item"> <a class="nav-link" href="<?php echo base_url(); ?>logout"> Logout</a> </li>
                <?php } ?>
          </ul>
        </div>
        <div class="mobile-menu">
          <ul class="mob-nav">
          
            <li class="ml8">
                <a class="toggle mobilemenu" href="#" style="float: right;  margin-left: 18px;"><span></span></a> 
                <?php
                    if(isset($_SESSION['userId']))
                    {
                        $uidlog=$_SESSION['userId'];
                        $getIfAlready = $this->db->query("select * from users where Id='$uidlog'")->result_array();
                        if($getIfAlready[0]['institute_approved'] ==1)
            			{
            			    //$url= $_SESSION['previousURl'];   
            			    $url_in='home/my_activity';
            			}
            			else
            			{
            			    $url_in= base_url().'course';
            			}
                        ?>
                            <a href="<?=base_url()?><?=$url_in?>" class="btn-main bg-btn2 lnk" style="padding: 3px 11px;line-height: 30px;border-radius: 6px;margin-top: 3px;background: #1c0aa8;">Go To Portal</a>
                        <?php
                    }
                ?>
                
            </li>
          </ul>
        </div>
      </div>
    </nav>
   <!--Mobile Menu-->
<nav id="main-nav">
<ul class="first-nav">
<li class="nav-item"><a href="<?php echo base_url()?>home">Home</a>
<?php 
$getCategory1 = $this->db->query('select * from class')->result_array();
if(count($getCategory1) == 0)
{
    $d_none='d-none';
}
?>
<li class="nav-parent <?=$d_none?>">
    <div class="nav-item-wrapper">
        <a href="#" class="nav-item" tabindex="0" role="menuitem" aria-controls="menu-h3azhtyzwgr" aria-haspopup="false" aria-expanded="false">
            Course +
            
        </a>
        </div>
        <div class="nav-wrapper nav-wrapper-1" data-level="1" data-index="4"><div class="nav-content">
            <h2 class="level-title">Blog</h2>
            <ul role="menu" aria-level="2" aria-label="Blog" aria-labelledby="menu-h3azhtyzwgr" style="text-indent: 10px;">
                <?php
                    
                    if(count($getCategory1) > 0)
                    {
                        foreach($getCategory1 as $key=>$value)
                        {
                            $getSubCategories = $this->db->query('select * from subject where class="'.$value['Id'].'"and status="active"')->result_array();
                            ?>
                            
                            
                                <li class="nav-parent">
                                    <div class="nav-item-wrapper">
                                        <a href="#" class="nav-item" tabindex="0" role="menuitem" aria-controls="menu-h3azhtyzwgr" aria-haspopup="false" aria-expanded="false">
                                            <?php echo $value['className']; ?>
                                            
                                        </a>
                                        
                                    </div>
                                    <div class="nav-wrapper nav-wrapper-1" data-level="1" data-index="4">
                                        <div class="nav-content">
                                            <h2 class="level-title">Blog</h2>
                                            <ul role="menu" aria-level="2" aria-label="Blog" aria-labelledby="menu-h3azhtyzwgr" style="text-indent: 10px;">
                                                <li>
                                                    <div class="nav-item-wrapper p_1_22">
                                                        <a class="dropdown-item" href="<?php echo base_url(); ?>home/course_page/<?php echo $value['slug']; ?>">Course Material</a>
                                                    </div>
                                                </li>
                                                <li>
                                                    <div class="nav-item-wrapper p_1_22">
                                                        <a class="dropdown-item" href="<?php echo base_url(); ?>home/course_detail/<?php echo $value['slug']; ?>">Course Detail</a>
                                                    </div>
                                                </li>
                                                
                                                
                                            </ul>
                                        </div>
                                    </div>
                                </li>
                            <?php
                        }
                    }
                ?>
            </ul>
        </div>
    </div>
</li>
 <?php
                        if($_SESSION['name'] == '')
                        {
                    ?>
                    <!-- <li class="nav-item"> <a class="nav-link" href="<?php echo base_url()?>live_challenges">Live Challenges</a> </li> -->
                    <!--<li class="nav-item"> <a class="nav-link" href="<?php echo base_url()?>offline-courses">Offline Courses</a> </li>-->
                    <li class="nav-item"> <a class="nav-link" href="<?php echo base_url()?>home/Exams">Exams</a> </li>
                    
                
                <li class="nav-item"> <a class="nav-link" href="<?php echo base_url()?>contact-us">Contact Us </a> </li>
                <li class="nav-item"> <a class="nav-link" href="<?php echo base_url()?>about-us">About Us</a> </li>
                <li class="nav-item">
                    <a class="nav-link" href="<?php echo base_url()?>blogs">Blogs</a>
                </li>
    
    
                    <li class="nav-item">
                        <a  href="<?php echo base_url(); ?>home/new_login">Signin</a>
                    </li>
                     <li class="nav-item"> <a class="nav-link" href="<?php echo base_url()?>course">Courses</a> </li>
                    <?php }  else {?>
                        <!-- <li class="nav-parent">
                            <input type="checkbox" id="hc-nav-1-1-1" class="hc-chk" tabindex="-1" data-level="1" data-index="1" value="84y08mvp3af" checked="false">
                            <div class="nav-item-wrapper">
                                <a href="javascript:void(0)" class="nav-item" tabindex="0" role="menuitem" aria-controls="menu-84y08mvp3af" aria-haspopup="false" aria-expanded="false">Test
                                <span class="nav-next"></span>
                                </a>
                            </div>
                            <div class="nav-wrapper nav-wrapper-1" data-level="1" data-index="1">
                                <div class="nav-content">
                                    <h2 class="level-title">Test</h2>
                                    <ul role="menu" aria-level="2" aria-label="Pages" aria-labelledby="menu-84y08mvp3af" style="text-indent: 10px;">
                                        <li>
                                            <div class="nav-item-wrapper">
                                                <a href="<?php echo base_url()?>home/waiting_room" class="nav-item" tabindex="0" role="menuitem">Waiting Room</a>
                                            </div>
                                        </li>
                                        <li>
                                            <div class="nav-item-wrapper">
                                                <a href="<?php echo base_url()?>create_challenge" class="nav-item" tabindex="0" role="menuitem">
                                                    Create Test
                                                </a>
                                            </div>
                                        </li>
                                        <li>
                                            <div class="nav-item-wrapper">
                                                <a href="<?php echo base_url()?>home/completed_challenges" class="nav-item" tabindex="0" role="menuitem">
                                                    Completed Test
                                                </a>
                                            </div>
                                        </li>
                                        <li>
                                            <div class="nav-item-wrapper">
                                                <a href="<?php echo base_url()?>live_challenges" class="nav-item" tabindex="0" role="menuitem">
                                                    Live Test
                                                </a>
                                            </div>
                                        </li>
                                    </ul>
                                </div>
                            </div>
                        </li>
                         -->
                         <!-- <li class="nav-item ">
                          <a class="nav-link " href="<?php echo base_url(); ?>exam-History" >Exam History</a>
                        </li> -->
                        <li class="nav-item"> <a class="nav-link" href="<?php echo base_url()?><?=$url_in?>">Go To Portal </a> </li>
                        <li class="nav-item d-none"> <a class="nav-link" href="<?php echo base_url()?>offline-courses">Offline Courses</a> </li>
                
                        <li class="nav-item"> <a class="nav-link" href="<?php echo base_url()?>contact-us">Contact Us </a> </li>
                        <li class="nav-item">
                            <a class="nav-link" href="<?php echo base_url()?>about-us">
                            About Us</a>
                        </li>

                        <li class="nav-item">
                            <a class="nav-link" href="<?php echo base_url()?>blogs">
                            Blogs</a>
                        </li>
    
                        
                        <li class="nav-item"> 
                            <a class="nav-link" href="<?php echo base_url()?>course">Courses</a> 
                        </li>
                        <li class="nav-item"> <a  href="<?php echo base_url(); ?>logout">Logout</a> </li>
                <?php } ?>
</li>


</ul>
<?php $logo= $this->db->query('select * from about_us')->result_array();  ?>

<ul class="bottom-nav">
<li class="prb">
<!--<a href="<?php echo $logo[0]['contact1']?>">-->
<!--<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 384 384">-->
<!--<path d="M353.188,252.052c-23.51,0-46.594-3.677-68.469-10.906c-10.719-3.656-23.896-0.302-30.438,6.417l-43.177,32.594-->
<!--c-50.073-26.729-80.917-57.563-107.281-107.26l31.635-42.052c8.219-8.208,11.167-20.198,7.635-31.448-->
<!--c-7.26-21.99-10.948-45.063-10.948-68.583C132.146,13.823,118.323,0,101.333,0H30.813C13.823,0,0,13.823,0,30.813-->
<!--C0,225.563,158.438,384,353.188,384c16.99,0,30.813-13.823,30.813-30.813v-70.323C384,265.875,370.177,252.052,353.188,252.052z"-->
<!--/>-->
<!--</svg>-->
<!--</a>-->
</li>
<li class="prb">
<a href="mailto:<?php echo $logo[0]['email']?>">
<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"><path d="M20 4H4c-1.1 0-1.99.9-1.99 2L2 18c0 1.1.9 2 2 2h16c1.1 0 2-.9 2-2V6c0-1.1-.9-2-2-2zm0 4l-8 5-8-5V6l8 5 8-5v2z"/><path d="M0 0h24v24H0z" fill="none"/></svg>
</a>
</li>
<!-- <li class="prb">
<a href="skype:niwax.company?call">
<svg enable-background="new 0 0 24 24" height="18" viewBox="0 0 24 24" width="18" xmlns="http://www.w3.org/2000/svg"><path d="m23.309 14.547c1.738-7.81-5.104-14.905-13.139-13.543-4.362-2.707-10.17.352-10.17 5.542 0 1.207.333 2.337.912 3.311-1.615 7.828 5.283 14.821 13.311 13.366 5.675 3.001 11.946-2.984 9.086-8.676zm-7.638 4.71c-2.108.867-5.577.872-7.676-.227-2.993-1.596-3.525-5.189-.943-5.189 1.946 0 1.33 2.269 3.295 3.194.902.417 2.841.46 3.968-.3 1.113-.745 1.011-1.917.406-2.477-1.603-1.48-6.19-.892-8.287-3.483-.911-1.124-1.083-3.107.037-4.545 1.952-2.512 7.68-2.665 10.143-.768 2.274 1.76 1.66 4.096-.175 4.096-2.207 0-1.047-2.888-4.61-2.888-2.583 0-3.599 1.837-1.78 2.731 2.466 1.225 8.75.816 8.75 5.603-.005 1.992-1.226 3.477-3.128 4.253z"/></svg>
</a>
</li> -->
</ul>
</nav>
</header>

