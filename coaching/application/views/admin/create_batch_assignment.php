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
    .modal-backdrop.show {
    opacity: 0;
    z-index:0;
}
</style>
<?php
date_default_timezone_set("Asia/Calcutta");

?>
<div class="container-fluid">
    <div class="row">
        <div class="col-lg-12 col-sm-12 col-md-12" style="height: 40px; background: #094e84b8;display:flex;justify-content:center;align-items:center;">
            <sapn class="text-light lblheader">Create Assignment In Batches</span>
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
                        
                        <h5>Create Assignment In Batches</h5>
                        <hr>
                        <form id="postForm1" class="w-100 form1 rt1" action="<?php echo current_url(); ?>/" method="post" enctype="multipart/form-data">
                            <div class="form-group row">
                            <div class="col-sm-12 col-md-3">
                                <label class="h5 mt-3">Select Course Category</label><br>
                                <select class="form-control course_id" name="course_id" required >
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
                            <div class="col-sm-12 col-md-3">
                                <label class="h5 mt-3">Batch Name </label><br>
                                <select  class=" form-control batch_id" name="batch_id">
                                    <option value="">Select Batch Name</option>
                                    <?php
                                    $batches= $this->db->query('select * from batches where status =1')->result_array();
                                    foreach ($batches as $key => $ctn) 
                                    { 
                                        ?>
                                            <option value="<?php echo $ctn['id']?>" class="bt b<?=$ctn['course_id']?>" 
                                                data-no_std="<?=$ctn['no_students']?>" data-join_std="<?=$ctn['join_students']?>" data-rmk="<?=$ctn['batch_remark']?>">
                                                <?php echo ucwords($ctn['name'])?>
                                            </option>   
                                        <?php 
                                    }
                                    ?>
                                </select>
                            </div>  
                            <div class="col-sm-12 col-md-5">
                                <label class="h5 mt-3">Assignment Name </label><br>
                                <input type="text" class="form-control" name="ass_name" placeholder="Enter the Assignment Name">
                            </div>  
                            <div class="col-sm-12 col-md-3">
                                <label class="h5 mt-3">Assignment Publish Date </label><br>
                                <input type="date" class="form-control ass_pdate" name="ass_pdate" value="<?=date('Y-m-d')?>" min="<?=date('Y-m-d')?>">
                            </div>
                            <div class="col-sm-12 col-md-3">
                                <label class="h5 mt-3">Assignment Submit Date </label><br>
                                <input type="date" class="form-control ass_date" name="ass_date"   min="<?=date('Y-m-d')?>">
                            </div>  
                            <div class="col-sm-12 col-md-3">
                                <label class="h5 mt-3">Assignment Submit Time </label><br>
                                <input type="time" class="form-control" name="ass_time" value="<?=date('H:i:s')?>">
                            </div>  
                            <div class="col-sm-12 col-md-6">
                                <label class="h5 mt-3">Assignment Details </label><br>
                                <textarea class="form-control" name="ass_details"  placeholder="Enter the Assignment Details"></textarea>
                                
                            </div>  
                            <div class="col-sm-12 col-md-3">
                                <label class="h5 mt-3">Assignment Attachment </label><br>
                                <input type="file" class="form-control" name="ass_file" accept="application/pdf" >
                            </div>  
                            <div class="col-sm-12 col-md-3">
                                <label class="h5 mt-3"> </label><br> <br>
                                <button class="btn btn-info btn_load">Create</button>
                            </div>  
                            
                          
                            <div class="col-12 mt-3 test1">
                                <div id="main">
                                    <div class="container-fluid1">
                                        <div class="row">
                                            <div class="form-group col-lg-auto">
                                                <h6>Number of Student :- <b id="nostd">0</b></h6>
                                            </div>
                                            <div class="form-group col-lg-auto">
                                                <h6>Assign Student :- <b id="nostd_ass" class="text-success">0</b></h6>
                                            </div>
                                            <div class="form-group col-lg-auto">
                                                <h6>Batch Remark :- <b id="bat_remark" class="text-danger">Not Full</b></h6>
                                            </div>
                                        </div>
                                        
                                    </div>
                                </div>
                            </div>
                            
                        </div>
                        </form>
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
                            <th class=" pl-4">Course Name</th>
                            <th class=" pl-4">Batch Name</th>
                            <th class="">Assignment Name</th>
                            <th>Submit Date</th>
                            <th>Publish Date</th>
                            <th>Preview</th>
                            
                            
                        </tr>
                        </thead>
                        <tbody class="text-center ">
                        <?php
                            if(count($batch_ass) > 0)
                            {
                                foreach($batch_ass as $key=>$selExamRow)
                                {
                        ?>
                        <tr >
                            <?php
                            $class= $this->db->query('select * from class where Id="'.$selExamRow['course_id'].'"')->result_array();
                            $cid=$selExamRow['course_id'];
                            $bid=$selExamRow['batch_id'];
                            
                            $bat_info=$this->db->query("select * from batches where course_id= '$cid' and id = '$bid'")->result_array();
                                    
                            ?>
                            <td class="align-middle">
                                
                                <?php echo ++$key; ?>
                            </td>
                            <td class="align-middle"><?php echo $class[0]['className']; ?></td>
                            <td class="align-middle"><?php echo $bat_info[0]['name']; ?></td>
                            <td class="align-middle"><?php echo $selExamRow['name']; ?></td>
                            
                            <td class="align-middle"><?php echo date('d-m-Y h:i A',strtotime($selExamRow['submit_date_time'])); ?></td>
                            <td class="align-middle"><?php echo date('d-m-Y',strtotime($selExamRow['publish_date'])); ?></td>
                            <td class="align-middle">
                                <a href="<?php echo base_url().$selExamRow['question_content']; ?>" target="blank"><i class="fa fa-eye btn-sm btn-info"></i></a>
                                <a href="<?php echo current_url()?>?update=<?=$selExamRow['id']?>"><i class="fa fa-pencil btn-sm btn-info"></i></a>
                            </td>
                            
                            
                        </tr>
                        <?php } }else{ ?>
                            <tr>
                                <td colspan="9">No Assignment Found</td>
                            </tr>
                        <?php } ?>
                        </tbody>
                    </table>
                    </div>
                </div>
            </div>
    </div>
