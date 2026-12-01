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
                <p class="ml-2"><a href="<?=base_url(); ?>home/student_documents">My Documents </a></p>
                
                
            </div>
              <?php
                if($std_info[0]['doc_img']=='')
                {
                    ?>
                    <p class="p1">You are not upload photos . Please Upload Latest Photos.</p>
                    <?php
                }
                if($std_info[0]['doc_sign']=='')
                {
                    ?>
                    <p class="p1">You are not upload sign . Please Upload Latest Sign.</p>
                    <?php
                }
                if($std_info[0]['high_school_img']=='')
                {
                    ?>
                    <p class="p1">You are not upload Hight School Document . Please Upload  High School Document.</p>
                    <?php
                }
                if($std_info[0]['inter_img']=='')
                {
                    ?>
                    <p class="p1">You are not upload Intermediate Document . Please Upload  Intermediate Document.</p>
                    <?php
                }
               ?>
            <div class="row">
                    <div class="col-md-2 col-5 text-center">
                        <div class="right_side">
                            <a href="<?=base_url(); ?>home/my_photos_sign">
                                <div class="fcrse_2 mb-30">
                                    <img src="<?php echo base_url(); ?>assets/images/fdr.png" alt="">
                                    <p class="mt-2">My Photos & Sign</p>
                                </div>
                            </a>
                            
                        </div>
                    </div>
                    <div class="col-md-2 col-5 text-center">
                        <div class="right_side">
                            <a href="<?=base_url(); ?>home/high_school">
                                <div class="fcrse_2 mb-30">
                                    <img src="<?php echo base_url(); ?>assets/images/fdr.png" alt="">
                                    <p class="mt-2">High School</p>
                                </div>
                            </a>
                        </div>
                    </div>
                    <div class="col-md-2 col-5 text-center">
                        <div class="right_side">
                            <a href="<?=base_url(); ?>home/inter">
                                <div class="fcrse_2 mb-30">
                                    <img src="<?php echo base_url(); ?>assets/images/fdr.png" alt="">
                                    <p class="mt-2">Intermediate</p>
                                </div>
                            </a>
                        </div>
                    </div>
                    <?php
                        if($std_info_sess[0]['institute_approved']==1)
                        {
                            ?>
                                <!--<div class="col-md-2 col-5 text-center">-->
                                <!--    <div class="right_side">-->
                                <!--        <a href="<?=base_url(); ?>home/student_assignments">-->
                                <!--            <div class="fcrse_2 mb-30">-->
                                <!--                <img src="<?php echo base_url(); ?>assets/images/fdr.png" alt="">-->
                                <!--                <p class="mt-2">Assignment</p>-->
                                <!--            </div>-->
                                <!--        </a>-->
                                <!--    </div>-->
                                <!--</div>-->
                                <!--<div class="col-md-2 col-5 text-center">-->
                                <!--    <div class="right_side">-->
                                <!--        <a href="<?=base_url(); ?>home/">-->
                                <!--            <div class="fcrse_2 mb-30">-->
                                <!--                <img src="<?php echo base_url(); ?>assets/images/fdr.png" alt="">-->
                                <!--                <p class="mt-2">Fee/Payment</p>-->
                                <!--            </div>-->
                                <!--        </a>-->
                                <!--    </div>-->
                                <!--</div>-->
                                <!--<div class="col-md-2 col-5 text-center">-->
                                <!--    <div class="right_side">-->
                                <!--        <a href="<?=base_url(); ?>home/">-->
                                <!--            <div class="fcrse_2 mb-30">-->
                                <!--                <img src="<?php echo base_url(); ?>assets/images/fdr.png" alt="">-->
                                <!--                <p class="mt-2">Batch</p>-->
                                <!--            </div>-->
                                <!--        </a>-->
                                <!--    </div>-->
                                <!--</div>-->
                            <?php
                        }
                        
                    ?>
                    
                </div>
        </div>
    </div>
</div>
   