<div class="container-fluid">
    <div class="row">
        <div class="col-lg-12 col-sm-12 col-md-12" 
        style="height: 50px;background: #094e84b8;display:flex;justify-content:center;align-items:center;">
            <h5 class="text-light m-4"> <?php echo $edit[0]['name']; ?> Offline Course .</h5>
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
                
                <form id="postForm1" class="w-100" action="<?php echo base_url(); ?>admin/updateFrenchise/<?php echo $edit[0]['id'];?>" method="post" enctype="multipart/form-data">
                    <div class="form-group row">
                        <div class="col-sm-12 col-md-12 col-lg-12">
                            <label class="h4 mt-3">Course Name</label><small></small><br>
                            <input type="text" name="compnayName" class="form-control"  value="<?php echo $edit[0]['name'];?>"onchange="createSlug(this.value)" onkeypress="return blockSpecialChar(event)">
                        </div>
                        <div class="col-sm-6 col-md-6 col-lg-6 mb-3">
                            <label for="formFile" class="form-label">image</label><br>
                            <input type="file" name="companyImage" class="form-control"  type="file" id="formFile" value="<?php echo $edit[0]['image'];?>" >
                        </div>  
                        <div class="col-sm-6 col-md-6 col-lg-6 d-flex justify-content-center">
                          <?php if ($edit[0]['image']=='') {?>
                            <img id="logo" src="<?php echo base_url(); ?>assets/img/logo-1.jpg"style=" width:7rem;" class="img-thumbnail mt-3">
                                  
                            <?php }else{?>
                             <img  src="<?php echo base_url(); ?><?php echo $edit[0]['image'];?>"style=" width:7rem;" class="img-thumbnail mt-3">
                            <?php }?>
                        </div>
                        <div class="col-sm-6 col-md-6 col-lg-6 mb-3">
                                <label for="formFile" class="form-label">slug</label><br>
                                <input type="text" readonly name="slug" class="form-control"  type="file" id="slug" value="<?php echo $edit[0]['name'];?>">
                        </div>
                        
                    </div>
                    <button type="submit" class="btn btn-primary">Save Changes</button>
                    </form>
                </div>
            </div>

        </div>
        <!-- end of colounm -->
        <div class="col-lg-6 mt-1">
            <div class="card">
              
              <div class="card-body shadow">
                <h5 class="card-title"></h5>
                <!-- about form start -->
                <?php
                  $getchanges= $this->db->query('select *from frenchise_details')->result_array();
                  
                ?>
                <form id="postForm2" class="w-100" action="<?php echo base_url(); ?>admin/editfrenchise/<?php echo $edit[0]['id'];?>" method="post" enctype="multipart/form-data">
                    <div class="form-group row">
                        <div class="col-sm-12 col-md-12 col-lg-12">
                            <label class="h4 mt-3">Title</label><br>
                            <input type="text" name="heading2" class="form-control"value="<?php echo $edit[0]['title']?>">
                        </div>
                        <div class="col-sm-12 col-md-12 col-lg-12">
                            <label class="h5 mt-3">Paragraph</label><br>
                            <textarea type="text" name="paragraph2" class="form-control" ><?php echo $edit[0]['paragraph']?></textarea>
                        </div>                
                         <div class="col-sm-12 col-md-12 col-lg-12">
                            <label class="h4 mt-3">Course Fees</label><br>
                            <input type="text" name="number" class="form-control"value="<?php echo $edit[0]['phone']?>">
                        </div>
                        <div class="col-sm-12 col-md-12 col-lg-12">
                            <label class="h4 mt-3">Classes</label><br>
                            <input type="text" name="email" class="form-control"value="<?php echo $edit[0]['email']?>">
                        </div>
                        <div class="col-sm-12 col-md-12 col-lg-12">
                            <label class="h4 mt-3"> Starting</label><br>
                            <input type="text" name="address" class="form-control"value="<?php echo $edit[0]['address']?>">
                        </div>
                    </div>
                    <button type="submit" class="btn btn-primary">Save Changes</button>
                    <!-- <button type="reset" class="btn btn-danger">Cancel</button>         -->
                </form>
            </div>
            </div>
        </div>
    </div>
    <div class="row">
        <div class="col-lg-6 mt-3">
            <div class="card">
              
              <div class="card-body shadow">
                <h5 class="card-title"></h5>
                <!-- about form start -->
                <?php
                  $getchanges= $this->db->query('select *from frenchise_details')->result_array();
                  
                ?>
                <form id="postForm3" class="w-100" action="<?php echo base_url(); ?>admin/insertGallery/<?php echo $edit[0]['id'];?>" method="post" enctype="multipart/form-data">
                    <div class="form-group row">
                        <div class="col-sm-12 col-md-12 col-lg-12 mb-3">
                                <label for="formFile" class="form-label">Gallery Images</label><br>
                                <input type="file" name="image1" class="form-control"  type="file" required>
                                <small>Instert minnum 4 Photo</small>
                                
                        </div>
                        
                    </div>
                    <button type="submit" class="btn btn-primary">Save Now</button>
                    
                </form>
            </div>
            </div>

            <div class="card mt-3">
              
              <div class="card-body shadow">
                <h5 class="card-title"></h5>
                <!-- about form start -->
                <?php
                  $getchanges= $this->db->query('select *from frenchise_details')->result_array();
                  
                ?>
                <form id="postForm4" class="w-100" action="<?php echo base_url(); ?>admin/postvideo/<?php echo $edit[0]['id'];?>" method="post" enctype="multipart/form-data">
                    <div class="form-group row">
                        <div class="col-sm-12 col-md-12 col-lg-12 mb-3">
                                <label for="formFile" class="form-label">Video</label><br>
                                <input type="text" name="video" class="form-control"  type="file" required>
                                <small></small>
                                
                        </div>
                        
                    </div>
                    <button type="submit" class="btn btn-primary">Save Now</button>
                    
                </form>
            </div>
            </div>
        </div>


        <div class="col-lg-6 mt-3">
            <div class="card">
              
              <div class="card-body shadow table-responsive">
                <h5 class="card-title"></h5>
                <!-- about form start -->
                <table class="table table-bordered text-center" id="datatable">
                <thead>
                    <tr>
                        <th class="text-left pl-4">Gallery photo</th>
                        <th class="text-center" width="20%">Action</th>
                    </tr>
                </thead>
                <tbody>
                <?php
                    $getphot = $this->db->query('SELECT * FROM  gallery where company_id="'.$edit[0]['id'].'"')->result_array();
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
        <div class="col-lg-12 mt-3">
            <div class="card">
              
              <div class="card-body shadow table-responsive">
                <h5 class="card-title"></h5>
                <!-- about form start -->
                <table class="table table-bordered text-center" id="datatable">
                <thead>
                    <tr>
                        <th class="text-left pl-4" width="40%">Video</th>
                        <th class="text-left pl-4">Video link</th>
                        
                        <th class="text-left" width="20%">Action</th>
                    </tr>
                </thead>
                <tbody>
                <?php
                    $getphot = $this->db->query('SELECT * FROM  course_video where course_id="'.$edit[0]['id'].'"')->result_array();
                    if(count($getphot) > 0)
                    {
                        foreach($getphot as $key=>$dataGallery)
                        {   
                         
                        $split = explode('/watch?v=',$dataGallery['link']);
                        if(count($split) >= 1)
                        {
                            $finalLink = $split[0].'/embed/'.$split[1];
                        }else{
                            $finalLink = $dataGallery['link'];
                   }
                ?>
                <tr>
                    <td class="pl-4">
                         <div class="embed-responsive embed-responsive-16by9">
                            <iframe class="embed-responsive-item" src="<?php echo $finalLink; ?>" allowfullscreen></iframe>
                        </div>
                       
                    </td>
                        <td class="pl-4">
                        <?php echo $dataGallery['link']; ?></td>
                    
                    <td class="text-center w-25 align-middle ">
                        <button type="button" onclick="deletevideo(<?php echo $dataGallery['id']; ?>)"   class="btn btn-danger btn-sm">
                            Delete
                        </button>
                    </td>
                </tr>
                <?php } }else{ ?>
                    <tr>
                        <td colspan="9">No video inserted</td>
                    </tr>
                <?php } ?>
                </tbody>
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
            if(parse.status == 'update')
            {
              toastr.success(' Offline Course Name and Image Updated Successfully');
              setTimeout(function()
                    {
                        location.href="<?php echo base_url();?>admin/frenchise/<?php echo $edit[0]['id']; ?>";
                    },3000);         
            }else{   
              toastr.success('something went wrong');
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
              toastr.success('Course Detials Insert Successfully');
               // setTimeout(location.reload(),6000);            
            }else{   
              toastr.error('something went wrong');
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
              toastr.success('Courses Photo Inserted Sucessfully');
              setTimeout(function()
                    {
                        location.href="<?php echo base_url();?>admin/frenchise/<?php echo $edit[0]['id']; ?>";
                    },3000);            
            }else{   
              toastr.error('something went wrong');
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
              toastr.success('video Inserted Successfully');
              setTimeout(function()
                    {
                        location.href="<?php echo base_url();?>admin/frenchise/<?php echo $edit[0]['id']; ?>";
                    },5000);            
            }else{   
              toastr.error('something went wrong');
              setTimeout(function()
                    {
                        location.href="<?php echo base_url();?>admin/frenchise/<?php echo $edit[0]['id']; ?>";
                    },5000);
              }
        }
    })
})

</script>
<script>
function deleteClass(id)
    {
        if(confirm('Are you sure you want to delete this Course Photo ?'))
        {
            let data = new FormData();
            data.append('id',id);
            $.ajax({
                type : "post",
                processData: false,
                contentType:false,
                url : "<?php echo base_url(); ?>admin/deletephoto",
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
<script>
function deletevideo(id)
    {
        if(confirm('Are you sure you want to delete this video ?'))
        {
            let data = new FormData();
            data.append('id',id);
            $.ajax({
                type : "post",
                processData: false,
                contentType:false,
                url : "<?php echo base_url(); ?>admin/deletevideo",
                data : data,
                success : function(data){
                    let parse = JSON.parse(data);
                    if(parse.res == "success")
                    {
                      Swal.fire(
                        'Success',
                        'Selected video successfully deleted',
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