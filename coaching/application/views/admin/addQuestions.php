<div class="container-fluid">
            <?php $headings= $this->db->query('select *from dashboard')->result_array(); ?>
    <div class="row">
        <div class="col-lg-12 col-sm-12 col-md-12" style="height:40px; background:#094e84b8; display:flex;justify-content:center;align-items:center;">
            <span class="text-light">Exam | Add Questions</span>
        </div>
    </div>
</div>
<div class="container p-5 " style="box-shadow:0px 2px 3px 0px grey;">
    <div class="row">
        <div class="col-md-3 col-sm-3 col-lg-3 offset-md-6 text-right">
            <a href="<?php echo base_url(); ?>admin/questions" class="btn btn-primary mt-1">Question list</a>
        </div>
        <div class="col-md-3 col-sm-3 col-lg-3 text-right mt-1">
            <a href="<?php echo base_url()?>admin" class="btn btn-dark ">Back To Dashboard</a>
        </div>
    </div>
    <div class="row">
        <form class="w-100" id="postForm" action="<?php echo base_url(); ?>admin/postQuestion" method="post" enctype="multipart/form-data">
            <div class="col-md-12">
                <div class="form-group row">
                    <div class="col-sm-12 col-md-2 col-lg-2">
                        <label class="h5 mt-3"><?php echo $headings[0]['heading1']?></label><br>
                        <select  class="container form-control" name="category" autofocus required onchange="getcourseName(this.value)">
                            <option value="">Select <?php echo $headings[0]['heading1']?></option>
                            <?php
                             $class_name= $this->db->query('select * from class')->result_array();
                            foreach ($class_name as $key => $cn) { ?>
                            <option value="<?php echo $cn['Id']?>"><?php echo $cn['className']?></option>   
                           <?php } ?>
                        </select>
                    </div>
                    <div class="col-sm-12 col-md-2 col-lg-2">
                        <label class="h5 mt-3"><?php echo $headings[0]['heading2']?></label><br>
                        <select  class="container form-control" id="course" name="course" onchange="getExamList(this.value)">
                            <option value="">Select <?php echo $headings[0]['heading2']?></option>

                        </select>
                    </div>
                    <div class="col-sm-12 col-md-2 col-lg-2">
                        <label class="h5 mt-3">Exams</label><br>
                        <select  class="container form-control" id="exam" name="exam_id" onchange="getsubjectname(this.value)">
                                 <option value="">Select Exam</option>
                        </select>
                    </div>
                    <div class="col-sm-12 col-md-3 col-lg-3">
                        <label class="h5 mt-3">Subjects</label><br>
                        <select  class="container form-control" name="subject" id="subjectname" required onchange="getlessonsseries(this.value)">
                            <option value="">Select Subject</option>
                        </select>
                    </div>
                    <div class="col-sm-12 col-md-3 col-lg-3">
                        <label class="h5 mt-3">Subject Sections</label><br>
                        <select  class="container form-control" name="section"  id="testseries">
                            <option value="">Select Sections</option>
                        </select>
                    </div>
                </div>
                <label for="isImageQuestion">Does Question Have an image?</label>
                <input type="checkbox" name="isImageQuestion" id="isImageQuestion" value="1" onclick="toggleQuestionContent(this)">
                <div class="form-group d-none questionimgdiv">
                    <label>Upload Question Image</label>
                    <input type="file" class="form-control" name="imageQuestion" id="imageQuestion">
                </div>
                <div class="form-group">
                    <label>Question</label>
                    <input type="text" name="exam_question" id="question_content" class="form-control" required placeholder="Enter Question">
                </div>
                
                <div class="row">
                    <div class="col-md-4 form-group">
                        <label>Option 1</label>
                        <input type="text" name="exam_ch1" id="exam_ch1" class="form-control" placeholder="Enter Option 1" required="">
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
                        <input type="text" name="exam_ch2" id="exam_ch2" class="form-control" placeholder="Enter Option 2" required="">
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
                        <input type="text" name="exam_ch3" id="exam_ch3" class="form-control" placeholder="Enter Option 3" required="">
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
                        <input type="text" name="exam_ch4" id="exam_ch4" class="form-control" placeholder="Enter Option 4" required="">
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
                        <input type="text" name="exam_ch5" id="exam_ch5" class="form-control" placeholder="Enter Option 5">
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
                    <input type="text" name="exam_answer"  id="exam_answer" class="form-control" placeholder="Write Correct Answer Here" required="">
                </div>
            </div>
            <button type="submit" class="btn btn-primary">Submit Questions</button>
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

