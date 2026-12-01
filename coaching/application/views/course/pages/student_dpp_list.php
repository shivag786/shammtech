<style>
    .color-btn{
        position: relative;
        color: #fff ! important;
        font-size: 16px;
        line-height: 26px;
        font-weight: 600;
        padding: 12px 35px;
        border-radius: 3px;
        background-color: #403ab4;
        cursor:pointer;
        box-shadow:0 11px 21.25px 3.75px rgba(194,191,255,.65)
    }
    
    .activeScholarship{
        border:5px solid #28a745!important;
    }
    
    .inactiveScholarship{
        border:5px solid red!important;
    }
    
    .p1
    {
        font-size: 17px;
    font-weight: 700;
    }
    .img1 
    {
        position: relative;
        top: 32%;
        font-size: 1.6rem;
        text-align: center;
    }
    .img1c 
    {
        position: relative;
        top: 32%;
        font-size: 1.6rem;
        text-align: center;
        color: white;
        z-index: 1;
    }
    .course-overlay1c 
    {
        position: absolute;
        top: 0;
        padding: 10px;
        left: 0;
        right: 0;
        bottom: 0;
        background-image: linear-gradient(#1927d487, rgb(198 18 18 / 94%) 90%);
    }
    .p 
    {
        color:black !important;
        
    }
    .d-none
    {
        display:none !important;
    }
    .tbl1 td, .tbl1 th 
    {
        vertical-align: top;
        border-top: 1px solid #dee2e6;
        font-size: 13px;
        padding: 3px;
    }
    .lbl2
    {
        font-size:20px;
    }
    .status_2
    {
        color:red;
    }
    .status_1
    {
        color:green;
    }
    a.btn-sm:hover,a.btn:hover
    {
        color:white !important;
    }
    
</style>

    
<div class="wrapper">
    <div class="sa4d25" style="min-height: 472px;">
        <div class="container-fluid">
            
            <div class="row mb-3 p-1 rounded">
                <p class="mr-3 p1 lbl1">DPP Test List</p>
                
            </div>
            <div class="row p-3 card mb-0 rounded">          
                <div class="col-sm-12 col-lg-12 card-header bg-white">
                    <div class="row">
                        <div class="col-lg-8 col-5">
                            <h2 class="text-danger card-title text-center1 lbl2">DPP Test List</h2>  
                        </div>
                        <div class="col-lg-4 col-7">
                            
                            
                            <?php
                            if(isset($_GET['view']))
                            {
                                ?>
                                    <a class="btn btn-danger float-right btn_load ml-2 text-white " href="<?=base_url()?>home/student_dpp_list">Back</a>
                                <?php
                            }
                            else
                            {
                                {
                                    ?>
                                        <a class="btn btn-danger float-right btn_load ml-2 text-white " href="<?=base_url()?>home/my_activity">Back</a>
                                    <?php
                                }
                            }
                            ?>
                            <a class="btn btn-success float-right btn_load text-white" href="<?=base_url()?>home/student_dpp">Create DPP Test</a>
                        </div>
                    </div>
                </div>
                <input type="hidden" id="selectedId" value="0">
                <div class="col-sm-12 card-body bg-white dpp_list">
                    <div class="row">
                        <?php
                            foreach ($dpp_list as $key => $sch1) 
                            {
                                $dpp_name=$sch1['dpp_name'];
                                $sch2=$this->db->query("select * from student_dpp_ques where user_id='$uid' and dpp_name='$dpp_name'")->result_array();
                                $sch=$sch2[0];
                                
                                $exam_chk=$this->db->query("select * from student_dpp_ques_ans_user where status =1 and dpp_name_id='$dpp_name' and user_id='$uid' order By id DESC")->result_array();
                                ?>
                                       
                                     <div class="col-lg-4 col-md-4">
                                        <div class="fcrse_1 mt-30 shadow">
                                            <a href="javascript:void(0)" class="fcrse_img" style="margin-bottom: 11px;">
                                                
                                                <div class="img12" style="height:150px;"><p class="img1c"><?=ucwords($sch['dpp_name'])?></p></div>
                                                <div class="course-overlay1c">
                                                        
                                                    
                                                    <div class="crse_timer">
                                                        <?=date('d-m-Y',strtotime($sch['exam_date']))?>
                                                    </div>
                                                </div>
                                            </a>
                                            <br><br>
                                            <a href="javascript:void(0)" class="crse14s ">
                                                <p class="p"><span>Name</span>  :   <span><?=ucwords($sch['dpp_name'])?></span></p>
                                                <p class="p"><span>Exam Date </span>   :  <span><?=date('d-m-Y',strtotime($sch['exam_date']))?></span></p>
                                                <p class="p"><span>DPP Create Date</span>   :  <span><?=date('d-m-Y',strtotime($sch['created_at']))?></span></p>
                                                <p class="p"><span>Exam Duration</span>   :  <span><?=ucwords($sch['exam_duration'])?> Min</span></p>
                                                <p class="p"><span>DPP Status</span>   :  <span class="status_<?=$sch['status']?>"><?=($sch['status']==1 ? 'Created' : 'Processing...')?> </span></p>
                                            </a>
                                            
                                            <a href="<?=current_url()?>?view=<?=strtolower($sch['dpp_name'])?>" target="_blank" rel="noopener noreferrer" class="btn-sm btn-primary ">
                                                  View Details <i class="fa fa-eye"></i>
                                            </a>
                                            <?php
                                                if(count($exam_chk)>0)
                                                {
                                                    ?>
                                                        <a href="<?=base_url()?>scholarship/dpp_answer_key/<?=strtolower($sch['dpp_name'])?>" target="_blank" rel="noopener noreferrer" class="btn-sm btn-success m-2 ">
                                                             Answer Key <i class="fa fa-eye"></i>
                                                        </a>
                                                        <a href="<?=current_url()?>?delete=<?=strtolower($sch['dpp_name'])?>&edate=<?=$sch['exam_date']?>" rel="noopener noreferrer" class="btn-sm btn-danger m-2 ">
                                                             Remove <i class="fa fa-trash"></i>
                                                        </a>
                                                    <?php
                                                }
                                                else
                                                {
                                                    if($sch['status'] !=1)
                                                    {
                                                        ?>
                                                            <a href="<?=current_url()?>?final=<?=strtolower($sch['dpp_name'])?>&edate=<?=$sch['exam_date']?>" rel="noopener noreferrer" class="btn-sm btn-success m-2 ">
                                                                 Mark as Final Submit <i class="fa fa-external-link"></i>
                                                            </a>
                                                        <?php
                                                    }
                                                    else
                                                    {
                                                        ?>
                                                            <a href="<?=base_url()?>scholarship/dpp_test/<?=strtolower($sch['dpp_name'])?>" target="_blank" rel="noopener noreferrer" class="btn-sm btn-success m-2 ">
                                                                  Start Test <i class="fa fa-external-link"></i>
                                                            </a>
                                                        <?php
                                                    }
                                                    ?>
                                                        <a href="<?=current_url()?>?delete=<?=strtolower($sch['dpp_name'])?>&edate=<?=$sch['exam_date']?>" rel="noopener noreferrer" class="btn-sm btn-danger m-2 ">
                                                             Remove <i class="fa fa-trash"></i>
                                                        </a>
                                                    <?php
                                                }
                                            ?>
                                            
                                            
                                        </div>
                                    </div>
                                <?php
                            }
                            if(count($dpp_list)==0)
                            {
                                ?>
                                    <div class="col-12">
                                        <h4>No DPP Test Found .</h4>
                                    </div>
                                <?php
                            }
                        ?>
                    </div>
                </div>
                
                <div class="col-sm-12 card-body bg-white dpp_view">
                    <div class="row">
                        <?php
                            $dpp_name=$_GET['view']??00;
                            $dpp_list_view= $this->db->query("select * from student_dpp_ques where user_id='$uid' and dpp_name='$dpp_name'  GROUP BY `chapter_id` order by created_at DESC")->result_array();
                            foreach ($dpp_list_view as $key => $sch1) 
                            {
                                $dpp_name=$sch1['dpp_name'];
                                
                                $sch=$sch1;
                                $sid=$sch['subject_id']; $chapid=$sch['chapter_id'];
                                
                                
                                $sub= $this->db->query("select * from books where Id= '$sid' ")->result_array();
                                $chap= $this->db->query("select * from lessons where Id= '$chapid' ")->result_array();
                                
                                $exam_chk1=$this->db->query("select * from student_dpp_ques_ans_user where status =1 and dpp_name_id='$dpp_name' and user_id='$uid' order By id DESC")->result_array();
                                ?>
                                       
                                     <div class="col-lg-4 col-md-4">
                                        <div class="fcrse_1 mt-30 shadow">
                                            <a href="javascript:void(0)" class="fcrse_img" style="margin-bottom: 11px;">
                                                
                                                <div class="img12" style="height:115px;"><p class="img1"><?=ucwords($sch['dpp_name'])?></p></div>
                                                <div class="course-overlay">
                                                        
                                                    
                                                    <div class="crse_timer">
                                                        <?=date('d-m-Y',strtotime($sch['exam_date']))?>
                                                    </div>
                                                </div>
                                            </a>
                                            <br><br>
                                            <a href="javascript:void(0)" class="crse14s ">
                                                <p class="p"><span>Subject Name</span>  :   <span><?=ucwords($sub[0]['bookName']??'na')?></span></p>
                                                <p class="p" style="font-size: 12px;"><span>Chapter Name</span>  :   <span><?=ucwords($chap[0]['lessonName']??'na')?></span></p>
                                                <table class="table tbl1">
                                                  <thead>
                                                        <th>Type</th>
                                                        <th>Options</th>
                                                        <th>Text</th> 
                                                    </thead>
                                                <tbody>
                                                <?php
                                                    $getV_type1= $this->db->query("select * from dtp_varient_type where status=1  ")->result_array();
                                                    foreach($getV_type1 as $k=>$vt)
                                                    {
                                                        $vid=$vt['id'];
                                                        $dpp_id=$sch['id'];
                                                        $dpp_q_count=$this->db->query("select * from student_dpp_ques where subject_id='$sid' and chapter_id='$chapid' and user_id='$uid' and dpp_name='$dpp_name' and varient_type_id='$vid' ")->result_array();
                                                        
                                                        ?>
                                                            
                                                            <tr>
                                                                <td><?=$vt['name']??'na' ?></td>
                                                                <td><?=$dpp_q_count[0]['options_no_of_ques']?> </td>
                                                                <td><?=$dpp_q_count[0]['text_no_of_ques']?></td>
                                                            </tr>
                                                        <?php
                                                    }
                                                ?>
                                                </tbody>
                                                </table>
                                                
                                            </a>
                                            <?php 
                                                if(count($exam_chk1)==0)
                                                {
                                                    ?>
                                                        <a href="<?=current_url()?>?sid=<?=$sid?>&chapid=<?=$chapid?>&delete=<?=strtolower($sch1['dpp_name'])?>&edate=<?=$sch1['exam_date']?>" rel="noopener noreferrer" class="btn-sm btn-danger m-2 ">
                                                             Remove <i class="fa fa-trash"></i>
                                                        </a>
                                                        
                                                    <?php
                                                }
                                            ?>
                                        </div>
                                    </div>
                                <?php
                            }
                        ?>
                    </div>
                </div>
            </div>

        </div>  
    </div>
</div>
<script src="//cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<?php
    if(isset($_GET['view']))
    {
        ?>
            <script>
            $('.dpp_list').addClass("d-none");
            $('.dpp_view').removeClass("d-none");
           $('.lbl1').html('DPP View Details');
           $('.lbl2').html("<?=ucwords($_GET['view'])?>");
            </script>
        <?php
    }
    else
    {
         ?>
         <script>
             $('.dpp_list').removeClass("d-none");
            $('.dpp_view').addClass("d-none");
            $('.lbl1').html('DPP Test List');
           $('.lbl2').html('DPP Test List');
            
            </script>
        <?php
        
    }
?>