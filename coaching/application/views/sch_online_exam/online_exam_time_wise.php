<!DOCTYPE html>
<html>
 <?php
 date_default_timezone_set("Asia/Calcutta");   
 ?>   

<head>
        <title>Test Page</title>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <link href="<?= base_url()?>assets/scholarship/CSS/style.css" rel="stylesheet" />
        <link href='https://fonts.googleapis.com/css?family=Roboto' rel='stylesheet' />
        <link href="<?= base_url()?>assets/scholarship/Fonts/flaticon.css" rel="stylesheet" />
        <link href="<?= base_url()?>assets/scholarship/CSS/responsive.css" rel="stylesheet" />
        <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
        <style>
            
            .d-none
            {
                display:none !important;
            }
            button.btn.btn-success {
                background: #2ecf2e;
                color: white;
                padding: 6px;
                margin: 19px;
                border-color: #2ecf2e;
            }
            .test-ques:hover
            {
                font-size: 19px;
                color: #081191 !important;
                font-weight: 700;

            }
            .bg-red
            {
                background: #ff0000;
            }
            .btn {
                border-radius: 4px;
                cursor: pointer;
            }
            .ml-6
            {
                margin-left: 6px;
            }
            td label
            {
                cursor: pointer;
            }
            .slctlnguage_box {
                float: right;
                width: 25%;
            }
            .navbar-brand.home {
                width: 117px;
                float: left;
            }
            label img,.qstndtail-sctnqst img
            {
                display: block;
                padding-left: 31px;
                padding-top: 10px;
            }
            .downpng
            {
                display:none;
            }
            @media only screen and (max-width: 768px)
            {
                .anwrsoptn-qst table tbody tr,
                .anwrsoptn-qst table tbody tr td
                {
                    display: block;
                }
            }
            @media only screen and (max-width: 640px)
            {
                .slctlnguage_box 
                {
                    margin: 0px 0 15px;
                    width: 100% !important;
                }
            }
            @-webkit-keyframes blinker {
                from {opacity: 1.0;}
                to {opacity: 0.3;}
                }
                .blink{
                    text-decoration: blink;
                    -webkit-animation-name: blinker;
                    -webkit-animation-duration: 0.5s;
                    -webkit-animation-iteration-count:infinite;
                    -webkit-animation-timing-function:ease-in-out;
                    -webkit-animation-direction: alternate;
                }

        </style>
        <script>
             $('.questions').addClass('d-none');
        </script>
    </head>
    <body>
        <header class="tstpge_hdr">
            <div class="container mb-4">
                <div class="navbar-header">
                    <a class="navbar-brand home">
                    <img src="<?=base_url()?>upload/favicon/1.png" alt="NTA logo" class="img-responsive">
                        <!-- HENRI CLASSESS -->
                    </a>
                    <div class="profilestudent_box">
                        <div class="profilebox_img">
                            <span class="prfile_sctn"></span>
                        </div>
                        <div class="profiledetail">
                            <div class="name_sctn">
                                <span class="txt_namehdng ">Candidate Name</span>
                                <span class="name_txt">: <?=ucwords($this->session->userdata('name')??'Candidate Name')?></span>
                            </div>
                            <div class="name_sctn">
                                <span class="txt_namehdng">Subject Name</span>
                                <span class="name_txt" >: GENERAL</span>
                            </div>
                            <div class="name_sctn">
                                <span class="txt_namehdng">Timer</span>
                                <?php
                                    $stt=$sch_detail_get[0]['exam_date_time']??0;
                                    if($stt!=0)
                                    {
                                        $start = strtotime($stt);
                                        $end = time();
                                        $mins = ($end - $start)/60;                                        
                                        $mins=round($mins,0);
                                        $mins=round($mins,0)+1;
                                    }
                                    $last_time=date('h:i A', strtotime($sch_detail_get[0]['exam_date_time'].'+'.$sch_detail_get[0]['exam_duration'].' minutes'));
                                    
                                    //echo $mins;
                                    if($mins > $sch_detail_get[0]['exam_duration'])
                                    {
                                        // $mins=0;
                                        // echo "Expired";
                                    }
                                    if($mins < $sch_detail_get[0]['exam_duration'])
                                    {
                                        // $mins=0;
                                        
                                        // echo "Comming Soon";
                                    }
                                    
                                    $total_min=$sch_detail_get[0]['exam_duration']??33;
                                    $total_min=$total_min-$mins;
                                    
                                    $h=sprintf("%02d",$total_min/60);
                                    $min=sprintf("%02d",$total_min%60);
                                    $sec=sprintf("%02d",00);
                                ?>
                                <span class="name_txt">: 
                                    <span class="timer-title time-started t1" title="Question Timer">
                                        <span class="l_hour"><?=$h?></span>:<span class="l_min"><?=$min?></span>:<span class="l_sec"><?=$sec?></span>
                                    </span>
                                </span>
                            </div>
                        </div>
                    </div>
                </div>
               
            </div>
        </header>
        <div class="heading-breadcrumbs">
            <div class="container">
                <div class="sbjctbtn-prt">
                    <span class="txt_main"><?=ucwords($sch_detail_get[0]['name']??'Demo Test ')?></span>
                    <div class="btnsbjct-box" >
                        <?php
                        
                            foreach ($subject_get as $skey => $subname) 
                            {
                                ?>
                                    <button type="button" class="btncls"><?=$subname['subject_name']?></button>
                                <?php
                            }
                            if(isset($subject_get))
                            {
                                if(count($subject_get)==0)
                                {
                                    ?>
                                        <button type="button" class="btncls">All Subject</button>
                                    <?php
                                }
                                
                            }
                            else
                            {
                                ?>
                                    <button type="button" class="btncls">All Subject</button>
                                <?php
                            }
                        ?>
                        
                        
                    </div>
                </div>
                <div class="dwnldbtn_sctn">
                    <span class="dnld-hdng">Download Paper In:</span>
                    <a href="javascript.html" class="btncls dnldbtn">Download</a>
                </div>
                <div class="slctlnguage_box">
                    <span class="txt-slctlnge">Max Time:</span>
                    <span class="txt-slctlnge"><?=$sch_detail_get[0]['exam_duration']??33;?> Min</span><br>
                    <span class="txt-slctlnge ff">Exam Date:</span>
                    <span class="txt-slctlnge"><?=date('d-m-Y h:i A',strtotime($sch_detail_get[0]['exam_date_time']??'33'));?> </span>
                    <select class="selectbox-language d-none">
                        <option>English</option>
                        <option>Hindi</option>
                    </select>
                </div>
            </div>
        </div>
        <div class="testpage-qstbox">
            <div class="container">
                <div class="qstbox-sctn">
                    <div class="lftsctn-qst">
                        <div class="panel-body mb0 questions_area">
                            <?php
                                foreach ($sch_all_ques as $qn => $ques) 
                                {
                                    $qu_time=0;$qu_time_type='min';
                                    $ques_times=explode(',',$sch_detail_get[0]['exam_timer_type']);
                                    foreach ($ques_times as $ques_times_v) 
                                    {
                                        $ti1=explode('-',$ques_times_v);
                                        $ti2=explode('_',$ti1[0]);
                                        $sub_id=$ti2[1];
                                        $time_value=$ti1[1];
                                        $time_type=$ti2[0];
                                        if($sub_id==$ques['subject_id'])
                                        {
                                            $qu_time=$time_value;
                                            $qu_time_type=$time_type;
                                        }
                                        
                                    }
                                    ?>
                                        
                                    
                                        <div class="question-height questions ques_no_<?= ++$qn?> d-none" data-qu_time="<?=$qu_time?>" data-qu_type="<?=$qu_time_type?>">
                                            <div class="hdngsctn-qst">
                                                <h3>Question <?= $qn?>: (<?=$qu_time.$qu_time_type?>) </h3>
                                                <img src="<?= base_url()?>assets/scholarship/Images/down.png" class="downpng" />
                                            </div>
                                            <div class="qstndtail-sctnqst">
                                                <?= $ques['question_name']?>
                                                
                                                <?php

                                                    
                                                ?>
                                            </div>
                                            <div class="anwrsoptn-qst">
                                                <table class="table table-borderless mb0">
                                                    <tbody>
                                                        <tr>
                                                            <?php
                                                                $opts=json_decode($ques['options_name']);
                                                                $r1=rand(100,200);
                                                                $r2=rand(200,300);
                                                                $r3=rand(400,500);
                                                                $r4=rand(600,700);
                                                                //print_r($opts);
                                                            ?>
                                                            <td class="block"> <input type="radio" value="<?= 'opt1:A'?> " name="radiospage<?=$qn?>"class="radiospage<?=$qn?>" id="rOption_1<?=$ques['id'].$r1?>" data-ques-id="<?=$ques['id']?>"> <label for="rOption_1<?=$ques['id'].$r1?>">1 )<?= str_replace('A.','',$opts->opt1)?></label>  </td>
                                                            <td class="block"> <input type="radio" value="<?= 'opt2:B'?> " name="radiospage<?=$qn?>"class="radiospage<?=$qn?>" id="rOption_1<?=$ques['id'].$r2?>" data-ques-id="<?=$ques['id']?>"> <label for="rOption_1<?=$ques['id'].$r2?>">2 ) <?= str_replace('B.','',$opts->opt2)?> </label></td>
                                                            <td class="block"> <input type="radio" value="<?= 'opt3:C'?> " name="radiospage<?=$qn?>"class="radiospage<?=$qn?>" id="rOption_1<?=$ques['id'].$r3?>" data-ques-id="<?=$ques['id']?>"> <label for="rOption_1<?=$ques['id'].$r3?>">3 )<?= str_replace('C.','',$opts->opt3)?>  </label></td>
                                                            <td class="block"> <input type="radio" value="<?= 'opt4:D'?> " name="radiospage<?=$qn?>"class="radiospage<?=$qn?>" id="rOption_1<?=$ques['id'].$r4?>" data-ques-id="<?=$ques['id']?>"> <label for="rOption_1<?=$ques['id'].$r4?>">4 )<?= str_replace('D.','',$opts->opt4)?>  </label></td>
                                                        </tr>
                                                    </tbody>
                                                </table>
                                                <div class="bottom-footranswr">
                                                    <img src="<?= base_url()?>assets/scholarship/Images/up.png" class="downpng" />
                                                </div>
                                            </div>
                                        </div>
                                    <?php
                                }
                            ?>
                            <div style="border-top:1px solid #808080;padding-top:10px;" class="col-md-12 exam_btn">
                                <button class="mb5 full-width btn btn-success btn-save-answer next_btn d-none">Save &amp; Next</button>
                                <button class="mb5 full-width btn btn-success btn-save-answer1 next_btn12 demo-save">Save &amp; Next</button>
                                <button class="mb5 full-width btn btn-warning btn-save-mark-answer d-none">Save &amp; Mark For Review</button>
                                <button class="mb5 full-width btn btn-default btn-reset-answer d-none">Clear Response</button>
                                <button class="mb5 full-width btn btn-primary btn-mark-answer d-none">Mark For Review &amp; Next</button>
                            </div>
                            <div class="tstpagepanel-footer">
                                <div class="tstpagerow">
                                    <div class="col-md-12"> 
                                        <button class="btn btn-success btn-submit-all-answers pull-right">Submit</button>
                                        <a href="javascript:void(0);" class="btn btn-default pull-left back_btn00 d-none"> &lt;&lt; Back </a>
                                        <a href="javascript:void(0);" class="btn btn-default pull-left next_btn00 ml-6 d-none">Next &gt;&gt;</a>
                                    </div>
                                </div>
                            </div>
                            <div class="expend_btn" id="expandBtn">
                                <span></span>
                                
                            </div>
                            
                        </div>
                    </div>
                    <div class="rytsctn-qst right_section">
                        <div class="panel panel-default mb0 legend">
                            <div class="panel-body">
                                <table class="table table-borderless mb0 mark_wapper">
                                    <tbody>
                                        <tr>
                                            <td class="full-width"> <a class="test-ques-stats que-not-attempted lblNotVisited">0</a> Not Visited </td>
                                            <td class="full-width"> <a class="test-ques-stats que-not-answered lblNotAttempted">0</a> Not Answered </td>
                                        </tr>
                                        <tr>
                                            <td class="full-width"> <a class="test-ques-stats que-save lblTotalSaved">0</a> Answered </td>
                                            <td class="full-width"> <a class="test-ques-stats que-mark lblTotalMarkForReview">0</a> Marked for Review </td>
                                        </tr>
                                        <tr>
                                            <td colspan="2"> <a class="test-ques-stats que-save-mark lblTotalSaveMarkForReview">0</a> Answered &amp; Marked for Review (will be considered for evaluation) </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                        <div class="panel panel-default ">
                    <div class="panel-body " style="height:250px;overflow-y:scroll;">
                        <ul class="tstpage-pagination test-questions">
                            <?php
                                foreach ($sch_all_ques as $key => $ques) 
                                {
                                    ?>
                                        <li data-seq="<?= ++$key?>" class="li-ques-show"><a class="test-ques test-ques_<?=$key?> que-not-attempted" href="javascript:void(0);" data-href="page<?= sprintf( '%02d', $key );?>"><?= sprintf( '%02d', $key );?></a></li>
                                    <?php
                                }
                            ?>
                            
                        </ul>
                    </div>
                </div>
                    </div>
                </div>
            </div>
        </div>
        <form action="<?php current_url()?>" method="post" class="sch_test_submit">
            <div class="d-none">
                <input type="hidden" value="<?=$sch_detail_get[0]['scholar_id']??'demosch000'?>" id="scholar_id" name="scholar_id">
                <input type="hidden" value="2" id="back">
                <input type="hidden" value="1" id="next">
                <input type="hidden" value="<?=count($sch_all_ques)?>" id="total_ques" name="total_ques">
                <input type="hidden" value="" id="total_ques_id" name="total_ques_id">
                <input type="hidden" value="" id="total_ans" name="total_ans">

                <input type="hidden" value="<?=count($sch_all_ques)?>" id="total_no_visit" name="total_no_visit">
                <input type="hidden" value="0" id="total_answered" name="total_answered">
                <input type="hidden" value="0" id="total_not_answered" name="total_not_answered">
                <input type="hidden" value="<?=$total_min?>" id="total_time" name="total_time">
            </div>
        </form>
    </body>
    <?php
        $last_time=date('d-m-Y h:i A', strtotime($sch_detail_get[0]['exam_date_time'].'+'.$sch_detail_get[0]['exam_duration'].' minutes'));
        if(strtotime($sch_detail_get[0]['exam_date_time'])<= time() && time() <=strtotime($last_time))
        {
            //echo "v";
        }
        else
        {
            if($mins <=0)
            {
                ?>
                    
                    <script>
                        // $('body').html("<h2> Time <?=($mins*(-1)+1)?> Min Left Exam Start at <?=date('d-m-Y h:i:s A', strtotime($sch_detail_get[0]['exam_date_time']))?><h2>")
                        // $('body').append('<button class="btn btn-success" onclick="location.reload();"> Refresh Now</button>')
                    </script>
                <?php
            }
            else
            {
                ?>
                    <script>
                        //$('body').html("<h2> Exam Expired At <?=date('d-m-Y h:i A', strtotime($sch_detail_get[0]['exam_date_time'].'+'.$sch_detail_get[0]['exam_duration'].' minutes'))?><h2>")
                    </script>
                <?php
            }
        }
    ?>
    <script>
        $('.questions').addClass('d-none');
        $('.questions').first().removeClass('d-none');
        var total_ques=$('#total_ques').val();
        total_ques=parseInt(total_ques);
        function ques_show(qn)
        {
            $('.questions').addClass('d-none');
            $('.questions_area .ques_no_'+qn).removeClass('d-none');
           
        }
        $('.li-ques-show1').click(function(){
            var q_sn=$(this).attr("data-seq");
            ques_show(q_sn);
            $('#next').val(q_sn);
            $('#back').val(q_sn);
            
        });
        $('.next_btn').click(function(){
           
            var next_qn=$('#next').val();
            
            next_qn=parseInt(next_qn)+1;
            if(total_ques >= next_qn)
            {
                ques_show(next_qn);
                $('#next').val(next_qn);
                $('#back').val(next_qn);
            }
            else
            {
                $('#next').val(next_qn);
            }
            
            
        });
        $('.back_btn').click(function(){
           
            var back_qn=$('#back').val();
            
            back_qn=parseInt(back_qn)-1;
            if(back_qn>0)
            {
                ques_show(back_qn);
                $('#back').val(back_qn);
                $('#next').val(back_qn);
            }         
            
           
        });
        $('.btn-save-answer').click(function(){
            
            var next_qn=$('#next').val();
            var curr_qn=next_qn-1;
            var no_ans=0;
            // if((next_qn)==total_ques)
            // {
            //     curr_qn=next_qn;
            // }
            // alert(curr_qn);
            // alert(next_qn);
            $(".radiospage"+curr_qn).each(function() {
                var chk_ans=$(this).is(":checked");
                var pre_ans_chk=$('.test-ques_'+curr_qn).hasClass('que-save');
                //alert(pre_ans_chk);
                if(chk_ans && !pre_ans_chk)
                {
                    $('.test-ques_'+curr_qn).addClass('que-save');
                    $('.test-ques_'+curr_qn).removeClass('que-not-answered');
                    var ques_id=$(this).attr("data-ques-id");
                    var ans_id=$(this).val();
                    //alert(ques_id);
                    var total_ques_id=$('#total_ques_id').val();
                    var total_ans=$('#total_ans').val();
                    if(total_ques_id=='')
                    {
                        $('#total_ques_id').val(ques_id);
                    }
                    else
                    {
                        $('#total_ques_id').val(total_ques_id+',,'+ques_id);
                    }
                    if(total_ans=='')
                    {
                        $('#total_ans').val(ans_id);
                    }
                    else
                    {
                        $('#total_ans').val(total_ans+',,'+ans_id);
                    }
                    no_ans=no_ans+1;
                }
                
            });
            if(no_ans==0)
            {
                $('.test-ques_'+curr_qn).addClass('que-not-answered');
                var not_give_ans=$('#total_not_answered').val();
                //$('#total_not_answered').val(parseInt(not_give_ans)+1);
                //not_give_ans_get();
                
            }
            //var total_ans=$('#total_ans').val();
            var total_give_ans=$('#total_ques_id').val();
            if(total_give_ans!='')
            {
                total_give_ans=$('#total_ques_id').val().split(',,');
                $('#total_answered').val(total_give_ans.length);
            }

            
            var chkallnovist=$('#total_no_visit').val();
            var not_give_ans=parseInt($('#total_not_answered').val());
            var give_ans=parseInt($('#total_answered').val());
            if(chkallnovist > 0)
            {
                
                var no_visit_ques=total_ques-(not_give_ans+give_ans);
                $('#total_no_visit').val(no_visit_ques);
                $('.lblNotVisited').html(no_visit_ques);
                $('.lblTotalSaved').html(give_ans);
            }
            not_give_ans_get();
            
            one_ques_timer();
        });
       
        function not_give_ans_get()
        {
            $('.que-save').removeClass('que-not-answered');
            var nogive=$(".test-questions .que-not-answered").length;
            //alert(nogive);
            $('#total_not_answered').val(nogive);
            $('.lblNotAttempted').html(nogive);
            var not_give_ans=parseInt($('#total_not_answered').val());
            var give_ans=parseInt($('#total_answered').val());
            var no_visit_ques=total_ques-(not_give_ans+give_ans);
            $('#total_no_visit').val(no_visit_ques);
            $('.lblNotVisited').html(no_visit_ques);
        }
        $('.btn-submit-all-answers').click(function(){
            $('.sch_test_submit').submit();
        });
        function one_ques_timer()
        {
            var next_qn=$('#next').val();
            
            var curr_qn=next_qn;
            if(curr_qn<=0)
            {
                curr_qn=1;
            }
            if(total_ques < next_qn)
            {
                curr_qn=total_ques;
            }
            var clschk=$('.questions_area .ques_no_'+curr_qn).hasClass('d-none');
            var timevalue=$('.questions_area .ques_no_'+curr_qn).attr('data-qu_time');
            var timeType=$('.questions_area .ques_no_'+curr_qn).attr('data-qu_type');
            clearInterval(timer);
            $('.l_hour').html('00');
            $('.l_min').html('00');
            $('.l_sec').html('00');
            timevalue=parseInt(timevalue);

            $('.t1').removeClass('bg-red');
            $('.t1').removeClass('blink');
            if(timeType=='min')
            {
                timevalue=parseInt(timevalue)-1;
                $('.l_min').html(timevalue);
                $('.l_sec').html('59');
                t=59;
            }
            else
            {
                
                $('.l_min').html('00');
                $('.l_sec').html(timevalue);
                t=timevalue;
            }
            
            //$('.ff').html(curr_qn+timevalue+timeType);
            timer=setInterval(exam_timer, 1000);
            //alert(timeType);
        }
        setTimeout(() => {
            one_ques_timer();
        }, 1);
        //one_ques_timer();
        var timer;
        var t=00;
        var tmin="<?=$total_min?>";
        tmin=parseInt(tmin);
        
        function exam_timer() 
        {
            $('.l_sec').html(padLeft(t,2));
            var min=$('.l_min').html();
            var hour=$('.l_hour').html();
            min=parseInt(min);
            hour=parseInt(hour);
            if(hour<=0 && min<=0 && (t==0 ||t==60))
            {
                
                var next_qn=$('#next').val();            
                
                if(total_ques < next_qn)
                {
                    alert('Time Up');
                    $('.t1').addClass('bg-red');
                    $('.l_sec').html('00');
                    $('.l_min').html('00');
                    myStop();
                }
                
                $('.btn-save-answer').click();
            }
            
            if(min <= 0)
            {
                hour=parseInt(hour)-1;
                $('.l_hour').html(padLeft(hour,2));
                if(hour <= 0 && min <=0)
                {
                    $('.l_min').html('00');
                }
                else
                {
                    $('.l_min').html('59');
                }
                if(tmin=='ll')
                {
                    if(tmin >=60)
                    {
                        $('.l_min').html('59');
                        tmin='';
                    }
                }
                //swal("Time Up", "Flash Sale Closed !", "error");  
                //myStop();
            }
            var min=$('.l_min').html();
            var hour=$('.l_hour').html();
            min=parseInt(min);
            hour=parseInt(hour);

            if(hour <= 0)
            {
                $('.l_hour').html('00');

                if(min <= 0 && t <=21)
                {
                    //alert(min);
                    $('.t1').addClass('bg-red');
                    $('.t1').addClass('blink');
                    
                }

            }
            if(t==0)
            {
                min=parseInt(min)-1;
                $('.l_min').html(padLeft(min,2));
                t=59;
                
                
            }
            
            --t;
        }
        function myStop() 
        {
            clearInterval(timer);
            $('.sch_test_submit').submit();
            //setTimeout(back, 1500);
        }
        
        function padLeft(nr, n, str){
            return Array(n-String(nr).length+1).join(str||'0')+nr;
        }
        $('.demo-save').click(function(){
            var h1=$('.t1 .l_hour').html();
            var h2=$('.t1 .l_min').html()
            var h3=$('.t1 .l_sec').html()
            alert('Time - '+h1+':'+h2+':'+h3);
        });
       
        // window.onbeforeunload = function () {
        // // This will happen before leaving the page
        // return 'Are you sure you want to leave?';
        // }
        var tab=0;
        document.addEventListener("visibilitychange", function() {
            
            alert('Your Scholarship Exam Auto Submit Tab Change !');
             $('.sch_test_submit').submit();
            ++tab;
        });
        $(document).on("keydown", function(e) {
            if(e.ctrlKey && e.which == 82) {
                e.preventDefault();
            }
        });
    </script>
    <?php
        if($this->session->flashdata('success'))
        {
            ?>
                <script>
                    alert("<?php   echo $this->session->flashdata('success')??'ddd'; ?>")
                    $('body').html("<h2><?php   echo $this->session->flashdata('success')??'ddd'; ?><h2>")
                </script>
            <?php
        }
        if($this->session->flashdata('error'))
        {
            ?>
                <script>
                    alert("<?php   echo $this->session->flashdata('error')??'ddd'; ?>")
                </script>
            <?php
        }
    ?>
   
</html>
