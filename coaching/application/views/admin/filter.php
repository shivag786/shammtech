<div class="container-fluid">
    <div class="row">
        <div class="col-lg-12 col-sm-12 col-md-12" 
        style="height: 50px;background: #094e84b8;display:flex;justify-content:center;align-items:center;">
            <h5 class="text-light m-4">Filters Management</h5>
        </div>
    </div>
</div>
<div class="container p-3 my-5 ">
    <div class="row">
        <!-- coloumn for heading 1 form  -->
        <div class="col-lg-6 mt-1">
            <div class="card">
              
                <div class="card-body shadow">
                    <h5 class="card-title"></h5>
                    <!-- about form start -->
                    <?php
                        $getchanges= $this->db->query('select *from seo')->result_array();   
                    ?>
                    <form id="postForm1" class="w-100" action="<?php echo base_url(); ?>admin/filters"
                    method="post" enctype="multipart/form-data">
                        <div class="form-group row">
                            <div class="col-sm-12 col-md-12 col-lg-12">
                                <label class="h4 mt-3">Filter Name</label><br>
                                <input type="text" name="filter" class="form-control" placeholder="filter">
                            </div>      
                        </div>
                        <button type="submit" class="btn btn-primary">Save Changes</button>   
                    </form>
                </div>
            </div>
        </div>
        <!-- hello -->
        <div class="col-lg-6 mt-1">
            <div class="card">  
                <div class="card-body shadow">
                    <div class="table-responsive">
            <table class="table table-bordered text-center" id="datatable">
                <thead>
                    <tr>
                    <th>Serial no</th>    
                    <th>Title Name</th>
                    <th>Delete Title</th>
                    </tr>
                </thead>
                <tbody>
                <?php 
                    $getClasses = $this->db->query('select * from filters')->result_array();
                    if(count($getClasses) > 0)
                    {
                        foreach($getClasses as $k=>$v)
                        {
                ?>
                <tr>
                   <!-- edit button -->
                    <td><?= ++$k; ?></td>
                    <td><?= $v['filter_name']; ?></td>
                    <td>
                         <button  type="button" onclick="deleteClass(<?php echo $v['id']; ?>)" class="btn btn-danger btn-sm">Delete</button>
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
                    <td colspan="4">No filters Created</td>
                </tr>
                <?php } ?>
            </tbody>
            </table>
        </div>
        <table>
            
        </table>
    </div>
                
                </div>
            </div>
        </div>
        
    </div>
</div>
<script src="//cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
$('#postForm1').on('submit',function(e)
{
    e.preventDefault();
    let data = new FormData(this);
    $.ajax({
        url:$(this).attr('action'),
        data:data,
        processData:false,
        cache:false,
        contentType:false,
        type:$(this).attr('method'),
        success:function(res)
        {
            let parse = JSON.parse(res);
            console.log(parse);
            if(parse.status == 'success')
            {
              toastr.success(' Successfully');
               $("#postForm1")[0].reset();
               setTimeout(location.reload(),10000); 
               // setTimeout(location.reload('".base_url()."admin/manage_front'),5000);            
            }else{   
              toastr.error('something went wrong ');
              setTimeout(location.reload(),5000); 
               // setTimeout(location.reload('".base_url()."admin/manage_front'),5000);
            }
        }
    })
})
function deleteClass(id)
    {
        if(confirm('Are you sure you want to delete this filter?'))
        {
            let data = new FormData();
            data.append('id',id);
            $.ajax({
                type : "post",
                processData: false,
                contentType:false,
                url : "<?php echo base_url(); ?>admin/deletefilter",
                data : data,
                success : function(data){
                    let parse = JSON.parse(data);
                    if(parse.res == "success")
                    {
                      Swal.fire(
                        'Success',
                        'Selected filter successfully deleted',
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
