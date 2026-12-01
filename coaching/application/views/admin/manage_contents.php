<div class="container-fluid">
                <?php $headings= $this->db->query('select *from dashboard')->result_array(); ?>
    <div class="row row1">
        <div class="col-lg-12 col-sm-12 col-md-12" style="    height: 40px;
    background: #094e84b8;display:flex;justify-content:center;align-items:center;">
            <span class="text-light">Education | Manage Content</sapn>
        </div>
    </div>
</div>
<div class="container p-3 my-5 col-lg-12" style="box-shadow:0px 2px 3px 0px grey;background: white;">
    <div class="form-group row">
        <div class="col-md-12 col-sm-12 col-lg-12 text-right">
            <a href="<?php echo base_url(); ?>admin/create_content" class="btn btn-dark">Create Content</a>
        </div>
    </div>
    <div class="row justify-content-center">
        <div class="col-md-12 table-responsive">
            <table class="table table-bordered text-center" id="datatable">
                <thead>
                    <tr>
                    <th>#</th>
                    <th>Title</th>
                    <th>Image</th>
                    <th>Content Type</th>
                    <th>Content</th>
                    <th><?php echo $headings[0]['heading1']?></th>
                    <th><?php echo $headings[0]['heading2']?></th>
                    <!-- <th><?php echo $headings[0]['heading3']?> </th> -->
                    <!-- <th><?php echo $headings[0]['heading4']?></th> -->
                    <th>Slug</th>
                    <th>Edit</th>
                    <th>Delete Content</th>
                </tr>
                </thead>
                <tbody>
                <?php 
                    $getContent = $this->db->query('select * from content')->result_array();
                    if(count($getContent) > 0)
                    {
                        foreach($getContent as $k=>$v)
                        {
                            // $getLessonName = $this->db->query('select * from lessons where Id='.$v['lesson'])->result_array();
                            // $getBookName = $this->db->query('select * from books where Id='.$v['book'])->result_array();
                            $getSubjectName = $this->db->query('select * from subject where Id='.$v['subject'])->result_array();
                            $getClassName = $this->db->query('select * from class where Id='.$v['class'])->result_array();
                ?>
                <tr>
                    <td><?= ++$k; ?></td>
                    <td><?= $v['title']; ?></td>
                    <td>
                        <img src="<?php echo base_url(); ?><?php echo $v['image']; ?>" style="width:100px;height:100px;">
                    </td>
                    <td>
                        <?php 
                            if($v['contentType'] == 1)
                            {
                                echo "Video";
                            }
                            if($v['contentType'] == 2)
                            {
                                echo "Document";
                            }
                            if($v['contentType'] == 3)
                            {
                                echo "Both";
                            }
                        ?>
                    </td>
                    <td>
                        <?php 
                            if($v['contentType'] == 1)
                            {
                        ?>
                        <a href="<?php echo $v['content']; ?>" class="btn btn-warning" target="_blank">Watch Video <i class="fa fa-video"></i></a>
                        <?php
                            }
                            if($v['contentType'] == 2)
                            {
                        ?>
                                <a href="<?php echo $v['content']; ?>" download class="btn btn-primary">Download Doc <i class="fa fa-download"></i></a>
                        <?php
                            }
                            if($v['contentType'] == 3)
                            {
                        ?>
                        <a href="<?php echo $v['content']; ?>" class="btn btn-success mb-3" target="_blank">Watch Video <i class="fa fa-video"></i></a>
                        <br>
                        <a href="<?php echo $v['documentContent']; ?>" download class="btn btn-primary">Download Doc <i class="fa fa-download"></i></a>
                        <?php
                            }
                        ?>
                    </td>
                    <td><?= $getClassName[0]['className']; ?></td>
                    <td><?= $getSubjectName[0]['subjectName']; ?></td>
                    <!-- <td><?= $getBookName[0]['bookName']; ?></td> -->
                    <!-- <td><?= $getLessonName[0]['lessonName']; ?></td> -->
                    <td><?= $v['slug']; ?></td>
                    <td>
                        <a href="<?php echo base_url(); ?>admin/editContent/<?php echo $v['Id']; ?>" class="btn btn-warning" title="Edit Content"><i class="fa fa-edit"></i></a>
                    </td>
                    <td>
                        <button  type="button" onclick="deletesubject(<?php echo $v['Id']; ?>)" class="btn btn-danger btn-sm">Delete</button>
                    </td>
                </tr>
                <?php } }else{ ?>
                <tr>
                    <td colspan="6">No Content Created</td>
                </tr>
                <?php } ?>
                </tbody>
            </table>
        </div>
        <table>
            
        </table>
    </div>
</div>
<script src="//cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
    function deletesubject(id)
    {
        if(confirm('Are you sure you want to delete this content ?'))
        {
            let data = new FormData();
            data.append('id',id);
            $.ajax({
                type : "post",
                processData: false,
                contentType:false,
                url : "<?php echo base_url(); ?>admin/deletecontent",
                data : data,
                success : function(data){
                    let parse = JSON.parse(data);
                    if(parse.res == "success")
                    {
                      Swal.fire(
                        'Success',
                        'Selected  content successfully deleted',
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