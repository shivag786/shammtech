<div class="container-fluid">
     <?php $headings= $this->db->query('select *from dashboard')->result_array(); ?>
    
    <div class="row">
        <div class="col-lg-12 col-sm-12 col-md-12" 
        style="height: 50px;background: #094e84b8;display:flex;justify-content:center;align-items:center;">
            <h5 class="text-light m-4">Course S.E.O Management.</h5>
        </div>
    </div>
</div>
<div class="container p-3 my-5 ">
    <div class="row">
        <!-- coloumn for heading 1 form  -->
        <div class="col-lg-6 mt-1">
            <div class="card">
              
              <div class="card-body shadow">
                <h4 class="card-title">Course Seo</h4>
                <!-- about form start -->
                <?php
                  $getchanges= $this->db->query('select *from seo')->result_array();
                  
                ?>
                <form id="postForm1" class="w-100" action="<?php echo base_url(); ?>admin/CourseSeoPost" method="post" enctype="multipart/form-data">
                    <div class="form-group row">
                        <div class="col-sm-12 col-md-12 col-lg-12">
                        <label class="h5 mt-4">Select <?php echo $headings[0]['heading2']?></label><br>
                        <select class="form-control" name="course" required>
                            <option value="">Select <?php echo $headings[0]['heading2']?></option>
                            <?php 
                                $getClasses= $this->db->query('select * from subject')->result_array();
                                if(count($getClasses) > 0)
                                {
                                    foreach($getClasses as $k=>$v)
                                    {
                            ?>
                            <option value="<?php echo $v['slug']; ?>"><?php echo $v['subjectName']; ?></option>
                            <?php    
                                    }
                                }else{
                            ?>
                            <option value="">No <?php echo $headings[0]['heading2']?> Created</option>
                            <?php } ?>
                        </select>
                    </div>
                    
                        <div class="col-sm-12 col-md-12 col-lg-12">
                            <label class="h4 mt-3">site Title</label><br>
                            <input type="text" name="title" class="form-control" >
                        </div>
                        <div class="col-sm-12 col-md-12 col-lg-12">
                            <label class="h4 mt-3">keyWord</label><br>
                            <input type="text" name="keyWord" class="form-control"  value="<?php echo $getchanges[0]['keyWord']?>">
                        </div>
                        <div class="col-sm-12 col-md-12 col-lg-12">
                            <label class="h5 mt-3">Site Description</label><br>
                            <textarea type="text" rows="5" name="Description" class="form-control" value=""><?php echo $getchanges[0]['Description']?></textarea>
                        </div>                
                        
                    </div>
                    <button type="submit" class="btn btn-primary">Add Now</button>
                            
                </form>
                <!-- about form end -->
                <!-- <button href="#" class="btn btn-primary">Go somewhere</button> -->
              </div>
            </div>
        </div>
        <!-- end of colounm -->
        <div class="col-lg-12 mt-4">
            <div class="card shadow p-5">
                <div class="table-responsive">
            <table class="table table-bordered text-center" id="datatable">
                <thead>
                    <tr>
                    <!--  -->
                    <th>Course Name</th>
                    <th>title</th>
                    <th>key Words</th>
                    <th>Description</th>
                    <th>Edit</th>
                    </tr>
                </thead>
                <tbody>
                <?php 
                    $getClasses = $this->db->query('select * from courseseo')->result_array();
                    if(count($getClasses) > 0)
                    {
                        foreach($getClasses as $k=>$v)
                        {
                ?>
                <tr>
                    <?php $courseId=$this->db->query('select * from subject where slug="'.$v['couse_id'].'"')->result_array(); ?>
                    <td><?php echo  $courseId[0]['subjectName']; ?></td>
                    <td><?= $v['title']; ?></td>
                    <td><?= $v['keywords']; ?></td>
                    <td><?php echo substr($v['description'],0,70); ?></td>
                    
                    <td>
                        <button type="button"  class="btn btn-outline-primary btn-sm">
                            <a href="<?php echo base_url()?>admin/editCourseSeo/<?php echo $v['id']; ?>">edit</a>
                        </button>
                    </td>
                    
                </tr>
                <?php } }else{ ?>
                <tr>
                    <td colspan="6">No S.E.O .</td>
                </tr>
                <?php } ?>
            </tbody>
            </table>
        </div>
        
            </div>
        </div>
        <!-- end of Coloumn -->

    </div>
</div>
<script src="//cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
$('#postForm1').on('submit',function(e)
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
        success:function(res)
        {
            let parse = JSON.parse(res);
            console.log(parse);
            if(parse.status == 'success')
            {
              toastr.success(' Successfully');
              setTimeout(function()
                    {
                        location.href="<?php echo base_url();?>admin/coureSeo";
                    },3000);         
            }else{   
              toastr.error(parse.message);
            }
        }
    })
})
</script>
