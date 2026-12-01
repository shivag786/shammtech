<!DOCTYPE html>
<html lang="en">
<?php
 date_default_timezone_set("Asia/Calcutta");  
 ?>   
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>DPP ANSWER KEY</title>
    <link rel="icon" type="image/png" href="<?=base_url()?>assets/logo.png">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.11.2/css/all.min.css" rel="stylesheet">
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
    <style type="text/css">
        * {
            margin: 0;
            padding: 0;
            text-indent: 0;
        }
        .d-none
        {
            display:none !important;
        }
        .text-success
        {
            color:green !important;
        }
        .text-danger
        {
            color:red !important;
        }
        .s1 {
            color: #252525;
            font-family: Arial, sans-serif;
            font-style: normal;
            font-weight: normal;
            text-decoration: none;
            font-size: 10.5pt;
        }

        .s2 {
            color: #00B04F;
            font-family: Arial, sans-serif;
            font-style: normal;
            font-weight: normal;
            text-decoration: none;
            font-size: 20pt;
        }

        a {
            color: black;
            font-family: Arial, sans-serif;
            font-style: normal;
            font-weight: normal;
            text-decoration: none;
            font-size: 57pt;
        }

        .s3 {
            color: #000000;
            font-family: Arial, sans-serif;
            font-style: normal;
            font-weight: normal;
            text-decoration: none;
            font-size: 1rem;
        }

        p {
            color: #000000;
            font-family: Arial, sans-serif;
            font-style: normal;
            font-weight: bold;
            text-decoration: none;
            font-size: 1rem;
            margin: 0pt;
        }

        .s4 {
            color: #252525;
            font-family: Arial, sans-serif;
            font-style: normal;
            font-weight: bold;
            text-decoration: none;
            font-size: 1rem;
            vertical-align: 3pt;
        }

        .s5 {
            color: #252525;
            font-family: "Nirmala UI", sans-serif;
            font-style: normal;
            font-weight: bold;
            text-decoration: none;
            font-size: 1rem;
        }

        .s6 {
            color: #252525;
            font-family: Arial, sans-serif;
            font-style: normal;
            font-weight: bold;
            text-decoration: none;
            font-size: 1rem;
        }

        .s7 {
            color: #252525;
            font-family: Arial, sans-serif;
            font-style: normal;
            font-weight: bold;
            text-decoration: none;
            font-size: 1rem;
            vertical-align: 2pt;
        }

        .s8 {
            color: #252525;
            font-family: "Times New Roman", serif;
            font-style: normal;
            font-weight: normal;
            text-decoration: none;
            font-size: 1rem;
        }

        .s9 {
            color: #F61717;
            font-family: Arial, sans-serif;
            font-style: normal;
            font-weight: normal;
            text-decoration: none;
            font-size: 1rem;
            display: inline-flex;
        }
        .s9>p 
        {
            color: #F61717;
        }
        .s10 {
            color: black;
            font-family: "Times New Roman", serif;
            font-style: normal;
            font-weight: normal;
            text-decoration: none;
            font-size: 10pt;
        }

        .s11 {
            color: #40C64A;
            font-family: Arial, sans-serif;
            font-style: normal;
            font-weight: normal;
            text-decoration: none;
            font-size: 1rem;
            display: inline-flex;
        }
        .s11>p 
        {
            color: #40c693;
        }
        .s12 {
            color: #252525;
            font-family: Arial, sans-serif;
            font-style: normal;
            font-weight: normal;
            text-decoration: none;
            font-size: 1rem;
            
        }

        .s13 {
            color: #252525;
            font-family: "Times New Roman", serif;
            font-style: normal;
            font-weight: normal;
            text-decoration: underline;
            font-size: 1rem;
        }

        .s14 {
            color: #F61717;
            font-family: "Nirmala UI", sans-serif;
            font-style: normal;
            font-weight: normal;
            text-decoration: none;
            font-size: 1rem;
        }

        .s15 {
            color: #40C64A;
            font-family: "Nirmala UI", sans-serif;
            font-style: normal;
            font-weight: normal;
            text-decoration: none;
            font-size: 1rem;
        }

        .s16 {
            color: #F51717;
            font-family: Arial, sans-serif;
            font-style: normal;
            font-weight: normal;
            text-decoration: none;
            font-size: 1rem;
        }

        .s17 {
            color: #F51717;
            font-family: "Nirmala UI", sans-serif;
            font-style: normal;
            font-weight: normal;
            text-decoration: none;
            font-size: 1rem;
        }

        .s18 {
            color: #252525;
            font-family: "Times New Roman", serif;
            font-style: normal;
            font-weight: normal;
            text-decoration: none;
            font-size: 1rem;
            vertical-align: -2pt;
        }

        .s19 {
            color: #40C64A;
            font-family: Arial, sans-serif;
            font-style: normal;
            font-weight: normal;
            text-decoration: none;
            font-size: 1rem;
            vertical-align: -2pt;
        }

        .s20 {
            color: #F51717;
            font-family: Arial, sans-serif;
            font-style: normal;
            font-weight: normal;
            text-decoration: none;
            font-size: 1rem;
            vertical-align: -2pt;
        }

        .s21 {
            color: #252525;
            font-family: "Nirmala UI", sans-serif;
            font-style: normal;
            font-weight: bold;
            text-decoration: none;
            font-size: 1rem;
            vertical-align: -1pt;
        }

        table,
        tbody {
            vertical-align: top;
            overflow: visible;
        }
    </style>
    <style>
        .mb-4
        {
            margin-bottom: 4rem;
        }
        body
        {
            width:100%;
        }
        .container
        {
            margin:auto 10px;
        }
        .td-border
        {
            border:2px solid gray; 

        }
        .text-center
        {
            text-align:center !important;
        }
        .td-border table {
            padding: 0px 10px;
        }
        .w-100
        {
            width:100%;
        }
        span.correct_ans {
            color: #1fc25b;
        }
        span.wrong_ans {
            color: #f61717;
        }
        a {
            color: black;
            font-family: Arial, sans-serif;
            font-style: normal;
            font-weight: normal;
            text-decoration: none;
            font-size: 33px;
        }
        .s1 {
            color: #252525;
            font-family: Arial, sans-serif;
            font-style: normal;
            font-weight: normal;
            text-decoration: none;
            font-size: 10.5pt;
            padding-left: 11px;
        }
        .s12
        {
            padding-left: 65% !important;
        }
        .test-info tr td
        {
            padding: 5px;
        }
        div.solutions
        {
            padding-left: 10px;
            color: black;
            border: 2px solid #393185;
            width: 40%;
            border-radius: 3px;
        }
        p img
        {
            display: block;
        }
        span img
        {
            display: block;
            padding-left: 27px;
            padding-top: 11px;
        }
        .btn-back,.btn-home
        {
            background: red;
            color: #fff;
            border: 1px solid #f63333;
            border-radius: 4px;
            padding: 6px;
            font-weight: bold;
            font-size: 16px;
            text-transform: uppercase;
            margin-left: 11px;
            cursor: pointer;
        }
        .btn-back:hover,.btn-home:hover
        {
            border: 2px solid #414346;
        }
        .btn-home
        {
            background: green;
            border: 1px solid  #397f39;
        }
        td.td-border>p {
            padding-left: 13px;
        }
        img 
        {
            max-width: 80% !important;
            height: auto !important;
            padding: 1px 12px;
        }
        .td-d-flex
        {
            display:flex;
        }
        @media screen and (max-width: 768px)
        {
            .s12
            {
                padding-left: 25% !important;
                font-size: 12px;
            }
            .s5
            {
                font-size: 13px;
            }
            div.solutions
            {
                width:auto;
            }
        }
    </style>
    <style>
        .frac {
            display: inline-block;
            position: relative;
            vertical-align: middle;
            letter-spacing: 0.001em;
            text-align: center;
            top: -14px;
            left: 21px;
        }
    
        .frac>span {
            display: block;
            padding: 0.1em;
        }
    
        .frac span.bottom {
            border-top: thin solid black;
        }
    
        .frac span.symbol {
            display: none;
        }
    
        .matrix {
            position: relative;
        }
    
        .matrix:before,
        .matrix:after {
            content: "";
            position: absolute;
            top: 0;
            border: 1px solid #000;
            width: 6px;
            height: 100%;
        }
    
        .matrix:before {
            left: -6px;
            border-right: 0px;
        }
    
        .matrix:after {
            right: -6px;
            border-left: 0px;
        }
    
        .matrix td {
            padding: 5px;
            text-align: center;
    
        }
        .formula {
            font-size: 24px;
            line-height: 1.6;
            display: inline-block;
            /* flex-direction: column;
            align-items: center; */
        }
        .fraction {
            display: inline-flex;
            flex-direction: column;
            align-items: center;
            position: relative;
            font-size: 24px;
        }
        .fraction::before {
            content: "";
            border-top: 1px solid black;
            width: 100%;
            position: absolute;
            top: 50%;
            left: 0;
        }
        .fraction > span {
            display: block;
            text-align: center;
        }
        .sqrt {
            display: inline-block;
            border-top: 1px solid black;
            padding-left: 5px;
            margin-left: 5px;
            position: relative;
        }
        .sqrt::before {
            content: "√";
            position: absolute;
            left: -15px;
            top: -6px;
            font-size: 28px;
        }
        .brackets {
            display: inline-block;
            vertical-align: middle;
        }
        .w3-large>tbody {
    vertical-align: middle;
}
    </style>
