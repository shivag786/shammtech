<div class="container-fluid my-5 p-3" >
    <?php $headings= $this->db->query('select *from dashboard')->result_array(); ?>
    <!-- count button start -->
    <div class="row">
        <h4 class="ml-4"><b><?php echo $exam[0]['ex_title'];?> Details</b></h4>
    </div>
    <div class="row  mb-5">
        <!-- count col for class -->    
        
        <div class="col-lg-12">
          <div class="inner  bg-light shadow rounded">
            <div class="row p-2 rounded ">
                <div class="col-md-6 ">
                    <img src="<?php echo base_url()?><?php echo $exam[0]['examImage'];?>" class="img-fluid w-100">
                </div>
                <div class="col-md-6 "style="color :black!important;">
                <h3><?php echo $exam[0]['ex_title'];?></h3>
                <!-- <br> -->
                <p><?php echo $exam[0]['ex_description'];?></p>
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