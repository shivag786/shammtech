<?php $headings= $this->db->query('select *from dashboard')->result_array(); ?>
<?php $headingName= $this->db->query('select * from subject where slug="'.$pagesSeo[0]['id'].'"')->result_array(); ?>

<!-- php code ended for featchdata -->
<div class="container-fluid">
    <div class="row">
        <div class="col-lg-12 col-sm-12 col-md-12" style="    height: 40px;
    background: #094e84b8;display:flex;justify-content:center;align-items:center;">
            <sapn class="text-light">Edit  S.E.O  <?php echo $editCourseSeo[0]['course'] ?> </sapn>
        </div>
    </div>
</div>
<div class="container p-3 my-5 ">
    <div class="row">
        <!-- coloumn for heading 1 form  -->
        <div class="col-lg-12 mt-1">
            <div class="card">
              
              <div class="card-body shadow">
                <h4 class="card-title">Seo</h4>
                <!-- about form start -->
                <form id="postForm1" class="w-100" action="<?php echo base_url(); ?>admin/updatePageSeo/<?php echo $pagesSeo[0]['id']; ?>" method="post" enctype="multipart/form-data">
                    <div class="form-group row">
                        <div class="col-sm-6 col-md-6 col-lg-6">
                        <label class=" mt-3">Select Pages</label><br>
                        <select class="form-control" name="course">
                            <option value="<?php echo $pagesSeo[0]['course'] ?>">
                                <?php echo $pagesSeo[0]['course']; ?>
                            </option>
                            <?php 
                                $getClasses= $this->db->query('select * from page_link where pageName
                                 <>"'.$editCourseSeo[0]['course'].'"and slug<>"'.$pagesSeo[0]['course'].'"')->result_array();
                                if(count($getClasses) > 0)
                                {
                                    foreach($getClasses as $k=>$v)
                                    {
                            ?>
                            <option value="<?php echo $v['slug']; ?>"><?php echo $v['pageName']; ?></option>
                            <?php    
                                    }
                                }else{
                            ?>
                            <option value="">No <?php echo $headings[0]['heading2']?> Created</option>
                            <?php } ?>
                        </select>
                    </div>
                    
                        <div class="col-sm-12 col-md-6 col-lg-6 mt-1">
                            <label class="h4 mt-3">site Title</label><br>
                            <input type="text" name="title" class="form-control"  value="<?php echo $pagesSeo[0]['title']?>">
                        </div>
                        <div class="col-sm-12 col-md-12 col-lg-12">
                            <label class="h4 mt-3">keyWord</label><br>
                            <input type="text" name="keyWord" class="form-control"  value="<?php echo $pagesSeo[0]['keyword']?>">
                        </div>
                        <div class="col-sm-12 col-md-12 col-lg-12">
                            <label class="h5 mt-3" >Site Description</label><br>
                            <textarea type="text" name="Description" class="form-control" rows="5"><?php echo $pagesSeo[0]['description']; ?></textarea>
                        </div>                
                        
                    </div>
                    <button type="submit" class="btn btn-primary">Submit</button>
                            
                </form>
                </div>
            </div>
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
              toastr.success('Updated Page S.E.O  Successfully');
              setTimeout(function()
                    {
                        location.href="<?php echo base_url();?>admin/seo";
                    },3000);         
            }else{   
              toastr.error('something went wrong ');
            }
        }
    })
})
</script> 