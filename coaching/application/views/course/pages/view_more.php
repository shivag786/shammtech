<div class="wrapper">
    <div class="sa4d25">
        <div class="container-fluid">
            <div class="row">
                <div class="col-xl-12 col-lg-8">
                    <div class="section3125">
                        <div class="explore_search">
                            <div class="ui search focus">
                                <div class="ui left icon input swdh11">
                                    <h2><?php echo strtoupper($filter[0]['filter_name']) ?> Courses</h2>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-xl-12 col-lg-8 mt-4">
                    <div class="section3125">
                        <div class="explore_search">
                            <div class="ui search focus">
                                <div class="ui left icon input swdh11">
<!-- 
                                    <input class="prompt srch_explore" type="text" placeholder="Search for Tuts Videos, Tutors, Tests and more..">
                                    <i class="uil uil-search-alt icon icon2"></i> -->
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
<div class="col-md-12">
<div class="_14d25">


<div class="row">
<?php                       
$content_data=$this->db->query('select * from content where filter="'.$filter[0]['filter_name'].'"')->result_array();
if (count($content_data) > 0) {
foreach ($content_data as $key => $v) {
$getBooks = $this->db->query('select * from books where Id="'.$v['book'].'"')->result_array();
?>
<div class="col-lg-3 col-md-4">
<div class="fcrse_1 mt-30 shadow">
<a href="<?php echo base_url(); ?>book/<?php echo $getBooks[0]['slug']; ?>" class="fcrse_img">
<?php  if($v['image'] != NULL) { ?>
<img src="<?php echo base_url(); ?><?php echo $getBooks[0]['image']; ?>" alt="" style="height:200px;">
<?php }else{ ?>
<img src="<?php echo base_url(); ?>assets/img/logo.png" alt="" style="height:200px;">
<?php } ?>
<div class="course-overlay">
<div class="badge_seller"><?php echo $v['filter']; ?></div>
<div class="crse_reviews">
<i class="uil uil-star"></i>4.5
</div>
<span class="play_btn1"><i class="uil uil-play"></i></span>
<div class="crse_timer">
<?php $getLessons = $this->db->query('select * from lessons where book='.$getBooks[0]['Id'])->result_array();?>
 <?php echo count($getLessons); ?> Lessons
</div>
</div>
</a>
    <!-- <div class="fcrse_content">
        <div class="eps_dots more_dropdown">
            <a href="#"><i class="uil uil-ellipsis-v"></i></a>
            <div class="dropdown-content">
            <span><i class='uil uil-share-alt'></i>Share</span>
            <span><i class="uil uil-heart"></i>Save</span>
            <span><i class='uil uil-ban'></i>Not Interested</span>
            <span><i class="uil uil-windsock"></i>Report</span>
        </div>
    </div> -->
<div class="vdtodt">
 <span class="vdt14"><?php echo $v['views']; ?> views</span>
<!-- <span class="vdt14">15 days ago</span> -->
    
</div>
<a href="<?php echo base_url(); ?>book/<?php echo $getBooks[0]['slug']; ?>" class="crse14s ">
    <!-- Complete Python Bootcamp: Go from zero to hero in Python 3 -->
    <?php echo $getBooks[0]['bookName']; ?>

<a href="javascript:void(0)" class="crse-cate">
    <?php echo substr($getBooks[0]['short_desc'],0,150).'...'; ?>
</a>
<div class="auth1lnkprce">
<p class="cr1fot">By <a href="javascript:void(0)">Admin</a></p>
        
<!-- <button class="shrt-cart-btn" title="cart"><i class="uil uil-shopping-cart-alt"></i></button> -->
</a>
</div>
</div>
</div>
<?php } } ?>
</div>
</div>
</div>
</div>
</div>
</div>
</div>