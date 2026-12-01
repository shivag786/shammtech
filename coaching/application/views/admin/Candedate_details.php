<?php $headings= $this->db->query('select *from dashboard')->result_array(); ?>

<div class="container-fluid">
    <div class="row">
        <div class="col-lg-12 col-sm-12 col-md-12" style="height: 40px; background: #094e84b8;display:flex;justify-content:center;align-items:center;">
            <span class="text-light">Candidate |  <?php echo $details[0]['candedate_name'];?></span>
        </div>
    </div>
</div>
<div class="container p-3 my-3 col-lg-10" style="box-shadow:0px 2px 3px 0px grey;background: white;">
    <div class="form-group row">
        <div class="col-md-12 col-sm-12 col-lg-12 text-right">
            <!-- <a href="<?php echo base_url(); ?>admin/addExams" class="btn btn-dark">Create Exam</a> -->
        </div>
    </div>
    <div class="row justify-content-center">
        <div class="col-md-12">
            <div class="row p-1">
                <div class=" col-xs-6 col-md-6"><b>Candidate Name :</b></div>
                <div class="col-xs-6 col-md-6"><?php echo ucwords($details[0]['candedate_name']); ?></div>     
            </div>
            <div class="row p-1">
                <div class=" col-xs-6  col-md-6"><b>Candidate Father's Name :</b></div>
                <div class="col-xs-6 col-md-6"><?php echo $details[0]['cadedate_father_name'];?></div>     
            </div>
            <div class="row p-1">
                <div class=" col-xs-6 col-md-6"><b>Father's Occupation :</b></div>
                <div class="col-xs-6 col-md-6"><?php echo $details[0]['father_occuptation'];?></div>     
            </div>
            <div class="row p-1">
                <div class=" col-xs-6 col-md-6"><b>Adhaar Number :</b></div>
                <div class="col-xs-6 col-md-6"><?php echo $details[0]['adhar_number'];?></div>     
            </div>
            <div class="row p-1">
                <div class=" col-xs-6 col-md-6"><b>Date of Birth :</b></div>
                <div class="col-xs-6 col-md-6"><?php echo $details[0]['dob'];?></div>     
            </div>
            <div class="row p-1">
                <div class=" col-xs-6 col-md-6"><b>community/Category :</b></div>
                <div class="col-xs-6 col-md-6"><?php echo $details[0]['community'];?></div>     
            </div>
            <div class="row p-1">
                <div class=" col-xs-6 col-md-6"><b>Candidate address :</b></div>
                <div class="col-xs-6 col-md-6"><?php echo $details[0]['address'];?></div>     
            </div>
            
            <div class="row p-1">
                <div class=" col-xs-6 col-md-6"><b>Candidate contact :</b></div>
                <div class="col-xs-6 col-md-6"><?php echo $details[0]['contact'];?></div>     
            </div>
            
            <div class="row p-1">
                <div class=" col-xs-6 col-md-6"><b>Candidate father's contact :</b></div>
                <div class="col-xs-6 col-md-6"><?php echo $details[0]['father_contact'];?></div>     
            </div>
            <div class="row p-1">
                <div class=" col-xs-6 col-md-6"><b>Candidate Alternate Contact :</b></div>
                <div class="col-xs-6 col-md-6"><?php echo $details[0]['email_Contact'];?></div>     
            </div>
            <div class="row p-1">
                <div class=" col-xs-6 col-md-6"><b>10th Percentage :</b></div>
                <div class="col-xs-6 col-md-6"><?php echo $details[0]['tenth'];?></div>     
            </div>
            <div class="row p-1">
                <div class=" col-xs-6 col-md-6"><b>12th Percentage :</b></div>
                <div class="col-xs-6 col-md-6"><?php echo $details[0]['twelfth'];?></div>     
            </div>
            <div class="row p-1">
                <div class=" col-xs-6 col-md-6"><b>NEET Percentage :</b></div>
                <div class="col-xs-6 col-md-6"><?php echo $details[0]['neet'];?></div>     
            </div>
            <div class="row p-1">
                <div class=" col-xs-6 col-md-6"><b>Admission:</b></div>
                <div class="col-xs-6 col-md-6"><?php echo $details[0]['admission'];?></div>     
            </div>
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
