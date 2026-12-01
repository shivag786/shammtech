<div class="container-fluid">
    <div class="row">
        <div class="col-lg-12 col-sm-12 col-md-12" 
        style="height: 50px;background: #094e84b8;display:flex;justify-content:center;align-items:center;">
            <h5 class="text-light m-4">Home Page Management.</h5>
        </div>
    </div>
</div>
<div class="container p-3 my-5 ">
    <div class="row">
        <!-- coloumn for heading 1 form  -->
        <div class="col-lg-6 mt-1">
            <div class="card">
              
              <div class="card-body shadow">
                <h5 class="card-title">Heading 1</h5>
                <!-- about form start -->
                <?php
                  $getchanges= $this->db->query('select *from home_page')->result_array();
                  
                ?>
                <form id="postForm1" class="w-100" action="<?php echo base_url(); ?>admin/homepage1" method="post" enctype="multipart/form-data">
                    <div class="form-group row">
                        <div class="col-sm-12 col-md-12 col-lg-12">
                            <label class="h4 mt-3">Heading 1</label><br>
                            <input type="text" name="heading1" class="form-control"  value="<?php echo $getchanges[0]['heading1']?>">
                        </div>
                        <div class="col-sm-12 col-md-12 col-lg-12">
                            <label class="h5 mt-3">Paragraph</label><br>
                            <textarea type="text" name="pragraph1" class="form-control" ><?php echo $getchanges[0]['paragraph1']?></textarea>
                        </div>                
                        <div class="col-sm-6 col-md-6 col-lg-6 mb-3">
                                <label for="formFile" class="form-label">image</label><br>
                                <input type="file" name="image1" class="form-control"  type="file" id="formFile" >
                        </div>
                        <div class="col-sm-6 col-md-6 col-lg-6 d-flex justify-content-center">
                          <?php if ($getchanges[0]['image1']=='') {?>
                                 
                            <?php }else{?>
                             <img id="logo" src="<?php echo base_url(); ?><?php echo $getchanges[0]['image1'];?>"style=" width:7rem;" class="img-thumbnail mt-3">
                                <?php }?>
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
        <!-- end of colounm -->
        <div class="col-lg-6 mt-1">
            <div class="card">
              
              <div class="card-body shadow">
                <h5 class="card-title">Heading 2</h5>
                <!-- about form start -->
                <?php
                  $getchanges= $this->db->query('select *from home_page')->result_array();
                  
                ?>
                <form id="postForm2" class="w-100" action="<?php echo base_url(); ?>admin/homepage2" method="post" enctype="multipart/form-data">
                    <div class="form-group row">
                        <div class="col-sm-12 col-md-12 col-lg-12">
                            <label class="h4 mt-3">Heading 2</label><br>
                            <input type="text" name="heading2" class="form-control"value="<?php echo $getchanges[0]['heading2']?>">
                        </div>
                        <div class="col-sm-12 col-md-12 col-lg-12">
                            <label class="h5 mt-3">Paragraph</label><br>
                            <textarea type="text" name="paragraph2" class="form-control" ><?php echo $getchanges[0]['paragraph2']?></textarea>
                        </div>                
                        <div class="col-sm-6 col-md-6 col-lg-6 mb-3">
                                <label for="formFile" class="form-label">image</label><br>
                                <input type="file" name="image2" class="form-control"  type="file" id="formFile">
                        </div>
                        <div class="col-sm-6 col-md-6 col-lg-6 d-flex justify-content-center">
                          <?php if ($getchanges[0]['image2']=='') {?>
                                 
                            <?php }else{?>
                             <img id="logo" src="<?php echo base_url(); ?><?php echo $getchanges[0]['image2'];?>"style=" width:7rem;"
                              class="img-thumbnail mt-3">
                                <?php }?>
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
        <!-- end fo heading 2 coloumn  -->
    </div>
    <!-- end of first row  -->

    <!-- start of secound row -->
    <div class="row mt-4">
        <!-- coloumn for heading 1 form  -->
        <div class="col-lg-6">
            <div class="card">
              
              <div class="card-body shadow">
                <h5 class="card-title">Heading 3</h5>
                <!-- about form start -->
                <?php
                  $getchanges= $this->db->query('select *from home_page')->result_array();
                  
                ?>
                <form id="postForm3" class="w-100" action="<?php echo base_url(); ?>admin/homepage3" method="post" enctype="multipart/form-data">
                    <div class="form-group row">
                        <div class="col-sm-12 col-md-12 col-lg-12">
                            <label class="h4 mt-3">Heading 3</label><br>
                            <input type="text" name="heading3" class="form-control" value="<?php echo $getchanges[0]['heading3']?>">
                        </div>
                        <div class="col-sm-12 col-md-12 col-lg-12">
                            <label class="h5 mt-3">Paragraph</label><br>
                            <textarea type="text" name="paragraph3" class="form-control" ><?php echo $getchanges[0]['paragraph3']?></textarea>
                        </div>                
                        <div class="col-sm-6 col-md-6 col-lg-6 mb-3">
                                <label for="formFile" class="form-label">image</label><br>
                                <input type="file" name="image3" class="form-control"  type="file" id="formFile">
                        </div>
                        <div class="col-sm-6 col-md-6 col-lg-6 d-flex justify-content-center">
                          <?php if ($getchanges[0]['image3']=='') {?>
                                 
                            <?php }else{?>
                             <img id="logo" src="<?php echo base_url(); ?><?php echo $getchanges[0]['image3'];?>"style=" width:7rem;" class="img-thumbnail mt-4">
                                <?php }?>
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
        <!-- end of colounm -->
        <div class="col-lg-6">
            <div class="card">
              
              <div class="card-body shadow">
                <h5 class="card-title">Heading 4</h5>
                <!-- about form start -->
                <?php
                  $getchanges= $this->db->query('select *from home_page')->result_array();
                  
                ?>
                <form id="postForm4" class="w-100" action="<?php echo base_url(); ?>admin/homepage4" method="post" enctype="multipart/form-data">
                    <div class="form-group row">
                        <div class="col-sm-12 col-md-12 col-lg-12">
                            <label class="h4 mt-3">Heading 4</label><br>
                            <input type="text" name="heading4" class="form-control" value="<?php echo $getchanges[0]['heading4']?>">
                        </div>
                        <div class="col-sm-12 col-md-12 col-lg-12">
                            <label class="h5 mt-3">Paragraph</label><br>
                            <textarea type="text" name="paragraph4" class="form-control" ><?php echo $getchanges[0]['paragraph4']?></textarea>
                        </div>                
                        <div class="col-sm-6 col-md-6 col-lg-6 mb-3">
                                <label for="formFile" class="form-label">image</label><br>
                                <input type="file" name="image4" class="form-control"  type="file" id="formFile">
                        </div>
                        <div class="col-sm-6 col-md-6 col-lg-6 d-flex justify-content-center">
                          <?php if ($getchanges[0]['image4']=='') {?>
                                 
                            <?php }else{?>
                             <img id="logo" src="<?php echo base_url(); ?><?php echo $getchanges[0]['image4'];?>"style=" width:7rem;" class="img-thumbnail mt-4">
                                <?php }?>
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
        <!-- end fo heading 2 coloumn  -->
    </div>
    <!-- row for coloumn five -->
    <div class="row">
        <div class="col-lg-6 mt-3">
            <div class="card">
              
              <div class="card-body shadow">
                <h5 class="card-title"></h5>
                <!-- about form start -->
                <?php
                  $getchanges= $this->db->query('select *from frenchise_details')->result_array();
                  
                ?>
                <form id="postForm5" class="w-100" action="<?php echo base_url(); ?>admin/sliderphoto" method="post" enctype="multipart/form-data">
                    <div class="form-group row">
                        <div class="col-sm-12 col-md-12 col-lg-12 mb-3">
                                <label for="formFile" class="form-label">banner Images</label><br>
                                <input type="file" name="bannerImages" class="form-control"  type="file" required>
                                <small>Instert minnum 4 Photo</small>
                                
                        </div>
                        
                    </div>
                    <button type="submit" class="btn btn-primary">Save Now</button>
                    
                </form>
            </div>
            </div>
        </div>


        <div class="col-lg-6 mt-3">
            <div class="card " style=" height: 350px;">
              
              <div class="card-body shadow table-responsive">
                <h5 class="card-title"></h5>
                <!-- about form start -->
                <table class="table table-bordered text-center" id="datatable"  height="100px">
                <thead>
                    <tr>
                        <th class="text-left pl-4">Gallery photo</th>
                        <th class="text-center" width="20%">Action</th>
                    </tr>
                </thead>
                <tbody>
                <?php
                    $getphot = $this->db->query('SELECT * FROM  heading_gallery')->result_array();
                    if(count($getphot) > 0)
                    {
                        foreach($getphot as $key=>$dataGallery)
                        {
                ?>
                <tr>
                    <td class="pl-4">
                        <img src="<?php echo base_url()?><?php echo $dataGallery['image']; ?>"width="40%"></td>
                    <td class="text-center w-25 align-middle ">
                        <button type="button" onclick="deleteClass(<?php echo $dataGallery['id']; ?>)"   class="btn btn-danger btn-sm">
                            Delete
                        </button>
                    </td>
                </tr>
                <?php } }else{ ?>
                    <tr>
                        <td colspan="9">No photo inserted</td>
                    </tr>
                <?php } ?>
                </tbody>
            </table>
            </div>
            </div>
        </div>
    </div>
    <div class="row">
        <h3> About Us Page Section .</h3>
    </div>
    <div class="row">
        <div class="col-lg-6 mt-3">
            <div class="card">
              
              <div class="card-body shadow">
                <h5 class="card-title"></h5>
                <!-- about form start -->
                <?php $getchanges= $this->db->query('select *from about')->result_array();?>
                <form id="postForm6" class="w-100" action="<?php echo base_url(); ?>admin/postabout_us" method="post" enctype="multipart/form-data">
                    <div class="form-group row">
                        <div class="col-sm-12 col-md-12 col-lg-12">
                            <label class="h4 mt-3">About Us Heading</label><br>
                            <input type="text" name="heading" class="form-control"  value="<?php echo $getchanges[0]['heading']?>">
                        </div>
                        <div class="col-sm-12 col-md-12 col-lg-12">
                            <label class="h5 mt-3">Paragraph</label><br>
                            <textarea type="text" name="pragraph" class="form-control" ><?php echo $getchanges[0]['paragraph']?></textarea>
                        </div>                
                        <div class="col-sm-6 col-md-6 col-lg-6 mb-3 mt-2">
                                <label for="formFile" class="form-label">image</label><br>
                                <input type="file" name="image" class="form-control"  type="file" id="formFile" >
                        </div>
                        <div class="col-sm-6 col-md-6 col-lg-6 d-flex justify-content-center">
                          <?php if ($getchanges[0]['image1']=='') {?>
                                
                            <?php }else{?>
                             <img id="logo" src="<?php echo base_url(); ?><?php echo $getchanges[0]['image1'];?>"style=" width:7rem;" class="img-thumbnail mt-3">
                                <?php }?>
                        </div>
                    </div>
                    <button type="submit" class="btn btn-primary">Save Changes</button>
                    <!-- <button type="reset" class="btn btn-danger">Cancel</button>         -->
                </form>
                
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
              toastr.success('Heading 1 Successfully');
             setTimeout(function()
                    {
                        location.href="<?php echo base_url();?>admin/manage_front";
                    },3000);         
            
               // setTimeout(location.reload(),10000);            
            }else{   
              toastr.error('Something went Went ');
               setTimeout(location.reload(),10000);
            }
        }
    })
})
// form 2 for heading2 postform2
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
            console.log(parse);
            if(parse.status == 'success')
            {
              toastr.success('Heading 2 Successfully');
              setTimeout(function()
                    {
                        location.href="<?php echo base_url();?>admin/manage_front";
                    },3000);         
            
              // ? setTimeout(location.reload(),6000);            
            }else{   
              toastr.error('Something Went Wrong');
               setTimeout(location.reload(),6000);
            }
        }
    })
})
// form3 for heading3 postform3
$('#postForm3').on('submit',function(e)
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
              toastr.success('Heading 3 Successfully');
              setTimeout(function()
                    {
                        location.href="<?php echo base_url();?>admin/manage_front";
                    },3000);         
            
               // setTimeout(location.reload(),5000);            
            }else{   
              toastr.error('Something Went Wrong');
               setTimeout(location.reload(),5000);
            }
        }
    })
})
// form4 for heading4 postform4
$('#postForm4').on('submit',function(e)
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
              toastr.success('Heading 4 Successfully');
              setTimeout(function()
                    {
                        location.href="<?php echo base_url();?>admin/manage_front";
                    },5000);         
            
               // setTimeout(location.reload(),5000);            
            }else{   
              toastr.error('Something Went Wrong');
               setTimeout(location.reload(),5000);
            }
        }
    })
})


$('#postForm5').on('submit',function(e)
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
              toastr.success('Banner Inserted');
              setTimeout(function()
                    {
                        location.href="<?php echo base_url();?>admin/manage_front";
                    },5000);            
            }else{   
              toastr.error('something went wrong');
               setTimeout(location.reload(),5000);
            }
        }
    })
})

$('#postForm6').on('submit',function(e)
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
            if(parse.status == 'update')
            {
              toastr.success('About Us Section Updated Successfully');
              setTimeout(function()
                    {
                        location.href="<?php echo base_url();?>admin/manage_front";
                    },3000);            
            }else{   
              toastr.error('something went wrong');
               setTimeout(location.reload(),5000);
            }
        }
    })
})
</script>
<script>
function deleteClass(id)
    {
        if(confirm('Are you sure you want to delete this Photo ?'))
        {
            let data = new FormData();
            data.append('id',id);
            $.ajax({
                type : "post",
                processData: false,
                contentType:false,
                url : "<?php echo base_url(); ?>admin/deletebanner",
                data : data,
                success : function(data){
                    let parse = JSON.parse(data);
                    if(parse.res == "success")
                    {
                      Swal.fire(
                        'Success',
                        'Selected Photo successfully deleted',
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