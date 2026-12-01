<style>
marquee a:visited {
  color: yellow;
}
p.ml-2 a:hover {
    color: white !important;
}
.fcrse_2 {
    background: #fff;
   
    float: left;
    padding: 9px;
    border-radius: 3px;
    border: 1px solid #efefef;
    transition: all .2s ease-in-out;
    cursor: pointer;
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
.t_green
{
    color: green;
}
.on_time
{
    color: green;
    border-color: green !important;
}
.late,.Late
{
    color: #db5555;
    border-color: #db5555 !important;
}
.fcrse_content {
    padding: 10px 21px;
    float: left;
    width: 100%;
    position: relative;
    background: white;
    border: 1px solid #e2e0e0;
    border-radius: 3px;
}
.fcrse_1
{
    border: none;
    background:none;
    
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
                <p class="ml-2"><a href="<?=base_url(); ?>home/my_activity">My Activity </a><span class="uil uil-angle-right-b"></span> <span>Offline Exam Result</span></p>
                
                
            </div>
               <?php
                
                
                $uid=$_SESSION['userId'];
                $cid=$_SESSION['class'];
                $batch_ids=$this->db->query("select batch_id from batches_students where  user_id ='$uid' ORDER BY id DESC")->result_array();
                //print_r($batch_ids);
                $str = '';
                foreach($batch_ids as $key=>$item) {
                    $str .= $item['batch_id'].',';
                }
                
                $bids=rtrim($str, ',');
                if(count($batch_ids)==0)
                {
                    $bids=0;
                }
               ?>
            <form action="<?= current_url(); ?>">
                <div class="form-group row">
                    <div class="col-md-4 col-12">
                        <label><b>Select Batch</b></label>
                        <select class="form-control" required name="batch" id="batch">
                            <?php 
                                
                                
                                $getBatches = $this->db->query("select * from batches where course_id='$cid' and  id IN ($bids) and status=1")->result_array();
                                if(count($getBatches) > 0)
                                {
                            ?>
                            <option value="">Select Batch</option>
                            <?php 
                                foreach($getBatches as $k=>$v)
                                {
                            ?>
                            <option value="<?= $v['id']; ?>" <?= (isset($_GET['batch']) ? ($_GET['batch'] == $v['id'] ? 'selected' : '') : '') ?>><?= $v['name']; ?></option>
                            <?php } }else{ ?>
                            <option value="">No Batches Available</option>
                            <?php } ?>
                        </select>
                    </div>
                    <div class="col-md-4 col-12 text-center1 mt-4">
                        <button class="btn btn-primary btn_load">OK</button>
                    </div>
                </div>
                <div class="form-group d-none">
                    <div class="col-md-4 col-12 text-center">
                        <button class="btn btn-primary">OK</button>
                    </div>
                </div>
            </form>
            <?php 
                if(isset($_GET['batch']))
                {
                    foreach($Ass_info as $kl=>$row)
                    {
                        $cid=$row['course_id'];
                        $bid=$row['batch_id'];
                        $exam_id=$row['exam_ass_id'];
                        $exam_info=$this->db->query("select * from offline_exams  where course_id='$cid' and batch_id ='$bid' and id ='$exam_id' ORDER BY id DESC")->result_array();
                    
                        ?>
                            
                            <div class="fcrse_1 mb-20 col-md-4 ">
                                
                                <div class="fcrse_content">
                                    <div class="vdtodt">
                                        <b class="vdt14">Result Date <?=date('d-m-Y',strtotime($row['created_at']))?></b>
                                        <!--<span class="vdt14">15 days ago</span>-->
                                    </div>
                                    <b class="crse14s text-dark">Exam Name : <?=$exam_info[0]['name']??'n/a'?>     </b>
                                    <b>Score : <?=$row['score']??'00'?>/<?=$exam_info[0]['total_mark']??'00'?></b><br><hr>
                                    <b>Question File : &nbsp;</b> <a href="<?=base_url().$exam_info[0]['question_file']?>" class="btn-sm btn-warning" target="blank"> Preview File</a><br><br>
                                    <b>Answer File : &nbsp;&nbsp;&nbsp;</b> <a href="<?=base_url().$exam_info[0]['answer_file']?>" class="btn-sm btn-primary" target="blank"> Preview File</a><br><br>
                                    <b>Result File : &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</b> 
                                    <?php
                                        if($row['result_file']!='')
                                        {
                                            ?>
                                                <a href="<?=base_url().$row['result_file']?>" class="btn-sm btn-success" target="blank"> Preview File</a>
                                            <?php
                                        }
                                        else
                                        {
                                            ?>
                                                <a href="javascript:void(0)" class="btn-sm btn-success" onclick="alert('Result File Not Uploaded Only Marks Uploaded ! ')"> Preview File</a>
                                            <?php
                                        }
                                    ?>
                                    
                
                                    <div class="auth1lnkprce">
                                        <p class="cr1fot">By <a href="javascript:void(0)">Admin</a></p>
                                                                        
                                    </div>
                                </div>
                            </div>
                        
                        <?php 
                    } 
                    
                    if(count($Ass_info)==0)
                    {
                        ?>
                            <h2 class="text-center">No Result Available this Batch !</h2>
                        <?php
                    }
                    
                }
            ?>
            
            
            
            
        </div>
    </div>
</div>
   