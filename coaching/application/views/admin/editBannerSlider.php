<div class="container-fluid">
    <div class="row">
        <div class="col-lg-12 col-sm-12 col-md-12" style="    height: 40px;
    background: #094e84b8;display:flex;justify-content:center;align-items:center;">
            <span class="text-light">Course | Edit Banner</span>
        </div>
    </div>
</div>
<div class="container p-3 my-5 col-lg-11" style="box-shadow:0px 2px 3px 0px grey;background: white;">
    <div class="row">
        <div class="col-md-12 col-sm-12 col-lg-12 text-right">
            <a href="<?php echo base_url(); ?>admin/banner_slider" class="btn btn-dark">Back To List</a>
        </div>
    </div>
    <div class="row justify-content-center">
        <form id="postForm" class="w-100" action="<?php echo base_url(); ?>admin/updateBannerSlider" method="post" enctype="multipart/form-data">
            <div class="col-md-12">
                <input type="hidden" name="Id" value="<?php echo $editBannerSlider[0]['Id']; ?>">
                 <div class="form-group row">
                        <div class="col-6">
                            <label class=" mt-1">Select <?php echo $headings[0]['heading1']?></label><br>
                            <select class="form-control banner_slug" name="banner_slug" required>
                                <option value="">Select </option>
                                <?php 
                                    $getClasses= $this->db->query('select * from class')->result_array();
                                    if(count($getClasses) > 0)
                                    {
                                        foreach($getClasses as $k=>$v)
                                        {
                                            if(strtoupper($editBannerSlider[0]['banner_slug'])==$v['slug'])
                                            {
                                                $sel="selected";
                                            }
                                            else
                                            {
                                                $sel='';
                                            }
                                ?>
                                <option value="<?php echo $v['slug']; ?>" <?php echo $sel?> ><?php echo $v['className']; ?></option>
                                <?php    
                                        }
                                    }else{
                                ?>
                                <option value="">No Slug </option>
                                <?php } ?>
                            </select>
                        </div>
                    </div>
                <div class="form-group row">
                    <div class="col-sm-12 col-md-4 col-lg-4">
                        <label class="h5 mt-3">Image</label><br>
                        <input type="file" name="image" class="form-control" required>
                    </div>
                    
                    <div class="col-sm-12 col-md-4 col-lg-4">
                        <img src="<?php echo base_url(); ?><?php echo $editBannerSlider[0]['imageUrl'] ?>" style="height:100px;">
                    </div>
                </div>
            </div>
            <div class="form-group row">
                <div class="col-sm-12 col-md-4 col-lg-4 text-center">
                    <button type="submit" class="btn btn-primary addBtn">Update Now</button>
                </div>
            </div>
        </form>
    </div>
</div>
<script>

    $('#postForm').on('submit',function(e)
    {
        var slug=$('.banner_slug').val();
        if(slug=='')
        {
            toastr.error('Please Select Banner Slug !');
            return false;
        }
        $('.addBtn').attr('disabled',true);
        e.preventDefault();
        let data = new FormData(this);
        $.ajax({
            url:$(this).attr('action'),
            data:data,
            type:$(this).attr('method'),
            cache: false,
            contentType: false,
            processData: false,
            success:function(res)
            {
                let parse = JSON.parse(res);
                if(parse.status == 'success')
                {
                    $('.addBtn').attr('disabled',false);
                    toastr.success('Banner Updated Successfully');
                    setTimeout(function()
                    {
                        location.href="<?php echo base_url();?>admin/banner_slider";
                    },3000);
                }else
                {
                    toastr.error(parse.message);
                }
            }
        })
    })
</script>