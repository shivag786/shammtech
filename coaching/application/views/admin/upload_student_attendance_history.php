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
    
    font-weight: 600;
   
}
.t_red
{
    color: #db5555;
}
.t_green,.res_declare
{
    color: green;
}
button.s_type {
    border: 1px solid #db5555;
    font-weight: 600;
    padding: 6px 14px;
    border-radius: 20px;
}
.t_red
{
    color: #fff;
    border-color: #fb8c00 !important;
    background: #fb8c00 !important;;
}
.t_checked
{
    color: #fff;
    border-color: #4CAF50 !important;
    background: #4CAF50 !important;;
}
.t_unchecked
{
    color: #fff;
    border-color: #fb2300  !important;
    background: #fb2300  !important;;
}
.row
{
    width:100% ;
}
</style>
<?php
date_default_timezone_set("Asia/Calcutta");

?>
<div class="container-fluid">
    <div class="row">
        <div class="col-lg-12 col-sm-12 col-md-12" style="height: 40px; background: #094e84b8;display:flex;justify-content:center;align-items:center;">
            <sapn class="text-light lblheader">Student Attendance In Batches</span>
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
                        
                        <h5>Student Attendance In Batches</h5>
                        <a href="<?=current_url()?>" class="btn btn-warning align-left  btn_load" name="ass_btn_batch" style="  float: right;   margin-top: -42px; "><i class="fa fa-refresh"></i> Reset</a>
                        <hr>
                        <form id="postForm1" class="w-100 form1 rt1" action="<?php echo current_url(); ?>/" method="GET" enctype="multipart/form-data">
                            <div class="form-group row">
                            <div class="col-sm-12 col-md-3 col-lg-3">
                                <label class="h5 mt-3">Select Course Category</label><br>
                                <select class="form-control course_id" name="cid" required >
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
                                <select  class="container form-control batch_id" name="bid">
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
                                <label class="h5 mt-3">Student Name </label><br>
                                <select  class="container form-control b_ass_id" name="b_ass_id">
                                    <option value="">Select Student Name</option>
                                    <?php
                                    
                                    foreach ($users as $r_user) 
                                    { 
                                        $cid=$r_user['class'];
                                        $bid=$_GET['bid'];
                                        $uid=$r_user['Id'];
                                        $bat_info=$this->db->query("select * from batches_students where course_id= '$cid' and batch_id = '$bid' and user_id='$uid'")->result_array();
                                        if(count($bat_info)>0)
                                        {
                                            $b_uid=$_GET['b_ass_id']??0;
                                            if($b_uid==$r_user['Id'])
                                            {
                                                $sel="selected";
                                            }
                                            else
                                            {
                                                $sel="";
                                            }
                                            ?>
                                                <option value="<?php echo $r_user['Id']?>"  <?=$sel?> >
                                                    <?php echo ucwords($r_user['name'])?>
                                                </option>   
                                            <?php 
                                        }
                                        
                                    }
                                    ?>
                                </select>
                            </div> 
                            <div class="col-md-4 col-12 text-center1 ">
                                <label class="h5 mt-3">From Date</label><br>
                                <input type="date" value="<?=$_GET['fromdate1']??date('Y-m-d')?>" name="fromdate1" class="form-control" >
                            </div>
                            <div class="col-md-4 col-12 text-center1">
                                <label class="h5 mt-3">To Date </label><br>
                                <input type="date" value="<?=$_GET['todate1']??date('Y-m-d')?>" name="todate1" class="form-control" max=<?=date('Y-m-d')?>>
                            </div>
                            <div class="col-sm-12 col-md-4 ">
                                <label class="h5 mt-3">&nbsp;</label><br>
                                <button type="submit" class="btn  btn-success mb-3 btn_upload_res d-none1 btn_load" name="btn_scr">Search Attendance</button>
                                    
                            </div> 
                           
                          
                            <div class="col-12 mt-3 test1">
                                <div id="main">
                                    <div class="container-fluid1">
                                        <div class="row">
                                            <div class="form-group col-lg-auto">
                                                <h6>Number of Student :- <b id="nostd">0</b></h6>
                                            </div>
                                            <div class="form-group col-lg-auto">
                                                <h6>Assigned Student :- <b id="nostd_ass" class="text-success">0</b></h6>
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
            
            <div class="row user_row d-none1">
                <div class="card col-md-12 col-sm-12 ">
                    
                    <div class="card-body table-responsive">
                        <form action="<?=current_url();?>"  method="post" enctype="multipart/form-data"> 
                        <?php
                            $cid=$_GET['cid']??0;
                            $bid=$_GET['bid']??-1;
                            $b_ass_id=$_GET['b_ass_id']??-1;
                            $t_date=date('Y-m-d');
                            
                        ?>
                        
                        <table class="table table-bordered" id="myTable">
                        <thead class="thead-dark">
                        <tr>
                            <th class=" pl-4">SNO</th>
                            
                            <th class=" pl-4">Date</th>
                            <th class=" pl-4">Day</th>
                            
                            
                            <th>Attendance Status</th>
                            <th>Action</th>
                            
                            
                            
                        </tr>
                        </thead>
                        <tbody class="text-center ">
                        <?php
                                    
                            $one_m=date("Y-m-d", strtotime("+1 month", strtotime(date('Y-m-d'))));
                             $to=$_GET['fromdate1']??date('Y-m-d');
                             $one_m=$_GET['todate1']??$one_m;
                             $one_m=date("Y-m-d", strtotime("+1 day", strtotime($one_m)));
                             $start_date = date_create($to);
                            $end_date = date_create($one_m);
                            
                            $interval = new DateInterval('P1D');
                            
                            
                            $date_range = new DatePeriod($start_date, $interval, $end_date);
                             $uid=$_GET['b_ass_id']??-1;
                            if($cid!=0 && $b_ass_id > 0)
                            {
                                
                            
                                foreach ($date_range as $k=>$date) 
                                {
                                    $d1=$date->format('Y-m-d');
                                    $Ass_info =$this->db->query("select * from student_attendance where course_id='$cid' and user_id ='$uid' and p_date='$d1' and batch_id IN (".$_GET['bid'].") ORDER BY id DESC")->result_array();   
                                    
                                    ?>
                                        <tr>
                                          <th scope="row"><?=++$k?></th>
                                             <td><?=$date->format('d-m-Y')?></td>
                                          
                                            <td><?=$date->format('l')?> </td>
                                          <td>
                                              <?php
                                              
                                                if(count($Ass_info) > 0)
                                                {
                                                    if($Ass_info[0]['status']==1)
                                                    {
                                                        ?>
                                                           
                                                           <b class="text-success">Present</b>
                                                        <?php
                                                    }
                                                    else
                                                    {
                                                         ?>
                                                           <b class="text-danger">Absent</b>
                                                        <?php   
                                                    }  
                                                }
                                                else
                                                {
                                                    ?>
                                                       <b>-------</b>
                                                    <?php   
                                                }
                                            ?>
                                          </td>
                                          <td>
                                              <?php
                                              
                                                if(count($Ass_info) > 0)
                                                {
                                                    if($Ass_info[0]['status']==1)
                                                    {
                                                        ?>
                                                           
                                                           <button class="btn-sm btn-danger  btn_std btn_load" type="button" data-uid="<?=$uid?>" data-ptype="0" data-pdate="<?=$date->format('Y-m-d')?>" >Absent</button>
                                                        <?php
                                                    }
                                                    else
                                                    {
                                                         ?>
                                                           <button class="btn-sm btn-success btn_std btn_load" type="button" data-uid="<?=$uid?>" data-ptype="1" data-pdate="<?=$date->format('Y-m-d')?>" >Present</button>
                                                        <?php   
                                                    }  
                                                }
                                                else
                                                {
                                                    ?>
                                                       <button class="btn-sm btn-success btn_std btn_load" style="margin-right: 22px;" type="button" data-uid="<?=$uid?>" data-ptype="1" data-pdate="<?=$date->format('Y-m-d')?>" > Present</button>
                                                       <button class="btn-sm btn-danger btn_std btn_load" type="button" data-uid="<?=$uid?>" data-ptype="0" data-pdate="<?=$date->format('Y-m-d')?>" >Absent</button>
                                                    <?php   
                                                }
                                            ?>
                                          </td>
                                        </tr>
                                    <?php
                                }
                            }
                            
                          ?>
                        </tbody>
                    </table>
                    </form>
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
    var oTable = $('#myTable').dataTable({
        "lengthMenu": [[25,  50, 100,200], [25, 50, 100,200]]
    });   
    $('.show_tbl').click(function () { 
       
       
       var name=$(this).attr('data-name');
       //alert(name);
       $('.dataTables_filter input').val(name);
       
       
        oTable.fnFilter(name);
    });
        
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
function std_attend(uid,ptype,pdate)
{
    var CSRF_TOKEN = '{{csrf_token()}}';
    var url="<?= base_url()?>";
    
    $.ajax({
        
        url: url+'admin/postajax_live_atten',
        type: 'POST',
        
        data: {_token: CSRF_TOKEN, uid:uid, ptype:ptype, pdate:pdate,cid:cid,bid:bid},
        dataType: 'text',
        
        success: function (data) { 
           Swal.fire({
              title: "Information",
              text: data,
              icon: "success"
            });
            
            setTimeout(function() {
                location.reload();
            }, 2000);
        }
    }); 
    
}
$('.btn_std').click(function() {
    var uid=$(this).attr('data-uid');
    var ptype=$(this).attr('data-ptype');
    var pdate=$(this).attr('data-pdate');
    std_attend(uid,ptype,pdate);
   
});
</script>


