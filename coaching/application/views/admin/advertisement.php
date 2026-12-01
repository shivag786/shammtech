<div class="container-fluid">
    <div class="row">
        <div class="col-lg-12 col-sm-12 col-md-12" 
        style="height: 50px;background: #094e84b8;display:flex;justify-content:center;align-items:center;">
            <h5 class="text-light m-4">Add Pop up Advertisement.</h5>
        </div>
    </div>
</div>
<div class="container p-3 my-5 ">
    <div class="row">
        <!-- coloumn for heading 1 form  -->
        <div class="col-lg-12 mt-1">
            <div class="card">      
              <div class="card-body shadow">
                <h5 class="card-title">Create Advertisement </h5>
                <form id="postForm1" class="w-100" action="<?php echo base_url(); ?>admin/postadvertisement" method="post" enctype="multipart/form-data">
                    <div class="form-group row">
                        <div class="col-sm-6 col-md-6 col-lg-6">
                            <label class="h4 "><b>Url</b></label><br>
                            <input type="text" name="url" class="form-control"onchange="createSlug(this.value)" onkeypress="return blockSpecialChar(event)" >
                        </div>

                        <div class="col-sm-6 col-md-6 col-lg-6">
                                <label for="formFile" class="form-label"><b>Poster</b></label><br>
                                <input type="file" name="image" class="form-control"  type="file" id="formFile" >
                        </div>
                        
                        <div class="col-sm-6 col-md-6 col-lg-6 d-flex justify-content-center">
                          
                        </div>
                    </div>
                    <button type="submit" class="btn btn-primary">update Pop up</button>
                    </form>
                </div>
            </div>
        </div>
        <!-- end of colounm -->    
    </div>
    <div class="row">
        <!-- coloumn for heading 1 form  -->
        <div class="col-lg-8 mt-5">
            <div class="card">      
              <div class="card-body shadow">
                <h5 class="card-title"> Advertisement Table</h5>
                <div class="col-md-12 table-responsive">
            <table class="table table-bordered text-center" id="datatable">
                <thead>
                    <tr>
                    <th>Url</th>
                    <th>Image</th>
                    <th>Date</th>
                    <th>Disable/inable</th>
                </tr>
                </thead>
                <tbody>
                <?php 
                    $getContent = $this->db->query('select * from pop_up')->result_array();
                    if(count($getContent) > 0)
                    {
                        foreach($getContent as $k=>$v)
                        {
                    ?>
                <tr>
                    <!-- <td><?= ++$k; ?></td> -->
                    <td>
                        <a href="<?php echo  $v['url']; ?>" target="_blank"><?php echo  $v['url']; ?></a></td>
                    <td>
                        <img src="<?php echo base_url(); ?><?php echo $v['images']; ?>" style="width:100px;height:100px;">
                    </td>
                    <td>
                        <?php echo $v['Date'];?>
                    </td>
                    <td>
                       <select class="form-control" onchange="updateStatus(this.value,<?php echo $v['id']; ?>)">
                            <option value="active">Inable</option>
                            <option value="inactive" <?php if($v['status'] == 'inactive'){ echo "selected"; } ?>>Disable</option>
                        </select>
                    
                    </td>
                    <!-- <td>
                        <a href="<?php echo base_url(); ?>admin/editblog/<?php echo $v['id']; ?>" class="btn btn-warning" title="Edit Content"><i class="fa fa-edit"></i></a>
                    </td> -->
                    <!-- <td>
                        <a href="<?php echo base_url(); ?>admin/view_details/<?php echo $v['slug']; ?>" class="btn btn-warning ">View Details</a>
                    </td> -->
                </tr>
                <?php } }else{ ?>
                <tr>
                    <td colspan="6">No blog Created</td>
                </tr>
                <?php } ?>
                </tbody>
            </table>
        </div>
        

                </div>
            </div>
        </div>
        <!-- end of colounm -->
        <!-- coloumn for heading 1 form  -->
        <div class="col-lg-4 mt-5">
            <div class="card">      
                <div class="card-body shadow">
                    <h5 class="card-title">Recent Ads Pop up</h5>
                <?php $popup=$this->db->query('select * from pop_up ')->result_array();?>
                <a href="<?php echo $popup[0]['url']; ?>">
                    <img src="<?php echo $popup[0]['images'];?>" width="100%" class="rounded">
                </a>
            
                </div>
            </div>
        </div>
        <!-- end of colounm -->
        

     </div>
    
</div>
</div>
</div>
    <!-- end of first row  -->

    <!-- start of secound row -->
    </div>
    <!-- row for coloumn five -->
    <div class="row">
        <!-- coloumn for heading 5 form  --> <!-- end of heading 5 row -->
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
              toastr.success(' Add successfully');
               setTimeout(function()
                    {
                        location.href="<?php echo base_url();?>admin/advertisement";
                    },3000);          
            }else{   
              toastr.error('Something Went Wrong ?');
               setTimeout(location.reload(),10000);
            }
        }
    })
})
function updateStatus(val,id)
    {
        $.ajax({
          type : "post",
          url : "<?php echo base_url(); ?>admin/updatepopupStatus",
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
    // delete function
 
</script>