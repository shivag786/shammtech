
<div class="container-fluid">
            <?php $headings= $this->db->query('select *from dashboard')->result_array(); ?>
    <div class="row">
        <div class="col-lg-12 col-sm-12 col-md-12" style="height: 40px;
    background: #094e84b8;display:flex;justify-content:center;align-items:center;">
            <sapn class="text-light"> Add <?php echo $headings[0]['heading3']?></span>
        </div>
    </div>
</div>
<div class="container-fluid p-3 my-5 col-lg-10" style="box-shadow:0px 2px 3px 0px grey;background: white;">
    <div class="row">
        <div class="col-md-12 col-sm-12 col-lg-12 text-right">
            <a href="<?php echo base_url(); ?>admin/manage_books" class="btn btn-dark">Back To List</a>
        </div>
    </div>
    <div class="row justify-content-center">
        <form id="postForm" class="w-100" action="<?php echo base_url(); ?>admin/postBooks" method="post" enctype="multipart/form-data">
            <div class="col-md-12">
                <div class="form-group row">
                    <div class="col-sm-12 col-md-6 col-lg-6">
                        <label class=" mt-3">Select <?php echo $headings[0]['heading1']?></label><br>
                        <select class="form-control" name="class" required onchange="getSubjects(this.value)">
                            <option value="">Select <?php echo $headings[0]['heading1']?></option>
                            <?php 
                                $getClasses= $this->db->query('select * from class')->result_array();
                                if(count($getClasses) > 0)
                                {
                                    foreach($getClasses as $k=>$v)
                                    {
                            ?>
                            <option value="<?php echo $v['Id']; ?>"><?php echo $v['className']; ?></option>
                            <?php    
                                    }
                                }else{
                            ?>
                            <option value="">No <?php echo $headings[0]['heading1']?> Created</option>
                            <?php } ?>
                        </select>
                    </div>
               
                    <div class="col-sm-12 col-md-6 col-lg-6">
                        <label class="mt-3">Select <?php echo $headings[0]['heading2']?></label><br>
                        <select class="form-control" name="subject" id="subject" required>
                            <option value="">Select <?php echo $headings[0]['heading2']?></option>
                        </select>
                    </div>
                </div>
                <div class="form-group row">
                    <div class="col-sm-12 col-md-6 col-lg-6">
                        <label class=" mt-3"><?php echo $headings[0]['heading3']?> Name</label><br>
                        <input onchange="createSlug(this.value)" onkeypress="return blockSpecialChar(event)" type="text" name="bookName" class="form-control" placeholder="Input <?php echo $headings[0]['heading3']?> Name" required="">
                    </div>
                    
                    <div class="col-sm-12 col-md-6 col-lg-6">
                        <label class=" mt-3">Slug</label><br>
                        <input type="text" name="slug" id="slug" class="form-control" readonly placeholder="Input Slug" required="">
                    </div>
                </div>
                <div class="form-group row">
                    <div class="col-sm-12 col-md-12 col-lg-12">
                        <label class="h5 mt-3">Image</label><br>
                        <input type="file" name="image" class="form-control" required="">
                    </div>
                </div>
                <div class="form-group row">
                    <div class="col-sm-12 col-md-12 col-lg-12">
                        <label class="h5 mt-3">Short Description</label><br>
                        <textarea class="form-control" name="short_desc" id="shortdescription" placeholder="Enter Short Description" required></textarea>
                    </div>
                </div>
                <div class="form-group row">
                    <div class="col-sm-12 col-md-12 col-lg-12">
                        <label class="h5 mt-3">Long Description</label><br>
                        <textarea class="form-control" name="long_desc" id="longdescription" placeholder="Enter Long Description" required></textarea>
                    </div>
                </div>
            </div>
            <div class="form-group row">
                <div class="col-sm-12 col-md-12 col-lg-12 text-center">
                    <button type="submit" class="btn btn-primary">Add Now</button>
                    <button type="reset" class="btn btn-danger">Cancel</button>
                </div>
            </div>
        </form>
    </div>
</div>
<script>
    function getSubjects(val)
    {
        $('#subject').empty();
        if(val != '')
        {
            $.ajax({
                url:'<?php echo base_url(); ?>Admin/getSubjects',
                data:{id:val},
                type:'post',
                success:function(res)
                {
                    let parse = JSON.parse(res);
                    if(parse.length > 0)
                    {   
                        $('#subject').append('<option value="">Choose <?php echo $headings[0]['heading2']?></option>');
                        for(let i=0;i<parse.length;i++)
                        {
                            $('#subject').append('<option value="'+parse[i].Id+'">'+parse[i].subjectName+'</option>');
                        }
                    }else
                    {
                        $('#subject').append('<option value="">No <?php echo $headings[0]['heading2']?> Found</option>');
                    }
                }
            })
        }else
        {
            $('#subject').append('<option value="">Select <?php echo $headings[0]['heading2']?></option>');
        }
    }
    
    $('#postForm').on('submit',function(e)
    {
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
                    toastr.success('<?php echo $headings[0]['heading3']?> Created Successfully');
                    $("#postForm")[0].reset();
                }else
                {
                    toastr.error(parse.message);
                    $("#postForm")[0].reset();
                }
            }
        })
    })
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
    
</script>