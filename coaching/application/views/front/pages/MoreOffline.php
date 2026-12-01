
<section class="work-category pad-tb" >
<div class="container mt-5">
    <div class="row upset link-hover shape-num justify-content-center">
        <h3 style="word-spacing:4px;">
        Offline Courses
        </h3>
    </div>
    <div class="row upset link-hover shape-num justify-content-center ">
        <?php
            $getcoure = $this->db->query('select * from  frenchise_details ')->result_array();
            if(count($getcoure) > 0)
           {
            foreach ($getcoure as $key => $value) {
            
        ?>
        <div class="col-lg-3 col-sm-6 mt30 shape-loc wow fadeInUp" data-wow-delay="0.2s" >
            <div class="card" style="width:18rem; height:27rem;">
                <?php 
                if($value['image']!=''){
                ?>
                <a href="<?php echo base_url()?>offline-course/<?php echo $value['slug'];?>">
                <img class="card-img-top" style="height:10rem;" src="<?php echo base_url(); ?><?php echo $value['image']; ?>" alt="image">
                </a>
                <?php }else{ ?>
                <a href="<?php echo base_url()?>offline-course/<?php echo $value['slug'];?>">
                    <img class="card-img-top" style="height:10rem;" src="<?php echo base_url(); ?>upload/logo/1.png" alt="">
                    </a>
                <?php }?>
                <div class="card-body">
                    <h5 class="card-title" style="height:5rem;">
                        <?php echo $value['name']?>
                    </h5>
                    <p class="card-text" style="height:7rem;">
                        <?php echo substr($value['paragraph'],0,100)."...." ?> .
                    </p>
                    <a href="<?php echo base_url()?>offline-course/<?php echo $value['slug'];?>" class="text-primary">View More <i class="fas fa-chevron-right fa-icon"></i></a>
                </div>
            </div>
        </div>
         <?php }  ?>
<?php } ?>
</div>
<div class="-cta-btn mt70">
<div class="free-cta-title v-center wow zoomInDown" data-wow-delay=".9s">
    <!-- <a href="<?php echo base_url()?>home/MoreOffline" class="btn-main bg-btn5 lnk mt40 mb-4 v-center">More Offline Courses<i class="fas fa-chevron-right fa-icon"></i><span class="circle"></span></a> -->
</div>
</div>
</div>
</section>
