<!--Start why-choose-->
<?php
$idd=$this->uri->segment(3);
$course=$this->db->query('select * from subject where slug ="'.$idd.'"')->result_array();
?>    
<?php $exams=$this->db->query('SELECT * FROM exam_tbl WHERE subcategory="'.$course[0]['Id'].'" and status="active"')->result_array();   ?>
  <section class="why-choose pad-tb">
    <div class="container">
      <div class="row justify-content-center">
        <div class="col-lg-6 mt-5">
          <div class="common-heading">
            <!-- <span>Exams</span> -->
            <h2 class="mb30"><?php echo $detail[0]['name']; ?></h2>
          </div>
        </div>
      </div>
      <?php 
                if(count($exams) > 0)
                {
            ?>
      <div class="row upset">
          <?php
                        foreach($exams as $key=>$value)
                        {
                    ?>
        <div class="col-lg-4 col-sm-6 mt30">
          <div class="s-block up-hor">
            <div class=""><img src="<?php echo base_url(); ?><?php echo $value['examImage']; ?>" alt="service" class="img-fluid card-img-top"/ style="height: 15rem;"></div>
           <a href="<?php echo base_url(); ?>home/examDetail/<?php echo $value['ex_id']; ?>"><h4><?php echo $value['ex_title']; ?></h4></a>  
            <p><?php echo ($value['examPrice'] > 0 ) ? ('Rs.'.$value['examPrice']) : '<i>Free</i>' ; ?></p>
            <a class="btn-outline" href="<?php echo base_url(); ?>home/enrollExams/<?php echo $value['ex_id']; ?>">Start Exam</a>
             <a  href="<?php echo base_url(); ?>view-exam-detail/<?php echo $value['slug']; ?>" class="ml-4">View Details
             <i class="fas fa-chevron-right fa-icon"></i></a>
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
  alert("Copied the text: " + copyText.value);
  document.getElementById("copyy").innerHTML = "url copied !"; 
  
}
</script>

 
          </div>
        </div>
      <?php } ?>
      </div>
      <?php } else { ?>
      <h3>No Exam Found</h3>
      <?php } ?>
    </div>
    <!-- similar exam section start -->
    <div class="container-fluid">
    <?php 
        if(count($otherexams) > 0)
        {
    ?>
    <div class="row">
        <div class="col-lg-12 col-sm-12 col-md-12">
            <h3 class="text-center my-3 text-info">Similar Exams</h3>
            <hr>
            <div class="container">
                <div class="row mb-3">
                    <?php
                        foreach($otherexams as $key=>$value)
                        {
                    ?>
                    <div class="col-lg-3 col-sm-12 col-md-4 p-3">
                        <div style="border:1px solid black;" class="pb-3 w-100 text-center card">
                            <img src="<?php echo base_url(); ?><?php echo $value['examImage']; ?>" class="w-100card-img-top"/ style="height: 15rem;">
                            <hr>
                            <a href="<?php echo base_url(); ?>home/examDetail/<?php echo $value['ex_id']; ?>" style="text-decoration:none;"><b><?php echo $value['ex_title']; ?></b></a>
                            <hr>
                            <p><?php echo substr($value['ex_description'],0,100); ?></p>
                            <hr>
                            <a class="btn-style-four startQuiz" href="<?php echo base_url(); ?>home/enroll/<?php echo $value['ex_id']; ?>">Start Exam</a>
                        </div>
                        
                    </div>
                    <?php } ?>
                </div>
            </div>
        </div>
    </div>
    <?php  
        } 
    ?>
</div>
    <!-- similar exams section end -->
  </section>
  <!--End why-choose-->








