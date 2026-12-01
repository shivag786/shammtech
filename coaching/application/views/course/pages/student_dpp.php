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
    border: 1px solid #333563;
    background:none;
    
}
.d-flex
{
    display: flex;
}
a.btn-sm:hover,a.btn:hover
    {
        color:white !important;
    }
    .img1 
    {
        position: relative;
        top: 32%;
        font-size: 1.6rem;
        text-align: center;
    }
    .tbl1 td, .tbl1 th 
    {
        vertical-align: top;
        border-top: 1px solid #dee2e6;
        font-size: 13px;
        padding: 3px;
    }
    .w-20-40
    {
        width:20%;
    }
@media screen and (max-width: 768px) {
  .fcrse_2 img
    {
        width:200px;
    }
    .w-20-40
    {
        width:40%;
    }

}
</style>
<div class="wrapper">
    <div class="sa4d25">
        <div class="container-fluid">
            
            <div class="row mb-3 p-1 rounded rh1">
                
                <div class="col-lg-10 col-6">
                    <p class="ml-2"><a href="<?=base_url(); ?>home/my_activity">My Activity </a><span class="uil uil-angle-right-b"></span> 
                    <a href="<?=base_url(); ?>home/student_dpp_list">DPP Test List</a>
                    <span class="uil uil-angle-right-b"></span> <span>DPP</span>
                </p>
                </div>
                <div class="col-lg-2 col-6">
                    <a class="btn-sm btn-info float-right btn_load text-white" href="<?=base_url()?>home/student_dpp_list"> DPP Test List</a>
                </div>
                
            </div>
            <div class="row">
                <div class="col-12">
                    <p> <b class="text-danger">Note : </b> <b class="text-dark">Until the final submission of the DPP made on the same date is made, another DPP cannot be created.</b></p>
                    <hr>
                </div>
            </div>
               <?php
                    $uid=$user_id=$_SESSION['userId'];
                    $cid=$_SESSION['class'];
                    $subid =$sid=$_GET['subject_id']??0;
                    $chapid=$_GET['chapter_id'] ??0;
                    $vtid=$_GET['v_type'] ??0;
                    $d1=$_GET['fromdate1']??date('Y-m-d');
                    
                    //$dpp_chk = $this->db->query("select * from student_dpp_ques where  exam_date='$d1' and subject_id='$subid' and chapter_id='$chapid' GROUP BY dpp_name ORDER BY `student_dpp_ques`.`id` DESC")->result_array();
                    
                    
                    
                    // echo "select * from student_dpp_ques where  exam_date='$d1' and subject_id='$subid' and chapter_id='$chapid' GROUP BY dpp_name ORDER BY `student_dpp_ques`.`id` DESC";
                    $dpp_chk1 = $this->db->query("select * from student_dpp_ques where user_id='$uid' and status=2  GROUP BY dpp_name ORDER BY `student_dpp_ques`.`id` DESC")->result_array();
                    if(count($dpp_chk1)>0)
                    {
                        $d1=$dpp_chk1[0]['exam_date'];
                    }
                    $dpp_chk = $this->db->query("select * from student_dpp_ques where user_id='$uid' and  exam_date='$d1' and subject_id='$subid' and chapter_id='$chapid' and status=2 GROUP BY dpp_name ORDER BY `student_dpp_ques`.`id` DESC")->result_array();
                    // echo "</pre>";
                    //     print_r($dpp_chk);
                    //     echo "</pre>";
               ?>
            <form action="<?= current_url(); ?>">
                <div class="form-group row">
                    <div class="col-sm-12 col-md-3 col-lg-3 mt-2">
                        <label ><b>Select Subject</b></label>
                        <select class="form-control" name="subject_id" id="book" required onchange="getChapters(this.value)">
                            <option value="">Select Subject </option>
                            <?php
                                
                                $getbook= $this->db->query("select * from books where status= 1")->result_array();
                                if(count($getbook) > 0)
                                {
                                    foreach($getbook as $k=>$v1)
                                    {
                                        
                                        ?>
                                            <option value="<?php echo $v1['Id']; ?>" <?=($subid==$v1['Id']) ?'selected' : 'll' ?> ><?php echo $v1['bookName']; ?></option>
                                        <?php    
                                    }
                                }
                            ?>
                        </select>
                    </div>
                    <div class="col-sm-12 col-md-3 col-lg-3 mt-2">
                        <label><b>Select Chapter Name</b></label>
                        <select class="form-control" name="chapter_id" id="lessonName" required >
                            <option value="">Select Chapter</option>
                            <?php
                                
                                $getbook= $this->db->query("select * from lessons where book=".$subid)->result_array();
                                if(count($getbook) > 0)
                                {
                                    foreach($getbook as $k=>$v1)
                                    {
                                        
                                        ?>
                                            <option value="<?php echo $v1['Id']; ?>" <?=($chapid==$v1['Id']) ?'selected' : 'll' ?> ><?php echo $v1['lessonName']; ?></option>
                                        <?php    
                                    }
                                }
                            ?>
                        </select>
                        
                    </div>
                    <div class="col-sm-12 col-md-3 col-lg-3 mt-2 d-none">
                        <label><b>Question Type</b></label>
                        <select class="form-control" name="v_type" id="v_type"  >
                            <option value="">Select Question Type</option>
                            <?php
                                
                                $getV_type= $this->db->query("select * from dtp_varient_type where status=1")->result_array();
                                    
                                foreach($getV_type as $k=>$vt)
                                {
                                    
                                    ?>
                                        <option value="<?php echo $vt['id']; ?>" <?=($vtid==$vt['id']) ?'selected' : 'll' ?> ><?php echo $vt['name']; ?></option>
                                    <?php    
                                }
                            ?>
                        </select>
                        
                    </div>
                    <div class="col-md-3 col-lg-3 col-12 text-center1 mt-2">
                        <label><b>DPP Test Date</b></label>
                        <?php
                            if(count($dpp_chk1)>0)
                            {
                                ?>
                                    <input type="date" value="<?=$dpp_chk1[0]['exam_date']?>" name="fromdate1" class="form-control fromdate1" min="<?=date('Y-m-d')?>" readonly>
                                <?php
                            }
                            else
                            {
                                ?>
                                    <input type="date" value="<?=$_GET['fromdate1']??date('Y-m-d')?>" name="fromdate1" class="form-control fromdate1" min="<?=date('Y-m-d')?>">
                                <?php
                            }
                        ?>
                        
                        <input type="text" value="0" name="options_no_of_ques" class="form-control txt_op1" hidden>
                        <input type="text" value="0" name="text_no_of_ques" class="form-control txt_op2" hidden>
                    </div>
                    <div class="col-md-3 col-lg-3 col-12 text-center1 mt-2">
                        <label><b>Exam Duration (Max:3 hour)</b></label>
                        
                        <?php
                            if(count($dpp_chk1)>0)
                            {
                                ?>
                                    <input type="text"inputmode="numeric"  value="<?=$dpp_chk1[0]['exam_duration']??'1'?>" name="exam_duration" class="form-control exam_duration numberonly" max="180" placeholder="Ex:120 " readonly>
                                <?php
                            }
                            else
                            {
                                ?>
                                
                                    <input type="text" inputmode="numeric" value="<?=$dpp_chk[0]['exam_duration']??$_GET['exam_duration']??''?>" name="exam_duration" class="form-control exam_duration numberonly" max="180" placeholder="Ex:120 ">
                                <?php
                            }
                        ?>
                        
                    </div>
                    <div class="col-md-9 col-12 text-center mt-4 mt-2">
                        <button class="btn btn-primary btn_load btn_okay" style="    padding: 6px 30px;">Next</button>
                        <?php
                            if(count($dpp_chk1)>0 && count($dpp_chk)!=0)
                            {
                                ?>
                                    <p> <b class="text-danger text-start">Note : </b> <b class="text-dark">You have already used this chapter in the current DPP. Kindly check below box.</b></p>
                                <?php
                            }
                        ?>
                    </div>
                    <?php
                        if(count($dpp_chk1)>0 && count($dpp_chk)!=0)
                        {
                            ?>
                                <div class="col-md-3 col-12 text-center mt-4 mt-2">
                                    <a href="<?=base_url()?>home/student_dpp_list?final=<?=strtolower($dpp_chk1[0]['dpp_name'])?>&edate=<?=$dpp_chk1[0]['exam_date']?>"  class="btn_dpp_view btn_dpp_view1 btn btn-success  ">
                                         Mark as Final Submit 0<i class="fa fa-external-link"></i>
                                    </a>
                                </div>
                            <?php
                        }
                        else if(count($dpp_chk1)>0 && $sid==0)
                        {
                            ?>
                                <div class="col-md-3 col-12 text-center mt-4 mt-2">
                                    <a href="<?=base_url()?>home/student_dpp_list?final=<?=strtolower($dpp_chk1[0]['dpp_name'])?>&edate=<?=$dpp_chk1[0]['exam_date']?>"  class="btn_dpp_view btn_dpp_view1 btn btn-success  ">
                                         Mark as Final Submit <i class="fa fa-external-link"></i>
                                    </a>
                                </div>
                            <?php
                        }
                        
                    ?>
                    
                    <?php
                        if(count($dpp_chk)==0)
                        {
                            ?>
                                <div class="col-md-9 col-12 text-center mt-4 mt-2">
                                    <button class="btn btn-primary btn_load btn_sn d-none" name="save_next" style="    padding: 6px 30px;">Save & Next</button>
                                    <button class="btn btn-success btn_load btn_final d-none" name="final_save" style="    padding: 6px 30px;">Final Submit</button>
                                </div>
                            <?php
                        }
                        
                        
                    ?>
                </div>
                
            
                <?php 
                    if(isset($_GET['subject_id']))
                    {
                        ?>
                            <div class="row tbl_row">
                                <table class="table table-bordered">
                                  <thead class="thead-dark">
                                    <tr>
                                      <th scope="col">S.No.</th>
                                      <th scope="col"  style="width: 33%;">Question Type</th>
    
                                      <th scope="col" class="d-none1 d-none">Total Question</th>   
                                      <th scope="col">Type ( No Of Question )</th> 
                                      
                                        
                                    </tr> 
                                  </thead>
                                  <tbody>
                                      <?php
                                        
                                        // $getV_type= $this->db->query("select * from dtp_varient_type where status=1 and id='$vtid' ")->result_array();
                                        $getV_type= $this->db->query("select * from dtp_varient_type where status=1  ")->result_array();
                                        foreach($getV_type as $k=>$vt)
                                        {
                                            $vid=$vt['id'];
                                            $old_ques_list=$this->db->query("select group_concat( question_id ) as old_id from student_dpp_answer_key where status =1  and user_id='$user_id' and answer_status=1 ")->result_array();
                                            $old_ques_list=$old_ques_list[0]['old_id']??'0';
            
                                            $sch_ques1= $this->db->query("select * from dtp_test_ques where id NOT IN($old_ques_list) and status =1 and subject_id='$subid' and chapter_id='$chapid' and varient_type_id='$vid' and varient_value='options' ")->result_array();
                                            $sch_ques2= $this->db->query("select * from dtp_test_ques where id NOT IN($old_ques_list) and status =1 and subject_id='$subid' and chapter_id='$chapid' and varient_type_id='$vid' and varient_value='text' ")->result_array();
                                            
                                            ?>
                                                <tr>
                                                  <td><?=++$k?></td>
                                                  <td>
                                                      <?=$vt['name']?> <br>
                                                      Positive Mark :  <?=$vt['positive_mark']?> <br> <span class="text-danger">Negative Mark :  <?=$vt['negative_mark']?></span>
                                                  </td>
                                                  
                                                  <td class="tr_ques_<?=$k?> d-none1 d-none">
                                                     Options ( <?=count($sch_ques1)?> ) Text ( <?=count($sch_ques2)?> )
                                                     = ( <?=count($sch_ques1)+count($sch_ques2)?> )
                                                  </td>
                                                  <td class="d-flex">
                                                     <div class="mr-3 w-20-40" >
                                                        
                                                        <input type="text" name="v_type_id[]" value="<?=$vid?>" hidden>
                                                        <?php
                                                            if(count($sch_ques1) == 0 )
                                                            {
                                                                if(count($sch_ques2) == 0)
                                                                {
                                                                    ?>
                                                                        <input type="text" name="nn1" value="Not Available" class="form-control d-none1" readonly disabled>
                                                                    <?php
                                                                }
                                                                ?>
                                                                    <!--<label>Options </label>-->
                                                                    
                                                                    <input type="text" inputmode="numeric" name="no_of_ques1[]"  class="form-control numberonly numberonly1 d-none" data-type="op1" placeholder="Enter no of question" max="<?=count($sch_ques1)?>" value="0" >
                                                                <?php
                                                            }
                                                            else
                                                            {
                                                                ?>
                                                                    <label>Options ( <?=count($sch_ques1)?> )</label>
                                                                    
                                                                    <input type="text" inputmode="numeric" name="no_of_ques1[]" class="form-control numberonly numberonly1" data-type="op1" placeholder="Enter no of question" max="<?=count($sch_ques1)?>" value="0">
                                                                <?php
                                                            }
                                                        ?>
                                                        
                                                     </div>
                                                     <div class="w-20-40">
                                                        
                                                        
                                                        <?php
                                                            if(count($sch_ques2) == 0)
                                                            {
                                                                ?>
                                                                    <!--<label>Text </label>-->
                                                                    <input type="text" name="nn2" value="Not Available" class="form-control d-none" readonly disabled>
                                                                    
                                                                    <input type="text" inputmode="numeric" name="no_of_ques2[]" class="form-control numberonly numberonly1 d-none" data-type="op2" placeholder="Enter no of question" max="<?=count($sch_ques2)?>" value="0">
                                                                <?php
                                                            }
                                                            else
                                                            {
                                                                ?>
                                                                    <label>Text ( <?=count($sch_ques2)?> )</label>
                                                        <input type="text" inputmode="numeric" name="no_of_ques2[]" class="form-control numberonly numberonly1" data-type="op2" placeholder="Enter no of question" max="<?=count($sch_ques2)?>" value="0">
                                                                <?php
                                                            }
                                                        ?>
                                                     </div>
                                                  </td>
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
            
            </form>
            
            
        </div>
        <div class="col-sm-12 card-body card-body bg-white dpp_view">
            <div class="col-12">
                <?php
                    $status=$dpp_chk1[0]['status']??$dpp_chk[0]['status']??'';
                ?>
                <p> 
                    <b class="text-danger">DPP Name : </b> <b class="text-dark"><?=$dpp_chk1[0]['dpp_name']??$dpp_chk[0]['dpp_name']??''?></b><br>
                    <b class="text-danger">  DPP Status : </b> <b class="text-dark"><?=($status==1 ? 'Created' : 'Processing...')?></b> <br>
                    <b class="text-danger">  DPP Test Date : </b> <b class="text-dark"><?=date('d-m-Y',strtotime($dpp_chk1[0]['exam_date']))?></b>
                </p>
                
                <hr>
            </div>
            <div class="row">
                <?php
                    $dpp_name=$dpp_chk1[0]['dpp_name']??$dpp_chk[0]['dpp_name']??00;
                    $dpp_list_view= $this->db->query("select * from student_dpp_ques where user_id='$uid' and dpp_name='$dpp_name'  GROUP BY `chapter_id` order by created_at DESC")->result_array();
                    foreach ($dpp_list_view as $key => $sch1) 
                    {
                        $dpp_name=$sch1['dpp_name'];
                        
                        $sch=$sch1;
                        $sid=$sch['subject_id']??0; $chapid=$sch['chapter_id']??0;
                        
                        
                        $sub= $this->db->query("select * from books where Id= '$sid' ")->result_array();
                        $chap= $this->db->query("select * from lessons where Id= '$chapid' ")->result_array();
                        
                        
                        ?>
                               
                             <div class="col-lg-4 col-md-4">
                                <div class="fcrse_1 mt-30 shadow">
                                    
                                    <a href="javascript:void(0)" class="crse14s ">
                                        <p class="p"><span>Subject Name</span>  :   <b class="text-dark"><?=ucwords($sub[0]['bookName']??'na')?></b></p>
                                        <p class="p" style="font-size: 12px;"><span>Chapter Name</span>  :   <b class="text-dark"><?=ucwords($chap[0]['lessonName']??'na')?></b></p>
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
                                                        <td><?=$dpp_q_count[0]['options_no_of_ques']??0?> </td>
                                                        <td><?=$dpp_q_count[0]['text_no_of_ques']??0?></td>
                                                    </tr>
                                                <?php
                                            }
                                        ?>
                                        </tbody>
                                        </table>
                                        
                                    </a>
                                    
                                </div>
                            </div>
                        <?php
                    }
                ?>
            </div>
        </div>
    </div>
</div>
<script>
    function getChapters(val)
    {
        $('#lessonName').empty();
        if(val != '')
        {
            $.ajax({
                url:'<?php echo base_url(); ?>Admin/getLesson',
                data:{id:val},
                type:'post',
                success:function(res)
                {
                    let parse = JSON.parse(res);
                    if(parse.length > 0)
                    {
                        $('#lessonName').append('<option value="">Choose <?php echo $headings[0]['heading4']?></option>');
                        for(let i=0;i<parse.length;i++)
                        {
                            $('#lessonName').append('<option value="'+parse[i].Id+'">'+parse[i].lessonName+'</option>');
                        }
                    }else
                    {
                        $('#lessonName').append('<option value="">No <?php echo $headings[0]['heading4']?> Found</option>');
                    }
                }
            })
        }else
        {
            $('#lessonName').append('<option value="">Select <?php echo $headings[0]['heading4']?></option>');
        }
    }
    $( document ).on( 'keypress', '.numberonly', function(e){
        var charCode = (e.which) ? e.which : e.keyCode
        if (String.fromCharCode(charCode).match(/[^0-9]/g))
            return false;
    } );
    $('.numberonly1').blur(function(){
        var per=$(this).val();
        var per1=$(this).attr('max');
        per1=parseInt(per1);
        
        if(per > per1)
        {
            //$(this).focus();
            toastr.error("Maximum Question is - <b> "+ per1+" </b>");
            $(this).val(per1);
        }
        var type=$(this).attr('data-type');
        var per=$(this).val();
        if(type=="op1")
        {
            $('.txt_op1').val(per);
        }
        else
        {
            $('.txt_op2').val(per);
        }
        txt_chk();
    });
    
    $(".btn_okay").click(function() {
        
        $(this).addClass("d-none");
    });
    $("#book").change(function() {
        
        btn_toggle();
    });
    
    $("#lessonName").change(function() {
        
        btn_toggle();
    });
    $(".fromdate1").change(function() {
        
        btn_toggle();
    });
    $(".exam_duration").keyup(function() {
        
        btn_toggle();
    });
    $(".exam_duration").change(function() {
        
        btn_toggle();
        var exam_time=$('.exam_duration').val();
        if(exam_time > 180)
        {
            toastr.error("Maximum Time is - <b> 180 min </b>");
            $(this).val(180);
        }
        
    });
    
    
    $('.btn_okay').attr('disabled','disabled');
    
    function btn_toggle()
    {
        var exam_time=$('.exam_duration').val();
        var s1=$('#book').val();
        var s2=$('#lessonName').val();
        
        if(exam_time=='')
        {
            exam_time=0
        }
        exam_time=parseInt(exam_time);
        $('.btn_okay').removeClass("d-none");
        
        if(exam_time <= 0 || s1 <= 0 || s2<= 0)
        {
            $('.btn_okay').attr('disabled','disabled');
        }
        else
        {
            $('.btn_okay').removeAttr('disabled');
        }
        
        $('.btn_dpp_view').addClass("d-none");
        
        $('.btn_sn').addClass("d-none");
        $('.btn_final').addClass("d-none");
        $('.tbl_row').addClass("d-none");
        txt_chk();
            
    }
    
    function txt_chk()
    {
        var total1=0;
        
        
        $('.numberonly1').each(function( index ) {
            var txt2=$(this).val();
             txt2=parseInt(txt2);
             total1=total1+txt2;
             //$('.btn_sn').html(txt2);
        });
        
        if(total1==0)
        {
            $('.btn_sn').attr('disabled','disabled');
            $('.btn_final').attr('disabled','disabled');
        }
        else
        {
            $('.btn_sn').removeAttr('disabled');
            $('.btn_final').removeAttr('disabled');
        }
        
    }
    function txt_chk1()
    {
        var txt1=$('.txt_op1').val();
        var txt2=$('.txt_op2').val();
        txt1=parseInt(txt1); txt2=parseInt(txt2);
        
        // alert(txt1);
        // alert(txt2);
        if(txt1==0 && txt2==0)
        {
            $('.btn_sn').attr('disabled','disabled');
            $('.btn_final').attr('disabled','disabled');
        }
        else
        {
            $('.btn_sn').removeAttr('disabled');
            $('.btn_final').removeAttr('disabled');
        }
    }
</script>
<?php
    if(isset($_GET['subject_id']))
    {
        ?>
            <script>
            $('.btn_okay').addClass("d-none");
            $('.btn_sn').removeClass("d-none");
            $('.btn_final').removeClass("d-none");
            txt_chk();
            </script>
        <?php
    }
    else
    {
         ?>
         <script>
             $('.btn_okay').removeClass("d-none");
            $('.btn_sn').addClass("d-none");
            $('.btn_final').addClass("d-none");
            txt_chk();
            </script>
        <?php
        
    }
    if(count($dpp_chk1)==0 && count($dpp_chk)==0)
    {
        
        ?>
         <script>
             $('.dpp_view').addClass("d-none");
            </script>
        <?php
    }
    if($status==1)
    {
        
        ?>
         <script>
             $('.btn_dpp_view1').addClass("d-none");
            </script>
        <?php
    }
    if(count($dpp_chk)>0)
    {
        
        ?>
         <script>
             $('.tbl_row').addClass("d-none");
            </script>
        <?php
    }
?>
   