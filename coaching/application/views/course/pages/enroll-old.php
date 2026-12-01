<!--Breadcrumb Area-->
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
        </div>
      </div>
    </div>
  </section>
  <!--End Breadcrumb Area-->

<div class="container mt-2 mb-5">
    <div class="row">
        <div class="col-lg-12 col-sm-12 col-md-12" id="timer">
            <form name="cd">
                <input type="hidden" name="" id="timeExamLimit" value="<?php echo $exams[0]['ex_time_limit']; ?>">
                <label>Remaining Time : </label>
                <?php 
                    $selQuest = $this->db->query("SELECT * FROM exam_question_tbl WHERE exam_id=".$exams[0]['ex_id']." ORDER BY rand() ")->result_array();
                ?>
                <input style="border:none;background-color: transparent;color:blue;font-size: 25px;" name="disp" type="text" class="clock" id="txt" value="00:00" size="5" readonly="true" />
                <label class="text-right w-75 text-dark"><b>Total Questions: </b><?php echo count($selQuest); ?></label>
            </form> 
        </div>
        <div class="col-md-12 p-0 mb-4">
            <form method="post" id="submitAnswerFrm">
                <input type="hidden" name="exam_id" id="exam_id" value="<?php echo $exams[0]['ex_id']; ?>">
                <input type="hidden" name="examAction" id="examAction" >
                <table class="align-middle mb-0 table table-borderless table-striped table-hover" id="tableList">
                    <thead>
                        <tr>
                            <td></td>
                        </tr>
                    </thead>
                    <tbody>
                    <?php 
                        if(count($selQuest)> 0)
                        {
                            $i = 1;
                            foreach ($selQuest as $key=>$value) { ?>
                                  <?php $questId = $value['eqt_id']; ?>
                                <tr>
                                    <td>
                                        <p><b><?php echo $i++ ; ?> .) <?php echo $value['exam_question']; ?></b></p>
                                        <?php 
                                            if($value['imageQuestion'] != NULL || $value['imageQuestion'] != '')
                                            {
                                        ?>
                                        <div class="col-sm-12 col-md-3 my-3">
                                            <img src="<?php echo base_url(); ?>upload/<?php echo $value['imageQuestion']; ?>" style="width:100%;height:200px;">
                                        </div>
                                        <?php } ?>
                                        <div class="col-md-8 float-left">
                                            <div class="row">
                                                <div class="col-md-6 form-group pl-4 ">
                                                    <input name="answer[<?php echo $questId; ?>][correct]" value="<?php echo $value['exam_ch1']; ?>" type="radio" value="" id="invalidCheck1" required >
                                                    <label class="form-check-label" for="invalidCheck1">
                                                        <?php echo $value['exam_ch1']; ?>
                                                    </label>
                                                    <?php 
                                                        if($value['option1Image'] != NULL)
                                                        {
                                                    ?>
                                                    <img src="<?php echo base_url(); ?>upload/<?php echo $value['option1Image']; ?>" style="width:100px;height:100px;">
                                                    <?php } ?>
                                                </div>  
                                                <div class="col-md-6 form-group pl-4">
                                                    <input name="answer[<?php echo $questId; ?>][correct]" value="<?php echo $value['exam_ch2']; ?>"  type="radio" value="" id="invalidCheck2" required >
                                                    <label class="form-check-label" for="invalidCheck2">
                                                        <?php echo $value['exam_ch2']; ?>
                                                    </label>
                                                    <?php 
                                                        if($value['option2Image'] != NULL)
                                                        {
                                                    ?>
                                                    <img src="<?php echo base_url(); ?>upload/<?php echo $value['option2Image']; ?>" style="width:100px;height:100px;">
                                                    <?php } ?>
                                                </div>   
                                            </div>
                                        </div>
                                        <hr>
                                        <div class="col-md-8 float-left mt-3">
                                            <div class="row">
                                                <div class="col-md-6 form-group pl-4">
                                                    <input name="answer[<?php echo $questId; ?>][correct]" value="<?php echo $value['exam_ch3']; ?>"  type="radio" value="" id="invalidCheck3" required >
                                               
                                                    <label class="form-check-label" for="invalidCheck3">
                                                        <?php echo $value['exam_ch3']; ?>
                                                    </label>
                                                    <?php 
                                                        if($value['option3Image'] != NULL)
                                                        {
                                                    ?>
                                                    <img src="<?php echo base_url(); ?>upload/<?php echo $value['option3Image']; ?>" style="width:100px;height:100px;">
                                                    <?php } ?>
                                                </div>  
                                                <div class="col-md-6 form-group pl-4">
                                                    <input name="answer[<?php echo $questId; ?>][correct]" value="<?php echo $value['exam_ch4']; ?>"  type="radio" value="" id="invalidCheck4" required >
                                                    <label class="form-check-label" for="invalidCheck4">
                                                        <?php echo $value['exam_ch4']; ?>
                                                    </label>
                                                    <?php 
                                                        if($value['option4Image'] != NULL)
                                                        {
                                                    ?>
                                                    <img src="<?php echo base_url(); ?>upload/<?php echo $value['option4Image']; ?>" style="width:100px;height:100px;">
                                                    <?php } ?>
                                                </div>   
                                            </div>
                                        </div>
                                        <hr>
                                        <div class="col-md-8 float-left <?php if(($value['exam_ch5'] == NULL || $value['exam_ch5'] == '') && ($value['option5Image'] == NULL || $value['option5Image'] == '')){ echo 'd-none mt-3'; } ?>">
                                            <div class="row">
                                                <div class="col-md-6 form-group pl-4">
                                                    <input name="answer[<?php echo $questId; ?>][correct]" value="<?php echo $value['exam_ch5']; ?>"  type="radio" value="" id="invalidCheck5" required >
                                                    <label class="form-check-label" for="invalidCheck5">
                                                        <?php echo $value['exam_ch5']; ?>
                                                    </label>
                                                    <?php 
                                                        if($value['option5Image'] != NULL || $value['option5Image'] != '')
                                                        {
                                                    ?>
                                                    <img src="<?php echo base_url(); ?>upload/<?php echo $value['option5Image']; ?>" style="width:100px;height:100px;">
                                                    <?php } ?>
                                                </div>  
                                            </div>
                                        </div>
                                    </td>
                                </tr>
            
                            <?php }
                            ?>
                                
                    <?php
                        }
                        else
                        { ?>
                            <tr>
                                <td>
                                    <b>No question at this moment</b>
                                </td>
                            </tr>
                    <?php 
                        }
                    ?>   
                    </tbody>
                    <tfoot>
                        <tr>
                            <td></td>
                        </tr>
                    </tfoot>
                </table>
                <?php 
                    if(count($selQuest)> 0)
                    {
                ?>
                <button type="button" class="btn btn-xlg btn-warning p-3 pl-4 pr-4" id="resetExamFrm">Reset</button>
                <input name="submit" type="submit" value="Submit" class="btn btn-xlg btn-primary p-3 pl-4 pr-4 float-center" id="submitAnswerFrmBtn">
                <?php 
                    } 
                ?>
            </form>
        </div>
    </div>
