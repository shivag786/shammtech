<div class="container-fluid">
    <div class="row">
        <div class="col-lg-12 col-sm-12 col-md-12" style="height:4rem;background:rgba(57, 39, 121, 0.8);display:flex;justify-content:center;align-items:center;">
            <h3 class="text-light">Exam | Edit Questions</h3>
        </div>
    </div>
</div>
<div class="container p-5 my-5" style="box-shadow:0px 2px 3px 0px grey;">
    <div class="row">
        <div class="col-md-12 col-sm-12 col-lg-12 text-right">
            <a href="<?php echo base_url(); ?>admin/questions" class="btn btn-dark">Back To List</a>
        </div>
    </div>
    <div class="row">
        <form class="w-100" action="<?php echo base_url(); ?>admin/updateQuestion/<?php echo $question[0]['eqt_id']; ?>" method="post" enctype="multipart/form-data">
            <div class="col-md-12">
                <div class="form-group">
                    <label>Select Exam</label>
                    <select class="form-control" name="exam_id" required="">
                        <option value="">Select Exam</option>
                        <?php 
                            if(count($exams) > 0)
                            {
                                foreach($exams as $key=>$value)
                                {
                        ?>
                        <option value="<?php echo $value['ex_id']; ?>" <?php if($value['ex_id'] == $question[0]['exam_id']){ echo "selected"; } ?>><?php echo $value['ex_title']; ?></option>
                        <?php } }else{ ?>
                            <option value="">No Exams Created</option>
                        <?php } ?>
                    </select>
                </div>
                <label for="isImageQuestion">Does Question Have an image?</label>
                <input type="checkbox" name="isImageQuestion" id="isImageQuestion" value="1" onclick="toggleQuestionContent(this)">
                <div class="form-group d-none questionimgdiv">
                    <label>Upload Question Image</label>
                    <input type="file" class="form-control" name="imageQuestion" id="imageQuestion">
                </div>
                <div class="form-group">
                    <label>Question</label>
                    <input type="hidden" name="oldquestionimage" value="<?php echo $question[0]['imageQuestion']; ?>">
                    <input type="hidden" name="oldoption1image" value="<?php echo $question[0]['option1Image']; ?>">
                    <input type="hidden" name="oldoption2image" value="<?php echo $question[0]['option2Image']; ?>">
                    <input type="hidden" name="oldoption3image" value="<?php echo $question[0]['option3Image']; ?>">
                    <input type="hidden" name="oldoption4image" value="<?php echo $question[0]['option4Image']; ?>">
                    <input type="hidden" name="oldoption5image" value="<?php echo $question[0]['option5Image']; ?>">
                    <input type="text" name="exam_question" id="" class="form-control" required placeholder="Enter Question" value="<?php echo $question[0]['exam_question']; ?>">
                </div>
                <div class="row">
                    <div class="col-md-4 form-group">
                        <label>Option 1</label>
                        <input type="text" name="exam_ch1" class="form-control" placeholder="Enter Option 1" required="" value="<?php echo $question[0]['exam_ch1']; ?>">
                    </div>
                    <div class="col-md-4 form-group" style="margin-top:2.3rem;">
                        <label for="isImageOption1">Does Option 1 Have an image?</label>
                        <input type="checkbox" name="isImageOption1" id="isImageOption1" value="1" onclick="toggleOptionContent(this,1)">  
                    </div>
                    <div class="col-md-4 form-group d-none option1div">
                        <label>Upload Option 1 Image</label>
                        <input type="file" class="form-control" name="option1Image" id="option1Image">
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-4 form-group">
                        <label>Option 2</label>
                        <input type="text" name="exam_ch2" class="form-control" placeholder="Enter Option 2" required="" value="<?php echo $question[0]['exam_ch2']; ?>">
                    </div>
                    <div class="col-md-4 form-group" style="margin-top:2.3rem;">
                        <label for="isImageOption2">Does Option 2 Have an image?</label>
                        <input type="checkbox" name="isImageOption2" id="isImageOption2" value="1" onclick="toggleOptionContent(this,2)">  
                    </div>
                    <div class="col-md-4 form-group d-none option2div">
                        <label>Upload Option 2 Image</label>
                        <input type="file" class="form-control" name="option2Image" id="option2Image">
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-4 form-group">
                        <label>Option 3</label>
                        <input type="text" name="exam_ch3" class="form-control" placeholder="Enter Option 3" required="" value="<?php echo $question[0]['exam_ch3']; ?>">
                    </div>
                    <div class="col-md-4 form-group" style="margin-top:2.3rem;">
                        <label for="isImageOption3">Does Option 3 Have an image?</label>
                        <input type="checkbox" name="isImageOption3" id="isImageOption3" value="1" onclick="toggleOptionContent(this,3)">  
                    </div>
                    <div class="col-md-4 form-group d-none option3div">
                        <label>Upload Option 3 Image</label>
                        <input type="file" class="form-control" name="option3Image" id="option3Image">
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-4 form-group">
                        <label>Option 4</label>
                        <input type="text" name="exam_ch4" class="form-control" placeholder="Enter Option 4" required="" value="<?php echo $question[0]['exam_ch4']; ?>">
                    </div>
                    <div class="col-md-4 form-group" style="margin-top:2.3rem;">
                        <label for="isImageOption4">Does Option 4 Have an image?</label>
                        <input type="checkbox" name="isImageOption4" id="isImageOption4" value="1" onclick="toggleOptionContent(this,4)">  
                    </div>
                    <div class="col-md-4 form-group d-none option4div">
                        <label>Upload Option 4 Image</label>
                        <input type="file" class="form-control" name="option4Image" id="option4Image">
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-4 form-group">
                        <label>Option 5 (Optional)</label>
                        <input type="text" name="exam_ch5" class="form-control" placeholder="Enter Option 5" value="<?php echo $question[0]['exam_ch5']; ?>">
                    </div>
                    <div class="col-md-4 form-group" style="margin-top:2.3rem;">
                        <label for="isImageOption5">Does Option 5 Have an image?</label>
                        <input type="checkbox" name="isImageOption5" id="isImageOption5" value="1" onclick="toggleOptionContent(this,5)">  
                    </div>
                    <div class="col-md-4 form-group d-none option5div">
                        <label>Upload Option 5 Image</label>
                        <input type="file" class="form-control" name="option5Image" id="option5Image">
                    </div>
                </div>
                <div class="form-group">
                    <label>Correct Option</label>
                    <input type="text" name="exam_answer" class="form-control" placeholder="Enter Correct Option" required="" value="<?php echo $question[0]['exam_answer']; ?>">
                </div>
                            <button type="submit" class="btn btn-primary">Update</button>

            </div>
        </form>
    </div>
</div>
<script>
    function toggleOptionContent(ele,index)
    {
        if(ele.checked)
        {
            $('.option'+index+'div').removeClass('d-none');
            $('#option'+index+'Image').attr('required',true);
        }else
        {
            $('.option'+index+'div').addClass('d-none');
            $('#option'+index+'Image').attr('required',false);
        }
    }
    function toggleQuestionContent(ele)
    {
        if(ele.checked)
        {
            $('.questionimgdiv').removeClass('d-none');
            $('#imageQuestion').attr('required',true);
        }else
        {
            $('.questionimgdiv').addClass('d-none');
            $('#imageQuestion').attr('required',false);
        }
    }
</script>