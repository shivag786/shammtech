<?php 
    $class_ID= $class_table[0]['Id'];
?>
<style>
    hr{
        border:1px solid lightgrey!important;
        width:100%;
    }
    .carousel-control-next, .carousel-control-prev {
    position: absolute;
    top: 0;
    bottom: 0;
    z-index: 1;
    display: -ms-flexbox;
    display: flex;
    -ms-flex-align: center;
    align-items: center;
    -ms-flex-pack: center;
    justify-content: center;
    width: 15%;
    color: black;
    text-align: center;
    opacity: .5;
    transition: opacity .15s ease;
    background: transparent;
    border: 0;
}
div ol
{
    padding-left: 30px;
}
.footer-row2 {
    background: #f2e3e3;
    padding: 50px 0 80px 0;
    margin-top: 39px;
}
.v-center-stk
{
    position: sticky;
    top: 17%;
    align-self: flex-start;
}
</style>
<?php 
    $isVisible = 0;
    if(count($detail) > 0)
    {
        if($detail[0]['courseDescriptionStatus'] == 1)
        {
            $isVisible = 1;
        }
        if($detail[0]['eligibilityStatus'] == 1)
        {
            $isVisible = 1;
        }
        if($detail[0]['ntaStatus'] == 1)
        {
            $isVisible = 1;
        }
        if($detail[0]['brochureStatus'] == 1)
        {
            $isVisible = 1;
        }
        if($detail[0]['syllabusStatus'] == 1)
        {
            $isVisible = 1;
        }
        if($isVisible)
        {
?>
<section class="contact-page pad-tb">
    <div class="container-fluid">
        <div class="row justify-content-center">
            <div class="col-lg-8 v-center">
                <?php 
                if(count($detail) > 0)
                {
            ?>
            <div class="col-lg-12 col-md-12 grid-sizer"></div>
            <?php 
                if($detail[0]['courseDescriptionStatus'] == 1)
                {
            ?>
            <div class="col-lg-12 col-sm-12 single-card-item home mb-3">
                <div class="row">
                    <div class="col-lg-12 col-sm-12 text-start">
                        <?php echo $detail[0]['courseDescription']; ?>
                    </div>
                </div>
            </div>
            <?php } ?>
            <?php 
                if($detail[0]['eligibilityStatus'] == 1)
                {
            ?>
            <div class="col-lg-12 col-sm-12 single-card-item home mb-3">
                <div class="row">
                    <div class="col-lg-12 col-sm-12 text-start">
                        <?php echo $detail[0]['eligibility']; ?>
                    </div>
                </div>
            </div>
            <?php } ?>
            <?php 
                if($detail[0]['ntaStatus'] == 1)
                {
            ?>
            <div class="col-lg-12 col-sm-12 single-card-item home d-none mb-3">
                <h4 class="text-start">Application Form</h4>
                <div class="row">
                    <div class="col-lg-12 col-sm-12 text-start">
                        <a href="<?= $detail[0]['ntaLink']; ?>" class="btn-main bg-btn3 lnk nav-link wow fadeInUp mt-2">View Details</a>
                    </div>
                </div>
            </div>
            <?php } ?>
            <?php 
                if($detail[0]['brochureStatus'] == 1)
                {
            ?>
            <div class="col-lg-12 col-sm-12 single-card-item home d-none mb-3">
                <h4 class="text-start">Download Brochure</h4>
                <div class="row">
                    <div class="col-lg-12 col-sm-12 text-start">
                        <a href="<?= $detail[0]['brochureLink']; ?>" class="btn-main bg-btn2 lnk nav-link wow fadeInUp mt-2">Click Here</a>
                    </div>
                </div>
            </div>
            <?php } ?>
            <?php 
                if($detail[0]['syllabusStatus'] == 1)
                {
            ?>
            <div class="col-lg-12 col-sm-12 single-card-item home mb-3">
                <h4 class="text-start">Download FULL Syllabus</h4>
                <div class="row">
                    <div class="col-lg-12 col-sm-12 text-start">
                        <a href="<?= base_url().''.$detail[0]['syllabusFile']; ?>" download class="btn-main lnk nav-link wow fadeInUp mt-2">Click Here</a>
                    </div>
                </div>
            </div>
            <div class="col-lg-12 col-sm-12 single-card-item home mb-3">
                <div class="row">
                    <div class="col-lg-12 col-sm-12 text-start">
                        <?= $detail[0]['syllabusDescription']; ?>
                    </div>
                </div>
            </div>
            <?php } }else{ ?>
            <div class="col-lg-12 col-md-12 grid-sizer"></div>
            <div class="col-12 text-center single-card-item">
                <h5 class="text-center mb-5">No Details Available</h5>
            </div>
            <?php } ?>
            </div>
            <div class="col-lg-4 v-center-stk">
                <div class="common-heading text-l">
                    <span>Get a flavour of LIVE classes here </span>
                    <h4 class="mt0 mb0">Fill the few details we will contact soon</h4>
                </div>
                <div class="form-block">
                    <form id="postForm" class="w-100" action="<?php echo base_url(); ?>home/postcontact" method="post" enctype="multipart/form-data">
                        <div class="row">
                            <div class="form-group col-sm-12">
                                <input type="text" name="name" placeholder="Enter name" required data-error="Please fill Out">
                                <div class="help-block with-errors"></div>
                            </div>
                            <div class="form-group col-sm-12">
                                <input type="email" name="email" placeholder="Enter email" required>
                                <div class="help-block with-errors"></div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="form-group col-sm-12">
                                <input type="text" name="mobile" placeholder="Enter mobile" required data-error="Please fill Out">
                                <div class="help-block with-errors"></div>
                            </div>
                            <div class="form-group col-sm-12">
                                <div class="help-block with-errors"></div>
                            </div>
                        </div>
                        <div class="form-group">
                            <textarea name="message"  rows="6" placeholder="Enter your message" required></textarea>
                            <div class="help-block with-errors"></div>
                        </div>
                        <button type="submit"  class="btn lnk btn-main bg-btn">Submit <span class="circle"></span></button>
                        <div id="msgSubmit" class="h3 text-center hidden"></div>
                        <div class="clearfix"></div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>
<?php } } ?>
<section class="color20"> 
<div class="container">
<?php $filter =$this->db->query('select * from filters')->result_array();
    foreach ($filter as $filt) {
    $getClassDetail = $this->db->query('select * from class where slug="'.$this->uri->segment(3).'"')->result_array();
    $content_data=$this->db->query('select * from subject where class="'.$getClassDetail[0]['Id'].'" and filter="'.$filt['filter_name'].'"and status="active"')->result_array();
    if (count($content_data) > 0) {
    ?>  
       <div class="row">
        <div class="col-xl-12 col-lg-12 p-4">
            <div class="row d-flex align-items-center justify-content-center m-4">
                <h3 class="item_title v-center " style="text-transform: uppercase;">
                    Courses
                </h3>
                <p></p>
            </div>
            <div class="owl-carousel  owl-theme">
            <?php $subject=$this->db->query('select * from subject where class="'.$getClassDetail[0]['Id'].'" and filter ="'.$filt['filter_name'].'" and status="active"')->result_array(); ?>
                <?php if (count($subject)>0) { foreach ($subject as $key => $value) {  ?>
                <?php $course=$this->db->query('select * from class where Id='.$value['class'])->result_array();  ?>
                <div class="item ">
                    <div class="card  nn-card-set" style="width:; height: 25rem;">
                        <img class="card-img-top p-1 thumbnill-img" src="<?php echo base_url()?><?php echo $value['image'];?>" alt="Card image cap "
                        style="width:100%;height:40%;">
                        <div class="card-body">
                            <h6 class="card-title d-flex align-items-left" style="height:20%;">
                               <?php echo $course[0]['className']; ?> | <?php echo $value['subjectName'] ?>
                            </h6>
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
                            <div class="mt-3">
                                <a href="<?php echo base_url()?>view-course/<?php echo $value['slug']?>" class="btn btn-primary mb-2">
                                Grab Now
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
    </div>
</section>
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
                    <div class="card  nn-card-set" style="width:; height: 25rem;">
                        <img class="card-img-top p-1 thumbnill-img" src="<?php echo base_url()?><?php echo $value['image'];?>" alt="Card image cap "
                        style="width:100%;height:40%;">
                        <div class="card-body">
                            <h6 class="card-title d-flex align-items-left" style="height:20%;">
                               <?php echo $course[0]['className']; ?> | <?php echo $value['subjectName'] ?>
                            </h6>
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
                            <div class="mt-3">
                                <a href="<?php echo base_url()?>view-course/<?php echo $value['slug']?>" class="btn btn-primary mb-2">
                                Grab Now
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
    </div>
</section>