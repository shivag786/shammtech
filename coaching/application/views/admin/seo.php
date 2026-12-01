<div class="container-fluid">
    <div class="row">
        <div class="col-lg-12 col-sm-12 col-md-12" 
        style="height: 50px;background: #094e84b8;display:flex;justify-content:center;align-items:center;">
            <h5 class="text-light m-4">S.E.O Management.</h5>
        </div>
    </div>
</div>
<div class="container p-3 my-5 ">
    <div class="row">
        <!-- coloumn for heading 1 form  -->
        <div class="col-lg-12 mt-1">
            <div class="card">
              
              <div class="card-body shadow">
                <h5 class="card-title">Site Settings</h5>
                <!-- about form start -->
                <?php
                  $getchanges= $this->db->query('select *from seo')->result_array();
                  $getOfflineCourse= $this->db->query('select *from frenchise_details')->result_array();
                ?>
                <form id="postForm1" class="w-100" action="<?php echo base_url(); ?>admin/updateseo" method="post" enctype="multipart/form-data">
                    <div class="form-group row">
                        <div class="col-sm-12 col-md-6 col-lg-6">
                        <label class="h5 mt-1">Pages</label><br>
                        <select class="form-control" name="course" required>
                            <option value="">Select Pages</option>
                            <?php 
                                $getClasses= $this->db->query('select * from page_link')->result_array();
                                if(count($getClasses) > 0)
                                {
                                    foreach($getClasses as $k=>$value)
                                    {
                            ?>
                            <option value="<?php echo $value['slug']; ?>"><?php echo $value['pageName']; ?></option>
                            <?php    
                                } 
                            ?>
                            <option><label class="ont-weight-bolder"><b>Offline Course</b></label></options><hr>
                            <?php foreach($getOfflineCourse as $k=>$newValue){
                            ?>
                            <option value="<?php echo $newValue['slug']; ?>"><?php echo $newValue['name']; ?></option>
                            <?php } ?>
                            <?php }else{  ?>
                            <option value="">No Pages Found</option>
                            <?php } ?>
                        </select>
                    </div>
                    
                        <div class="col-sm-12 col-md-6 col-lg-6">
                            <label class="h4 mt-1">site Title</label><br>
                            <input type="text" name="title" class="form-control"  >
                        </div>
                        <div class="col-sm-12 col-md-12 col-lg-12">
                            <label class="h4 mt-3">keyWord</label><br>
                            <input type="text" name="keyWord" class="form-control"  value="<?php echo $getchanges[0]['keyWord']?>">
                        </div>
                        <div class="col-sm-12 col-md-12 col-lg-12">
                            <label class="h5 mt-3">Site Description</label><br>
                            <textarea type="text" name="Description" class="form-control" value=""><?php echo $getchanges[0]['Description']?></textarea>
                        </div>                
                        
                    </div>
                    <button type="submit" class="btn btn-primary">Add Now</button>
                            
                </form>
                <!-- about form end -->
                <!-- <button href="#" class="btn btn-primary">Go somewhere</button> -->
              </div>
            </div>
        </div>
        <div class="col-lg-12 mt-4">
            <div class="card">
              <div class="card-body shadow">
                <div class="table-responsive">
            <table class="table table-bordered text-center" id="datatable">
                <thead>
                    <tr>
                    <!--  -->
                    <th>Page Name</th>
                    <th>title</th>
                    <th>key Words</th>
                    <th width="20%">Description</th>
                    <th>Edit</th>
                    </tr>
                </thead>
                <tbody>
                <?php 
                    $getClasses = $this->db->query('select * from seo')->result_array();
                    if(count($getClasses) > 0)
                    {
                        foreach($getClasses as $k=>$v)
                        {
                ?>
                <tr>
                    <td><?= $v['course']; ?></td>
                    <td><?= $v['title']; ?></td>
                    <td><?= $v['keyword']; ?></td>
                    <td><?php echo substr($v['description'],0,100); ?></td>
                    <td>
                        <button type="button"  class="btn btn-outline-primary btn-sm">
                           <a href="<?php echo base_url()?>admin/edit_seo/<?php echo $v['id']; ?>">edit</a>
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
        </div>
        
        <!-- end of colounm -->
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
                        location.href="<?php echo base_url();?>admin/seo";
                    },2000);         
            
               // setTimeout(location.reload('".base_url()."admin/manage_front'),5000);            
            }else{   
              toastr.error(parse.message);
               // setTimeout(location.reload('".base_url()."admin/manage_front'),5000);
            }
        }
    })
})
</script>
