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
                <p class="ml-2"><a href="<?=base_url(); ?>home/my_activity">My Activity </a><span class="uil uil-angle-right-b"></span> <span>Attendance</span></p>
                
                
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
                    <div class="col-md-4 col-12 text-center1 ">
                        <label><b>From Date</b></label>
                        <input type="date" value="<?=$_GET['fromdate1']??date('Y-m-d')?>" name="fromdate1" class="form-control" >
                    </div>
                    <div class="col-md-4 col-12 text-center1">
                        <label><b>To Date </b></label>
                        <input type="date" value="<?=$_GET['todate1']??date('Y-m-d')?>" name="todate1" class="form-control" max=<?=date('Y-m-d')?>>
                    </div>
                    <div class="col-md-12 col-12 text-center mt-4">
                        <button class="btn btn-primary btn_load" style="    padding: 6px 30px;">Okay</button>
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
                    ?>
                        <div class="row">
                            <table class="table table-bordered">
                              <thead class="thead-dark">
                                <tr>
                                  <th scope="col">S.No.</th>
                                  <th scope="col">Date</th>
                                  <th scope="col">Day</th> 
                                  <th scope="col">Attendance Status</th> 
                                  <th scope="col">Remark</th>   
                                    
                                </tr> 
                              </thead>
                              <tbody>
                                  <?php
                                    
                                    $one_m=date("Y-m-d", strtotime("+1 month", strtotime(date('Y-m-d'))));
                                     $to=$_GET['fromdate1']??date('Y-m-d');
                                     $one_m=$_GET['todate1']??$one_m;
                                     $one_m=date("Y-m-d", strtotime("+1 day", strtotime($one_m)));
                                     $start_date = date_create($to);
                                        $end_date = date_create($one_m);
                                    
                                    $interval = new DateInterval('P1D');
                                    
                                    
                                    $date_range = new DatePeriod($start_date, $interval, $end_date);
                                     
                                    
                                    foreach ($date_range as $k=>$date) 
                                    {
                                        $d1=$date->format('Y-m-d');
                                        $Ass_info =$this->db->query("select * from student_attendance where course_id='$cid' and user_id ='$uid' and p_date='$d1' and batch_id IN (".$_GET['batch'].") ORDER BY id DESC")->result_array();   
                                        
                                        ?>
                                            <tr>
                                              <th scope="row"><?=++$k?></th>
                                                 <td><?=$date->format('d-m-Y')?></td>
                                              
                                                <td><?=$date->format('l')?></td>
                                              <td>
                                                  <?php
                                                  
                                                    if(count($Ass_info) > 0)
                                                    {
                                                        if($Ass_info[0]['status']==1)
                                                        {
                                                            ?>
                                                               
                                                               <button class="s_type t_checked">Present</button>
                                                            <?php
                                                        }
                                                        else
                                                        {
                                                             ?>
                                                               <button class="s_type t_unchecked">Absent</button>
                                                            <?php   
                                                        }  
                                                    }
                                                    else
                                                    {
                                                        ?>
                                                           --------
                                                        <?php   
                                                    }
                                                ?>
                                              </td>
                                              <td><?=$Ass_info[0]['remark']??'----'?></td>
                                            </tr>
                                        <?php
                                    }
                                    
                                    
                                  ?>
                              </tbody>
                            </table>
                        </div>
                    <?php
                    
                }
            ?>
            
            
            
            
        </div>
    </div>
</div>
   