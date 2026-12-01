<div class="container-fluid">
    <div class="row">
        <div class="col-lg-12 col-sm-12 col-md-12" 
        style="height: 50px;background: #094e84b8;display:flex;justify-content:center;align-items:center;">
            <h5 class="text-light m-4">Reviews Management</h5>
        </div>
    </div>
</div>
<div class="container p-3 my-5 ">
    <div class="row">
        <!-- coloumn for heading 1 form  -->
        
        <!-- end of colounm -->
        <div class="col-lg-12 mt-1">
            <div class="card">  
                <div class="card-body shadow">
                    <h5></h5>
                    <div class=" table-responsive">
            <table class="table table-bordered text-center" id="datatable">
                <thead>
                    <tr>
                        <th class="text-left pl-4">Student Photo</th>
                        <th class="text-left pl-4">Name</th>
                        <th class="text-left pl-4">Feedback</th>
                        <th class="text-left pl-4">Subject</th>
                        <th>Function</th>
                    </tr>
                </thead>
                <tbody>
                <?php
                    $getclass_wise_Exams = $this->db->query('SELECT * FROM student_feedback')->result_array();
                    if(count($getclass_wise_Exams) > 0)
                    {
                        foreach($getclass_wise_Exams as $key=>$selExamRow)
                        {
                ?>
                <tr>
                    <td>
                        <div class="tutor_img">
                        <img src="<?php echo base_url(); ?><?php echo $selExamRow['image']; ?>" style="width:100px;height:100px;">
                    </div>
                    </td>
                    
                    <td class="pl-4">
                        <?php echo $selExamRow['student_name']; ?>
                    </td>
                    <td>
                       <?php echo $selExamRow['feedback']; ?> 
                       <br>
                       <?php echo $selExamRow['rating']; ?> 
                    </td>
                    <td>
                       <?php echo $selExamRow['book_name']; ?> 
                    </td>
                    
                    <td class="text-center w-25">
                       <!--  <button type="button" onclick="deleteexamclass(<?php echo $selExamRow['id']; ?>)"   class="btn btn-danger btn-sm">
                            Delete
                        </button> -->
                        <?php 
                            if($selExamRow['approvel']!='rejected')
                            {
                        ?>
                        <button  type="button" onclick="hidebooks(<?php echo $selExamRow['id']; ?>)" class="btn btn-danger btn-sm"> rejected</button>
                        <button  type="button" onclick="approvel(<?php echo $selExamRow['id']; ?>)" class="btn btn-success btn-sm"> approvel</button>
                    <?php }else{ ?>
                        <h4 style="color:red;">Rejected</h4>
                         <?php } ?>
                    </td>
                </tr>
                <?php } }else{ ?>
                    <tr>
                        <td colspan="9">No feedback given by students  </td>
                    </tr>
                <?php } ?>
                </tbody>
            </table>
        </div>
        
                </div>
            </div>
        </div>
        <!-- end fo heading 2 coloumn  -->
    </div>
    <!-- end of first row  -->

    <!-- start of secound row -->
    
</div>
<script src="//cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    function hidebooks(id)
   {
    if(confirm('are you sure you ?'))
    {
         let data = new FormData();
            data.append('id',id);
        $.ajax({
            type : "post",
            processData: false,
            contentType:false,
            url : "<?php echo base_url(); ?>admin/reviewReject",
            data : data,
            success : function(data){
            let parse = JSON.parse(data);
            if(parse.res == "success")
                {
                    Swal.fire(
                        'Success',
                        'successfully Stundet Review rejected   .',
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
        }
    });
   }
    }
     function approvel(id)
   {
    if(confirm('are you sure you want approve this review ?'))
    {
         let data = new FormData();
            data.append('id',id);
        $.ajax({
            type : "post",
            processData: false,
            contentType:false,
            url : "<?php echo base_url(); ?>admin/approvelReview",
            data : data,
            success : function(data){
            let parse = JSON.parse(data);
            if(parse.res == "success")
                {
                    Swal.fire(
                        'Success',
                        'successfully Stundets Feedback Approve .',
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
        }
    });
   }
    }
   
function deleteexamclass(id)
    {
        if(confirm('Are you sure you want to delete this Testimonial ?'))
        {
            let data = new FormData();
            data.append('id',id);
            $.ajax({
                type : "post",
                processData: false,
                contentType:false,
                url : "<?php echo base_url(); ?>admin/deletetestimonial",
                data : data,
                success : function(data){
                    let parse = JSON.parse(data);
                    if(parse.res == "success")
                    {
                      Swal.fire(
                        'Success',
                        'successfully deleted',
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
