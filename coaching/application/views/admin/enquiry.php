<div class="container-fluid">
        <?php $headings= $this->db->query('select *from dashboard')->result_array(); ?>
    <div class="row">
        <div class="col-lg-12 col-sm-12 col-md-12" style="    height: 40px;
    background: #094e84b8;display:flex;justify-content:center;align-items:center;">
            <span class="text-light">Stundet Enquiries</span>
        </div>
    </div>
</div>
<div class="container p-3 my-5 col-lg-11" style="box-shadow:0px 2px 3px 0px grey;background: white;">
    <div class="form-group row">
        <div class="col-md-12 col-sm-12 col-lg-12 text-right">
            <a href="<?php echo base_url(); ?>admin" class="btn btn-dark">Go to Dashboard </a>
        </div>
    </div>
    <div class="row">
        <h4 class="p-4">Enquiry Related Offline Courses</h4>
    </div>
    <div class="row justify-content-center">
        <div class="col-md-12 table-responsive">
            <table class="table table-bordered text-center" id="datatable">
                <thead>
                    <tr>
                    <th>Offl    ine Course</th>
                    <th>New Stundent Name</th>
                    <th>Email Address</th>
                    <th>Phone Number</th>
                    <!-- <th>Status  </th> -->
                    <th>Queries</th>
                    <th>Time & Dates</th>
                    </tr>
                </thead>
                <tbody>
                <?php 
                    $getClasses = $this->db->query('select * from queries where course_id!="null"')->result_array();
                    if(count($getClasses) > 0)
                    {
                        foreach($getClasses as $k=>$v)
                        {
                ?>
                <tr>
                    <?php $courseName=$this->db->query('select * from frenchise_details where id="'.$v['course_id'].'"')->result_array();  ?>
                    <td><?php echo $courseName[0]['name']; ?></td>
                    <td><?= $v['name']; ?></td>
                    <td><?= $v['email_id']; ?></td>
                     <td><?= $v['phoneNumber']; ?></td>
                    <td><?= $v['other_queries']; ?></td>
                    <td><?php echo  $v['date_time']; ?></td>
                </tr>
                <?php } }else{ ?>
                <tr>
                    <td colspan="6">No Queries</td>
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
   function hideClass(id)
   {
    if(confirm('are you sure you want to hide the <?php echo $headings[0]['heading1']?>?'))
    {
         let data = new FormData();
            data.append('id',id);
        $.ajax({
            type : "post",
            processData: false,
            contentType:false,
            url : "<?php echo base_url(); ?>admin/hideclass",
            data : data,
            success : function(data){
            let parse = JSON.parse(data);
            if(parse.res == "success")
                {
                    Swal.fire(
                        'Success',
                        'successfully Status has been changed.',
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
// fuinction for showClass
function showClass(id)
   {
    if(confirm('are you sure you want to unhide the <?php echo $headings[0]['heading1']?> ?'))
    {
         let data = new FormData();
            data.append('id',id);
        $.ajax({
            type : "post",
            processData: false,
            contentType:false,
            url : "<?php echo base_url(); ?>admin/showclass",
            data : data,
            success : function(data){
            let parse = JSON.parse(data);
            if(parse.res == "success")
                {
                    Swal.fire(
                        'Success',
                        'successfully Status has been changed.',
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
</script>

<script>
    function deleteClass(id)
    {
        if(confirm('Are you sure you want to delete the <?php echo $headings[0]['heading1']?> ?'))
        {
            let data = new FormData();
            data.append('id',id);
            $.ajax({
                type : "post",
                processData: false,
                contentType:false,
                url : "<?php echo base_url(); ?>admin/deleteclass",
                data : data,
                success : function(data){
                    let parse = JSON.parse(data);
                    if(parse.res == "success")
                    {
                      Swal.fire(
                        'Success',
                        'Selected <?php echo $headings[0]['heading1']?> successfully deleted',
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
<script src="//cdn.jsdelivr.net/npm/sweetalert2@11"></script>