<script src="//cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    $('#postForm').on('submit',function(e)
    {
        e.preventDefault();
        let data = new FormData(this);
        $.ajax({
            url:$(this).attr('action'),
            data:data,
            processData:false,
            cache:false,
            contentType:false,
            type:$(this).attr('method'),
            success:function(res)
            {
                let parse = JSON.parse(res);
                if(parse.status == 'success')
                {
                    toastr.success('Add questions Successfully');
                    $("#question_content").val("");
                    $("#exam_ch1").val("");
                    $("#exam_ch2").val("");
                    $("#exam_ch3").val("");
                    $("#exam_ch4").val("");
                    $("#exam_ch5").val("");
                    $("#exam_answer").val("");
                    // for images rest
                    $("#isImageQuestion").prop("checked", false);
                    $("#imageQuestion").val("");
                     // for images options clear 
                    $("#isImageOption1").prop("checked", false);
                    $("#option1Image").val("");
                    // for images2 option2  $("#checkbox1").prop("checked", false);
                    $("#isImageOption2").prop("checked", false);
                    $("#option2Image").val("");
                    // for images3 option3
                    $("#isImageOption3").prop("checked", false);
                    $("#option3Image").val("");
                    // for images4 option4
                    $("#isImageOption4").prop("checked", false);
                    $("#option4Image").val("");
                    // for images5 option5
                    $("#isImageOption5").prop("checked", false);
                    $("#option5Image").val("");
                    }else {

                    toastr.error('something went wrong');
                    $("#imageQuestion")[0].reset();
                   
                    // end of code for clear value 

                }
            }
        })
    })
