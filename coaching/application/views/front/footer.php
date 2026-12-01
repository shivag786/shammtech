
<footer>

	<style>
	    .float{
	position:fixed;
	width:60px;
	height:60px;
	bottom:60px;
	right:40px;
	background-color:#25d366;
	color:#FFF !important;
	border-radius:50px;
	text-align:center;
  font-size:30px;
	box-shadow: 2px 2px 3px #999;
  z-index:100;
  background: -webkit-linear-gradient(left,#340707 0,#1e0dde 94%);
}

.my-float{
	margin-top:16px;
}

.float1{
	position:fixed;
	width:60px;
	height:60px;
	bottom:130px;
	right:40px;
	background-color:#e31f25;
	color:#FFF !important;
	border-radius:50px;
	text-align:center;
  font-size:30px;
	box-shadow: 2px 2px 3px #999;
  z-index:100;
  background: -webkit-linear-gradient(left,#673ab7 0,#2196f3 100%);
}

.float2{
	position:fixed;
	width:60px;
	height:60px;
	bottom:205px;
	right:40px;
	background-color:#e31f25;
	color:#FFF !important;
	border-radius:50px;
	text-align:center;
  font-size:30px;
	box-shadow: 2px 2px 3px #999;
  z-index:100;
  background: -webkit-linear-gradient(left,#041e33 0,#673ab7 ,#211831 100%);
}
.float3{
	position:fixed;
	width:60px;
	height:60px;
	bottom:280px;
	right:40px;
	background-color:#e31f25;
	color:#FFF !important;
	border-radius:50px;
	text-align:center;
  font-size:30px;
	box-shadow: 2px 2px 3px #999;
  z-index:100;
  background: -webkit-linear-gradient(left,#673ab7 0,#2196f3 100%);
}



.my-float1{
	margin-top:16px;
}


.apply_btn{
	position:fixed;
	width:60px;
	height:60px;
	bottom:280px;
	right:40px;
	background-color:ORANGE;
	color:#FFF;
	border-radius:50px;
	text-align:center;
  font-size:30px;
	box-shadow: 2px 2px 3px #999;
  z-index:100;
}

.my-apply_btn{
	margin-top:16px;
	font-size:1rem;
}
.apply_btn:hover {
  background-color: yellow;
}
.join_btn1
{
    margin-top: 19px !important;
    font-size: 11px !important;
    letter-spacing: 1px;
    font-weight: 800;
}
.join_btn2
{
    margin-top: 24px !important;
    font-size: 10px !important;
    letter-spacing: 0.7px;
    font-weight: 800;
}
.join_btn3
{
    margin-top: 23px !important;
    font-size: 14px !important;
    letter-spacing: 1px;
    font-weight: 800;
}
.join_btn4 {
    margin-top: 23px !important;
    font-size: 9px !important;
    letter-spacing: 2px;
    font-weight: 800;
}
	</style>
	
	<link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/font-awesome/4.5.0/css/font-awesome.min.css">

<!--<a href="https://henryclasses.ctpl.io/"  class="apply_btn" target="_blank">-->
<!--<label class=" my-apply_btn">-->
    
<!--    Apply Now</label>-->
<!--</a>-->

<?php
    $data=$this->uri->segment(2);
    $exam=$this->uri->segment(1);
    
    // login 
    // exam
    if($data=="login"||$exam=="exam"||$data=="registration")
    {}
    else
    {
        $contact=$this->db->query('select * from about_us')->result_array();
        
        $popUpStatus=$this->db->query('select * from pop_up')->result_array();
        if($data=="course_detail" || $data=="course_page")
        {
            $seg3=$this->uri->segment(3);
            if($data!="course_detail")
            {
                $jbtn1="Course Detail";
                $btn_cls_name="join_btn1";
                $pn_link='course_detail';
            }
            else
            {
                $jbtn1="Material";
                $btn_cls_name="join_btn2";
                $pn_link='course_page';
            }
            if(isset($_SESSION['userId']))
            {
                $jbtn4="STUDENT PORTAL";
                $jbtn4_link="student_documents";
            }
            else
            {
                $jbtn4="JOIN HENRY";
                $jbtn4_link="join_henry";
            }
            ?>	
                
              <!--<a href="<?=base_url()?>home/<?=$pn_link?>/<?=$seg3?>" class="float2" >-->
              <!--         <label class="<?=$btn_cls_name?>"> <?=$jbtn1?></label>-->
              <!--  </a>-->
              <!--  <a href="tel:<?php echo $contact[0]['contact1'];?>" class="float1" target="_blank">-->
              <!--       <label class="join_btn3">Test</label>-->
              <!--  </a>-->
              <!-- <a href="<?php echo base_url();?>home/<?=$jbtn4_link?>" class="float" target="_blank">-->
              <!--     <label class="join_btn4"><?=$jbtn4?></label>-->
              <!--  </a>-->
               
            <?php
        }
        else
        {
            if ($popUpStatus[0]['status']=='active') 
            {
                ?>	

                    <a href="javascript:void(0)" onclick="popupads()" id="offerads" class="float2" >
                        <label class="font1">OFFERS</label>
                    </a>
                <?php
            }
            
            ?>
                <a href="https://api.whatsapp.com/send?phone=<?php echo $contact[0]['contact2'];?>" class="float" target="_blank">
                    <i class="fa fa-whatsapp my-float"></i>
                </a>
                <a href="tel:<?php echo $contact[0]['contact1'];?>" class="float1" target="_blank">
                    <i class="fa fa-phone my-float1"></i>
                </a>
            <?php 
        }
        
        
    } 
?>


	<style>
		ul li{
			color:black!important ;
		}
	</style>
<!-- -->
<div class="footer-row2 bg-dark">
<div class="container">
<div class="row justify-content-between">
<div class="col-lg-3 col-sm-6  ftr-brand-pp d-none">
<a class="navbar-brand mt30 mb25 " href="#">
	<?php $logo= $this->db->query('select * from about_us')->result_array();  ?>
	<img src="<?php echo base_url(); ?><?php echo $logo[0]['logo']?>" alt="Logo" style="    height:5rem;" />
	<!-- <label>company logo</label> -->
</a>
<p class="text-white"></p>

</div>
<div class="col-lg-3 col-sm-6 text-white">
<h5 class="text-white">Contact Us</h5>
<ul class="footer-address-list ftr-details text-white">
<li>
<span><i class="fas fa-envelope text-white"></i></span>
<p class="text-white">
	Email 
	<span class="text-white">
		<a class="text-white" href="<?php echo $logo[0]['email']?>"><?php echo $logo[0]['email']?></a>
	</span>
</p>
</li>
<li>
<span><i class="fas fa-phone-alt text-white"></i></span>
<p class="text-white">Phone <span> <a class="text-white" href="<?php echo $logo[0]['contact1']?>"><?php echo $logo[0]['contact1']?></a></span></p>
</li>
<li>
<span><i class="fas fa-map-marker-alt text-white"></i></span>
<p class="text-white">Address <span class="text-white"><?php echo $logo[0]['address']?></span></p>
</li>
</ul>
</div>
<div class="col-lg-2 col-sm-6 col-6">
<h5 class="text-white">Quick Link</h5>
<ul class="footer-address-list link-hover">
<li><a href="<?php echo base_url()?>" class="text-white">Home</a></li>
<!--<li><a href="<?php echo base_url()?>form" class="text-white">-->
<!--    Scholarship application-->
<!--</a></li>-->
<?php if ($_SESSION['name']=='') {
	
 ?>
 <li><a href="<?php echo base_url()?>blogs" class="text-white">
    Blogs
</a></li>
<li><a href="<?php echo base_url()?>home/login" class="text-white">Login</a></li>
<li><a href="<?php echo base_url()?>course"class="text-white">Courses</a></li>
<!-- <li><a href="<?php echo base_url()?>home/addExams" class="text-white">Exams</a></li> -->
<!-- <li><a href="<?php echo base_url()?>home/test-series" class="text-white">Quick Exam</a></li> -->
<?php 
	}else{
?>
<li><a href="<?php echo base_url(); ?>course"  class="text-white">Courses</a></li>
<li><a href="<?php echo base_url(); ?>home/logout" class="text-white">logout</a></li>
<?php  } ?>

</ul>
</div>
<div class="col-lg-4 col-sm-6 col-6 footer-blog-">
<h5 class="text-white	">Information</h5>
<ul class="footer-address-list link-hover text-white">
<li><a href="<?php echo base_url()?>contact-us" class="text-white">Contact Us</a></li>
<li><a href="<?php echo base_url()?>about-us" class="text-white">About Us</a></li>
<li><a href="<?php echo base_url()?>cancellation" class="text-white">cancellation Policy</a></li>
<li><a href="<?php echo base_url()?>privacy-policy" class="text-white">Privacy Policy</a></li>
<li><a href="<?php echo base_url()?>Terms-and-conditions" class="text-white">Terms and Conditions</a></li>
<li><a href="<?php echo base_url()?>Licence-&-Copyright" class="text-white">License & Copyright</a></li>
</ul>
</div>
</div>
</div>
</div>
</div>
<div class="footer-row3 bg-dark text-white">
<div class="copyright">
<div class="container">
<div class="row">
<div class="col-lg-12">
    	<?php $link= $this->db->query('select * from link')->result_array();  ?>

<div class="footer-social-media-icons">
<a href="<?php echo $link[0]['facebook']?>" target="blank"><i class="fab fa-facebook text-white"></i></a>
<!--<a href="<?php echo $link[0]['twitter']?>" target="blank"><i class="fab fa-twitter text-white"></i></a>-->
<a href="<?php echo $link[0]['instagram']?>" target="blank"><i class="fab fa-instagram text-white"></i></a>
<!-- <a href="<?php echo $link[0]['linkedin']?>" target="blank"><i class="fab fa-linkedin text-white"></i></a> -->
<a href="<?php echo $link[0]['pintrest']?>" target="blank"><i class="fab fa-youtube text-white"></i></a>
<!-- <a href="<?php echo $link[0]['pintrest']?>" target="blank"><i class="fab fa-pinterest-p text-white"></i></a> -->
<!-- <a href="<?php echo $link[0]['facebook']?>" target="blank"><i class="fab fa-vimeo-v"></i></a> -->
<!-- <a href="<?php echo $link[0]['facebook']?>" target="blank"><i class="fab fa-dribbble"></i></a> -->
<!-- <a href="<?php echo $link[0]['facebook']?>" target="blank"><i class="fab fa-behance"></i></a> -->
</div>
 
 <div class="footer-">
<p class="text-white">@ Copyright Reserved By <?=$settings[0]['value']?> </p>
</div>
</div> 
</div>
</div>
</div>
</div>
<script>
	function popupads(){
		$(document).ready(function(){
    $('#offerads').click(function(){
        $('#ads').removeClass('d-none');
        });    
    });
	}
</script>
</footer>