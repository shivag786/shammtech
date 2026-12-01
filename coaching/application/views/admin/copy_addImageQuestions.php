<style>


.inputDnD {
  .form-control-file {
    position: relative;
    width: 100%;
    height: 100%;
    min-height: 6em;
    outline: none;
    visibility: hidden;
    cursor: pointer;
    background-color: #c61c23;
    box-shadow: 0 0 5px solid currentColor;
    &:before {
      content: attr(data-title);
      position: absolute;
      left: 0;
      width: 100%;
      min-height: 6em;
      line-height: 2em;
      padding-top: 1.5em;
      opacity: 1;
      visibility: visible;
      text-align: center;
      border: 0.25em dashed currentColor;
      transition: all 0.3s cubic-bezier(.25, .8, .25, 1);
      overflow: visible;
    }
    &:hover {
      &:before {
        border-style: solid;
        box-shadow: inset 0px 0px 0px 0.25em currentColor;
      }
    }
  }
}

// PRESENTATIONAL CSS
body {
  background-color: #1F1F1F;
}
</style>
<div class="container-fluid">
            <?php $headings= $this->db->query('select *from dashboard')->result_array(); ?>
    <div class="row">
        <div class="col-lg-12 col-sm-12 col-md-12" style="height:40px; background:#094e84b8; display:flex;justify-content:center;align-items:center;">
            <span class="text-light">Exam | Add Questions</span>
        </div>
    </div>
</div>
<div class="container pt-5">
    <div class="row">
        <div class="col-md-3 col-sm-3 col-lg-3 offset-md-6 text-right">
            <a href="<?php echo base_url(); ?>admin/questions" class="btn btn-primary mt-1">Question list</a>
        </div>
        <div class="col-md-3 col-sm-3 col-lg-3 text-right mt-1">
            <a href="<?php echo base_url()?>admin" class="btn btn-dark">Back To Dashboard</a>
        </div>
    </div>
    <div class="row">
        <form class="w-100" id="postForm" action="<?php echo base_url(); ?>admin/postImageQuestion" method="post" enctype="multipart/form-data">
            <input type="hidden" id="subjectcount" value="0" name="subjectcount">
                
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
                        <select  class="container form-control" name="subject" id="subjectname"  onchange="getlessonsseries(this.value)">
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
                <div class="row p-4" id="addImageRow">
                                         
                </div>
            <button type="submit" id="upload_btn" class="btn btn-primary">Submit Questions</button>
            <button type="button" class="btn btn-success align-left" onclick="btnAddRow()">Add One</button>
                    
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
                     // $("#postForm")[0].reset();
                   
                    }else {

                    toastr.error('something went wrong');
                    $("#postForm")[0].reset();
                   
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

     // function for leeson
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
                        $('#subjectname').append('<option value="">Choose Subject</option>');
                        $('#exam').append('<option value="">Choose Exam </option>');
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
    // close function for exam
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
                        $('#subjectname').append('<option value="">Choose  Subject</option>');
                        $('#testseries').append('<option value="">Choose Sections .</option>');
                        $('#course').append('<option value="">Choose <?php echo $headings[0]['heading1']?> .</option>');;
                        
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
    
     // function for leeson
     function getlessonsseries(val)
    {
        $('#testseries').empty();
        // $('#examseries').empty();
        if(val != '')
        {
            $.ajax({
                url:'<?php echo base_url(); ?>Admin/get_section',
                data:{id:val},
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
                            $('#testseries').append('<option value="'+parse[i].id+'">'+parse[i].section +''+"Section"+'</option>');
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
            let html = '<div class="col-md-3 upload_dropZone text-center mb-3 p-4"><div class="container"><div class="form-group inputDnD"><input type="file" class="form-control-file text-danger font-weight-bold" id="inputFile" onchange="readUrl(this)" data-title="Drag and drop a file"></div></div></div><div class="col-md-3 p-4"><div class="row form-group"><input type="radio" id="answer1-'+serial+'" name="answer'+serial+'" value="1" class="form-check-input"><label for="answer1-'+serial+'">Answer 1</label><br></div><div class="row form-group"><input type="radio" id="answer2-'+serial+'" name="answer'+serial+'" value="2"  class="form-check-input"><label for="answer2-'+serial+'">Answer 2</label><br></div><div class="row form-group"><input type="radio" id="answer3-'+serial+'" name="answer'+serial+'" value="3"  class="form-check-input"><label for="answer3-'+serial+'">Answer 3</label><br></div><div class="row form-group"><input type="radio" id="answer4-'+serial+'" name="answer'+serial+'" value="4"  class="form-check-input"><label for="answer4-'+serial+'">Answer 4</label><br></div></div>';
            // $('$').clone($html);
             $($(html)).clone().appendTo("#addImageRow")
            $('#subjectcount').val(serial);
            addDropZone()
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
    <!-- <script>
    btnAddRow();
    var finalDropZone = [];
    Dropzone.autoDiscover = false;
    function addDropZone()
    {
        let myDropzone = null;
        myDropzone = new Dropzone("#file_upload"+serial, { 
          url: "<?php echo base_url()?>admin/uploadQuestionImage",
          parallelUploads: 1,
          uploadMultiple: true,
          acceptedFiles: '.png,.jpg,.jpeg',
          autoProcessQueue: true,
          success: function(file,response){

            if(response == 'true'){
              $('#content .message').hide();
              finalDropZone.push(file);
              // $('#content').append('<div class="message success">Images Uploaded Successfully.</div>');
            }else{
            //   $('#content').append('<div class="message error">Images Can\'t Uploaded.</div>');
            }
          }
        });
    }

    $('#upload_btn').click(function(){
        console.log(finalDropZone);
      // finalDropZone.processQueue();
    });
  </script> -->
  <script>
//       function dropHandler(ev) {
//   console.log("File(s) dropped");

//   // Prevent default behavior (Prevent file from being opened)
//   ev.preventDefault();

//   if (ev.dataTransfer.items) {
//     // Use DataTransferItemList interface to access the file(s)
//     [...ev.dataTransfer.items].forEach((item, i) => {
//       // If dropped items aren't files, reject them
//       if (item.kind === "file") {
//         const file = item.getAsFile();
//         console.log(`… file[${i}].name = ${file.name}`);
//       }
//     });
//   } else {
//     // Use DataTransfer interface to access the file(s)
//     [...ev.dataTransfer.files].forEach((file, i) => {
//       console.log(`… file[${i}].name = ${file.name}`);
//     });
//   }
// }
// function dragOverHandler(ev) {
//   console.log("File(s) in drop zone");

//   // Prevent default behavior (Prevent file from being opened)
//   ev.preventDefault();
// }

function readUrl(input) {
  
  if (input.files && input.files[0]) {
    let reader = new FileReader();
    reader.onload = (e) => {
      let imgData = e.target.result;
      let imgName = input.files[0].name;
      input.setAttribute("data-title", imgName);
      console.log(e.target.result);
    }
    reader.readAsDataURL(input.files[0]);
  }

}

  </script>

