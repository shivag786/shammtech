<div class="container-fluid">
    <div class="row">
        <div class="col-lg-12 col-sm-12 col-md-12" style="height:200px;background:rgba(57, 39, 121, 0.8);display:flex;justify-content:center;align-items:center;">
            <h1 class="text-light">Exam | <?php echo $exams[0]['ex_title']; ?></h1>
        </div>
    </div>
</div>
<div class="container mt-2 mb-5">
    <div class="row">
        <div class="col-lg-12 col-sm-12 col-md-12 text-right">
            <?php 
				if($exams[0]['examVideo'] != NULL)
				{
			?>
			<a data-fancybox href="<?php echo $exams[0]['examVideo']; ?>" class="btn btn-primary">Watch Video <i class="fa fa-video"></i></a>
			<?php } ?>
        </div>
    </div>
    <div class="row">
        <div class="col-lg-6 col-sm-12 col-md-6">
            <img src="<?php echo base_url(); ?><?php echo $exams[0]['examImage']; ?>" style="width:100%;height:400px;">
        </div>
        <div class="col-lg-6 col-sm-12 col-md-6">
            <div class="row">
                <div class="col-md-12 col-lg-12 col-sm-12">
                    <h5 class="text-primary"><?php echo $exams[0]['ex_title']; ?></h5>
                </div>
            </div>
            <div class="row">
                <div class="col-md-12 col-lg-12 col-sm-12">
                    <p><?php echo $exams[0]['ex_description']; ?></p>
                </div>
            </div>
            <hr style="margin:0;">
            <div class="row mt-3">
                <div class="col-md-12 col-lg-12 col-sm-12">
                    <p><b>Category: </b>UPSC</p>
                </div>
            </div>
            <div class="row">
                <div class="col-md-12 col-lg-12 col-sm-12 text-center">
                    <a class="btn-style-four startQuiz" href="<?php echo base_url(); ?>home/enroll/<?php echo $exams[0]['ex_id']; ?>">Start Exam</a>
                </div>
            </div>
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
                            <p style="height:100px;"><?php echo substr($value['ex_description'],0,100); ?></p>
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