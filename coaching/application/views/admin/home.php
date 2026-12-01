<div class="container-fluid my-5 p-3" style="box-shadow:0px 2px 3px 0px grey;">
    <?php $headings= $this->db->query('select *from dashboard')->result_array(); ?>
    <!-- count button start -->
    <div class="row">
        <h4 class="ml-4"><b>Course Details</b></h4>
    </div>
    <div class="row  mb-5">
        <!-- count col for class -->    
        
        <div class="col-lg-3 mt-2 ">
          <div class="inner bg-success rounded">
            <div class="row p-2">
                <div class="col-9"> <h4><?php 
                $checkcat=$this->db->query('select count(*) as count from class')->result_array();
                print_r($checkcat[0]['count']);
                ?></h4 ><br>
                <a href="<?php echo base_url()?>admin/manage_class">
                    <span><?php echo $headings[0]['heading1']?></span>
                </a></div>
                <div class="col-3  justify-content-end">
                <i class="fa fa-book fa-4x " aria-hidden="true" style="color:green;"></i></div>
            </div>
          </div>
        </div>
        <!-- count col subject  -->
        <div class="col-lg-3  mt-2" >
            <div class="inner rounded" style="background-color: #605ca8;">
            <div class="row p-2">
                <div class="col-9"><h4> <?php 
                $checkcat=$this->db->query('select count(*) as count from subject')->result_array();
                print_r($checkcat[0]['count']);
                ?></h4><br>
                <a href="<?php echo base_url()?>admin/manage_subject">
                    <spam><?php echo $headings[0]['heading2']?></spam>
                </a></div>
                <div class="col-3 justify-content-end">
                <i class="fa fa-book  fa-4x" aria-hidden="true" style="color:#413e76;"></i></div>
            </div>
          </div>
        </div>
        <!-- count col books -->
        <div class="col-lg-3 mt-2 " >
            <div class="inner rounded" style="background-color: #DE524A;">
            <div class="row p-2">
                <div class="col-9"> <h4><?php 
                $checkcat=$this->db->query('select count(*) as count from books')->result_array();
                print_r($checkcat[0]['count']);
                ?></h4><br>
                <a href="<?php echo base_url()?>admin/manage_books">
                <spam><?php echo $headings[0]['heading3']?></spam></a></div>
                <div class="col-3  justify-content-end">
                <i class="fa fa-book  fa-4x" aria-hidden="true" style="color:#b71e15;"></i></div>
            </div>
          </div>
        </div>
        <!-- count col div student -->
        <div class="col-lg-3 mt-2 ">
            <div class="inner rounded"style="background-color: #f1b740;">
            <div class="row p-2">
                <div class="col-9"><h4><?php 
                $checkcat=$this->db->query('select count(*) as count from users ')->result_array();
                print_r($checkcat[0]['count']);
                ?></h4><br>
                <a href="<?php echo base_url()?>admin/students">
                <spam>STUDENT</spam></a></div>
                <div class="col-3  justify-content-end">
                <i class="fa fa-graduation-cap  fa-4x" aria-hidden="true" style="color:#c88c10;"></i></div>
            </div>
          </div>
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