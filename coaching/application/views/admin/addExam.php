<div class="container-fluid">
                <?php $headings= $this->db->query('select *from dashboard')->result_array(); ?>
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
                    <div class="col-md-12">
                     Note: <label style="color:red;"> IF you Want to Create Exams Seprate from Course , don't Fill <?php echo $headings[0]['heading3']?> and <?php echo $headings[0]['heading4']?> </label>
                    </div>
        <form id="postForm" class="w-100" action="<?php echo base_url(); ?>admin/postExam" method="post" enctype="multipart/form-data">
            <div class="col-md-12">

                <div class="form-group row">
                    <div class="col-sm-12 col-md-3 col-lg-3">
                        <label class="h5 mt-3"><?php echo $headings[0]['heading1']?></label><br>
                        <select  class="container form-control" name="category"  autofocus required onchange="getsubjectname(this.value)">
                            <option value="">Select <?php echo $headings[0]['heading1']?></option>
                            <?php
                             $class_name= $this->db->query('select * from class')->result_array();
                            foreach ($class_name as $key => $cn) { ?>
                            <option value="<?php echo $cn['Id']?>"><?php echo $cn['className']?></option>   
                           <?php }
                             ?>
                        </select>
                    </div>
                    <div class="col-sm-12 col-md-3 col-lg-3">
                        <label class="h5 mt-3"><?php echo $headings[0]['heading2']?></label><br>
                        <select  class="container form-control" name="subcategory" id="subjectname"  required  onchange="getTestSeries(this.value)">
                            <option value="">Select <?php echo $headings[0]['heading2']?></option>
                        </select>
                    </div>
                    <!-- <div class="col-sm-12 col-md-3 col-lg-3">
                        <label class="h5 mt-3"><?php echo $headings[0]['heading3']?></label><br>
                        <select  class="container form-control" name="testseries" id="testseries"  onchange="getlessonsseries(this.value)">
                            <option value="">Select <?php echo $headings[0]['heading3']?></option>
                        </select>
                    </div>
                    <div class="col-sm-12 col-md-3 col-lg-3">
                        <label class="h5 mt-3"><?php echo $headings[0]['heading4']?></label><br>
                        <select  class="container form-control" name="selectlesson" id="lessonseries" >
                            <option value="">Select <?php echo $headings[0]['heading4']?></option>
                        </select>
                    </div> -->
                </div>

              
                <div class="row">
                   <!--  <div class="form-group col-md-4">
                        <label>Exam Title</label>
                        <input type="" name="examTitle" class="form-control" placeholder="Input Exam Title" required="">
                    </div> -->
                    <!-- examTitle -->
                    <div class="form-group col-md-3">
                        <label>Exam Title</label>
                         <input type="text" name="examTitle" id="" class="form-control" required placeholder="exam title" autofocus="on" onchange="createSlug(this.value)" onkeypress="return blockSpecialChar(event)">    
                    </div>
                    <div class="form-group col-md-3">
                        <label>slug</label>
                        <input type="text" name="slug" id="slug" class="form-control" readonly placeholder="Exam slug">
                    </div>
                    <div class="form-group col-md-3">
                        <label>Exam Time Limit</label>
                         <input type="number" name="timeLimit" id="" class="form-control" required placeholder="Input minutes like 1, 15, 30" autofocus="on">
                         <small style="color:red">Time will count in Minutes</small>
                    </div>
                    <div class="form-group col-md-3">
                        <label>Question Limit to Display</label>
                        <input type="number" name="examQuestDipLimit" id="" class="form-control" required placeholder="Input question limit to display">
                    </div>
                </div>
                <div class="row">
                    <div class="form-group col-md-4 mt-2">
                        <label>Exam Image</label>
                        <input type="file" name="examFile" class="form-control" accept="image/*" required>
                    </div>
                    <div class="col-sm-12 col-md-3 col-lg-3">
                        <label class="h5 mt-3">Options Type</label><br>
                        <select  class="container form-control" name="type">
                            <option value="">Select Options Type</option>
                            <option value="a">a,b,c,d</option>   
                            <option value="1">1,2,3,4</option>
                        </select>
                    </div>
                    <div class="col-sm-12 col-md-3 col-lg-3">
                        <label class="h5 mt-3">Exam Video LInk</label><br>
                        <input type="text" name="link" class="form-control" accept="image/*" >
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
                        $('#subcategory').append('<option value="">Choose Your <?php echo $headings[0]['heading2']?></option>');
                        $('#testseries').append('<option value="">Select <?php echo $headings[0]['heading2']?> First</option>');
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
                        $('#testseries').append('<option value="">No <?php echo $headings[0]['heading3']?> Found</option>');
                    }
                }
            })
        }else
        {
            $('#testseries').append('<option value="">Please Select <?php echo $headings[0]['heading2']?></option>');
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
                        $('#subjectname').append('<option value="">Choose <?php echo $headings[0]['heading2']?></option>');
                        $('#lessonseries').append('<option value="">Select <?php echo $headings[0]['heading4']?></option>')
                        $('#testseries').append('<option value="">Choose <?php echo $headings[0]['heading3']?></option>');;
                        for(let i=0;i<parse.length;i++)
                        {
                            $('#subjectname').append('<option value="'+parse[i].Id+'">'+parse[i].subjectName+'</option>');
                        }
                    }else
                    {
                        $('#subjectname').append('<option value="">No <?php echo $headings[0]['heading2']?> Found</option>');
                    }
                }
            })
        }else
        {
            $('#subjectname').append('<option value="">Please Select <?php echo $headings[0]['heading1']?></option>');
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
                    {      $('#testseries').append('<option value="">Choose <?php echo $headings[0]['heading3']?></option>');
                            $('#lessonseries').append('<option value="">Choose <?php echo $headings[0]['heading4']?></option>');
                        for(let i=0;i<parse.length;i++)
                        {
                            $('#testseries').append('<option value="'+parse[i].Id+'">'+parse[i].bookName+'</option>');
                        }
                    }else
                    {
                        $('#testseries').append('<option value="">No <?php echo $headings[0]['heading3']?> Found</option>');
                    }
                }
            })
        }else
        {
            $('#testseries').append('<option value="">Please Select <?php echo $headings[0]['heading2']?></option>');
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
                    {   $('#lessonseries').append('<option value="">Choose <?php echo $headings[0]['heading4']?></option>');
                        for(let i=0;i<parse.length;i++)
                        {
                            $('#lessonseries').append('<option value="'+parse[i].Id+'">'+parse[i].lessonName+'</option>');
                        }
                    }else
                    {
                        $('#lessonseries').append('<option value="">No <?php echo $headings[0]['heading4']?> Found</option>');
                    }
                }
            })
        }else
        {
            $('#lessonseries').append('<option value="">Please Select <?php echo $headings[0]['heading3']?></option>');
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
                    toastr.success('Add exam Successfully');
                    $("#postForm")[0].reset();
                }else
                { 

                    toastr.error('something went wrong');
                    $("#postForm")[0].reset();
                  
                }
            }
        })
    })
</script>
<script src="//cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
        function blockSpecialChar(e){
        var k;
        document.all ? k = e.keyCode : k = e.which;
        return ((k > 64 && k < 91) || (k > 96 && k < 123) || k == 8 || k == 32 || (k >= 48 && k <= 57));
    }
    
    function createSlug(val)
    {
        let slug = val.replaceAll(' ','-');
        $('#slug').val(slug);
    }

</script>