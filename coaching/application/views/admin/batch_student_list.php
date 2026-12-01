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
            <sapn class="text-light lblheader">Assigned Student List In Batches</span>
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
                        
                        <h5>Assigned Student List In Batches</h5>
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
                            <th>Action</th>
                            
                        </tr>
                        </thead>
                        <tbody class="text-center ">
                        <?php
                            $nk=0;
                            if(count($users) > 0)
                            {
                                foreach($users as $key=>$selExamRow)
                                {
                                    $class= $this->db->query('select * from class where Id="'.$selExamRow['class'].'"')->result_array();
                                    $cid=$selExamRow['class'];
                                    $bid=$selExamRow['batch_id'];
                                    $uid=$selExamRow['Id'];
                                    $bid=$_GET['bid'];
                                    $uid=$selExamRow['Id'];
                                    $bat_info=$this->db->query("select * from batches_students where course_id= '$cid' and batch_id = '$bid' and user_id='$uid' and status=1 ")->result_array();       
                                    if(count($bat_info)>0)
                                    {
                                        $nk++;
                                        ?>
                                        <tr >
                                            <?php
                                            
                                            ?>
                                            <td class="align-middle">
                                                
                                                <?php echo $nk; ?>
                                            </td>
                                            <td class="align-middle"><?php echo $class[0]['className']; ?></td>
                                            <td class="align-middle"><?php echo $selExamRow['name']; ?></td>
                                            <td class="align-middle"><?php echo substr($selExamRow['mobno'],0); ?></td>
                                            
                                            <td class="align-middle"><?=($selExamRow['institute_approved'] == 0) ? '<span class="not_appr">Not Approved</span>' : '<span class="appr">Approved</span>'?></td>
                                            <td class="align-middle">
                                                <?php
                                                    if(count($bat_info)>0)
                                                    {
                                                       if($bat_info[0]['status']==2)
                                                        {
                                                            ?>
                                                                <span class="not_appr" title="Removed Reason :- <?=$bat_info[0]['reason']?>">Removed</span>
                                                            <?php
                                                        }
                                                        else if($bat_info[0]['status']==1)
                                                        {
                                                            ?>
                                                                <span class="appr">Assigned</span>
                                                            <?php
                                                        }
                                                        else
                                                        {
                                                            {
                                                                ?>
                                                                    <span class="not_appr">Pending</span>
                                                                <?php
                                                            }
                                                        }
                                                    }
                                                ?>
                                            </td>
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
                                            <td class="align-middle"> 
                                                <?php
                                                    if($bat_info[0]['status']==2)
                                                    {
                                                        ?>
                                                            <button type="button" class="btn-sm btn-success" onClick="rejoinBatch(<?=$selExamRow['Id']?>)" >Re-Join</button>
                                                        <?php
                                                    }
                                                    else
                                                    {
                                                        ?>
                                                            <button type="button" class="btn-sm btn-danger" data-id="<?=$selExamRow['Id']?>" data-toggle="modal" data-target="#exampleModal" data-whatever="@getbootstrap">Remove</button>
                                                        <?php
                                                        
                                                    }
                                                ?>
                                                
                                            </td>
                                            
                                        </tr>
                                        
                                        <?php 
                                    } 
                                }
                            }
                            else
                            { 
                                ?>
                                    <tr>
                                        <td colspan="9">No Users Created</td>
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
    $('#exampleModal').on('show.bs.modal', function (event) {
            var button = $(event.relatedTarget) // Button that triggered the modal
            var id = button.data('id') 

            var modal = $(this);
            modal.find('.modal-title').text('Enter Reason For Remove Student')
            modal.find('.modal-body #input1').val(id)
        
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
            //$(".batch_id").prop("selectedIndex", "<?=$bid??0?>").val(); 
            //$(".batch_id").val("<?=$bid??0?>");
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


