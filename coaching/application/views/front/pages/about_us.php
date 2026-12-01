<!--Breadcrumb Area-->
  <section class="breadcrumb-area banner-1" data-background="images/banner/9.jpg">
    <div class="text-block">
      <div class="container">
        <div class="row">
          <div class="col-lg-12 v-center">
            <div class="bread-inner">
              <div class="bread-menu">
                <ul>
                  <!-- <li><a href="index.html">Home</a></li> -->
                  <!-- <li><a href="#">About Us</a></li> -->
                </ul>
              </div>
              <div class="bread-title">
                <h2>About Us</h2>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>
  <!--End Breadcrumb Area-->
  <!--Start About-->
  <?php $about=$this->db->query('select * from about')->result_array(); ?>
  <section class="about-agency pad-tb block-1">
    <div class="container">
      <div class="row">
        <div class="col-lg-4 ">
          <div class="about-image">
            <?php if ($about[0]['image']!='') { ?>
              <img src="<?php echo base_url();?><?php echo $about[0]['image'];?>" alt="" class="img-fluid"/>
            <?php }else{ ?>
              <img src="<?php echo base_url();?>upload/logo/1.png" alt="about us" class="img-fluid" style="height:150px" />
            <?php } ?>
            <!-- <img src="<?php echo base_url();?>upload/logo/1.png" alt="about us" class="img-fluid"/> -->
          </div>
        </div>
        <div class="col-lg-8">
          <div class="common-heading text-l ">
            <span>About Us</span>
            <h2>About <?php echo $about[0]['heading'];?></h2>
            <p> <?php echo $about[0]['paragraph'];?>.</p>
          </div>
          <!-- <div class="row in-stats small about-statistics">
            <div class="col-lg-4 col-sm-4">
              <div class="statistics">
                <div class="statnumb counter-number">
                  <span class="counter">450</span>
                  <p>Happy Clients</p>
                </div>
              </div>
            </div>
            <div class="col-lg-4 col-sm-4">
              <div class="statistics">
                <div class="statnumb">
                  <span class="counter">95</span><span>k</span>
                  <p>Hours Worked</p>
                </div>
              </div>
            </div>
            <div class="col-lg-4 col-sm-4">
              <div class="statistics mb0">
                <div class="statnumb counter-number">
                  <span class="counter">850</span>
                  <p>Projects Done</p>
                </div>
              </div>
            </div>
          </div> -->
        </div>
      </div>
    </div>
  </section>
  
  
  <!-- START SECTION -->
<section class="about-dg-2  pt120 pb-4 bg-flat1 m-t-c">
         <div class="container">
            <div class="row">
               <div class="col-lg-6">
                  <div class="common-heading-2 text-l">
                     <!-- <span class="text-effect-1">Enroll in Test Series for 370+ exams with</span> -->
                     <h2 class="mb20"><?php echo $getheading[0]['heading2']; ?></h2>
                     <p><?php echo $getheading[0]['paragraph2']; ?>.</p>
                     <!-- <a href="#" class="btn-main bg-btn5 lnk mt40">Explore Pass<i class="fas fa-chevron-right fa-icon"></i><span class="circle"></span></a> -->
                  </div>
               </div>
               <div class="col-lg-6 v-center">
                  <div class="img-block mt0 m-mb30">
                     <!-- <img src="images/icons/explore-pass__illust.svg" alt="about" class="img-fluid upset"/> -->
                     <?php if ($getheading[0]['image2']=='') {
    ?>
    <img src="<?php echo base_url()?>assets/img/logo-1.jpg" alt="web development" class="img-fluid" width="100%" />
<?php }else{ ?>
               <img src="<?php echo base_url()?><?php echo $getheading[0]['image2']; ?>" alt="about" class="img-fluid upset" width="100%"/>
  <?php } ?>

          
                     <!-- <div class="shape-dg-1 dg-hero-shp1"><img src="images/icons/explore-pass__illust.svg" alt="shape" class="img-fluid"></div> -->
                  </div>
               </div>
               
            </div>
         </div>
</section>
<!-- END SECTION -->


<section class="  work-category pad-tb">
    <div class="container">
        <div class="row">
            <div class="col-lg-4 v-center">
                  <div class="common-heading text-l">
                     <!-- <span>Industries we work for</span> -->
                     <div>
                         <!-- <img src="<?php echo base_url()?>assets/boy2.png" style="height:18rem;"> -->
                         <img src="<?php echo base_url()?><?php echo $getheading[0]['image3'];  ?>" style="height:auto;width:100%;">

                     </div>
                     <h2><?php echo $getheading[0]['heading3'];?></h2>
                     <p><?php echo $getheading[0]['paragraph3'];?>.</p>
                  </div>
               </div>
               <div class="col-lg-8">
                    <?php $getsub= $this->db->query('select * from class limit 12')->result_array();
                        if (count($getsub)>0){
                            $count_color=1;
                        foreach ($getsub as $key => $value) {  ?>
                        <a href="<?php echo base_url()?>home/view_course_detail/<?php echo $value['slug'] ?>">
                        <div class="work-card-set shadow">
                            <div class="icon-set wow fadeIn" data-wow-delay=".2s" style="visibility: visible; animation-delay: 0.2s; animation-name: fadeIn;">
                                <div class="work-card cd<?php echo $count_color; ?> align-items-center">
                                    <i class="fas fa-laptop-code fa-2x " aria-hidden="true"></i>
                                    <h6 style="font-family:sans-serif; font-size:17px;" class=" mt-3">
                                    <?php echo $value['className'] ?></h6>
                                </div>
                            </div>
                        </div>
                        </a>
                        <?php $count_color++; } ?>
                        <?php } ?>
                    </div>
                 </div>
            </div>
         </div>
</section>

<!-- quick quiz section  -->
<section class="work-category pad-tb">
    <div class="container-fluid">
        <div class="row rounded ">
            <div class="col-md-5 m-1">
                 <!-- <img src="<?php echo base_url()?>assets/quiz.png" style="height: 15rem;"> -->
                 <img src="<?php echo base_url()?><?php echo $getheading[0]['image4'];?>" style="height:auto; width:100%;">

            </div>
            <div class="col-md-6 mt-5 v-center">
                <h1><?php echo $getheading[0]['heading4'];?></h1>
                <p><?php echo $getheading[0]['paragraph4'];?>.</p>

                
            </div>
            <!-- col end -->
        </div>
    </div>
    
</section>
