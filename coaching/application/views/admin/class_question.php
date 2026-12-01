<div class="container-fluid">
    <div class="row">
        <div class="col-lg-12 col-sm-12 col-md-12" style="height:40px; background:#094e84b8; display:flex;justify-content:center;align-items:center;">
            <span class="text-light">Exam | Add class Questions</span>
        </div>
    </div>
</div>
<div class="container p-5 " style="box-shadow:0px 2px 3px 0px grey;">
    <div class="row">
        <div class="col-md-3 col-sm-3 col-lg-3 offset-6 text-right">
            <a href="<?php echo base_url(); ?>admin/class_exam_question" class="btn btn-primary">Question list</a>
        </div>
        <div class="col-md-2 col-sm-2 col-lg-2 text-right">
            <a href="<?php echo base_url()?>admin" class="btn btn-dark">Back To Dashboard</a>
        </div>
    </div>
    <div class="row">
       
            
        <form class="w-100" enctype="multipart/form-data" id="classquestionform">
             <div class="col-md-12">
                <div class="form-group row">
                    <div class="col-sm-12 col-md-3 col-lg-3">
                        <label class="h5 mt-3">Class</label><br>
                        <select  class="container form-control" name="class"  autofocus required onchange="getsubjectname(this.value)">
                            <option value="">Select Class</option>
                            <?php
                             $class_name= $this->db->query('select * from class')->result_array();
                            foreach ($class_name as $key => $cn) { ?>
                            <option value="<?php echo $cn['Id']?>"><?php echo $cn['className']?></option>   
                           <?php }
                             ?>
                        </select>
                    </div>
                    <div class="col-sm-12 col-md-3 col-lg-3">
                        <label class="h5 mt-3">Subject</label><br>
                        <select  class="container form-control" name="subject" id="subjectname"  required onchange="getTestSeries(this.value)">
                            <option value="">Select Subject</option>
                        </select>
                    </div>
                    <div class="col-sm-12 col-md-3 col-lg-3">
                        <label class="h5 mt-3">books</label><br>
                        <select  class="container form-control" name="book" id="testseries" required onchange="getlessonsseries(this.value)">
                            <option value="">Select Book</option>
                        </select>
                    </div>
                    <div class="col-sm-12 col-md-3 col-lg-3">
                        <label class="h5 mt-3">Lessons</label><br>
                        <select  class="container form-control" name="lessonname" id="lessonseries" required onchange="getexam(this.value)">
                            <option value="">Select lessons</option>
                        </select>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-4">
                    <div class="form-group">
                        <label>Select Exam</label>
                        <select class="form-control" name="exam_id" id="exam_select" required>
                            <option value="">Select Exam</option>
                        </select>
                    </div>
                    <label for="isImageQuestion">Does Question Have an image?</label>
                        <input type="checkbox" name="isImageQuestion" id="isImageQuestion" value="1" onclick="toggleQuestionContent(this)">
                        <div class="form-group d-none questionimgdiv">
                            <label>Upload Question Image</label>
                            <input type="file" class="form-control" name="imageQuestion" id="imageQuestion">
                        </div>
                    </div>
                    <div class="col-md-8">
                        <div class="form-group">
                            <label>Question</label>
                            <input type="text" name="exam_question" id="" class="form-control" required placeholder="Enter Question">
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-4 form-group">
                        <label>Option 1</label>
                        <input type="text" name="exam_ch1" class="form-control" placeholder="Enter Option 1" required="">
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
                        <input type="text" name="exam_ch2" class="form-control" placeholder="Enter Option 2" required="">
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
                        <input type="text" name="exam_ch3" class="form-control" placeholder="Enter Option 3" required="">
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
                        <input type="text" name="exam_ch4" class="form-control" placeholder="Enter Option 4" required="">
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
                        <input type="text" name="exam_ch5" class="form-control" placeholder="Enter Option 5">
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
                    <input type="text" name="exam_answer" class="form-control" placeholder="Write Correct Answer Here" required="">
                </div>
            </div>
            <button type="submit" class="btn btn-primary">Add Now</button>
        </form>
    </div>
