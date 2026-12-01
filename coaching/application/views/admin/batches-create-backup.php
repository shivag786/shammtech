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
    .question_raw
    {
        border: 1px solid;
        border-radius: 3px;
        border-color: antiquewhite;
    }
    .table td, .table th
    {
        font-size:15px;
    }
    .tbl_area2 tbody tr:hover
    {
        background: #1f09ff30;
    }
    .col-6.tbl_area1,.col-6.tbl_area2
    {
        border: 2px solid;
        border-radius: 6px;
    }
</style>
<?php
date_default_timezone_set("Asia/Calcutta");

?>
<div class="container-fluid">
    <div class="row">
        <div class="col-lg-12 col-sm-12 col-md-12" style="height: 40px; background: #094e84b8;display:flex;justify-content:center;align-items:center;">
            <sapn class="text-light lblheader">Create Batches</span>
        </div>
    </div>
</div>
<div class="container p-1 pl-5 pr-3" >
    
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
        
            <div class="row">
                <div class="card col-md-12 col-sm-12">
                    <div class="card-body">
                        <form id="postForm1" class="w-100 form1 rt1" action="<?php echo current_url(); ?>/" method="post" enctype="multipart/form-data">
                            <div class="form-group row">
                            <div class="col-sm-12 col-md-3 col-lg-3">
                                <label class="h5 mt-3">Course Category</label><br>
                                <select class="form-control" name="course_id" required >
                                    <option value="">Select Course</option>
                                    <?php 
                                        $getClasses= $this->db->query('select * from class')->result_array();
                                        if(count($getClasses) > 0)
                                        {
                                            foreach($getClasses as $k=>$v)
                                            {
                                                $selcat='';
                                                if(isset($edit_material))
                                                {
                                                    if($edit_material[0]['course_cat_id']==$v['Id'])
                                                    {
                                                        $selcat="selected";
                                                    }
                                                }
                                                ?>
                                                    <option value="<?php echo $v['Id']; ?>" <?=$selcat??''?> ><?php echo $v['className']; ?></option>
                                                <?php    
                                            }
                                        }
                                        else
                                        {
                                            ?>
                                            <option value="">No <?php echo $headings[0]['heading1']?> Created</option>
                                            <?php 
                                        }
                                    ?>
                                </select>
                            </div>
                            
                            
                            <div class="col-sm-12 col-md-3 col-lg-3  test-dura">
                                <label class="h5 mt-3">Batch Name</label><br>
                                <input type="text" class="form-control" name="name" placeholder="Ex:batch A">
                            </div>
                            
                            <div class="col-sm-12 col-md-3 col-lg-3">
                                <label class="h5 mt-3">No Of Student</label><br>
                                <input type="text" class="form-control numberonly" name="no_students" placeholder="Ex:10 ,20">
                            </div>
                            <div class="col-sm-12 col-md-3 col-lg-3">
                                <label class="h5 mt-3">Batch Status </label><br>
                                <select  class="container form-control batch_status" name="batch_status">
                                    <option value="">Select Status</option>
                                    <option value="1">Show</option>
                                    <option value="0">Hide</option>
                                </select>
                            </div>  
                            
                            <div class="col-sm-12 col-md-3 col-lg-3 v-center p-3 mt-1">
                                <br>
                                <button type="submit" class="btn btn-success align-left" name="create_btn_batch" >Create Batch</button>
                            </div>
                        </div>
                        </form>
                        <hr>
                        <!--<hr>-->
                        <!--<h5>Assign Student In Batches</h5>-->
                        <!--<hr>-->
                        <!--<form id="postForm1" class="w-100 form1 rt1" action="<?php echo current_url(); ?>/" method="post" enctype="multipart/form-data">-->
                        <!--    <div class="form-group row">-->
                        <!--    <div class="col-sm-12 col-md-3 col-lg-3">-->
                        <!--        <label class="h5 mt-3">Select Course Category</label><br>-->
                        <!--        <select class="form-control course_id" name="course_id" required >-->
                        <!--            <option value="">Select Course</option>-->
                        <!--            <?php -->
                        <!--                $getClasses= $this->db->query('select * from class')->result_array();-->
                        <!--                if(count($getClasses) > 0)-->
                        <!--                {-->
                        <!--                    foreach($getClasses as $k=>$v)-->
                        <!--                    {-->
                        <!--                        $selcat='';-->
                        <!--                        if(isset($edit_material))-->
                        <!--                        {-->
                        <!--                            if($edit_material[0]['course_cat_id']==$v['Id'])-->
                        <!--                            {-->
                        <!--                                $selcat="selected";-->
                        <!--                            }-->
                        <!--                        }-->
                        <!--                        ?>-->
                        <!--                            <option value="<?php echo $v['Id']; ?>" <?=$selcat??''?> ><?php echo $v['className']; ?></option>-->
                        <!--                        <?php    -->
                        <!--                    }-->
                        <!--                }-->
                        <!--                else-->
                        <!--                {-->
                        <!--                    ?>-->
                        <!--                    <option value="">No <?php echo $headings[0]['heading1']?> Created</option>-->
                        <!--                    <?php -->
                        <!--                }-->
                        <!--            ?>-->
                        <!--        </select>-->
                        <!--    </div>-->
                        <!--    <div class="col-sm-12 col-md-4">-->
                        <!--        <label class="h5 mt-3">Batch Name </label><br>-->
                        <!--        <select  class="container form-control batch_id" name="batch_id">-->
                        <!--            <option value="">Select Batch Name</option>-->
                        <!--            <?php-->
                        <!--            $batches= $this->db->query('select * from batches where status =1')->result_array();-->
                        <!--            foreach ($batches as $key => $ctn) -->
                        <!--            { -->
                        <!--                ?>-->
                        <!--                    <option value="<?php echo $ctn['id']?>" class="bt b<?=$ctn['course_id']?>" -->
                        <!--                        data-no_std="<?=$ctn['no_students']?>" data-join_std="<?=$ctn['join_students']?>" data-rmk="<?=$ctn['batch_remark']?>">-->
                        <!--                        <?php echo ucwords($ctn['name'])?>-->
                        <!--                    </option>   -->
                        <!--                <?php -->
                        <!--            }-->
                        <!--            ?>-->
                        <!--        </select>-->
                        <!--    </div>  -->
                            
                          
                        <!--    <div class="col-12 mt-3 test1">-->
                        <!--        <div id="main">-->
                        <!--            <div class="container-fluid1">-->
                        <!--                <div class="row">-->
                        <!--                    <div class="form-group col-lg-auto">-->
                        <!--                        <h6>Number of Student :- <b id="nostd">0</b></h6>-->
                        <!--                    </div>-->
                        <!--                    <div class="form-group col-lg-auto">-->
                        <!--                        <h6>Assign Student :- <b id="nostd_ass" class="text-success">0</b></h6>-->
                        <!--                    </div>-->
                        <!--                    <div class="form-group col-lg-auto">-->
                        <!--                        <h6>Batch Remark :- <b id="bat_remark" class="text-danger">Not Full</b></h6>-->
                        <!--                    </div>-->
                        <!--                </div>-->
                                        
                        <!--            </div>-->
                        <!--        </div>-->
                        <!--    </div>-->
                        <!--    <div class="col-12 mt-4 test1">-->
                        <!--        <input type="hidden" value="0" class="all_uid" name="uids">-->
                        <!--        <button  class="btn btn-info btn_all" type="button" ><input type="checkbox" value="0000" class="all_cb" > Select All</button>-->
                        <!--        <button type="submit" class="btn btn-success align-left create_btn_ques btn_load" name="ass_btn_batch" >Assign</button>-->
                        <!--    </div>-->
                        <!--</div>-->
                        <!--</form>-->
                    </div>
                </div>
            </div>
            
            <div class="row user_row d-none">
                <div class="card col-md-12 col-sm-12 ">
                    
                    <div class="card-body table-responsive">
                        <table class="table table-bordered" id="datatable">
                        <thead class="thead-dark">
                        <tr>
                            <th class=" pl-4">SNO</th>
                            <th class=" pl-4">Class</th>
                            <th class=" pl-4">Name</th>
                            <th class="">Mobile Number</th>
                           
                             <th>Institute Approved</th>
                             <th>Batch Assign</th>
                            <th>Student Photo</th>
                            
                        </tr>
                        </thead>
                        <tbody class="text-center ">
                        <?php
                            if(count($users) > 0)
                            {
                                foreach($users as $key=>$selExamRow)
                                {
                        ?>
                        <tr >
                            <?php
                            $class= $this->db->query('select * from class where Id="'.$selExamRow['class'].'"')->result_array(); 
                                    
                            ?>
                            <td class="align-middle">
                                 <input type="checkbox" value="<?=$selExamRow['Id']?>" class="one_cb">
                                <?php echo ++$key; ?>
                            </td>
                            <td class="align-middle"><?php echo $class[0]['className']; ?></td>
                            <td class="align-middle"><?php echo $selExamRow['name']; ?></td>
                            <td class="align-middle"><?php echo substr($selExamRow['mobno'],0); ?></td>
                            
                            <td class="align-middle"><?=($selExamRow['institute_approved'] == 0) ? '<span class="not_appr">Not Approved</span>' : '<span class="appr">Approved</span>'?></td>
                            <td class="align-middle"><?=($selExamRow['batch_id'] == 0) ? '<span class="not_appr">Not Assigned</span>' : '<span class="appr">Assigned</span>'?></td>
                            <td>
                                <?php if($selExamRow['image'] !='') { ?>
                                <a href="<?php echo base_url(); ?><?php echo $selExamRow['image']; ?>" title="Click here to view image" target="_blank">
                                    <img src="<?php echo base_url(); ?><?php echo $selExamRow['image']; ?>" style="height:40px;">
                                </a>
                            <?php } else{
                                ?>
                                <span>No Image</span>
                                <?php
                            } ?>
                            </td>
                            
                        </tr>
                        <?php } }else{ ?>
                            <tr>
                                <td colspan="9">No Users Created</td>
                            </tr>
                        <?php } ?>
                        </tbody>
                    </table>
                    </div>
                </div>
            </div>
    </div>
