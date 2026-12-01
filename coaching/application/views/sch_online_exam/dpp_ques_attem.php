<?php
 date_default_timezone_set("Asia/Calcutta");  
 ?>  
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="icon" type="image/png" href="<?=base_url()?>assets/logo.png">
    <style>
             @import url(https://fonts.googleapis.com/css?family=Lato:300,400,700);
     

     body {
        background: #ece1fd;
        color: #1f12a5;
         font-family: 'Lato', Arial, sans-serif;
     }

     h1 {
         font-family: "proxima-nova",sans-serif;
         letter-spacing: -0.01em;
         font-weight: 700;
         font-style: normal;
         font-size: 60px;
         margin-left: -3px;
         line-height: 1em;
         color: #3c467b;
         text-align: center;
         margin-bottom: 8px;
         text-rendering: optimizeLegibility;
     }

     table {
         width: 80%;
         margin: auto;
     }

     table, th, td {
         border: 1px solid red;
         border-collapse: collapse;
         text-align:center;
     }

     th, td {
         padding: 15px;
     }
     .text-center
     {
        text-align:center !important;
     }
     button.btn1 {
    background: #3c467b;
    border: #3c467b;
    color: white;
    padding: 7px;
    border-radius: 3px;
    font-size: 16px;
    font-weight: 700;
    cursor: pointer;
}
    </style>
</head>
<body>
<h1>DPP Test  Question Review </h1>
    <table>
        <thead>
            
            <tr>
                <th >Total No Question</th>
                <th >Attempted</th>
                <th >Not Attempted</th>
                <th >Not Visited </th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td><?=$ques_ids_all[0]['total_ques']?></td>
                <td><?=$ques_ids_all[0]['total_answer']?></td>
                <td><?=$ques_ids_all[0]['no_answered']?></td>
                <td><?=$ques_ids_all[0]['no_visit']?></td>
                

            </tr>
            

        </tbody>
    </table>
    <h2 class="text-center">
        <a href="<?=base_url()?>home/student_dpp_list"><button class="btn1">Home</button></a>
        
        <?php
            $sch_id=$ques_ids_all[0]['dpp_name'];
            $sch_detail_get= $this->db->query("select * from student_dpp_ques where status =1 and dpp_name='$sch_id'")->result_array();
            //print_r($sch_detail_get);
            $last_time=date('d-m-Y h:i A', strtotime($sch_detail_get[0]['exam_date'].'+'.$sch_detail_get[0]['exam_duration'].' minutes'));
            if(time() > strtotime($last_time))
            {
               ?>
                <a href="<?=base_url()?>scholarship/dpp_answer_key/<?=$ques_ids_all[0]['dpp_name_id']?>"><button class="btn1">Answer Key</button></a>
                
               <?php
            }
            else
            {
                ?>
                    <a href="<?=current_url()?>"><button class="btn1">Refersh</button></a>
               <?php
                echo '<br> Answer Key Show At '.$last_time;
            }
        ?>
    </h2>
</body>
</html>