<style>
marquee a:visited {
  color: yellow;
}
.fcrse_2 {
    background: #fff;
    width: 135px;
    height:95px;
    float: left;
    padding: 9px;
    border-radius: 3px;
    border: 1px solid #efefef;
    transition: all .2s ease-in-out;
    cursor: pointer;
}
.rh1
{
    background: #70ffcb;
    padding: 10px !important;
    font-weight: 600;
}
p.p1 {
    margin: 0px;
    margin-bottom: 3px;
    color: #f80808bf;
}
</style>
<div class="wrapper">
    <div class="sa4d25">
        <div class="container-fluid">
            
            <div class="row mb-3 p-1 rounded rh1">
                <p class="ml-2"><a href="<?=base_url(); ?>home/my_activity">My Activities </a></p>
                
                
            </div>
            
            <div class="row">
                  <?php
                        if($std_info_sess[0]['institute_approved']==1)
                        {
                            ?>
                                <div class="col-md-2 col-6 text-center">
                                    <div class="right_side">
                                        <a href="<?=base_url(); ?>home/student_assignments">
                                            <div class="fcrse_2 mb-30">
                                                <img src="<?php echo base_url(); ?>assets/images/fdr.png" alt="">
                                                <p class="mt-2">My Assignment</p>
                                            </div>
                                        </a>
                                    </div>
                                </div>
                                <div class="col-md-2 col-6 text-center">
                                    <div class="right_side">
                                        <a href="<?=base_url(); ?>home/student_attendance">
                                            <div class="fcrse_2 mb-30">
                                                <img src="<?php echo base_url(); ?>assets/images/fdr.png" alt="">
                                                <p class="mt-2">My Attendance</p>
                                            </div>
                                        </a>
                                    </div>
                                </div>
                                <div class="col-md-2 col-6 text-center">
                                    <div class="right_side">
                                        <a href="<?=base_url(); ?>home/student_offline_exam_result">
                                            <div class="fcrse_2 mb-30">
                                                <img src="<?php echo base_url(); ?>assets/images/fdr.png" alt="">
                                                <p class="mt-2">My Result</p>
                                            </div>
                                        </a>
                                    </div>
                                </div>
                                <div class="col-md-2 col-6 text-center">
                                    <div class="right_side">
                                        <a href="<?=base_url(); ?>home/student_dpp_list">
                                            <div class="fcrse_2 mb-30">
                                                <img src="<?php echo base_url(); ?>assets/images/fdr.png" alt="">
                                                <p class="mt-2">My DPP</p>
                                            </div>
                                        </a>
                                    </div>
                                </div>
                                <div class="col-md-2 col-6 text-center">
                                    <div class="right_side">
                                        <a href="<?=base_url(); ?>home/student_dpp_exam_list">
                                            <div class="fcrse_2 mb-30">
                                                <img src="<?php echo base_url(); ?>assets/images/fdr.png" alt="">
                                                <p class="mt-2"> DPP Exam</p>
                                            </div>
                                        </a>
                                    </div>
                                </div>
                                <div class="col-md-2 col-6 text-center">
                                    <div class="right_side">
                                        <a href="<?=base_url(); ?>home/student_live_class_list">
                                            <div class="fcrse_2 mb-30">
                                                <img src="<?php echo base_url(); ?>assets/images/fdr.png" alt="">
                                                <p class="mt-2"> Live Classes</p>
                                            </div>
                                        </a>
                                    </div>
                                </div>
                            <?php
                        } else{  ?>
                             <div class="col-md-10 col-12 text-center">
                                    <div class="text-center">
                                        
                                            
                                        <!--<img src="<?php echo base_url(); ?>assets/images/fdr.png" alt="">-->
                                        <p class="mt-2">Sorry No More Activity There</p>
                                           
                                        
                                    </div>
                                </div>
                            
                            <?php
                            
                        }
                        
                    ?>
                    
                </div>
        </div>
    </div>
</div>
   <script>localStorage.setItem('username', 'JohnDoe');</script>