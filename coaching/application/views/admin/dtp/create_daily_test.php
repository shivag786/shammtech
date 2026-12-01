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
    td img 
    {
        width: 100% !important;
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
    span p {
    display: inline-block;
}
i.fa {
    cursor: pointer;
}
</style>
<?php
date_default_timezone_set("Asia/Calcutta");
$cid=$_GET['cid']??00;
?>
<div class="container-fluid">
    <div class="row">
        <div class="col-lg-12 col-sm-12 col-md-12" style="height: 40px; background: #094e84b8;display:flex;justify-content:center;align-items:center;">
            <sapn class="text-light lblheader">Create Exam Test </span>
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
        <form id="postForm1" class="w-100 form1 rt1" action="<?php echo current_url(); ?>/" method="post" enctype="multipart/form-data">
            <div class="row">
                
                <div class="card col-md-12 col-sm-12">
                    <div class="card-body">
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
                            <div class="col-sm-12 col-md-3 col-lg-3">
                                <label class="h5 mt-3"> Exam Name</label><br>
                                <input type="text" class="form-control sch_name" name="sch_name" placeholder="Ex:Neet ,SSC">
                            </div>
                            
                            <div class="col-sm-12 col-md-3 col-lg-3">
                                <?php
                                    $curr_d_time=date('Y-m-dTH:i');
                                    $curr_d_time=str_replace('IST','T',$curr_d_time);
                                ?>
                                <label class="h5 mt-3">Test Start Time</label><br>
                                <input type="datetime-local" class="form-control" value="<?=$curr_d_time?>" name="sch_st_time" placeholder="Ex:10 ,20">
                            </div>
                            <div class="col-sm-12 col-md-3 col-lg-3 d-none">
                                <label class="h5 mt-3">Assign Question Type</label><br>
                                <select name="ass_ques_type" id="ass_ques_type" class="form-control">
                                    <option value="A" >Automate</option>
                                    <option value="M" >Manual</option>
                                </select>
                            </div>
                            
                            <div class="col-sm-12 col-md-3 col-lg-3">
                                <label class="h5 mt-3">No Of Question</label><br>
                                <input type="text" class="form-control numberonly" name="sch_no_ques" placeholder="Ex:10 ,20">
                            </div>
                            <div class="col-sm-12 col-md-3 col-lg-3">
                                <label class="h5 mt-3">Timer Type</label><br>
                                <select name="timer_type" id="timer_type" class="form-control">
                                    <option value="total" >Total Time </option>
                                    <option value="question" >Question Time Wise</option>
                                </select>
                            </div>
                            <div class="col-sm-12 col-md-3 col-lg-3  test-dura">
                                <label class="h5 mt-3">Test Duration (In Minute )</label><br>
                                <input type="text" class="form-control numberonly" name="exam_duration" placeholder="Ex:120">
                            </div>
                            <div class="col-sm-12 col-md-3 col-lg-3">
                                <label class="h5 mt-3">Per Question Mark</label><br>
                                <input type="text" class="form-control numberonly" name="question_mark" placeholder="Ex:3" >
                            </div>
                            <div class="col-sm-12 col-md-3 col-lg-3">
                                <label class="h5 mt-3">Negative Mark</label><br>
                                <input type="text" class="form-control numberonly" name="negative_mark" placeholder="Ex: 2" >
                            </div>
                            <div class="col-sm-12 col-md-3 col-lg-3">
                                <label class="h5 mt-3">Section</label><br>
                                <select name="section" id="section" class="form-control">
                                    <option value="A" >1 </option>
                                    <option value="A,B" >2</option>
                                    <option value="A,B,C" >3</option>
                                </select>
                            </div>
                            <div class="col-sm-12 col-md-3 col-lg-3 sec_area sec_a">
                                <label class="h5 mt-3">Section A Compulsary Ques.</label><br>
                                <input type="text" class="form-control numberonly " name="mandate_ques[]" placeholder="Ex: 2" value="0">
                            </div>
                            <div class="col-sm-12 col-md-3 col-lg-3 sec_area sec_a">
                                <label class="h5 mt-3">Section A Optional Ques.</label><br>
                                <input type="text" class="form-control numberonly" name="non_mandate_ques[]" placeholder="Ex: 2" value="0">
                            </div>
                            <div class="col-sm-12 col-md-3 col-lg-3 sec_area sec_b">
                                <label class="h5 mt-3">Section B Compulsary Ques.</label><br>
                                <input type="text" class="form-control numberonly" name="mandate_ques[]" placeholder="Ex: 2" value="0">
                            </div>
                            <div class="col-sm-12 col-md-3 col-lg-3 sec_area sec_b">
                                <label class="h5 mt-3">Section B Optional Ques.</label><br>
                                <input type="text" class="form-control numberonly" name="non_mandate_ques[]" placeholder="Ex: 2" value="0">
                            </div>
                            <div class="col-sm-12 col-md-3 col-lg-3 sec_area sec_c">
                                <label class="h5 mt-3">Section C Compulsary Ques.</label><br>
                                <input type="text" class="form-control numberonly" name="mandate_ques[]" placeholder="Ex: 2" value="0">
                            </div>
                            <div class="col-sm-12 col-md-3 col-lg-3 sec_area sec_c">
                                <label class="h5 mt-3">Section C Optional Ques.</label><br>
                                <input type="text" class="form-control numberonly" name="non_mandate_ques[]" placeholder="Ex: 2" value="0">
                            </div>
                            <div class="col-sm-12 col-md-3 col-lg-3 v-center p-3 mt-1">
                                <br>
                                <button type="submit" class="btn btn-success align-left" name="create_btn" >Create Exam</button>
                            </div>
                        </div>
                        <hr>
                        <h5>Assign Question In Daily Practise Test</h5>
                        <hr>
                        <div class="form-group row">
                            <div class="col-sm-12 col-md-3 col-lg-3">
                                <label class="h5 mt-3">Question Type</label><br>
                                <select name="varient_type" id="varient_type" class="form-control">
                                    <option value="" >Select Type </option>
                                    <?php
                                        $vt= $this->db->query('select * from dtp_varient_type where status =1')->result_array();
                                        $vid=$_GET['vtype']??0;
                                        foreach ($vt as $key => $v) 
                                        { 
                                            
                                            ?>
                                                <option value="<?php echo $v['id']?>" <?=($vid==$v['id']) ?'selected' : 'll' ?> ><?php echo ucwords($v['name'])?></option>   
                                            <?php 
                                        }
                                    ?>
                                </select>
                            </div>
                            <div class="col-sm-12 col-md-3 col-lg-3">
                                <label class="h5 mt-3">Timer Type</label><br>
                                <select name="ass_timer_type" id="ass_timer_type" class="form-control">
                                    <option value="00" >Select Type </option>
                                    <option value="total" >Total Time </option>
                                    <option value="question" >Question Time Wise</option>
                                </select>
                            </div>
                            <div class="col-sm-12 col-md-3">
                                <label class="h5 mt-3">Daily Exam Name </label><br>
                                <select  class="container form-control ass_scholar_id" name="ass_scholar_id">
                                    <option value="">Select Exam Name</option>
                                    <?php
                                    $sch_test_name= $this->db->query('select * from dtp_tests where status =1')->result_array();
                                    
                                    foreach ($sch_test_name as $key => $ctn) 
                                    { 
                                        $sch_id=$ctn['dtp_id'];$d1=$ctn['exam_date'];
                                        $ques_ids= $this->db->query("select group_concat(question_ids) as question_ids from dtp_test_ques_assign where status =1  and dtp_id= '$sch_id' and exam_date='$d1' ")->result_array();
                                        if(count($ques_ids) <= 0)
                                        {
                                            continue;
                                        }
                                        $ques_ids=$ques_ids[0]['question_ids']??0; 
                                        
                                        $ques_ids_sec= $this->db->query("select section ,  group_concat(question_ids) as question_ids from dtp_test_ques_assign where status =1  and dtp_id= '$sch_id' and exam_date='$d1' GROUP BY section ORDER BY section ASC")->result_array();
                                        $ques_idsA=$ques_ids_sec[0]['question_ids']??0;
                                        $ques_idsB=$ques_ids_sec[1]['question_ids']??0;
                                        $ques_idsC=$ques_ids_sec[2]['question_ids']??0;
                                        if($ques_ids==0)
                                        {
                                            $ass_t_ques=0;
                                        }
                                        else
                                        {
                                            $ass_t_ques=explode("," , $ques_ids);
                                            $ass_t_ques=count($ass_t_ques);
                                        }
                                        if(count($ques_ids_sec)==0)
                                        {
                                            $ass_t_quesA=0;
                                            $ass_t_quesB=0;
                                            $ass_t_quesC=0;
                                        }
                                        else
                                        {
                                            $ass_t_quesA=explode("," , $ques_idsA);
                                            $ass_t_quesA=count($ass_t_quesA);
                                            $ass_t_quesB=explode("," , $ques_idsB);
                                            $ass_t_quesB=count($ass_t_quesB);
                                            $ass_t_quesC=explode("," , $ques_idsC);
                                            $ass_t_quesC=count($ass_t_quesC);
                                            if($ques_idsA==0)
                                            {
                                                $ass_t_quesA=0;
                                            }
                                            if($ques_idsB==0)
                                            {
                                                $ass_t_quesB=0;
                                            }
                                            if($ques_idsC==0)
                                            {
                                                $ass_t_quesC=0;
                                            }
                                            $t_M=explode("," , $ctn['mandate_ques']);
                                            $t_MN=explode("," , $ctn['non_mandate_ques']);
                                        }
                                        ?>
                                            <option value="<?php echo $ctn['dtp_id']?>" data-noques="<?=$ctn['no_ques']?>"
                                            data-noquesA="<?=($t_M[0]+$t_MN[0])?>" data-noquesB="<?=($t_M[1]+$t_MN[1])?>" data-noquesC="<?=($t_M[2]+$t_MN[2])?>"
                                            data-negmark="<?=$ctn['negative_mark']?>" 
                                            data-posmark="<?=$ctn['question_mark']?>"  class="st <?=$ctn['timer_type']?>" data-cid="<?=$ctn['course_id']?>" 
                                            data-ass-ques="<?=$ass_t_ques??0?>" data-sec="<?=str_replace(',','_',$ctn['section']??'A')?>" 
                                            data-secA="<?=$ass_t_quesA??0?>" data-secB="<?=$ass_t_quesB??0?>" data-secC="<?=$ass_t_quesC??0?>" ><?php echo ucwords($ctn['name'])?></option>   
                                        <?php 
                                    }
                                    ?>
                                </select>
                            </div>  
                            <div class="col-sm-12 col-md-3 col-lg-3">
                                <label class="h5 mt-3">Section</label><br>
                                <select name="section_dpp" id="section_dpp" class="form-control">
                                    <option value="A" >A </option>
                                    <option value="B" class="sec_A">B</option>
                                    <option value="C" class="sec_A sec_A_B">C</option>
                                </select>
                            </div>
                          
                            <div class="col-12 mt-3 test1">
                                <div id="main">
                                    <div class="container-fluid1">
                                        <div class="row">
                                            <div class="form-group col-lg-auto">
                                                <h6>Number of Question :- <b id="noQuest"></b></h6>
                                            </div>
                                            <div class="form-group col-lg-auto">
                                                <h6>Number of Question Section A :- <b id="noQuestA"></b></h6>
                                            </div>
                                            <div class="form-group col-lg-auto sec_A ">
                                                <h6>Number of Question Section B :- <b id="noQuestB"></b></h6>
                                            </div>
                                            <div class="form-group col-lg-auto sec_A sec_A_B">
                                                <h6>Number of Question Section C :- <b id="noQuestC"></b></h6>
                                            </div>
                                            <div class="form-group col-lg-auto">
                                                <h6>Per Question Mark :- <b id="noQuestMark" class="text-success"></b></h6>
                                            </div>
                                            <div class="form-group col-lg-auto">
                                                <h6>Negative Mark :- <b id="noQuestNegative" class="text-danger"></b></h6>
                                            </div>
                                            <div class="form-group col-lg-auto">
                                                <h6>Total Assign Question :- <b id="ass_ques" class="text-danger"></b></h6>
                                            </div>
                                            <div class="form-group col-lg-auto">
                                                <h6>Total Assign Question Section A :- <b id="ass_quesA" class="text-danger"></b></h6>
                                            </div>
                                            <div class="form-group col-lg-auto sec_A">
                                                <h6>Total Assign Question Section B :- <b id="ass_quesB" class="text-danger"></b></h6>
                                            </div>
                                            <div class="form-group col-lg-auto sec_A sec_A_B"> 
                                                <h6>Total Assign Question Section  C:- <b id="ass_quesC" class="text-danger"></b></h6>
                                            </div>
                                        </div>
                                        <div class="accordion" id="faq">
                                            <?php
                                                $sub_id= $this->db->query("select DISTINCT  subject_id from dtp_test_ques where status =1 and varient_type_id='$vid' and course_cat_id='$cid' ORDER BY `dtp_test_ques`.`subject_id` ASC")->result_array();
                                                
                                                // print_r($sub_id); 
                                                foreach ($sub_id as $key => $sub) 
                                                { 
                                                    $sid=$sub['subject_id'];
                                                    $sch_name= $this->db->query("select * from books where   Id ='$sid' ")->result_array();
                                                    $s='';$i_t='down';
                                                    if($key==0)
                                                    {
                                                        $s='show';
                                                        $i_t='up';
                                                    }
                                                    
                                                    $chap_count= $this->db->query("select DISTINCT chapter_id from dtp_test_ques where status =1 and subject_id='$sid'")->result_array();
                                                    if(count($chap_count)>0)
                                                    {

                                                    
                                                    ?>
                                                        
                                                        <div class="card">
                                                            <a href="#" class="btn btn-header-link" data-toggle="collapse" data-target="#faq<?=$key?>"
                                                                aria-expanded="false" aria-controls="faq<?=$key?>">
                                                                <div class="card-header" id="faqhead1">
                                                                   
                                                                    <div class="row">
                                                                        <div class="col-9 text-left"><?=$sch_name[0]['bookName']?> (<?=count($chap_count)?>)</div>
                                                                        <div class="col-2 s_all">
                                                                            <input type="checkbox" name="dsubject_id" id="snck<?=$key?>" class="subject_sel sck<?=$key?>" value="s" data-all-chk="all_chk_<?=$sid?>">
                                                                            <input type="checkbox" name="dsubject_id" id="sck<?=$key?>" class="subject_sel snck<?=$key?> d-none" value="s" data-all-chk="all_chk_<?=$sid?>" checked>
                                                                            <label class="h5" for="d<?=$key?>">Selecl All</label>
                                                                        </div>
                                                                        <div class="col-1 text-end"><i class="fa fa-angle-<?=$i_t?>"></i></div>
                                                                    </div>
                                                                </div>
                                                                
                                                            </a>
                                                           
                                                            <div id="faq<?=$key?>" class="collapse <?=$s?>" aria-labelledby="faqhead1" data-parent="#faq">
                                                                <div class="card-body"> 
                                                                    <div class="row ">
                                                                        <div class="col-12 s_all d-none">
                                                                            <input type="checkbox" name="dsubject_id" id="d<?=$key?>" class="subject_sel1 Asck<?=$key?> Asnck<?=$key?>" value="s" >
                                                                            <label class="h5" for="d<?=$key?>">Selecl All</label>
                                                                        </div>
                                                                        <div class="col-12 div-timer-type">
                                                                            <b>Time In :</b> <input type="radio" name="m<?=$key?>" id="m<?=$key?>" class="s_time" data-sub-time="min_<?=$sub['id']?>" data-sn="<?=$key?>"> <label for="m<?=$key?>"> Min</label>
                                                                             <input type="radio" name="m<?=$key?>" id="s<?=$key?>" class="s_time" data-sub-time="sec_<?=$sub['id']?>" data-sn="<?=$key?>"> <label for="s<?=$key?>"> Second</label>
                                                                             <input type="text" value="1" class="form-control s_time_value<?=$key?>" style="width:15%">
                                                                        </div>
                                                                        <?php
                                                                            
                                                                            foreach ($chap_count as $key => $cn) 
                                                                            { 
                                                                                $chap_id=$cn['chapter_id'];
                                                                                $cn1= $this->db->query("select * from lessons where  status =1 and Id='$chap_id'")->result_array();
                                                                                $sch_id=$_GET['exam_id']??000;
                                                                                $ques_ids= $this->db->query("select group_concat(question_ids) as question_ids from dtp_test_ques_assign where status =1  and dtp_id= '$sch_id'  ")->result_array();
                                                                                $ques_ids=$ques_ids[0]['question_ids']??0; 
                                                                                $sch_ques= $this->db->query("select * from dtp_test_ques where status =1 and subject_id='$sid' and chapter_id='$chap_id' and varient_type_id='$vid' and id NOT IN ($ques_ids)")->result_array();
                                                                                if(count($sch_ques) <=0)
                                                                                {
                                                                                    continue;
                                                                                }
                                                                                ?>
                                                                                    
                                                                                    <div class="col-3 chk_all_chap">
                                                                                        <input type="checkbox" name="chap_id_sel" id="<?=$sid?>_chap_id_<?=$cn1[0]['Id']?>" value="<?=$cn1[0]['Id']?>" class="all_chk_<?=$sid?>">
                                                                                        <label class="h5 mt-3" for="<?=$sid?>_chap_id_<?=$cn1[0]['Id']?>"><?=$cn1[0]['lessonName']?>[<?=count($sch_ques)?>]</label>
                                                                                    </div>
                                                                                    
                                                                                <?php 
                                                                            }
                                                                        ?>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        
                                                    <?php 
                                                    }
                                                }
                                            ?>
                                            
                                                        
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-12 mt-4 test1">
                                
                                <button type="button" class="btn btn-success align-left create_btn_ques" name="create_btn_ques" >Create Question</button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
        </form>

       

        <form action="<?=current_url()?>" method="post" class="w-100 table_ques form4 rt1" enctype="multipart/form-data">
            
            <div class="row">
                <div class="card col-md-12 col-sm-12">
                    <div class="card-body row">
                        <div class="col-12">
                            <h5>Question Lists</h5>
                            
                        </div>
                        <div class="col-6 tbl_area1">
                            <table class="table">
                                <thead>
                                    <th>Sn</th>
                                    <th>Question</th>
                                    <th>Ans</th>
                                    <th>Action</th>
                                </thead>
                                <tbody>
                                    <?php
                                        $sch_id=$_GET['exam_id']??000;
                                        $ques_ids= $this->db->query("select group_concat(question_ids) as question_ids from dtp_test_ques_assign where status =1  and dtp_id= '$sch_id'  ")->result_array();
                                        $ques_ids=$ques_ids[0]['question_ids']??0; 
                                        $sch_ques= $this->db->query("select * from dtp_test_ques where status =1 and varient_type_id='$vid' and course_cat_id='$cid'  and id NOT IN ($ques_ids) order by subject_id ASC")->result_array();
                                        foreach ($sch_ques as $key => $qn) 
                                        { 
                                            ?>
                                                <tr class="ques_chap_id<?=$qn['chapter_id']?>">
                                                    <td><?=++$key?></td>
                                                    <td><?=$qn['question_name']?></td>
                                                    <td><?=$qn['answer']?></td>
                                                    <td><i class="fa fa-plus send_tbl2" data-ques-id="ques_id<?=$qn['id']?>"></i></td>
                                                </tr>
                                            <?php 
                                        }
                                    ?>
                                    
                                </tbody>
                            </table>
                        </div>
                        <div class="col-6 tbl_area2">
                            <table class="table">
                                <thead>
                                    <th>Sn</th>
                                    <th>Qno</th>
                                    <th>Question</th>                                    
                                    <th>Action</th>
                                </thead>
                                <tbody class="right-table-ques">
                                    <?php
                                        $sch_ques= $this->db->query("select * from dtp_test_ques where status =1 and varient_type_id='$vid' and course_cat_id='$cid'  and id NOT IN ($ques_ids) order by subject_id ASC")->result_array();
                                        foreach ($sch_ques as $key => $qn) 
                                        { 
                                            ?>
                                                <tr class="ques_id<?=$qn['id']?>" ques-id="ques_id<?=$qn['id']?>">
                                                    <td></td>
                                                    <td>Qn . <?= ++$key; ?></td>
                                                    <td>
                                                        <?=$qn['question_name']?>
                                                        <hr>
                                                        <?php
                                                            $opts=json_decode($qn['options_name']);
                                                            //print_r($opts);
                                                        ?>
                                                        <span>1. <?= $opts->opt1?></span>
                                                        <span>2. <?= $opts->opt2?></span><br>
                                                        <span>3. <?= $opts->opt3?></span>
                                                        <span>4. <?= $opts->opt4?></span>
                                                    </td>                                                    
                                                    <td><i class="fa fa-minus send_tbl1" data-ques-id="ques_id<?=$qn['id']?>"></i></td>
                                                </tr>
                                            <?php 
                                        }
                                    ?>
                                </tbody>
                            </table>
                        </div>
                        <div class="col-auto  mb-3">
                            <input type="hidden" name="question_ids" id="question_ids" value="">
                            <input type="hidden" name="ass_sch_id" id="ass_sch_id" value="">
                            <input type="hidden" name="subject_wise_time" id="subject_wise_time" value="">
                            <input type="hidden" name="txt_section_dpp" id="txt_section_dpp" value="">
                            <button type="submit" class="btn btn-primary mt-2 ml-1" name="create_question_ids">Submit</button>
                            <button type="reset" class="btn btn-danger mt-2 ml-1 reset">Cancel</button>
                        </div>
                    </div>
                </div>
            </div>
            
        </form>
    </div>
</div>

<div class="form-group row copy_row d-none">
    <span class="row_trash" onclick="del(this)"><i class="fa fa-trash"></i></span>
    <div class="col-12">
        <label class="h5 mt-3 lbl_count">Question 1</label><br>
        <input type="text" class="form-control editortext" name="ques[]" placeholder="Ex:Neet ,SSC">
    </div>
   
    <div class="col-sm-12 col-md-3 col-lg-3">
        <label class="h5 mt-3">Option 1</label><br>
        <input type="text" class="form-control" name="opt1[]" placeholder="Ex:10 ,20">
    </div>
    
    <div class="col-sm-12 col-md-3 col-lg-3">
        <label class="h5 mt-3">Option 2</label><br>
        <input type="text" class="form-control" name="opt2[]" placeholder="Ex:10 ,20">
    </div>
    <div class="col-sm-12 col-md-3 col-lg-3">
        <label class="h5 mt-3">Option 3</label><br>
        <input type="text" class="form-control" name="opt3[]" placeholder="Ex:10 ,20">
    </div>
    <div class="col-sm-12 col-md-3 col-lg-3">
        <label class="h5 mt-3">Option 4</label><br>
        <input type="text" class="form-control" name="opt4[]" placeholder="Ex:10 ,20">
    </div>  

    <div class="col-sm-12 col-md-3 col-lg-3">
        <label class="h5 mt-3">Correct Answer</label><br>
        <select  class="container form-control" name="ans[]" id="ans"  >
            <option value="opt1">Option 1 </option>
            <option value="opt2">Option 2 </option>
            <option value="opt3">Option 3 </option>
            <option value="opt4">Option 4 </option>
        </select>
    </div>

    <div class="col-12">
        <label class="h5 mt-3">Solution</label><br>
        <input type="text" class="form-control solu1" name="solu[]" placeholder="2+2=4">
    </div>
    
</div>

<script src="//cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="https://code.jquery.com/ui/1.13.2/jquery-ui.js"></script>
<script>

     $( document ).on( 'keypress', '.numberonly', function(e){
        var charCode = (e.which) ? e.which : e.keyCode
        if (String.fromCharCode(charCode).match(/[^0-9]/g))
            return false;
    });
    $('.add_more_ques').click(function(){
        $( ".copy_row" ).clone().appendTo( ".ques_area" );
        $( ".ques_area .copy_row" ).removeClass( "d-none" );
        $( ".ques_area .copy_row" ).addClass( "copy_row1" );
        $( ".ques_area .copy_row" ).removeClass( "copy_row" );
        lblcount();
       
    });
   function lblcount()
   {
    $('.lbl_count').each(function(index){
        var n=index+2;
        $(this).html('Question '+n);
    });
   }
   function del(ele)
   {
    $(ele).parent().remove();
    lblcount();
   }
   
    $('.form1').submit(function(e){
        e.preventDefault();
        var in1=$('.sch_name').val();

        if(in1=='')
        {
            
            toastr.error('Please Enter The Test Name !');
            $('.sch_name').focus();
            return false;
        }else{
            let data = new FormData(this);
            data.append('create_btn',1);
            $.ajax({
                url:$(this).attr('action'),
                data:data,
                processData:false,
                cache:false,
                contentType:false,
                type:$(this).attr('method'),
                success:function(res)
                {
                    let parse = JSON.parse(res);
                    if(parse.status == 'success')
                    {
                        toastr.success('Exam Test Created Successfully  ! ');
                        setTimeout(function () {
                            location.reload();
                         }, 500);
                        //
                    }else
                    { 
    
                        toastr.error(parse.msg);
                      
                    }
                }
            })
        }
    });
    $('.form2').submit(function(){
        var in1=$('.sch_id').val();
        var in2=$('.ques1').val();

        if(in1=='')
        {
            alert("Please Select The Subject Name !");
            $('.sch_id').focus();
            return false;
        }
        // if(in2=='')
        // {
        //     alert("Please Enter The Question !");
        //     $('.ques1').focus();
        //     return false;
        // }
    });
    $('.form3').submit(function(){
        var in1=$('.sch_id').val();
        var in2=$('.sch_chap_id').val();

        if(in1=='')
        {
            alert("Please Select The Subject Name !");
            $('.sch_id').focus();
            return false;
        }
        
    });


    $(".sch_id").change(function(){
        var id=$(this).val();
        getsubcat(id);
        $('.sub_word_id').val(id);
        
        $('.chap_word_id').val('0');
   
    });
    $(".sch_chap_id").change(function(){
        var id=$(this).val();
        
        //$('.sub_word_id').val(id);
        $('.chap_word_id').val(id)
   
    });
    $(".word_ques").addClass('d-none');
    $(".upload_type").change(function(){
        var chk=$(this).is(":checked");
        $(".word_ques").addClass('d-none');
        $(".write_ques").addClass('d-none');
        if(chk)
        {
            $(".word_ques").removeClass('d-none');
        }
        else
        {
            $(".write_ques").removeClass('d-none');
        }
        
   
    });
    
    $('.reset').click(function(){
        location.reload();
    });
    var url="<?php echo base_url() ?>";
    function getsubcat(id)
    {
       
        $.ajax({
                url:url+'scholarship/ajax_getsubject_chapter',
                type:'GET',
                data:'subject_id='+id,
                success:function(output)
                {
                    $(".sch_chap_id").html(output);
                    
                }
            
            });
    }
</script>

<script>
    $('.btn-header-link').click(function(){
        $('i',this).toggleClass('fa-angle-up');
        $('i',this).toggleClass('fa-angle-down');
    });
    $('.subject_sel').click(function(){
        $(this).toggleClass('d-none');
        var id=$(this).attr('id');
        $('.'+id).removeClass('d-none');
        //alert($(".A"+id).is(':checked'));
        var all_chk=$(this).attr('data-all-chk');
        if($(".A"+id).is(':checked'))
        {
            $(".A"+id).prop( "checked", "" );
            
            //alert(all_chk);
            $("."+all_chk).prop( "checked", "" );

        }
        else
        {
            $(".A"+id).prop( "checked", "checked" );
            $("."+all_chk).prop( "checked", "checked" );
        }
        
    });
    function hide_ques()
    {
        $('.tbl_area2 tbody tr').addClass('d-none');
        $('.tbl_area1 tbody tr').addClass('d-none');
        
    }
    hide_ques();
    $('.send_tbl2').click(function(){
        let explode = $('#question_ids').val().split(',');
        var ass_ques=$('option:selected','.ass_scholar_id').attr('data-ass-ques');
        var remain_ques=parseInt($('#noQuest').html())-parseInt(ass_ques);
        //alert(explode.length )
        if(explode.length <= remain_ques)
        {
            $(this).toggleClass('fa-plus');
            $(this).toggleClass('fa-minus');
            var ques_id=$(this).attr('data-ques-id');
               
            $('.'+ques_id).toggleClass('d-none');
            get_sel_ques();
        }
        else{
            toastr.error('Max limit reached for adding questions');
        }
    });
    $('.send_tbl1').click(function(){
        // $(this).toggleClass('fa-plus');
        // $(this).toggleClass('fa-minus');
        var ques_id=$(this).attr('data-ques-id');       
        
        $('.'+ques_id).toggleClass('d-none');
        get_sel_ques();
    });
    function get_sel_ques()
    {
        var ques_ids='';
        let i=0;
        $(".right-table-ques tr").each(function() {
            var qid=$(this).attr('ques-id');
            
            if(!$(this).hasClass('d-none'))
            {
                i++;
                //alert(qid);
                //var ques_ids=$('#question_ids').val();
                $(this).children().first().html(i);
                if(ques_ids=="")
                {
                     
                    ques_ids=qid;
                }
                else
                {
                    ques_ids=ques_ids+','+qid;
                    
                }
                
            }
        });
        $('#question_ids').val(ques_ids);
    }
    $('.test1').addClass('d-none');
    $('.form4').addClass('d-none');
    $('.ass_scholar_id').change(function(){
        var sch_id=$(this).val();
        if(sch_id=='')
        {
            $('.test1').addClass('d-none');
            $('.form4').addClass('d-none');
        }
        else
        {
            $('.test1').removeClass('d-none');
            $('.form4').removeClass('d-none');
        }
        $('#ass_sch_id').val(sch_id);
        let data = new FormData();
        data.append('schId',sch_id);
        
        var noQuest=$('option:selected',this).attr('data-noques');
        var noQuestMark=$('option:selected',this).attr('data-posmark');
        var noQuestNegative=$('option:selected',this).attr('data-negmark');
        
       
        $('#noQuest').html(noQuest);
        $('#noQuestMark').html(noQuestMark);
        $('#noQuestNegative').html(noQuestNegative);
        
        var noQuestA=$('option:selected',this).attr('data-noquesA');
        var noQuestB=$('option:selected',this).attr('data-noquesB');
        var noQuestC=$('option:selected',this).attr('data-noquesC');
        $('#noQuestA').html(noQuestA);
        $('#noQuestB').html(noQuestB);
        $('#noQuestC').html(noQuestC);
        
        var type=$('#varient_type').val();
        var cid=$('option:selected',this).attr('data-cid');
        var index=$('option:selected',this).index();
        var t_type=$('#ass_timer_type').val();
        if(type=='')
        {
            toastr.error('Please select type');
            window.location.assign("<?=current_url()?>")
        }
        else
        {
            window.location.assign("<?=current_url()?>?vtype="+type+"&cid="+cid+"&dtp_id="+index+"&t_type="+t_type+"&exam_id="+sch_id)
        }
        
        
    });
    $('.create_btn_ques').click(function(){
        var sch_id=$('.ass_scholar_id').val();
        $('#ass_sch_id').val(sch_id);
        //alert(sch_id);
        hide_ques();
        $(".chk_all_chap input").each(function() {
            var val_chk=$(this).is(':checked');
            var val_chap=$(this).val();
            if(val_chk)
            {
                $('.ques_chap_id'+val_chap).removeClass('d-none');
            }
            //alert(val_chk+val_chap);
        });
        min_sec_get();
    });

    $( function() {
    $( "tbody" ).sortable();
  } );

  $('.tbl_area2 tbody').mouseleave(function(){
    get_sel_ques();
    min_sec_get();
  })
  $("input[type=radio]").change(function(){
    min_sec_get();
  });
  function min_sec_get()
  {
    
    var s_vals='';
    $("input[type=radio]:checked").each(function(ind1) {
        var s_value=$(this).attr('data-sub-time');
        ind=$(this).attr('data-sn');
        ind=parseInt(ind);
        var s_time_value=$('.s_time_value'+ind).val();
        //ass_test_duration
        //alert(s_time_value);
        
        if(s_vals=='')
        {
            s_vals=s_value+'-'+s_time_value;
        }
        else
        {
            s_vals=s_vals+','+s_value+'-'+s_time_value;
        }
        //alert(ind+'------'+s_time_value);
    });
    $('#subject_wise_time').val(s_vals);
  }
  
    $('#timer_type').change(function() {
        var type=$(this).val();
        if(type=='total')
        {
            $('.test-dura').removeClass('d-none');
        }
        else
        {
            $('.test-dura').addClass('d-none');
        }
    });
    $('#varient_type').change(function() 
    {
        var type=$(this).val();
        if(type=='')
        {
            toastr.error('Please select type');
            window.location.assign("<?=current_url()?>")
        }
        else
        {
            window.location.assign("<?=current_url()?>?vtype="+type)
        }
    });
    
    $('.st').addClass('d-none');
    $('#ass_timer_type').change(function() {
        var type=$(this).val();
        $('.test1').addClass('d-none');
        $('.form4').addClass('d-none');
        $('.ass_scholar_id').prop('selectedIndex',0);
        $('.st').addClass('d-none');
        $('.'+type).removeClass('d-none');
        
        if(type!='total')
        {
            $('.div-timer-type').removeClass('d-none');
        }
        else
        {
            $('.div-timer-type').addClass('d-none');
        }
    });
    $('.sec_area').addClass('d-none');
    $('.sec_a').removeClass('d-none');
    $('#section').change(function() {
        var type=$(this).val();
        $('.sec_area').addClass('d-none');
        
        if(type=='A')
        {
            $('.sec_a').removeClass('d-none');
        }
        else if(type=='A,B')
        {
            $('.sec_a').removeClass('d-none');
            $('.sec_b').removeClass('d-none');
        }
        else if(type=='A,B,C')
        {
            $('.sec_area').removeClass('d-none');
            
        }
    });
    $('#section_dpp').change(function() {
        $('#txt_section_dpp').val($('option:selected','#section_dpp').val());
        
    });
    
</script>


<?php 
    if(isset($_GET['cid']))
    {
        ?>
            <script>
                $('.ass_scholar_id').prop('selectedIndex',<?=$_GET['dtp_id']?>);
                $(".<?=$_GET['t_type']?>").removeClass('d-none');
                if("<?=$_GET['t_type']?>"=='total')
                {
                    $('#ass_timer_type').prop('selectedIndex',1);
                    $('.div-timer-type').addClass('d-none');
                }
                else
                {
                    $('#ass_timer_type').prop('selectedIndex',2);
                     
                     $('.div-timer-type').removeClass('d-none');
                }
                var sch_id=$('.ass_scholar_id').val();
                if(sch_id=='')
                {
                    $('.test1').addClass('d-none');
                    $('.form4').addClass('d-none');
                }
                else
                {
                    $('.test1').removeClass('d-none');
                    $('.form4').removeClass('d-none');
                }
                $('#ass_sch_id').val(sch_id);
                let data = new FormData();
                data.append('schId',sch_id);
                
                var noQuest=$('option:selected','.ass_scholar_id').attr('data-noques');
                var noQuestMark=$('option:selected','.ass_scholar_id').attr('data-posmark');
                var noQuestNegative=$('option:selected','.ass_scholar_id').attr('data-negmark');
                var ass_ques=$('option:selected','.ass_scholar_id').attr('data-ass-ques');
                var sec=$('option:selected','.ass_scholar_id').attr('data-sec');
                $('.sec_'+sec).remove();
                
               
                $('#noQuest').html(noQuest);
                $('#noQuestMark').html(noQuestMark);
                $('#noQuestNegative').html(noQuestNegative);
                $('#ass_ques').html(ass_ques);
                
                var noQuestA=$('option:selected','.ass_scholar_id').attr('data-noquesA');
                var noQuestB=$('option:selected','.ass_scholar_id').attr('data-noquesB');
                var noQuestC=$('option:selected','.ass_scholar_id').attr('data-noquesC');
                $('#noQuestA').html(noQuestA);
                $('#noQuestB').html(noQuestB);
                $('#noQuestC').html(noQuestC);
                
                $('#txt_section_dpp').val($('option:selected','#section_dpp').val());
                
                var ass_quesA=$('option:selected','.ass_scholar_id').attr('data-secA');
                var ass_quesB=$('option:selected','.ass_scholar_id').attr('data-secB');
                var ass_quesC=$('option:selected','.ass_scholar_id').attr('data-secC');
                $('#ass_quesA').html(ass_quesA);
                $('#ass_quesB').html(ass_quesB);
                $('#ass_quesC').html(ass_quesC);
                
                if(parseInt(noQuest) < parseInt(ass_ques))
                {
                    $('.test1').addClass('d-none');
                    $('.form4').addClass('d-none');
                    toastr.error('This Exam is full');
                }
            </script>
        <?php
    }
    if($this->uri->segment(2)=='dtp_create_exam')
    {
        ?>
            <script>
                $('.rt2').addClass('d-none');
               
            </script>
        <?php
    }
    else
    {
        ?>
            <script>
                $('.rt1').addClass('d-none');
                $('.lblheader').html('Create Scholarship Test Questions & Answers ');
            </script>
        <?php
    }
?>