</div>
<div class="container-fluid">
    <?php 
        if(count($otherexams) > 0)
        {
    ?>
    <div class="row">
        <div class="col-lg-12 col-sm-12 col-md-12">
            <h3 class="text-center my-3 text-info">Similar Exams</h3>
            <hr>
            <div class="container">
                <div class="row mb-3">
                    <?php
                        foreach($otherexams as $key=>$value)
                        {
                    ?>
                    <div class="col-lg-3 col-sm-12 col-md-4 p-3">
                        <div style="border:1px solid black;" class="pb-3 w-100 text-center">
                            <img src="<?php echo base_url(); ?><?php echo $value['examImage']; ?>" class="w-100" style="height:150px;">
                            <hr>
                            <a href="<?php echo base_url(); ?>home/examDetail/<?php echo $value['ex_id']; ?>" style="text-decoration:none;"><b><?php echo $value['ex_title']; ?></b></a>
                            <hr>
                            <p><?php echo substr($value['ex_description'],0,100); ?></p>
                            <hr>
                            <a class="btn-style-four startQuiz" href="<?php echo base_url(); ?>home/enroll/<?php echo $value['ex_id']; ?>">Start Exam</a>
                        </div>
                        
                    </div>
                    <?php } ?>
                </div>
            </div>
        </div>
    </div>
    <?php  
        } 
    ?>
</div>
<script>
// Select Time Limit
var mins
var secs;

function cd() {
  var timeExamLimit = $('#timeExamLimit').val();
  mins = 1 * m("" + timeExamLimit); // change minutes here
  secs = 0 + s(":01"); 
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
window.onload = init;
var table = '';
$(document).ready(function()
{
    table= $('#tableList').DataTable({
        searching:false,
        "bLengthChange": false,
        "bInfo": false,
        "ordering":false,
        pageLength:<?php echo $exams[0]['ex_questlimit_display']; ?>,
        pagingType: "simple"
    });  
})
$(document).on('submit', '#submitAnswerFrm', function(){
    var examAction = $('#examAction').val();
    let formdata = table.$('input,select,textarea').serializeArray();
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
        
               $.post("<?php echo base_url(); ?>home/submitExam", formdata, function(data){
            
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
                       window.location.href='<?php echo base_url(); ?>home/result/'+exam_id;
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
                
                   $.post("<?php echo base_url(); ?>home/submitExam", formdata, function(data){
                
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
                           window.location.href='<?php echo base_url(); ?>home/result/'+exam_id;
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
</script>