<section class="breadcrumb-area banner-1" data-background="images/banner/9.jpg">
    <div class="text-block">
      <div class="container">
        <div class="row">
          <div class="col-lg-12 v-center mt-3">
            <div class="bread-inner">
              <div class="bread-menu">
                <ul>
                  <li><a href="<?php echo base_url(); ?>">Home</a></li>
                  <li><a href="#">Leaderboard</a></li>
                </ul>
              </div>
              <div class="bread-title">
                <h2><?= $exams[0]['ex_title']; ?></h2>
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
            <div class="row mb-4">
                <div class="col-lg-12 col-sm-12 col-md-12 text-right">
                    <a href="<?php echo base_url(); ?>home/quickresult/<?= $exam_id; ?>" class="btn btn-dark"><i class="fa fa-arrow-circle-left"></i> Back to result</a>
                </div>
            </div>
            <div class="row">
                <div class="col-sm-12 col-12 col-lg-12 px-3 text-center table-responsive">
                    <table class="table w-auto">
                        <tr>
                            <th>#</th>
                            <th>User</th>
                            <th>Total Questions</th>
                            <th>Score</th>
                            <th>Percentage(%)</th>
                        </tr>
                    	<?php 

                    		if(count($participants) > 0)
                    		{
                                $winnerName = array();
                                $i=0;
                    			foreach($participants as $k=>$v)
                    			{
                                    $i++;
                                    $usertype = 'Joiner';
                                    $color = 'Red';
                                    if($v['userId'] == $challengedetail[0]['userId'])
                                    {
                                        $usertype = 'Creator';
                                        $color = 'green';
                                    }
                    				$getUserDetail = $this->db->query('select * from users where Id='.$v['userId'])->result_array();
                                    $getExamDetail = $this->db->query('select * from exam_question_tbl where exam_id='.$exam_id)->result_array();
                                    $selScore = $this->db->query("SELECT * FROM exam_question_tbl eqt INNER JOIN exam_quick_answers ea ON eqt.eqt_id = ea.quest_id AND eqt.exam_answer = ea.exans_answer  WHERE ea.challengeId='".$_SESSION['challengeId']."' and ea.axmne_id=".$v['userId']." AND ea.exam_id=".$exam_id." AND ea.exans_status='new' ")->result_array();
                                    $selQuest = $this->db->query("SELECT * FROM exam_question_tbl eqt INNER JOIN exam_quick_answers ea ON eqt.eqt_id = ea.quest_id WHERE ea.challengeId='".$_SESSION['challengeId']."' and eqt.exam_id=".$exam_id." AND ea.axmne_id=".$v['userId']." AND ea.exans_status='new' ")->result_array();
                                    $score = count($selScore);
                                    $over = count($selQuest);
                                    $ans = (int)($score / $over * 100);
                                    array_push($winnerName, array(
                                        'username' => $getUserDetail[0]['name'],
                                        'score' => $ans
                                    ));
                                    $image = base_url().'upload/boy.png';
                                    if(file_exists(FCPATH."".$getUserDetail[0]['image']))
                                    {
                                        $ext = strtolower(pathinfo(FCPATH."".$getUserDetail[0]['image'], PATHINFO_EXTENSION));
                                        if($ext == 'png' || $ext == 'jpg' || $ext == 'jpeg' || $ext == 'webp' || $ext == 'gif')
                                        {
                                            $image = base_url().''.$getUserDetail[0]['image'];
                                        }
                                    }
                    	?>
        			  	<tr style="border-top: 1px solid #dee2e6;">
                            <td><?= $i; ?></td>          
                            <td style="text-transform: capitalize;text-align:center;display:flex;align-items:center;color:black;">
                                <img src="<?= $image; ?>" style="width: 50px;height: 50px;border-radius: 50%;">
                                <p style="width: max-content;text-align: center;" class="ml-2"> <?= $getUserDetail[0]['name'].'@'.$usertype; ?></p>
                            </td>
                            <td><?= count($getExamDetail); ?></td>
                            <td><?= $over; ?></td>
                            <td><?= $ans; ?></td>
                        </tr>
        			  <?php } } ?>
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
<script type="text/javascript">
    function joinChallenge(id)
    {
        $.ajax({
            url:'<?php echo base_url(); ?>join-challenge?id='+id,
            type:'get',
            success:function(res)
            {
                let parse = JSON.parse(res);
                if(parse.status == 'success')
                {
                    toastr.success(parse.message);
                    setTimeout(function()
                    {
                        location.href="<?php echo base_url(); ?>home/waiting_room";
                    },3000);
                }else{
                    toastr.error(parse.message);
                }
            }
        })
    }
	function copy(id)
	{
		var copyText = '<?php echo base_url(); ?>join-challenge/'+id;
		navigator.clipboard.writeText(copyText);
		toastr.success('Text Copied Successfully');
	}
</script>