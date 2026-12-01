<!-- <div class="loader"></div> -->
<?php
$idd = $this-> uri->segment(3); 
?>
    <div class="container-fluid">
        <div class="row">
            <div class="col-lg-12 col-sm-12 col-md-12" style="height: 50px;background: #094e84b8;display:flex;justify-content:center;align-items:center;">
                <?php $getExam=$this->db->query('select * from exam_tbl where ex_id='.$idd)->result_array(); ?>
                <h5 class="text-light m-4">Exam Subject Section <?php echo $getExam[0]['ex_title'];?>.</h5>
            </div>
        </div>
    </div>
    <div class="container p-3 my-5 ">
<?php 
$getexamSet= $this->db->query('select * from single_exam_tbl where examId='.$idd)->result_array();
?>   
 <form id="postForm3" class="w-100" action="<?php echo base_url(); ?>admin/postExamSubject" method="post" enctype="multipart/form-data">
               
        <?php 
            if (count($getexamSet)>0) {   ?>
            <?php    foreach ($getexamSet as $key => $setSubject) {
                $serial++;
        ?>
        <input  type="hidden" value="<?php echo $setSubject['setName'];?>" name="subjectCount_<?php echo $setSubject['subjectName'] ?>" class="form-control mt-2">

    <div class="row">
        <?php for ($i=1; $i <=$setSubject['setName'] ; $i++) { 
        ?>
        <input  type="hidden" value="<?php echo $idd; ?>" name="id">
        <input  type="hidden" value="<?php echo $setSubject['subjectName'];?>" name="subjectname<?php echo $serial;?>">
        <div class="col-lg-6 mt-3">
            <div class="card shadow">
              <h6 class="card-header"><?php echo $setSubject['subjectName'];?></h6>  
              <div class="card-body shadow">
                    <div class="row  mb-3 pl-2 ">
                        <b>Section <?php echo $i;?></b>
                    </div>
                    <div class="form-group row">
                        <div class="col-sm-6 col-md-6 col-lg-6 mb-3">
                                <label for="formFile" class="form-label">Number OF Questions</label><br>
                                <input type="number" name="questionsNumber<?php echo $setSubject['subjectName'];?><?php echo $i;?>" class="form-control"  placeholder="">
                        </div>

                        <div class="col-sm-6 col-md-6 col-lg-6  mb-3">
                            <label for="formFile" class="form-label">Question Type</label><br>
                            <select class="form-control" id="examName" name="questionType<?php echo $setSubject['subjectName'];?><?php echo $i;?>">
                                <option value="">Select Type</option>
                                 <option value="3">3 options</option>
                                <option value="4">4 options</option>
                                <option value="5">5 options</option>
                            </select>

                        </div>
                        
                        <div class="col-sm-6 col-md-6 col-lg-6 mb-3">
                                <label for="formFile" class="form-label">Marks for Correct Answers</label><br>
                                <input type="number" name="correct<?php echo $setSubject['subjectName'];?><?php echo $i;?>" class="form-control"  placeholder="">
                        </div>
                        <div class="col-sm-6 col-md-6 col-lg-6 mb-3">
                                <label for="formFile" class="form-label"> Marks for incorrect Answers </label><br>
                                <input type="number" name="incorrect<?php echo $setSubject['subjectName'];?><?php echo $i;?>" class="form-control"  placeholder="">
                        </div>
                        
                    </div>
                    <!-- <button type="submit" class="btn btn-primary">Add Now</button> -->
                    
               
            </div>
            </div>
        </div>
        <?php }?>
    </div>
    <?php  } } ?>
    <div class="row mt-4">
        <div class="col-md-4">
            <button type="submit" class="btn btn-primary btn-block">Add Now</button>
        </div>
    </div>
     </form>
</div>
    
    </div>
    </div>
</div>
<script src="//cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
$('#postForm3').on('submit',function(e)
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
              toastr.success('Add Exams Marks Managements Successfully');
               setTimeout(function()
                    {
                        location.href="<?php echo base_url();?>admin/addQuestions";
                    },4000);
               }else{   
              toastr.error('Something Went Wrong');
               setTimeout(location.reload(),10000);
            }
        }
    })
})
// $('#postForm3').on('submit',function(e)
//     {
//         e.preventDefault();
//         let data = $(this).serializeArray();
//         $.ajax({
//             url:$(this).attr('action'),
//             data:data,
//             type:$(this).attr('method'),
//             success:function(res)
//             {
//                 let parse = JSON.parse(res);
//                 if(parse.status == 'success')
//                 {
//                      toastr.success('Add Exams Marks Managements Successfully');
//                     setTimeout(function()
//                     {
//                         location.href="<?php echo base_url();?>admin/addQuestions";
//                     },5000);
                    
//                 }else{   
//                    toastr.error('something went wrong');
//                     $("#postForm1")[0].reset();
//                 }
//             }
//         })
//     })
</script>
