<?php $headings= $this->db->query('select *from dashboard')->result_array(); ?>
<style>
    .copy_row,.copy_row1
    {
        border: 2px solid;
        padding-bottom: 14px;
        border-radius: 2px;
    }
    span.row_trash
    {
        position: relative;
        /* right: 31px; */
        top: -14px;
        left: 95%;
        background: white;
        padding: 0px 4px;
        font-size: 18px;
        color: red;
        border: 1px solid;
        border-radius: 3px;
        cursor: pointer;
    }
    .dataTables_filter {
    padding-left: 2.8rem;
}
.table td, .table th
    {
        font-size:15px;
    }
</style>
<div class="container-fluid">
    <div class="row">
        <div class="col-lg-12 col-sm-12 col-md-12" style="height: 40px; background: #094e84b8;display:flex;justify-content:center;align-items:center;">
            <sapn class="text-light">Create Scholarship Subject & Chapter</span>
        </div>
    </div>
</div>
<div class="container pl-5 pr-5  pt-1" >
    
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
        <form id="postForm1" class="w-100 form1 col-6" action="<?php echo current_url(); ?>/" method="post" enctype="multipart/form-data">
            <div class="row">
                <div class="card col-md-12 col-sm-12">
                    <div class="card-body">
                        <div class="form-group row">
                            <div class="col-sm-12 ">
                                <label class="h5 mt-3">Subject Name <span class="text-danger">*</span></label><br>
                                <input type="text" class="form-control sch_name" name="subject_name" placeholder="Ex : Math , History">
                            </div>
                            
                            <div class="col-sm-12 col-md-3 col-lg-3 v-center p-3 mt-3 ">
                                
                                <button type="submit" class="btn btn-success align-left" name="sub_create" >Create Subject</button>
                            </div>
                        </div>
                    </div>
                </div>
                
            </div>
            
        </form>

        <form id="postForm2" class="w-100 form2 col-6" action="<?php echo current_url(); ?>/" method="post" enctype="multipart/form-data">
            <div class="row">
                <div class="card col-md-12 col-sm-12">
                    <div class="card-body">
                        <div class="form-group row">
                           
                            <div class="col-md-6">
                                <label class="h5 mt-3">Subject Name <span class="text-danger">*</span></label><br>
                                <select  class="container form-control sch_id" name="sch_subject_id"  autofocus required >
                                    <option value="">Select Subject Name</option>
                                    <?php
                                    $sch_name= $this->db->query('select * from sch_subject where status =1 ORDER BY name ASC')->result_array();
                                    foreach ($sch_name as $key => $cn) 
                                    { 
                                        ?>
                                            <option value="<?php echo $cn['id'].'$$'.$cn['name']?>"><?php echo $cn['name']?></option>   
                                        <?php 
                                    }
                                    ?>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="h5 mt-3">Chapter Name <span class="text-danger">*</span></label><br>
                                <input type="text" class="form-control ques1 summernote" name="chapter_name" placeholder="Ex:Number System">
                            </div>

                            
                        </div>
                        
                        <input type="hidden" id="subjectcount" value="0" name="chap_create">
                    </div>
                    
                    <div class="col-auto mb-3 write_ques">
                        <button type="submit" class="btn btn-primary mt-2 ml-1" >Create Chapter</button>
                        <button type="reset" class="btn btn-danger mt-2 ml-1 reset">Cancel</button>
                    </div>
                    <br>
                </div>
                
            </div>
            
        </form>
        

        <div class="card col-6">
            <div class="card-body">
                <div class=" row">
                    <div class="col-12">
                        <h5 class="text-center text-white bg-success p-1 rounded">Subject List</h5>
                    </div>  
                    <table class="table datatable w-100">
                        
                        <thead>
                            <tr>
                                <th >S.No</th>
                                <th >Subject Name</th>
                                <th >Created Date</th>
                                
                            </tr>
                        </thead>
                        <tbody>
                           <?php
                            foreach ($sch_name as $k => $cn) 
                            { 
                                ?>
                                    <tr>                                
                                        <td><?=++$k?></td>
                                        <td><?=$cn['name']?></td>
                                        <td><?=$cn['created_at']?></td>
                                    </tr>
                                <?php 
                            }
                           ?>
                           
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        
        <div class="card col-6">
            <div class="card-body">
                <div class=" row">
                    <div class="col-12">
                        <h5 class="text-center text-white bg-success p-1 rounded">Chapter List</h5>
                    </div>
                    <table class="table datatable">
                        
                        <thead>
                            <tr>
                            <th >#</th>
                            <th >Subject</th>
                            <th >Chapter</th>
                            <th >Created Date</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                                $chp= $this->db->query('select * from sch_chapter where status =1 ORDER BY id DESC')->result_array();
                                
                                foreach ($chp as $key => $chpn) 
                                { 
                                    $sid=$chpn['subject_id'];
                                    $sn= $this->db->query("select * from sch_subject where id ='$sid'")->result_array();
                                    ?>
                                        <tr >                                
                                            <td><?=++$key?></td>
                                            <td><?=$chpn['name']?></td>
                                            <td><?=$sn[0]['name']??'--'?></td>
                                            <td><?=$chpn['created_at']?></td>
                                        </tr>
                                    <?php 
                                }
                            ?>
                           
                            
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        
                
        
    </div>
</div>


<script src="//cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
     $( document ).on( 'keypress', '.numberonly', function(e){
        var charCode = (e.which) ? e.which : e.keyCode
        if (String.fromCharCode(charCode).match(/[^0-9]/g))
            return false;
    });
    
   
    $('.form1').submit(function(){
        var in1=$('.sch_name').val();

        if(in1=='')
        {
            alert("Please Enter The Scholarship Name !");
            $('.sch_name').focus();
            return false;
        }
    });
    $('.form2').submit(function(){
        var in1=$('.sch_id').val();
        var in2=$('.ques1').val();

        if(in1=='')
        {
            alert("Please Select The Subject Name !");
            $('.sch_id').focus();
            return false;
        }
        if(in2=='')
        {
            alert("Please Enter The Question !");
            $('.ques1').focus();
            return false;
        }
    });
    
    
    $('.reset').click(function(){
        location.reload();
    });
    
</script>