</script>
<!-- function fo exams -->
<script>
 function getSubCategory(val)
    {
        $('#subcategory').empty();
        $('#testseries').empty();
        if(val != '')
        {
            $.ajax({
                url:'<?php echo base_url(); ?>Admin/getSubCategories',
                data:{id:val},
                type:'post',
                success:function(res)
                {
                    let parse = JSON.parse(res);
                    if(parse.length > 0)
                    {
                        $('#subcategory').append('<option value="">Choose Your Sub Category</option>');
                        $('#testseries').append('<option value="">Select Sub Category First</option>');
                        for(let i=0;i<parse.length;i++)
                        {
                            $('#subcategory').append('<option value="'+parse[i].id+'">'+parse[i].sub_category_name+'</option>');
                        }
                    }else
                    {
                        $('#subcategory').append('<option value="">No <?php echo $headings[0]['heading2']?> Found</option>');
                    }
                }
            })
        }else
        {
            $('#subcategory').append('<option value="">Please Select <?php echo $headings[0]['heading1']?></option>');
        }
    }
    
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
<script>
   
    function getsubjectname(val)
    {
        $('#subjectname').empty();
        $('#testseries').empty();
        $('#lessonseries').empty();
        if(val != '')
        {
            $.ajax({
                url:'<?php echo base_url(); ?>Admin/getExamSubject',
                data:{id:val},
                type:'post',
                success:function(res)
                {
                    let parse = JSON.parse(res);
                    if(parse.length > 0)
                    {
                        $('#subjectname').append('<option value="">Choose  Subject</option>');
                        // $('#lessonseries').append('<option value="">Select Subject ..</option>')
                        $('#testseries').append('<option value="">Choose Sections .</option>');;
                        for(let i=0;i<parse.length;i++)
                        {
                        $('#subjectname').append('<option value="'+parse[i].subjectName+'">'+parse[i].subjectName+'</option>');
                        }
                    }else
                    {
                        $('#subjectname').append('<option value="">No Subject Found</option>');
                    }
                }
            })
        }else
        {
            $('#subjectname').append('<option value="">Please Select </option>');
        }
    }
     function getExamList(val)
    {
        $('#exam').empty();
        if(val != '')
        {
            $.ajax({
                url:'<?php echo base_url(); ?>Admin/postGetExam',
                data:{id:val},
                type:'post',
                success:function(res)
                {
                    let parse = JSON.parse(res);
                    if(parse.length > 0)
                    {   
                        $('#exam').append('<option value="">Choose Exams</option>');
                        $('#testseries').append('<option value="">Choose Sections </option>');
                        for(let i=0;i<parse.length;i++)
                        {
                            $('#exam').append('<option value="'+parse[i].ex_id+'">'+parse[i].ex_title +'</option>');
                        }
                    }else
                    {
                        $('#exam').append('<option value="">Not Found</option>');
                    }
                }
            })
        }else
        {
            $('#exam').append('<option value="">Please Select <?php echo $headings[0]['heading3']?></option>');
        }
    }
     // function for leeson
     function getlessonsseries(val)
    {  var examid =$('#exam').val();
        $('#testseries').empty();
        // $('#examseries').empty();
        if(val != '')
        {
            $.ajax({
                url:'<?php echo base_url(); ?>Admin/get_section',
                data:{id:val,exam:examid},
                type:'post',
                success:function(res)
                {
                    let parse = JSON.parse(res);
                    if(parse.length > 0)
                    {   
                        $('#testseries').append('<option value="">Choose Sections </option>');
                        // $('#examseries').append('<option value="">select exams</option>');
                        for(let i=0;i<parse.length;i++)
                        {
                            $('#testseries').append('<option value="'+parse[i].section+'">'+parse[i].section +'</option>');
                        }
                    }else
                    {
                        $('#testseries').append('<option value="">No Sections Found</option>');
                    }
                }
            })
        }else
        {
            $('#testseries').append('<option value="">Please Select <?php echo $headings[0]['heading3']?></option>');
        }
    }
    function getcourseName(val)
    {
        $('#subjectname').empty();
        $('#testseries').empty();
        $('#lessonseries').empty();
        $('#course').empty();
        if(val != '')
        {
            $.ajax({
                url:'<?php echo base_url(); ?>Admin/getSubject',
                data:{id:val},
                type:'post',
                success:function(res)
                {
                    let parse = JSON.parse(res);
                    if(parse.length > 0)
                    {
                        $('#exams').append('<option value="">select  exam</option>');
                        $('#subjectname').append('<option value="">Choose  Subject</option>');
                        $('#testseries').append('<option value="">Choose Sections .</option>');
                        $('#course').append('<option value="">Choose <?php echo $headings[0]['heading2']?> .</option>');;
                        
                        for(let i=0;i<parse.length;i++)
                        {
                        $('#course').append('<option value="'+parse[i].Id+'">'+parse[i].subjectName+'</option>');
                        }
                    }else
                    {
                        $('#course').append('<option value="">Not Found</option>');
                    }
                }
            })
        }else
        {
            $('#subjectname').append('<option value="">choose Subject</option>');
        }
    }
    // function for lessons series end
    function getexamseries(val)
    {
        $('#examseries').empty();
        if(val != '')
        {
            $.ajax({
                url:'<?php echo base_url(); ?>Admin/get_exam_series',
                data:{id:val},
                type:'post',
                success:function(res)
                {
                    let parse = JSON.parse(res);
                    if(parse.length > 0)
                    {   $('#examseries').append('<option value="">Choose exams</option>');
                        for(let i=0;i<parse.length;i++)
                        {
                            $('#examseries').append('<option value="'+parse[i].ex_id+'">'+parse[i].ex_title+'</option>');
                        }
                    }else
                    {
                        $('#examseries').append('<option value="">No exams Found</option>');
                    }
                }
            })
        }else
        {
            $('#examseries').append('<option value="">Please select <?php echo $headings[0]['heading4']?></option>');
        }
    }
</script>
