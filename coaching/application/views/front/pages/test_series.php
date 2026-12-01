<!-- start hero -->
<?php $slug = $this->uri->segment(2);  ?>
<section class="hero-section hero-bg-bg1 bg-gradient dark-bg1" id="home">
    <div class="text-block">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-6">
                    <div class="common-heading ptag">
                        <!-- <span>See the exams</span> -->
                        <h2><?php echo $detail[0]['subjectName']; ?></h2>
                        <!-- <?php echo $course['']; ?>  -->
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-lg-6 v-center">
                    <div class="header-heading">
                        <h3 class="wow fadeInUp text-left" data-wow-delay=".2s">
                                Crack  <?php  echo $detail[0]['subjectName']; ?> 
                                Exams<br>With Hd Exams 
                        </h3>
                        <p class="wow fadeInUp text-left" data-wow-delay=".4s">
                            Over <label class="green">30,000</label> learners trust us for online and offline coaching.
                        </p>
                       <!-- //<a href="#contact" class="btn-main bg-btn lnk wow fadeInUp" data-wow-delay=".6s">Get Started For Free <i class="fas fa-chevron-right fa-icon"></i><span class="circle"></span></a> -->
                    </div>
                </div>
                <div class="col-lg-6 v-center">
                   <div class="row justify-content-center">
               <div class="col-lg-6 col-sm-6 mt30  wow fadeIn" data-wow-delay=".2s">
                  <div class="s-block wide-sblock">
                     <div class="s-card-icon"><img src="images/icons/research.svg" alt="service" class="img-fluid"></div>
                     <div class="s-block-content">
                        <h4>
                            Best learning experience
                        </h4>
                        <p>
                        
                        </p>
                     </div>
                  </div>
               </div>
               <div class="col-lg-6 col-sm-6 mt30 wow fadeIn" data-wow-delay=".5s">
                  <div class="s-block wide-sblock">
                     <div class="s-card-icon"><img src="images/icons/monitor.svg" alt="service" class="img-fluid"></div>
                     <div class="s-block-content">
                        <h4>
                            Full syllabus coverage
                        </h4>
                        <p>

                        </p>
                     </div>
                  </div>
               </div>
               <div class="col-lg-6 col-sm-6 mt30 wow fadeIn" data-wow-delay=".8s">
                  <div class="s-block wide-sblock">
                     <div class="s-card-icon"><img src="images/icons/worker.svg" alt="service" class="img-fluid"></div>
                     <div class="s-block-content">
                        <h4>
                            India's top educators
                        </h4>
                        <p></p>
                     </div>
                  </div>
               </div>
               <div class="col-lg-6 col-sm-6 mt30 wow fadeIn" data-wow-delay="1.1s">
                  <div class="s-block wide-sblock">
                     <div class="s-card-icon"><img src="images/icons/explore-pass__illust.svg" alt="service" class="img-fluid"></div>
                     <div class="s-block-content">
                        <h4>Multilingual Languages</h4>
                        <p>
                            
                        </p>
                     </div>
                  </div>
               </div>
                  <!-- four box end -->
               </div>
            </div>
        </div>
    </div>
</section>
<section class="hero-section hero-bg-bg bg-gradient1 dark-bg1" id="services">
    <div class="container">
        <div class=" row d-flex justify-content-center">
          <h3 ><?php echo $detail[0]['subjectName']; ?> Exams</h3>
         </div> 
        <div class="row upset link-hover shape-num ">
            <?php 
            $examTbl= $this->db->query('select * from exam_tbl where subcategory="'.$detail[0]['Id'].'"and status="active" limit 4 ')->result_array();
            ?>
            <?php if (count($examTbl)>0) {
                foreach ($examTbl as $key => $value) { ?>
            <div class="col-lg-3 col-sm-3 mt30 shape-loc wow fadeInUp" data-wow-delay="0.2s" >
                <div class="card" style="width:18rem; height:25rem;">
                <?php  if($value['examImage']!= null){ ?>
                    <img class="card-img-top img-fluid thumb-img" style="height:10rem;"
                    src="<?php echo base_url(); ?><?php echo $value['examImage']; ?>" alt="Card image cap">
                    <?php }else{ ?>
                    <img class="card-img-top" style="height:10rem;" src="<?php echo base_url(); ?>upload/about/1.png" alt="">
                    <?php } ?>
                <div class="card-body">
                    <h5 class="card-title" style="height:2rem;">
                        <?php echo $value['ex_title']?>
                    </h5>
                    <p class="card-text text-justify" style="height:5rem;">
                        <?php echo substr($value['ex_description'],0,100) ?> .
                    </p>
                    <a href="<?php echo base_url()?>home/view_exam_detail/<?php echo $value['slug'];?>"style="height:; color:#ff1f8e;" class=" mt-5">
                        Exam Details <i class="fas fa-chevron-right fa-icon"></i>
                    </a>
                </div>
        </div>
    </div>


            <?php } }else{?>
                <label class="h2" style="color: black;"><b>No Exam Found</b></label>
            <?php } ?>
        </div>
    </div>
    <div class="-cta-btn mt70">
        <div class="free-cta-title v-center wow zoomInDown" data-wow-delay=".9s">
            <a href="<?php echo base_url()?>home/series_wise_exam/<?php echo $detail[0]['slug']?>" class="btn-main bg-btn2 lnk">Explore All Exams<i class="fas fa-chevron-right fa-icon"></i><span class="circle"></span></a>
        </div>
    </div>
</section>
