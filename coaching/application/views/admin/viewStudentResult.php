<?php 
    $getQuestions = $this->db->query('select * from exam_question_tbl where exam_id='.$users[0]['exam_id'])->result_array(); 
    $getExamDetail = $this->db->query('select * from exam_tbl where ex_id='.$users[0]['exam_id'])->result_array();
    $percentage = $score/ $getExamDetail[0]['ex_questlimit_display'] * 100;
?>
<div class="container p-5">
    <div class="row">
        <div class="col-lg-12 col-sm-12 col-md-12">
            <div class="row">
                <div class="col-lg-6 col-sm-12 col-md-6 text-right">
                    <h3><?php echo $getExamDetail[0]['ex_title']; ?></h3>  
                </div>
                <div class="col-lg-6 col-sm-12 col-md-6 text-right">
                    <a href="<?php echo base_url(); ?>admin/viewResult/<?php echo $users[0]['exam_id']; ?>" class="btn btn-dark text-right">Back To Results</a>
                </div>
            </div>
            <hr>
            <div class="row">
                <div class="col-lg-6 col-sm-12 col-lg-6">
                    <p class="text-center"><b>Student Name: </b> <?php echo $users[0]['name']; ?></p>
                    <p class="text-center"><b>Mobile Number: </b> <?php echo $users[0]['mobno']; ?></p>  
                </div>
                <div class="col-lg-6 col-sm-12 col-lg-6">
                    <p class="text-center"><b>Student Score: </b> <?php echo $score; ?></p>
                    <p class="text-center"><b>Student Percentage: </b> <?php echo number_format($percentage,2); ?>%</p>  
                </div>
            </div>
        </div>
    </div>
    <div class="row">
        <div class="col-lg-12 col-sm-12 col-md-12">
            <h3 class="text-center">Questions</h3>
            <hr>
        </div>
    </div>
    <?php 
        if(count($getQuestions) > 0)
        {
            $i=0;
            foreach($getQuestions as $key=>$value)
            {
                $i++;
    ?>
    <div class="row mt-3">
        <div class="col-lg-12 col-sm-12 col-md-12 p-3" style="box-shadow:0px 2px 3px 0px grey;">
            <p><b>Q.<?= $i; ?></b> <?php echo $value['exam_question']; ?></p>  
            <div class="row">
                <div class="col-lg-3 col-sm-12 col-md-6">
                    <i class="fa fa-check"></i> <?php echo $value['exam_ch1']; ?>
                </div>
                <div class="col-lg-3 col-sm-12 col-md-6">
                    <i class="fa fa-check"></i> <?php echo $value['exam_ch2']; ?>
                </div>
            </div>
            <div class="row">
                <div class="col-lg-3 col-sm-12 col-md-6">
                    <i class="fa fa-check"></i> <?php echo $value['exam_ch3']; ?>
                </div>
                <div class="col-lg-3 col-sm-12 col-md-6">
                    <i class="fa fa-check"></i> <?php echo $value['exam_ch4']; ?>
                </div>
            </div>
            <hr>
            <div class="row">
                <div class="col-lg-6 col-sm-12 col-md-6">
                    <p><b>Correct Answer: </b> <?php echo $value['exam_answer']; ?></p>
                </div>
                <div class="col-lg-6 col-sm-12 col-md-6">
                    <p><b>Student Answer: </b> <?php echo $users[$key]['exans_answer']; ?></p>
                </div>
            </div>
        </div>
    </div>
    <?php } }else{ ?>
        <div class="row">
            <div class="col-lg-12 col-sm-12 col-md-12 text-center">
                <h4>No Questions Found</h4>
            </div>
        </div>
    <?php } ?>
    
</div>