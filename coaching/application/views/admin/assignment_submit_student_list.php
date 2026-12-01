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
span.s_type {
    border: 1px solid #db5555;
    font-weight: 600;
    padding: 6px 14px;
    border-radius: 20px;
}
.t_red
{
    color: #db5555;
    font-size: 13px;
}
.t_green
{
    color: green;
}
.on_time
{
    color: green;
    border-color: green !important;
    font-size: 13px;
}
.late,.Late
{
    color: #db5555;
    border-color: #db5555 !important;
    font-size: 13px;
}
.modal-body .form-group {
    margin-bottom: 0rem;
}
</style>
<?php
date_default_timezone_set("Asia/Calcutta");

?>
<div class="container-fluid">
    <div class="row">
        <div class="col-lg-12 col-sm-12 col-md-12" style="height: 40px; background: #094e84b8;display:flex;justify-content:center;align-items:center;">
            <sapn class="text-light lblheader">Assignment Submit Student List </span>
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
                        
                        <h5>Assignment Submit Student List </h5>
                        <hr>
                        <form id="postForm1" class="w-100 form1 rt1" action="<?php echo current_url(); ?>/" method="post" enctype="multipart/form-data">
                            <div class="form-group row">
                            <div class="col-sm-12 col-md-3 col-lg-3">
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
                            <div class="col-sm-12 col-md-4">
                                <label class="h5 mt-3">Batch Name </label><br>
                                <select  class="container form-control batch_id" name="batch_id">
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
                            <div class="col-sm-12 col-md-4">
                                <label class="h5 mt-3">Assignment Name </label><br>
                                <select  class="container form-control batch_ass_id" name="batch_ass_id">
                                    <option value="">Select Assignment Name</option>
                                    <?php
                                    $batches_ass= $this->db->query('select * from batches_assignments where status =1')->result_array();
                                    foreach ($batches_ass as $key => $ctn_ass) 
                                    { 
                                        ?>
                                            <option value="<?php echo $ctn_ass['id']?>" class="bt_ass b_ass<?=$ctn_ass['batch_id']?>"  >
                                                <?php echo ucwords($ctn_ass['name'])?>
                                            </option>   
                                        <?php 
                                    }
                                    ?>
                                </select>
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
                            
                            <?php
                            
                                if(isset($_GET['cid']) && isset($_GET['bid']) && isset($_GET['b_ass_id']))
                                {
                                    $cid=$_GET['cid'];
                                    $bid=$_GET['bid'];
                                    $b_ass_id=$_GET['b_ass_id'];
                                    $batch_file_info= $this->db->query("select * from batches_assignments where 
                                        course_id='$cid' and batch_id='$bid' and id='$b_ass_id' ORDER BY id DESC")->result_array();
                                    ?>
                                        <div class="col-12 mt-3 ass_all_info">
                                            <div id="main">
                                                <div class="container-fluid1">
                                                    <div class="row">
                                                        <div class="form-group col-lg-auto">
                                                            <h6>Course Name :- <b id="cnm">---</b></h6>
                                                        </div>
                                                        <div class="form-group col-lg-auto">
                                                            <h6>Batch Name:- <b id="bnm" >---</b></h6>
                                                        </div>
                                                        <div class="form-group col-lg-auto">
                                                            <h6>Assignment Name :- <b id="anm" >---</b></h6>
                                                        </div>
                                                        <div class="form-group col-lg-auto">
                                                            <h6>Submit Date & Time :- <b id="sdt" ><?=date('d F Y h:i A',strtotime($batch_file_info[0]['submit_date_time']))?></b></h6>
                                                        </div>
                                                        <div class="form-group col-lg-auto">
                                                            <h6>Assignment Preview :- <a href="<?=base_url();?><?=$batch_file_info[0]['question_content']?>"  class="btn-sm btn-info" target="blank">Preview</a></h6>
                                                        </div>
                                                    </div>
                                                    
                                                </div>
                                            </div>
                                        </div>
                                    <?php
                                }
                            ?>
                            <div class="col-12 mt-3 test1">
                                <div id="main">
                                    <div class="container-fluid1">
                                        <div class="row">
                                            <div class="form-group col-lg-12">
                                                <b class="text-danger">Note : Click On Button Check Status Wise. By Default All Status is set.</b>
                                            </div>
                                            <div class="form-group col-lg-auto">
                                                <button class="btn btn-info show_tbl" type="button" data-name="">All Status</button>
                                            </div>
                                            <div class="form-group col-lg-auto">
                                                <button class="btn btn-warning show_tbl" type="button" data-name="Late Submit">Late Submit</button>
                                            </div>
                                            <div class="form-group col-lg-auto">
                                                <button class="btn  btn-success show_tbl" type="button" data-name="On Time Submit">On Time Submit</button>
                                            </div>
                                            <div class="form-group col-lg-auto">
                                                <button class="btn btn-danger show_tbl" type="button" data-name="Not Submit">Not Submit</button>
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
            
            <div class="row user_row d-none1">
                <div class="card col-md-12 col-sm-12 ">
                    
                    <div class="card-body table-responsive">
                        <table class="table table-bordered" id="myTable">
                        <thead class="thead-dark">
                        <tr>
                            <th class=" pl-4">SNO</th>
                            
                            <th class=" pl-4">Name</th>
                            
                            <th>Assignment Status</th>
                            <th>Submit Type</th>
                             <th>Submit On</th>
                              <th>Assignment View</th>
                           <th>Action</th>
                            
                        </tr>
                        </thead>
                        <tbody class="text-center ">
                        <?php
                            $n=0;
                            if(count($users) > 0)
                            {
                                foreach($users as $key=>$selExamRow)
                                {
                                    $class= $this->db->query('select * from class where Id="'.$selExamRow['class'].'"')->result_array();
                                    $cid=$selExamRow['class'];
                                    $bid=$_GET['bid']??-1;
                                    $uid=$selExamRow['Id'];
                                    
                                    $bat_info=$this->db->query("select * from batches_students where course_id= '$cid' and batch_id = '$bid' and user_id='$uid' and status=1")->result_array();
                                    
                                    $b_ass_id=$_GET['b_ass_id']??-1;
                                    $submit_info= $this->db->query("select * from batches_assignments_submited where 
                                    course_id='$cid' and batch_id='$bid' and batch_ass_id='$b_ass_id' and user_id='$uid' ORDER BY id DESC")->result_array();
                                    if(count($bat_info)>0)
                                    {
                                        
                                    
                                    ?>
                                    <tr >
                                       
                                        <td class="align-middle">
                                            
                                            <?php echo ++$n; ?>
                                        </td>
                                       <td class="align-middle"><?php echo $selExamRow['name']; ?> </td>
                                        
                                        <td class="align-middle">
                                            <?php
                                                if(count($submit_info)>0)
                                                {
                                                    ?>
                                                        <span class="s_type <?=str_replace(' ','_',$submit_info[0]['submit_type'])?>"><?=ucfirst($submit_info[0]['submit_type']).' Submit';?></span>
                                                    <?php
                                                }
                                                else
                                                {
                                                    ?>
                                                        <span class="s_type t_red"><?="Not Submit";?></span>
                                                    <?php
                                                   
                                                }
                                            ?>
                                        </td>
                                       <td class="align-middle"><?php echo $submit_info[0]['submit_plateform']??'---'; ?></td>
                                        <td class="align-middle">
                                            <?php
                                                if(count($submit_info)>0)
                                                {
                                                    echo date('d F Y h:i A',strtotime($submit_info[0]['user_submit_date_time']));
                                                }
                                                else
                                                {
                                                    echo "--/--/--";
                                                   
                                                }
                                            ?>
                                        </td>
                                        
                                         <td class="align-middle">
                                            <?php
                                                if(count($submit_info)>0)
                                                {
                                                    ?>
                                                        <a href="<?=base_url();?><?=$submit_info[0]['ass_solution']?>" class="btn btn-info" target="blank">View </a>
                                                    <?php
                                                }
                                                else
                                                {
                                                     echo "None";
                                                }
                                            ?>
                                        </td>
                                        <td>
                                            <?php
                                                if(count($submit_info)>0)
                                                {
                                                    if($submit_info[0]['ass_checked']==1)
                                                    {
                                                        ?>
                                                            <a href="javascript:void(0)" class="btn btn-success" >Checked </a>
                                                        <?php
                                                    }
                                                    else
                                                    {
                                                        ?>
                                                            
                                                            <button type="button" class="btn btn-warning" data-id="<?=$submit_info[0]['id']?>" data-checked="<?=$submit_info[0]['submit_plateform']?>"
                                                            data-uid="<?=$submit_info[0]['user_id']?>" data-sdatetime="<?=date('Y-m-d H:i',strtotime($submit_info[0]['user_submit_date_time']))?>"
                                                            data-toggle="modal" data-target="#exampleModal" data-whatever="@getbootstrap">Check</button>
                                                        <?php
                                                    }
                                                }
                                                else
                                                {
                                                     ?>
                                                            
                                                            <button type="button" class="btn btn-dark" data-id="0" data-checked="offline"
                                                            data-uid="<?=$uid?>" data-sdatetime="<?=date('Y-m-d H:i')?>"
                                                            data-toggle="modal" data-target="#exampleModal" data-whatever="@getbootstrap">Submit & Check</button>
                                                        <?php
                                                }
                                            ?>
                                            
                                        </td>
                                    </tr>
                                    <?php 
                                    }
                                } 
                                
                            }
                        
                        ?>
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
        <form action="<?=current_url().'?'. $_SERVER['QUERY_STRING'];?>" method="POST" enctype='multipart/form-data'>
            
          <div class="form-group d-none" style="display: none">
            <label for="recipient-name" class="col-form-label">Id:</label>
            <input type="text" class="form-control" id="input1" name="pid" hidden>
          </div>
          <div class="form-group d-none" style="display: none">
            <label for="recipient-name" class="col-form-label">UId:</label>
            <input type="text" class="form-control" id="input1_uid" name="uid" hidden>
          </div>
          <div class="form-group " >
            <label for="recipient-name" class="col-form-label">Submit Date & Time:</label>
            <input type="datetime-local" class="form-control" id="s_datetime" name="s_datetime" value="<?=date('Y-m-d H:i')?>">
          </div>
          <div class="form-group" >
            <label for="recipient-name" class="col-form-label">Submit Type :</label>
            <select class="form-control" name="sstype" id="sstype">
                <option value="online">Online</option>
                <option value="offline">Offline</option>
            </select>
          </div>
          <div class="form-group" >
            <label for="recipient-name" class="col-form-label">Assignment Check :</label>
            <select class="form-control" name="ass_checked" id="ass_checked">
                <option value="1">Yes</option>
                <option value="0">No</option>
            </select>
          </div>
          <div class="form-group">
            <label for="message-text" class="col-form-label">Upload Assignment :</label>
            <input type="file" class="form-control"  name="doc_img"  accept="application/pdf">
          </div>
          <div class="form-group">
            <label for="message-text" class="col-form-label">Remark :</label>
            <textarea class="form-control" id="message-text" name="remark" rows="5" placeholder="Enter the Remark"></textarea>
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
            <button type="submit" class="btn btn-danger btn_load" name="btn_checked">Submit</button>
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
    $('.bt_ass').addClass('d-none');
    $('.course_id').change(function () {
           var id=$(this).val();
           $('.bt').addClass('d-none');
           $('.b'+id).removeClass('d-none');
           $(".batch_id").prop("selectedIndex", 0).val(); 
           $(".batch_ass_id").prop("selectedIndex", 0).val(); 
           batch_info_fill();
    });
    function batch_info_fill()
    {
        $('#nostd').html('0');
        $('#nostd_ass').html('0');
        $('#bat_remark').html('---');
        $('.bt_ass').addClass('d-none');
        $("tbody tr").remove();
        $(".dataTables_info").addClass('d-none');
        $(".paging_simple_numbers").addClass('d-none');
        $('.ass_all_info').addClass('d-none')
    }
    
    $('.batch_id').change(function () {
       var no_std=$(this).find(':selected').attr('data-no_std');
       var join_std=$(this).find(':selected').attr('data-join_std');
       var rmk=$(this).find(':selected').attr('data-rmk');
       $('#nostd').html(no_std);
       $('#nostd_ass').html(join_std);
       $('#bat_remark').html(rmk);
       var id=$(this).val();
       $('.bt_ass').addClass('d-none');
       $('.b_ass'+id).removeClass('d-none');
       
       $(".batch_ass_id").prop("selectedIndex", 0).val(); 
       $("tbody tr").remove();
        $(".dataTables_info").addClass('d-none');
        $(".paging_simple_numbers").addClass('d-none');
        $('.ass_all_info').addClass('d-none')
       
    });
    $('.batch_ass_id').change(function () {
       
       
       var cid=$('.course_id').find(':selected').val();
       var bid=$('.batch_id').find(':selected').val();
       var bassid=$(this).find(':selected').val();
       //alert(bassid);
       location.assign("<?=current_url()?>?cid="+cid+"&bid="+bid+"&b_ass_id="+bassid);

           //alert(no_std)
    });
    var oTable = $('#myTable').dataTable({
        "lengthMenu": [[25,  50, 100,200], [25, 50, 100,200]]
    });
    $('.show_tbl').click(function () {
       
       
       var name=$(this).attr('data-name');
       //alert(name);
       $('.dataTables_filter input').val(name);
       
       
        oTable.fnFilter(name);
    });
    $('#exampleModal').on('show.bs.modal', function (event) {
            var button = $(event.relatedTarget) // Button that triggered the modal
            var id = button.data('id')
            var uid = button.data('uid') 
            var s_datetime = button.data('sdatetime')
            var c_plate = button.data('checked') 

            var modal = $(this);
            modal.find('.modal-title').text('Student Assignment Check Infomation')
            modal.find('.modal-body #input1').val(id)
            modal.find('.modal-body #input1_uid').val(uid)
            modal.find('.modal-body #s_datetime').val(s_datetime)
            if(c_plate=='offline')
            {
                modal.find(".modal-body #sstype").prop("selectedIndex", 1).val();
            }
            else
            {
                modal.find(".modal-body #sstype").prop("selectedIndex", 0).val();
            }
            
            
    });
    
    function rejoinBatch(Id)
    {
        var cid=$('.course_id').find(':selected').val();
       var bid=$('.batch_id').find(':selected').val();
       var url="<?=current_url()?>?cid="+cid+"&bid="+bid;
         $.ajax({
            url:url,
            data:{rejoinBatch:Id},
            type:'post',
            success:function(res)
            {
                toastr.success('Student Rejoin Batch  Successfully');
                setTimeout(function()
                {
                    location.reload();
                },2000);
            }
        })   
    }
        
    <?php
    if(isset($_GET))
    {
        if(isset($_GET['cid']) && isset($_GET['bid']) && isset($_GET['b_ass_id']))
        {
            $cid=$_GET['cid'];
            $bid=$_GET['bid'];
            $b_ass_id=$_GET['b_ass_id'];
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
                if($(this).val() == bid) 
                {
                    $(this).prop("selected", true);
                    $('.bt_ass').addClass('d-none');
                    $('.b_ass'+bid).removeClass('d-none');
       
                }
            });
            
            var bass_id="<?=$b_ass_id??0?>";
            
            $('.batch_ass_id option').each(function() {
                if($(this).val() == bass_id) {
                    $(this).prop("selected", true);
                }
            });
            
            
            var no_std=$('.batch_id').find(':selected').attr('data-no_std');
               var join_std=$('.batch_id').find(':selected').attr('data-join_std');
               var rmk=$('.batch_id').find(':selected').attr('data-rmk');
               $('#nostd').html(no_std);
               $('#nostd_ass').html(join_std);
               $('#bat_remark').html(rmk);
               $('.user_row').removeClass('d-none');
               
               var cnm=$('.course_id').find(':selected').text();
               var bnm=$('.batch_id').find(':selected').text();
               var anm=$('.batch_ass_id').find(':selected').text();
               
               $('#cnm').html(cnm);
               $('#bnm').html(bnm);
               $('#anm').html(anm);
               
               $('.ass_all_info').removeClass('d-none');
            <?php
        }
    }
?>
</script>


