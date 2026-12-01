<?php $headings= $this->db->query('select *from dashboard')->result_array(); ?>
<div class="container-fluid">

    <div class="row row1">
        <div class="col-lg-12 col-sm-12 col-md-12" style="    height: 40px;
    background: #094e84b8;display:flex;justify-content:center;align-items:center;">
            <sapn class="text-light">Manage <?php echo $headings[0]['heading2']?></span>
        </div>
    </div>
</div>
<div class="container pgp-3 my-3 col-lg-12" style="box-shadow:0px 2px 3px 0px grey;background: white;">
    <div class="form-group row">
        <div class="col-md-12 col-sm-12 col-lg-12 text-right">
            <a href="<?php echo base_url(); ?>admin/create_subject" class="btn btn-dark">Create <?php echo $headings[0]['heading2']?></a>
        </div>
    </div>
    <div class="row justify-content-center">
        <div class="col-md-12 table-responsive">
            <table class="table table-bordered text-center"id="datatable">
                <thead>
                <tr>
                    <th>Edit </th>
                    <th>Serial No</th>
                    <th><?php echo $headings[0]['heading1']?> Name</th>
                    <th><?php echo $headings[0]['heading2']?> Name</th>
                    <th>Slug</th>
                    <th><?php echo $headings[0]['heading2']?> Price</th>
                    <th>Status</th>
                    <th>Delete </th>
                </tr>
                </thead>
                <tbody>
                <?php 
                    $getSubjects = $this->db->query('select * from subject order by Id desc')->result_array();
                    if(count($getSubjects) > 0)
                    {
                        foreach($getSubjects as $k=>$v)
                        {
                            $getClassName = $this->db->query('select * from class where Id='.$v['class'])->result_array();
                ?>
                <tr>
                         <td>
                            <button type="button"  class="btn btn-outline-primary btn-sm">
                               <a href="<?php echo base_url()?>admin/editsubject/<?php echo $v['Id']; ?>">edit</a>
                            </button>
                    </td>
                    <td><?= ++$k; ?></td>
                    <td><?= $getClassName[0]['className']; ?></td>
                    <td><?= $v['subjectName']; ?></td>
                    <td><?= $v['slug']; ?></td>
                    <td>
                        <?php echo $price = ($v['type']=="Free") ? "<a href='javascript:viod(0) ' class='btn btn-success'>free</a>" : $v['price'] ; ?></td>
                    <td class="text-center w-25">
                       
                       <select class="form-control" onchange="updateStatus(this.value,<?php echo $v['Id']; ?>)">
                            <option value="active">Publish</option>
                            <option value="inactive" <?php if($v['status'] == 'inactive'){ echo "selected"; } ?>>Disable</option>
                        </select>
                    </td>
                    <td>
                        <button  type="button" onclick="deletesubject(<?php echo $v['Id']; ?>)" class="btn btn-danger btn-sm">Delete</button>
                    </td>
                </tr>
                <?php } }else{ ?>
                <tr>
                    <td colspan="4">No Subjects Created</td>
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
    $('.deleteForm').on('submit',function(e)
    {
        e.preventDefault();
        if(confirm('Are You Sure You Want To Delete Class?'))
        {
            let data = $(this).serialize();
            $.ajax({
                url:$(this).attr('action'),
                data:data,
                type:$(this).attr('method'),
                success:function(res)
                {
                    toastr.success('Class Deleted Successfully');
                    location.reload();
                }
            })
        }else
        {
            return false;
        }
    })
</script>
<!-- delete button function  -->
<script src="//cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    function deletesubject(id)
    {
        if(confirm('Are you sure you want to delete the <?php echo $headings[0]['heading2']?>?'))
        {
            let data = new FormData();
            data.append('id',id);
            $.ajax({
                type : "post",
                processData: false,
                contentType:false,
                url : "<?php echo base_url(); ?>admin/deletesubject",
                data : data,
                success : function(data){
                    let parse = JSON.parse(data);
                    if(parse.res == "success")
                    {
                      Swal.fire(
                        'Success',
                        'Selected <?php echo $headings[0]['heading2']?> successfully deleted',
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
<!-- function for hide and show  -->
<script>
   function hideClass(id)
   {
    if(confirm('are you sure you want to hide the <?php echo $headings[0]['heading2']?>?'))
    {
         let data = new FormData();
            data.append('id',id);
        $.ajax({
            type : "post",
            processData: false,
            contentType:false,
            url : "<?php echo base_url(); ?>admin/hidesubject",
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
        if(confirm('are you sure you want to unhide the subject?'))
    {
         let data = new FormData();
            data.append('id',id);
        $.ajax({
            type : "post",
            processData: false,
            contentType:false,
            url : "<?php echo base_url(); ?>admin/showsubject",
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
        function updateStatus(val,id)
    {
        $.ajax({
          type : "post",
          url : "<?php echo base_url(); ?>admin/updateCourseStatus",
          dataType : "json",  
          data : {Id:id,status:val},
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

</script>