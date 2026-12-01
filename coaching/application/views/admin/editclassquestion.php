<div class="container-fluid">
    <?php
    $category= $this->db->query('select *from class where Id='.$question[0]['category'])->result_array();
    $course= $this->db->query('select *from subject where Id='.$question[0]['course'])->result_array();
    $exam= $this->db->query('select *from exam_tbl where ex_id='.$question[0]['exam_id'])->result_array();
    ?>
            <?php $headings= $this->db->query('select *from dashboard')->result_array(); ?>
    <div class="row">
        <div class="col-lg-12 col-sm-12 col-md-12" style="height:40px; background:#094e84b8; display:flex;justify-content:center;align-items:center;">
            <span class="text-light">Exam | Edit Image Questions</span>
        </div>
    </div>
</div>
<div class="container pt-5">
    <div class="row">
        <div class="col-md-6 col-sm-6 col-lg-6 offset-md-6 text-right">
            <a href="<?php echo base_url(); ?>admin/class_exam_question" class="btn btn-primary mt-1">Question list</a>
        </div>
        <!-- <div class="col-md-3 col-sm-3 col-lg-3 text-right mt-1">
            <a href="<?php echo base_url()?>admin" class="btn btn-dark">Back To Dashboard</a>
        </div> -->
    </div>
    <div class="row">
        <form class="w-100" id="postForm" action="<?php echo base_url(); ?>admin/updateImageQuestion/<?php echo $question[0]['id']; ?>" method="post" enctype="multipart/form-data">
            <input type="hidden" name="examid"value="<?php echo $question[0]['id']; ?>">
            <input type="hidden" id="subjectcount" value="0" name="subjectcount">
                
            <div class="col-md-12">
                <div class="form-group row">
                    <div class="col-sm-12 col-md-2 col-lg-2">
                        <label class="h5 mt-3"><?php echo $headings[0]['heading1']?></label><br>
                        <select  class="container form-control" name="category" autofocus required onchange="getcourseName(this.value)">
                            <option value="<?php echo $question[0]['category']; ?>"><?php echo $category[0]['className']; ?></option>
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
                            <option value="<?php echo $question[0]['course']; ?>"><?php echo $course[0]['subjectName']; ?></option>

                        </select>
                    </div>
                    <div class="col-sm-12 col-md-2 col-lg-2">
                        <label class="h5 mt-3">Exams</label><br>
                        <select  class="container form-control" id="exam" name="exam_id" onchange="getsubjectname(this.value)">
                                 <option value="<?php echo $question[0]['exam_id']; ?>"><?php echo $exam[0]['ex_title']; ?></option>
                        </select>
                    </div>
                    <div class="col-sm-12 col-md-3 col-lg-3">
                        <label class="h5 mt-3">Subject</label><br>
                        <select  class="container form-control" name="subject" id="subjectname" required onchange="getlessonsseries(this.value)">
                            <option value="<?php echo $question[0]['subject']; ?>"><?php echo $question[0]['subject']; ?></option>
                        </select>
                    </div>
                    <div class="col-sm-12 col-md-3 col-lg-3">
                        <label class="h5 mt-3">Subject Sections</label><br>
                        <select  class="container form-control" name="section"  id="testseries">
                            <option value="<?php echo $question[0]['section']; ?>"><?php echo $question[0]['section']; ?></option>
                        </select>
                    </div>
                </div>
                <div class="row p-4  " id="addImageRow">
                    <div class="col-md-3 upload_dropZone text-center mb-3 p-4">
                        <div class="dropzone" id="file_upload" style="">
                    </div>

                </div>
                <div class="col-md-4 mb-3 p-2 m-4 ">
                        <img src="<?php echo base_url()?><?php echo $question[0]['imageQuestion'];?>" class="img-fluid" height="400" title ="Preview">
                    </div>
                
                    <div class="col-md-3  p-4">
                        <div class="row form-group">
                            <input type="radio" id="answer1" name="answer" value="1"  class="form-check-input" checked >
                            <label for="answer1" >Answer 1</label><br>
                        </div>
                        <div class="row form-group">
                            <input type="radio" id="answer2" name="answer" value="2"  class="form-check-input">
                            <label for="answer2">Answer 2</label><br>
                        </div>
                        <div class="row form-group">
                            <input type="radio" id="answer3" name="answer" value="3"  class="form-check-input">
                            <label for="answer3">Answer 3</label><br>
                        </div>
                        <div class="row form-group">
                            <input type="radio" id="answer4" name="answer" value="4"  class="form-check-input">
                            <label for="answer4">Answer 4</label><br>
                        </div>
                    </div>
                </div>
            <button type="submit" id="upload_btn" class="btn btn-primary">Update</button>
            <button type="button" class="btn btn-danger align-left" onclick="reloadpage()">All Clear</button>
                    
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

