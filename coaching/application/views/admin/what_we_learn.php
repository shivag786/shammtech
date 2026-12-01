<div class="container-fluid">
    <?php $headings= $this->db->query('select *from dashboard')->result_array(); ?>
    <div class="row">
        <div class="col-lg-12 col-sm-12 col-md-12" 
        style="height: 50px;background: #094e84b8;display:flex;justify-content:center;align-items:center;">
            <h5 class="text-light m-4">Add What we Learn in <?php echo $headings[0]['heading2']?> </h5>
        </div>
    </div>
</div>
<div class="container p-3 my-5 ">
    <div class="row">
        <!-- coloumn for heading 1 form  -->
        <div class="col-lg-5 mt-1">
            <div class="card">
              
              <div class="card-body shadow">
                <div class="col-md-12 col-sm-12 col-lg-12 text-right">
                    <a href="<?php echo base_url(); ?>admin/manage_subject" class="btn btn-dark">Back To Manage <?php echo $headings[0]['heading2']?></a>
                </div>
                <form id="postForm" class="w-100" action="<?php echo base_url(); ?>admin/postlist" method="post" enctype="multipart/form-data">
            <div class="col-md-12">
                <div class="form-group row">
                    <div class="col-sm-12 col-md-12 col-lg-12">
                        <label class="h5 mt-4">Select <?php echo $headings[0]['heading2']?></label><br>
                        <select class="form-control" name="subject" required>
                            <option value="">Select <?php echo $headings[0]['heading2']?></option>
                            <?php 
                                $getClasses= $this->db->query('select * from subject')->result_array();
                                if(count($getClasses) > 0)
                                {
                                    foreach($getClasses as $k=>$v)
                                    {
                            ?>
                            <option value="<?php echo $v['Id']; ?>"><?php echo $v['subjectName']; ?></option>
                            <?php    
                                    }
                                }else{
                            ?>
                            <option value="">No <?php echo $headings[0]['heading2']?> Created</option>
                            <?php } ?>
                        </select>
                    </div>
                    <div class="col-sm-12 col-md-12 col-lg-12">
                        <label class="h5 mt-3">What we Learn List</label><br>
                        <input type="text"  name="list" class="form-control" placeholder="Input <?php echo $headings[0]['heading2']?> list" required>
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
        </div>
        <!-- end of colounm -->
        <div class="col-lg-7 mt-1">
            <div class="card">
              
                <div class="card-body shadow">
                    <div class="col-md-12 table-responsive">
            <table class="table table-bordered text-center"id="datatable">
                <thead>
                <tr>
                    <th width="10%">serial No</th>
                    <th><?php echo $headings[0]['heading2']?></th>
                    <th width="40%">List</th>
                    <th>Delete </th>
                </tr>
                </thead>
                <tbody>
                <?php 
                    $getSubjects = $this->db->query('select * from what_we_learn')->result_array();
                    if(count($getSubjects) > 0)
                    {
                        foreach($getSubjects as $k=>$v)
                        {
                            $getClassName = $this->db->query('select * from subject where Id="'.$v['subject_id'].'"')->result_array();
                ?>
                    <td><?php echo  ++$k; ?></td>
                    <td><?php echo  $getClassName[0]['subjectName']; ?></td>
                    <td><?php echo  $v['text']; ?></td>
                    
                    <td>
                        <button  type="button" onclick="deletesubject(<?php echo $v['id']; ?>)" class="btn btn-danger btn-sm">Delete</button>
                    </td>
                </tr>
                <?php } }else{ ?>
                <tr>
                    <td colspan="4">No List Created</td>
                </tr>
                <?php } ?>
            </tbody>
            </table>
        </div>
                </div>
            </div>
        </div>
        <!-- end fo heading 2 coloumn  -->
    </div>
    <!-- end of first row  -->


<script>
    $('#postForm').on('submit',function(e)
    {
        e.preventDefault();
        let data = $(this).serialize();
        $.ajax({
            url:$(this).attr('action'),
            data:data,
            type:$(this).attr('method'),
            success:function(res)
            {
                let parse = JSON.parse(res);
                if(parse.status == 'success')
                {
                    toastr.success('<?php echo $headings[0]['heading2']?> List Created Successfully');
                    $("#postForm")[0].reset()
                    setTimeout(function()
                    {
                        location.href="<?php echo base_url();?>admin/what_we_learn";
                    },4000);
                }else
                {
                    toastr.error(parse.message);
                    $("#postForm")[0].reset();
                }
            }
        })
    })
</script>

<script src="//cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    function deletesubject(id)
    {
        if(confirm('Are you sure you want to delete the <?php echo $headings[0]['heading2']?> List ?'))
        {
            let data = new FormData();
            data.append('id',id);
            $.ajax({
                type : "post",
                processData: false,
                contentType:false,
                url : "<?php echo base_url(); ?>admin/deletelist",
                data : data,
                success : function(data){
                    let parse = JSON.parse(data);
                    if(parse.res == "success")
                    {
                      Swal.fire(
                        'Success',
                        'Selected <?php echo $headings[0]['heading2']?> List successfully deleted',
                        'success'
                      ).then(() => {
                            window.location.reload();  
                      })
                      
                    }else{
                      Swal.fire(
                        'Error',
                        'Something Went Wrong',
                        'error'
                      );  
                    }
                },
            });
        }
    }
</script>
