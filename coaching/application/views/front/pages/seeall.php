<style>
	.padding150{
		padding-top: 100px!important;
	}
</style>
<section class=" bg-gradient dark-bg1" id="home">
			<div class="container-fluid p-5">
				<div class="row d-flex align-items-center justify-content-center pt-4 padding150">
					<h3 class="v-center">DEMO VIDEO SECTION</h3>
				</div>
				<div class="row mb-3">
					<?php $demoCoursevideo=$this->db->query('select * from subject where demoVideo <>"null" and demovideo <>" " and status="active"')->result_array(); ?>
             		<?php   if(count($demoCoursevideo)>0) { ?> 
             	  	<?php 
                    foreach ($demoCoursevideo as $key => $courseDemo) { 
                    $course=$this->db->query('select * from class where Id='.$courseDemo['class'])->result_array(); 
                        if($courseDemo['demoVideo'] != NULL || $courseDemo['demoVideo'] != '')
                        {
                            $split = explode('/watch?v=',$courseDemo['demoVideo']);
                            if(count($split) >= 1)
                            {
                                $finalLink = $split[0].'/embed/'.$split[1];
                            }else{
                                $finalLink = $courseDemo['demoVideo'];
                            }
                        }else{
                            $finalLink = '';
                        }
                ?>
                <?php $bookdetails=$this->db->query('select * from books where subject='.$courseDemo['Id'])->result_array();  ?>
                <?php 
                        if($finalLink != ''){
                        ?>
                        
                 <div class="col-lg-3 p-2   mt-3">
                  
						<div class="card shadow" style="width:; height: 25rem;">
						<div class="embed-responsive embed-responsive-16by9">
                            <iframe class="embed-responsive-item" src="<?php echo $finalLink; ?>" allowfullscreen></iframe>
                        </div>      
                        </iframe>
                        
                        	<div class="card-body">
                            	<h6 class="card-title d-flex align-items-left" style="height:30%;">
                            		   <?php echo $course[0]['className']; ?> | <?php echo $courseDemo['subjectName'] ?>
                            
                            	</h6>
                            	<p class="card-text d-flex align-items-left" style="height: 30%;">
                                	          <?php echo substr($courseDemo['description'],0,70) ;?>
                          
                            	</p>
                            	<div class="mt-2">
                                	<a href="<?php echo base_url()?>home/view_course/<?php echo $courseDemo['slug']?>" class="btn btn-primary mb-2">
                                		View More
                                	</a>
                            	</div>
                        	</div>
                    	</div>
                    </div>
                    <?php } } ?>
					</div>
					 <?php   } ?>

					<!-- end of code -->
				</div>
			</div>
		</div>
</section>  
<!--End Hero-->

