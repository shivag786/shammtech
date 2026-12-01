<div class="container-fluid">
    <div class="row">
        <div class="col-lg-12 col-sm-12 col-md-12" 
        style="height: 50px;background: #094e84b8;display:flex;justify-content:center;align-items:center;">
            <h5 class="text-light m-4">Update Terms & Conditons Pages.</h5>
        </div>
    </div>
</div>
<div class="container p-3 my-5 ">
    <div class="row">
        <!-- coloumn for heading 1 form  -->
        <div class="col-lg-12 mt-1">
            <div class="card">
              
              <div class="card-body shadow">
                <h5 class="card-title">Privacy Policy</h5>
                <!-- about form start -->
                <?php
                  $getchanges= $this->db->query('select *from termsandconditions')->result_array();
                  
                ?>
                <form id="postForm1" class="w-100" action="<?php echo base_url(); ?>admin/policy" method="post" enctype="multipart/form-data">
                    <div class="form-group row">
                         <form method="post" action="dump.php">
                        <div class="col-sm-12 col-md-12 col-lg-12">
                            <label class="h5 mt-3"></label><br>
                            <textarea type="text" name="pragraph1" class="form-control"  rows="5" ><?php echo $getchanges[0]['polcy']?></textarea>
                        </div>                
                        <!-- <div class="col-sm-6 col-md-6 col-lg-6 mb-3">
                                <label for="formFile" class="form-label">image</label><br>
                                <input type="file" name="image1" class="form-control"  type="file" id="formFile" >
                        </div>
                        <div class="col-sm-6 col-md-6 col-lg-6 d-flex justify-content-center">
                          <?php if ($getchanges[0]['image1']=='') {?>
                                 
                            <?php }else{?>
                             <img id="logo" src="<?php echo base_url(); ?><?php echo $getchanges[0]['image1'];?>"style=" width:7rem;" class="img-thumbnail mt-3">
                                <?php }?>
                        </div> -->
                    </div>
                    <button type="submit" class="btn btn-primary">Save Changes</button>
                    <!-- <button type="reset" class="btn btn-danger">Cancel</button>         -->
                </form>
            </div>
            </div>
        </div>
        <!-- end of colounm -->
        <div class="col-lg-12 mt-4">
            <div class="card">
              
              <div class="card-body shadow">
                <h5 class="card-title">Terms & Conditons</h5>
                <!-- about form start -->
                <?php
                  $getchanges= $this->db->query('select *from termsandconditions')->result_array();
                  
                ?>
                <form id="postForm2" class="w-100" action="<?php echo base_url(); ?>admin/postTerms" method="post" enctype="multipart/form-data">
                    <div class="form-group row">
                        <!-- <div class="col-sm-12 col-md-12 col-lg-12">
                            <label class="h4 mt-3">Heading 2</label><br>
                            <input type="text" name="heading2" class="form-control"value="<?php echo $getchanges[0]['heading2']?>">
                        </div> -->
                        <div class="col-sm-12 col-md-12 col-lg-12">
                            <label class="h5 mt-3"></label><br>
                            <textarea type="text" name="paragraph2" class="form-control" rows="5" ><?php echo $getchanges[0]['conditions']?></textarea>
                        </div>                
                        <!-- <div class="col-sm-6 col-md-6 col-lg-6 mb-3">
                                <label for="formFile" class="form-label">image</label><br>
                                <input type="file" name="image2" class="form-control"  type="file" id="formFile">
                        </div>
                        <div class="col-sm-6 col-md-6 col-lg-6 d-flex justify-content-center">
                          <?php if ($getchanges[0]['image2']=='') {?>
                                 
                            <?php }else{?>
                             <img id="logo" src="<?php echo base_url(); ?><?php echo $getchanges[0]['image2'];?>"style=" width:7rem;"
                              class="img-thumbnail mt-3">
                                <?php }?>
                        </div> -->
                    </div>
                    <button type="submit" class="btn btn-primary">Save Changes</button>
                     <!-- <button type="reset" class="btn btn-danger">Cancel</button>         -->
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
        <div class="col-lg-12">
            <div class="card">
              
              <div class="card-body shadow">
                <h5 class="card-title">License & Copyright</h5>
                <!-- about form start -->
                <?php
                  $getchanges= $this->db->query('select *from termsandconditions')->result_array();
                  
                ?>
                <form id="postForm3" class="w-100" action="<?php echo base_url(); ?>admin/copyRight" method="post" enctype="multipart/form-data">
                    <div class="form-group row">
                        <!-- <div class="col-sm-12 col-md-12 col-lg-12">
                            <label class="h4 mt-3">Heading 3</label><br>
                            <input type="text" name="heading3" class="form-control" value="<?php echo $getchanges[0]['heading3']?>">
                        </div> -->
                        <div class="col-sm-12 col-md-12 col-lg-12">
                            <label class="h5 mt-3"></label><br>
                            <textarea type="text" name="paragraph3" class="form-control"  rows="5"><?php echo $getchanges[0]['copyright']?></textarea>
                        </div>                
                        <!-- <div class="col-sm-6 col-md-6 col-lg-6 mb-3">
                                <label for="formFile" class="form-label">image</label><br>
                                <input type="file" name="image3" class="form-control"  type="file" id="formFile">
                        </div>
                        <div class="col-sm-6 col-md-6 col-lg-6 d-flex justify-content-center">
                          <?php if ($getchanges[0]['image3']=='') {?>
                                 
                            <?php }else{?>
                             <img id="logo" src="<?php echo base_url(); ?><?php echo $getchanges[0]['image3'];?>"style=" width:7rem;" class="img-thumbnail mt-4">
                                <?php }?>
                        </div> -->
                    </div>
                    <button type="submit" class="btn btn-primary">Save Changes</button>
                    <!-- <button type="reset" class="btn btn-danger">Cancel</button>         -->
                </form>
                <!-- about form end -->
                <!-- <button href="#" class="btn btn-primary">Go somewhere</button> -->
              </div>
            </div>
        </div>
        <div class="col-lg-12 mt-4">
            <div class="card">
              
              <div class="card-body shadow">
                <h5 class="card-title">Cancellation Policy</h5>
                <!-- about form start -->
                <?php
                  $getchanges= $this->db->query('select *from termsandconditions')->result_array();
                  
                ?>
                <form id="postForm4" class="w-100" action="<?php echo base_url(); ?>admin/Cancellation" method="post" enctype="multipart/form-data">
                    <div class="form-group row">
                        <div class="col-sm-12 col-md-12 col-lg-12">
                            <label class="h5 mt-3"></label><br>
                            <textarea type="text" name="paragraph4" class="form-control"  rows="5"><?php echo $getchanges[0]['cancellation']?></textarea>
                        </div>                
                        </div>
                    <button type="submit" class="btn btn-primary">Save Changes</button>
                    <!-- <button type="reset" class="btn btn-danger">Cancel</button>         -->
                </form>
                <!-- about form end -->
                <!-- <button href="#" class="btn btn-primary">Go somewhere</button> -->
              </div>
            </div>
        </div>
        </div>

        <!-- end fo heading 2 coloumn  -->
    </div>
    <!-- row for coloumn five -->
    <div class="row">
        <div class="col-lg-6 mt-3">
            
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
              toastr.success('Updated Privacy Policy Successfully');
               // setTimeout(location.reload(),10000);
               setTimeout(function()
                    {
                        location.href="<?php echo base_url();?>admin/copyWrite";
                    },5000);            
            }else{   
              toastr.error('Something Went Wrong');
               // setTimeout(location.reload(),10000);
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
             toastr.success('Updated Terms & Conditons Successfully');
               // setTimeout(location.reload(),10000);
               setTimeout(function()
                    {
                        location.href="<?php echo base_url();?>admin/copyWrite";
                    },5000);            
            }else{   
              toastr.success('Heading 2 updated Successfully ');
               // setTimeout(location.reload(),6000);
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
                toastr.success('Updated License & Copyright Successfully');
               // setTimeout(location.reload(),10000);
               setTimeout(function()
                    {
                        location.href="<?php echo base_url();?>admin/copyWrite";
                    },5000);            
            
             }else{   
              toastr.success('Heading 1 updated Successfully ');
               // setTimeout(location.reload(),5000);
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
              toastr.success('Cancellation Policy Updated');
              setTimeout(function()
                    {
                        location.href="<?php echo base_url();?>admin/copyWrite";
                    },3000);         
            
            }else{   
              toastr.error('something went wrong');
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