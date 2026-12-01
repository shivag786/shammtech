

<div class="container-fluid">
    <div class="row">
        <div class="col-lg-12 col-sm-12 col-md-12" style="height: 40px; background: #094e84b8;display:flex;justify-content:center;align-items:center;">
            <sapn class="text-light">Exam | Add Exam</span>
        </div>
    </div>
</div>
<div class="container p-5   " style="box-shadow:0px 2px 3px 0px grey;">
    <div class="row">
        <div class="col-md-12 col-sm-12 col-lg-12 text-right">
            <a href="<?php echo base_url(); ?>admin/addquestions" class="btn btn-primary">Create Questions</a>
            <a href="<?php echo base_url(); ?>admin/manage_exam" class="btn btn-dark">Exams list</a>
        </div>
    </div>
    <div class="row">
        <form id="postForm" class="w-100" action="<?php echo base_url(); ?>admin/postExam" method="post" enctype="multipart/form-data">
            <div class="col-md-12">

                <div class="form-group row">
                    <div class="col-sm-12 col-md-3 col-lg-3">
                        <label class="h5 mt-3">Class</label><br>
                        <select  class="container form-control" name="category"  autofocus required onchange="getsubjectname(this.value)">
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
                        <select  class="container form-control" name="subcategory" id="subjectname"  required onchange="getTestSeries(this.value)">
                            <option value="">Select Subject</option>
                        </select>
                    </div>
                    <div class="col-sm-12 col-md-3 col-lg-3">
                        <label class="h5 mt-3">books</label><br>
                        <select  class="container form-control" name="testseries" id="testseries" required onchange="getlessonsseries(this.value)">
                            <option value="">Select Book</option>
                        </select>
                    </div>
                    <div class="col-sm-12 col-md-3 col-lg-3">
                        <label class="h5 mt-3">Lessons</label><br>
                        <select  class="container form-control" name="selectlesson" id="lessonseries" required>
                            <option value="">Select lessons</option>
                        </select>
                    </div>
                </div>

              
                <div class="row">
                   <!--  <div class="form-group col-md-4">
                        <label>Exam Title</label>
                        <input type="" name="examTitle" class="form-control" placeholder="Input Exam Title" required="">
                    </div> -->
                    <!-- examTitle -->
                    <div class="form-group col-md-4">
                        <label>Exam Title</label>
                         <input type="text" name="examTitle" id="" class="form-control" required placeholder="exam title" autofocus="on">
                         
                    </div>
                    <div class="form-group col-md-4">
                        <label>Exam Time Limit</label>
                         <input type="number" name="timeLimit" id="" class="form-control" required placeholder="Input minutes like 1, 15, 30" autofocus="on">
                         <small style="color:red">Time will count in Minutes</small>
                    </div>
                    <div class="form-group col-md-4">
                        <label>Question Limit to Display</label>
                        <input type="number" name="examQuestDipLimit" id="" class="form-control" required placeholder="Input question limit to display">
                    </div>
                </div>
                <div class="row">
                    <div class="form-group col-md-6">
                        <label>Exam Image</label>
                        <input type="file" name="examFile" class="form-control" accept="image/*" required>
                    </div>
                    <div class="form-group col-md-6">
                        <label>Exam Video Link</label>
                        <input type="text" name="examVideo" class="form-control" placeholder="Input Exam Video Link">
                    </div>
                </div>
                <div class="form-group">
                    <label>Exam Description</label>
                    <textarea name="examDesc" class="form-control" rows="4" placeholder="Input Exam Description" required=""></textarea>
                </div>
                <div class="row">
                    <div class="form-group col-md-6">
                        <label>Exam Type</label>
                        <select class="form-control" name="examType" onchange="showPriceAccordingly(this.value)">
                            <option value="">Select Exam Type</option>
                            <option value="Paid">Paid</option>
                            <option value="Free">Free</option>
                        </select>
                    </div>
                    <div class="form-group d-none priceDiv col-md-6">
                        <label>Exam Price</label>
                        <input type="number" name="examPrice" class="form-control" placeholder="Enter Exam Price">
                    </div>
                </div>
            </div>
            <button type="submit" class="btn btn-primary">Add Now</button>
            <button type="reset" class="btn btn-danger">Cancel</button>
        </form>
    </div>
</div>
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
    $('#postForm').on('submit',function(e)
    {
        e.preventDefault();
        let data = $(this).serialize();
        $.ajax({
            url:$(this).attr('action'),
            data:data,
            type:$(this).attr('method'),
            success:function(res)
            {
                let parse = JSON.parse(res);
                if(parse.status == 'success')
                {
                    toastr.error('something went wrong');
                    $("#postForm")[0].reset();
                }else
                {   
                    toastr.success('Add exam Successfully');
                    $("#postForm")[0].reset();
                }
            }
        })
    })
</script>
<script src="//cdn.jsdelivr.net/npm/sweetalert2@11"></script>