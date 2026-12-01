<style>
marquee a:visited {
  color: yellow;
}
a:hover {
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
@media screen and (max-width: 768px) {
  .fcrse_2 img
    {
        width:200px;
    }
    button.s_type 
    {
        border: 1px solid #db5555;
        font-weight: 600;
        padding: 6px;
        border-radius: 10px;
        font-size:10px;
    }
    .btn-info
    {
     font-size:10px;   
    }

}
</style>
<div class="wrapper">
    <div class="sa4d25">
        <div class="container-fluid">
            
            <div class="row mb-3 p-1 rounded rh1">
                <p class="ml-2"><a href="<?=base_url(); ?>home/my_activity">My Activity </a><span class="uil uil-angle-right-b"></span> <span>Live Class</span></p>
                
                
            </div>
               <?php
                
                $uid=$_SESSION['userId'];
                $cid=$_SESSION['class'];
                $batch_ids=$this->db->query("select batch_id from batches_students where  user_id ='$uid' ORDER BY id DESC")->result_array();
                $logo=$this->db->query("select* from about_us")->result_array();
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
                </div>
                <div class="form-group">
                    <div class="col-md-4 col-12 text-center">
                        <button class="btn btn-primary btn_load ">OK</button>
                    </div>
                </div>
            </form>
            <?php 
                if(isset($_GET['batch']))
                {
            ?>
            <div class="row ">
                <div class="col-12 table-responsive">
                    <table class="table table-bordered">
                  <thead class="thead-dark">
                    <tr>
                      <th scope="col">S.No.</th>
                      <th scope="col">Classes Name</th>
                      <th scope="col">Duration</th>
                      <th scope="col"> Date & Time</th>
                      <th scope="col">Action</th>
                    </tr>
                  </thead>
                  <tbody>
                      <?php
                        foreach($Ass_info as $k=>$ass)
                        {
                            $cls_info=$this->db->query("select * from class where  Id ='$cid' ORDER BY id DESC")->result_array();
                            
                            ?>
                                <tr>
                                  <th scope="row"><?=++$k?></th>
                                  <td><?=$cls_info[0]['className'].' Class - '.$ass['id']??'N/A'?></td>
                                  <td><?=$ass['duration']??'0'?> Min</td>
                                  <td><?=date('d-m-Y h:i A',strtotime($ass['meet_date_time']))?></td>
                                  
                                  <td>
                                      <button title="Join Now" class="btn btn-info join_now btn_load "
                                        onclick="location.assign('<?=$logo[0]['meetdomain']?>/join/<?=$ass['meet_id']?>?user_id=<?=$uid?>')">
                                          Join Now</button>
                                  </td>
                                </tr>
                            <?php
                        }
                      ?>
                  </tbody>
                </table>
                </div>
            </div>
            <?php } ?>
        </div>
    </div>
</div>
   