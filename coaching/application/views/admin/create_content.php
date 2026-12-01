 <?php $headings= $this->db->query('select *from dashboard')->result_array(); ?>
<div class="container-fluid">
    <div class="row row1">
        <div class="col-lg-12 col-sm-12 col-md-12" style="    height: 40px;
    background: #094e84b8;display:flex;justify-content:center;align-items:center;">
            <sapn class="text-light"> Education | Add Content</sapn>
        </div>
    </div>
</div>
<div class="container p-3 my-3 col-lg-10" style="box-shadow:0px 2px 3px 0px grey;background: white;">
    <div class="row">
        <div class="col-md-12 col-sm-12 col-lg-12 text-right">
            <a href="<?php echo base_url(); ?>admin/manage_contents" class="btn btn-dark">Back To List</a>
        </div>
    </div>
    <div class="row justify-content-center">
        <form id="postForm" class="w-100" action="<?php echo base_url(); ?>admin/postContent" method="post" enctype="multipart/form-data">
            <div class="col-md-12">
                <div class="form-group row">
                    <div class="col-sm-12 col-md-3 col-lg-4">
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
                    <div class="col-sm-12 col-md-3 col-lg-4">
                        <label class="h5 mt-3">Select <?php echo $headings[0]['heading2']?></label><br>
                        <select class="form-control" name="subject" id="subject" required onchange="getBooks(this.value)">
                            <option value="">Select <?php echo $headings[0]['heading2']?></option>
                        </select>
                    </div>
                    <div class="col-sm-12 col-md-3 col-lg-4">
                        <label class="h5 mt-3">Select <?php echo $headings[0]['heading4']?></label><br>
                        <select class="form-control" name="lesson" id="book" required>
                            <option value="">Select <?php echo $headings[0]['heading4']?></option>
                        </select>
                    </div>
                    <!-- <div class="col-sm-12 col-md-3 col-lg-3">
                        <label class="h5 mt-3">Select <?php echo $headings[0]['heading4']?></label><br>
                        <select class="form-control" name="lesson" id="lesson" >
                            <option value="">Select <?php echo $headings[0]['heading4']?></option>
                        </select>
                    </div> -->
                </div>
                <div class="form-group row">
                    <div class="col-sm-12 col-md-4 col-lg-5">
                        <label class="h5 mt-3">Title</label><br>
                        <input type="text" name="title" class="form-control" placeholder="Input Title" required=""  onchange="createSlug(this.value)" onkeypress="return blockSpecialChar(event)">
                    </div>
                    <div class="col-sm-12 col-md-8 col-lg-7 form-group">
                        <label class="h5 mt-3">Description</label><br>
                        <textarea class="form-control" name="description" id="description" placeholder="Enter Description" required></textarea>
                    </div>
                </div>
                <div class="form-group row">
                    <div class="col-sm-12 col-md-6 col-lg-6">
                        <label class="h5 mt-3">Image</label><br>
                        <input type="file" name="image" class="form-control" required="">
                    </div>
                </div>
                <div class="row">
                    <div class="form-group col-md-6">
                        <label>Courses Type</label>
                        <select class="form-control" name="type" onchange="showPriceAccordingly(this.value)">
                            <option value="">Select courses Type</option>
                            <option value="Paid">Paid</option>
                            <option value="Free">Free</option>
                        </select>
                    </div>
                    <div class="form-group d-none priceDiv col-md-6">
                        <label>Courses Price</label>
                        <input type="number" name="price" class="form-control" placeholder="Enter Price">
                    </div>
                </div>
                <div class="form-group row">
                    <div class="col-sm-6 col-md-6 col-lg-6">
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
                    <div class="col-sm-6 col-md-6 col-lg-6">
                        <label class="h5 mt-3">Select Content Type</label><br>
                        <select class="form-control" name="contentType" onchange="getAccordingly(this.value)">
                            <option value="">Select Content Type</option>
                            <option value="1">Video Link</option>
                            <option value="2">Upload File</option>
                            <option value="3">Both</option>
                        </select>
                    </div>
                </div>
                <div class="form-group row d-none videoLinkContent">
                    <div class="col-sm-12 col-md-6 col-lg-6">
                        <label class="h5 mt-3">Enter Embed Video Link</label><br>
                        <input type="text" name="content1" class="form-control" id="videocontent" placeholder="Input Content">
                    </div>
                    <div class="col-sm-12 col-md-6 col-lg-6">
                        <label class="h5 mt-3">Enter Video Duration</label><br>
                        <input type="text" name="videoDuration1" class="form-control" id="videocontentduration" placeholder="Input Content Duration">
                    </div>
                </div>
                <div class="form-group row d-none fileContent">
                    <div class="col-sm-6 col-md-6 col-lg-6">
                        <label class="h5 mt-3">Hand Out</label><br>
                        <input type="file" name="content2" class="form-control" required="" id="fileContent" accept="application/pdf">
                    </div>
                    <div class="col-sm-6 col-md-6 col-lg-6">
                        <label class="h5 mt-3">Assignment </label><br>
                        <input type="file" name="assignmentcontent2" class="form-control" id="fileContent" accept="application/pdf">
                    </div>
                </div>
                <div class="form-group row d-none bothContent">
                    <div class="col-sm-12 col-md-6 col-lg-6">
                        <label class="h5 mt-3">Enter Embed Video Link</label><br>
                        <input type="text" name="content3" class="form-control" id="bothVideocontent" placeholder="Input Content">
                    </div>
                    <div class="col-sm-12 col-md-6 col-lg-6">
                        <label class="h5 mt-3">Enter Video Duration</label><br>
                        <input type="text" name="videoDuration3" class="form-control" id="bothVideocontentduration" placeholder="Input Content Duration">
                    </div>
                    <div class="col-sm-12 col-md-6 col-lg-6">
                        <label class="h5 mt-3">Hand Out</label><br>
                        <input type="file" name="documentContent" class="form-control" id="bothFileContent" accept="application/pdf">
                    </div>
                    <div class="col-sm-6 col-md-6 col-lg-6">
                        <label class="h5 mt-3">Assignment s</label><br>
                        <input type="file" name="assignmentcontent" class="form-control" id="bothFileContent" accept="application/pdf">
                    </div>
                </div>
                <div class="form-group row">
                    <div class="col-sm-12 col-md-12 col-lg-12">
                        <label class="h5 mt-3">Slug</label><br>
                        <input type="text" id="slug" name="slug" class="form-control" readonly placeholder="Input Slug" required="">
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

    function getAccordingly(val)
    {
        if(val == 1)
        {
            $('.bothContent').addClass('d-none');
            $('#bothVideocontent').attr('required',false);
            $('#bothFileContent').attr('required',false);
            $('#bothVideocontentduration').attr('required',false);
            $('#videocontent').attr('required',true);
            $('#videocontentduration').attr('required',true);
            $('#fileContent').attr('required',false);
            $('.videoLinkContent').removeClass('d-none');
            $('.fileContent').addClass('d-none');
        }else if(val == 2)
        {
            $('.bothContent').addClass('d-none');
            $('#bothVideocontent').attr('required',false);
            $('#bothFileContent').attr('required',false);
            $('#bothVideocontentduration').attr('required',false);
            $('#videocontentduration').attr('required',false);
            $('#videocontent').attr('required',false);
            $('#fileContent').attr('required',true);
            $('.videoLinkContent').addClass('d-none');
            $('.fileContent').removeClass('d-none');
        }else if(val == 3)
        {
            $('.bothContent').removeClass('d-none');
            $('#bothVideocontent').attr('required',true);
            $('#bothVideocontentduration').attr('required',true);
            $('#bothFileContent').attr('required',true);
            $('#videocontentduration').attr('required',false);
            $('#videocontent').attr('required',false);
            $('#fileContent').attr('required',false);
            $('.videoLinkContent').addClass('d-none');
            $('.fileContent').addClass('d-none');
        }else
        {
            $('.bothContent').addClass('d-none');
            $('#bothVideocontentduration').attr('required',false);
            $('#bothVideocontent').attr('required',false);
            $('#bothFileContent').attr('required',false);
            $('#videocontent').attr('required',false);
            $('#videocontentduration').attr('required',false);
            $('#fileContent').attr('required',false);
            $('.videoLinkContent').addClass('d-none');
            $('.fileContent').addClass('d-none');
        }
    }

    function getLessons(val)
    {
        $('#lesson').empty();
        if(val != '')
        {
            $.ajax({
                url:'<?php echo base_url(); ?>Admin/getLessons',
                data:{id:val},
                type:'post',
                success:function(res)
                {
                    let parse = JSON.parse(res);
                    if(parse.length > 0)
                    {   $('#lesson').append('<option value="">Choose <?php echo $headings[0]['heading4']?></option>');
                        for(let i=0;i<parse.length;i++)
                        {    
                            $('#lesson').append('<option value="'+parse[i].Id+'">'+parse[i].lessonName+'</option>');
                        }
                    }else
                    {
                        $('#lesson').append('<option value="">No <?php echo $headings[0]['heading4']?> Found</option>');
                    }
                }
            })
        }else
        {
            $('#lesson').append('<option value="">Select <?php echo $headings[0]['heading4']?></option>');
        }
    }
    
    function getBooks(val)
    {
        $('#book').empty();
        if(val != '')
        {
            $.ajax({
                url:'<?php echo base_url(); ?>Admin/getChapter',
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
                            $('#book').append('<option value="'+parse[i].Id+'">'+parse[i].lessonName+'</option>');
                        }
                    }else
                    {
                        $('#book').append('<option value="">No <?php echo $headings[0]['heading4']?> Found</option>');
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
                    toastr.success('Content Created Successfully');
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
</script>