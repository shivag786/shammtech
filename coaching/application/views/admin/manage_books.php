<?php $headings= $this->db->query('select *from dashboard')->result_array(); ?>
<div class="container-fluid">
    <div class="row">
        <div class="col-lg-12 col-sm-12 col-md-12" style="    height: 40px;
    background: #094e84b8;display:flex;justify-content:center;align-items:center;">
            <sapn class="text-light">Manage <?php echo $headings[0]['heading3']?></span>
        </div>
    </div>
</div>
<div class="container-fluid p-2 my-5 col-lg-12" style="box-shadow:0px 2px 3px 0px grey;background: white;">
    <div class="form-group row">
        <div class="col-md-12 col-sm-12 col-lg-12 text-right">
            <a href="<?php echo base_url(); ?>admin/create_book" class="btn btn-dark">Create <?php echo $headings[0]['heading3']?></a>
        </div>
    </div>
    <div class="row justify-content-center">
        <div class="col-md-12 table-responsive">
            <table class="table table-bordered text-center" id="datatable">
                <thead>
                    <tr>
                        <th>edit <?php echo $headings[0]['heading3']?> </th>
                        <th>serial No</th>
                        <th>Image</th>
                        <th>Short Description</th>
                    <th>Long Description</th>
                    <th><?php echo $headings[0]['heading3']?></th>
                    <th><?php echo $headings[0]['heading1']?></th>
                    <th><?php echo $headings[0]['heading2']?></th>
                    <th>Slug</th>
                    <!--<th>Status</th>-->
                    <th>Delete</th>
                </tr>
            </thead>
            <tbody>
                <?php 
                    $getBooks = $this->db->query('select * from books order by Id desc')->result_array();
                    if(count($getBooks) > 0)
                    {
                        foreach($getBooks as $k=>$v)
                        {
                            $getSubjectName = $this->db->query('select * from subject where Id='.$v['subject'])->result_array();
                            $getClassName = $this->db->query('select * from class where Id='.$v['class'])->result_array();
                ?>
                <tr>
                    <td>
                        <button type="button"  class="btn btn-outline-primary btn-sm">
                          <a href="<?php echo base_url()?>admin/editbooks/<?php echo $v['Id']; ?>">edit</a>
                        </button>
                    </td>
                    <td><?= ++$k; ?></td>
                    <td>
                        <?php 
                            if($v['image'] != NULL)
                            {
                        ?>
                        <img src="<?php echo base_url(); ?><?php echo $v['image']; ?>" style="width:100px;height:100px;">
                        <?php }else{ ?>
                        <img src="<?php echo base_url(); ?>assets/logo.jpg" style="width:100px;height:100px;">
                        <?php } ?>
                    </td>
                    <td><?= $v['short_desc']; ?></td>
                    <td><?= substr($v['long_desc'] , 0,150); ?></td>
                    <td><?= $v['bookName']; ?></td>
                    <td><?= $getClassName[0]['className']; ?></td>
                    <td><?= $getSubjectName[0]['subjectName']; ?></td>
                    <td><?= $v['slug']; ?></td>
                    <!--<td>-->
                    <!--     <?php
                    if($v['status']==1){
                        ?>-->
                    <!--    <button  type="button" onclick="hidebooks(<?php echo $v['Id']; ?>)" class="btn btn-warning btn-sm">Hide Class</button>-->
                    <!--<?php }else{ ?>-->
                    <!--     <button  type="button" onclick="showbooks(<?php echo $v['Id']; ?>)" class="btn btn-success btn-sm">show Class</button>-->
                    <!--     <?php } ?>-->
                        
                    <!--</td>-->
                    <td>
                        <button  type="button" onclick="deletebook(<?php echo $v['Id']; ?>)" class="btn btn-danger btn-sm">Delete</button>
                    </td>
                </tr>
                <?php } }else{ ?>
                <tr>
                    <td colspan="5">No Books Created</td>
                </tr>
                <?php } ?>
            </tbody>
            </table>
        </div>
    </div>
</div>
<script>
    $('.deleteForm').on('submit',function(e)
    {
        e.preventDefault();
        if(confirm('Are You Sure You Want To Delete Class?'))
        {
            let data = $(this).serialize();
            $.ajax({
                url:$(this).attr('action'),
                data:data,
                type:$(this).attr('method'),
                success:function(res)
                {
                    toastr.success('Class Deleted Successfully');
                    location.reload();
                }
            })
        }else
        {
            return false;
        }
    })
</script>
<script src="//cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    function deletebook(id)
    {
        if(confirm('Are you sure you want to delete this <?php echo $headings[0]['heading3']?> ?'))
        {
            let data = new FormData();
            data.append('id',id);
            $.ajax({
                type : "post",
                processData: false,
                contentType:false,
                url : "<?php echo base_url(); ?>admin/deletebook",
                data : data,
                success : function(data){
                    let parse = JSON.parse(data);
                    if(parse.res == "success")
                    {
                      Swal.fire(
                        'Success',
                        'Selected <?php echo $headings[0]['heading3']?> successfully deleted',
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
<!-- function for books hide -->

<script>
   function hidebooks(id)
   {
    if(confirm('are you sure you want to hide?'))
    {
         let data = new FormData();
            data.append('id',id);
        $.ajax({
            type : "post",
            processData: false,
            contentType:false,
            url : "<?php echo base_url(); ?>admin/hidebook",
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
    function showbooks(id)
    {
        if(confirm('are you sure you want to unhide ?'))
    {
         let data = new FormData();
            data.append('id',id);
        $.ajax({
            type : "post",
            processData: false,
            contentType:false,
            url : "<?php echo base_url(); ?>admin/showbook",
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