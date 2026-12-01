<style>
    .color-btn{
        position: relative;
        color: #fff ! IMPORTANT;
        font-size: 16px;
        line-height: 26px;
        font-weight: 600;
        padding: 12px 35px;
        border-radius: 3px;
        background-color: #403ab4;
        box-shadow:0 11px 21.25px 3.75px rgba(194,191,255,.65)
    }
    .color-btn1{
        position: relative;
        color: #fff ! IMPORTANT;
        font-size: 16px;
        line-height: 26px;
        font-weight: 600;
        padding: 12px 35px;
        border-radius: 3px;
        background-color: black;
        box-shadow:0 11px 21.25px 3.75px rgba(194,191,255,.65)
    }
</style>
<div class="wrapper">
<div class="sa4d25 fcrse_1 mt-30 mx-4 shadow">
    <div class="container-fluid">
        <!-- FOR MY COURSES -->
        <div class="row">
            <div class="col-sm-12 text-right">
                <h3 class="text-right"><b>Exam will start in:- </b><b class="text-danger" id="timer"></b></h3>
            </div>
        </div>
        <div class="row ">
            <div class="col-xl-12 col-lg-8  p-3 mb-3" style="border:2px dashed red;">
                <div class="section3125">
                    <div class="explore_search">
                        <div class="ui search focus">
                            <div class="ui left icon input swdh11">
                                <h2>Scholarship Test Exam Instructions</h2>
                                
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-12 mb-3">
                <div class="_14d25">
                    <div class="mt-30">
                        <div class="row">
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
                        </div>
                        <div style="margin-top:20px;">
                                <a href="<?=current_url()?>" class="color-btn"> Start Exam</a>
                                <a href="<?=base_url()?>apply/scholarship-test-apply-list" class="color-btn1"> Back</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>    
        </div>
    </div>
</div>
<?php
$min_A='-3 minutes';
$endTime = date('d-m-Y h:i:s A',strtotime($min_A,strtotime($sch_test_name[0]['exam_date_time'])));
?>
<script>
    // Set the target date for the countdown (in milliseconds)
      const targetDate = new Date(<?= strtotime(($endTime)) * 1000; ?>).getTime();
    
      // Update the countdown every second
      const countdownInterval = setInterval(function() {
        // Get the current date and time (in milliseconds)
        const now = new Date().getTime();
        
        // Calculate the remaining time
        const distance = (targetDate) - now;
        const oneminute = distance + 60;
        const days = Math.floor(distance / (1000 * 60 * 60 * 24));
        const hours = Math.floor((distance % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
        const minutes = Math.floor((distance % (1000 * 60 * 60)) / (1000 * 60));
        const seconds = Math.floor((distance % (1000 * 60)) / 1000);
        
        // Display the countdown
        document.getElementById("timer").innerHTML = days + "d " + hours + "h " + minutes + "m " + seconds + "s ";
        if(distance < 0)
        {
            $('#timer').siblings().remove();
            document.getElementById("timer").innerHTML = 'You can join the exam till <?= date('h:i A',strtotime($sch_test_name[0]['exam_date_time'] .' +1 minute')) ?>';
        }
      }, 1000); // Update every second
</script>
<script src="//cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<?php
if($this->session->flashdata('success'))
{
  
  ?>
    <script>
        Swal.fire('Success', '<?=$this->session->flashdata('success')?>', 'success');
    </script>
  <?php
}
if($this->session->flashdata('error'))
{
  ?>
    <script>
        Swal.fire('Error','<?=$this->session->flashdata('error')?>', 'error' );  
    </script>
  <?php
}
if($this->session->flashdata('info'))
{
  ?>
    <script>
        Swal.fire('info','<?=$this->session->flashdata('info')?>', 'info' );  
    </script>
  <?php
}
?>