</div>
<!-- id classquestionform -->
<script src="//cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    $('#classquestionform').on('submit',function(e)
    {
        e.preventDefault();
        $.ajax({
            type : "post",
            processData: false,
            contentType:false,
            url : "<?php echo base_url(); ?>admin/postclassQuestion",
            data : (new FormData(this)),
            success : function(data){   
                let parse = JSON.parse(data);
                if(parse.res == "success")
                {
                  Swal.fire(
                    'Success',
                    'class exam successfully',
                    'success'
                  ).then(() => {
                        window.location.reload();  
                  })
                  
                }else{
                  Swal.fire(
                    'Error',
                    'Something Went Wrong',
                    'error'
                  );  
                }
            },
        });
    })
    
</script>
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
<script>
     function getsubjectname(val)
    {
        $('#subjectname').empty();
        $('#testseries').empty();
        $('#lessonseries').empty();
        if(val != '')
        {
            $.ajax({
                url:'<?php echo base_url(); ?>Admin/getsubject',
                data:{id:val},
                type:'post',
                success:function(res)
                {
                    let parse = JSON.parse(res);
                    if(parse.length > 0)
                    {
                        $('#subjectname').append('<option value="">Choose subject</option>');
                        $('#lessonseries').append('<option value="">Select lessons</option>')
                        $('#testseries').append('<option value="">Choose books</option>');;
                        for(let i=0;i<parse.length;i++)
                        {
                            $('#subjectname').append('<option value="'+parse[i].Id+'">'+parse[i].subjectName+'</option>');
                        }
                    }else
                    {
                        $('#subjectname').append('<option value="">No subject Found</option>');
                    }
                }
            })
        }else
        {
            $('#subjectname').append('<option value="">Please Select Category</option>');
        }
    }
    
    function getTestSeries(val)
    {
        $('#testseries').empty();
        $('#lessonseries').empty();
        if(val != '')
        {
            $.ajax({
                url:'<?php echo base_url(); ?>Admin/books_name_series',
                data:{id:val},
                type:'post',
                success:function(res)
                {
                    let parse = JSON.parse(res);
                    if(parse.length > 0)
                    {      $('#testseries').append('<option value="">Choose books</option>');
                            $('#lessonseries').append('<option value="">Choose books</option>');
                        for(let i=0;i<parse.length;i++)
                        {
                            $('#testseries').append('<option value="'+parse[i].Id+'">'+parse[i].bookName+'</option>');
                        }
                    }else
                    {
                        $('#testseries').append('<option value="">No books Found</option>');
                    }
                }
            })
        }else
        {
            $('#testseries').append('<option value="">Please Select Sub Category</option>');
        }
    }
     // function for leeson
     function getlessonsseries(val)
    {
        $('#lessonseries').empty();
        if(val != '')
        {
            $.ajax({
                url:'<?php echo base_url(); ?>Admin/get_lesson_series',
                data:{id:val},
                type:'post',
                success:function(res)
                {
                    let parse = JSON.parse(res);
                    if(parse.length > 0)
                    {   $('#lessonseries').append('<option value="">Choose lesson</option>');
                        $('#exam_select').append('<option value="">Choose exam</option>');
                        for(let i=0;i<parse.length;i++)
                        {
                            $('#lessonseries').append('<option value="'+parse[i].Id+'">'+parse[i].lessonName+'</option>');
                        }
                    }else
                    {
                        $('#lessonseries').append('<option value="">No lessons Found</option>');
                    }
                }
            })
        }else
        {
            $('#lessonseries').append('<option value="">Please Select book</option>');
        }
    }
     function getexam(val)
    {
        $('#exam_select').empty();
        if(val != '')
        {
            $.ajax({
                url:'<?php echo base_url(); ?>Admin/get_choose_exam',
                data:{id:val},
                type:'post',
                success:function(res)
                {
                    let parse = JSON.parse(res);
                    if(parse.length > 0)
                    {   $('#exam_select').append('<option value="">Choose exam</option>');
                        for(let i=0;i<parse.length;i++)
                        {
                            $('#exam_select').append('<option value="'+parse[i].ex_id+'">'+parse[i].ex_title+'</option>');
                        }
                    }else
                    {
                        $('#exam_select').append('<option value="">No lessons Found</option>');
                    }
                }
            })
        }else
        {
            $('#exam_select').append('<option value="">Please Select book</option>');
        }
    }
    // function for lessons series end
    
    function showPriceAccordingly(val)
    {
        if(val == 'Paid')
        {
            $('input[name="examPrice"]').val('');
            $('.priceDiv').removeClass('d-none');
        }else{
            $('input[name="examPrice"]').val(0);
            $('.priceDiv').addClass('d-none');
        }
    }   
</script>
