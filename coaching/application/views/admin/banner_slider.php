<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.css" integrity="sha512-5A8nwdMOWrSz20fDsjczgUidUBR8liPYU+WymTZP1lmY9G6Oc7HlZv156XqnsgNUzTyMefFTcsFH/tnJE/+xBg==" crossorigin="anonymous" referrerpolicy="no-referrer" />
<style>
    button:disabled{
    opacity: 0.65
    }
    td{
        vertical-align:middle!important;
    }
    .disabled-on-loading:disabled:before {
    opacity: 0.65;
    content: "\f110";
    font-weight: 900;
    margin-right:0.2rem;
    display: inline-block;
    font: normal normal normal 14px/1;
    font-family: "Font Awesome 5 Free";
    -webkit-font-smoothing: antialiased;
    display: inline-block;
    text-rendering: auto;
    line-height: 1;
    animation: fa-spin 1s infinite steps(9);
    }
</style>
<div class="container-fluid">
    <div class="row">
        <div class="col-lg-12 col-sm-12 col-md-12" style="    height: 40px;
    background: #094e84b8;display:flex;justify-content:center;align-items:center;">
            <sapn class="text-light"> Add Banner</sapn>
        </div>
    </div>
</div>
<div class="row">
    <div class="container-fluid p-3 my-5 col-lg-4" style="box-shadow:0px 2px 3px 0px grey;background: white;">
        <div class="row justify-content-center">
            <form id="postForm" class="w-100" action="<?php echo base_url(); ?>admin/postBanner" method="post" enctype="multipart/form-data">
                <div class="col-md-12">
                    
                    <div class="form-group row">
                        <div class="col-12">
                            <label class=" mt-1">Select Course Category</label><br>
                            <select class="form-control banner_slug" name="banner_slug" required>
                                <option value="">Select Course Category</option>
                                <?php 
                                    $getClasses= $this->db->query('select * from class')->result_array();
                                    if(count($getClasses) > 0)
                                    {
                                        foreach($getClasses as $k=>$v)
                                        {
                                ?>
                                <option value="<?php echo $v['slug']; ?>"><?php echo $v['className']; ?></option>
                                <?php    
                                        }
                                    }else{
                                ?>
                                <option value="">No Slug</option>
                                <?php } ?>
                            </select>
                        </div>
                    </div>
                    <div class="form-group row">
                        <div class="col-sm-12 col-md-12 col-lg-12">
                            <label class=" mt-3">Select Banner Image</label><br>
                            <input type="file" class="form-control" name="imageFile" required accept="image/*">
                        </div>
                    </div>
                    <div class="form-group row justify-content-center">
                        <div class="col-sm-12 col-md-12 col-lg-12 text-center">
                            <button type="submit" class="btn btn-primary disabled-on-loading" id="addBtn"> Add Now</button>
                            <button type="reset" class="btn btn-danger">Cancel</button>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>
    <div class="container-fluid p-3 my-5 col-lg-6" style="box-shadow:0px 2px 3px 0px grey;background: white;">
        <div class="row justify-content-center">
            <div class="col-lg-12 table-responsive">
                <table class="table table-bordered table-striped">
                    <thead>
                        <tr>
                            <th>Sr. No.</th>
                            <th>Image</th>
                            <th>Course Category</th>
                            <th>Status</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php 
                            if(count($banner) > 0)
                            {
                                foreach($banner as $k=>$v)
                                {
                        ?>
                        <tr>
                            <td><?= ++$k; ?></td>
                            <td><img style="width:100px;height:100px;" src="<?= base_url().''.$v['imageUrl']; ?>"></td>
                            <td><?=str_replace('-',' ',$v['banner_slug'])?></td>
                            <td>
                                <select class="form-control" onchange="updateStatus(this.value,<?= $v['Id']; ?>)">
                                    <option value="1" <?= $v['status'] == '1' ? 'selected' : ''; ?>>Active</option>
                                    <option value="0" <?= $v['status'] == '0' ? 'selected' : ''; ?>>In-Active</option>
                                </select>
                            </td>
                            <td>
                                <a href="<?= base_url(); ?>admin/editBannerSlider/<?= $v['Id']; ?>" class="btn btn-primary btn-sm"><i class="fa fa-pencil"></i></a>
                                <button  type="button" onclick="deletebanner(<?php echo $v['Id']; ?>)" class="btn btn-danger btn-sm"><i class="fa fa-trash"></i></button>
                            </td>
                        </tr>
                        <?php } }else{ ?>
                        <tr>
                            <td colspan="4" class="text-center"><b>No Banners Available</b></td>
                        </tr>
                        <?php } ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
<script src="//cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    function deletebanner(id)
    {
        if(confirm('Are you sure you want to delete this banner ?'))
        {
            let data = new FormData();
            data.append('id',id);
            $.ajax({
                type : "post",
                processData: false,
                contentType:false,
                url : "<?php echo base_url(); ?>admin/deletebannerslider",
                data : data,
                success : function(data){
                    let parse = JSON.parse(data);
                    if(parse.res == "success")
                    {
                      Swal.fire(
                        'Success',
                        'Selected  banner successfully deleted',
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
    
    function updateStatus(val,Id)
    {
        let data = new FormData();
        data.append('status',val);
        data.append('Id',Id);
        $.ajax({
            url:'<?= base_url(); ?>admin/updateBannerStatus',
            data:data,
            contentType: false,
            cache: false,
            processData:false,
            type:'POST',
            success:function(res)
            {
                toastr.success('Status Updated Successfully');
                setTimeout(function()
                {
                    location.reload();
                },2000);
            }
        })
    }

    $('#postForm').on('submit',function(e)
    {
        var slug=$('.banner_slug').val();
        if(slug=='')
        {
            toastr.error('Please Select Banner Slug !');
            return false;
        }
        $('#addBtn').attr('disabled',true);
        e.preventDefault();
        let data = new FormData(this);
        $.ajax({
            url:$(this).attr('action'),
            data:data,
            contentType: false,
            cache: false,
            processData:false,
            type:$(this).attr('method'),
            success:function(res)
            {
                $('#addBtn').attr('disabled',false);
                let parse = JSON.parse(res);
                if(parse.status == 'success')
                {
                    toastr.success('Banner Saved Successfully');
                    setTimeout(function()
                    {
                        location.reload();
                    },2000);
                }else
                {
                    toastr.error(parse.message);
                }
            }
        })
    })
    
</script>