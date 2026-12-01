
<!--Breadcrumb Area-->
<style>
    label{
        font-family:arial!important;
    }
    .form-check-input:checked[type=checkbox] {
    background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 20 20'%3e%3cpath fill='none' stroke='%23fff' stroke-linecap='round' stroke-linejoin='round' stroke-width='3' d='m6 10 3 3 6-6'/%3e%3c/svg%3e");
    }
    .form-check-input:checked {
    background-color: #0d6efd;
    border-color: #0d6efd;
    }
    .form-check-input[type=checkbox] {
        border-radius: 0.25em;
    }
    .form-check-label{
        font-family:cursive;
    }
    .form-check-input {
    width: 1em;
    height: 1em;
    margin-top: 0.25em;
    vertical-align: top;
    background-color: #fff;
    background-repeat: no-repeat;
    background-position: center;
    background-size: contain;
    border: 1px solid rgba(0,0,0,.25);
    -webkit-appearance: none;
    -moz-appearance: none;
    appearance: none;
    -webkit-print-color-adjust: exact;
    color-adjust: exact;
    print-color-adjust: exact;
    }
    .display{display: none;}
    /*@media only screen and (max-width: 768px) {
    .com-sm-4 {
        display: none;
    }
    }*/
  .position{

    position: fixed;
    top: 6rem;
    z-index:2;
  }
</style>
<?php $idd=$this->uri->segment(2);  ?>

  <section class="breadcrumb-area banner-1" data-background="images/banner/9.jpg">
    <div class="text-block">
      <div class="container">
        <div class="row">
            <div class="col-lg-12 v-center">
                <div class="bread-inner">
                    <div class="bread-title">
                        <h2>Start  <?php echo $exams[0]['ex_title']; ?> Exam</h2>
                    </div>
                </div>
            </div>
            <!-- <div class="col-lg-12 col-md-12 com-sm-12 display">
                <div class="card" style="width:;">
                <div class="card-body">
                <form name="cd" class="">
                <input type="hidden" name="" id="timeExamLimit" value="<?php echo $exams[0]['ex_time_limit']; ?>">
                <label>Remaining Time : </label><input style="border:none;background-color: transparent;color:blue;font-size: 25px;" name="disp" type="text" class="clock" id="txt" value="00:00" size="5" readonly="true"/><br>  
                </form> 
                <hr>
                </div>
                </div>
            </div> -->
         
        </div>
      </div>
    </div>
  </section>
  <!--End Breadcrumb Area-->

    <div class="container mt-2 mb-5">
        <main class="col ps-md-2 pt-2">
    </div>
