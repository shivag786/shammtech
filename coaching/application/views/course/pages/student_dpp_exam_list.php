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
        font-size: 1.7rem;
        text-align: center;
    }
    .p 
    {
        color:black !important;
        
    }
    .d-none
    {
        display:none !important;
    }
    .myDialog {
        
        position: fixed;
        left: 43%;
        border: 1px solid;
        padding: 10px;
        border-radius: 3px;
        background: #f4f4f4;
        width: 500px;
        z-index:1;
    }
    .myDialog li {
    padding: 1px 30px;
    font-weight: 500;
}
.a1:hover {
    color: white !important;
    text-decoration: none;
}
</style>

    
<div class="wrapper">
    <div class="sa4d25" style="min-height: 472px;">
        <div class="container-fluid">
            
            <div class="row mb-3 p-1 rounded">
                <p class="mr-3 p1">DPP Exam List</p>
                
            </div>
            <div class="row p-3 card mb-0 rounded">          
                <div class="col-sm-12 col-lg-12 card-header bg-white">
                    <div class="row">
                        <div class="col-lg-8 col-6">
                            <h2 class="text-danger card-title text-center1">DPP Exam List</h2>  
                        </div>
                        <div class="col-lg-4 col-6">
                            
                            <a class="btn btn-danger float-right btn_load ml-2 text-white" href="<?=base_url()?>home/my_activity">Back</a>
                            <a class="btn btn-success float-right btn_load text-white" href="<?=base_url()?>home/student_dpp">Create DPP Test</a>
                        </div>
                    </div>
                </div>
                <input type="hidden" id="selectedId" value="0">
                <div class="col-sm-12 card-body bg-white">
                    <div class="row">
                        <?php
                            foreach ($dpp_list as $key => $sch1) 
                            {
                                $dtp_id=$sch1['dtp_id'];
                               $roll_no= $this->db->query("select *  from dpp_exam_apply where user_id='$uid' and dtp_id='$dtp_id' order by created_at DESC")->result_array();
                                ?>
                                       
                                     <div class="col-lg-4 col-md-4">
                                        <div class="fcrse_1 mt-30 shadow">
                                            <a href="javascript:void(0)" class="fcrse_img" style="margin-bottom: 11px;">
                                                
                                                <div class="img12" style="height:150px;"><p class="img1"><?=ucwords($sch1['name'])?></p></div>
                                                <div class="course-overlay">
                                                        
                                                    
                                                    <div class="crse_timer">
                                                        <?=date('d-m-Y h:i A',strtotime($sch1['exam_date_time']))?>
                                                    </div>
                                                </div>
                                            </a>
                                            <br><br>
                                            <a href="javascript:void(0)" class="crse14s">
                                                <p class="p"><span>Name</span>  :   <span><?=ucwords($sch1['name'])?></span></p>
                                                <p class="p"><span>Roll No</span>  :   <span><?=$roll_no[0]['roll_no']??'---'?></span></p>
                                                <p class="p"><span>Exam Date & Time</span>   :  <span><?=date('d-m-Y h:i A',strtotime($sch1['exam_date_time']))?></span></p>
                                                <p class="p"><span>Exam Apply Date</span>   :  <span><?=date('d-m-Y h:i A',strtotime($sch1['created_at']))?></span></p>
                                                <p class="p"><span>Exam Name</span>   :  <span><?=ucwords($sch1['name'])?></span></p>
                                                <p class="p"><span>General Instruction</span>   :  <span><i class="fa fa-info-circle text-danger" title="General Instruction" data-dialog-id="myDialog_<?=$dtp_id?>"></i></span></p>
                                            </a>
                                            <a href="<?=base_url()?>/scholarship/dpp_exam_test/<?=$dtp_id?>/<?=$roll_no[0]['roll_no']??'---'?>" target="_blank" rel="noopener noreferrer" class="btn-sm btn-success  a1">
                                                  Start Test <i class="fa fa-external-link"></i>
                                            </a>
                                        </div>
                                    </div>
                                    <div  title="<?=ucwords($sch1['name'])?>" class="myDialog myDialog_<?=$dtp_id?> d-none">
                                        <div class="d_content">
                                            <h3>General Instruction For Exam - <?=ucwords($sch1['name'])?> </h3>
                                            <p>
                                                
                                                <?php
                                                    $sect=explode(',',$sch1['section']);
                                                    $compl=explode(',',$sch1['mandate_ques']);
                                                    $optnl=explode(',',$sch1['non_mandate_ques']);
                                                ?>
                                                <li>This Exam Have <?=count($sect) ?> Section.</li>
                                                <?php
                                                    foreach($sect as $k1=>$st)
                                                    {
                                                        ?>
                                                            <li>Section <?=$st?> Have <?=($compl[$k1]+$optnl[$k1]) ?> Question .  </li>
                                                            <li><?=$compl[$k1]?> Question is compulsory <span class="sp_<?=$optnl[$k1]?>">and <?=$optnl[$k1]?> Question is optional .</span></li>
                                                        <?php
                                                    }
                                                ?>
                                            </p>
                                        </div>
                                        <button class="closeDialog1 btn btn-danger " type="button">Close</button>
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
<script>
    $(document).ready(function() {
        // Initialize the dialog
        $(".myDialog").addClass('d-none');

        // Open the dialog when the button is clicked
        $(".fa-info-circle").click(function() {
            $(".myDialog").addClass('d-none');
            var id=$(this).attr('data-dialog-id');
            $("."+id).removeClass('d-none');
            
            $(".sp_0").html(' .');
            var old_html=$(".d_content","."+id ).html();
            $(".d_content","."+id ).html('Please Wait...');
            
            setTimeout(function() {
                $(".d_content","."+id ).html(old_html);
            }, 500);

        });

        // Close the dialog when the close button is clicked
        $(".closeDialog1").click(function() {
            //alert();
            $(".myDialog").addClass('d-none');
        });
    });
</script>
