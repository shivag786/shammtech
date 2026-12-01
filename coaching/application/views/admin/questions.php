<div class="container-fluid">
    <div class="row">
        <div class="col-lg-12 col-sm-12 col-md-12" style="    height: 40px;
    background: #094e84b8;display:flex;justify-content:center;align-items:center;">
            <span class="text-light">Education | Manage  Question</span>
        </div>
    </div>
</div>
<div class="container p-3 my-5 col-lg-10" style="box-shadow:0px 2px 3px 0px grey;background: white;">
    <div class=" row">
        <div class="col-md-12 col-sm-12 col-lg-12 text-right">
            <a href="<?php echo base_url(); ?>admin/addQuestions" class="btn btn-dark my-2">Add Questions</a>
        </div>
    </div>
    <div class="row justify-content-center">
        <div class="col-md-12 table-responsive">
            <table class="table table-bordered text-center" id="datatable">
                <thead>
                <tr>
                    <th class="text-left pl-4">Exam Title</th>
                    <th class="text-left">Exam Question</th>
                    <th class="text-left">Image Question</th>
                    <th class="text-left ">Correct Option</th> 
                    <!-- <th>Status</th> -->
                    <th class="text-center" width="20%">Action</th>
                </tr>
                </thead>
                <tbody>
                <?php
                    if(count($exams) > 0)
                    {
                        foreach($exams as $key=>$selExamRow)
                        {
                            $getExamDetail = $this->db->query('select * from exam_tbl where ex_id='.$selExamRow['exam_id'])->result_array();
                ?>
                <tr>
                    <td class="pl-4"><?php echo $getExamDetail[0]['ex_title']; ?></td>
                    <td class="pl-4"><?php echo $selExamRow['exam_question']; ?></td>
                    <td>
                        <?php 
                            if($selExamRow['imageQuestion'] != NULL || $selExamRow['imageQuestion'] != '')
                            {
                        ?>
                        <img src="<?php echo base_url(); ?><?php echo $selExamRow['imageQuestion']; ?>" style="width:100px;height:100px;">
                        <?php        
                            }else
                            {
                        ?>
                        <img src="<?php echo base_url()?>upload/logo.jpeg" style="width: 4rem;">
                        <?php }?>
                    </td>
                    <td><?php echo $selExamRow['exam_answer']; ?></td>
                    <!-- <td style="width:13%;">
                        <select class="form-control" onchange="updateStatus(this.value,<?php echo $selExamRow['eqt_id']; ?>)">
                            <option value="active">Active</option>
                            <option value="inactive" <?php if($selExamRow['exam_status'] == 'inactive'){ echo "selected"; } ?>>InActive</option>
                        </select>
                    </td> -->
                    <td class="text-center">
                        <a href="<?php echo base_url(); ?>admin/editQuestions/<?php echo $selExamRow['eqt_id']; ?>" class="btn btn-warning">Edit</a>
                        <button type="button" onclick="deletequestion(<?php echo $selExamRow['id']; ?>)"  class="btn btn-danger btn-sm">Delete</button>
                    </td>
                </tr>
                <?php } }else{ ?>
                    <tr>
                        <td colspan="9">No Questions Created</td>
                    </tr>
                <?php } ?>
                </tbody>
            </table>
        </div>
        <table>
            
        </table>
    </div>
</div>
<script>
    function updateStatus(val,id)
    {
        $.ajax({
          type : "post",
          url : "<?php echo base_url(); ?>admin/updateQuestionStatus",
          dataType : "json",  
          data : {id:id,status:val},
          cache : false,
          success : function(data){
            alert('Status Updated Successfully');
            location.reload();
          },
          error : function(xhr, ErrorStatus, error){
            console.log(status.error);
          }
    
        });
    }
    $(document).on("click", "#deleteQuestions", function(e){
        e.preventDefault();
        var id = $(this).data("id");
         $.ajax({
          type : "post",
          url : "<?php echo base_url(); ?>admin/deleteQuestions",
          dataType : "json",  
          data : {id:id},
          cache : false,
          success : function(data){
            if(data.res == "success")
            {
              Swal.fire(
                'Success',
                'Selected Question successfully deleted',
                'success'
              ).then(() => {
                    window.location.reload();  
              })
              
            }
          },
          error : function(xhr, ErrorStatus, error){
            console.log(status.error);
          }
    
        });
        return false;
      });
</script>

<script src="//cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="//cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    function deletequestion(id)
    {
        if(confirm('Are you sure you want to delete this Question ?'))
        {
            let data = new FormData();
            data.append('id',id);
            $.ajax({
                type : "post",
                processData: false,
                contentType:false,
                url : "<?php echo base_url(); ?>admin/deleteQuestions",
                data : data,
                success : function(data){
                    let parse = JSON.parse(data);
                    if(parse.res == "success")
                    {
                      Swal.fire(
                        'Success',
                        'Selected Question successfully deleted',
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
        }
    }
</script>