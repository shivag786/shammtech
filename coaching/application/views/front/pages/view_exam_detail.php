<style type="text/css">
    p{
        font-size:14px;
    }
</style>
<section class="breadcrumb-area" data-background="images/banner/9.jpg">
    <div class="text-block">
      <div class="container">
        <div class="row">
          <div class="col-lg-12 v-center">
            <div class="bread-inner">
            <div class="bread-title">
                <h2><?php echo $exams[0]['ex_title']; ?> Exam</h2>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
</section>

<div class="container-fluid my-5">
    <div class="row"style="margin-right: 0px!important;">
        <!-- image col of exam  -->
        <div class="col-lg-4 col-sm-12 col-md-4">
            <img src="<?php echo base_url(); ?><?php echo $exams[0]['examImage']; ?>" style="width:100%;">
        </div>
        <div class="col-lg-8 col-sm-12 col-md-6">
            <div class="row mb-3">
            <h3><?php echo $exams[0]['ex_title']; ?></h3>
            </div>
            <div class="row">
                <div clas="col-lg-4">
                <p class="ml-1"><b>Duration: </b><?php echo $exams[0]['ex_time_limit'].' Minutes'; ?></p>
                <hr>
                </div>
                <div class="col-md-3">
                 <p><b>Price: </b><?php echo ($exams[0]['examPrice'] == 0 ? 'Free' : 'Rs.'.$exams[0]['examPrice']); ?></p>
                 <hr>   
                </div>
                <div class="col-md-3">
                     <?php 
                $getTotalQuestions = $this->db->query('select * from exam_question_tbl where exam_id='.$exams[0]['ex_id'])->result_array();
                $getImageTotalQuestions = $this->db->query('select * from image_question_tbl where exam_id='.$exams[0]['ex_id'])->result_array();
                
                ?>
                <p><b>Total Questions: </b><?php echo$totalQuestion = count($getTotalQuestions)+count($getImageTotalQuestions); ?></p>
                <hr>
                </div>
                <div class="col-md-12">
                     <p style="text-align:justify;"><?php echo $exams[0]['ex_description']; ?></p>
                </div>
            </div>
             <div class="row mt-3"> 
                <p class="text-center">
                    <?php
                    $examQuestions=$this->db->query('select * from exam_question_tbl where exam_id ='.$exams[0]['ex_id'])->result_array();
                    
                    $examImageQuestions=$this->db->query('select * from image_question_tbl where exam_id ='.$exams[0]['ex_id'])->result_array();
                    if(count($examImageQuestions)> 0 || count($examQuestions)> 0){ ?>
                        <!-- Image Questions -->
                        <a class="btn-main bg-btn2 lnk wow fadeInUp" href="<?php echo base_url(); ?>exam/<?php echo $exams[0]['ex_id']; ?>">Start Exam<span class="circle"></span></a>
                    <?php }else{?>
                        <b><h4> No Exam paper Found</h4></b>
                    <?php } ?>
                    
                </p>
            </div>
        </div>

    </div>
   <!-- end of section  -->
</div>