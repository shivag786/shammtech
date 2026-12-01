<div class="container-fluid">
        <?php $headings= $this->db->query('select *from dashboard')->result_array(); ?>
    <div class="row row1">
        <div class="col-lg-12 col-sm-12 col-md-12" style="    height: 40px;
    background: #094e84b8;display:flex;justify-content:center;align-items:center;">
            <sapn class="text-light">Education | Add <?php echo $headings[0]['heading2']?></sapn>
        </div>
    </div>
</div>
<div class="container p-3 my-5 col-lg-10" style="box-shadow:0px 2px 3px 0px grey;background: white;">
    <div class="row ">
        <div class="col-md-12 col-sm-12 col-lg-12 text-right">
            <a href="<?php echo base_url(); ?>admin/manage_subject" class="btn btn-dark">Back To List</a>
        </div>
    </div>
    <div class="row justify-content-center ">
        <form id="postForm" class="w-100" action="<?php echo base_url(); ?>admin/postSubject" method="post" enctype="multipart/form-data">
            <div class="col-md-12">
                <div class="form-group row">
                    <div class="col-sm-12 col-md-3 col-lg-3">
                        <label class="h5 mt-4">Select <?php echo $headings[0]['heading1']?></label><br>
                        <select class="form-control" name="class" required>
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
                    <div class="col-sm-12 col-md-4 col-lg-4">
                        <label class="h5 mt-4"><?php echo $headings[0]['heading2']?> Name</label><br>
                        <input type="text" name="subjectName" id="subjectname" class="form-control" placeholder="Input <?php echo $headings[0]['heading2']?>  Name" required="" onchange="createSlug(this.value)" onkeypress="return blockSpecialChar(event)">
                    </div>
                    <div class="col-sm-12 col-md-4 col-lg-4">
                        <label class="mt-3"><?php echo $headings[0]['heading2']?> Image</label>
                        <input type="file" name="examFile" class="form-control" accept="image/*" required>
                    </div>
                </div>
                <div class="row mt-2">
                    <div class="col-sm-12 col-md-3 col-lg-3">
                        <label class="h5 ">Demo Video Link</label><br>
                        <input type="text" name="demoFile" class="form-control" placeholder="">
                    </div>
                    <div class="col-sm-12 col-md-2 col-lg-3">
                        <label class="h5 ">Slug</label><br>
                        <input type="text" name="slug" id="slug" readonly  class="form-control" placeholder="Input Slug" required="">
                    </div>
                    <div class="form-group col-sm-12 col-md-3 col-lg-3">
                        <label>Courses Type</label>
                        <select class="form-control" name="type" onchange="showPriceAccordingly(this.value)">
                            <option value="">Select Course Type</option>
                            <option value="Paid">Paid</option>
                            <option value="Free">Free</option>
                        </select>
                    </div>
                    <div class="form-group d-none priceDiv col-sm-12 col-md-3 col-lg-3">
                        <label>Courses Price</label>
                        <input type="number" name="price" class="form-control" placeholder="Enter Price">
                    </div>
                </div>
                <div class="form-group row">
                    <h6 class=" pl-3 mt-2">Course Detials Infromation</h6> 
                </div>
                <div class="form-group pl-1 row  p-1">
                    <div class="col-sm-12 col-md-3 col-lg-3 ">
                        <label class="h4 mt-3">Duration</label><br>
                        <div class=" form-group row mt-2 ">
                            <div class="col-sm-6 col-md-6 col-lg-6 mb-4">
                                <input type="number" name="duration" class="form-control "  required="">
                            </div>
                            <div class="col-sm-6 col-md-6 col-lg-6 ">
                                    <select class="form-control " name="days">
                                    <option value="Days">Days</option>
                                    <option value="Weeks">Weeks</option>
                                    <option value="Mouth">Mounth</option>
                                    <option value="Year">Year</option>
                                </select>
                            </div>
                            
                        </div>
                    </div>
                    <div class="col-sm-12 col-md-2 col-lg-2">
                        <label class="h5 mt-4">Total Lectures</label><br>
                        <input type="number" name="lectures"class="form-control" placeholder="" required>
                    </div>
                    <div class="col-sm-12 col-md-2 col-lg-2">
                        <label class="h5 mt-4">Students</label><br>
                        <input type="number" name="enrollStudent"  class="form-control" placeholder="" required>
                    </div>
                    <div class="col-sm-12 col-md-2 col-lg-2">
                        <label class="h5 mt-4">Language</label><br>
                        <select class="form-control" name="language">
                            <option value="">Select Language</option>
                            <option value="English">English</option>
                            <option value="Hindi">Hindi</option>
                            <option value="English/Hindi">English/Hindi</option>
                        </select>
                    </div>
                    <div class="col-sm-12 col-md-3 col-lg-3 mt-2">
                        <?php  $getfilter=$this->db->query(' select * from filters')->result_array(); ?>
                        <label class="h5 mt-3">Select Filter</label><br>
                        <select class="form-control" name="filter">
                            <?php if (count($getfilter)>0){ ?>
                            <option value="">Select Filter</option>
                            <?php foreach ($getfilter as $key => $value) {  ?>
                            <option value="<?php echo $value['filter_name']?>"><?php echo $value['filter_name']?></option>
                            <?php } }?>
                        </select>
                    </div>
                    <div class="col-sm-12 col-md-12 col-lg-12">
                        <label class="h5 mt-4">Course Description</label><br>
                        <textarea class="form-control ckeditor"  name="description"></textarea>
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
        data.append('description',CKEDITOR.instances.description.getData());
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
                    setTimeout(function()
                    {
                        location.href="<?php echo base_url();?>admin/manage_subject";
                    },3000);         
            
                    // $("#postForm")[0].reset();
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
        }
        else
        {
            $('input[name="examPrice"]').val(0);
            $('.priceDiv').addClass('d-none');
        }
    }
    
</script>