<!-- function fo exams -->
<script>
    function getSubCategory(val)
    {
        $('#subcategory').empty();
        $('#exam').empty();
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
    {var examid =$('#exam').val();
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
        $('#exam').empty();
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
                        $('#course').append('<option value="">Choose <?php echo $headings[0]['heading2']?> .</option>');
                        $('#exam').append('<option value="">Choose Exam.</option>');
                        
                        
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
<script type="text/javascript">
        var serial= 0;
        var table = null;
        $(document).ready( function () {
            table = $('#datatable1').DataTable();
        } );
        function btnAddRow(){
            serial++;
            let html = '<div class="col-md-3 upload_dropZone text-center mb-3 p-4"><div class="dropzone" id="file_upload'+serial+'"></div></div><div class="col-md-3 p-5"><div class="row form-group"><input type="radio" id="answer1" name="answer'+serial+'" value="1"  class="form-check-input"><label for="answer1">Answer 1</label><br></div><div class="row form-group"><input type="radio" id="answer2" name="answer'+serial+'" value="2"  class="form-check-input"><label for="answer2">Answer 2</label><br></div><div class="row form-group"><input type="radio" id="answer3" name="answer'+serial+'" value="3"  class="form-check-input"><label for="answer3">Answer 3</label><br></div><div class="row form-group"><input type="radio" id="answer4" name="answer '+serial+'" value="4"  class="form-check-input"><label for="answer4">Answer 4</label><br></div></div>';
            // $('$').clone($html);
             $($(html)).clone().appendTo("#addImageRow")
            $('#subjectcount').val(serial);
        }

        function btnDelete(ele){
                table
                .row( $(ele).parents('tr') )
                .remove()
                .draw();
                serial--;
                $('#subjectcount').val(serial);
                
        }
    </script>
    <script>
    Dropzone.autoDiscover = false;
    var examid =$('#examId').val();
    var myDropzone = new Dropzone("#file_upload", { 
      url: "<?php echo base_url()?>admin/updateQuestionImage/<?php echo $question[0]['id'];?>",
      data:{id:examid},
      parallelUploads: 2,
      uploadMultiple: true,
      acceptedFiles: '.png,.jpg,.jpeg',
      autoProcessQueue: false,
      success: function(file,response){
        if(response == 'true'){
          $('#content .message').hide();
          // $('#content').append('<div class="message success">Images Uploaded Successfully.</div>');
        }else{
        //   $('#content').append('<div class="message error">Images Can\'t Uploaded.</div>');
        }
      }
    });

    $('#upload_btn').click(function(){
      myDropzone.processQueue();
      myDropzone.on("complete", function(file) {
  myDropzone.removeFile(file);
});            
      });
  </script>
  <script>  
      function reloadpage(){
        setTimeout(function()
                    {
                        location.href="<?php echo base_url();?>admin/addImageQuestions";
                    },1000);         
            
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
                if(status = 'update')
                { 
                    toastr.success('update questions Successfully');
                    setTimeout(function()
                    {
                        location.href="<?php echo base_url();?>admin/class_exam_question";
                    },2000);         
            
                    }else {

                    toastr.error('something went wrong');
                    $("#postForm")[0].reset();
                   
                    // end of code for clear value 

                }
            }
        })
    })
</script>

