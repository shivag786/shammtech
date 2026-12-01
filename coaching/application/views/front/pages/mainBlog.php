<!--Breadcrumb Area-->
  <section class="breadcrumb-area banner-1" data-background="images/banner/9.jpg">
    <div class="text-block">
      <div class="container">
        <div class="row">
          <div class="col-lg-12 v-center">
            <div class="bread-inner">
              <div class="bread-menu mt-4">
                <ul>
                  <li><a href="<?php echo base_url()?>">Home</a></li>
                  <li><a href="javascript:void(0)">Blogs</a></li>
                </ul>
              </div>
              <div class="bread-title">
                <h2><?php echo $blog[0]['name'];?></h2>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>
  <!--End Breadcrumb Area-->
  <!--Start About-->
  <section class="about-agency pad-tb block-1">
    <div class="container  rounded">
      <div class="row">
        <div class="col-lg-8  p-1 ">
          <h3>Introduction <?php echo $blog[0]['name']?></h3>
          <br>
          <p><?php echo $blog[0]['paragraph']?></p>
        </div>
        <div class="col-lg-4">
          <div> 
              <img src="<?php echo $blog[0]['image'];?>" width="100%" class="p-1">
            </div>
            
          <!-- <div class="common-heading text-l bg-gray  rounded">
            <span>Advertisment</span>
          </div> -->
        </div>
      </div>
    </div>
  </section>
  <script src="https://cdn.jsdelivr.net/npm/swiper@8/swiper-bundle.min.js"></script>

  
  <!-- some changes  -->

  <section class="about-agency pad-tb block-1">
    <div class="container">
    <div class="row upset link-hover shape-num justify-content-center">
         <h3 style="word-spacing:4px;">
        Blogs
        </h3>
       
    </div>
    <div class="row upset link-hover shape-num justify-content-center slider">
        
        <?php
        $getcoure = $this->db->query('select * from blog where status ="active"')->result_array();
        if(count($getcoure) > 0){ 
        ?>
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
                  <div>
                    <p class="height1 "><?php echo substr($value['short_description'],0,70);?></p>
                  </div>
                  <a href="javascript:void(0)" class="color-red">Read more</a>
                </div>
                
        </div>  
    <?php } ?>


</div>
<?php } ?>
</div>

  </section>
<script >
    
$('.slider').slick({
  centerMode: true,
  centerPadding: '10px',
  slidesToShow: 3,
  responsive:[
    {
      breakpoint: 768,
      settings: {
        arrows: true,
        centerMode: true,
        centerPadding: '40px',
        slidesToShow: 3
      }
    },
    {
      breakpoint: 480,
      settings: {
        arrows: false,
        centerMode: true,
        centerPadding: '10px',
        slidesToShow: 1
      }
    }
  ]
});
</script>
