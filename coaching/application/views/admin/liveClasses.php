<div class="container-fluid my-5 p-3" >
    <?php $headings= $this->db->query('select *from dashboard')->result_array(); ?>
    <div class="row">
        <h3 class="ml-4"><b>Live Classes</b></h3>
    </div>
    <div class="row mb-5">
        <!-- <div class="col-lg-6">
          <div class="inner bg-warning rounded shadow ">
            <div class="row p-2">

            </div>
          </div>
        </div> -->
        <div class="col-lg-6">
          <div class="inner bg-light rounded shadow" style="color:black!important;">
            <div class="row p-2">
                <form id="postForm" class="w-100" action="<?php echo base_url(); ?>admin/postliveClass" method="post" enctype="multipart/form-data" class="form-control">
                                    <div class="form-group row">
                    <div class="col-sm-12 col-md-6 col-lg-6">
                        <label class="h5 mt-3"><?php echo $headings[0]['heading1']?></label><br>
                        <select  class="container form-control" name="category" autofocus required onchange="getcourseName(this.value)">
                            <option value="">Select <?php echo $headings[0]['heading1']?></option>
                            <?php
                             $class_name= $this->db->query('select * from class')->result_array();
                            foreach ($class_name as $key => $cn) { ?>
                            <option value="<?php echo $cn['Id']?>"><?php echo $cn['className']?></option>   
                           <?php } ?>
                        </select>
                    </div>
                    <div class="col-sm-12 col-md-6 col-lg-6">
                        <label class="h5 mt-3"><?php echo $headings[0]['heading2']?></label><br>
                        <select  class="container form-control" id="course" name="course" >
                            <option value="">Select <?php echo $headings[0]['heading2']?></option>
                        </select>
                    </div>
                    <div class="col-sm-12 col-md-12 col-lg-12">
                        <label class="h5 mt-3">Live Class Link</label><br>
                        <input type="" name="link"class="form-control">
                    </div>
                    <div class="col-sm-12 col-md-12 col-lg-12">
                        <label class="h5 mt-3">Notification</label><br>
                        <input type="" name="notification"class="form-control">
                    </div>
                    <div class="col-sm-12 col-md-12 col-lg-12">
                        <label class="h5 mt-3">Description</label><br>
                        <textarea class="form-control" name="description"></textarea>
                    </div>
                </div>
                    <button type="submit" class="btn btn-primary">Submit</button>
                </form>
            </div>
          </div>
        </div>
    </div>
</div>
<script>
    function getcourseName(val)
    {
        $('#course').empty();
        if(val != '')
        {
            $.ajax({
                url:'<?php echo base_url(); ?>Admin/getSubject',
                data:{id:val},
                type:'post',
                success:function(res)
                {
                    let parse = JSON.parse(res);
                    if(parse.length > 0)
                    {
                        $('#course').append('<option value="">Choose <?php echo $headings[0]['heading2']?> .</option>');;
                        
                        for(let i=0;i<parse.length;i++)
                        {
                        $('#course').append('<option value="'+parse[i].Id+'">'+parse[i].subjectName+'</option>');
                        }
                    }else
                    {
                        $('#course').append('<option value="">Not Found</option>');
                    }
                }
            })
        }else
        {
            $('#subjectname').append('<option value="">choose Subject</option>');
        }
    }
</script>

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
            cache:false,
            contentType:false,
            type:$(this).attr('method'),
            success:function(response)
            {
                let parse = JSON.parse(response);
                if(parse.status == 'success')
                {
                    toastr.success(parse.message);
                    setTimeout(function()
                    {
                        location.href="<?php echo base_url();?>admin";
                    },3000);
                    }else {

                    toastr.error('something went wrong');
                    $("#postForm")[0].reset();
                   
                    // end of code for clear value 

                }
            }
        })
    })
</script>

        