<div class="container mt-5">
    <div class="row">
        <div class="col-lg-2 col-md-12 com-sm-12 shadow card position pt-2">
            <div class="">
                    <div class="">
                        <h5 class="display">Timer</h5>
                        <form name="cd" class="">
                        <input type="hidden" name="" id="timeExamLimit" value="<?php echo $exams[0]['ex_time_limit']; ?>">
                        <label>Remaining Time : </label>
                        <input style="border:none;background-color: transparent;color:blue;font-size: 25px;" name="disp" type="text" class="clock" id="txt" value="00:00" size="5" readonly="true"/>
                    <?php
                        $getTotalQuestion=$this->db->query('select * from exam_question_tbl where exam_id="'.$exams[0]['ex_id'].'"and course="'.$exams[0]['subcategory'].'"')->result_array();
                $getTotalImageQuestion=$this->db->query('select * from image_question_tbl where exam_id="'.$exams[0]['ex_id'].'"and course="'.$exams[0]['subcategory'].'"')->result_array();
                $getTotalQuestions=count($getTotalQuestion)+count($getTotalImageQuestion);
                ?>
            <label class="text-right text-dark display"> `
                <b>Total Questions </b>: <?php echo $getTotalQuestions; ?>
            </label>
            <br>  
        </form> 
        <hr>
        </div>
        </div>
        </div>
    <!-- timer section end-->
    
    </div>
    <div class="row p-1 mb-5 "style="margin-top:30px;">
        <div class="col-md-8 p-2">
            <div class="row">
                <div class="col-lg-12 shadow " style="position:relative; width:100%!important;">
                    <div class="row">
                        <form method="post" id="submitAnswerFrm">
                            <input type="hidden" name="exam_id" id="exam_id" value="<?php echo $exams[0]['ex_id']; ?>">
                            <input type="hidden" name="examAction" id="examAction" >
                            <!-- For Section of Marks management -->
                            <?php
                                $getDatasubject= $this->db->query('select * from marks_management where examId="'.$idd.'"')->result_array();  
                                $a = 0;
                                if(count($getDatasubject)>0){
                                foreach ($getDatasubject as $key => $sectionData) {
                            ?>
                            <?php $getSubject=$this->db->query('select * from image_question_tbl    where subject ="'.$sectionData['subjectName'].'" and  section="'.$sectionData['section'].'"and exam_id='.$idd)->result_array();?>
                            <?php  
                                if(count($getSubject)> 0) {
                                $i = 0;
                            ?>
                            <b class="h2 pt-4 pl-4"style="color:black;">
                                <?php echo $sectionData['subjectName'];?>
                                || Section <?php echo  $sectionData['section'];?>
                            </b>
                            
                            <?php
                                foreach ($getSubject as $key=>$value) {
                            ?>
                                <?php $questId = $value['id'];
                                $i++;
                                ?>
                                <?php 
                                $getIfAlready = $this->db->query('select * from image_exam_answers where exans_status="new" and axmne_id='.$_SESSION['userId'].' and exam_id='.$exams[0]['ex_id'].' and quest_id='.$questId)->result_array();
                                ?>
                            <div class="col-md-12 p-4">
                                <b style="color:black;">Question .<?php echo $i; ?></b><br>
                                <div>
                                    <img src="<?php echo base_url()?><?php echo $value['imageQuestion']; ?>" class="img-fluid mt-3 shadow" style="width: 100%; height:50%;">
                                </div>
                                <?php if($value['type']== 'numerical'){ ?>
                                <input type="text" name="answer[<?php echo $questId;?>][correct]" class="form-control mt-2" value="
                                <?php echo $sectionData['subjectName'];?>,<?php echo  $sectionData['section'];?>" placeholder="Write the Correct Answer">
                                    <?php }else{ ?>
                                <div class="row p-2 mt-2 mb-3 pt-4" >
                                    <div class="col-md-3 col-sm-3 col-lg-3  p-2 ">
                                        <div class="form-check">
                                            <input class="form-check-input"  name="answer[<?php echo $questId; ?>][correct]" value="1,<?php echo $sectionData['subjectName'];?>,<?php echo  $sectionData['section'];?>]" type="checkbox" id="opt1<?php echo $i; ?>" <?php if((count($getIfAlready) > 0) && ($value['exam_ch1'] == $getIfAlready[0]['exans_answer'])){ echo "checked"; } ?>>
                                            <label class="form-check-label ml-4" for="opt1<?php echo $i; ?>">Option <?php echo $retVal = ($exams[0]['type']== 1) ? 1 : 'A';  ?></label>
                                        </div>
                                    </div>
                                    <div class="col-md-3 col-sm-3 col-lg-3 p-2  ">
                                        <div class="form-check">
                                            <input class="form-check-input" name="answer[<?php echo $questId; ?>][correct]" value="2,<?php echo $sectionData['subjectName'];?>,<?php echo  $sectionData['section'];?>" type="checkbox" id="opt2<?php echo $i; ?>" <?php if((count($getIfAlready) > 0) && ($value['exam_ch2'] == $getIfAlready[0]['exans_answer'])){ echo "checked"; } ?>>
                                            <label class="form-check-label ml-4" for="opt2<?php echo $i; ?>">Option <?php echo $retVal = ($exams[0]['type']== 1) ? 2 : 'B';  ?></label>
                                        </div>
                                    </div>
                                    <div class="col-md-3 col-sm-3 col-lg-3 p-2  ">
                                        <div class="form-check">
                                            <input class="form-check-input" name="answer[<?php echo $questId; ?>][correct]" value="3,<?php echo $sectionData['subjectName'];?>,<?php echo  $sectionData['section'];?>" type="checkbox" id="opt3<?php echo $i; ?>" <?php if((count($getIfAlready) > 0) && ($value['exam_ch3'] == $getIfAlready[0]['exans_answer'])){ echo "checked"; } ?>>
                                            <label class="form-check-label ml-4" for="opt3<?php echo $i; ?>">Option <?php echo $retVal = ($exams[0]['type']== 1) ? 3 : 'C';  ?></label>
                                        </div>
                                    </div>
                                    <div class="col-md-3 col-sm-3 col-lg-3 p-2 ">
                                        <div class="form-check">
                                            <input class="form-check-input" name="answer[<?php echo $questId; ?>][correct]" value="4,<?php echo $sectionData['subjectName'];?>,<?php echo  $sectionData['section'];?>" type="checkbox" id="opt4<?php echo $i; ?>" <?php if((count($getIfAlready) > 0) && ($value['exam_ch4'] == $getIfAlready[0]['exans_answer'])){ echo "checked"; } ?>>
                                            <label class="form-check-label ml-4" for="opt4<?php echo $i; ?>">Option <?php echo $retVal = ($exams[0]['type']== 1) ? 4 : 'D';  ?></label>
                                        </div>
                                    </div>
                                </div>
                            <?php } ?>
                            </div>
                        <?php }} ?>
                    <?php 
                        $getIfAlready = $this->db->query('select * from exam_answers where exans_status="new" and axmne_id='.$_SESSION['userId'].' and exam_id='.$exams[0]['ex_id'].' and quest_id='.$questId)->result_array();
                    ?>
                   <?php
                    $getQuestion=$this->db->query('select * from exam_question_tbl where exam_id='.$exams[0]['ex_id'].' and subject ="'.$sectionData['subjectName'].'" and  section="'.$sectionData['section'].'"')->result_array();
                    if(count($getQuestion)>0){
                    foreach ($getQuestion as $key => $value) {
                        $questId=$value['eqt_id'];
                        $i++;
                    if(($value['imageQuestion'] == NULL || $value['imageQuestion'] == '') && ($value['exam_question'] != NULL || $value['exam_question'] != '')){
                    ?>
                <div class="row">
                    <div class="col-md-6 pl-5">
                        <b style="color:black;">
                            Question .<?php  echo $i; ?>
                            <p class="form-check-label Questions">
                            <?php echo $value['exam_question']; ?> ?
                            </p>
                        </b>    
                    </div>
                    <div class="col-md-12 pl-5">
                    <div class="row px-3">
                        <div class="form-group col-lg-6 col-sm-12 col-md-6" style="margin-top: 1rem;">
                        <input class="form-check-input"  name="answer[<?php echo $questId; ?>][correct]" value="<?php echo $value['exam_ch1']; ?>,<?php echo $sectionData['subjectName'];?>,<?php echo  $sectionData['section'];?>" type="checkbox" id="opt1<?php echo $i; ?>" <?php if((count($getIfAlready) > 0) && ($value['exam_ch1'] == $getIfAlready[0]['exans_answer'])){ echo "checked"; } ?>>
                        <label class="form-check-label ml-4" for="opt1<?php echo $i; ?>"><?php echo $value['exam_ch1']; ?></label>
                        <div>
                        <?php 
                            if($value['option1Image'] != NULL)
                            {
                        ?>
                        <img class="mt-3" src="<?php echo base_url(); ?>upload/<?php echo $value['option1Image']; ?>" style="width:100px;height:100px;">
                        <?php } ?>
                        </div>
                    </div>
                    <div class="form-group col-lg-6 col-sm-12 col-md-6" style="margin-top: 1rem;">
                        <input class="form-check-input" name="answer[<?php echo $questId; ?>][correct]" value="<?php echo $value['exam_ch2']; ?>,<?php echo $sectionData['subjectName'];?>,<?php echo  $sectionData['section'];?>" type="checkbox" id="opt2<?php echo $i; ?>" <?php if((count($getIfAlready) > 0) && ($value['exam_ch2'] == $getIfAlready[0]['exans_answer'])){ echo "checked"; } ?>>
                        <label class="form-check-label ml-4" for="opt2<?php echo $i; ?>">
                            <?php echo $value['exam_ch2']; ?>
                        </label>
                        <div>
                        <?php 
                            if($value['option2Image'] != NULL)
                            {
                        ?>
                        <img class="mt-3" src="<?php echo base_url(); ?>upload/<?php echo $value['option2Image']; ?>" style="width:100px;height:100px;">
                        <?php } ?>
                        </div>
                    </div>
                </div>
                <div class="row px-3">
                    <div class="form-group col-lg-6 col-sm-12 col-md-6" style="margin-top: 1rem;">
                        <input class="form-check-input" name="answer[<?php echo $questId; ?>][correct]" value="<?php echo $value['exam_ch3']; ?>,<?php echo $sectionData['subjectName'];?>,<?php echo  $sectionData['section'];?>" type="checkbox" id="opt3<?php echo $i; ?>" <?php if((count($getIfAlready) > 0) && ($value['exam_ch3'] == $getIfAlready[0]['exans_answer'])){ echo "checked"; } ?>>
                        <label class="form-check-label ml-4" for="opt3<?php echo $i; ?>"><?php echo $value['exam_ch3']; ?></label>
                        <div>
                        <?php 
                            if($value['option3Image'] != NULL)
                            {
                        ?>
                        <img class="mt-3" src="<?php echo base_url(); ?>upload/<?php echo $value['option3Image']; ?>" style="width:100px;height:100px;">
                        <?php } ?>                  
                        </div>
                    </div>
                    <div class="form-group col-lg-6 col-sm-12 col-md-6" style="margin-top: 1rem;">
                        <input class="form-check-input" name="answer[<?php echo $questId; ?>][correct]" value="<?php echo $value['exam_ch4']; ?>,<?php echo $sectionData['subjectName'];?>,<?php echo  $sectionData['section'];?>" type="checkbox" id="opt4<?php echo $i; ?>" <?php if((count($getIfAlready) > 0) && ($value['exam_ch4'] == $getIfAlready[0]['exans_answer'])){ echo "checked"; } ?>>
                        <label class="form-check-label ml-4" for="opt4<?php echo $i; ?>"><?php echo $value['exam_ch4']; ?></label>
                        <div>
                        <?php 
                            if($value['option4Image'] != NULL)
                            {
                        ?>
                        <img class="mt-3" src="<?php echo base_url(); ?>upload/<?php echo $value['option4Image']; ?>" style="width:100px;height:100px;">
                        <?php } ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <?php }if(($value['imageQuestion'] != NULL || $value['imageQuestion'] != '') && ($value['exam_question'] == NULL || $value['exam_question'] == '')){ ?>
            <div class="row mb-3 mt-4" style="align-items:center;">
                <div class="col-md-12  pl-5 pb-3">
                  <b style="color:black;">Question .<?php echo $i; ?></b><br>
                </div>
                <div class="col-lg-6 col-sm-12 col-md-">
                    <img src="<?php echo base_url() ?><?php echo $value['imageQuestion'];?>" style="width: 100%;height:150px;">
                </div>
                <div class="col-lg-6 col-sm-12 col-md-6" style="border-left: 1px solid lightgrey;">
                    <div class="row px-3">
                        <div class="form-group col-lg-6 col-sm-12 col-md-6" style="margin-top: 1rem;">
                            <input class="form-check-input"  name="answer[<?php echo $questId; ?>][correct]" value="<?php echo $value['exam_ch1']; ?>,<?php echo $sectionData['subjectName'];?>,<?php echo  $sectionData['section'];?>" type="checkbox" id="opt1<?php echo $i; ?>" <?php if((count($getIfAlready) > 0) && ($value['exam_ch1'] == $getIfAlready[0]['exans_answer'])){ echo "checked"; } ?>>
                            <label class="form-check-label ml-4" for="opt1<?php echo $i; ?>"><?php echo $value['exam_ch1']; ?></label>
                            <div>
                            <?php 
                                if($value['option1Image'] != NULL)
                                {
                            ?>
                            <img class="mt-3" src="<?php echo base_url(); ?>upload/<?php echo $value['option1Image']; ?>" style="width:100px;height:100px;">
                            <?php } ?>
                            </div>
                        </div>
                        <div class="form-group col-lg-6 col-sm-12 col-md-6" style="margin-top: 1rem;">
                            <input class="form-check-input" name="answer[<?php echo $questId; ?>][correct]" value="<?php echo $value['exam_ch2']; ?>,<?php echo $sectionData['subjectName'];?>,<?php echo  $sectionData['section'];?>" type="checkbox" id="opt2<?php echo $i; ?>" <?php if((count($getIfAlready) > 0) && ($value['exam_ch2'] == $getIfAlready[0]['exans_answer'])){ echo "checked"; } ?>>
                            <label class="form-check-label ml-4" for="opt2<?php echo $i; ?>"><?php echo $value['exam_ch2']; ?></label>
                            <div>
                            <?php 
                                if($value['option2Image'] != NULL)
                                {
                            ?>
                            <img class="mt-3" src="<?php echo base_url(); ?>upload/<?php echo $value['option2Image']; ?>" style="width:100px;height:100px;">
                            <?php } ?>
                            </div>
                        </div>
                    </div>
                    <div class="row px-3">
                        <div class="form-group col-lg-6 col-sm-12 col-md-6" style="margin-top: 1rem;">
                            <input class="form-check-input" name="answer[<?php echo $questId; ?>][correct]" value="<?php echo $value['exam_ch3']; ?>,<?php echo $sectionData['subjectName'];?>,<?php echo  $sectionData['section'];?>" type="checkbox" id="opt3<?php echo $i; ?>" <?php if((count($getIfAlready) > 0) && ($value['exam_ch3'] == $getIfAlready[0]['exans_answer'])){ echo "checked"; } ?>>
                            <label class="form-check-label ml-4" for="opt3<?php echo $i; ?>"><?php echo $value['exam_ch3']; ?></label>
                            <div>
                            <?php 
                                if($value['option3Image'] != NULL)
                                {
                            ?>
                            <img class="mt-3" src="<?php echo base_url(); ?>upload/<?php echo $value['option3Image']; ?>" style="width:100px;height:100px;">
                            <?php } ?>                  
                            </div>
                        </div>
                        <div class="form-group col-lg-6 col-sm-12 col-md-6" style="margin-top: 1rem;">
                            <input class="form-check-input" name="answer[<?php echo $questId; ?>][correct]" value="<?php echo $value['exam_ch4']; ?>,<?php echo $sectionData['subjectName'];?>,<?php echo  $sectionData['section'];?>" type="checkbox" id="opt4<?php echo $i; ?>" <?php if((count($getIfAlready) > 0) && ($value['exam_ch4'] == $getIfAlready[0]['exans_answer'])){ echo "checked"; } ?>>
                            <label class="form-check-label ml-4" for="opt4<?php echo $i; ?>"><?php echo $value['exam_ch4']; ?></label>
                            <div>
                            <?php 
                                if($value['option4Image'] != NULL)
                                {
                            ?>
                            <img class="mt-3" src="<?php echo base_url(); ?>upload/<?php echo $value['option4Image']; ?>" style="width:100px;height:100px;">
                            <?php } ?>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        <?php }if(($value['imageQuestion'] != NULL || $value['imageQuestion'] != '') && ($value['exam_question'] != NULL || $value['exam_question'] != '')){ ?>
        <div class="row m-3">
            <b style="color:black;">
                Question .<?php  echo $i; ?>
            </b>
        </div>
        <div class="row mb-3" style="align-items:center;">
            <div class="col-auto mt-2 mb-2">
                <!-- <b style="color:black;">
                    Question .<?php  echo $i; ?>
                </b>
                 --><!-- <span style="background-color:#21325b;color: white;border-radius: 50%;padding: 0.5rem 0.7rem 0.7rem 0.7rem;"><?php echo $i ; ?></span> -->
            </div>
            <div class="col-lg-12 col-sm-12 col-md-12 p-4">
                <img src="<?php echo base_url(); ?><?php echo $value['imageQuestion']; ?>" style="width: 100%;height:150px;">
            </div>
            <div class="col-lg-12 col-sm-12 col-md-12 m-3" >
                <p class="form-check-label">
                    <?php echo $value['exam_question']; ?>
                </p>
                <div class="row px-3">
                    <div class="form-group col-lg- col-sm-12 col-md-6 px-3" style="margin-top: 1rem;">
                        <input class="form-check-input"  name="answer[<?php echo $questId; ?>][correct]" value="<?php echo $value['exam_ch1']; ?>,<?php echo $sectionData['subjectName'];?>,<?php echo  $sectionData['section'];?>" type="checkbox" id="opt1<?php echo $i; ?>" <?php if((count($getIfAlready) > 0) && ($value['exam_ch1'] == $getIfAlready[0]['exans_answer'])){ echo "checked"; } ?>>
                        <label class="form-check-label ml-4" for="opt1<?php echo $i; ?>"><?php echo $value['exam_ch1']; ?></label>
                        <div>
                            <?php 
                                if($value['option1Image'] != NULL)
                                {
                            ?>
                            <img class="mt-3" src="<?php echo base_url(); ?><?php echo $value['option1Image']; ?>" style="width:100px;height:100px;">
                            <?php } ?>
                        </div>
                    </div>
                    <div class="form-group col-lg-6 col-sm-12 col-md-6" style="margin-top: 1rem;">
                        <input class="form-check-input" name="answer[<?php echo $questId; ?>][correct]" value="<?php echo $value['exam_ch2']; ?>,<?php echo $sectionData['subjectName'];?>,<?php echo  $sectionData['section'];?>" type="checkbox" id="opt2<?php echo $i; ?>" <?php if((count($getIfAlready) > 0) && ($value['exam_ch2'] == $getIfAlready[0]['exans_answer'])){ echo "checked"; } ?>>
                        <label class="form-check-label ml-4" for="opt2<?php echo $i; ?>"><?php echo $value['exam_ch2']; ?></label>
                        <div>
                            <?php 
                                if($value['option2Image'] != NULL)
                                {
                            ?>
                            <img class="mt-3" src="<?php echo base_url(); ?>upload/<?php echo $value['option2Image']; ?>" style="width:100px;height:100px;">
                            <?php } ?>
                        </div>
                    </div>
                </div>
                <div class="row px-3">
                    <div class="form-group col-lg-6 col-sm-12 col-md-6" style="margin-top: 1rem;">
                        <input class="form-check-input" name="answer[<?php echo $questId; ?>][correct]" value="<?php echo $value['exam_ch3']; ?>,<?php echo $sectionData['subjectName'];?>,<?php echo  $sectionData['section'];?>" type="checkbox" id="opt3<?php echo $i; ?>" <?php if((count($getIfAlready) > 0) && ($value['exam_ch3'] == $getIfAlready[0]['exans_answer'])){ echo "checked"; } ?>>
                        <label class="form-check-label ml-4" for="opt3<?php echo $i; ?>"><?php echo $value['exam_ch3']; ?></label>
                        <div>
                        <?php 
                            if($value['option3Image'] != NULL)
                            {
                        ?>
                        <img class="mt-3" src="<?php echo base_url(); ?>upload/<?php echo $value['option3Image']; ?>" style="width:100px;height:100px;">
                        <?php } ?>                  
                        </div>
                    </div>
                    <div class="form-group col-lg-6 col-sm-12 col-md-6" style="margin-top: 1rem;">
                        <input class="form-check-input" name="answer[<?php echo $questId; ?>][correct]" value="<?php echo $value['exam_ch4']; ?>,<?php echo $sectionData['subjectName'];?>,<?php echo  $sectionData['section'];?>" type="checkbox" id="opt4<?php echo $i; ?>" <?php if((count($getIfAlready) > 0) && ($value['exam_ch4'] == $getIfAlready[0]['exans_answer'])){ echo "checked"; } ?>>
                        <label class="form-check-label ml-4" for="opt4<?php echo $i; ?>"><?php echo $value['exam_ch4']; ?></label>
                        <div>
                        <?php 
                            if($value['option4Image'] != NULL)
                            {
                        ?>
                        <img class="mt-3" src="<?php echo base_url(); ?>upload/<?php echo $value['option4Image']; ?>" style="width:100px;height:100px;">
                        <?php } ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <?php }}} ?>
        <hr>
        
                        <?php $a++;} } ?>           
                    </div>

                </div>
                <div class="row mb-3 text-right">
            <div class="col-lg-12 col-sm-12 col-md-12 mt-3">
                <?php echo $paginationCtrls; ?>
                <?php 
                    if(count($selQuest)> 0)
                    {
                ?>
                <input name="submit" type="submit" value="Submit" class="btn btn-xlg btn-primary ml-5 p-3 pl-4 pr-4 float-center" id="submitAnswerFrmBtn">
                <?php 
                    } 
                ?>
            </div>
        </div>

        </form>
            </div>
        </div>

        <!-- start timer section -->
        </div>
</div>


                      
        </div>
        
    </main>
        

</div>
<script>
    // Select Time Limit
    var mins
    var secs;

    function cd() {
    var timeExamLimit = $('#timeExamLimit').val();
    <?php
        if(isset($_SESSION['prevTime']))
        {
            $split = explode(':',$_SESSION['prevTime']);
            $mins = $split[0];
            $secs = $split[1];
        }
    ?>
    <?php 
        if(isset($_SESSION['prevTime']))
        {
    ?>
    mins = 1 * m("" + '<?php echo $mins; ?>');
    secs = 0 + s(':<?php echo $secs; ?>');
    <?php }else{ ?>
    mins = 1 * m("" + timeExamLimit); // change minutes here
    secs = 0 + s(":01"); 
    <?php } ?>
    redo();
    }

    function m(obj) {
  for(var i = 0; i < obj.length; i++) {
      if(obj.substring(i, i + 1) == ":")
      break;
  }
  return(obj.substring(0, i));
    }

    function s(obj) {
  for(var i = 0; i < obj.length; i++) {
      if(obj.substring(i, i + 1) == ":")
      break;
  }
  return(obj.substring(i + 1, obj.length));
    }

    function dis(mins,secs) {
      var disp;
      if(mins <= 9) {
          disp = " 0";
      } else {
          disp = " ";
      }
      disp += mins + ":";
      if(secs <= 9) {
          disp += "0" + secs;
      } else {
          disp += secs;
      }
      return(disp);
    }

    function redo() {
      secs--;
      if(secs == -1) {
          secs = 59;
          mins--;
      }
      document.cd.disp.value = dis(mins,secs); 
      if((mins == 0) && (secs == 0)) {
        $('#examAction').val("autoSubmit");
         $('#submitAnswerFrm').submit();
      } else {
        cd = setTimeout("redo()",1000);
      }
    }

    function init() {
      cd();
    }
    $(document).ready(function()
    {
        init();
    })
    $(document).on('submit', '#submitAnswerFrm', function(){
        var examAction = $('#examAction').val();
        let formdata = $(this).serializeArray();
        console.log(formdata);
        if(examAction != "")
        {
        Swal.fire({
            title: 'Time Out',
            text: "your time is over, please click ok",
            icon: 'warning',
            showCancelButton: false,
            allowOutsideClick: false,
            confirmButtonColor: '#3085d6',
            cancelButtonColor: '#d33',
            confirmButtonText: 'OK!'
        }).then((result) => {
            if (result.value) {
        
               $.post("<?php echo base_url(); ?>home/submitImageExam", formdata, function(data){
            
                if(data.res == "success")
                {
                    Swal.fire({
                        title: 'Success',
                        text: "your answer successfully submitted!",
                        icon: 'success',
                        allowOutsideClick: false,
                        confirmButtonColor: '#3085d6',
                        confirmButtonText: 'OK!'
                    }).then((result) => {
                    if (result.value) {
                      $('#submitAnswerFrm')[0].reset();
                       var exam_id = $('#exam_id').val();
                       window.location.href='<?php echo base_url(); ?>home/imageResult/'+exam_id;
                    }
                    });
            
            
                }
                else if(data.res == "failed")
                {
                 Swal.fire(
                     'Error',
                     "Something;s went wrong",
                     'error'
                   ) 
                }
            
               },'json');
            
            }
        });
    }
    else
    {
        Swal.fire({
            title: 'Are you sure?',
            text: "you want to submit your answer now?",
            icon: 'warning',
            showCancelButton: true,
            allowOutsideClick: false,
            confirmButtonColor: '#3085d6',
            cancelButtonColor: '#d33',
            confirmButtonText: 'Yes, submit now!'
        }).then((result) => 
            {
                if (result.value) {
                
                   $.post("<?php echo base_url(); ?>home/submitImageExam", formdata, function(data){
                
                    if(data.res == "success")
                    {
                        Swal.fire({
                            title: 'Success',
                            text: "your answer successfully submitted!",
                            icon: 'success',
                            allowOutsideClick: false,
                            confirmButtonColor: '#3085d6',
                            confirmButtonText: 'OK!'
                        }).then((result) => {
                        if (result.value) {
                          $('#submitAnswerFrm')[0].reset();
                           var exam_id = $('#exam_id').val();
                           window.location.href='<?php echo base_url(); ?>home/imageResult/'+exam_id;
                        }
                
                        });
                
                
                    }
                    else if(data.res == "failed")
                    {
                     Swal.fire(
                         'Error',
                         "Something;s went wrong",
                         'error'
                       ) 
                    }
                
                   },'json');
                }
            });
        }
        return false;
    });
    
    function saveNext(ele)
    {
        let formdata = $('#submitAnswerFrm').serializeArray();
        formdata.push({'name': 'time','value': (mins + ':' + secs)});
        $.post("<?php echo base_url(); ?>home/saveImageAnswer", formdata, function(data){
            return true;
        });
    }
    
    function Next(ele)
    {
        let formdata = $('#submitAnswerFrm').serializeArray();
        formdata.push({'name': 'time','value': (mins + ':' + secs)});
        $.post("<?php echo base_url(); ?>home/saveTime", formdata, function(data){
            return true;
        });
    }
    
</script>
<script type="text/javascript">
    $("input:checkbox").change(function(){
     var group = ":checkbox[name='"+ $(this).attr("name") + "']";
     let a = $(group).not($(this)).attr("checked",false);
     for(let i=0;i<a.length;i++)
     {
        $(a[i]).prop('checked',false);
     }
     });
</script>   