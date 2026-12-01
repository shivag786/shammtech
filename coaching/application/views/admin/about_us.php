<div class="container-fluid">
    <div class="row">
        <div class="col-lg-12 col-sm-12 col-md-12" 
        style="height: 40px;background: #094e84b8;display:flex;justify-content:center;align-items:center;">
            <h5 class="text-light m-4">General settings</h5>
        </div>
    </div>
</div>
<div class="container p-3 my-5 ">
    <div class="row">
        <!-- coloumn for about us form  -->
        <div class="col-lg-7">
            <div class="card">
              
              <div class="card-body shadow">
                <h6 class="card-title">Edit General Changes</h6>
                <!-- about form start -->
                <?php
                  $getchanges= $this->db->query('select *from about_us')->result_array();
                  
                ?>
                <form id="postForm" class="w-100" action="<?php echo base_url(); ?>admin/change_general" method="post" enctype="multipart/form-data">
                    <div class="col-md-12">
                        <div class="form-group row">
                          <!-- <div class="col-sm-6 col-md-6 col-lg-6 mb-3">
                                    <label for="formFile" class="form-label">Logo</label><br>
                                    <input type="file" name="logo" class="form-control"  type="file" id="formFile" required>
                            </div>
                            <div class="col-sm-6 col-md-6 col-lg-6 d-flex justify-content-center">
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
                            </div> -->
                            <!-- chnages logo change option -->
                            <div class="col-sm-6 col-md-6 col-lg-6">
                                    <label class="h5 mt-3">Contact 1</label><br>
                                    <input type="text" name="contact1" class="form-control"value="<?php echo $getchanges[0]['contact1'] ?>">
                            </div>
                            <div class="col-sm-6 col-md-6 col-lg-6">
                                    <label class="h5 mt-3">Contact 2</label>
                                    <small>What'sapp Number</small><br>
                                    <input type="text" name="contact2" class="form-control" value="<?php echo $getchanges[0]['contact2']?>">
                            </div>
                        </div>
                        <div class="form-group row">
                            <div class="col-sm-12 col-md-12 col-lg-12">
                                <label class="h5 mt-3">Email Id</label><br>
                                <input type="text" name="email" class="form-control" placeholder="Email Address" value="<?php echo $getchanges[0]['email']?>">
                            </div>
                            <div class="col-sm-12 col-md-12 col-lg-12">
                                <label class="h5 mt-3">Office Address</label><br>
                                <textarea type="text" name="address" class="form-control" ><?php echo $getchanges[0]['address']?></textarea>
                            </div>
                            <div class="col-sm-12 col-md-12 col-lg-12">
                                <label class="h5 mt-3">About Us</label><br>
                                <textarea type="text" name="about" class="form-control "><?php echo $getchanges[0]['about']?></textarea>
                            </div>
                        </div>
                    </div>
                        <button type="submit" class="btn btn-primary">Save Changes</button>
                        <button type="reset" class="btn btn-danger">Cancel</button>        
                </form>
                <!-- about form end -->
                <!-- <button href="#" class="btn btn-primary">Go somewhere</button> -->
              </div>
            </div>
        </div>
        <!-- end coloum form about us -->
        <!-- social media link -->
        <div class="col-lg-5">
            <div class="card">
                <div class="card-body">
                  <h5 class="card-title">Social Media link</h5>
                  <?php
                  $link =$this->db->query('select * from link')->result_array(); 
                  ?>
                  <form id="postForm2" class="w-100 ml-1 form-group" action="<?php echo base_url(); ?>admin/changes_link" method="post" enctype="multipart/form-data">
                    <div class="row">
                      <div class="col-md-12 col-lg-12 col-sm-12 mb-2">
                        <label class="ml-2">Facebook</label>
                        <input type="text" name="facebook" class="form-control" value="<?php echo $link[0]['facebook']; ?>">
                      </div>
                      <div class="col-md-12 col-lg-12 col-sm-12 mb-2">
                        <label class="ml-2">Instagram</label>
                        <input type="text" name="instagram" class="form-control" value="<?php echo $link[0]['instagram']; ?>">
                      </div>
                      <div class="col-md-12 col-lg-12 col-sm-12 mb-2">
                        <label class="ml-2">Youtude Channel</label>
                        <input type="text" name="pintrest" class="form-control" value="<?php echo $link[0]['pintrest']; ?>">
                      </div>
                      <!-- <div class="col-md-12 col-lg-12 col-sm-12 mb-2">
                        <label class="ml-2">Facebook</label>
                        <input type="text" name="facebook" class="form-control" placeholder="Facebook link">
                      </div> -->
                    </div>
                     <button  type="sumbit" class="btn btn-primary">Save Changes</button>
                  </form>
                </div>
            </div>
        </div>
        <!-- social media link -->
    </div>
</div>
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
                   setTimeout(location.reload('".base_url()."admin/about'),5000);
                    
                }else
                {   
                  toastr.success('updated');
                   setTimeout(location.reload('".base_url()."admin/about'),5000);
                }
            }
        })
    })
</script>
<script>
    $('#postForm2').on('submit',function(e)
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
                if(parse.status == 'success')
                {
                  toastr.success('Add General');
                    $("#postForm2")[0].reload();
                    
                }else
                {   
                  toastr.success('updated');
                  $("#postForm2")[0].reload();
                }
            }
        })
    })
</script>
