<section class="work-category pad-tb" id="services">
<div class="container">
   <div class=" row  mt-5  shape-num justify-content-center">
        <h2 style="word-spacing:4px;">
            Videos
        </h2>
    </div>
    <div class=" row">
       
    <?php
        if (count($video)>0) {
         foreach ($video as $key => $value) {
            $split = explode('/watch?v=',$value['link']);
                        if(count($split) >= 1)
                        {
                            $finalLink = $split[0].'/embed/'.$split[1];
                        }else{
                            $finalLink = $value['link'];
                        }
          
      ?>
        <div class="col-md-4 col-lg-4 col-sm-4 ">
            <div class="card " style="width: ; border-radius:1rem!important;">
                <div class="embed-responsive embed-responsive-16by9">
                    <iframe class="embed-responsive-item" src="<?php echo $finalLink; ?>" allowfullscreen></iframe>
                </div>
            </div>
        </div>
        <?php }}  ?>
    </div>  
    <div class="row  shape-num justify-content-center">
        <a href="<?php echo base_url()?>home" class="btn-main bg-btn5 lnk mt40 mb-4 v-center">Go to Home Page<i class="fas fa-chevron-right fa-icon"></i><span class="circle"></span></a>
                
    </div>   
</div>
</div>
</div>
</section>

<script src="//cdn.jsdelivr.net/npm/sweetalert2@11"></script>
