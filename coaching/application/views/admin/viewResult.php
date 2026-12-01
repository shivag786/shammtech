<div class="container my-5 p-3" style="box-shadow:0px 2px 3px 0px grey;">
    <div class="row">
        <div class="col-lg-12 col-sm-12 col-md-12 table-responsive">
            <table class="table table-bordered text-center" id="datatable">
                <thead>
                    <tr>
                        <th class="text-left pl-4">Name</th>
                        <th class="text-left ">Mobile Number</th>
                        <th>Image</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                        if(count($users) > 0)
                        {
                            foreach($users as $key=>$selExamRow)
                            {
                    ?>
                    <tr>
                        <td class="pl-4"><?php echo $selExamRow['name']; ?></td>
                        <td><?php echo substr($selExamRow['mobno'],0); ?></td>
                        <td>
                            <img src="<?php echo base_url(); ?><?php echo $selExamRow['image']; ?>" style="width:100px;height:100px;">
                        </td>
                        <td>
                            <a href="<?php echo base_url(); ?>admin/viewStudentResult/<?php echo $selExamRow['exam_id']; ?>/<?php echo $selExamRow['Id']; ?>" class="btn-style-four">View Detail</a>
                        </td>
                    </tr>
                    <?php } }else{ ?>
                        <tr>
                            <td colspan="3">No Users Participated</td>
                        </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
<script>
    $(document).on("click", "#deleteExam", function(e){
        e.preventDefault();
        var id = $(this).data("id");
         $.ajax({
          type : "post",
          url : "<?php echo base_url(); ?>admin/deleteExam",
          dataType : "json",  
          data : {id:id},
          cache : false,
          success : function(data){
            if(data.res == "success")
            {
              Swal.fire(
                'Success',
                'Selected Exam successfully deleted',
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