<div class="container-fluid">
    <div class="row">
        <div class="col-lg-12 col-sm-12 col-md-12" style="    height: 40px;
    background: #094e84b8;display:flex;justify-content:center;align-items:center;">
            <span class="text-light">Education | Manage class  Exams</span>
        </div>
    </div>
</div>
<div class="container p-3 my-5 col-lg-12" style="box-shadow:0px 2px 3px 0px grey;background: white;">
    <div class="form-group row">
        <div class="col-md-12 col-sm-12 col-lg-12 text-right">
            <a href="<?php echo base_url(); ?>admin/classexam" class="btn btn-dark">Create Class </a>
        </div>
    </div>
    <div class="row justify-content-center">
        <div class="col-md-12 table-responsive">
            <table class="table table-bordered text-center" id="datatable">
                <thead>
                    <tr>
                        <th class="text-left pl-4">Exam Title</th>
                        <th class="text-left pl-4">Class</th>
                        <th class="text-left pl-4">Subject</th>
                        <th class="text-left pl-4">Book</th>
                        <th class="text-left ">Description</th>
                        <th class="text-left ">Time limit</th>  
                        <th class="text-left ">Display limit</th>
                        <th>Image</th>
                        <th>Price</th>
                        <th class="text-center" width="20%">Action</th>
                    </tr>
                </thead>
                <tbody>
                <?php
                    $getclass_wise_Exams = $this->db->query('SELECT * FROM exam_class_wise_tbl')->result_array();
                    if(count($getclass_wise_Exams) > 0)
                    {
                        foreach($getclass_wise_Exams as $key=>$selExamRow)
                        {
                ?>
                <tr>
                    <td class="pl-4"><?php echo $selExamRow['ex_title']; ?></td>
                    <td>
                        <?php 
                            $getCategory = $this->db->query('select * from class where id='.$selExamRow['class'])->result_array();
                            echo $getCategory[0]['className'];
                        ?>
                    </td>
                    <td>
                        <?php 
                            $getSubCategory = $this->db->query('select * from subject where id='.$selExamRow['subject'])->result_array();
                            echo $getSubCategory[0]['subjectName'];
                        ?>
                    </td>
                    <td>
                        <?php 
                            $getTestSeries = $this->db->query('select * from books where Id='.$selExamRow['book'])->result_array();
                            echo $getTestSeries[0]['bookName'];
                        ?>
                    </td>
                    <td><?php echo substr($selExamRow['ex_description'],0,100); ?></td>
                    <td><?php echo $selExamRow['ex_time_limit']; ?></td>
                    <td><?php echo $selExamRow['ex_questlimit_display']; ?></td>
                    <td>
                        <img src="<?php echo base_url(); ?><?php echo $selExamRow['examImage']; ?>" style="width:100px;height:100px;">
                    </td>
                    <td>
                        Rs. <?php echo $selExamRow['examPrice']; ?>
                    </td>
                    <td class="text-center w-25">
                        <a href="<?php echo base_url(); ?>admin/viewResult/<?php echo $selExamRow['ex_id']; ?>" class="btn btn-info">View Results</a>
                        <a href="<?php echo base_url(); ?>admin/editExam/<?php echo $selExamRow['ex_id']; ?>" class="btn btn-warning">Edit</a>
                        <button type="button" onclick="deleteexamclass(<?php echo $selExamRow['ex_id']; ?>)"   class="btn btn-danger btn-sm">
                            Delete
                        </button>
                    </td>
                </tr>
                <?php } }else{ ?>
                    <tr>
                        <td colspan="9">No Exams Created</td>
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
<!-- <div class="container">
 <div class="row">
        <div class="col-lg-12 col-sm-12 col-md-12 table-responsive">
           
        </div>
    </div>
</div> -->
<!-- code or function for delete clas sexam -->
<script src="//cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    function deleteexamclass(id)
    {
        if(confirm('Are you sure you want to delete the BOOK ?'))
        {
            let data = new FormData();
            data.append('id',id);
            $.ajax({
                type : "post",
                processData: false,
                contentType:false,
                url : "<?php echo base_url(); ?>admin/deletclasswiseexam",
                data : data,
                success : function(data){
                    let parse = JSON.parse(data);
                    if(parse.res == "success")
                    {
                      Swal.fire(
                        'Success',
                        'Selected books successfully deleted',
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
