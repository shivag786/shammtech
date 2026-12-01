<div class="container-fluid">
    <div class="row">
        <div class="col-lg-12 col-sm-12 col-md-12" 
        style="height: 50px;background: #094e84b8;display:flex;justify-content:center;align-items:center;">
            <h5 class="text-light m-4">Create Offline Courses.</h5>
        </div>
    </div>
</div>
<div class="container p-3 my-5 ">
    <div class="row">
        <!-- coloumn for heading 1 form  -->
        <div class="col-lg-6 mt-1">
            <div class="card">
              
              <div class="card-body shadow">
                <h5 class="card-title">Create Offline Courses</h5>
                <!-- about form start -->
                <?php
                  $getchanges= $this->db->query('select *from frenchise')->result_array();
                  
                ?>
                <form id="postForm1" class="w-100" action="<?php echo base_url(); ?>admin/postfrenchise" method="post" enctype="multipart/form-data">
                    <div class="form-group row">
                        <div class="col-sm-12 col-md-12 col-lg-12">
                            <label class="h4 mt-3">Course Name</label><br>
                            <input type="text" name="Company" class="form-control"onchange="createSlug(this.value)" onkeypress="return blockSpecialChar(event)" >
                        </div>
                        <div class="col-sm-6 col-md-6 col-lg-6 mb-3">
                                <label for="formFile" class="form-label">image</label><br>
                                <input type="file" name="image" class="form-control"  type="file" id="formFile" >
                        </div>
                        <div class="col-sm-6 col-md-6 col-lg-6 mb-3">
                                <label for="formFile" class="form-label">slug</label><br>
                                <input type="text" readonly name="slug" class="form-control"  type="file" id="slug" >
                        </div>
                        
                        <div class="col-sm-6 col-md-6 col-lg-6 d-flex justify-content-center">
                          <!-- <?php if ($getchanges[0]['image']=='') {?>
                            <img id="logo" src="<?php echo base_url(); ?>assets/img/logo-1.jpg"style=" width:7rem;" class="img-thumbnail mt-3">
                                  
                            <?php }else{?>
                             <img id="logo" src="<?php echo base_url(); ?><?php echo $getchanges[0]['image'];?>"style=" width:7rem;" class="img-thumbnail mt-3">
                                <?php }?> -->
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
                    <h5 class="card-title">Offline Courses Lists</h5>
                    <div class="col-md-12 table-responsive">
            <table class="table table-bordered text-center" id="">
                <thead>
                    <tr>
                    <th>Serial No</th>
                    <th>Course Name</th>
                    <th>Edit</th>
                    <th>Delete</th>
                    </tr>
                </thead>
                <tbody>
                <?php 
                    $getClasses = $this->db->query('select * from frenchise_details')->result_array();
                    if(count($getClasses) > 0)
                    {
                        foreach($getClasses as $k=>$v)
                        {
                ?>
                <tr>
                   <!-- edit button -->
                    <td><?= ++$k; ?></td>
                        
                    <td class="align-middle"><label><?= $v['name']; ?></label></td>
                    <td>
                        <a href="<?php echo base_url()?>admin/frenchise/<?php echo $v['id']; ?>" class="btn btn-outline-primary">
                            <i class="fas fa-edit"></i>
                        </a>    
                    </td>
                    <td>
                         <button  type="button" onclick="deleteClass(<?php echo $v['id']; ?>)" class="btn btn-danger btn-sm">Delete</button>
                    </td>
                    
                </tr>
                <?php } }else{ ?>
                <tr>
                    <td colspan="4">No Frenchise company Found</td>
                </tr>
                <?php } ?>
            </tbody>
            </table>
        </div>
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
              toastr.success('Offline Course Name Create successfully');
               setTimeout(function()
                    {
                        location.href="<?php echo base_url();?>admin/createfrenchise";
                    },3000);          
            }else{   
              toastr.error(parse.message);
               // setTimeout(location.reload(),10000);
            }
        }
    })
})
</script>
<script>
    function blockSpecialChar(e){
        var k;
        document.all ? k = e.keyCode : k = e.which;
        return ((k > 64 && k < 91) || (k > 96 && k < 123) || k == 8 || k == 32 || (k >= 48 && k <= 57));
    }
    
    function createSlug(val)
    {
        let slug = val.replaceAll(' ','-');
        $('#slug').val(slug);
    }
    
    function deleteClass(id)
    {
        if(confirm('Are you sure you want to delete ?'))
        {
            let data = new FormData();
            data.append('id',id);
            $.ajax({
                type : "post",
                processData: false,
                contentType:false,
                url : "<?php echo base_url(); ?>admin/deletefrenchise",
                data : data,
                success : function(data){
                    let parse = JSON.parse(data);
                    if(parse.res == "success")
                    {
                      Swal.fire(
                        'Success',
                        'Selected Course successfully deleted',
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
<script src="//cdn.jsdelivr.net/npm/sweetalert2@11"></script>