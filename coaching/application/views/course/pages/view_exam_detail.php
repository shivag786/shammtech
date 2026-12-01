<section class="breadcrumb-area banner-1" data-background="images/banner/9.jpg">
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

<div class="container my-5">
    <div class="row">
        <div class="col-lg-6 col-sm-12 col-md-6">
            <img src="<?php echo base_url(); ?><?php echo $exams[0]['examImage']; ?>" style="width:100%;">
        </div>
        <div class="col-lg-6 col-sm-12 col-md-6">
            <h4><?php echo $exams[0]['ex_title']; ?></h4>
            <hr>
            <p><b>Duration: </b><?php echo $exams[0]['ex_time_limit'].' Minutes'; ?></p>
            <hr>
            <p><?php echo $exams[0]['ex_description']; ?></p>
            <hr>
            <p><b>Price: </b><?php echo ($exams[0]['examPrice'] == 0 ? 'Free' : 'Rs.'.$exams[0]['examPrice']); ?></p>
            <hr>
            <?php 
                $getTotalQuestions = $this->db->query('select * from exam_question_tbl where exam_id='.$exams[0]['ex_id'])->result_array();
            ?>
            <p><b>Total Questions: </b><?php echo count($getTotalQuestions); ?></p>
            <hr>
            <p class="text-center"><a class="btn-outline" href="<?php echo base_url(); ?>home/enroll/<?php echo $exams[0]['ex_id']; ?>">Start Exam</a></p>
        </div>
    </div>
</div>