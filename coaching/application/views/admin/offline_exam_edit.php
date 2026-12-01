<?php $headings= $this->db->query('select *from dashboard')->result_array();

if(isset($_GET['update']))
{
    $b_ass_id=$_GET['update'];
    $batch_file_info= $this->db->query("select * from offline_exams where  id='$b_ass_id' ORDER BY id DESC")->result_array();
}
?>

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
            <sapn class="text-light lblheader">Update Offline Exam For Result In Batches</span>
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
                        
                        <h5 class="text-danger">Update Offline Exam For Result In Batches</h5>
                        <a href="<?=current_url()?>?update=<?=$_GET['update']?>" class="btn btn-warning align-left  btn_load" name="ass_btn_batch" style="  float: right;   margin-top: -42px;    margin-right: 86px;"><i class="fa fa-refresh"></i> Reset</a>
                        <a href="<?=current_url()?>" class="btn btn-danger align-left  btn_load" name="ass_btn_batch" style="  float: right;   margin-top: -42px;"><i class="fa fa-arrow-left"></i> Back</a>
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
                                            <option value="<?php echo $ctn['id']?>" class="bt b<?=$ctn['course_id']?>"  >
                                                <?=$ctn['name']?>
                                            </option>   
                                        <?php 
                                    }
                                    ?>
                                </select>
                            </div>  
                            <div class="col-sm-12 col-md-5">
                                <label class="h5 mt-3">Exam Name </label><br>
                                <input type="text" class="form-control" name="ass_name" placeholder="Enter the Exam Name" value="<?=$batch_file_info[0]['name']?>">
                            </div>  
                            <div class="col-sm-12 col-md-3">
                                <label class="h5 mt-3">Total mark </label><br>
                                <input type="text" class="form-control total_mark" name="total_mark"  min="1" value="<?=$batch_file_info[0]['total_mark']?>">
                            </div>
                            
                            <div class="col-sm-12 col-md-3">
                                <label class="h5 mt-3">Question Attachment File </label><br>
                                <input type="file" class="form-control" name="ques_ass_file" accept="application/pdf" >
                            </div>  
                            <div class="col-sm-12 col-md-3">
                                <label class="h5 mt-3">Answer Attachment FIle </label><br>
                                <input type="file" class="form-control" name="ans_ass_file" accept="application/pdf" >
                            </div>  
                            <div class="col-sm-12 col-md-3">
                                <label class="h5 mt-3"> </label><br> <br>
                                <input type="hidden" name="upid" value="<?=$batch_file_info[0]['id']?>">
                                <button class="btn btn-info btn_load" name="btn_update">Update Exam</button>
                            </div>  
                            
                          
                            
                            <?php
                            
                                if(isset($_GET['update']))
                                {
                                   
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
                                                            <h6>Exam Name :- <b id="anm1" ><?=$batch_file_info[0]['name']?></b></h6>
                                                        </div>
                                                        <div class="form-group col-lg-auto">
                                                            <h6>Total Mark :- <b id="anm1" ><?=$batch_file_info[0]['total_mark']?></b></h6>
                                                        </div>
                                                        <div class="form-group col-lg-auto">
                                                            <h6>Create Date & Time :- <b id="sdt" ><?=date('d F Y h:i A',strtotime($batch_file_info[0]['created_at']))?></b></h6>
                                                        </div>
                                                        <div class="form-group col-lg-auto">
                                                            <h6>Quetion File Preview :- <a href="<?=base_url();?><?=$batch_file_info[0]['question_file']?>"  class="btn-sm btn-info" target="blank">Preview</a></h6>
                                                        </div>
                                                        <div class="form-group col-lg-auto">
                                                            <h6>Answer File Preview :- <a href="<?=base_url();?><?=$batch_file_info[0]['answer_file']?>"  class="btn-sm btn-info" target="blank">Preview</a></h6>
                                                        </div>
                                                    </div>
                                                    
                                                </div>
                                            </div>
                                        </div>
                                    <?php
                                }
                            ?>
                        </div>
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
          
    });
    
    $('.batch_id').change(function () {
       
       var cid=$('.course_id').find(':selected').val();
       var bid=$(this).find(':selected').val();
       //location.assign("<?=current_url()?>?cid="+cid+"&bid="+bid);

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
        if(count($batch_file_info)==0)
        {
            ?>
                location.assign("<?=current_url()?>");
            <?php
        }
        if(isset($_GET['update']))
        {
            $cid=$batch_file_info[0]['course_id'];
            $bid=$batch_file_info[0]['batch_id'];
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
            
            var cnm=$('.course_id').find(':selected').text();
           var bnm=$('.batch_id').find(':selected').text();
           
           
           $('#cnm').html(cnm);
           $('#bnm').html(bnm);
            <?php
        }
    }
?>
</script>


