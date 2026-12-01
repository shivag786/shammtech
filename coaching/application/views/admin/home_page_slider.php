<?php
  $getchanges= $this->db->query('select *from home_page_slider')->result_array();
  
?>
<div class="container-fluid">
    <div class="row">
        <div class="col-lg-12 col-sm-12 col-md-12" 
        style="height: 50px;background: #094e84b8;display:flex;justify-content:center;align-items:center;">
            <h5 class="text-light m-4">Home Page Content & Sliders Management.</h5>
        </div>
    </div>
</div>
<div class="container p-3 my-5 ">
    <div class="row">
        <!-- coloumn for heading 1 form  -->
        <div class="col-lg-6 mt-1">
            <div class="card">
              
              <div class="card-body shadow">
                <h5 class="card-title">Content </h5>
                <!-- about form start -->
                
                <form id="postForm1" class="w-100" action="<?php echo current_url() ?>" method="post" enctype="multipart/form-data">
                    <div class="form-group row">
                        <div class="col-sm-12 col-md-12 col-lg-12">
                            <label class="h4 mt-3">Heading 1</label><br>
                            <input type="text" name="heading1" class="form-control"  value="<?php echo $getchanges[0]['heading_1']??''?>" placeholder="Learn from Courses">
                        </div>
                        <div class="col-sm-12 col-md-12 col-lg-12">
                            <label class="h5 mt-3">Paragraph</label><br>
                            <textarea type="text" name="pragraph1" class="form-control" placeholder="Learn from Courses"><?php echo $getchanges[0]['para_1']??''?></textarea>
                        </div>                
                        <div class="col-sm-12 col-md-12 col-lg-12">
                            <label class="h4 mt-3">Button Name</label><br>
                            <input type="text" name="btn_name" class="form-control"value="<?php echo $getchanges[0]['btn_name']??''?>" placeholder="Learn from Courses">
                        </div>
                    </div>
                    <button type="submit" class="btn btn-primary" name="content">Save Changes</button>
                    <button type="reset" class="btn btn-danger">Cancel</button>        
                </form>
                <!-- about form end -->
                <!-- <button href="#" class="btn btn-primary">Go somewhere</button> -->
              </div>
            </div>
        </div>
        <!-- end of colounm -->
        <div class="col-lg-6 mt-1">
            <div class="card">
              
              <div class="card-body shadow">
                <h5 class="card-title">Video Section</h5>
                <!-- about form start -->
               
                <form id="postForm2" class="w-100" action="<?php echo current_url() ?>" method="post" enctype="multipart/form-data">
                    <div class="form-group row">
                        <div class="col-sm-12 col-md-12 col-lg-12">
                            <label class="h4 mt-3">Heading 2</label><br>
                            <input type="text" name="v_heading" class="form-control"value="<?php echo $getchanges[0]['v_heading']??''?>">
                        </div>
                        <div class="col-sm-12 col-md-12 col-lg-12">
                            <label class="h4 mt-3">Paragraph</label><br>
                            <input type="text" name="v_para" class="form-control"value="<?php echo $getchanges[0]['v_para']??''?>">
                        </div>
                        <div class="col-sm-12 col-md-12 col-lg-12">
                            <label class="h4 mt-3">Video Link</label><br>
                            <input type="text" name="v_link" class="form-control"value="<?php echo $getchanges[0]['v_link']??''?>" placeholder="https://www.youtube.com/watch?v=SZEflIVnhH8?autoplay=1&rel=0">
                        </div>
                        
                    </div>
                    <button type="submit" class="btn btn-primary" name="video">Save Changes</button>
                    <button type="reset" class="btn btn-danger">Cancel</button>        
                </form>
                <!-- about form end -->
                <!-- <button href="#" class="btn btn-primary">Go somewhere</button> -->
              </div>
            </div>
        </div>
        <!-- end fo heading 2 coloumn  -->
    </div>
    
    <div class="row">
        <div class="col-lg-6 mt-3">
            <div class="card">
              
              <div class="card-body shadow">
                <h5 class="card-title"></h5>
                <!-- about form start -->
                
                <form id="postForm5" class="w-100" action="<?php echo current_url() ?>" method="post" enctype="multipart/form-data">
                    <div class="form-group row">
                        <div class="col-sm-12 col-md-12 col-lg-12 mb-3">
                                <label for="formFile" class="form-label">Sliders Images</label><br>
                                <input type="file" name="bannerImages[]" class="form-control" multiple required>
                                <small>Instert minnum 4 Photo</small>
                                
                        </div>
                        
                    </div>
                    <button type="submit" class="btn btn-primary" name="images">Save Now</button>
                    
                </form>
            </div>
            </div>
        </div>


        <div class="col-lg-12 mt-3">
            <div class="card " >
              
              <div class="card-body shadow table-responsive">
                <h5 class="card-title"></h5>
                <!-- about form start -->
                <table class="table table-bordered text-center" id="datatable"  >
                <thead>
                    <tr>
                        <th class="text-left pl-4">Slider Images</th>
                        <th class="text-center" width="20%">Action</th>
                    </tr>
                </thead>
                <tbody>
                <?php
                    
                    if(count($getchanges) > 0)
                    {
                        if($getchanges[0]['images']!='')
                        {
                            $data_img=explode(",",$getchanges[0]['images']);
                        }
                        foreach($data_img as $key=>$dataGallery)
                        {
                ?>
                <tr>
                    <td class="pl-4 w-50">
                        <img src="<?php echo base_url()?><?php echo $dataGallery; ?>"width="40%">
                    </td>
                    <td class="text-center w-251 align-middle ">
                        <a href="<?php echo current_url()?>?del_name=<?=$dataGallery?>"   class="btn btn-danger btn-sm">
                            Delete
                        </button>
                    </td>
                </tr>
                <?php } }else{ ?>
                    <tr>
                        <td colspan="9">No photo inserted</td>
                    </tr>
                <?php } ?>
                </tbody>
            </table>
            </div>
            </div>
        </div>
    </div>
    

    </div>
</div>
<script src="//cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<?php

if($this->session->flashdata('success'))
{
    ?>
        <script>
             toastr.success("<?=$this->session->flashdata('success')?>");
        </script>
   
    <?php
}
?>