
<?php
        $getcoure = $this->db->query('select * from blog  where status="active" limit 3')->result_array();
        if(count($getcoure) > 0){ 
        ?>
        
 <section class="about-agency pad-tb block-1">
    <div class="container">
    <div class="row upset link-hover shape-num justify-content-center">
    
        <h3 style="word-spacing:4px;">
        Blogs
        </h3>
            
    </div>
    <div class="row upset link-hover shape-num justify-content-center slider">
        
        
        <?php 
        foreach($getcoure as $key => $value){
        ?>
        <div class="col-lg-4 col-sm-6 mt30 shape-loc wow fadeInUp" data-wow-delay="0.2s" >
            <?php 
                if($value['image']!=null){
                ?>
                <img class="card-img-top rounded-top border" style="height:15rem;" src="<?php echo base_url(); ?><?php echo $value['image']; ?>" alt="Card image cap">
                <?php }else{ ?>
                <img class="card-img-top rounded" style="height:13rem;" src="<?php echo base_url(); ?>upload/about/1.png" alt="">
                <?php } ?> 
                <div class="rounded-bottom p-2 color-black bg-white border shadow">
                  <label>
                    <b><?php echo $value['name'];?></b>
                  </label>
                    <p class="height p-1"style="height:5rem!important;">
                        <?php echo substr($value['short_description'],0,70);?></p>
                  <a href="<?php echo base_url()?>home/mainblogPage/<?php echo $value['slug'];?>" class="color-red">Read more</a>
                </div>    
        </div>  
    <?php } ?>
</div>
<div class="-cta-btn mt70">
<div class="free-cta-title v-center wow zoomInDown" data-wow-delay=".9s">
    <a href="<?php echo base_url()?>home/blogs" class="btn-main bg-btn5 lnk mt40 mb-4 v-center">More Blogs<i class="fas fa-chevron-right fa-icon"></i><span class="circle"></span></a>
</div>
</div>

</div>
</section>
<?php } ?>

