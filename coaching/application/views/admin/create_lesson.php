<div class="container-fluid">
                <?php $headings= $this->db->query('select *from dashboard')->result_array(); ?>
    <div class="row">
        <div class="col-lg-12 col-sm-12 col-md-12" style="    height: 40px;
    background: #094e84b8;display:flex;justify-content:center;align-items:center;">
            <sapn class="text-light"> Add <?php echo $headings[0]['heading4']?></sapn>
        </div>
    </div>
</div>
<div class="container-fluid p-3 my-5 col-lg-10" style="box-shadow:0px 2px 3px 0px grey;background: white;">
    <div class="row">
        <div class="col-md-12 col-sm-12 col-lg-12 text-right">
            <a href="<?php echo base_url(); ?>admin/manage_lessons" class="btn btn-dark">Back To List</a>
        </div>
    </div>
    <div class="row justify-content-center">
        <form id="postForm" class="w-100" action="<?php echo base_url(); ?>admin/postLessons" method="post" enctype="multipart/form-data">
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
                        <label class="h5 mt-3">Select <?php echo $headings[0]['heading2']?></label><br>
                        <select class="form-control" name="subject" id="subject" required onchange="getBooks(this.value)">
                            <option value="">Select <?php echo $headings[0]['heading2']?></option>
                        </select>
                    </div>
                </div>
                <!--<div class="form-group row">-->
                   
                <!--</div>-->
                <div class="form-group row">
                <div class="col-sm-12 col-md-6 col-lg-6">
                        <label class="h5 mt-3">Select <?php echo $headings[0]['heading3']?></label><br>
                        <select class="form-control" name="book" id="book" required>
                            <option value="">Select <?php echo $headings[0]['heading3']?></option>
                        </select>
                    </div>

               
                    <div class="col-sm-12 col-md-6 col-lg-6">
                        <label class="h5 mt-3"><?php echo $headings[0]['heading4']?> Name</label><br>
                        <input type="text" name="lessonName" class="form-control" placeholder="Input <?php echo $headings[0]['heading4']?> Name" required=""  onchange="createSlug(this.value)" onkeypress="return blockSpecialChar(event)">
                    </div>
                </div>
                <div class="form-group row">
                    <div class="col-sm-12 col-md-6 col-lg-6">
                        <label class="h5 mt-3">Work Book</label><br>
                        <input type="file" name="pdffile" class="form-control" accept="application/pdf">
                    </div>

                    <div class="col-sm-12 col-md-6 col-lg-6">
                        <label class="h5 mt-3">Slug</label><br>
                        <input type="text" id="slug" name="slug" readonly class="form-control" placeholder="Input Slug" required="">
                        <small style="color:red">if your lesson name is true lesson then write slug true-lesson</small>
                    </div>
                </div>
                <div class="form-group row">
                <div class="col-sm-12 col-md-12 col-lg-12 ">
                    <button type="submit" class="btn btn-primary">Add Now</button>
                    <button type="reset" class="btn btn-danger">Cancel</button>
                </div>
                </div>
            </div>
        </form>
    </div>
</div>
<script>

    function getBooks(val)
    {
        $('#book').empty();
        if(val != '')
        {
            $.ajax({
                url:'<?php echo base_url(); ?>Admin/getBooks',
                data:{id:val},
                type:'post',
                success:function(res)
                {
                    let parse = JSON.parse(res);
                    if(parse.length > 0)
                    {
                        $('#book').append('<option value="">Choose <?php echo $headings[0]['heading3']?></option>');
                        for(let i=0;i<parse.length;i++)
                        {
                            $('#book').append('<option value="'+parse[i].Id+'">'+parse[i].bookName+'</option>');
                        }
                    }else
                    {
                        $('#book').append('<option value="">No <?php echo $headings[0]['heading3']?> Found</option>');
                    }
                }
            })
        }else
        {
            $('#book').append('<option value="">Select <?php echo $headings[0]['heading3']?></option>');
        }
    }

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
            $('#subject').append('<option value="">Select <?php echo $headings[0]['heading3']?></option>');
        }
    }
    
    $('#postForm').on('submit',function(e)
    {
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
                let parse = JSON.parse(res);
                if(parse.status == 'success')
                {
                    toastr.success('<?php echo $headings[0]['heading4']?> Created Successfully');
                    $("#postForm")[0].reset();
                }else
                {
                    toastr.error(parse.message);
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