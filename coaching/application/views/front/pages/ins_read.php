<section class="breadcrumb-area banner-1" data-background="images/banner/9.jpg">
    <div class="text-block">
      <div class="container">
        <div class="row">
          <div class="col-lg-12 v-center mt-3">
            <div class="bread-inner">
              <div class="bread-menu">
                <ul>
                  <li><a href="<?php echo base_url(); ?>">Home</a></li>
                  <li><a href="#">Scholarship Test Exam Instructions</a></li>
                </ul>
              </div>
              <div class="bread-title">
                <h2>Scholarship Test Exam Instructions</h2>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
</section>
<div class="container-fluid sign_in_up_bg pb-5">
    <div class="row" style="justify-content:center;align-items:center;">
        <div class="col-lg-11 col-sm-12 col-md-11 " style=" margin-top: 2rem!important;">
            <div>
                <?php
                    $schid=$this->uri->segment(3);
                    $roll_no=$this->uri->segment(4);
                    $sch_test_name= $this->db->query("select * from scholarship_tests where status =1 and scholar_id='$schid' ")->result_array();
                ?>
                <?=$sch_test_name[0]['instructions']??'No instruction'?>
            </div>
            <div style="margin-top:20px;">
                <h6>Per Question Mark:- <b><?= $sch_test_name[0]['question_mark']; ?></b></h6>
                <h6>Total Questions:- <b><?= $sch_test_name[0]['no_ques']; ?></b></h6>
                <h6>Negative Mark:- <b><?= $sch_test_name[0]['negative_mark']; ?></b></h6>
            </div>
            <div style="margin-top:20px;">
                    <a href="<?=current_url()?>" style="background: aquamarine;padding: 10px;border-radius: 5px;text-decoration: none;"> Start Exam</a>
                    <a href="<?=base_url()?>apply/scholarship-test-apply-list" style="background: black;padding: 10px;border-radius: 5px;text-decoration: none;color:white;"> Back</a>
            </div>
        </div>
    </div>
</div>
      