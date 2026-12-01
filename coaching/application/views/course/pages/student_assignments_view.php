<style>
marquee a:visited {
  color: yellow;
}
a:hover {
    color: white !important;
}
/*.fcrse_2 {*/
/*    background: #fff;*/
   
/*    float: left;*/
/*    padding: 9px;*/
/*    border-radius: 3px;*/
/*    border: 1px solid #efefef;*/
/*    transition: all .2s ease-in-out;*/
/*    cursor: pointer;*/
/*    box-shadow: 10px 11px 12px;*/
/*}*/
.fcrse_2{
    background: #fff;
    float: left;
    padding: 9px;
    border-radius: 3px;
    border: 1px solid #ffffff;
    transition: all .2s ease-in-out;
    cursor: pointer;
    box-shadow: 2px 11px 7px 0px lightgrey;
    padding: 25px;
}
.fcrse_2 img
{
    width:100%;
}

.rh1
{
    background: #70ffcb;
    padding: 10px !important;
    font-weight: 600;
}
p.p1
{
    font-weight: 600;
}
.form-control{
   
    height: calc(1.5em + 0.75rem + 8px);
}
label span
{
    color:#3949ab;
    font-weight:bold;
}
@media screen and (max-width: 768px) {
  .fcrse_2 img
    {
        width:200px;
    }

}
</style>
<div class="wrapper">
    <div class="sa4d25">
        <div class="container-fluid">
            
            <div class="row mb-3 p-1 rounded rh1">
                <p class="ml-2">
                    <a href="<?=base_url(); ?>home/student_documents">My Documents </a>
                    <span class="uil uil-angle-right-b"></span>
                    <a href="<?=base_url(); ?>home/student_assignments">Assignments </a>
                    <span class="uil uil-angle-right-b"></span>
                    <span>Assignments Details</span>
                </p>
                
                
            </div>
               <?php
                
                $ass_submit=$this->db->query("select * from batches_assignments_submited where user_id ='$uid'")->result_array();
                if(count($ass_submit) <=0)
                {
                    ?>
                    <p class="p1 text-danger">You are not upload Assignment . Please Upload  Assignment.</p>
                    <?php
                }
                
               ?>
            <div class="row">
                
                <?php
                    foreach($Ass_info as $k=>$ass)
                    {
                        $b_ass_id=$ass['id'];
                        $b_ass_info=$this->db->query("select * from batches_assignments where id ='$b_ass_id'")->result_array();
                        
                        $ass_submit=$this->db->query("select * from batches_assignments_submited where user_id ='$uid' and batch_ass_id='$b_ass_id' ORDER BY id DESC")->result_array();
                        ?>
                        
                            <div class="col-md-8 text-center1 mb-3">
                                <div class="fcrse_2">
                                    <label>S.NO. <?=++$k?></label><br>
                                    <label><b>Assignment Details From Institution</b></label><br>
                                    <label> <b>Name - : </b><span><?=$b_ass_info[0]['name']??'N/A'?></span></label><br>
                                    <label> <b>Submit Date & Time - :</b> <span><?=date('d-m-Y h:i A',strtotime($b_ass_info[0]['submit_date_time']))?></span></label><br>
                                    <label> <b>Assignment File - :</b></label>
                                    <a href="<?php echo base_url(); ?><?php echo $b_ass_info[0]['question_content'] ;?>" class="btn btn-primary" target="blank"><i class="fa fa-view"></i> View & Download</a>
                                    <br>
                                    <label> <b>Details - : </b><span><?=$b_ass_info[0]['ass_details']??'N/A'?></span></label>
                                    
                                    <hr>
                                    <label><b>Student Assignment Submission Details</b></label><br>
                                    <?php
                                        if(count($ass_submit)>0)
                                        {
                                            ?>
                                              <label><b>Upload Date & Time - : </b><span><?=date('d-m-Y h:i A',strtotime($ass_submit[0]['user_submit_date_time']))?></span></label><br>
                                              <label><b>Submit Status : </b><span><?=ucwords($ass_submit[0]['submit_type'])?> Uploaded</span></label><br>
                                            <?php
                                        }
                                        else
                                        {
                                            ?>
                                                
                                                <label><b>Submit Status : </b> <span>Not Uploaded</span></label><br>
                                            <?php
                                        }
                                                
                                    ?>
                                    <?php
                                        if($ass_submit[0]['checked_date_time']!='' && $ass_submit[0]['ass_checked']==1)
                                        {
                                            ?>
                                                <label><b> Check Date & Time - : </b><span><?=date('d-m-Y h:i A',strtotime($ass_submit[0]['checked_date_time']))?></span></label><br>
                                                <label><b>Remark : </b><span><?=$ass_submit[0]['ass_remark']??'N/A'?></span></label><br>
                                            <?php
                                        }
                                    ?>
                                    <?php
                                        if(count($ass_submit)>0)
                                        {
                                            ?>
                                                <label> <b>Student Assignment File Upload - :</b></label>
                                                <a href="<?php echo base_url(); ?><?php echo $ass_submit[0]['ass_solution'] ;?>" class="btn btn-primary" target="blank"><i class="fa fa-view"></i>Preview File</a>
                                                
                                            <?php
                                        }
                                        else
                                        {
                                            ?>
                                                <label> <b>User Assignment File Upload - :</b></label>
                                                <p>Not Uploaded</p>
                                            <?php
                                        }
                                                
                                    ?>
                                    <br>
                                    <a href="<?php echo base_url(); ?>home/student_assignments" class="btn-sm btn-danger" >Back</a>
                                    
                                </div>
                            </div>
                            <?php
                                if(count($ass_submit)==0)
                                {
                                    ?>
                                   
                                        <div class="col-md-4 text-center">
                                    <div class="fcrse_2">
                                        <form action="<?=current_url()?>" method="post" enctype="multipart/form-data">
                                            <label>Upload Assignment Solution</label>
                                            <input class="form-control" type="hidden" name="cid" value="<?=$b_ass_info[0]['course_id']?>">
                                            <input class="form-control" type="hidden" name="bid" value="<?=$b_ass_info[0]['batch_id']?>">
                                            <input class="form-control" type="hidden" name="b_ass_id" value="<?=$b_ass_info[0]['id']?>">
                                            <input class="form-control" type="file" name="doc_img" accept="application/pdf">
                                            <p>Please Upload PDF Format</p>
                                            <button class="btn btn-primary mt-2" name="btn_img">Upload</button>
                                        </form>
                                        
                                    </div>
                                </div>
                                    <?php
                                }
                            ?>
                        <?php
                    }
                ?>
                
            </div>
            
        </div>
    </div>
</div>
   