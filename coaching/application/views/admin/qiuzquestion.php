<div class="container-fluid">
    <div class="row">
        <div class="col-lg-12 col-sm-12 col-md-12" style="height:40px; background:#094e84b8; display:flex;justify-content:center;align-items:center;">
            <span class="text-light"> Add Quick Challange Questions</span>
        </div>
    </div>
</div>
<div class="container p-5 " style="box-shadow:0px 2px 3px 0px grey;">
    <div class="row">
        <div class="col-md-3 col-sm-3 col-lg-3 offset-6 text-right">
            <a href="<?php echo base_url(); ?>admin/quiz_question_list" class="btn btn-primary">Question list</a>
        </div>
        <div class="col-md-2 col-sm-2 col-lg-2 text-right">
            <a href="<?php echo base_url()?>admin" class="btn btn-dark">Back To Dashboard</a>
        </div>
    </div>
    <div class="row">
        <form class="w-100" action="<?php echo base_url(); ?>admin/postquiz" method="post" enctype="multipart/form-data">
            <div class="col-md-12">
                <div class="form-group">
                    <label>Question</label>
                    <input type="text" name="exam_question" id="" class="form-control" required placeholder="Enter Question">
                </div>
                <div class="row">
                    <div class="col-md-4 form-group">
                        <label>Option 1</label>
                        <input type="text" name="exam_ch1" class="form-control" placeholder="Enter Option 1" required="">
                    </div>
                    
                  
                    <div class="col-md-4 form-group">
                        <label>Option 2</label>
                        <input type="text" name="exam_ch2" class="form-control" placeholder="Enter Option 2" required="">
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-4 form-group">
                        <label>Option 3</label>
                        <input type="text" name="exam_ch3" class="form-control" placeholder="Enter Option 3" required="">
                    </div>
                   
                  
                    <div class="col-md-4 form-group">
                        <label>Option 4</label>
                        <input type="text" name="exam_ch4" class="form-control" placeholder="Enter Option 4" required="">
                    </div>
                    
                   
                </div>
                <div class="form-group">
                    <label>Correct Option</label>
                    <input type="text" name="exam_answer" class="form-control" placeholder="Write Correct Answer Here" required="">
                </div>
            </div>
            <button type="submit" class="btn btn-primary">Add Now</button>
        </form>
    </div>
</div>
<script src="//cdn.jsdelivr.net/npm/sweetalert2@11"></script>