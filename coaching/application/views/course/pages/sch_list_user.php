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
        left: 5%;
        font-size: 2rem;
    }
    .p 
    {
        color:black !important;
        
    }
    .d-none
    {
        display:none !important;
    }
    
</style>
<?php 
    if(count($sch_test_list) > 0)
    {
?>
<div class="wrapper">
    <div class="sa4d25" style="min-height: 472px;">
        <div class="container-fluid">
            
            <div class="row mb-3 p-1 rounded">
                <p class="mr-3 p1">Applied Total Scholarship Test Form (<?=count($sch_test_list)?>)</p>
                
            </div>
            <div class="row mb-3 p-1 bg-danger rounded">          
            
            </div>
            <div class="row">
                <div class="col-12 d-none">
                    <div class="value_props">
                        <table class="table table-bordered datatable">
                            <thead>
                                <tr>
                                    <th scope="col">S.No</th>
                                    <th scope="col">Name</th>
                                    <th scope="col">Roll No</th>
                                    <th scope="col">Exam Name</th>
                                    <th scope="col">Exam Date & Time</th>
                                    <th scope="col">Exam Apply Date</th>
                                    <th scope="col">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                    foreach ($sch_test_list as $key => $sch) 
                                    {
                                        $schid=$sch['scholar_id'];$uid=$sch['user_id'];$roll_no=$sch['roll_no'];
                                        $sch_del = $this->db->query("select * from scholarship_tests where scholar_id='$schid'")->result_array();
                                        $sch_res = $this->db->query("select * from sch_test_ques_ans_user where scholar_id='$schid' and user_id='$uid' and roll_no='$roll_no'")->result_array();
                                        ?>
                                            <tr>
                                                <td><?=++$key?></td>
                                                <td><?=$sch['name']?></td>
                                                <td><?=$roll_no?></td>
                                                <td><?=$sch_del[0]['name']?></td>
                                                <td><?=date('d-m-Y h:i A',strtotime($sch_del[0]['exam_date_time']))?></td>
                                                <td><?=date('d-m-Y h:i A',strtotime($sch['created_at']))?></td>
                                                <?php 
                                                    if(count($sch_res)>0)
                                                    {
                                                ?>
                                                <td><a href="<?=base_url()?>scholarship/exam_review/<?=$schid?>" target="_blank" rel="noopener noreferrer" class="btn-sm btn-primary">
                                                    <?=(count($sch_res)>0) ? 'View Result' : 'Exam Link'?> <i class="fa fa-eye"></i>
                                                    </a>
                                                </td>
                                                <?php }else{ ?>
                                                <td><a href="<?=base_url()?>scholarship/online_exam_user/<?=$schid?>/<?=$roll_no?>?ins_read=raedable" target="_blank" rel="noopener noreferrer" class="btn-sm btn-primary">
                                                    <?=(count($sch_res)>0) ? 'View Result' : 'Exam Link'?> <i class="fa fa-eye"></i>
                                                    </a>
                                                </td>
                                                <?php } ?>
                                            </tr>
                                        <?php
                                    }
                                ?>
                                
                            </tbody>
                        </table>
                    </div>
                </div>
                <?php
                    foreach ($sch_test_list as $key => $sch) 
                    {
                        $schid=$sch['scholar_id'];$uid=$sch['user_id'];$roll_no=$sch['roll_no'];
                        $sch_del = $this->db->query("select * from scholarship_tests where scholar_id='$schid'")->result_array();
                        $sch_res = $this->db->query("select * from sch_test_ques_ans_user where scholar_id='$schid' and user_id='$uid' and roll_no='$roll_no'")->result_array();
                        ?>
                       
                            <div class="col-lg-4 col-md-4">
                                <div class="fcrse_1 mt-30 shadow">
                                    <a href="javascript:void(0)" class="fcrse_img" style="margin-bottom: 11px;">
                                        
                                        <div class="img12" style="height:200px;"><p class="img1"><?=ucwords($sch_del[0]['name'])?></p></div>
                                        <div class="course-overlay">
                                                
                                            
                                            <div class="crse_timer">
                                                <?=date('d-m-Y h:i A',strtotime($sch_del[0]['exam_date_time']))?>
                                            </div>
                                        </div>
                                    </a>
                                    <br><br>
                                    <a href="javascript:void(0)" class="crse14s ">
                                        <p class="p"><span>Name</span>  :   <span><?=ucwords($sch['name'])?></span></p>
                                        <p class="p"><span>Roll No</span>  :   <span><?=$roll_no?></span></p>
                                        <p class="p"><span>Exam Date & Time</span>   :  <span><?=date('d-m-Y h:i A',strtotime($sch_del[0]['exam_date_time']))?></span></p>
                                        <p class="p"><span>Exam Apply Date</span>   :  <span><?=date('d-m-Y h:i A',strtotime($sch_del[0]['created_at']))?></span></p>
                                        <p class="p"><span>Exam Name</span>   :  <span><?=ucwords($sch_del[0]['name'])?></span></p>
                                    </a>
                                    <?php 
                                        if(count($sch_res)>0)
                                        {
                                    ?>
                                    <a href="<?=base_url()?>scholarship/exam_review/<?=$schid?>" target="_blank" rel="noopener noreferrer" class="btn-sm btn-primary">
                                        <?=(count($sch_res)>0) ? 'View Result' : 'Exam Link'?> <i class="fa fa-eye"></i>
                                    </a>
                                    <?php }else{ ?>
                                    <a href="<?=base_url()?>scholarship/online_exam_user/<?=$schid?>/<?=$roll_no?>?ins_read=raedable" target="_blank" rel="noopener noreferrer" class="btn-sm btn-primary">
                                        <?=(count($sch_res)>0) ? 'View Result' : 'Exam Link'?> <i class="fa fa-eye"></i>
                                    </a>
                                    <?php } ?>
                                </div>
                            </div>
                        <?php
                    }
                ?>
            </div>

    </div>  
                
            
</div>
<?php }else{ ?>
<div class="wrapper">
    <div class="sa4d25" style="min-height: 472px;">
        <div class="container-fluid">
            
            <div class="row mb-3 p-1 rounded">
                <p class="mr-3 p1">Applied Total Scholarship Test Form</p>
                
            </div>
            <div class="row p-3 card mb-0 rounded">          
                <div class="col-sm-12 col-lg-12 card-header bg-white">
                    <div class="row">
                        <div class="col-lg-9">
                            <h2 class="text-danger card-title text-center">Note: <b class="text-dark">You can apply for only one scholarship.</b></h2>  
                        </div>
                    </div>
                </div>
                <input type="hidden" id="selectedId" value="0">
                <div class="col-sm-12 card-body bg-white">
                    <div class="row">
                        <?php
                            foreach ($sch_test_all_list as $key => $sch) 
                            {
                                $schid=$sch['scholar_id'];
                                $sch_del = $this->db->query("select * from scholarship_tests where scholar_id='$schid'")->result_array();
                        ?>
                               
                        <div class="col-lg-4 col-md-4" onclick="markAsActive(this,<?= $sch['id']; ?>)">
                            <div class="fcrse_1 mt-30 border border-success shadow <?php if($key == 0){ ?> activeScholarship <?php }else{ ?> inactiveScholarship <?php } ?>">
                                <a href="javascript:void(0)" class="fcrse_img" style="margin-bottom: 11px;">
                                    <div class="img11" style="height:200px;"><span class="img1" style="font-size:30px;"><?=ucwords($sch_del[0]['name'])?></span></div>
                                    <div class="course-overlay">
                                            
                                        
                                        <div class="crse_timer">
                                            <?=date('d-m-Y h:i A',strtotime($sch_del[0]['exam_date_time']))?>
                                        </div>
                                    </div>
                                </a>
                                <br><br>
                                <a href="javascript:void(0)" class="crse14s ">
                                    <p class="p"><span>Name</span>  :   <span><?=ucwords($sch['name'])?></span></p>
                                    <p class="p"><span>Exam Date & Time</span>   :  <span><?=date('d-m-Y h:i A',strtotime($sch_del[0]['exam_date_time']))?></span></p>
                                    <p class="p"><span>Exam Apply Date</span>   :  <span><?=date('d-m-Y h:i A',strtotime($sch_del[0]['created_at']))?></span></p>
                                    <p class="p"><span>Exam Name</span>   :  <span><?=ucwords($sch_del[0]['name'])?></span></p>
                                </a>
                                <div id="<?= $sch['id']; ?>" class="col-lg-12 mt-4 mb-3 text-center applydiv <?php if($key == 0){ ?> <?php }else{ ?> d-none <?php } ?>">
                                    <a onclick="apply('<?= $sch['name']; ?>',<?= $sch['id']; ?>)" class="color-btn w-100">Apply</a>
                                </div>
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
<?php } ?>
<script src="//cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    function markAsActive(ele,Id)
    {
        $('.applydiv').addClass('d-none');
        $('#'+Id).removeClass('d-none');
        $('.fcrse_1').removeClass('activeScholarship');
        $('.fcrse_1').removeClass('inactiveScholarship');
        $('.fcrse_1').addClass('inactiveScholarship');
        $(ele).children().first().addClass('activeScholarship');
        $(ele).children().first().removeClass('inactiveScholarship');
    }
    
    function apply(name,id)
    {
        Swal.fire({
            icon:"info",
            html:"<div class='form-group'><h5>Do you wish to apply for "+name+"?</h5></div>",
            confirmButton:true,
            confirmButtonText:"Yes",
            cancelButtonText:"No",
            showCancelButton:true
        }).then((result) => {
            if(result.isConfirmed)
            {
                location.href="<?= base_url(); ?>apply-scholarship?step=2&Id="+id;
            }
        });
    }
</script>