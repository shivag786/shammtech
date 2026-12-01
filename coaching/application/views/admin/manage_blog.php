<div class="container-fluid">
    <div class="row row1">
        <div class="col-lg-12 col-sm-12 col-md-12" style="    height: 40px;
    background: #094e84b8;display:flex;justify-content:center;align-items:center;">
            <span class="text-light">Education | Manage Content</sapn>
        </div>
    </div>
</div>
<div class="container p-3 my-5 col-lg-12" style="box-shadow:0px 2px 3px 0px grey;background: white;">
    <div class="form-group row">
        <div class="col-md-12 col-sm-12 col-lg-12 text-right">
            <a href="<?php echo base_url(); ?>admin/blog" class="btn btn-dark">Create blog</a>
        </div>
    </div>
    <div class="row justify-content-center">
        <div class="col-md-12 table-responsive">
            <table class="table table-bordered text-center" id="datatable">
                <thead>
                    <tr>
                    <th>Serial no</th>
                    <th>Blog Title</th>
                    <th>Image</th>
                    <th>Date</th>
                    <th>Disable/inable</th>
                    <th>Edit</th>
                    <th>Delete Content</th>
                    <th>View Details</th>
                </tr>
                </thead>
                <tbody>
                <?php 
                    $getContent = $this->db->query('select * from blog')->result_array();
                    if(count($getContent) > 0)
                    {
                        foreach($getContent as $k=>$v)
                        {
                    ?>
                <tr>
                    <td><?= ++$k; ?></td>
                    <td><?= $v['name']; ?></td>
                    <td>
                        <img src="<?php echo base_url(); ?><?php echo $v['image']; ?>" style="width:100px;height:100px;">
                    </td>
                    <td>
                        <?php echo $v['date'];?>
                    </td>
                    <td>
                       <select class="form-control" onchange="updateStatus(this.value,<?php echo $v['id']; ?>)">
                            <option value="active">Inable</option>
                            <option value="inactive" <?php if($v['status'] == 'inactive'){ echo "selected"; } ?>>Disable</option>
                        </select>
                    
                    </td>
                    <td>
                        <a href="<?php echo base_url(); ?>admin/editblog/<?php echo $v['id']; ?>" class="btn btn-warning" title="Edit Content"><i class="fa fa-edit"></i></a>
                    </td>
                    <td>
                        <button  type="button" onclick="deletesubject(<?php echo $v['id']; ?>)" class="btn btn-danger btn-sm">Delete</button>
                    </td>
                    <td>
                        <a href="<?php echo base_url(); ?>admin/view_details/<?php echo $v['slug']??'N-a'; ?>" class="btn btn-warning ">View Details</a>
                    </td>
                </tr>
                <?php } }else{ ?>
                <tr>
                    <td colspan="6">No blog Created</td>
                </tr>
                <?php } ?>
                </tbody>
            </table>
        </div>
        <table>
            
        </table>
    </div>
</div>
<script src="//cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
    function deletesubject(id)
    {
        if(confirm('Are you sure you want to delete this content ?'))
        {
            let data = new FormData();
            data.append('id',id);
            $.ajax({
                type : "post",
                processData: false,
                contentType:false,
                url : "<?php echo base_url(); ?>admin/deleteblog",
                data : data,
                success : function(data){
                    let parse = JSON.parse(data);
                    if(parse.res == "success")
                    {
                      Swal.fire(
                        'Success',
                        'Selected Blog successfully deleted',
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

    // updatefunction
    function updateStatus(val,id)
    {
        $.ajax({
          type : "post",
          url : "<?php echo base_url(); ?>admin/updateblogStatus",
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
</script>