</div>

<div class="modal fade" id="exampleModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h4 class="modal-title" id="exampleModalLabel">Enter Reason For Remove Student</h4>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body">
        <form action="<?=current_url().'?'. $_SERVER['QUERY_STRING'];?>" method="POST">
            
          <div class="form-group d-none" style="display: none">
            <label for="recipient-name" class="col-form-label">Id:</label>
            <input type="text" class="form-control" id="input1" name="pid" hidden>
          </div>
          <div class="form-group d-none" style="display: none">
            <label for="recipient-name" class="col-form-label">Status:</label>
            <input type="text" class="form-control" id="input2" name="st" value="2" hidden>
          </div>
          <div class="form-group">
            <label for="message-text" class="col-form-label">Reason :</label>
            <textarea class="form-control" id="message-text" name="reason" rows="5" placeholder="Enter the Reason"></textarea>
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
            <button type="submit" class="btn btn-danger btn_load">Remove</button>
          </div>
        </form>
      </div>
      
    </div>
  </div>
</div>

<script src="//cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="https://code.jquery.com/ui/1.13.2/jquery-ui.js"></script>
<script>
     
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
    
    
    $('.ass_pdate').change(function () {
           var pdate=$(this).val();
           $('.ass_date').attr('min',pdate);
          //alert(pdate);
    });
    $('#exampleModal').on('show.bs.modal', function (event) {
            var button = $(event.relatedTarget) // Button that triggered the modal
            var id = button.data('id') 

            var modal = $(this);
            modal.find('.modal-title').text('Enter Reason For Remove Student')
            modal.find('.modal-body #input1').val(id)
        
    });
        
    <?php
    if(isset($_GET))
    {
        if(isset($_GET['cid']) && isset($_GET['bid']))
        {
            $cid=$_GET['cid'];
            $bid=$_GET['bid'];
            ?>
            var cid="<?=$cid??0?>";
            $('.course_id option').each(function() {
                if($(this).val() == cid) {
                    $(this).prop("selected", true);
                }
            });
            var id=$('.course_id').val();
               $('.bt').addClass('d-none');
               $('.b'+id).removeClass('d-none');
            
            var bid="<?=$bid??0?>";
            $('.batch_id option').each(function() {
                if($(this).val() == bid) {
                    $(this).prop("selected", true);
                }
            });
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


