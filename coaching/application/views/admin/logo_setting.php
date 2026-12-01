<div class="container-fluid">
    <div class="row">
        <div class="col-lg-12 col-sm-12 col-md-12" 
        style="height: 40px;background: #094e84b8;display:flex;justify-content:center;align-items:center;">
            <h5 class="text-light m-4">Logo Managements</h5>
        </div>
    </div>
</div>
<div class="container p-3 my-5 ">
    <div class="row">
        <!-- coloumn for about us form  -->
        <div class="col-lg-7">
            <div class="card">
              
              <div class="card-body shadow">
                <h6 class="card-title"></h6>
                <!-- about form start -->
                <?php
                  $getchanges= $this->db->query('select *from about_us')->result_array();
                  
                ?>
                <form id="postForm" class="w-100" action="<?php echo base_url(); ?>admin/change_logo" method="post" enctype="multipart/form-data">
                    <div class="col-md-12">
                        <div class="form-group row">
                          <div class="col-sm-6 col-md-6 col-lg-6 mb-3">
                                    <label for="formFile" class="form-label">Logo</label><br>
                                    <input type="file" name="logo" class="form-control"  type="file" id="formFile" required>
                            </div>
                            <div class="col-sm-6 col-md-6 col-lg-6 d-flex justify-content-center mb-3">
                              <?php if ($getchanges[0]['logo']=='') {?>
                                 
                                <?php }else{?>
                                 <img id="logo" src="<?php echo base_url(); ?><?php echo $getchanges[0]['logo'];?>"style=" width:7rem;" class="img-thumbnail">
                                <?php }?>
                            </div>
                            <div class="col-sm-6 col-md-6 col-lg-6 mb-3">
                                    <label for="formFile" class="form-label">Favicon</label><br>
                                    <input type="file" name="favicon" class="form-control"  type="file" id="formFile" required>
                            </div>
                            <div class="col-sm-6 col-md-6 col-lg-6 d-flex justify-content-center">
                              <?php if ($getchanges[0]['favicon']=='') {?>
                                  <p></p>
                                <?php }else{?>
                             
                                  <img  id="favicon" src="<?php echo base_url()?><?php echo $getchanges[0]['favicon']; ?>" style="width:6rem;" class="img-thumbnail"
                                  target="_blank">
                                <?php }?>
                            </div>
                        </div>
                        <button type="submit" class="btn btn-primary">Save Changes</button>
                    </div>
                </form>
              </div>
            </div>
        </div>
        
    </div>
</div>
<!-- script src="//cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>

    $('#postForm').on('submit',function(e)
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
                  toastr.success('Add General');
                   
                    
                }else
                {   
                  toastr.success('updated');
                   
                }
            }
        })
    })
</script>
 -->