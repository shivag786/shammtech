<div class="container-fluid">
    <div class="row">
        <div class="col-lg-12 col-sm-12 col-md-12" 
        style="height: 50px;background: #094e84b8;display:flex;justify-content:center;align-items:center;">
            <h5 class="text-light m-4">Syllabus & Instruction Table.</h5>
        </div>
    </div>
</div>
<div class="container p-3 my-5 ">
    <?php $headings= $this->db->query('select *from dashboard')->result_array(); ?>
    
    <div class="row">
        <div class="col-md-12 col-sm-12 col-lg-12 text-right">
            <a href="<?php echo base_url(); ?>admin/manage_syllabus" class="btn btn-dark">go to list</a>
        </div>
    </div>
    <div class="row">
        <!-- coloumn for heading 1 form  -->
        <div class="col-lg-12 mt-1">
            <div class="card">
              
              <div class="card-body shadow">
                <h5 class="card-title"></h5>
                <!-- about form start -->
                <form id="postForm1" class="w-100" action="<?php echo base_url(); ?>admin/Syllabus_instruction" method="post" enctype="multipart/form-data">
                    <div class="form-group row">
                    <div class="col-sm-12 col-md-3 col-lg-3">
                        <label class="h5 mt-3"><?php echo $headings[0]['heading1']?> </label><br>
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
                        <label class="h5 mt-3"><?php echo $headings[0]['heading2']?> </label><br>
                        <select  class="container form-control" name="subject" id="subjectname"  required onchange="getTestSeries(this.value)">
                            <option value="">Select Subject</option>
                        </select>
                    </div>
                    <div class="col-sm-12 col-md-3 col-lg-3">
                        <label class="h5 mt-3"><?php echo $headings[0]['heading3']?> </label><br>
                        <select  class="container form-control" name="books" id="testseries" required onchange="getlessonsseries(this.value)">
                            <option value="">Select Book</option>
                        </select>
                    </div>
                    <div class="col-sm-12 col-md-3 col-lg-3">
                        <label class="h5 mt-3"><?php echo $headings[0]['heading4']?> </label><br>
                        <select  class="container form-control" name="lesson" id="lessonseries" required onchange="getexamseries(this.value)">
                            <option value="">Select lessons</option>
                        </select>
                    </div>
                    <div class=" col-sm-12 col-md-6 col-lg-6 mt-2">
                        <label>Select Exam</label>
                        <select class="form-control" name="exam" id="examseries" required>
                            <option value="">Select Exam</option>
                        </select>
                    </div>
                </div>
                    <div class="form-group row">
                        <div class="col-sm-6 col-md-6 col-lg-6">
                            <label class="h5 mt-3">Syllabus</label><br>
                            <textarea type="text" name="syllabus" class="form-control ckeditor" required></textarea>

                        </div>    
                        <div class="col-sm-6 col-md-6 col-lg-6">
                            <label class="h5 mt-3">Instruction</label><br>
                            <textarea type="text" name="instraction" class="form-control ckeditor"></textarea>
                        </div>                 
                    </div>
                    <button type="submit" class="btn btn-primary">Save Changes</button>
                    <!-- <button type="reset" class="btn btn-danger">Cancel</bustton>         -->
                </form>
                <!-- about form end -->
                <!-- <button href="#" class="btn btn-primary">Go somewhere</button> -->
              </div>
            </div>
        </div>
        <!-- end of colounm -->
            </div>
</div>
<script src="//cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
$('#postForm1').on('submit',function(e)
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
            console.log(parse);
               if(parse.status == 'success')
                {
                    toastr.success('Syllabus Created Successfully');
                    $("#postForm1")[0].reset();
                }else
                {
                    toastr.error(parse.message);
                    $("#postForm1")[0].reset();
                }
        }
    })
})
</script>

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
                        $('#subcategory').append('<option value="">No Sub Category Found</option>');
                    }
                }
            })
        }else
        {
            $('#subcategory').append('<option value="">Please Select Category</option>');
        }
    }
    
    function getTestSeries(val)
    {
        $('#testseries').empty();
        if(val != '')
        {
            $.ajax({
                url:'<?php echo base_url(); ?>Admin/getTestSeries',
                data:{id:val},
                type:'post',
                success:function(res)
                {
                    let parse = JSON.parse(res);
                    if(parse.length > 0)
                    {
                        for(let i=0;i<parse.length;i++)
                        {
                            $('#testseries').append('<option value="'+parse[i].Id+'">'+parse[i].name+'</option>');
                        }
                    }else
                    {
                        $('#testseries').append('<option value="">No Test Series Found</option>');
                    }
                }
            })
        }else
        {
            $('#testseries').append('<option value="">Please Select Sub Category</option>');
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
        $('#examseries').empty();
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
                        $('#examseries').append('<option value="">select exams</option>');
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
            $('#examseries').append('<option value="">Please select lessons</option>');
        }
    }
</script>
