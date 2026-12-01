<?php $headings= $this->db->query('select *from dashboard')->result_array(); ?>
<div class="container-fluid">
    <div class="row">
        <div class="col-lg-12 col-sm-12 col-md-12" style="    height: 40px;
    background: #094e84b8;display:flex;justify-content:center;align-items:center;">
            <span class="text-light">Education | Manage Exams</span>
        </div>
    </div>
</div>
<div class="container p-3 my-5 col-lg-12" style="box-shadow:0px 2px 3px 0px grey;background: white;">
    <div class="form-group row">
        <div class="col-md-12 col-sm-12 col-lg-12 text-right">
            <a href="<?php echo base_url(); ?>admin/addExams" class="btn btn-dark">Create Exam</a>
        </div>
    </div>
    <div class="row justify-content-center">
        <div class="col-md-12 table-responsive">
            <table class="table table-bordered text-center" id="datatable">
                <thead>
                    <tr>
                        <th class="text-left pl-4">EDIT EXAM</th>
                        <th class="text-left pl-4">Exam Title</th>
                        <th class="text-left pl-4"><?php echo $headings[0]['heading1']?></th>
                        <th class="text-left pl-4"><?php echo $headings[0]['heading2']?></th>
                        <th class="text-left pl-4"><?php echo $headings[0]['heading3']?></th>
                        <th class="text-left ">Description</th>
                        <th class="text-left ">Time limit</th>  
                        <th class="text-left ">Display limit</th>
                        <th>Image</th>
                        <!-- <th>Price</th> -->
                        <th class="text-center" width="20%">Active</th>
                        <th class="text-center" width="20%">Action</th>
                    </tr>
                </thead>
                <tbody>
                <?php
                    $getExams = $this->db->query('SELECT * FROM exam_tbl')->result_array();
                    if(count($getExams) > 0)
                    {
                        foreach($getExams as $key=>$selExamRow)
                        {
                ?>
                <tr>
                     <td class="pl-4">
                        <a href="<?php echo base_url(); ?>admin/editexam/<?php echo $selExamRow['ex_id']; ?>" class="btn btn-outline-primary btn-sm">
                            edit
                        </a>
                    </td>
                    <td class="pl-4"><?php echo $selExamRow['ex_title']; ?></td>
                    <td>
                        <?php 
                            $getCategory = $this->db->query('select * from category where id='.$selExamRow['category'])->result_array();
                            echo $getCategory[0]['category_name'];
                        ?>
                    </td>
                    <td>
                        <?php 
                            $getSubCategory = $this->db->query('select * from sub_category where id='.$selExamRow['subcategory'])->result_array();
                            echo $getSubCategory[0]['sub_category_name'];
                        ?>
                    </td>
                    <td>
                        <?php 
                            $getTestSeries = $this->db->query('select * from test_series where Id='.$selExamRow['testseries'])->result_array();
                            echo $getTestSeries[0]['name'];
                        ?>
                    </td>
                    <td><?php echo substr($selExamRow['ex_description'],0,100); ?></td>
                    <td>enrollExams<?php echo $selExamRow['ex_time_limit']; ?></td>
                    <td><?php echo $selExamRow['ex_questlimit_display']; ?></td>
                    <td>
                        <img src="<?php echo base_url(); ?><?php echo $selExamRow['examImage']; ?>" style="width:100px;height:100px;">
                    </td>
                    <!-- <td>
                        Rs. <?php echo $selExamRow['examPrice']; ?>
                    </td> -->
                    <td class="text-center w-25">
                       <select class="form-control" onchange="updateStatus(this.value,<?php echo $selExamRow['ex_id']; ?>)">
                            <option value="active">Publish</option>
                            <option value="inactive" <?php if($selExamRow['status'] == 'inactive'){ echo "selected"; } ?>>Disable</option>
                        </select>
                    </td>
                    <td class="text-center w-25">
                        <!-- <a href="<?php echo base_url(); ?>admin/viewResult/<?php echo $selExamRow['ex_id']; ?>" class="btn btn-info">View Results</a> -->
                        <a href="<?php echo base_url(); ?>admin/examDetial/<?php echo $selExamRow['ex_id']; ?>" class="btn btn-warning btn-sm mb-2">View Details</a>
                        <!-- <a href="<?php echo base_url(); ?>admin/editExam/<?php echo $selExamRow['ex_id']; ?>" class="btn btn-warning">Edit</a> -->
                        <button type="button" onclick="deleteexamclass(<?php echo $selExamRow['ex_id']; ?>)" id="deleteExam" data-id='<?php echo $selExamRow['ex_id']; ?>'  class="btn btn-danger btn-sm">Delete Exam</button>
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
