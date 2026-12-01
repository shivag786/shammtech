<div class="container-fluid">
    <div class="row">
        <div class="col-lg-12 col-sm-12 col-md-12" 
        style="height: 50px;background: #094e84b8;display:flex;justify-content:center;align-items:center;">
            <h5 class="text-light m-4">Management Join Shammtech Page </h5>
        </div>
    </div>
</div>
<div class="container p-3 my-5 ">
    <div class="row">
        <!-- coloumn for heading 1 form  -->
        <div class="col-lg-12 mt-1">
            <div class="card">      
              <div class="card-body shadow">
                  <h5 class="text-success"><?=$this->session->flashdata('success')??''?></h5>
                <h5 class="card-title">Join Shammtech </h5>
                <form id="postForm12" class="w-100" action="<?php echo current_url(); ?>" method="post" enctype="multipart/form-data">
                    <div class="form-group row">
                        <div class="col-sm-6 col-md-6 col-lg-6">
                            <label class="h4 ">Title</label><br>
                            <input type="text" name="title" class="form-control" onkeypress="return blockSpecialChar(event)" placeholder="Enter Title" value="<?=$join_henry[0]['title']??''?>">
                        </div>

                        <div class="col-sm-12 col-md-12 col-lg-12">
                            <label class="h4 mt-3">Facilities</label><br>
                            <textarea type="text" name="des" class="form-control ckeditor" placeholder="Enter Facilities"><?=$join_henry[0]['facility']??''?></textarea>
                        </div>
                        <div class="col-sm-6 col-md-6 col-lg-6 d-flex justify-content-center">
                          
                        </div>
                    </div>
                    <button type="submit" class="btn btn-primary">Save</button>
                    </form>
                </div>
            </div>
        </div>
        <!-- end of colounm -->
        
     </div>
            </div>
        </div>
    </div>
    <!-- end of first row  -->

    <!-- start of secound row -->
    </div>
    <!-- row for coloumn five -->
    <div class="row">
        <!-- coloumn for heading 5 form  --> <!-- end of heading 5 row -->
    </div>
</div>
<script src="//cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    function blockSpecialChar(e){
        var k;
        document.all ? k = e.keyCode : k = e.which;
        return ((k > 64 && k < 91) || (k > 96 && k < 123) || k == 8 || k == 32 || (k >= 48 && k <= 57));
    }
    
    
</script>
<script src="//cdn.jsdelivr.net/npm/sweetalert2@11"></script>

