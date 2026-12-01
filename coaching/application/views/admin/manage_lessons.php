<?php $headings= $this->db->query('select *from dashboard')->result_array(); ?>
<div class="container-fluid">
    <div class="row">
        <div class="col-lg-12 col-sm-12 col-md-12" style="height: 40px;
    background: #094e84b8;display:flex;justify-content:center;align-items:center;">
            <span class="text-light"> Manage  <?php echo $headings[0]['heading4']?></span>
        </div>
    </div>
</div>
<div class="container-fluid p-3 my-5 col-lg-10" style="box-shadow:0px 2px 3px 0px grey;background: white;">
    <div class="form-group row">
        <div class="col-md-12 col-sm-12 col-lg-12 text-right">
            <a href="<?php echo base_url(); ?>admin/create_lesson" class="btn btn-dark">Create <?php echo $headings[0]['heading4']?></a>
        </div>
    </div>
    <div class="row justify-content-center">
        <div class="col-md-12 table-responsive">
            <table class="table table-bordered text-center" id="datatable">
                <thead>
                <tr>
                     <th>Edit Button</th> 
                    <th>Serial No</th>
                    <th><?php echo $headings[0]['heading4']?> </th>
                    <!-- <th><?php echo $headings[0]['heading3']?></th> -->
                    <th><?php echo $headings[0]['heading1']?></th>
                    <th><?php echo $headings[0]['heading2']?></th>
                    <th>Slug</th>
                    <!-- <th>Status</th> -->
                    <th>Delete</th>
                </tr>
            </thead>
            <tbody>
                <?php 
                    $getLessons = $this->db->query('select * from lessons')->result_array();
                    if(count($getLessons) > 0)
                    {
                        foreach($getLessons as $k=>$v)
                        {
                            $getBookName = $this->db->query('select * from books where Id='.$v['book'])->result_array();
                            $getSubjectName = $this->db->query('select * from subject where Id='.$v['subject'])->result_array();
                            $getClassName = $this->db->query('select * from class where Id='.$v['class'])->result_array();
                ?>
                <tr>
                     <td>
                        <button type="button"  class="btn btn-outline-primary btn-sm">
                           <a href="<?php echo base_url()?>admin/editlesson/<?php echo $v['Id']; ?>">edit</a>
                        </button>
                    </td>
                    <td><?= ++$k; ?></td>
                    <td><?= $v['lessonName']; ?></td>
                    <!-- <td><?= $getBookName[0]['bookName']; ?></td> -->
                    <td><?php echo $Class = ($getClassName[0]['className']==''||$getClassName[0]['className']==null) ?  'Not Found': $getClassName[0]['className'] ; ; ?></td>
                    <td><?= $getSubjectName[0]['subjectName']; ?>
                        <?php echo $Class = ($getClassName[0]['className']==''||$getClassName[0]['className']==null) ?  'Not Found': $getSubjectName[0]['subjectName'] ; ?>
                    </td>
                    <td><?= $v['slug']; ?></td>
                    <!-- <td>
                        <?php 
                            if($v['status']==1)
                            {
                        ?>
                        <button  type="button" onclick="hidelesson(<?php echo $v['Id']; ?>)" class="btn btn-warning btn-sm">Hide Class</button>
                        <?php }else{ ?>
                         <button  type="button" onclick="showlesson(<?php echo $v['Id']; ?>)" class="btn btn-success btn-sm">show Class</button>
                         <?php } ?>
                    </td> -->
                    <td>
                        <button  type="button" onclick="deletelesson(<?php echo $v['Id']; ?>)" class="btn btn-danger btn-sm">Delete</button>
                    </td>
                </tr>
                <?php } }else{ ?>
                <tr>
                    <td colspan="6">No <?php echo $headings[0]['heading4']?> Created</td>
                </tr>
                <?php } ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
<script>
    // $('.deleteForm').on('submit',function(e)
    // {
    //     e.preventDefault();
    //     if(confirm('Are You Sure You Want To Delete Class?'))
    //     {
    //         let data = $(this).serialize();
    //         $.ajax({
    //             url:$(this).attr('action'),
    //             data:data,
    //             type:$(this).attr('method'),
    //             success:function(res)
    //             {
    //                 toastr.success('Class Deleted Successfully');
    //                 location.reload();
    //             }
    //         })
    //     }else
    //     {
    //         return false;
    //     }
    // })
</script>
<!-- funnction for delete lessons or chapter -->
<script src="//cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    function deletelesson(id)
    {
        if(confirm('Are you sure you want to delete the <?php echo $headings[0]['heading4']?> ?'))
        {
            let data = new FormData();
            data.append('id',id);
            $.ajax({
                type : "post",
                processData: false,
                contentType:false,
                url : "<?php echo base_url(); ?>admin/deletelesson",
                data : data,
                success : function(data){
                    let parse = JSON.parse(data);
                    if(parse.res == "success")
                    {
                      Swal.fire(
                        'Success',
                        'successfully deleted',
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
<!-- function for lesson -->
<script>
   function hidelesson(id)
   {
    if(confirm('are you sure you want to hide the Subject?'))
    {
         let data = new FormData();
            data.append('id',id);
        $.ajax({
            type : "post",
            processData: false,
            contentType:false,
            url : "<?php echo base_url(); ?>admin/hidelesson",
            data : data,
            success : function(data){
            let parse = JSON.parse(data);
            if(parse.res == "success")
                {
                    Swal.fire(
                        'Success',
                        'successfully Status has been changed.',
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
        }
    });
   }
    }
    // fuinction for showClass
    function showlesson(id)
    {
        if(confirm('are you sure you want to unhide the subject?'))
    {
         let data = new FormData();
            data.append('id',id);
        $.ajax({
            type : "post",
            processData: false,
            contentType:false,
            url : "<?php echo base_url(); ?>admin/showlesson",
            data : data,
            success : function(data){
            let parse = JSON.parse(data);
            if(parse.res == "success")
                {
                    Swal.fire(
                        'Success',
                        'successfully Status has been changed.',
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
        }
    });
   }
    }
</script>