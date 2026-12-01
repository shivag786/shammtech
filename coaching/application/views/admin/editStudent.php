<div class="container-fluid">
    <div class="row">
        <div class="col-lg-12 col-sm-12 col-md-12" style="    height: 40px;
    background: #094e84b8;display:flex;justify-content:center;align-items:center;">
            <sapn class="text-light">Stundet | Edit <?php echo $user[0]['name'];?> Stundet</sapn>
        </div>
    </div>
</div>
<div class="container p-3 my-5" style="box-shadow:0px 2px 3px 0px grey;background: white;">
    <div class="row">
        <div class="col-md-12 col-sm-12 col-lg-12 text-right">
            <a href="<?php echo base_url(); ?>admin/students" class="btn btn-dark">Back To List</a>
        </div>
    </div>
    <div class="row justify-content-center">
        <form id="postForm" class="w-100" action="<?php echo base_url(); ?>admin/updatestudent/<?php echo $user[0]['Id']; ?>" method="post" enctype="multipart/form-data">
            <div class="col-md-12">
                <div class="form-group row">
                                    </div>
                <div class="form-group row">
                    <div class="col-sm-6 col-md-6 col-lg-6">
                        <label class="h5 mt-3">Student Name</label><br>
                        <input type="text" name="name" class="form-control"   value="<?php echo $user[0]['name'] ?>">
                    </div>
                    <div class="col-sm-6 col-md-6 col-lg-6">
                        <div class="form-group row">
                        <div class="col-sm-7 col-md-7 col-lg-7">
                            <label class="h5 mt-3">Student Image</label><br>
                            <input type="file" name="image" class="form-control"   value="<?php echo $user[0]['image'] ?>">
                        </div>
                        <div class="col-sm-5 col-md-5 col-lg-5 d-flex align-items-center justify-content-center">
                            <img src=" <?php echo base_url()?><?php echo $user[0]['image'] ?>" style="width:8rem;">
                        </div>
                    </div>
            </div>
                </div>
                <!-- imageupdate section or div -->
                <div class="form-group row">
                    <div class="col-sm-12 col-md-3">
                        <label class="h5 mt-3">Select Course Category</label><br>
                        <select class="form-control course_id" name="course_id" required >
                            <option value="">Select Course</option>
                            <?php 
                                $getClasses= $this->db->query('select * from class')->result_array();
                                if(count($getClasses) > 0)
                                {
                                    foreach($getClasses as $k=>$v)
                                    {
                                        $selcat='';
                                        if($user[0]['class']==$v['Id'])
                                        {
                                            $selcat="selected";
                                        }
                                        ?>
                                            <option value="<?php echo $v['Id']; ?>" <?=$selcat??''?> ><?php echo $v['className']; ?></option>
                                        <?php    
                                    }
                                }
                                else
                                {
                                    ?>
                                    <option value="">No Course Found</option>
                                    <?php 
                                }
                            ?>
                        </select>
                    </div>
                    <div class="col-sm-2 col-md-2 col-lg-2">
                        <label class="h5 mt-3">Phone Number</label><br>
                        <input type="text" name="number" class="form-control" maxlength="10"  value="<?php echo $user[0]['mobno'] ?>">
                    </div>
                    <div class="col-sm-3 col-md-3 col-lg-3">
                        <label class="h5 mt-3">Email Address</label><br>
                        <input type="email" name="email" class="form-control"  value="<?php echo $user[0]['email'] ?>">
                    </div>
                    <div class="col-sm-2 col-md-2 col-lg-2">
                        <label class="h5 mt-3">Student Password</label><br>
                        <input type="text" name="password" class="form-control"   value="<?php echo $user[0]['password'] ?>">
                    </div>
                    <div class="col-sm-2 col-md-2 col-lg-2">
                        <label class="h5 mt-3">Gender</label>
                        <select class="form-control" name="gender" required>
                            <!-- <option value="">Select Gender</option> -->
                            <option value="male">Male</option>
                            <option value="female"<?php if($user[0]['gender']=='female'){echo 'selected' ; } ?>>Female</option>
                        </select>
                    </div>
                    <div class="col-sm-2 col-md-2 col-lg-2">
                        <label class="h5 mt-3">Institutte Approved</label>
                        <select class="form-control" name="institute_approved" required>
                            
                            <option value="1">Yes</option>
                            <option value="0"<?php if($user[0]['institute_approved']==0){echo 'selected' ; } ?>>No</option>
                        </select>
                    </div>
                    <!-- <div class="col-sm-2 col-md-2 col-lg-2">
                        <?php
                            $exams= $this->db->query('select * from class where Id ="'.$user[0]['class'].'"')->result_array();
                        ?>
                        <label class="h5 mt-3">Select Class</label><br>
                        <select class="form-control" name="class" required placeholder="enter class">
                            <option value="<?php echo $user[0]['class'] ?>"><?php echo $exams[0]['className']; ?></option>
                            <?php 
                                $getClasses= $this->db->query('select * from class where Id <>"'.$exams[0]['Id'].'"')->result_array();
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
                    </div> -->
                    
                </div>
                <!-- image update section or div end -->
                <div class="form-group row">
                    <div class="col-sm-12 col-md-12 col-lg-12 pl-3">
                        <button type="submit" class="btn btn-primary">Update</button>
                        <button type="reset" class="btn btn-danger">Cancel</button>
                        <!--<a href="<?=base_url()?>admin/students" class="btn btn-danger">Back</a>-->
                    </div>
                </div>
            </div>
        </form>
    </div>
</div>
<script src="//cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="//cdn.jsdelivr.net/npm/sweetalert2@11"></script>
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
                    toastr.success(' Successfully updated Student Data ');
                    setTimeout(function()
                    {
                        //location.href="<?php echo base_url();?>admin/send_mail/"+parse.id;
                        location.href="<?php echo base_url();?>admin/editStudent/"+parse.id;
                        
                    },3000);         
            
                    // setTimeout(reloadpage,2000);  
                    // $("#postForm")[0].reset();
                }else
                {

                    toastr.error('something went worng');
                    $("#postForm")[0].reset();
                }
            }
        })
    })

</script>

<script src="//cdn.jsdelivr.net/npm/sweetalert2@11"></script>
