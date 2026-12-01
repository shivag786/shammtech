<div class="container-fluid">
    <div class="row">
        <div class="col-lg-12 col-sm-12 col-md-12" style="    height: 40px;
    background: #094e84b8;display:flex;justify-content:center;align-items:center;">
            <sapn class="text-light"> Edit Lessons</sapn>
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
        <form id="postForm" class="w-100" action="<?php echo base_url(); ?>admin/updatelesson/<?php echo $editlesson[0]['Id']; ?>" method="post" enctype="multipart/form-data">
            <div class="col-md-12">
                <div class="form-group row">
                    <div class="col-sm-12 col-md-6 col-lg-6">
                        <label class=" mt-3">Select Class</label><br>
                        <select class="form-control" name="class" required onchange="getSubjects(this.value)">
                            <?php  $getClasses_ame_only= $this->db->query('select * from class where Id='.$editlesson[0]['class'])->result_array(); ?>
                            <option value="<?php echo $editlesson[0]['class'] ?>">
                                <?php
                               
                                  echo $getClasses_ame_only[0]['className'];
                                  ?></option>
                            <?php 
                                $getClasses= $this->db->query('select * from class where Id!='.$editlesson[0]['class'])->result_array();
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
                            <option value="">No Class Created</option>
                            <?php } ?>
                        </select>
                    </div>
                     <div class="col-sm-12 col-md-6 col-lg-6">
                        <label class="h5 mt-3">Select Subject</label><br>
                        <select class="form-control" name="subject" id="subject"  onchange="getBooks(this.value)">
                            <?php  $getsubject_ame_only= $this->db->query('select * from subject where Id='.$editlesson[0]['subject'])->result_array();
                            ?>
                            <option value="<?php echo $editlesson[0]['subject']; ?>"> 
                                <?php 
                                  echo $getsubject_ame_only[0]['subjectName'];
                                  ?></option>
                                  <?php 
                                     $getsubject_class_wise= $this->db->query('select * from subject where class="'.$editlesson[0]['class'].'"and 
                                        Id!='.$editlesson[0]['subject']  )->result_array();
                                if(count($getsubject_class_wise) > 0)
                                {
                                    foreach($getsubject_class_wise as $kc=>$gsc)
                                    {
                            ?>
                            <option value="<?php echo $gsc['Id']; ?>"><?php echo $gsc['subjectName']; ?></option>
                            <?php    
                                    }
                                }
                                   ?>

                        </select>
                    </div>
                </div>
                <!--<div class="form-group row">-->
                   
                <!--</div>-->
                <div class="form-group row">
                    <div class="col-sm-12 col-md-6 col-lg-6">
                        <label class="h5 mt-3">Select Book</label><br>
                        <select class="form-control" name="book" id="book" >
                           <?php     $getbook_series= $this->db->query('select * from books where Id='.$editlesson[0]['book'])->result_array(); ?>
                            <option value="<?php echo $editlesson[0]['book']; ?>">
                                 <?php 

                                  echo $getbook_series[0]['bookName'];
                                  ?>
                            </option>
                            <?php 
                                $getbook_name= $this->db->query('select * from books where class="'.$editlesson[0]['class'].'" 
                                    and subject='.$editlesson[0]['subject'].' and Id!='.$editlesson[0]['book']  )->result_array();
                                if(count($getbook_name) > 0)
                                {
                                    foreach($getbook_name as $kc=>$gsc)
                                    {
                            ?>
                            <option value="<?php echo $gsc['Id']; ?>"><?php echo $gsc['bookName']; ?></option>
                            <?php    
                                    }
                                }
                                   ?>
                        </select>
                    </div>
               
                    <div class="col-sm-12 col-md-6 col-lg-6">
                        <label class="h5 mt-3">Lesson Name</label><br>
                        <input type="text" name="lessonName" class="form-control" placeholder="Input Lesson Name" required="" value="<?php echo $editlesson[0]['lessonName'] ?>">
                    </div>
                </div>
                <div class="form-group row">
                    <div class="col-sm-12 col-md-6 col-lg-6">
                        <label class="h5 mt-3">Slug</label><br>
                        <input type="text" name="slug" class="form-control" placeholder="Input Slug" required=""
                         value="<?php echo $editlesson[0]['slug'] ?>">
                        <small style="color:red">if your lesson name is true lesson then write slug true-lesson</small>
                    </div>
                </div>
            </div>
            <div class="form-group row">
                <div class="col-sm-12 col-md-12 col-lg-12 text-center">
                    <button type="submit" class="btn btn-primary">Update Now</button>
                    <button type="reset" class="btn btn-danger">Cancel</button>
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
                    { $('#book').append('<option value="">choose book</option>');
                        for(let i=0;i<parse.length;i++)
                        {
                            $('#book').append('<option value="'+parse[i].Id+'">'+parse[i].bookName+'</option>');
                        }
                    }else
                    {
                        $('#book').append('<option value="">No Books Found</option>');
                    }
                }
            })
        }else
        {
            $('#book').append('<option value="">Select Book</option>');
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
                        $('#subject').append('<option value="">Select Subject</option>');
                        for(let i=0;i<parse.length;i++)
                        {
                            $('#subject').append('<option value="'+parse[i].Id+'">'+parse[i].subjectName+'</option>');
                        }
                    }else
                    {
                        $('#subject').append('<option value="">No Subjects Found</option>');
                    }
                }
            })
        }else
        {
            $('#subject').append('<option value="">Select Subject</option>');
        }
    }
    
    // $('#postForm').on('submit',function(e)
    // {
    //     e.preventDefault();
    //     let data = $(this).serialize();
    //     $.ajax({
    //         url:$(this).attr('action'),
    //         data:data,
    //         type:$(this).attr('method'),
    //         success:function(res)
    //         {
    //             let parse = JSON.parse(res);
    //             if(parse.status == 'success')
    //             {
    //                 toastr.success('Lesson Created Successfully');
    //                 $("#postForm")[0].reset();
    //             }else
    //             {
    //                 toastr.error(parse.message);
    //             }
    //         }
    //     })
    // })
</script>