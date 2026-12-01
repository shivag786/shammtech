<div class="container-fluid">
        <?php $headings= $this->db->query('select *from dashboard')->result_array(); ?>
    <div class="row">
        <div class="col-lg-12 col-sm-12 col-md-12" style="    height: 40px;
    background: #094e84b8;display:flex;justify-content:center;align-items:center;">
            <span class="text-light">Manage <?php echo $headings[0]['heading1']?></span>
        </div>
    </div>
</div>
<div class="container p-3 my-5 col-lg-6" style="box-shadow:0px 2px 3px 0px grey;background: white;">
    <div class="form-group row">
        <div class="col-md-12 col-sm-12 col-lg-12 text-right">
            <a href="<?php echo base_url(); ?>admin/create_class" class="btn btn-dark">Create <?php echo $headings[0]['heading1']?></a>
        </div>
    </div>
    <div class="row justify-content-center">
        <div class="col-md-12 table-responsive">
            <table class="table table-bordered text-center" id="datatable">
                <thead>
                    <tr>
                    <th>Edit </th>
                    <th>Serial No</th>
                    <th>Title Name</th>
                    <th>Slug</th>
                    <!-- <th>Status  </th> -->
                    <th>Delete Title</th>
                    </tr>
                </thead>
                <tbody>
                <?php 
                    $getClasses = $this->db->query('select * from class')->result_array();
                    if(count($getClasses) > 0)
                    {
                        foreach($getClasses as $k=>$v)
                        {
                ?>
                <tr>
                   <!-- edit button -->
                         <td>
                            <button type="button"  class="btn btn-outline-primary btn-sm">
                               <a href="<?php echo base_url()?>admin/editclass/<?php echo $v['Id']; ?>">edit</a>
                            </button>
                    </td>
                    <td><?= ++$k; ?></td>
                        
                    <td><?= $v['className']; ?></td>
                    <td><?= $v['slug']; ?></td>
                    <!-- <td>
                       
                        <?php 
                            if($v['status']==1)
                            {
                        ?>
                        <button  type="button" onclick="hideClass(<?php echo $v['Id']; ?>)" class="btn btn-warning btn-sm">Hide Class</button>
                            <?php }else{?>
                         <button  type="button" onclick="showClass(<?php echo $v['Id']; ?>)" class="btn btn-success btn-sm">show Class</button>
                        <?php } ?>
                    </td> -->
                    <td>
                         <button  type="button" onclick="deleteClass(<?php echo $v['Id']; ?>)" class="btn btn-danger btn-sm">Delete</button>
                    </td>
                    <!--<td>-->
                        <!-- <form class="deleteForm" method="post" action="<?php echo base_url(); ?>admin/deleteClass"> -->
                    <!--        <input type="hidden" name="Id" value="<?php echo $value['Id']; ?>">-->
                    <!--        <button class="btn btn-danger" title="Delete"><i class="fa fa-trash"></i></button>-->
                    <!--    </form>-->
                    <!--</td>-->
                </tr>
                <?php } }else{ ?>
                <tr>
                    <td colspan="6">No Classes Created</td>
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