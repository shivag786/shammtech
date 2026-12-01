<div class="container-fluid">
    <div class="row">
        <div class="col-lg-12 col-sm-12 col-md-12" 
        style="height: 50px;background: #094e84b8;display:flex;justify-content:center;align-items:center;">
            <h5 class="text-light m-4">Admin Visual Settings</h5>
        </div>
    </div>
</div>
<div class="container p-3 my-5 ">
    <div class="row">
        <!-- coloumn for heading 1 form  -->
        <div class="col-lg-6 mt-1">
            <div class="card">
              
              <div class="card-body shadow">
                <h5 class="card-title"> Admin  Headings </h5>
                <!-- about form start -->
                <?php
                  $getchanges= $this->db->query('select *from dashboard')->result_array();
                  
                ?>
                <form id="postForm1" class="w-100" action="<?php echo base_url(); ?>admin/editdashboard" method="post" enctype="multipart/form-data">
                    <div class="form-group row">
                        <div class="col-sm-12 col-md-12 col-lg-12">
                            <label class="h4 mt-3">Heading 1</label><br>
                            <input type="text" name="heading1" class="form-control"  value="<?php echo $getchanges[0]['heading1']?>">
                        </div>
                        <div class="col-sm-12 col-md-12 col-lg-12">
                            <label class="h4 mt-3">Heading 2</label><br>
                            <input type="text" name="heading2" class="form-control"  value="<?php echo $getchanges[0]['heading2']?>">
                        </div>
                        <div class="col-sm-12 col-md-12 col-lg-12">
                            <label class="h4 mt-3">Heading 3</label><br>
                            <input type="text" name="heading3" class="form-control"  value="<?php echo $getchanges[0]['heading3']?>">
                        </div>
                        <div class="col-sm-12 col-md-12 col-lg-12">
                            <label class="h4 mt-3">Heading 4</label><br>
                            <input type="text" name="heading4" class="form-control"  value="<?php echo $getchanges[0]['heading4']?>">
                        </div>
                        <div class="col-sm-12 col-md-12 col-lg-12">
                            <label class="h4 mt-3">Heading 5/(Form Table)</label><br>
                            <input type="text" name="heading5" class="form-control"  value="<?php echo $getchanges[0]['heading5']?>">
                        </div>
                        
                    </div>
                    <button type="submit" class="btn btn-primary">Save Changes</button>       
                </form>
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
              toastr.success('Successfully heading change');
               setTimeout(location.reload(),1000);            
            }else{   
              toastr.error('something went wrong');
               setTimeout(location.reload(),10000);
            }
        }
    })
})
</script>
