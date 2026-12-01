<div class="container-fluid">
    <div class="row">
        <div class="col-lg-12 col-sm-12 col-md-12" 
        style="height: 50px;background: #094e84b8;display:flex;justify-content:center;align-items:center;">
            <h5 class="text-light m-4">Entrance Form.</h5>
        </div>
    </div>
</div>
<div class="container p-3 my-5 ">
    <div class="row">
        <!-- coloumn for heading 1 form  -->
        <div class="col-lg-12 mt-1">
            <div class="card">
              
              <div class="card-body shadow">
                <h5 class="card-title">Site Settings</h5>
                <!-- about form start -->
                <?php
                  $getchanges= $this->db->query('select *from exam_from')->result_array();
                ?>
                <form id="postForm1" class="w-100" action="<?php echo base_url(); ?>admin/updateform" method="post" enctype="multipart/form-data">
                    <div class="form-group row">
                        
                        <div class="col-sm-12 col-md-6 col-lg-6">
                            <label class="h4 mt-1">Form Name</label><br>
                            <input type="text" name="heading" class="form-control"  value="<?php echo $getchanges[0]['heading']?>">
                        </div>
                        
                        <div class="col-sm-12 col-md-6 col-lg-6">
                            <label class="h4 mt-1">Title</label><br>
                            <input type="text" name="title" class="form-control"  value="<?php echo $getchanges[0]['exam_form_title']?>">
                        </div>
                        
                    </div>
                    <button type="submit" class="btn btn-primary">Add Now</button>
                            
                </form>
                <!-- about form end -->
                <!-- <button href="#" class="btn btn-primary">Go somewhere</button> -->
              </div>
            </div>
        </div>
              </div>
            </div>
        </div>
        
        <!-- end of colounm -->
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
              toastr.success(' Successfully updated');
              setTimeout(function()
                    {
                        location.href="<?php echo base_url();?>admin/form";
                    },2000);         
            
               // setTimeout(location.reload('".base_url()."admin/manage_front'),5000);            
            }else{   
              toastr.error(parse.message);
               // setTimeout(location.reload('".base_url()."admin/manage_front'),5000);
            }
        }
    })
})
</script>
