<h2>Scholarship Test Exam Instructions</h2> 
<div>
    <?php
        $schid=$this->uri->segment(3);
        $roll_no=$this->uri->segment(4);
        $sch_test_name= $this->db->query("select * from scholarship_tests where status =1 and scholar_id='$schid' ")->result_array();
    ?>
    <?=$sch_test_name[0]['instructions']??'No instruction'?>
</div>
<div style="margin-top:20px;">
    <h5>Per Question Mark:- <b><?= $sch_test_name[0]['question_mark']; ?></b></h5>
    <h5>Total Questions:- <b><?= $sch_test_name[0]['no_ques']; ?></b></h5>
    <h5>Negative Mark:- <b><?= $sch_test_name[0]['negative_mark']; ?></b></h5>
</div>
<div style="margin-top:20px;">
        <a href="<?=current_url()?>" style="background: aquamarine;padding: 10px;border-radius: 5px;text-decoration: none;"> Start Exam</a>
        <a href="<?=base_url()?>apply/scholarship-test-apply-list" style="background: black;padding: 10px;border-radius: 5px;text-decoration: none;color:white;"> Back</a>
</div>
      