</div>



<script src="//cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="https://code.jquery.com/ui/1.13.2/jquery-ui.js"></script>
<script>
     function get_checked_uid()
    {
        var uids='';
        $('.one_cb').each(function () {
           if (this.checked) {
               //alert($(this).val()); 
               if(uids!='')
               {
                    uids=uids+','+$(this).val();
               }
               else
               {
                    uids=uids+$(this).val();
               }
              
           }
           
        });
        $('.all_uid').val(uids);
    }
    $('.all_cb').change(function () {
        if (this.checked)
        {
             $('.one_cb').prop('checked',true);
        }
        else
        {
             $('.one_cb').prop('checked',false);
        }
          
    });
    
    $('input[type=checkbox]').change(function () {
           get_checked_uid();
    });
    $('.bt').addClass('d-none');
    $('.course_id').change(function () {
           var id=$(this).val();
           $('.bt').addClass('d-none');
           $('.b'+id).removeClass('d-none');
           $(".batch_id").prop("selectedIndex", 0).val(); 
           batch_info_fill();
    });
    function batch_info_fill()
    {
        $('#nostd').html('0');
        $('#nostd_ass').html('0');
        $('#bat_remark').html('---');
    }
    $('.batch_id').change(function () {
       var no_std=$(this).find(':selected').attr('data-no_std');
       var join_std=$(this).find(':selected').attr('data-join_std');
       var rmk=$(this).find(':selected').attr('data-rmk');
       $('#nostd').html(no_std);
       $('#nostd_ass').html(join_std);
       $('#bat_remark').html(rmk);
       
       var cid=$('.course_id').find(':selected').val();
       var bid=$(this).find(':selected').val();
       location.assign("<?=current_url()?>?cid="+cid+"&bid="+bid);

           //alert(no_std)
    });
    <?php
    if(isset($_GET))
    {
        if(isset($_GET['cid']) && isset($_GET['bid']))
        {
            $cid=$_GET['cid'];
            $bid=$_GET['bid'];
            ?>
            $(".course_id").prop("selectedIndex", "<?=$cid??0?>").val();
            var id=$('.course_id').val();
               $('.bt').addClass('d-none');
               $('.b'+id).removeClass('d-none');
            $(".batch_id").prop("selectedIndex", "<?=$bid??0?>").val(); 
            
            var no_std=$('.batch_id').find(':selected').attr('data-no_std');
               var join_std=$('.batch_id').find(':selected').attr('data-join_std');
               var rmk=$('.batch_id').find(':selected').attr('data-rmk');
               $('#nostd').html(no_std);
               $('#nostd_ass').html(join_std);
               $('#bat_remark').html(rmk);
               $('.user_row').removeClass('d-none')
            <?php
        }
    }
?>
</script>


