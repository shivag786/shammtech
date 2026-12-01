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
</style>
<?php
date_default_timezone_set("Asia/Calcutta");

?>
<div class="container-fluid">
    <div class="row">
        <div class="col-lg-12 col-sm-12 col-md-12" style="height: 40px; background: #094e84b8;display:flex;justify-content:center;align-items:center;">
            <sapn class="text-light lblheader">Create Scholarship Test</span>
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
                                <label class="h5 mt-3">Scholarship Name</label><br>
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
                            <div class="col-sm-12 col-md-3 col-lg-3">
                                <label class="h5 mt-3">Timer Type</label><br>
                                <select name="timer_type" id="timer_type" class="form-control">
                                    <option value="total" >Total Time </option>
                                    <option value="question" >Question Time Wise</option>
                                </select>
                            </div>
                            
                            <div class="col-sm-12 col-md-3 col-lg-3">
                                <label class="h5 mt-3">No Of Question</label><br>
                                <input type="text" class="form-control numberonly" name="sch_no_ques" placeholder="Ex:10 ,20">
                            </div>
                            <div class="col-sm-12 col-md-3 col-lg-3  test-dura">
                                <label class="h5 mt-3">Test Duration (In Minute )</label><br>
                                <input type="text" class="form-control numberonly" name="exam_duration" placeholder="Ex:120">
                            </div>
                            <div class="col-sm-12 col-md-3 col-lg-3">
                                <label class="h5 mt-3">Per Question Mark</label><br>
                                <input type="text" class="form-control numberonly" name="question_mark" placeholder="Ex:3" required>
                            </div>
                            <div class="col-sm-12 col-md-3 col-lg-3">
                                <label class="h5 mt-3">Negative Mark</label><br>
                                <input type="text" class="form-control numberonly" name="negative_mark" placeholder="Ex: 2" required>
                            </div>
                            <div class="col-sm-12 col-md-3 col-lg-3 v-center p-3 mt-1">
                                <br>
                                <button type="submit" class="btn btn-success align-left" name="create_btn" >Create Scholarship</button>
                            </div>
                        </div>
                        <hr>
                        <h5>Assign Question In Scholarship Test</h5>
                        <hr>
                        <div class="form-group row">
                            <div class="col-sm-12 col-md-3 col-lg-3">
                                <label class="h5 mt-3">Timer Type</label><br>
                                <select name="ass_timer_type" id="ass_timer_type" class="form-control">
                                    <option value="00" >Select Type </option>
                                    <option value="total" >Total Time </option>
                                    <option value="question" >Question Time Wise</option>
                                </select>
                            </div>
                            <div class="col-sm-12 col-md-4">
                                <label class="h5 mt-3">Scholarship Test Name </label><br>
                                <select  class="container form-control ass_scholar_id" name="ass_scholar_id">
                                    <option value="">Select Scholarship Test Name</option>
                                    <?php
                                    $sch_test_name= $this->db->query('select * from scholarship_tests where status =1')->result_array();
                                    foreach ($sch_test_name as $key => $ctn) 
                                    { 
                                        ?>
                                            <option value="<?php echo $ctn['scholar_id']?>" class="st <?=$ctn['timer_type']?>"><?php echo ucwords($ctn['name'])?></option>   
                                        <?php 
                                    }
                                    ?>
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
                                                <h6>Per Question Mark :- <b id="noQuestMark" class="text-success"></b></h6>
                                            </div>
                                            <div class="form-group col-lg-auto">
                                                <h6>Negative Mark :- <b id="noQuestNegative" class="text-danger"></b></h6>
                                            </div>
                                        </div>
                                        <div class="accordion" id="faq">
                                            <?php
                                                $sch_name= $this->db->query('select * from sch_subject where status =1 order by id ASC')->result_array();
                                                
                                                foreach ($sch_name as $key => $sub) 
                                                { 
                                                    $s='';$i_t='down';
                                                    if($key==0)
                                                    {
                                                        $s='show';
                                                        $i_t='up';
                                                    }
                                                    $sid=$sub['id'];
                                                    $chap_name= $this->db->query("select * from sch_chapter where status =1 and subject_id='$sid'")->result_array();
                                                    if(count($chap_name)>0)
                                                    {

                                                    
                                                    ?>
                                                        
                                                        <div class="card">
                                                            <a href="#" class="btn btn-header-link" data-toggle="collapse" data-target="#faq<?=$key?>"
                                                                aria-expanded="false" aria-controls="faq<?=$key?>">
                                                                <div class="card-header" id="faqhead1">
                                                                   
                                                                    <div class="row">
                                                                        <div class="col-9 text-left"><?=$sub['name']?> (<?=count($chap_name)?>)</div>
                                                                        <div class="col-2 s_all">
                                                                            <input type="checkbox" name="dsubject_id" id="snck<?=$key?>" class="subject_sel sck<?=$key?>" value="s" data-all-chk="all_chk_<?=$sub['id']?>">
                                                                            <input type="checkbox" name="dsubject_id" id="sck<?=$key?>" class="subject_sel snck<?=$key?> d-none" value="s" data-all-chk="all_chk_<?=$sub['id']?>" checked>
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
                                                                            
                                                                            foreach ($chap_name as $key => $cn) 
                                                                            { 
                                                                                $chap_id=$cn['id'];
                                                                                $sch_ques= $this->db->query("select * from scholarship_tests_ques where status =1 and subject_id='$sid' and chapter_id='$chap_id'")->result_array();
                                                                                ?>
                                                                                    
                                                                                        <div class="col-3 chk_all_chap">
                                                                                            <input type="checkbox" name="chap_id_sel" id="<?=$sub['name']?>_chap_id_<?=$cn['id']?>" value="<?=$cn['id']?>" class="all_chk_<?=$cn['subject_id']?>">
                                                                                            <label class="h5 mt-3" for="<?=$sub['name']?>_chap_id_<?=$cn['id']?>"><?=$cn['name']?>[<?=count($sch_ques)?>]</label>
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

        <form id="postForm2" class="w-100 form2 rt2" action="<?php echo current_url(); ?>/" method="post" enctype="multipart/form-data">
            <div class="row">
                <div class="card col-md-12 col-sm-12">
                    <div class="card-body">
                        <div class="form-group row">
                            
                            <div class="col-12" >
                                <a href="<?=base_url()?>henri_exam/upload-question">
                                    <input type="checkbox" name="upload_type" id="upload_type1" class="upload_type1" style="cursor:pointer;">
                                    <label class="h5 mt-3" for="upload_type" style="cursor:pointer;"> Uploaded By Word File .</label>
                                </a>
                            </div>
                           
                            <div class="col-md-6">
                                <label class="h5 mt-3">Subject Name </label><br>
                                <select  class="container form-control sch_id" name="sch_subject_id"  autofocus required >
                                    <option value="">Select Subject Name</option>
                                    <?php
                                    $sch_name= $this->db->query('select * from sch_subject where status =1')->result_array();
                                    foreach ($sch_name as $key => $cn) 
                                    { 
                                        if($this->session->flashdata('sub_id')==$cn['id'])
                                        {
                                            ?>
                                                <option value="<?php echo $cn['id'].'$$'.$cn['name']?>" selected><?php echo $cn['name']?></option>
                                            <?php
                                        }
                                        else
                                        {
                                            ?>
                                                <option value="<?php echo $cn['id'].'$$'.$cn['name']?>"><?php echo $cn['name']?></option>   
                                            <?php 
                                        }
                                        
                                    }
                                    ?>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="h5 mt-3">Chapter Name </label><br>
                                <select  class="container form-control sch_chap_id" name="sch_chapter_id"  autofocus required >
                                    <option value="">Select Chapter Name</option>
                                    <?php
                                        if($this->session->flashdata('success'))
                                        {
                                            ?>
                                                <option value="<?=$this->session->flashdata('chap_id')?>$$<?=$this->session->flashdata('chap_name')?>" selected><?=$this->session->flashdata('chap_name')?></option>
                                            <?php
                                        }
                                    ?>
                                </select>
                            </div>

                            <div class="col-12 write_ques">
                                <label class="h5 mt-3">Question 1</label><br>
                                <!-- <input type="text" class="form-control ques1" name="ques[]" placeholder="Ex:Neet ,SSC"> -->
                            </div>
                            <div id="presence-list-container" style="display:none;"></div>
                            <div id="editor-container1" class="col-12 write_ques">
                                <div class="container">
                                    <div id="outline" class="document-outline-container outline-cls1 d-none"></div>
                                    
                                    <textarea class="form-control ques1 editortext1" name="ques[]"></textarea>
                                    
                                    <div class="sidebar sidebar-cls1 d-none" id="sidebar"></div>
                                </div>
                            </div>
                            <div id="revision-viewer-container" class="d-none">
                                <div class="container">
                                    <div id="revision-viewer-editor"></div>
                                    <div class="sidebar sidebar-cls1" id="revision-viewer-sidebar"></div>
                                </div>
                            </div>
                            
                            <div id="editor-container2" class="col-12 write_ques col-lg-6">
                                <label class="h5 mt-3">Option 1</label>
                                <div class="container">
                                    <div id="outline" class="document-outline-container outline-cls2 d-none"></div>
                                    
                                    <textarea class="form-control editortext2" name="opt1[]"></textarea>
                                    
                                    <div class="sidebar sidebar-cls2 d-none" id="sidebar"></div>
                                </div>
                            </div>
                            
                            <div id="editor-container3" class="col-12 write_ques col-lg-6">
                                <label class="h5 mt-3">Option 2</label>
                                <div class="container">
                                    <div id="outline" class="document-outline-container outline-cls3 d-none"></div>
                                    
                                    <textarea class="form-control editortext3" name="opt2[]"></textarea>
                                    
                                    <div class="sidebar sidebar-cls3 d-none" id="sidebar"></div>
                                </div>
                            </div>
                           
                            <div id="editor-container4" class="col-12 write_ques col-lg-6">
                                <label class="h5 mt-3">Option 3</label>
                                <div class="container">
                                    <div id="outline" class="document-outline-container outline-cls4 d-none"></div>
                                    
                                    <textarea class="form-control editortext4" name="opt3[]"></textarea>
                                    
                                    <div class="sidebar sidebar-cls3 d-none" id="sidebar"></div>
                                </div>
                            </div>
                           
                            <div id="editor-container5" class="col-12 write_ques col-lg-6">
                                <label class="h5 mt-3">Option 4</label>
                                <div class="container">
                                    <div id="outline" class="document-outline-container outline-cls5 d-none"></div>
                                    
                                    <textarea class="form-control editortext5" name="opt4[]"></textarea>
                                    
                                    <div class="sidebar sidebar-cls5 d-none" id="sidebar"></div>
                                </div>
                            </div>
                            <div class="col-sm-12 col-md-3 col-lg-3 write_ques">
                                <label class="h5 mt-3">Correct Answer</label><br>
                                <select  class="container form-control" name="ans[]" id="ans"  required>
                                    <option value="opt1">Option 1 </option>
                                    <option value="opt2">Option 2 </option>
                                    <option value="opt3">Option 3 </option>
                                    <option value="opt4">Option 4 </option>
                                </select>
                            </div>

                            <div class="col-12 write_ques">
                                <label class="h5 mt-3">Solution</label><br>
                                <!-- <input type="text" class="form-control solu1" name="solu[]" placeholder="2+2=4"> -->
                            </div>
                            <div id="editor-container6" class="col-12 write_ques">
                               
                                <div class="container">
                                    <div id="outline" class="document-outline-container outline-cls6 d-none"></div>
                                    
                                    <textarea class="form-control solu1 editortext6" name="solu[]"></textarea>
                                    
                                    <div class="sidebar sidebar-cls6 d-none" id="sidebar"></div>
                                </div>
                            </div>
                            
                        </div>
                        <div class="ques_area">
                            
                        </div>
                        <div class="row write_ques d-none">
                            <div class="col-sm-12 col-md-3 col-lg-3 v-center  mt-3 ">
                                
                                <button type="button" class="btn btn-success align-left add_more_ques" >Add More</button>
                            </div>
                        </div>
                        <input type="hidden" id="subjectcount" value="0" name="ques_btn">
                    </div>
                    
                    <div class="col-auto mb-3 write_ques">
                        <button type="submit" class="btn btn-primary mt-2 ml-1" >Submit</button>
                        <button type="reset" class="btn btn-danger mt-2 ml-1 reset">Cancel</button>
                    </div>
                </div>
                
            </div>
            
        </form>
        <form action="<?=base_url()?>admin/read_word_ques" method="post" class="w-100 word_ques form3 rt2" enctype="multipart/form-data">
            <input type="hidden" class="sub_word_id" value="0" name="sch_subject_id">
            <input type="hidden" class="chap_word_id" value="0" name="sch_chapter_id">
            <div class="row">
                <div class="card col-md-12 col-sm-12">
                    <div class="card-body">
                        <div class="col-auto  col-md-6">
                            <label class="h5 mt-3">Upload A word File With format <a href="<?=base_url()?>word_ques/ques.docx">( Sample File )</a> </label><br>
                            <input type="file" name="word_up_file" id="" class="form-control" accept=".doc, .docx,">
                        </div>
                        <div class="col-auto  mb-3">
                            <button type="submit" class="btn btn-primary mt-2 ml-1" >Submit</button>
                            <button type="reset" class="btn btn-danger mt-2 ml-1 reset">Cancel</button>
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
                                    <th>question</th>
                                    <th>Ans</th>
                                    <th>action</th>
                                </thead>
                                <tbody>
                                    <?php
                                        $sch_ques= $this->db->query('select * from scholarship_tests_ques where status =1 order by subject_id ASC')->result_array();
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
                                    <th>question</th>                                    
                                    <th>action</th>
                                </thead>
                                <tbody class="right-table-ques">
                                    <?php
                                        $sch_ques= $this->db->query('select * from scholarship_tests_ques where status =1 order by subject_id ASC')->result_array();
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
        <select  class="container form-control" name="ans[]" id="ans"  required>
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
            alert("Please Enter The Scholarship Name !");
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
                        toastr.success('Scholarship Test Created Successfully and Now You can Add quetions');
                        location.reload();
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
        if(in2=='')
        {
            alert("Please Select The Chapter Name !");
            $('.sch_chap_id').focus();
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
        if(explode.length < $('#noQuest').html())
        {
            $(this).toggleClass('fa-plus');
            $(this).toggleClass('fa-minus');
            var ques_id=$(this).attr('data-ques-id');
               
            $('.'+ques_id).toggleClass('d-none');
            get_sel_ques();
        }else{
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
        $.ajax({
            url:'<?= base_url(); ?>admin/getScholarshipMarkings',
            data:data,
            processData:false,
            cache:false,
            contentType:false,
            type:'post',
            success:function(res)
            {
                let parse = JSON.parse(res);
                $('#noQuest').html(parse.noQuest);
                $('#noQuestMark').html(parse.noQuestMark);
                $('#noQuestNegative').html(parse.noQuestNegative);
            }
        })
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
</script>

<script src="https://cdn.ckbox.io/CKBox/2.2.0/ckbox.js"></script>

<script src="https://cdn.ckeditor.com/ckeditor5/40.1.0/super-build/ckeditor.js"></script>

<script>
   var editor1;
   function ck5(n)
   {
        for($et=1;$et<=n;$et++)
        {
            const d = new Date();
            let time = d.getTime();
        
            CKEDITOR.ClassicEditor.create( document.querySelector( '.editortext'+$et ), {
                // https://ckeditor.com/docs/ckeditor5/latest/features/toolbar/toolbar.html#extended-toolbar-configuration-format
                toolbar: {
                    items: [
                        'MathType','ChemType',
                        
                        'ckbox', 'uploadImage', '|',
                        'exportPDF','exportWord', '|',
                        
                        'findAndReplace', 'selectAll', 'formatPainter', '|',
                        'undo', 'redo', '|',
                        
                        'bold', 'italic', 'strikethrough', 'underline', 'removeFormat', '|',
                        'bulletedList', 'numberedList', 'todoList', '|',
                        'outdent', 'indent', '|',
                        'alignment', '|',
                        
                        'heading', '|','-',
                        'fontSize', 'fontFamily', 'fontColor', 'fontBackgroundColor', 'highlight', '|',
                        'link', 'blockQuote', 'insertTable', 'mediaEmbed',  '|',
                        'specialCharacters', 'horizontalLine', 'pageBreak', '|',
                        
                    ],
                    shouldNotGroupWhenFull: true
                },
                
                // Changing the language of the interface requires loading the language file using the <script> tag.
                // language: 'es',
                list: {
                    properties: {
                        styles: true,
                        startIndex: true,
                        reversed: true
                    }
                },
                // https://ckeditor.com/docs/ckeditor5/latest/features/headings.html#configuration
                heading: {
                    options: [
                        { model: 'paragraph', title: 'Paragraph', class: 'ck-heading_paragraph' },
                        { model: 'heading1', view: 'h1', title: 'Heading 1', class: 'ck-heading_heading1' },
                        { model: 'heading2', view: 'h2', title: 'Heading 2', class: 'ck-heading_heading2' },
                        { model: 'heading3', view: 'h3', title: 'Heading 3', class: 'ck-heading_heading3' },
                        { model: 'heading4', view: 'h4', title: 'Heading 4', class: 'ck-heading_heading4' },
                        { model: 'heading5', view: 'h5', title: 'Heading 5', class: 'ck-heading_heading5' },
                        { model: 'heading6', view: 'h6', title: 'Heading 6', class: 'ck-heading_heading6' }
                    ]
                },
                // https://ckeditor.com/docs/ckeditor5/latest/features/font.html#configuring-the-font-family-feature
                fontFamily: {
                    options: [
                        'default',
                        'Arial, Helvetica, sans-serif',
                        'Courier New, Courier, monospace',
                        'Georgia, serif',
                        'Lucida Sans Unicode, Lucida Grande, sans-serif',
                        'Tahoma, Geneva, sans-serif',
                        'Times New Roman, Times, serif',
                        'Trebuchet MS, Helvetica, sans-serif',
                        'Verdana, Geneva, sans-serif'
                    ],
                    supportAllValues: true
                },
                language: {
                    ui: 'en',
                    content: 'en'
                },
                // https://ckeditor.com/docs/ckeditor5/latest/features/font.html#configuring-the-font-size-feature
                fontSize: {
                    options: [ 10, 12, 14, 'default', 18, 20, 22 ],
                    supportAllValues: true
                },
                
                htmlEmbed: {
                    showPreviews: true
                },
                // https://ckeditor.com/docs/ckeditor5/latest/features/mentions.html#configuration
                mention: {
                    feeds: [
                        {
                            marker: '@',
                            feed: [
                                '@apple', '@bears', '@brownie', '@cake', '@cake', '@candy', '@canes', '@chocolate', '@cookie', '@cotton', '@cream',
                                '@cupcake', '@danish', '@donut', '@dragée', '@fruitcake', '@gingerbread', '@gummi', '@ice', '@jelly-o',
                                '@liquorice', '@macaroon', '@marzipan', '@oat', '@pie', '@plum', '@pudding', '@sesame', '@snaps', '@soufflé',
                                '@sugar', '@sweet', '@topping', '@wafer'
                            ],
                            minimumCharacters: 1
                        }
                    ]
                },
            
                
                placeholder: 'Enter Contents',
            
                // Used by real-time collaboration
                cloudServices: {
                    // Be careful - do not use the development token endpoint on production systems!
                    tokenUrl: 'https://106270.cke-cs.com/token/dev/bn2omKE1K9jy9xpasu9nj4etQPnaV6dJ6bep?limit=10',
                    webSocketUrl: 'wss://106270.cke-cs.com/ws',
                    uploadUrl: 'https://106270.cke-cs.com/easyimage/upload/'
                },
                collaboration: {
                    // Modify the channelId to simulate editing different documents
                    // https://ckeditor.com/docs/ckeditor5/latest/features/collaboration/real-time-collaboration/real-time-collaboration-integration.html#the-channelid-configuration-property
                    channelId: 'document-id-<?=time().rand(1000,99999)?>'+time
                },
                // https://ckeditor.com/docs/ckeditor5/latest/features/collaboration/annotations/annotations-custom-configuration.html#sidebar-configuration
                sidebar: {
                    container: document.querySelector( '.sidebar-cls'+$et )
                },
                documentOutline: {
                    container: document.querySelector( '.outline-cls'+$et)
                },
                // https://ckeditor.com/docs/ckeditor5/latest/features/collaboration/real-time-collaboration/users-in-real-time-collaboration.html#users-presence-list
                presenceList: {
                    container: document.querySelector( '#presence-list-container' )
                },
                // Add configuration for the comments editor if the Comments plugin is added.
                // https://ckeditor.com/docs/ckeditor5/latest/features/collaboration/annotations/annotations-custom-configuration.html#comment-editor-configuration
                comments: {
                    editorConfig: {
                        extraPlugins: CKEDITOR.ClassicEditor.builtinPlugins.filter( plugin => {
                            // Use e.g. Ctrl+B in the comments editor to bold text.
                            return [ 'Bold', 'Italic', 'Underline', 'List', 'Autoformat', 'Mention' ].includes( plugin.pluginName );
                        } ),
                        // Combine mentions + Webhooks to notify users about new comments
                        // https://ckeditor.com/docs/cs/latest/guides/webhooks/events.html
                        mention: {
                            feeds: [
                                {
                                    marker: '@',
                                    feed: [
                                        '@Baby Doe', '@Joe Doe', '@Jane Doe', '@Jane Roe', '@Richard Roe'
                                    ],
                                    minimumCharacters: 1
                                }
                            ]
                        },
                    }
                },
                
                // https://ckeditor.com/docs/ckeditor5/latest/features/images/image-upload/ckbox.html
                ckbox: {
                    // Be careful - do not use the development token endpoint on production systems!
                    tokenUrl: 'https://106270.cke-cs.com/token/dev/bn2omKE1K9jy9xpasu9nj4etQPnaV6dJ6bep?limit=10'
                },
                
                style: {
                    definitions: [
                        {
                            name: 'Article category',
                            element: 'h3',
                            classes: [ 'category' ]
                        },
                        {
                            name: 'Info box',
                            element: 'p',
                            classes: [ 'info-box' ]
                        },
                    ]
                },
                // License key is required only by the Pagination plugin and non-realtime Comments/Track changes.
                licenseKey: 'SklXdXFFL2Zpb0xqUGVTdzFEc2s2T3ZmMGRUcUVJaFZ6eFVmcVpYNTdxSjNIZTZCbEhGL1FZMk5TQk1ULU1qQXlOREF6TWprPQ==',
                removePlugins: [
                    // Before enabling Pagination plugin, make sure to provide proper configuration and add relevant buttons to the toolbar
                    // https://ckeditor.com/docs/ckeditor5/latest/features/pagination/pagination.html
                    'Pagination',
                    // Intentionally disabled, file uploads are handled by CKBox
                    'Base64UploadAdapter',
                    // Intentionally disabled, file uploads are handled by CKBox
                    'CKFinder',
                    // Intentionally disabled, file uploads are handled by CKBox
                    'EasyImage',
                    // Requires additional license key
                    'WProofreader',
                    // Incompatible with real-time collaboration
                    'SourceEditing',
                    
                ]
            } )
            .then( editor => {
                window.editor = editor;
                

                return editor;
            } )
            .catch( error => {
                console.error( 'There was a problem initializing the editor.', error );
            } );
        }
    }

</script>
<script>
    var n=6
    //ck5(n);
</script>
<?php 
    if($this->uri->segment(2)=='scholarship')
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