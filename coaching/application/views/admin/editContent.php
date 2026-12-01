                <?php $headings= $this->db->query('select *from dashboard')->result_array(); ?>
<div class="container-fluid">
    <div class="row">
        <div class="col-lg-12 col-sm-12 col-md-12" style="    height: 40px;
    background: #094e84b8;display:flex;justify-content:center;align-items:center;">
            <span class="text-light">Education | Edit Content</span>
        </div>
    </div>
</div>
<div class="container p-3 my-5 col-lg-11" style="box-shadow:0px 2px 3px 0px grey;background: white;">
    <div class="row">
        <div class="col-md-12 col-sm-12 col-lg-12 text-right">
            <a href="<?php echo base_url(); ?>admin/manage_contents" class="btn btn-dark">Back To List</a>
        </div>
    </div>
    <div class="row justify-content-center">
        <form id="postForm" class="w-100" action="<?php echo base_url(); ?>admin/updateContent" method="post" enctype="multipart/form-data">
            <div class="col-md-12">
                <input type="hidden" name="Id" value="<?php echo $content[0]['Id']; ?>">
                <div class="form-group row">
                    <div class="col-sm-12 col-md-6 col-lg-6">
                        <label class="h5 mt-3">Select <?php echo $headings[0]['heading1']?></label><br>
                        <select class="form-control" name="class" required onchange="getSubjects(this.value)">
                            <option value="">Select <?php echo $headings[0]['heading1']?></option>
                            <?php 
                                $getClasses= $this->db->query('select * from class')->result_array();
                                if(count($getClasses) > 0)
                                {
                                    foreach($getClasses as $k=>$v)
                                    {
                            ?>
                            <option value="<?php echo $v['Id']; ?>" <?php if($v['Id'] == $content[0]['class']){ echo "selected"; } ?>><?php echo $v['className']; ?></option>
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
                            <?php 
                                $getSubjects= $this->db->query('select * from subject where class='.$content[0]['class'])->result_array();
                                if(count($getSubjects) > 0)
                                {
                                    foreach($getSubjects as $k=>$v)
                                    {
                            ?>
                            <option value="<?php echo $v['Id']; ?>" <?php if($v['Id'] == $content[0]['subject']){ echo "selected"; } ?>><?php echo $v['subjectName']; ?></option>
                            <?php    
                                    }
                                }else{
                            ?>
                            <option value="">No <?php echo $headings[0]['heading2']?> Created</option>
                            <?php } ?>
                        </select>
                    </div>
                </div>
                <div class="form-group row">
                    <div class="col-sm-12 col-md-6 col-lg-6">
                        <label class="h5 mt-3">Select <?php echo $headings[0]['heading3']?></label><br>
                        <select class="form-control" name="book" id="book" required onchange="getLessons(this.value)">
                            <option value="">Select <?php echo $headings[0]['heading3']?></option>
                            <?php 
                                $getBooks= $this->db->query('select * from books where class='.$content[0]['class'].' and subject='.$content[0]['subject'])->result_array();
                                if(count($getBooks) > 0)
                                {
                                    foreach($getBooks as $k=>$v)
                                    {
                            ?>
                            <option value="<?php echo $v['Id']; ?>" <?php if($v['Id'] == $content[0]['book']){ echo "selected"; } ?>><?php echo $v['bookName']; ?></option>
                            <?php    
                                    }
                                }else{
                            ?>
                            <option value="">No <?php echo $headings[0]['heading3']?> Created</option>
                            <?php } ?>
                        </select>
                    </div>
                    <div class="col-sm-12 col-md-6 col-lg-6">
                        <label class="h5 mt-3">Select <?php echo $headings[0]['heading4']?></label><br>
                        <select class="form-control" name="lesson" id="lesson" required>
                            <option value="">Select <?php echo $headings[0]['heading4']?></option>
                            <?php 
                                $getLessons= $this->db->query('select * from lessons where class='.$content[0]['class'].' and subject='.$content[0]['subject'].' and book='.$content[0]['book'])->result_array();
                                if(count($getLessons) > 0)
                                {
                                    foreach($getLessons as $k=>$v)
                                    {
                            ?>
                            <option value="<?php echo $v['Id']; ?>" <?php if($v['Id'] == $content[0]['lesson']){ echo "selected"; } ?>><?php echo $v['lessonName']; ?></option>
                            <?php    
                                    }
                                }else{
                            ?>
                            <option value="">No <?php echo $headings[0]['heading4']?> Created</option>
                            <?php } ?>
                        </select>
                    </div>
                </div>
                <div class="form-group row">
                    <div class="col-sm-12 col-md-12 col-lg-12">
                        <label class="h5 mt-3">Title</label><br>
                        <input type="text" name="title" class="form-control" placeholder="Input Title" required="" value="<?php echo $content[0]['title']; ?>">
                    </div>
                </div>
                <div class="form-group row">
                    <div class="col-sm-12 col-md-12 col-lg-12">
                        <label class="h5 mt-3">Description</label><br>
                        <textarea class="form-control" name="description" id="description" placeholder="Enter Description"><?php echo $content[0]['description']; ?></textarea>
                    </div>
                </div>
                <div class="form-group row">
                    <div class="col-sm-12 col-md-8 col-lg-8">
                        <label class="h5 mt-3">Image</label><br>
                        <input type="file" name="image" class="form-control">
                    </div>
                    <div class="col-sm-12 col-md-4 col-lg-4">
                        <img src="<?php echo base_url(); ?><?php echo $content[0]['image'] ?>" style="height:100px;">
                    </div>
                </div>
                <div class="form-group row">
                    <div class="col-sm-12 col-md-12 col-lg-12">
                        <label class="h5 mt-3">Select Content Type</label><br>
                        <select class="form-control" name="contentType" onchange="getAccordingly(this.value)">
                            <option value="">Select Content Type</option>
                            <option value="1" <?php if($content[0]['contentType'] == 1){ echo "selected"; } ?>>Video Link</option>
                            <option value="2" <?php if($content[0]['contentType'] == 2){ echo "selected"; } ?>>Upload File</option>
                            <option value="3" <?php if($content[0]['contentType'] == 3){ echo "selected"; } ?>>Both</option>
                        </select>
                    </div>
                </div>
                <div class="form-group row <?php if($content[0]['contentType'] != 1){ echo "d-none"; } ?> videoLinkContent">
                    <div class="col-sm-12 col-md-6 col-lg-6">
                        <label class="h5 mt-3">Enter Embed Video Link</label><br>
                        <input type="text" name="content1" class="form-control" value="<?php echo (($content[0]['contentType'] == 1) ? $content[0]['content'] : ''); ?>" id="videocontent" placeholder="Input Content" <?php if($content[0]['contentType'] == 1){ echo "required"; } ?>>
                    </div>
                    <div class="col-sm-12 col-md-4 col-lg-4">
                        <label class="h5 mt-3">Enter Video Duration(in minutes)</label><br>
                        <input type="text" name="videoDuration1" class="form-control" value="<?php echo (($content[0]['contentType'] == 1) ? $content[0]['videoDuration'] : ''); ?>" id="videocontentduration" placeholder="Input Content Duration" <?php if($content[0]['contentType'] == 1){ echo "required"; } ?>>
                    </div>
                </div>
                <div class="form-group row <?php if($content[0]['contentType'] != 2){ echo "d-none"; } ?> fileContent">
                    <div class="col-sm-12 col-md-12 col-lg-12">
                        <label class="h5 mt-3">Upload File</label><br>
                        <input type="file" name="content2" class="form-control" id="fileContent" accept="application/pdf">
                    </div>
                </div>
                <div class="form-group row  <?php if($content[0]['contentType'] != 3){ echo "d-none"; } ?> bothContent">
                    <div class="col-sm-12 col-md-4 col-lg-4">
                        <label class="h5 mt-3">Enter Embed Video Link</label><br>
                        <input type="text" name="content3" value="<?php echo (($content[0]['contentType'] == 3) ? $content[0]['content'] : ''); ?>" class="form-control" id="bothVideocontent" placeholder="Input Content" <?php if($content[0]['contentType'] == 3){ echo "required"; } ?>>
                    </div>
                    <div class="col-sm-12 col-md-3 col-lg-3">
                        <label class="h5 mt-3">Enter Video Duration</label>(in minutes)<br>
                        <input type="text" name="videoDuration3" class="form-control" value="<?php echo (($content[0]['contentType'] == 3) ? $content[0]['videoDuration'] : ''); ?>" id="bothVideocontentduration" placeholder="Input Content Duration" <?php if($content[0]['contentType'] == 3){ echo "required"; } ?>>
                    </div>
                    <div class="col-sm-12 col-md-4 col-lg-4">
                        <label class="h5 mt-3">Upload File</label><br>
                        <input type="file" name="documentContent" class="form-control" id="bothFileContent" accept="application/pdf">
                    </div>

                </div>
                <div class="form-group row">
                    <div class="col-sm-12 col-md-12 col-lg-12">
                        <label class="h5 mt-3">Slug</label><br>
                        <input type="text" name="slug" class="form-control" value="<?php echo $content[0]['slug']; ?>" placeholder="Input Slug" required="">
                    </div>
                </div>
            </div>
            <div class="form-group row">
                <div class="col-sm-12 col-md-12 col-lg-12 text-center">
                    <button type="submit" class="btn btn-primary">Update Now</button>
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
                    {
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
        $('#lesson').empty();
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
                        $('#lesson').append('<option value="">Select <?php echo $headings[0]['heading4']?></option>');
                        $('#book').append('<option value="">Select <?php echo $headings[0]['heading3']?></option>');
                        for(let i=0;i<parse.length;i++)
                        {
                            $('#book').append('<option value="'+parse[i].Id+'">'+parse[i].bookName+'</option>');
                        }
                    }else
                    {
                        $('#book').append('<option value="">No <?php echo $headings[0]['heading2']?> Found</option>');
                    }
                }
            })
        }else
        {
            $('#lesson').append('<option value="">Select <?php echo $headings[0]['heading4']?></option>');
            $('#book').append('<option value="">Select <?php echo $headings[0]['heading3']?></option>');
        }
    }

    function getSubjects(val)
    {
        $('#subject').empty();
        $('#book').empty();
        $('#lesson').empty();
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
                        $('#lesson').append('<option value="">Select Lesson</option>');
                        $('#book').append('<option value="">Select Book</option>');
                        $('#subject').append('<option value="">Select Subject</option>');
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
            $('#lesson').append('<option value="">Select <?php echo $headings[0]['heading4']?></option>');
            $('#book').append('<option value="">Select <?php echo $headings[0]['heading3']?></option>');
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
                    toastr.success('Content Updated Successfully');
                    setTimeout(function()
                    {
                        location.href="<?php echo base_url();?>admin/manage_contents";
                    },3000);
                }else
                {
                    toastr.error(parse.message);
                }
            }
        })
    })
</script>