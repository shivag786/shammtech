<section class="breadcrumb-area banner-1" data-background="images/banner/9.jpg">
    <div class="text-block">
      <div class="container">
        <div class="row">
          <div class="col-lg-12 v-center mt-0">
            <div class="bread-inner">
              <div class="bread-title">
                <h2>Live Test</h2>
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
            <div class="row">
            	<?php 
            		if(count($live_challenges) > 0)
            		{
            			foreach($live_challenges as $k=>$v)
            			{
            				$getUserDetail = $this->db->query('select * from users where Id='.$v['userId'])->result_array();
            				$getExamDetail = $this->db->query('select * from exam_tbl where ex_id='.$v['examId'])->result_array();
            	?>
			  	<div class="col-sm-12 col-md-4 col-lg-3 px-3 mt-4 text-center">
			  		<div class="w-100" style="box-shadow:0px 2px 3px grey;">
			  			<div class="row">
			  				<div class="col-12">
			  					<img src="<?php echo base_url().''.$getExamDetail[0]['examImage']; ?>" style="width: 100%;height: 150px;">
			  				</div>
			  			</div>
			  			<div class="row py-1">
			  				<div class="col-12">
			  					<p class="mb-0 text-primary"><b><?= $getExamDetail[0]['ex_title']; ?></b></p>
			  				</div>
			  			</div>
			  			<div class="row py-1">
			  				<div class="col-12">
			  					<p class="mb-0 text-dark"><b class="text-danger">Created By:- </b><?= $getUserDetail[0]['name']; ?></p>
			  				</div>
			  			</div>
			  			<div class="row">
			  				<div class="col-12">
			  					<p class="mb-0 text-dark"><b class="text-info">Date:- </b><?= date('Y-m-d',strtotime($v['dateCreated'])); ?></p>
			  				</div>
			  			</div>
			  			<hr class="mb-2 mt-0">
			  			<div class="row pb-2">
			  				<div class="col-12">
			  					<a onclick="joinChallenge('<?php echo $v['challengeId']; ?>')" href="javascript:void(0)" title="Join Challenge" class="btn btn-secondary"><i class="fa fa-user-plus"></i> Join</a>
		  						<a href="javascript:void(0)" onclick="copy('<?php echo $v['challengeId']; ?>')" class="btn btn-danger" title="Copy Link"><i class="fa fa-copy"></i> Copy</a>
			  				</div>
			  			</div>
			  		</div>
			  	</div>
			  <?php } }else{ ?>
				<div class="col-lg-12 text-center col-sm-12">
					<h6 class="text-center text-danger">No Live Challenges Found</h6>
				</div>
			  <?php } ?>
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