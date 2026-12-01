<div class="container-fluid">
    <div class="row">
        <div class="col-lg-12 col-sm-12 col-md-12" 
        style="height: 40px;background: #094e84b8;display:flex;justify-content:center;align-items:center;">
            <h5 class="text-light m-4">Payments settings</h5>
        </div>
    </div>
</div>
<div class="container p-3 my-5 ">
    <div class="row">
        <!-- coloumn for about us form  -->
        <div class="col-lg-6">
            <div class="card">
              
              <div class="card-body shadow">
                <h5 class="card-title">Pay U Money</h5>
                <?php
                    $value1=$this->db->query('select * from pay_u_money')->result_array();
                ?>
                <form id="postForm" class="form-group"action="<?php echo base_url(); ?>admin/payu"
                method="post" enctype="multipart/form-data">
                    <div class="row">
                        <div class="col-md-4">
                            <label>Status</label>
                        </div>
                        <div class="col-md-4">
                            <input <?php if($value1[0]['status'] == 'active'){ echo "checked"; } ?> type="radio" name="status" value="active">
                            <label>Enable</label>
                        </div>
                        <div class="col-md-4">
                            <input  <?php if($value1[0]['status'] == 'inactive'){ echo "checked"; } ?> type="radio" name="status" value="inactive"  >
                            <label>Disable</label>
                        </div>
                    </div>
                    <label>api Key</label>
                    <input type="text" name="api_key" class="form-control" required value="<?php echo $value1[0]['api_key'];?>"><br>
                    <label>Secret Key</label>
                    <input type="text" name="secret_key" class="form-control" required value="<?php echo $value1[0]['secret_key'];?>"><br>
                    <label>merchant key</label>
                    <input type="text" name="merchant_key" class="form-control" required value="<?php echo $value1[0]['merchant_key'];?>">
                    <button  type="submit"class="btn btn-primary mt-3">Save Changes</button>
                </form>
              </div>
            </div>
        </div>
        <!-- end coloum form about us -->
        <!-- social media link -->
        <div class="col-lg-6">
            <div class="card">
                <div class="card-body">
                    <h5 class="card-title">Razor Pay</h5>
                    <?php
                        $value=$this->db->query('select * from razorpay')->result_array();
                     ?>
                    <form id="postForm1" class="form-group" action="<?php echo base_url(); ?>admin/Razorpay"
                    method="post" enctype="multipart/form-data">
                    <div class="row">
                        <div class="col-md-4">
                            <label>Status</label>
                        </div>
                                                <div class="col-md-4">
                                                    <input <?php if($value[0]['status'] == 'active'){ echo "checked"; } ?>  type="radio" name="status" value="active">
                                                    <label>Enable</label>
                                                </div>
                                                <div class="col-md-4">
                                                    <input <?php if($value[0]['status'] == 'inactive'){ echo "checked"; } ?> type="radio" name="status" value="inactive" >
                                                    <label>Disable</label>
                                                </div>
                                        </div>
                                            <label>api Key</label>
                                            <input type="text" name="api_key" class="form-control" value="<?php echo $value[0]['api_key'];?>"><br>
                                            <label>Secret Key</label>
                                            <input type="text" name="secret_key" class="form-control" value="<?php echo $value[0]['secret_key'];?>">
                                             <br>
                                            <label>merchant key</label>
                                            <input type="text" name="merchant_key" class="form-control" required value="<?php echo $value[0]['merchant_key'];?>">
                                            <button  type="submit" class="btn btn-primary mt-3">Save Changes</button>
                    </form>
                </div>
            </div>
        </div>
        <!-- social media link -->
    </div>
</div>
<script src="//cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="//cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
$('#postForm').on('submit',function(e)
    {
        e.preventDefault();
        let data = new FormData(this);
        $.ajax({
            url:$(this).attr('action'),
            data:data,
            processData:false,
            contentType:false,
            type:$(this).attr('method'),
            success:function(res)
            {
                let parse = JSON.parse(res);
                if(parse.status == 'success')
                {
                    toastr.success('Successfully instert');
                    $("#postForm")[0].reset();
                }else
                {
                    toastr.success(' Successfully update pay u money ');
                    setTimeout(reloadpage,2000); 
                    $("#postForm")[0].reset();
                }
            }
        })
    })

</script>

<!-- razorpay -->
<script>
$('#postForm1').on('submit',function(e)
    {
        e.preventDefault();
        let data = new FormData(this);
        $.ajax({
            url:$(this).attr('action'),
            data:data,
            processData:false,
            contentType:false,
            type:$(this).attr('method'),
            success:function(res)
            {
                let parse = JSON.parse(res);
                if(parse.status == 'success')
                {
                    toastr.success(' Successfully update Razorpay ');
                    setTimeout(function()
                    {
                        location.href="<?php echo base_url();?>admin/payment_gateways";
                    },3000);         
            
                    // setTimeout(reloadpage,2000);  
                    // $("#postForm")[0].reset();
                }else
                {

                    toastr.error('something went worng');
                    $("#postForm")[0].reset();
                }
            }
        })
    })

</script>
 