</head>
<?php
$right_img="data:image/jpg;base64,/9j/4AAQSkZJRgABAQEAYABgAAD/2wBDAAMCAgMCAgMDAwMEAwMEBQgFBQQEBQoHBwYIDAoMDAsKCwsNDhIQDQ4RDgsLEBYQERMUFRUVDA8XGBYUGBIUFRT/2wBDAQMEBAUEBQkFBQkUDQsNFBQUFBQUFBQUFBQUFBQUFBQUFBQUFBQUFBQUFBQUFBQUFBQUFBQUFBQUFBQUFBQUFBT/wAARCAAQABMDASIAAhEBAxEB/8QAHwAAAQUBAQEBAQEAAAAAAAAAAAECAwQFBgcICQoL/8QAtRAAAgEDAwIEAwUFBAQAAAF9AQIDAAQRBRIhMUEGE1FhByJxFDKBkaEII0KxwRVS0fAkM2JyggkKFhcYGRolJicoKSo0NTY3ODk6Q0RFRkdISUpTVFVWV1hZWmNkZWZnaGlqc3R1dnd4eXqDhIWGh4iJipKTlJWWl5iZmqKjpKWmp6ipqrKztLW2t7i5usLDxMXGx8jJytLT1NXW19jZ2uHi4+Tl5ufo6erx8vP09fb3+Pn6/8QAHwEAAwEBAQEBAQEBAQAAAAAAAAECAwQFBgcICQoL/8QAtREAAgECBAQDBAcFBAQAAQJ3AAECAxEEBSExBhJBUQdhcRMiMoEIFEKRobHBCSMzUvAVYnLRChYkNOEl8RcYGRomJygpKjU2Nzg5OkNERUZHSElKU1RVVldYWVpjZGVmZ2hpanN0dXZ3eHl6goOEhYaHiImKkpOUlZaXmJmaoqOkpaanqKmqsrO0tba3uLm6wsPExcbHyMnK0tPU1dbX2Nna4uPk5ebn6Onq8vP09fb3+Pn6/9oADAMBAAIRAxEAPwD9M7nxzotl4hj0Oa+jj1KQZWFjjPoM+teGftBfH6DTdaXwfo04n1BmVJ0hYFmY9IwPx5qr+1d8Fta8QPB4r8M6jJZXkBU3QVyMBfuup7Y71x37Iv7O86+L9R8feJ5V1S6WRhaSs3mCSU/flz3x0z65r5/EYqtUxH1FQavrzdOX/PofLYnFYqtif7PjTavrzdOX/PoehaR+z1rup6ZbXV9r8mnXUyB5LWFcrET/AA9fTr75or6LwKK9WOFoxSVj2I5fh4pLl/Fn/9kA";
$wrong_img="data:image/jpg;base64,/9j/4AAQSkZJRgABAQEAYABgAAD/2wBDAAMCAgMCAgMDAwMEAwMEBQgFBQQEBQoHBwYIDAoMDAsKCwsNDhIQDQ4RDgsLEBYQERMUFRUVDA8XGBYUGBIUFRT/2wBDAQMEBAUEBQkFBQkUDQsNFBQUFBQUFBQUFBQUFBQUFBQUFBQUFBQUFBQUFBQUFBQUFBQUFBQUFBQUFBQUFBQUFBT/wAARCAAQABIDASIAAhEBAxEB/8QAHwAAAQUBAQEBAQEAAAAAAAAAAAECAwQFBgcICQoL/8QAtRAAAgEDAwIEAwUFBAQAAAF9AQIDAAQRBRIhMUEGE1FhByJxFDKBkaEII0KxwRVS0fAkM2JyggkKFhcYGRolJicoKSo0NTY3ODk6Q0RFRkdISUpTVFVWV1hZWmNkZWZnaGlqc3R1dnd4eXqDhIWGh4iJipKTlJWWl5iZmqKjpKWmp6ipqrKztLW2t7i5usLDxMXGx8jJytLT1NXW19jZ2uHi4+Tl5ufo6erx8vP09fb3+Pn6/8QAHwEAAwEBAQEBAQEBAQAAAAAAAAECAwQFBgcICQoL/8QAtREAAgECBAQDBAcFBAQAAQJ3AAECAxEEBSExBhJBUQdhcRMiMoEIFEKRobHBCSMzUvAVYnLRChYkNOEl8RcYGRomJygpKjU2Nzg5OkNERUZHSElKU1RVVldYWVpjZGVmZ2hpanN0dXZ3eHl6goOEhYaHiImKkpOUlZaXmJmaoqOkpaanqKmqsrO0tba3uLm6wsPExcbHyMnK0tPU1dbX2Nna4uPk5ebn6Onq8vP09fb3+Pn6/9oADAMBAAIRAxEAPwD7O/aEv/HXws0668caBq9vdafYkz3dhfzCNWizyq5O0nHAxg+mTwcr4MfGvX/2qGuLnSnTwp4WsAkV2I5lfUJ5iuSo/wCecfPDYyccVzXxZ8I+IPj7+05pfg/W/Ot/h3oqfa3tos7L2RQrfvD6EsFHsG7mvX/EXw4TwF410rxl4S09Lcu0Wn6vp9nGFW5tiQquFA+9GcHP90H0rxI+0lWnODfInZr82uy8up+i1PqdDAUcPWjF4mUOaMklaKfwxlrZyaTs2vdbS13Xa/8ACtdI7yakT3P9q3XP/kSiun8wUV7PLHsfA/WKv87+8//Z";
$schid=$sch_detail_get[0]['dpp_name'];
$uid=$_SESSION['userId']??$uid??0;
$roll_no=$this->db->query("select * from student_dpp_ques_ans_user where user_id='$uid' and dpp_name_id='$schid'")->result_array();
$user_info=$this->db->query("select * from users where ID='$uid' ORDER BY Id DESC")->result_array();
?>
<body>
    
    <div class="container" style="margin-bottom:2rem;">
        <p style="text-indent: 0pt;text-align: left;"><br ></p>
        <p style="text-indent: 0pt;text-align: left;"><br ></p>
        <table style="border-collapse:collapse;margin-left:8.44854pt " cellspacing="0" class="test-info">
            
            <tr style="height:12pt">
                <td
                    style="width:121pt;border-top-style:solid;border-top-width:1pt;border-top-color:#2B2B2B;border-left-style:solid;border-left-width:1pt;border-left-color:#2B2B2B;border-bottom-style:solid;border-bottom-width:1pt;border-bottom-color:#2B2B2B;border-right-style:solid;border-right-width:1pt;border-right-color:#2B2B2B">
                    <p class="s1" style="text-indent: 0pt;line-height: 11pt;text-align: left;">Participant Id</p>
                </td>
                <td
                    style="width:217pt;border-top-style:solid;border-top-width:1pt;border-top-color:#2B2B2B;border-left-style:solid;border-left-width:1pt;border-left-color:#2B2B2B;border-bottom-style:solid;border-bottom-width:1pt;border-bottom-color:#2B2B2B;border-right-style:solid;border-right-width:1pt;border-right-color:#808080">
                    <p class="s1" style="text-indent: 0pt;line-height: 11pt;text-align: left;"><?=$sch_detail_get[0]['dpp_name']??'N/A'?></p>
                </td>
            </tr>
            <tr style="height:12pt">
                <td
                    style="width:121pt;border-top-style:solid;border-top-width:1pt;border-top-color:#2B2B2B;border-left-style:solid;border-left-width:1pt;border-left-color:#2B2B2B;border-bottom-style:solid;border-bottom-width:1pt;border-bottom-color:#2B2B2B;border-right-style:solid;border-right-width:1pt;border-right-color:#2B2B2B">
                    <p class="s1" style="text-indent: 0pt;line-height: 11pt;text-align: left;">Participant Name</p>
                </td>
                <td
                    style="width:121pt;border-top-style:solid;border-top-width:1pt;border-top-color:#2B2B2B;border-left-style:solid;border-left-width:1pt;border-left-color:#2B2B2B;border-bottom-style:solid;border-bottom-width:1pt;border-bottom-color:#2B2B2B;border-right-style:solid;border-right-width:1pt;border-right-color:#2B2B2B">
                    <p class="s1" style="text-indent: 0pt;line-height: 11pt;text-align: left;"><?=ucwords($_SESSION['name']??$user_info[0]['name'])?></p>
                </td>
            </tr>
            
            
            <tr style="height:12pt">
                <td
                    style="width:121pt;border-top-style:solid;border-top-width:1pt;border-top-color:#2B2B2B;border-left-style:solid;border-left-width:1pt;border-left-color:#2B2B2B;border-bottom-style:solid;border-bottom-width:1pt;border-bottom-color:#2B2B2B;border-right-style:solid;border-right-width:1pt;border-right-color:#2B2B2B">
                    <p class="s1" style="text-indent: 0pt;line-height: 11pt;text-align: left;">Test Date</p>
                </td>
                <td
                    style="width:217pt;border-top-style:solid;border-top-width:1pt;border-top-color:#2B2B2B;border-left-style:solid;border-left-width:1pt;border-left-color:#2B2B2B;border-bottom-style:solid;border-bottom-width:1pt;border-bottom-color:#2B2B2B;border-right-style:solid;border-right-width:1pt;border-right-color:#808080">
                    <p class="s1" style="text-indent: 0pt;line-height: 11pt;text-align: left;"><?=date('d-m-Y', strtotime($sch_detail_get[0]['exam_date']))?></p>
                </td>
            </tr>
            <tr style="height:12pt" class="d-none">
                <td
                    style="width:121pt;border-top-style:solid;border-top-width:1pt;border-top-color:#2B2B2B;border-left-style:solid;border-left-width:1pt;border-left-color:#2B2B2B;border-bottom-style:solid;border-bottom-width:1pt;border-bottom-color:#2B2B2B;border-right-style:solid;border-right-width:1pt;border-right-color:#2B2B2B">
                    <p class="s1" style="text-indent: 0pt;line-height: 11pt;text-align: left;">Test Time</p>
                </td>
                <td
                    style="width:217pt;border-top-style:solid;border-top-width:1pt;border-top-color:#2B2B2B;border-left-style:solid;border-left-width:1pt;border-left-color:#2B2B2B;border-bottom-style:solid;border-bottom-width:1pt;border-bottom-color:#2B2B2B;border-right-style:solid;border-right-width:1pt;border-right-color:#808080">
                    <p class="s1" style="text-indent: 0pt;line-height: 11pt;text-align: left;"><?=date('h:i A', strtotime($sch_detail_get[0]['exam_date_time']))?> - <?=date('h:i A', strtotime($sch_detail_get[0]['exam_date_time'].'+'.$sch_detail_get[0]['exam_duration'].' minutes'));?></p>
                </td>
            </tr>
            <tr style="height:12pt">
                <td
                    style="width:121pt;border-top-style:solid;border-top-width:1pt;border-top-color:#2B2B2B;border-left-style:solid;border-left-width:1pt;border-left-color:#2B2B2B;border-bottom-style:solid;border-bottom-width:1pt;border-bottom-color:#2B2B2B;border-right-style:solid;border-right-width:1pt;border-right-color:#2B2B2B">
                    <p class="s1" style="text-indent: 0pt;line-height: 11pt;text-align: left;">Test Name</p>
                </td>
                <td
                    style="width:217pt;border-top-style:solid;border-top-width:1pt;border-top-color:#2B2B2B;border-left-style:solid;border-left-width:1pt;border-left-color:#2B2B2B;border-bottom-style:solid;border-bottom-width:1pt;border-bottom-color:#2B2B2B;border-right-style:solid;border-right-width:1pt;border-right-color:#808080">
                    <p class="s1" style="text-indent: 0pt;line-height: 11pt;text-align: left;"><?=ucwords($sch_detail_get[0]['dpp_name'])?></p>
                </td>
            </tr>
            
            
            <tr style="height:12pt">
                <td
                    style="width:121pt;border-top-style:solid;border-top-width:1pt;border-top-color:#2B2B2B;border-left-style:solid;border-left-width:1pt;border-left-color:#2B2B2B;border-bottom-style:solid;border-bottom-width:1pt;border-bottom-color:#808080;border-right-style:solid;border-right-width:1pt;border-right-color:#2B2B2B">
                    <p class="s1" style="text-indent: 0pt;line-height: 11pt;text-align: left;">Marks Obtained</p>
                </td>
                <td
                    style="width:217pt;border-top-style:solid;border-top-width:1pt;border-top-color:#2B2B2B;border-left-style:solid;border-left-width:1pt;border-left-color:#2B2B2B;border-bottom-style:solid;border-bottom-width:1pt;border-bottom-color:#808080;border-right-style:solid;border-right-width:1pt;border-right-color:#808080">
                    <p class="s1 lbl_marks" style="text-indent: 0pt;line-height: 11pt;text-align: left;">00</p>
                </td>
            </tr>
            
        </table>
        <br>
        <a class=" btn-back btn_load" href="<?=base_url()?>home/student_dpp_list">Back</a>
        <p style="text-indent: 0pt;text-align: left;"><br ></p>
        <p style="text-indent: 0pt;text-align: left;">
            <span>
                <table class="w-100">
                    <tr>
                        <td class="text-center">
                            <img width="170" height="auto" src="<?=base_url()?>upload/logo/1.png">
                        </td>
                    </tr>
                </table>
            </span>
        </p>
        <p style="text-indent: 0pt;text-align: left;" >
        <p style="text-indent: 0pt;text-align: left;" >
        <p style="text-indent: 0pt;text-align: left;" >
        <!--<p style="text-indent: 0pt;line-height: 11pt;text-align: center;"><a-->
        <!--        href="http://www.henriclasses.com/">www.henriclasses.com</a></p>-->
        <p style="text-indent: 0pt;text-align: left;" >
        <p class="s3" style="padding-top: 4pt;padding-left: 10pt;text-indent: 0pt;text-align: left;">Section : Test <b><?=ucwords($sch_detail_get[0]['dpp_name'])?></b></p>
        <p style="text-indent: 0pt;text-align: left;"><br ></p>
        <table style="border-collapse:collapse;    width: 100%;" cellspacing="0" class="w-1001">
            
            <?php
                // print_r($sch_all_ques);
                // die();
                $sch_id=$sid;
                foreach ($sch_all_ques as $qn => $ques) 
                {
                    $opts=json_decode($ques['options_name']);
                    $qid=$ques['id'];
                    $uid=$_SESSION['userId']??$uid??0;
                    $vtid=$ques['varient_type_id'];
                    ?>
                        <tr >
                            <td
                                class="td-border">
                                <p class="s5"
                                    style="padding-top: 4pt;padding-left: 26pt;text-indent: -19pt;line-height: 129%;text-align: left;">
                                    Ques. <?= ++$qn?>- <?= preg_replace('/\b\d{1,9}\.\s*/', '', $ques['question_name']); ?>
                                </p>
                                <?php
                                    if($ques['varient_value']=='options')
                                    {
                                        ?>
                                        
                                       
                                            <p class="s7" style="padding-top: 16px;padding-left: 5pt;text-indent: 0pt;text-align: left;"> <span>
                                                    <table >
                                                        <tr>
                                                            <td class="td-d-flex">
                                                                <?php
                                                                    if(rtrim(str_replace('Ans: ','',$ques['answer']),' ')=='A' || rtrim(str_replace('Ans : ','',$ques['answer']),' ')=='A' || $ques['answer']=='opt1')
                                                                    {
                                                                        $correct_opt="opt1";
                                                                        ?>
                                                                            <img width="19" height="16" src="<?=$right_img?>" >
                                                                            <span class="s11">1. <?= $opts->opt1?></span>
                                                                        <?php
                                                                    
                                                                    }
                                                                    else
                                                                    {
                                                                        ?>
                                                                            <img width="18" height="16" src="<?=$wrong_img?>" >
                                                                            <span class="s9">1. <?= $opts->opt1?></span>
                                                                        <?php
                                                                    }
                                                                ?>  
                                                            </td>
                                                        </tr>
                                                    </table>
                                                </span><span class="s8"> </span></p>
                                            <p class="s10" style="padding-top: 6pt;padding-left: 33pt;text-indent: 0pt;text-align: left;"><span>
                                                    <table >
                                                        <tr>
                                                            <td class="td-d-flex">
                                                                <?php
                                                                    if(rtrim(str_replace('Ans: ','',$ques['answer']),' ')=='B' || rtrim(str_replace('Ans : ','',$ques['answer']),' ')=='B' || $ques['answer']=='opt2')
                                                                    {
                                                                        $correct_opt="opt2";
                                                                        ?>
                                                                            <img width="19" height="16" src="<?=$right_img?>" >
                                                                            <span class="s11">2. <?= $opts->opt2?></span>
                                                                        <?php
                                                                    
                                                                    }
                                                                    else
                                                                    {
                                                                        ?>
                                                                            <img width="18" height="16" src="<?=$wrong_img?>" >
                                                                            <span class="s9">2. <?= $opts->opt2?></span>
                                                                        <?php
                                                                    }
                                                                ?>    
                                                            
                                                                
                                                            </td>
                                                        </tr>
                                                    </table>
                                                </span> </p>
                                            <p class="s10" style="padding-top: 6pt;padding-left: 33pt;text-indent: 0pt;text-align: left;"><span>
                                                    <table >
                                                        <tr>
                                                            <td class="td-d-flex">
                                                                <?php 
                                                                
                                                                    if(rtrim(str_replace('Ans: ','',$ques['answer']),' ')=='C' || rtrim(str_replace('Ans : ','',$ques['answer']),' ')=='C' || $ques['answer']=='opt3')
                                                                    {
                                                                        $correct_opt="opt3";
                                                                        ?>
                                                                            <img width="19" height="16" src="<?=$right_img?>" >
                                                                            <span class="s11">3. <?= $opts->opt3?></span>
                                                                        <?php
                                                                    
                                                                    }
                                                                    else
                                                                    {
                                                                        ?>
                                                                            <img width="18" height="16" src="<?=$wrong_img?>" >
                                                                            <span class="s9">3. <?= $opts->opt3?></span>
                                                                        <?php
                                                                    }
                                                                ?>    
                                                            </td>
                                                        </tr>
                                                    </table>
                                                </span> </p>
                                            <p class="s10" style="padding-top: 6pt;padding-left: 33pt;text-indent: 0pt;text-align: left;"><span>
                                                    <table >
                                                        <tr>
                                                            <td class="td-d-flex">
                                                                <?php
                                                                    if(rtrim(str_replace('Ans: ','',$ques['answer']),' ')=='D' || rtrim(str_replace('Ans : ','',$ques['answer']),' ')=='D' || $ques['answer']=='opt4')
                                                                    {
                                                                        $correct_opt="opt4";
                                                                        ?>
                                                                            <img width="19" height="16" src="<?=$right_img?>" >
                                                                            <span class="s11">4. <?= $opts->opt4?></span>
                                                                        <?php
                                                                    
                                                                    }
                                                                    else
                                                                    {
                                                                        ?>
                                                                            <img width="18" height="16" src="<?=$wrong_img?>" >
                                                                            <span class="s9">4. <?= $opts->opt4?></span>
                                                                        <?php
                                                                    }
                                                                ?>   
                                                            </td>
                                                        </tr>
                                                    </table>
                                                </span> </p>
                                     <?php
                                    }
                                    else
                                    {
                                        $correct_opt=$ques['solutions'];
                                    }
                                
                                ?>
                                    <?php
                                    
                                    //echo $ques['answer'];
                                    //echo "select * from sch_test_ques_ans_user where status =1 and scholar_id='$sch_id' and user_id='$uid' and question_id like  '%$qid%'";
                                    //echo "<br><pre>";
                                    $ques_ids_all=$this->db->query("select * from student_dpp_ques_ans_user where status =1 and dpp_name_id='$sch_id' and user_id='$uid' and question_id like '%$qid%'")->result_array();
                                    //print_r($ques_ids_all);
                                    $er=$ques_ids_all[0]['question_id'];
                                        $er1=$ques_ids_all[0]['answer'];
                                        $a1=explode(',,',$er);
                                        $a2=explode(',,',$er1);
                                        $q_and_pair=array_combine($a1,$a2);
                                        $choose_opt=explode(':',$q_and_pair[$qid]);
                                        //print_r($choose_opt[0]);
                                        //echo $choose_opt[1];
                                    //echo "</pre>"
                                    $getV_type1= $this->db->query("select * from dtp_varient_type where id='$vtid'  ")->result_array();
                                    ?>
                                <p style="text-indent: 0pt;text-align: left;"><br ></p>
                                <p class="s12" >
                                    Question Type : <b><?=$getV_type1[0]['name']??'na'?> </b><span class="d-none">Question ID : <b class="d-none"><?=$ques['id']?></b></span></p>
                                <p class="s12">
                                    Status : <b><?=(count($ques_ids_all)>0 && $choose_opt[0]!='') ? 'Answered' : 'Not Answered' ?>  </b>
                                    Chosen Option : 
                                    <b>
                                        <?php
                                            $g_mark='0.00';
                                            if(count($ques_ids_all)>0 && $choose_opt[0]!='')
                                            {
                                                echo str_replace('Ans: ','',$choose_opt[0]);
                                                if($ques['varient_value']=='text')
                                                {
                                                    $curr_ary = explode(',' , $correct_opt);
                                                    //print_r($curr_ary);
                                                    if(in_array($choose_opt[0], $curr_ary))
                                                    {
                                                        $g_mark= $getV_type1[0]['positive_mark'] ??1;
                                                        $user_ans='correct';
                                                        ?>
                                                            <span class="correct_ans" data-mark="<?=$getV_type1[0]['positive_mark'] ??1;?>">(Correct)</span>
                                                        <?php
                                                    }
                                                    else
                                                    {
                                                        $g_mark= '-'.$getV_type1[0]['negative_mark'] ??0;
                                                        $user_ans='wrong';
                                                        ?>
                                                            <span class="wrong_ans" data-mark="<?=$getV_type1[0]['negative_mark'] ??1;?>">(Wrong)</span>
                                                        <?php
                                                    }
                                                }
                                                else
                                                {
                                                    if($correct_opt==$choose_opt[0])
                                                    {
                                                        $g_mark= $getV_type1[0]['positive_mark'] ??1;
                                                        $user_ans='correct';
                                                        ?>
                                                            <span class="correct_ans" data-mark="<?=$getV_type1[0]['positive_mark'] ??1;?>">(Correct)</span>
                                                        <?php
                                                    }
                                                    else
                                                    {
                                                        $g_mark= '-'.$getV_type1[0]['negative_mark'] ??0;
                                                        $user_ans='wrong';
                                                        ?>
                                                            <span class="wrong_ans" data-mark="<?=$getV_type1[0]['negative_mark'] ??1;?>">(Wrong)</span>
                                                        <?php
                                                    }
                                                }
                                                
                                            }
                                            else
                                            {
                                                echo "N/A";
                                                $user_ans='2';
                                            }
                                            
                                            
                                            $rn=$roll_no[0]['roll_no']??'none';
                                            $and_db_chk=$this->db->query("select * from student_dpp_answer_key where user_id='$uid' and question_id='$qid' and dpp_name_id='$sch_id' and roll_no='$rn' ")->result_array();
                                            
                                            if(count($and_db_chk)==0)
                                            {
                                                $ans_type=(count($ques_ids_all)>0 && $choose_opt[0]!='') ? 'Answered' : 'Not Answered';
                                                if($ans_type=='Answered')
                                                {
                                                    
                                                    if($user_ans=='correct')
                                                    {
                                                        $ans_st=1;
                                                    }
                                                    else
                                                    {
                                                        $ans_st=0;
                                                    }
                                                }
                                                else
                                                {
                                                    $ans_st=2;
                                                }
                                                $data_in['question_id']=$qid;
                                                $data_in['user_id']=$uid;
                                                $data_in['dpp_name_id']=$sch_id;
                                                $data_in['roll_no']=$roll_no[0]['roll_no']??'none';
                                                $data_in['answer_type']=$ans_type;
                                                $data_in['answer_status']=$ans_st;
                                                $data_in['option_choose']=str_replace('Ans: ','',$choose_opt[0]);
                                                $data_in['ques_type']=$getV_type1[0]['name']??'na';
                                                $data_in['mark']=$g_mark;
                                                
                                                $insert= $this->db->insert('student_dpp_answer_key',$data_in);
                                            }
                                            
                                        ?>
                                    </b>
                                </p>
                                <p class="s12" >Marks : <b class="mark_value"><?=$g_mark?></b> 
                                    

                                </p>
                                <div class="solutions" style="padding-left:10px;color:black;">
                                    <p style="color:black;"><i class="fa fa-eye see-ans d-none" aria-hidden="true" data-eye="eye_<?=$qid?>"></i> 
                                    <p style="color:black;padding-left:10px;" class="eye_<?=$qid?> d-none1"><?=($ques['solutions_img']!='') ? $ques['solutions_img'] : 'No Solutions';?></p>
                                    </p>
                                    
                                </div>
                            </td>
                        </tr>
                    <?php
                }
            ?>
        </table>
        <br>
        <div style="text-align: center;">
            <a class=" btn-home btn_load" href="<?=base_url()?>">Go To Home</a>
            <a class=" btn-back btn_load" href="<?=base_url()?>home/student_dpp_list">Back</a>
        </div>
    </div>
    
</body>
<script>
    var c_ans=$(".correct_ans").length;
    $('.lbl_marks').html(c_ans);
    var total= 0;
    $(".correct_ans").each(function(index) {
        var p_mark=$(this).attr('data-mark');
        p_mark=parseInt(p_mark);
        total += p_mark;
    });
    $(".wrong_ans").each(function(index) {
        var n_mark=$(this).attr('data-mark');
        n_mark=parseInt(n_mark);
        total -= n_mark;
    });
    $('.lbl_marks').html(total);
    $(".see-ans").click(function(){
        $(this).toggleClass('fa-eye');
        $(this).toggleClass('fa-eye-slash');
        var ques_id=$(this).attr('data-eye');  
        $('.'+ques_id).toggleClass('d-none');

    });
    
    $(".mark_value").each(function(index) {
        var p_mark_chk=$(this).html();
        p_mark_chk=parseInt(p_mark_chk);
        //alert(p_mark);
        if(p_mark_chk > 0)
        {
            $(this).addClass('text-success');
        }
        else
        {
            $(this).addClass('text-danger');
        }
    });
    $('.btn_load').click(function(){
        $(this).html(' <i class="fa fa-spinner fa-spin"></i>  Please wait');
         
    });
</script>
</html>