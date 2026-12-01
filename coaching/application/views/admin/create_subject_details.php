<div class="container-fluid">
        <?php $headings= $this->db->query('select *from dashboard')->result_array(); ?>
    <div class="row">
        <div class="col-lg-12 col-sm-12 col-md-12" style="    height: 40px;
    background: #094e84b8;display:flex;justify-content:center;align-items:center;">
            <sapn class="text-light">Education | Add <?php echo $headings[0]['heading2']?> Detials</sapn>
        </div>
    </div>
</div>
<div class="container p-3 my-5 col-lg-11" style="box-shadow:0px 2px 3px 0px grey;background: white;">
    <div class="row">
        <div class="col-md-12 col-sm-12 col-lg-12 text-right">
            <a href="<?php echo base_url(); ?>admin" class="btn btn-dark">Go to Dashboard</a>
        </div>
    </div>
    <div class="row justify-content-center">
        <form id="postForm" class="w-100" action="<?php echo base_url(); ?>admin/courseDetais" method="post" enctype="multipart/form-data">
            <div class="col-md-12">
                <div class="form-group row ">
                    <div class="col-sm-12 col-md-3 col-lg-3">
                        <label class="mt-3">Select <?php echo $headings[0]['heading1']?></label><br>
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
                    <div class="col-sm-12 col-md-3 col-lg-3">
                        <label class="h5 mt-3">Select <?php echo $headings[0]['heading2']?></label><br>
                        <select class="form-control" name="subject" id="subject" required >
                            <option value="">Select <?php echo $headings[0]['heading2']?></option>
                        </select>
                    </div>
                </div>
                <div class="form-group row">
                    <div class="col-sm-12 col-md-12 col-lg-12">
                        <label class="h5 mt-3"><?php echo $headings[0]['heading2']?> Name</label><br>
                        <input type="text" name="subjectName" id="subjectname" class="form-control" placeholder="Input <?php echo $headings[0]['heading2']?>  Name" required="" onchange="createSlug(this.value)" onkeypress="return blockSpecialChar(event)">
                    </div>
                </div>
                <div class="form-group">
                    <label><?php echo $headings[0]['heading2']?> Image</label>
                    <input type="file" name="examFile" class="form-control" accept="image/*" required>
                </div>
                <div class="form-group ">
                        <label>Courses Type</label>
                        <select class="form-control" name="type" onchange="showPriceAccordingly(this.value)">
                            <option value="">Select Course Type</option>
                            <option value="Paid">Paid</option>
                            <option value="Free">Free</option>
                        </select>
                    </div>
                    <div class="form-group d-none priceDiv">
                        <label>Courses Price</label>
                        <input type="number" name="price" class="form-control" placeholder="Enter Price">
                    </div>
                <div class="form-group row">
                    <div class="col-sm-12 col-md-12 col-lg-12">
                        <label class="h5 mt-3">Slug</label><br>
                        <input type="text" name="slug" id="slug"  readonly  class="form-control" placeholder="Input Slug" required="">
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
    $('#postForm').on('submit',function(e)
    {
        e.preventDefault();
        let data = new FormData(this);
        $.ajax({
            url:$(this).attr('action'),
            data:data,
            processData:false,
            contentType:false,
            type:$(this).attr('method'),
            success:function(res)
            {
                let parse = JSON.parse(res);
                if(parse.status == 'success')
                {
                    toastr.success('<?php echo $headings[0]['heading2']?> Created Successfully');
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

    function showPriceAccordingly(val)
    {
        if(val == 'Paid')
        {
            $('input[name="examPrice"]').val('');
            $('.priceDiv').removeClass('d-none');
        }else{
            $('input[name="examPrice"]').val(0);
            $('.priceDiv').addClass('d-none');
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
            $('#subject').append('<option value="">Select <?php echo $headings[0]['heading2']?></option>');
        }
    }
    

</script>