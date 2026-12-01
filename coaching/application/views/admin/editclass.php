<div class="container-fluid">
            <?php $headings= $this->db->query('select *from dashboard')->result_array(); ?>
    <div class="row">
        <div class="col-lg-12 col-sm-12 col-md-12" style="height: 40px;
    background: #094e84b8;display:flex;justify-content:center;align-items:center;">
            <sapn class="text-light">Education | Edit <?php echo $headings[0]['heading1']?></span>
        </div>
    </div>
</div>
<div class="container p-3 my-5 col-lg-4" style="box-shadow:0px 2px 3px 0px grey;background: white;">
    <div class="row">
        
        <div class="col-md-12 col-sm-12 col-lg-12 text-right">
            <a href="<?php echo base_url(); ?>admin/manage_class" class="btn btn-dark">Back To List</a>
        </div>
    </div>
    <div class="row justify-content-center">
        <form id="postForm" class="w-100" action="<?php echo base_url(); ?>admin/updateclass/<?php echo $editclass[0]['Id']; ?>"
            method="post" enctype="multipart/form-data">
            <div class="col-md-12">
                <div class="form-group row">
                    <div class="col-sm-12 col-md-12 col-lg-12">
                        <label class="h5 mt-3"><?php echo $headings[0]['heading1']?> Name</label><br>
                         <input type="text" name="className" id="" class="form-control" required placeholder="Enter Class" 
                         value="<?php echo $editclass[0]['className'] ?> "onchange="createSlug(this.value)" onkeypress="return blockSpecialChar(event)">
                    </div>
                </div>
                <div class="form-group row">
                    <div class="col-sm-12 col-md-12 col-lg-12">
                        <label class="h5 mt-3">Slug</label><br>
                        <input type="text" name="slug" readonly id="slug" class="form-control" required placeholder="Enter slug" 
                         value="<?php echo $editclass[0]['slug'] ?>">
                    </div>
                </div>
            </div>
            <div class="form-group row">
                <div class="col-sm-12 col-md-12 col-lg-12 text-center">
                    <button type="submit" class="btn btn-primary">Update</button>
                    <button type="reset" class="btn btn-danger">Cancel</button>
                </div>
            </div>
        </form>
    </div>
</div>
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

    $('#postForm').on('submit',function(e)
    {
        e.preventDefault();
        let data = $(this).serialize();
        $.ajax({
            url:$(this).attr('action'),
            data:data,
            type:$(this).attr('method'),
            success:function(res)
            {
                let parse = JSON.parse(res);
                if(parse.status == 'success')
                {
                    toastr.success('<?php echo $headings[0]['heading1']?> Update Successfully');
                    $("#postForm")[0].reset();
                    setTimeout(function()
                    {
                        location.href="<?php echo base_url();?>admin/manage_class";
                    },5000);
                }else
                {
                    toastr.error(parse.message);
                    $("#postForm")[0].reset();
                    setTimeout(function()
                    {
                        location.href="<?php echo base_url();?>admin/manage_class";
                    },5000);
                }
            }
        })
    })
</script>