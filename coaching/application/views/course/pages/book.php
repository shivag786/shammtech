 <style>
 s.cut,i.cut
    {
        color: #ffffff8a;
    font-size: 1.5rem;
    }
    .overlay { display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0, 0, 0, 0.5); backdrop-filter: blur(1px);z-index: 8888; }
     .popup_co { display: none; position: fixed; top: 50%; left: 50%; transform: translate(-50%, -50%);
 width: 22rem; background: white; padding: 20px; border-radius: 8px; box-shadow: 0 0 10px rgba(0,0,0,0.3);z-index:9999}
        .popup_co h2 { margin-top: 0; }
        .coupon-list { list-style: none; padding: 0; }
        .coupon-item { display: flex; justify-content: space-between; margin: 5px 0; padding: 8px; background: #f1f1f1; border-radius: 4px;border: 2px dashed; }
        .close-btn_co, .apply-btn_co { background: red; color: white; border: none; padding: 5px 10px; cursor: pointer; border-radius: 4px; }
        .apply-btn_co { background: green; }
        p.cop_del_p {
    color: aquamarine;
}
 </style>
    <div class="wrapper _bg4586">
        <?php $course_price=$this->db->query('select * from subject where slug="'.$course[0]['slug'].'"')->result_array();
            $course=$this->db->query('select * from class where Id="'.$book[0]['class'].'"')->result_array();
             $cop_del=$this->db->query('select * from coupons where   course_id='.$book[0]['Id'].' and course_cat_id='.$book[0]['class'])->result_array();
        ?>

    <div class="_215b01">
        <div class="container-fluid">
            <div class="row">
                <div class="col-lg-12">
                    <div class="section3125">
                        <div class="row justify-content-center">
                            <div class="col-xl-4 col-lg-5 col-md-6">
                                <div class="preview_video">
                                    <a href="#" class="fcrse_img" data-toggle="modal" data-target="#videoModal">
                                        <?php 
                                            if($book[0]['image'] != NULL)
                                            {
                                        ?>
                                            <img src="<?php echo base_url(); ?><?php echo $book[0]['image']; ?>" alt="" style="height:250px;">
                                        <?php }else{ ?>
                                            <img src="<?php echo base_url(); ?>assets/logo.webp" alt="" style="height:250px;">
                                        <?php } ?>
                                        <div class="course-overlay">
                                            <!-- <div class="badge_seller">Bestseller</div> -->
                                            <span class="play_btn1"><i class="uil uil-play"></i></span>
                                            <!-- <span class="_215b02">Preview this course</span> -->
                                        </div>
                                    </a>
                                </div>
                                <!-- <div class="_215b10">
                                    <a href="#" class="_215b11">
                                    <span><i class="uil uil-heart"></i></span>Save
                                    </a>
                                    <a href="" class="_215b12">
                                    <span><i class="uil uil-windsock"></i></span>Report abuse
                                    </a>
                                </div> -->
                            </div>
                            <div class="col-xl-8 col-lg-7 col-md-6">
                                <div class="_215b03">
                                    <h2><?php echo $book[0]['subjectName']; ?></h2>
                                    <span class="_215b04"><?php echo $book[0]['description']; ?></span>
                                </div>
                                <div class="_215b05">
                                    <!-- <div class="crse_reviews mr-2">
                                        <i class="uil uil-star"></i>4.5
                                    </div>
                                     --><!-- (81,665 ratings) -->
                                </div>
                                <div class="_215b05">
                                    <?php echo $book[0]['views']; ?> students viewed
                                </div>
                                <!-- <?php echo $book[0]['Id'] ?> -->
                                <div class="_215b05">
                                    <?php $lesson= $this->db->query('select * from lessons where subject ='.$book[0]['Id'])->result_array();  ?>
                                    <!-- <a href="<?php echo base_url(); ?><?php echo $lesson[0]['file']; ?>" target="_blank" class="btn btn-danger">
                                    <span><i class="fa fa-file-pdf-o"></i></span>Read Work book
                                    </a> -->
                                </div>
                                <?php $idd= $book[0]['Id'];?>
                                <div class="_215b05">
                                <b class="text-light">
                                    <label class="rupee-size color2" style="font-size:2rem;">
                                       <i class="fa fa-rupee cut"></i> 
                                         
                                         <s class="cut"> <?php echo  $book[0]['price']+2000; ?>  </s>   &nbsp; <i class="fa fa-rupee"></i> 
                                         <span class="c_price"><?php echo  $book[0]['price']; ?></span>  
                                         <p class="cop_del_p"></p>
                                    </label>
                                </b>   
                                <?php if($book[0]['type']=='Paid')
                                {
                                ?>
                                <div>
                                <?php 
                                    if(isset($_SESSION['userId']))
                                        {
                                            $getIfAlready = $this->db->query('select * from transactions where courseId='.$idd.' and categoryId='.$book[0]['class'].' and userId='.$_SESSION['userId'].' and paymentStatus="Success"')->result_array();
                                            if(count($getIfAlready) == 0)
                                            {
                                    ?>
                                    <a href="javascript:void(0)" onclick="buyNow()" class="btn btn-primary btn-wide mb-4 mb-md-0 me-md-3  flex-grow-1 btn-shape" type="button" name="button">BUY NOW</a>
                                    <a href="javascript:void(0)" onclick="showPopup()"
                                    class="btn btn-warning btn-wide mb-4 mb-md-0 me-md-3  flex-grow-1 btn-shape <?=(count($cop_del)>0) ? 'ppp' : 'd-none'?>"
                                        type="button" name="button">Apply Coupon</a>
                                    <?php }else{ ?>
                                    <a href="javascript:void(0)" class="col-auto btn btn-success btn-wide mb-4 mb-md-0 me-md-3  flex-grow-1" type="button" name="button">Already Purchased</a>
                                    <?php } ?>
                                    <?php }else{ ?>
                                    <a href="<?php echo base_url(); ?>home/login" class="btn btn-primary btn-wide mb-4 mb-md-0 me-md-3  flex-grow-1 btn-shape" type="button" name="button">BUY NOW</a>
                                    <?php } ?>
                                </div>
                                <?php } else { ?>
                                <div class="col-md-4 col-lg-4">
                                    <a href="<?php echo base_url()?>course"  class="btn btn-success color2 btn-wide mb-4 mb-md-0 me-md-3 flex-grow-1 btn-shape" type="button" name="button">ENROLL</a>
                                </div>
                                <?php } ?>
                                
                                </div>    
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="_215b15 _byt1458">
        <div class="container-fluid">
            <div class="row">
                <div class="col-lg-12">
                    <div class="course_tabs">
                        <nav>
                            <div class="nav nav-tabs tab_crse justify-content-center" id="nav-tab" role="tablist">
                                <a class="nav-item nav-link active" id="nav-courses-tab" data-toggle="tab" href="#nav-courses" role="tab" aria-selected="false">Course Content</a>
                                <a class="nav-item nav-link" id="nav-about-tab" data-toggle="tab" href="#nav-about" role="tab" aria-selected="true">About</a>
                                <a class="nav-item nav-link" id="nav-reviews-tab" data-toggle="tab" href="#nav-reviews" role="tab" aria-selected="false">Reviews</a>
                            </div>
                        </nav>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="_215b17">
        <div class="container-fluid">
            <div class="row">
                <div class="col-lg-12">
                    <div class="course_tab_content">
                        <div class="tab-content" id="nav-tabContent">
                            <div class="tab-pane fade" id="nav-about" role="tabpanel">
                                <div class="_htg451">
                                    <div class="_htg452 mt-35">
                                        <h2 class="mb-2"><b>Description</b></h2>
                                        <?php echo $book[0]['description']; ?>
                                    </div>
                                </div>
                            </div>
                            <div class="tab-pane fade show active" id="nav-courses" role="tabpanel">
                                <div class="crse_content">
                                    <h3>Course content</h3>
                                    <div class="_112456">
                                        <ul class="accordion-expand-holder">
                                            <?php 
                                                $getLessons = $this->db->query('select * from lessons where subject='.$book[0]['Id'])->result_array();

                                                $getLessonContent = $this->db->query('select * from content where subject="'.$book[0]['Id'].'"')->result_array();
                                                $totalMinutes = 0;
                                                // echo count($getLessonContent);
                                                if(count($getLessonContent) > 0)
                                                {
                                                    foreach($getLessonContent as $k=>$v)
                                                    {
                                                        $totalMinutes += $v['videoDuration'];
                                                    }
                                                }
                                                
                                            ?>
                                            <li><span class="_fgr123"><?php echo count($getLessonContent); ?> Lectures</span></li>
                                            <?php 
                                                if($totalMinutes > 0)
                                                {
                                            ?>
                                            <li><span class="_fgr123"><?php echo $totalMinutes; ?>   Minutes</span></li>
                                            <?php } ?>
                                        </ul>
                                    </div>
                                    <div id="accordion" class="ui-accordion ui-widget ui-helper-reset">  
                                    <!-- <?php echo count($getLessons);?> -->
                                     <?php 
                                            if(count($getLessons) > 0)
                                            {
                                                foreach($getLessons as $k=>$v)
                                                {
                                            ?>
                                        <!-- <?php echo count($getLessons);?> -->
                                    
                                        <a href="javascript:void(0)" class="accordion-header ui-accordion-header ui-helper-reset ui-state-default ui-accordion-icons ui-corner-all">
                                            <div class="section-header-left">
                                                <span class="section-title-wrapper">
                                                <i class='uil uil-presentation-play crse_icon'></i>
                                                <span class="section-title-text"><?php echo $v['lessonName']; ?></span>
                                                </span>
                                            </div>
                                            <div class="section-header-right">
                                                <!-- <span class="num-items-in-section">
                                                    <?php echo count($getLessonContent); ?> lectures
                                                </span>
                                                 --><?php 
                                                    if($getLessonContent[0]['videoDuration'] != '')
                                                    {
                                                ?>
                                                <span class="section-header-length"><?php echo $getLessonContent[0]['videoDuration']; ?> Minutes</span>
                                                <?php } ?>
                                            </div>
                                        </a>
                                        <div class="ui-accordion-content ui-helper-reset ui-widget-content ui-corner-bottom">
                                        <?php
                                        $getLessonContents = $this->db->query('select * from content where subject="'.$v['subject'].'" and lesson="'.$v['Id'].'"')->result_array();
                                                 
                                            if(count($getLessonContents) > 0)
                                            {
                                                foreach($getLessonContents as $k1=>$v1)
                                                {
                                        ?>
                                        <?php
                                            if($book[0]['type']=='Paid')
                                            {
                                                $get_tr = $this->db->query('select * from transactions where courseId='.$idd.' and categoryId='.$book[0]['class'].' and userId='.$_SESSION['userId'].' and paymentStatus="Success"')->result_array();
                                                if(count($get_tr)>0)
                                                {
                                                    ?>
                                                    <div class="lecture-container" style="cursor:pointer;" title="Watch Content" 
                                                    onclick="location.href='<?php echo base_url(); ?>watch-video/<?php echo $v1['slug']; ?>'">
                                                    <?php
                                                }
                                                else
                                                {
                                                    ?>
                                                    <div class="lecture-container" style="cursor:pointer;" title="Watch Content" onclick="alert('Please purchase this course')">
                                                    <?php
                                                }
                                                
                                            }
                                            else
                                            {
                                                ?>
                                                    <div class="lecture-container" style="cursor:pointer;" title="Watch Content" 
                                                    onclick="location.href='<?php echo base_url(); ?>watch-video/<?php echo $v1['slug']; ?>'">
                                                <?php
                                            }
                                        ?>
                                        
                                                <div class="left-content">
                                                    <?php 
                                                        if($book[0]['type']=='Paid')
                                                        {
                                                            $get_tr = $this->db->query('select * from transactions where courseId='.$idd.' and categoryId='.$book[0]['class'].' and userId='.$_SESSION['userId'].' and paymentStatus="Success"')->result_array();
                                                            if(count($get_tr)>0)
                                                            {
                                                                
                                                                ?>
                                                                    <a href="<?php echo base_url(); ?>watch-video/<?php echo $v1['slug']; ?>" title="Watch Content">
                                                                        <i class='uil uil-file icon_142'></i>
                                                                    </a>
                                                                <?php 
                                                            }
                                                            else
                                                            {
                                                                ?>
                                                                    <a href="javascript:void(0)" title="Watch Content" onclick="alert('Please purchase this course')">
                                                                        <i class='uil uil-file icon_142'></i>
                                                                    </a>
                                                                <?php 
                                                            }
                                                        }
                                                        else
                                                        { 
                                                            ?>
                                                            <a href="<?php echo base_url(); ?>watch-video/<?php echo $v1['slug']; ?>" title="Watch Content">
                                                                <i class='fa fa-file-video'></i>
                                                            </a>
                                                            <?php
                                                        } 
                                                    ?>
                                                    <div class="top">
                                                        <div class="title"><?php echo $v1['title']; ?></div>
                                                    </div>
                                                </div>
                                                <div class="details">
                                                    <?php 
                                                        if($v1['videoDuration'] == ''||$v1['videoDuration'] == '0')
                                                        {}else{
                                                    ?>
                                                    <span class="content-summary"><?php echo $v1['videoDuration']; ?> Minutes</span>
                                                    <?php } ?>
                                                </div>
                                            </div>
                                        <?php } } ?>
                                        </div>
                                        <?php } } ?>
                                    </div>
                                </div>
                            </div>
                            <div class="tab-pane fade" id="nav-reviews" role="tabpanel">
                                <div class="student_reviews">
                                    <div class="row">
                                        <div class="col-lg-5">
                                            <div class="reviews_left">
                                                <h3>Student Feedback</h3>
    
                                                    <form id="postForm" class="w-100" action="<?php echo base_url(); ?>course/feedback" method="post" enctype="multipart/form-data">
                                                        <input type="hidden" name="subject_name" value="<?php echo $book[0]['slug']?>">
                                                        <label class="h5 mt-3"></label><br>
                                                        <textarea type="text" name="feedback" class="form-control" placeholder="Input Your feedback" required="" style="resize: none;height: 10rem;"></textarea>
                                                        <div class="col-sm-12 col-md-12 col-lg-12 mt-2">
                                                            <label class="h5 mt-3">How was your experience</label><br>
                                                            <input type="number" name="rating" class="form-control"
                                                            placeholder="Rate us Out of 10" required  min="1" max="10">
                                                            <small>(between 1 to 10)</small>
                                                        </div>
                
                                                        <div class="rating-box mt-3">
                                                        </div>
                                                        <div class="mt-4">
                                                            <button type="submit" class="btn btn-danger">Submit</button>
                                                        </div>
                                                    </form>
                                            </div>
                                        </div>


                                        <div class="col-lg-7">
                                            <div class="review_right">
                                                <div class="review_right_heading">
                                                    <h3>Reviews</h3>
                                            
                                                </div>
                                            </div>
                                            <?php 
                                            // $b_name=$book[0]['bookName'];

                                            // $comment=$this->db->query('select * from student_feedback ')->result_array();
                                            if (count($review)>0) {
                                                foreach ($review as $key => $value) {   
                                            ?>
                                            <div class="review_all120 mt-3">
                                                <div class="review_item mt-2">
                                                    <div class="review_usr_dt">
                                                        <img src="<?php echo base_url(); ?><?php echo $value['image'];?>" alt="">
                                                        <div class="rv1458">
                                                            <h4 class="tutor_name1"><?php echo $value['student_name']?></h4>
                                                            <span class="time_145">2 hour ago</span>
                                                        </div>
                                                    </div>
                                                    <?php
                                                    if ($value['rating']=='10') { 
                                                    ?>
                                                    <div class="rating-box mt-20">
                                                        <span class="rating-star full-star"></span>
                                                        <span class="rating-star full-star"></span>
                                                        <span class="rating-star full-star"></span>
                                                        <span class="rating-star full-star"></span>
                                                        <span class="rating-star full-star"></span>
                                                    </div>
                                                    <?php }elseif ($value['rating']=='9') {
                                                    ?>
                                                    <div class="rating-box mt-20">
                                                        <span class="rating-star full-star"></span>
                                                        <span class="rating-star full-star"></span>
                                                        <span class="rating-star full-star"></span>
                                                        <span class="rating-star full-star"></span>
                                                        <span class="rating-star half-star"></span>
                                                    </div>
                                                    <?php }elseif ($value['rating']=='8') {
                                                    ?>
                                                    <div class="rating-box mt-20">
                                                        <span class="rating-star full-star"></span>
                                                        <span class="rating-star full-star"></span>
                                                        <span class="rating-star full-star"></span>
                                                        <span class="rating-star full-star"></span>
                                                        <span class="rating-star empty-star"></span>
                                                    </div>
                                                <?php }elseif ($value['rating']=='7') {
                                                    ?>
                                                    <div class="rating-box mt-20">
                                                        <span class="rating-star full-star"></span>
                                                        <span class="rating-star full-star"></span>
                                                        <span class="rating-star full-star"></span>
                                                        <span class="rating-star half-star"></span>
                                                        <span class="rating-star empty-star"></span>
                                                    </div>
                                                    <?php }elseif ($value['rating']=='6') {
                                                    ?>
                                                    <div class="rating-box mt-20">
                                                        <span class="rating-star full-star"></span>
                                                        <span class="rating-star full-star"></span>
                                                        <span class="rating-star full-star"></span>
                                                        <span class="rating-star empty-star"></span>
                                                        <span class="rating-star empty-star"></span>
                                                    </div>
                                                    <?php }elseif ($value['rating']=='5') {
                                                    ?>
                                                    <div class="rating-box mt-20">
                                                        <span class="rating-star full-star"></span>
                                                        <span class="rating-star full-star"></span>
                                                        <span class="rating-star half-star"></span>
                                                        <span class="rating-star empty-star"></span>
                                                        <span class="rating-star empty-star"></span>
                                                    </div>
                                                    <?php }elseif ($value['rating']=='4') {
                                                    ?>
                                                    <div class="rating-box mt-20">
                                                        <span class="rating-star full-star"></span>
                                                        <span class="rating-star full-star"></span>
                                                        <span class="rating-star empty-star"></span>
                                                        <span class="rating-star empty-star"></span>
                                                        <span class="rating-star empty-star"></span>
                                                    </div>
                                                    <?php }elseif ($value['rating']=='3') {
                                                    ?>
                                                    <div class="rating-box mt-20">
                                                        <span class="rating-star full-star"></span>
                                                        <span class="rating-star half-star"></span>
                                                        <span class="rating-star empty-star"></span>
                                                        <span class="rating-star empty-star"></span>
                                                        <span class="rating-star empty-star"></span>
                                                    </div>
                                                <?php }else {
                                                    ?>
                                                    <div class="rating-box mt-20">
                                                        <span class="rating-star full-star"></span>
                                                        <span class="rating-star empty-star"></span>
                                                        <span class="rating-star empty-star"></span>
                                                        <span class="rating-star empty-star"></span>
                                                        <span class="rating-star empty-star"></span>
                                                    </div>
                                                <?php } ?>
                                                    <p class="rvds10"><?php echo $value['feedback']?></p>
                                                </div>
                                            </div>
                                            <?php } } ?>
                                            <a href="<?php echo base_url()?>course/view_review/<?php echo $book[0]['slug']?>" class="btn btn-danger mt-3 p-2">
                                                View More
                                            </a>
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
<script src="//cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="assets/libs/bootstrap/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://checkout.razorpay.com/v1/checkout.js"></script>

<script>
$('#postForm').on('submit',function(e)
{
    e.preventDefault();
    let data = new FormData(this);
    $.ajax({
        url:$(this).attr('action'),
        data:data,
        processData:false,
        cache:false,
        contentType:false,
        type:$(this).attr('method'),
        success:function(res)
        {
            let parse = JSON.parse(res);
            console.log(parse);
            if(parse.status == 'success')
            {
              toastr.success('Reviews is submit your Review is under Approvel');
              $("#postForm")[0].reset();
               setTimeout(function()
                    {
                        location.href="<?php echo base_url();?>course/book/<?php echo $book[0]['slug'];?>";
                    },5000);            
            }else{   
              toastr.error('somethig went worng');
              setTimeout(function()
                    {
                        location.href="<?php echo base_url();?>course/book/<?php echo $book[0]['slug'];?>";
                    },5000);
               }
        }
    })
})
</script>
<script>
// ---- ---- Const ---- ---- //
const stars = document.querySelectorAll('.stars i');
const starsNone = document.querySelector('.rating-box');

// ---- ---- Stars ---- ---- //
stars.forEach((star, index1) => {
  star.addEventListener('click', () => {
    stars.forEach((star, index2) => {
      // ---- ---- Active Star ---- ---- //
      index1 >= index2
        ? star.classList.add('active')
        : star.classList.remove('active');
    });
  });
});
    
</script>
 <script>
     function buyNow()
    {
        var options = {
            "key": "rzp_live_nSBT4c7tk2Zxby", // Enter the Key ID generated from the Dashboard
            "amount": curr_pr*100,
            "handler": function (response){
                $.ajax({
                    url:'<?php echo base_url(); ?>home/paymentSuccess',
                    data:{'paymentId' : response.razorpay_payment_id,'courseId' : '<?php echo $book[0]['Id'];?>','categoryId':'<?php echo $book[0]['class']; ?>'},
                    type:'post',
                    success:function(res)
                    {
                        swal.fire({
                            title: '<strong>Payment Success</strong>',
                            icon: 'success',
                            html:'<p class="text-success"><b>Course Payment Successful</b></p>',
                            showCloseButton: true,
                            showCancelButton: false,
                            focusConfirm: false,
                            confirmButtonText:'Ok'
                        }).then(() => {
                            location.reload();  
                        })
                    }
                })    
            },
            "currency": "INR",
            "name": "Henry Classes",
            "description": "<?php echo $course[0]['className']?> | <?php echo $book[0]['subjectName']?>",
            "image": "<?php echo base_url(); ?>upload/logo/1.png",
            "theme": {
                "color": "#393185"
            }
        };
        var rzp1 = new Razorpay(options);
        rzp1.on('payment.failed', function (response){
            $.ajax({
                url:'<?php echo base_url(); ?>home/paymentFailed',
                data:{'description': response.error.description,'reason' : response.error.reason,'paymentId' : response.error.metadata.payment_id,'courseId' : '<?php echo $book[0]['Id']; ?>','categoryId':'<?php echo $book[0]['class']; ?>'},
                type:'post',
                success:function(res)
                {
                    $('.razorpay-container').hide();
                    swal.fire({
                        title: '<strong>Payment Failed</strong>',
                        icon: 'error',
                        html:'<p class="text-danger"><b>'+response.error.description+'</b></p>',
                        showCloseButton: true,
                        showCancelButton: false,
                        focusConfirm: false,
                        confirmButtonText:'Ok'
                    }).then(() => {
                        location.reload();  
                    })
                }
            })
        });
        rzp1.open();
    }
</script>
<script>
    var availableCoupons=[];
    var old_course_pr=<?php echo ($book[0]['price']); ?>;
    var curr_pr=old_course_pr;
</script>
<?php
    foreach ($cop_del as $cl)
    {
        ?>
        <script>
            availableCoupons.push("<?=ucwords($cl['name'])?> &#8377 <?=$cl['amount']?>");
        </script>
        <?php
    }
?>
<script>
        // let availableCoupons = ["DISCOUNT10", "SAVE20", "OFFER30"];
        //console.log(availableCoupons);
        let appliedCoupons = [];
        
        function showPopup() {
            document.getElementById("couponPopup").style.display = "block";
            document.getElementById("overlay").style.display = "block";
            renderCoupons();
        }
        
        function closePopup() {
            document.getElementById("couponPopup").style.display = "none";
            document.getElementById("overlay").style.display = "none";
            
        }
        
        function addAndApplyCoupon() {
            let couponCode = document.getElementById("couponInput").value.trim();
            if (couponCode) {
                if (!availableCoupons.includes(couponCode)) {
                    availableCoupons.push(couponCode);
                }
                if (!appliedCoupons.includes(couponCode)) {
                    appliedCoupons.push(couponCode);
                }
            }
            document.getElementById("couponInput").value = "";
            renderCoupons();
        }
        
        function applyCoupon(index) {
            let coupon = availableCoupons[index];
            if (!appliedCoupons.includes(coupon)) {
                appliedCoupons.push(coupon);
            }
            let camt = $(ele).attr('data-amt')??0;
            curr_pr=curr_pr-camt;
            $('.c_price').html(curr_pr);
            //alert(index);
            renderCoupons();
        }
        
        function removeCoupon(index,ele) {
            
            let camt = $(ele).attr('data-amt')??0;
            //alert(camt)
            curr_pr=curr_pr+parseInt(camt);
            $('.c_price').html(curr_pr);
            appliedCoupons.splice(index, 1);
            renderCoupons();
        }
        
        function renderCoupons() {
            let couponList = document.getElementById("couponList");
            couponList.innerHTML = "";
            
            availableCoupons.forEach((coupon, index) => {
                let li = document.createElement("li");
                li.className = "coupon-item";
                let camt = coupon.split("&#8377")[1];
                if (appliedCoupons.includes(coupon)) {
                    li.innerHTML = `${coupon} <button class='close-btn_co' onclick='removeCoupon(${appliedCoupons.indexOf(coupon)},this)' data-amt='${camt}'>Remove</button>`;
                } else {
                    
                    li.innerHTML = `${coupon} <button class='apply-btn_co' onclick='applyCoupon(${index},this)' data-amt='${camt}'>Apply</button>`;
                }
                couponList.appendChild(li);
            });
            $('.cop_del_p').html('');
            if(appliedCoupons.length > 0)
            {
                $('.cop_del_p').html(appliedCoupons.length+ ' Coupon Applied');
            }
            
        }
    </script>