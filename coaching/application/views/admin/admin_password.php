<div class="container-fluid">
    <div class="row">
        <?php $admin=$this->db->query('select * from admin')->result_array(); ?>
        <div class="col-lg-12 col-sm-12 col-md-12" 
        style="height: 50px;background: #094e84b8;display:flex;justify-content:center;align-items:center;">
            <h5 class="text-light m-4">Change Admin Password</h5>
        </div>
    </div>
</div>
<div class="container p-3 my-5 col-lg-4" style="box-shadow:0px 2px 3px 0px grey;background: white;">
    <div class="row">
        <div class="col-md-12 col-sm-12 col-lg-12 text-right">
            <a href="<?php echo base_url(); ?>admin" class="btn btn-dark">Back To Dashboard</a>
        </div>
    </div>
    <div class="row justify-content-center">
        <form id="postForm" class="w-100" action="<?php echo base_url(); ?>admin/updateAdmin/<?php echo $admin[0]['Id'];?>" method="post" enctype="multipart/form-data">
            <div class="col-md-12">
                <div class="form-group row">
                    <div class="col-sm-12 col-md-12 col-lg-12">
                        <label class="h5 mt-3">Users ID</label><br>
                        <input type="text" id="className" name="userid" class="form-control" placeholder="Input userId" value="<?php echo $admin[0]['email'];?>">
                    </div>
                </div>
                <div class="form-group row">
                    <div class="col-sm-12 col-md-12 col-lg-12">
                        <label class="h5 mt-3">Admin Password </label><br>
                        <input type="text" name="password" class="form-control" placeholder="Input userId" value="<?php echo $admin[0]['password'];?>">
                    </div>
                </div>
            </div>
            <div class="form-group row">
                <div class="col-sm-12 col-md-12 col-lg-12 text-center">
                    <button type="submit" class="btn btn-primary">Update</button>
                    <button type="reset" class="btn btn-danger">Cancel</button>
                </div>
            </div>
        </form>
    </div>
</div>
<script>
	$('#postForm').on('submit',function(e)
    {
        e.preventDefault();
        let data = $(this).serialize();
        $.ajax({
            url:$(this).attr('action'),
            data:data,
            type:$(this).attr('method'),
            success:function(res)
            {
                let parse = JSON.parse(res);
                if(parse.status == 'success')
                {
                    toastr.success('Updated Admin Password & User ID');
                    setTimeout(function()
                    {
                        location.href="<?php echo base_url();?>admin/password";
                    },3000);         
                }else{
                    toastr.error('something went wrong ?');
                    $("#postForm")[0].reset();
                }
            }
        })
    })
</script>