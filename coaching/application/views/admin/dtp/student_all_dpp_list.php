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
            <sapn class="text-light lblheader">Student DPP All Details List</span>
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
                        
                        <h5>Student DPP All Details List</h5>
                        <a href="<?=current_url()?>" class="btn btn-warning align-left  btn_load" name="ass_btn_batch" style="  float: right;   margin-top: -42px; "><i class="fa fa-refresh"></i> Reset</a>
                        <hr>
                        <form id="postForm1" class="w-100 form1 rt1" action="<?php echo current_url(); ?>" method="GET" enctype="multipart/form-data">
                            <div class="form-group row">
                            
                            <div class="col-md-4 col-12 text-center1 ">
                                <label class="h5 mt-3">From Date</label><br>
                                <input type="date" value="<?=$_GET['fromdate1']??date('Y-m-d')?>" name="fromdate1" class="form-control" >
                            </div>
                            <div class="col-md-4 col-12 text-center1">
                                <label class="h5 mt-3">To Date </label><br>
                                <input type="date" value="<?=$_GET['todate1']??date('Y-m-d')?>" name="todate1" class="form-control" >
                            </div>
                            <div class="col-sm-12 col-md-4 ">
                                <label class="h5 mt-3">&nbsp;</label><br>
                                <button type="submit" class="btn  btn-success mb-3 btn_upload_res d-none1 btn_load" >Search DPP</button>
                                    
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
                        
                        <table class="table table-bordered" id="datatable">
                        <thead class="thead-dark">
                        <tr>
                            <th class=" pl-4">SNO</th>
                            
                            <th class=" pl-4">User Name</th>
                            <th class=" pl-4">DPP Test Name</th>
                            <th>DPP Created Date</th>
                            
                            <th>Submit Date</th>
                            <th>Action</th>
                            
                            
                            
                        </tr>
                        </thead>
                        <tbody class="text-center ">
                        <?php
                                    
                            
                            foreach ($dpp_list as $key => $sch1) 
                            {
                                $dpp_name=$sch1['dpp_name']; 
                                $sch2=$this->db->query("select * from student_dpp_ques where dpp_name='$dpp_name'")->result_array();
                               
                                $uid=$sch2[0]['user_id']??0;
                                $exam_chk=$this->db->query("select * from student_dpp_ques_ans_user where status =1 and dpp_name_id='$dpp_name' and user_id='$uid' order By id DESC")->result_array();
                                $user_info=$this->db->query("select * from users where ID='$uid' ORDER BY Id DESC")->result_array();
                                
                                ?>
                                    <tr>
                                      <th scope="row"><?=++$k?></th>
                                         <td><?=ucwords($user_info[0]['name'])?></td>
                                      
                                        <td><?=$dpp_name?> </td>
                                        <td>
                                            <b class="text-dark"><?=date('d-M-Y',strtotime($sch2[0]['exam_date']))?></b>
                                        </td>
                                      <td>
                                          <?php
                                          
                                            if(count($exam_chk) > 0)
                                            {
                                                ?>
                                                   
                                                   <b class="text-success"><?=date('d-M-Y',strtotime($exam_chk[0]['created_at']))?></b>
                                                <?php
                                                
                                            }
                                            else
                                            {
                                                ?>
                                                   <b class="text-danger">Pending....</b>
                                                <?php  
                                            }
                                        ?>
                                      </td>
                                      <td>
                                          <?php
                                            if(count($exam_chk) > 0)
                                            {
                                                ?>
                                                   <a href="<?=base_url()?>scholarship/dpp_answer_key/<?=strtolower($dpp_name)?>" target="_blank" rel="noopener noreferrer" class="btn-sm btn-success m-2 ">
                                                             Answer Key <i class="fa fa-eye"></i>
                                                        </a>
                                                <?php
                                                
                                            }
                                            else
                                            {
                                                ?>
                                                   <b class="text-danger">Pending....</b>
                                                <?php  
                                            }
                                          ?>
                                          
                                      </td>
                                    </tr>
                                <?php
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



