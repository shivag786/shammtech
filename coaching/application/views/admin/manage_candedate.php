<div class="container-fluid">
    <div class="row">
        <div class="col-lg-12 col-sm-12 col-md-12" style="    height: 40px;
    background: #094e84b8;display:flex;justify-content:center;align-items:center;">
            <span class="text-light">Education | Candedate Manage Table</span>
        </div>
    </div>
</div>
<div class="container p-3 my-5 col-lg-11" style="box-shadow:0px 2px 3px 0px grey;background: white;">
    <div class="form-group row">
        <div class="col-md-12 col-sm-12 col-lg-12 text-right">
            <!-- <a href="<?php echo base_url(); ?>admin/addExams" class="btn btn-dark">Create Exam</a> -->
        </div>
    </div>
    <div class="row justify-content-center">
        <div class="col-md-12 table-responsive">
            <table class="table table-bordered text-center" id="datatable">
                <thead>
                    <tr>
                        <!-- <th class="text-left pl-4"></th> -->
                        <th class="text-left pl-4">Candedate Name</th>
                        <th class="text-left pl-4">Candedate Father Name</th>
                        <th class="text-left pl-4">phone Number</th>
                        <th class="text-left pl-4">Adhar Card Number</th>
                        <th class="text-left ">Date of Birth</th>
                        <th class="text-left ">address</th> 
                        <th class="text-left ">View Details</th>  

                        
                    </tr>
                </thead>
                <tbody>
                <?php
                    $getExams = $this->db->query('SELECT * FROM candedate_details')->result_array();
                    if(count($getExams) > 0)
                    {
                        foreach($getExams as $key=>$selExamRow)
                        {
                ?>
                <tr>
                    <td class="pl-4"><?php echo $selExamRow['candedate_name']; ?></td>
                    <td>
                        <?php echo $selExamRow['cadedate_father_name']; ?>
                    </td>
                    <td>
                          <?php echo $selExamRow['contact']; ?>
                    </td>
                    <td>
                        <?php echo $selExamRow['adhar_number']; ?>
                    </td>
                    <td>    <?php echo $selExamRow['dob']; ?>
                    </td>
                    <td>    <?php echo $selExamRow['address']; ?>
                    </td>
                    <td>
                        <a href="<?php echo base_url()?>admin/Candedate_details/<?php echo $selExamRow['id']; ?>" class="btn btn-warning">View Details</a>
                    </td>
                    
                </tr>
                <?php } }else{ ?>
                    <tr>
                        <td colspan="12">No Exams Created</td>
                    </tr>
                <?php } ?>
                </tbody>
            </table>
        </div>
        <table>
            
        </table>
    </div>
</div>

<!-- code  -->
<div class="container">
 <div class="row">
        <div class="col-lg-12 col-sm-12 col-md-12 table-responsive">
           
        </div>
    </div>
</div>
<script src="//cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    function deleteexamclass(id)
    {
        if(confirm('Are you sure you want to delete Exam ?'))
        {
            let data = new FormData();
            data.append('id',id);
            $.ajax({
                type : "post",
                processData: false,
                contentType:false,
                url : "<?php echo base_url(); ?>admin/deleteexam",
                data : data,
                success : function(data){
                    let parse = JSON.parse(data);
                    if(parse.res == "success")
                    {
                      Swal.fire(
                        'Success',
                        'Selected Exam successfully deleted',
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
<script>
    function updateStatus(val,id)
    {
        $.ajax({
          type : "post",
          url : "<?php echo base_url(); ?>admin/updateExamStatus",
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