<!--Start work-category-->
        <section class="work-category pad-tb">
            <div class="container">
                <div class="row justify-content-center">
                    <div class="col-lg-8">
                        <div class="common-heading ptag">
                            <span>We Have Worked Across Multiple Industries</span>
                            <h2>POPULAR EXAMS</h2>
                            <p>Successfully delivered digital products Lorem Ipsum is simply dummy text of the printing and typesetting industry.</p>
                        </div>
                    </div>
                </div>
                <div class="row mt30">
                    <div class="col-lg-12" style="box-shadow:0px 2px 3px lightgrey;border-radius:5px;padding:2rem;background:white;">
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
                            <?php $cate=$this->db->query('select * from category')->result_array(); ?>
                            <?php
                            $i=0;
                            foreach($cate as $ct) { ?>
                                
                            <a href="javascript:void(0)" class="btn btn-outline-primary <?php if($i==0){ echo "active"; } ?>"  onclick="showAccordingly(this,'<?php echo $ct['id']; ?>',<?php echo $i; ?>)" style="border-radius:25px;"><?php echo $ct['category_name']; ?></a>    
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
                        
                        $(document).ready(function(){
                          $('.carousel').slick({
                          slidesToShow: 5,
                          variableWidth: true,
                          dots:false,
                          centerMode: false,
                          });
                        });
                    </script>
                </div>
                <div class="row mt30">
                    <div class="exam-content" style="width:100%;">
                        <?php
                            $i=0;
                            foreach($cate as $ctt) {
                                
                            ?>
                        <div style="width:100%;" class="parent <?php echo $ctt['id']; ?> <?php if($i !=0){ echo "d-none"; } ?>">
                            <?php  
                                $sub_cate=$this->db->query('select * from sub_category where category_name='.$ctt['id'].'')->result_array(); 
                                foreach($sub_cate as $sc) { 
                            ?>
                            <div class="col-lg-3 col-sm-6 col-6 wow fadeIn" data-wow-delay="0.1s"> 
                                <a href="<?php echo base_url(); ?>test-series/<?php echo $sc['sub_category_slug']; ?>">
                                    <div class="industry-workfor hoshd">
                                        <img src="<?php echo base_url(); ?>upload/<?php echo $sc['image']; ?>" alt="img">
                                        <h6><?php echo $sc['sub_category_name']; ?></h6>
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
<!--Start Service-->
<section class="service-section web-servic pad-tb" id="services">
<div class="container">
  <div class="row justify-content-center">
                    <div class="col-lg-8">
                        <div class="common-heading ptag">
                            <!--<span>See the exams</span>-->
                            <h2>Related Exams</h2>
                            <!--<p>Successfully delivered digital products Lorem Ipsum is simply dummy text of the printing and typesetting industry.</p>-->
                        </div>
                    </div>
                </div>
<div class="row upset link-hover shape-num justify-content-center">
    <?php 
                if(count($exams) > 0)
                {
            ?>
<?php
                        foreach($exams as $key=>$value)
                        {
                    ?>

<div class="col-lg-3 col-sm-6 mt30 shape-loc wow fadeInUp" data-wow-delay="0.2s">
<div class="s-block" data-tilt data-tilt-max="5" data-tilt-speed="1000">
<div class="s-card-icon">
    <img src="<?php echo base_url(); ?><?php echo $value['examImage']; ?>" alt="service" class="img-fluid"/></div>
        <a href="<?php echo base_url(); ?>home/examDetail/<?php echo $value['ex_id']; ?>">
            <h4><?php echo $value['ex_title']; ?></h4>
        </a>
<br>
<div class="pricingoffers">

                 <?php echo ($value['examPrice'] > 0 ) ? ('Rs.'.$value['examPrice']) : '<i>Free</i>' ; ?>
                </div>

<a  href="<?php echo base_url(); ?>home/enroll/<?php echo $value['ex_id']; ?>">Start Exam<i class="fas fa-chevron-right fa-icon"></i></a>
</div>
</div>
<?php }   } else{
            ?>
    <h3>No Exams Found</h3>
            <?php } ?>


</div>


</div> 


</section>
