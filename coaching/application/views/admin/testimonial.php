<div class="container-fluid">
    <div class="row">
        <div class="col-lg-12 col-sm-12 col-md-12" 
        style="height: 50px;background: #094e84b8;display:flex;justify-content:center;align-items:center;">
            <h5 class="text-light m-4">Testimonial Management.</h5>
        </div>
    </div>
</div>
<div class="container p-3 my-5 ">
    <div class="row">
        <!-- coloumn for heading 1 form  -->
        <div class="col-lg-6 mt-1">
            <div class="card">
              
              <div class="card-body shadow">
                <h5 class="card-title">Add Testimonial</h5>
                <!-- about form start -->
                <form id="postForm1" class="w-100" action="<?php echo base_url(); ?>admin/post_testimonials" method="post" enctype="multipart/form-data">
                    <div class="form-group row">
                        <div class="col-sm-12 col-md-12 col-lg-12">
                            <label class="h4 mt-3">Name</label><br>
                            <input type="text" name="heading1" class="form-control"  value="">
                        </div>
                        <div class="col-sm-12 col-md-12 col-lg-12">
                            <label class="h5 mt-3">Paragraph</label><br>
                            <textarea type="text" name="pragraph1" class="form-control" ></textarea>
                        </div>                
                        <div class="col-sm-12 col-md-12 col-lg-12 mb-3">
                                <label for="formFile" class="form-label">Image (<b>Size: 25 * 25</b>)</label><br>
                                <input type="file" name="image1" class="form-control"  type="file" id="formFile" required>
                        </div>
                        </div>
                    <button type="submit" class="btn btn-primary">Add now</button>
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
                    <h5>Testimonial Table</h5>
                    <div class=" table-responsive">
            <table class="table table-bordered text-center" id="datatable">
                <thead>
                    <tr>
                        <th class="text-left pl-4">Photo</th>
                        <th class="text-left pl-4">Name</th>
                        <th class="text-left pl-4">Details</th>
                        <th>Function</th>
                    </tr>
                </thead>
                <tbody>
                <?php
                    $getclass_wise_Exams = $this->db->query('SELECT * FROM testimonial')->result_array();
                    if(count($getclass_wise_Exams) > 0)
                    {
                        foreach($getclass_wise_Exams as $key=>$selExamRow)
                        {
                ?>
                <tr>
                    <td>
                        <div class="tutor_img">
                        <img src="<?php echo base_url(); ?><?php echo $selExamRow['image']; ?>" style="width:100px;height:100px;">
                    </div>
                    </td>
                    
                    <td class="pl-4">
                        <?php echo $selExamRow['name']; ?>
                    </td>
                    <td>
                       <?php echo $selExamRow['details']; ?> 
                    </td>
                    <td class="text-center w-25">
                        <button type="button" onclick="deleteexamclass(<?php echo $selExamRow['id']; ?>)"   class="btn btn-danger btn-sm">
                            Delete
                        </button>
                    </td>
                </tr>
                <?php } }else{ ?>
                    <tr>
                        <td colspan="9">No Testimonial Created</td>
                    </tr>
                <?php } ?>
                </tbody>
            </table>
        </div>
        
                </div>
            </div>
        </div>
        <!-- end fo heading 2 coloumn  -->
    </div>
    <!-- end of first row  -->

    <!-- start of secound row -->
    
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
              toastr.success('Testimonial Create successfully');
               setTimeout(location.reload('".base_url()."admin/Testimonial'),5000);            
            }else{   
              toastr.error('something went wrong');
               setTimeout(location.reload('".base_url()."admin/Testimonial'),5000);
            }
        }
    })
})
function deleteexamclass(id)
    {
        if(confirm('Are you sure you want to delete this Testimonial ?'))
        {
            let data = new FormData();
            data.append('id',id);
            $.ajax({
                type : "post",
                processData: false,
                contentType:false,
                url : "<?php echo base_url(); ?>admin/deletetestimonial",
                data : data,
                success : function(data){
                    let parse = JSON.parse(data);
                    if(parse.res == "success")
                    {
                      Swal.fire(
                        'Success',
                        'successfully deleted',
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
