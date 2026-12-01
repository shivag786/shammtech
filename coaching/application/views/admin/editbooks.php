<?php $headings= $this->db->query('select *from dashboard')->result_array(); ?>
<div class="container-fluid">
    <div class="row">
        <div class="col-lg-12 col-sm-12 col-md-12" style="height: 40px;
    background: #094e84b8;display:flex;justify-content:center;align-items:center;">
            <sapn class="text-light"> Edit <?php echo $headings[0]['heading3']?></span>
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
        <form id="postForm" class="w-100" action="<?php echo base_url(); ?>admin/updatebook/<?php echo $editbooks[0]['Id']; ?>"
         method="post" enctype="multipart/form-data">
            <div class="col-md-12">
                <div class="form-group row">
                    <div class="col-sm-12 col-md-6 col-lg-6">
                        <label class=" mt-3">Select <?php echo $headings[0]['heading1']?></label><br>
                        <select class="form-control" name="class" required onchange="getSubjects(this.value)">
                            <option value="<?php echo $editbooks[0]['class'] ?>"><?php echo $exams[0]['className']; ?></option>
                            <?php 
                                $getClasses= $this->db->query('select * from class where Id !='.$exams[0]['Id'])->result_array();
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
                            <?php 
                                 $getbook= $this->db->query('select * from subject where Id='.$editbooks[0]['subject'])->result_array();
                            ?>
                            <option value="<?php echo $editbooks[0]['subject'] ?>">
                                <?php 
                                   
                                  echo $getbook[0]['subjectName'];
                                  ?></option>
                                  <?php 
                                     $getbooks_wise= $this->db->query('select * from subject where class="'.$editbooks[0]['class'].'"and 
                                        Id!='.$editbooks[0]['subject']  )->result_array();
                                if(count($getbooks_wise) > 0)
                                {
                                    foreach($getbooks_wise as $kc=>$get_wise)
                                    {
                            ?>
                            <option value="<?php echo $get_wise['Id']; ?>"><?php echo $get_wise['subjectName']; ?></option>
                            <?php    
                                    }
                                }
                                   ?>
                        </select>
                    </div>
                </div>
                <div class="form-group row">
                    <div class="col-sm-12 col-md-6 col-lg-6">
                        <label class=" mt-3"> <?php echo $headings[0]['heading3']?> name</label><br>
                        <input type="text" name="bookName" class="form-control" value="<?php echo $editbooks[0]['bookName'] ?>"
                        onchange="createSlug(this.value)" onkeypress="return blockSpecialChar(event)">
                    </div>
                    
                    <div class="col-sm-12 col-md-6 col-lg-6">
                        <label class=" mt-3">Slug</label><br>
                        <input type="text" id="slug" name="slug" class="form-control" placeholder="Input Slug" readonly
                        value="<?php echo $editbooks[0]['slug'] ?>">
                    </div>
                </div>
                <div class="form-group row">
                    <div class="col-sm-6 col-md-6 col-lg-6">
                        <label class="h5 mt-3">Image</label><br>
                        <input type="file" name="image" class="form-control"  
                        >
                    </div>
                    <div class="col-sm-6 col-md-6 col-lg-6">
                    <img src="<?php echo $editbooks[0]['image'] ?>" name="old_book_image" style="height: 100px;width: 100px;" >
                    </div>
                </div>
                <div class="form-group row">
                    <div class="col-sm-12 col-md-12 col-lg-12">
                        <label class="h5 mt-3">Short Description</label><br>
                        <textarea class="form-control"  name="short_desc" id="shortdescription"  required><?php echo $editbooks[0]['short_desc'] ?></textarea>
                    </div>
                </div>
                <div class="form-group row">
                    <div class="col-sm-12 col-md-12 col-lg-12">
                        <label class="h5 mt-3">Long Description</label><br>
                        <textarea class="form-control"  name="long_desc" id="longdescription" required 
                        ><?php echo $editbooks[0]['long_desc'] ?>
                        </textarea>
                    </div>
                </div>
            </div>
            <div class="form-group row">
                <div class="col-sm-12 col-md-12 col-lg-12 ml-3">
                    <button type="submit" class="btn btn-primary">update</button>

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
                    {   $('#subject').append('<option value="">choose  </option>');
                        for(let i=0;i<parse.length;i++)
                        {
                            $('#subject').append('<option value="'+parse[i].Id+'">'+parse[i].subjectName+'</option>');
                        }
                    }else
                    {
                        $('#subject').append('<option value="">No  Found</option>');
                    }
                }
            })
        }else
        {
            $('#subject').append('<option value="">Select </option>');
        }
    }
    
    // $('#postForm').on('submit',function(e)
    // {
    //     e.preventDefault();
    //     let data = new FormData(this);
    //     $.ajax({
    //         url:$(this).attr('action'),
    //         data:data,
    //         type:$(this).attr('method'),
    //         cache: false,
    //         contentType: false,
    //         processData: false,
    //         success:function(res)
    //         {
    //             let parse = JSON.parse(res);
    //             if(parse.status == 'success')
    //             {
    //                 toastr.success('Book Created Successfully');
    //                 $("#postForm")[0].reset();
    //             }else
    //             {
    //                 toastr.error(parse.message);
    //                 $("#postForm")[0].reset();
    //             }
    //         }
    //     })
    // })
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
    
    function createSlug(val)
    {
        let slug = val.replaceAll(' ','-');
        $('#slug').val(slug);
    }

    $('#postForm').on('submit',function(e)
    {
        e.preventDefault();
        let data = new FormData(this);
        $.ajax({
            url:$(this).attr('action'),
            data:data,
            type:$(this).attr('method'),
            contentType: false,
            cache: false,
            processData:false,
            success:function(res)
            {
                let parse = JSON.parse(res);
                if(parse.status == 'success')
                {
                    toastr.success('<?php echo $headings[0]['heading3']?> Created Successfully');
                    $("#postForm")[0].reset();
                     // window.location.href='admin/manage_books';
                    setTimeout(function()
                    {
                        location.href="<?php echo base_url();?>admin/manage_books";
                    },4000);
                }else
                {
                    toastr.error(parse.message);
                    $("#postForm")[0].reset();
                    setTimeout(function()
                    {
                        location.href="<?php echo base_url();?>admin/manage_books";
                    },4000);
                    // window.location.href='admin/manage_books';
                }
            }
        })
    })
</script>