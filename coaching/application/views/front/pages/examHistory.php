<style type="text/css">
    td,th{
        padding: 1rem!important;
    }
</style>
<section class="breadcrumb-area banner-1" data-background="images/banner/9.jpg">
    <div class="text-block">
      <div class="container">
        <div class="row">
          <div class="col-lg-12 v-center mt-3">
            <div class="bread-inner">
              <div class="bread-menu">
                <ul>
                  <li><a href="<?php echo base_url(); ?>">Home</a></li>
                  <li><a href="#">Exam History</a></li>
                </ul>
              </div>
              <div class="bread-title">
                <h2>Exam History</h2>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>
<div class="container-fluid sign_in_up_bg pb-5">
    <div class="row" style="justify-content:center;align-items:center;">
        <div class="col-lg-11 col-sm-12 col-md-11 " style="padding:1rem; border-radius: 4px; margin-top: 0rem!important;">
            <div class="row" style="justify-content:left;align-items:left; opacity:2rem;">
                <div class="col-12">
                    <?php 
                        if(isset($_SESSION['status']) && $_SESSION['status'] == 'error')
                        {
                    ?>
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        <strong><?php echo $_SESSION['message']; ?></strong>
                        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    
                    <?php }else if(isset($_SESSION['status']) && $_SESSION['status'] == 'success'){ ?>
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            <strong><?php echo $_SESSION['message']; ?></strong>
                            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                    <?php } ?>
                    <?php 
                        unset($_SESSION['status']);
                        unset($_SESSION['message']);
                    ?>
                </div>
            </div>
            <div class="row justify-content-center">
                <div class="col-sm-12 col-12 col-lg-12 px-3 text-center table-responsive">
                    <table class="table w-auto text-center p-3 table-bordered d-flex ">
                        <tr>
                            <th>#</th>
                            <th>Exam Name</th>
                            <th>Total Questions</th>
                            <th>Date of exam</th>
                            <th>Score</th>
                            <th>Percentage(%)</th>
                            <th>Result</th>
                        </tr>
                    	<?php 
                    		if(count($exams) > 0)
                    		{
                                $i=0;
                    			foreach($exams as $k=>$v)
                    			{
                                    $i++;
                                    $getExamQuestionDetail = $this->db->query('select * from exam_question_tbl where exam_id='.$v['exam_id'])->result_array();
                                    $getExamDetail = $this->db->query('select * from exam_tbl where ex_id='.$v['exam_id'])->result_array();
                                    $selScore = $this->db->query("SELECT * FROM exam_question_tbl eqt INNER JOIN exam_answers ea ON eqt.eqt_id = ea.quest_id AND eqt.exam_answer = ea.exans_answer  WHERE ea.axmne_id=".$v['axmne_id']." AND ea.exam_id=".$v['exam_id'])->result_array();
                                    $selQuest = $this->db->query("SELECT * FROM exam_question_tbl eqt INNER JOIN exam_answers ea ON eqt.eqt_id = ea.quest_id WHERE eqt.exam_id=".$v['exam_id']." AND ea.axmne_id=".$v['axmne_id'])->result_array();
                                    $score = count($selScore);
                                    $over = count($selQuest);
									if($over != 0)
									{
										$ans = (int)($score / $over * 100);
									}else{
										$ans = 0;
									}
                    	?>
        			  	<tr style="border-top: 1px solid #dee2e6;">
                            <td><?= $i; ?></td>          
                            <td>
                                <?= $getExamDetail[0]['ex_title']; ?>
                            </td>
                            <td><?= count($getExamQuestionDetail); ?></td>
                            <td><?= date('Y-m-d',strtotime($v['exans_created'])); ?></td>
                            <td><?= $score; ?></td>
                            <td><?= $ans; ?></td>
                            <td>
                                <a href="<?php echo base_url(); ?>home/result/<?php echo $v['exam_id']; ?>" class="btn btn-primary">
                                    View Result
                                </a>
                            </td>
                        </tr>
        			  <?php } }else{ ?>
                        <tr>
                            <td colspan="7">No Exam History Found</td>
                        </tr>
                        <?php } ?>
                    </table>
			     </div>
            </div>
        </div>
    </div>
</div>
<style type="text/css">
    #toast-container > div { opacity:1!important; }
</style>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css" />
<script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>
</script>