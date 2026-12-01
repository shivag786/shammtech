<?php
$idd=$this->uri->segment(3);
?>
<!-- <?php echo $getCat;?> -->
<?php 
$getCat=$this->db->query('select * from class where slug="'.$idd.'"')->result_array(); 
?>
<section class="work-category pad-tb">
    <div class="container">
        <div class="row p-5">

        </div>
        <div class="row ">
            <?php 
                $courselist =$this->db->query('select * from subject where class="'.$getCat[0]['Id'].'"and status="active"')->result_array();
                if (count($courselist)>0) {
                    foreach ($courselist as $key => $value) {
            ?>
            <div class="col-lg-4 mt-5">
                  <div class="card shadow" style="width:; height:;">
                    <?php if ( $value['image']==''|| $value['image']== null ) { ?>
                        <img class="card-img-top p-1 rounded shadow-light-lg" src="<?php echo base_url()?>assets/img/about-2.jpg" alt="Card image cap"
                        style="width:100%;height:30%;">
                    <?php }else{ ?>
                        <img class="card-img-top p-1 rounded shadow-light-lg img-thumbnail" src="<?php echo base_url()?><?php echo $value['image']; ?>" alt="Card image cap"
                        style="width:100%;height:15rem;">
                    <?php } ?>
                        <div class="card-body">
                            <!-- for heading popular courses -->
                            <h5 class="card-title d-flex align-items-left" style="height:30%;">
                                <?php echo $getCat[0]['className']; ?> | <?php echo $value['subjectName']; ?>
                            </h5>
                            <!-- <span>5.45 (5.8k+ reviews)</span> -->
                            <p class="card-text d-flex align-items-left mt-4" style="height:10%;">
                                <?php echo substr(strip_tags($value['description']),0,50) .'...' ?>
                            </p>

                            <div class="row">
                                <!-- <div class="c">
                                        </div> -->
                                        <div class="col-md-6"> 
                                        <?php $content=$this->db->query('select * from content')->result_array(); ?>
                                        <a href="<?php echo base_url()?>home/view_course/<?php echo $value['slug']?>" class="btn btn-primary mt-2 shadow">view More</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                    <?php } ?>
            <?php } ?>
            </div>
         </div>
</section>
