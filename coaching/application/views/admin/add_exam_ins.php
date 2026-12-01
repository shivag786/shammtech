<div class="container-fluid">
    <div class="row">
        <div class="col-lg-12 col-sm-12 col-md-12" 
        style="height: 50px;background: #094e84b8;display:flex;justify-content:center;align-items:center;">
            <h5 class="text-light m-4">Add / Update Instruction In Scholarship Test Exam .</h5>
        </div>
    </div>
</div>
<div class="container p-3  ">
    <div class="row">
        <div class="col-12">
            <?php
                if($this->session->flashdata('success'))
                {
                    ?>
                        <p class="alert alert-success pl-2 text-white">
                            <?php 
                                echo $this->session->flashdata('success')??'ddd';
                            ?>
                        </p>
                    <?php
                }
                if($this->session->flashdata('error'))
                {
                    ?>
                        <p class="alert alert-danger pl-2 text-white">
                            <?php 
                                echo $this->session->flashdata('error')??'ddd';
                            ?>
                        </p>
                    <?php
                }
            ?>
        </div>
        <div class="col-lg-12 mt-1">
            <div class="card">      
              <div class="card-body shadow">
                <h5 class="card-title">Add / Update  Instruction</h5>
                <form id="postForm1" class="w-100" action="<?php echo current_url(); ?>" method="post" enctype="multipart/form-data">
                    <div class="form-group row">
                        <div class="col-sm-6 col-md-6 col-lg-6">
                            <label class="h5 mt-3">Scholarship Test Name </label><br>
                            <select  class="container form-control ass_scholar_id" name="ass_scholar_id">
                                <option value="">Select Scholarship Test Name</option>
                                <?php
                                $sch_test_name= $this->db->query('select * from scholarship_tests where status =1')->result_array();
                                foreach ($sch_test_name as $key => $ctn) 
                                { 
                                    ?>
                                        <option value="<?php echo $ctn['id']?>" class="st <?=$ctn['timer_type']?>"><?php echo ucwords($ctn['name'])?></option>   
                                    <?php 
                                }
                                ?>
                            </select>
                        </div>

                        
                        
                        <div class="col-sm-12 col-md-12 col-lg-12">
                            <label class="h4 mt-3">Instructions</label><br>
                            <textarea type="text" name="instructions" class="form-control ckeditor" ></textarea>
                        </div>
                        
                    </div>
                    <button type="submit" class="btn btn-primary btn_name">Save</button>
                    </form>
                </div>
            </div>
        </div>
        <!-- end of colounm -->
        
     </div>
            </div>
        </div>
    </div>
    
    </div>
    <!-- row for coloumn five -->
    <div class="row d-none">
        <?php
            foreach ($sch_test_name as $key => $ctn) 
            { 
                ?>
                    <div class="sch_<?=$ctn['id']?>"><?=$ctn['instructions']?></div>
                <?php 
            }
        ?>
    </div>
</div>
<script src="//cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    //$('.ckeditor').val('d');
    //alert();
    $('.ass_scholar_id').change(function(){
        var id=$(this).val();
        var i_data=$('.sch_'+id).html();
        if(i_data=='')
        {
            $('.btn_name').html('Save');
        }
        else
        {
            $('.btn_name').html('Update');
        }
        //alert(i_data);
         var editorData= CKEDITOR.instances['instructions'].setData(i_data);
        //           console.log(editorData);
    });
    $('#postForm1').submit(function(){
        var id=$('.ass_scholar_id').val();
        if(id=='')
        {
            toastr.error('Please Select Scholarship Test !');
            return false
        }
       
    });
</script>