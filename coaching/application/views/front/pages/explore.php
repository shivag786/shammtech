<!-- start hero -->
<!-- <section class="hero-section hero-bg-bg1 bg-gradient dark-bg1" id="home"> -->
    <section class="bg-gradient pb-4">
        <div class="container py-5">
            <div class="row d-flex justify-content-center">
                <!-- <input type="" name=""> -->
            </div>
            <div class="row rounded">
                <div class="col-lg-10 ">
                    <?php $course=$this->db->query('select * from class')->result_array(); ?>
                    <?php if (count($course)>0) {
                        foreach ($course as $key => $value) {
                    ?>
                    <?php
                        $subcourse=$this->db->query('select * from  subject where class='.$value['Id'])->result_array();
                        if (count($subcourse)>0){ 
                    ?>        
                    <div class="row  m-3 ">
                        <?php echo $value['className'];?>
                    </div>
                    <div class="row ">
                        <?php foreach ($subcourse as $key => $subject) {?>
                            <div class="col-md-3 mt-2">
                                <a href="<?php echo base_url(); ?>view-course/<?php echo $subject['slug']; ?>">
                                <div class="card rounded shadow p-1">
                                <div class="card-body p-2">
                                    <img src="<?php echo base_url()?>assets/checklist.png" style="width:25%;">
                                </div>   
                                <h6 class="pl-2">
                                    <?php echo $subject['subjectName'];?>
                                </h6>
                                </a>                                        
                                </div>
                            </div>
                        <?php } ?>
                    </div>
                    <?php  }} } ?>
                </div>
                <!-- new column  -->
                <div class="col-lg-2">

                </div>
                <!-- end of coloumn -->
            </div>
        </div>
</section>
