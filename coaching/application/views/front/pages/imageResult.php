<style>
    .font{
        font-family:Lucida Handwriting;
    }
    .img{
        width: 100%;
        height:auto;
    }
    .cert {
         border: 15px solid #0072c6;
         border-right: 15px solid #0894fb;
          border-left: 15px solid #0894fb;
         width:90%;
         height:50%;
        font-family: arial;
        align-items: center;
     color: #383737;
     background-image: url('<?php echo base_url(); ?>assets/certificate/new_certificate.png');
     background-size: cover;
      background-repeat: no-repeat;
    }
    .crt_title {
    margin-top: 30px;
    font-family: "Satisfy", cursive;
    font-size: 40px;
    letter-spacing: 1px;
    color: #0060a9;
    }
    .crt_logo img {
    width: 130px;
    height: auto;
    margin: auto;
    padding: 30px;
    }
    .colorGreen {
    color: #27ae60;
    }
    .crt_user {
  display: inline-block;
  width: 30%;
  padding: 5px 25px;
  margin-bottom: 0px;
  padding-bottom: 0px;
  font-family: "Satisfy", cursive;
  font-size: 30px;
  border-bottom: px dashed #cecece;
    }
    .logo{
        height:auto;
        width:3rem;
        margin: auto;
        align-items: center;
    }
    .afterName {
    font-weight: 100;
    color: #383737;
    }
    .colorGrey {
    color: grey;
    }
    .certSign {
    width: 200px;
    }
    .cer{
        font-weight:bolder;
        font-size:3rem; font-family:arial; color:blueviolet;
        letter-spacing:4px;
    }
    .pres{
        letter-spacing: 4px;
    }
    @media (max-width: 700px) {
    .cert {
    background-size: 100% 28rem;
    background-image: url('<?php echo base_url()?>assets/certificate/certi.png');
        }
    .cer{
         font-weight:bolder;
        font-size:1rem; font-family:arial; color:blueviolet;
        letter-spacing:4px;
    }
    .pres{
        letter-spacing: 0px;
        font-size: 0.85rem;
    }
    .logo{
        width: 2rem;
        margin: 0px;
    }
    }
    .bg-night-fade{background-image:linear-gradient(to top, #a18cd1 0%, #fbc2eb 100%) !important}
    .bg-happy-green {
        background-image: linear-gradient(to bottom, #00b09b, #96c93d) !important;
    }
    .widget-content .widget-content-wrapper {
        display: flex;
        flex: 1;
        position: relative;
        align-items: center;
    }
    .widget-content {
        padding: 1rem;
        flex-direction: row;
        align-items: center;
    }
    
    .card.mb-3 {
        margin-bottom: 30px !important;
    }
    
    .widget-content .widget-content-right {
    margin-left: auto;}
.widget-content .widget-content-left .widget-heading {
    opacity: .8;
    font-weight: bold;}

.widget-content .widget-content-left .widget-subheading {
    opacity: .5;}

.widget-content .widget-numbers {
    font-weight: bold;
    font-size: 1.8rem;
    display: block;}
.d-none{
    display: none;}
</style>
 <!--Breadcrumb Area-->
<section class="breadcrumb-area banner-1" data-background="images/banner/9.jpg">
    <div class="text-block">
      <div class="container">
        <div class="row">
          <div class="col-lg-12 v-center pt-4 mt-4">
            <div class="bread-inner">
              <div class="bread-menu">
                <ul>
                  <li><a href="<?php echo base_url(); ?>">Home</a></li>
                  <li><a href="#">Exam - <?php echo $exams[0]['ex_title']; ?></a></li>
                </ul>
              </div>
              <div class="bread-title">
                <h2>Result of <?php echo $exams[0]['ex_title']; ?></h2>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>
  <!--End Breadcrumb Area-->
  
<div class="container mt-4">
    <div.036 class="row">
        <div class="col-lg-12 col-sm-12 col-md-12">  
            <h6 class="text-center">Applicant Name: <?php echo $_SESSION['name']; ?></h6>
        </div>
    </div>
</div>

<div class="container mt-2 mb-5">
    <div class="row">
        <div class="col-lg-12 col-sm-12 col-md-12">
            <div class="row col-md-12">
                <!-- student given answer -->
                <h6 class="text-primary">RESULT'S</h6>
            </div>
            <div class="row col-md-12 float-left">
                <div class="main-card mb-3 card w-100" style="max-height:415px;overflow:auto;">
                    <div class="card-body">
                        <h6 class="card-title">Your Answer's</h6>
                        <table class="align-middle mb-0 table table-borderless table-striped table-hover" id="tableList">

                        <?php
                            $selQuests = $this->db->query("SELECT * FROM exam_question_tbl eqt INNER JOIN image_exam_answers ea ON eqt.eqt_id = ea.quest_id WHERE eqt.exam_id=".$exams[0]['ex_id']." AND ea.axmne_id=".$_SESSION['userId']." AND ea.exans_status='new' ")->result_array();

                            
                            $selQuest = $this->db->query("SELECT * FROM image_question_tbl eqt INNER JOIN image_exam_answers ea ON eqt.id = ea.quest_id WHERE eqt.exam_id=".$exams[0]['ex_id']." AND ea.axmne_id=".$_SESSION['userId']." AND ea.exans_status='new' ")->result_array();
                            $i = 1;
                            $totalcorrect=0;
                            $totalInCorrect=0;
                            $var=1;
                            foreach($selQuest as $key=>$selQuestRow) { 
                            $marks=$this->db->query('select * from marks_management where examId="'.$exams[0]['ex_id'].'"and subjectName="'.$selQuestRow['subject'].'"and section="'.$selQuestRow['section'].'"')->result_array();
                                if($selQuestRow['section']==2 && $var<=10){
                                // echo $var;

                                $var=$var+1;
                                
                                
                            ?>
                                <tr>
                                    <td>
                                        <b><p><?php echo $i++; ?>)<br>
                                            <?php 
                                            echo $selQuestRow['subject'];
                                            echo' section-';
                                            echo $selQuestRow['section'];
                                            
                                            ?><br>
                                            <img src="<?php echo base_url()?><?php echo $selQuestRow['imageQuestion']; ?>" width="75%"></p></b>
                                        <label class="text-dark mt-2">
                                            Your Answer : 
                                            <?php 
                                                if($selQuestRow['exam_answer'] != $selQuestRow['exans_answer'])
                                                { ?>
                                                    <span style="color:red"><?php echo $selQuestRow['exans_answer']; ?> option</span>
                                                <?php }
                                                else
                                                { ?>
                                                    <span class="text-success"><?php echo $selQuestRow['exans_answer']; ?> Option</span>
                                                <?php }
                                             ?>
                                        </label>
                                        <br>
                                        <label class="text-dark d-block">Correct answer :<?php echo $selQuestRow['exam_answer']; ?> Option</label>

                                    <?php
                                    if ($selQuestRow['exam_answer'] == $selQuestRow['exans_answer']) {
                                       $totalcorrect+=$marks[0]['correct'];
                                    } else {
                                        $totalcorrect-=$marks[0]['incorrect'];
                                    }
                                    // echo $totalcorrect; echo 'incorrect total';
                                    // echo'<br>';
                                     $Questionsmarks =$marks[0]['correct'];
                                     // $totalcorrect;
                                    // echo $totalInCorrect;
                                    ?>
                                    </td>
                                </tr>
                                <?php }
                                if($selQuestRow['section']==1){
                                
                                ?>
                                <tr>
                                    <td>
                                        <b><p><?php echo $i++; ?>)
                                            <br>
                                            <?php 
                                            echo $selQuestRow['subject'];
                                            echo' section-';
                                            echo $selQuestRow['section'];
                                            
                                            ?><br>
                                            <img src="<?php echo base_url()?><?php echo $selQuestRow['imageQuestion']; ?>" width="75%"></p></b>
                                        <label class="text-dark mt-2">
                                            Your Answer : 
                                            <?php 
                                                if($selQuestRow['exam_answer'] != $selQuestRow['exans_answer'])
                                                { ?>
                                                    <span style="color:red"><?php echo $selQuestRow['exans_answer']; ?> option</span>
                                                <?php }
                                                else
                                                { ?>
                                                    <span class="text-success"><?php echo $selQuestRow['exans_answer']; ?> Option</span>
                                                <?php }
                                             ?>
                                        </label>
                                        <br>
                                        <label class="text-dark d-block">Correct answer :<?php echo $selQuestRow['exam_answer']; ?> Option</label>

                                    <?php
                                    if ($selQuestRow['exam_answer'] == $selQuestRow['exans_answer']) {
                                       $totalcorrect+=$marks[0]['correct'];
                                    } else {
                                        $totalcorrect-=$marks[0]['incorrect'];
                                    }
                                    // echo $totalcorrect;
                                    // echo'<br>';
                                     $Questionsmarks =$marks[0]['correct'];
                                    // echo $totalcorrect;
                                    // echo $totalInCorrect;
                                    ?>
                                    </td>
                                </tr>
                                <?php }} ?>

                        <?php 
                         foreach($selQuests as $key=>$selQuestRow) { 
                            if($selQuestRow['section']==2 && $var< 10)
                                    {
                                        // echo $var;
                                        $var=$var+1;
                                        $marks=$this->db->query('select * from marks_management where examId="'.$exams[0]['ex_id'].'"and subjectName="'.$selQuestRow['subject'].'"and section="'.$selQuestRow['section'].'"')->result_array();?>
                                <tr>
                                    <td>
                                        <!--  <?php echo $marks[0]['correct']; ?>
                                        <label style="color: red;"><?php echo $marks[0]['incorrect']; ?></label>
                                 -->
                                        <b><p><?php echo $i++;?>)<br>
                                            <?php 
                                            echo $selQuestRow['subject'];
                                            echo' section-';
                                            echo $selQuestRow['section'];
                                            
                                            ?><br>
                                            <img src="<?php echo base_url()?><?php echo $selQuestRow['imageQuestion']; ?>"></p></b>
                                        <label class="text-dark mt-2">
                                            Your Answer : 
                                            <?php 
                                                if($selQuestRow['exam_answer'] != $selQuestRow['exans_answer'])
                                                { ?>
                                                    <span style="color:red"><?php echo $selQuestRow['exans_answer']; ?></span>
                                                <?PHP }
                                                else
                                                { ?>
                                                    <span class="text-success"><?php echo $selQuestRow['exans_answer']; ?></span>
                                                <?php }
                                             ?>
                                        </label>
                                        <br>
                                        <label class="text-dark d-block">Correct answer :<?php echo $selQuestRow['exam_answer']; ?></label>
                                            <?php
                                            echo $Questionsmarks =$marks[0]['correct'];
                                            // echo $Questionsmarks;
                                            ?>
                                    <?php
                                    if ($selQuestRow['exam_answer'] == $selQuestRow['exans_answer']) {
                                       $totalcorrect+=$marks[0]['correct'];
                                    } else {
                                        $totalcorrect-=$marks[0]['incorrect'];
                                    }
                                    // echo $marks[0]['incorrect'];
                                    // echo $totalcorrect;
                                    // echo $totalInCorrect;
                                    ?>
                                    </td>
                                </tr>
                            <?php } if($selQuestRow['section']==2 && $var<=5){ ?>
                                <tr>
                                    <td>
                                        <!--  <?php echo $marks[0]['correct']; ?>
                                        <label style="color: red;"><?php echo $marks[0]['incorrect']; ?></label>
                                 -->
                                        <b><p><?php echo $i++;?>)<br>
                                            <?php 
                                            echo $selQuestRow['subject'];
                                            echo' section-';
                                            echo $selQuestRow['section'];
                                            
                                            ?><br>
                                            <img src="<?php echo base_url()?><?php echo $selQuestRow['imageQuestion']; ?>"></p></b>
                                        <label class="text-dark mt-2">
                                            Your Answer : 
                                            <?php 
                                                if($selQuestRow['exam_answer'] != $selQuestRow['exans_answer'])
                                                { ?>
                                                    <span style="color:red"><?php echo $selQuestRow['exans_answer']; ?></span>
                                                <?PHP }
                                                else
                                                { ?>
                                                    <span class="text-success"><?php echo $selQuestRow['exans_answer']; ?></span>
                                                <?php }
                                             ?>
                                        </label>
                                        <br>
                                        <label class="text-dark d-block">Correct answer :<?php echo $selQuestRow['exam_answer']; ?></label>
                                            <?php
                                            echo $Questionsmarks =$marks[0]['correct'];
                                            // echo $Questionsmarks;
                                            ?>
                                    <?php
                                    if ($selQuestRow['exam_answer'] == $selQuestRow['exans_answer']) {
                                       $totalcorrect+=$marks[0]['correct'];
                                    } else {
                                        $totalcorrect-=$marks[0]['incorrect'];
                                    }
                                    echo $marks[0]['incorrect'];
                                    echo'<br>';
                                    
                                    // echo $marks[0]['incorrect'];
                                    // echo $totalcorrect;
                                    // echo $totalInCorrect;
                                    ?>
                                    </td>
                                </tr>
                            <?php } } ?>


                         </table>
                    </div>
                </div>
            </div>
    
            <div class="col-md-12 float-left">
                <?php 
                    $selScore = $this->db->query("SELECT * FROM image_question_tbl eqt INNER JOIN image_exam_answers ea ON eqt.id = ea.quest_id AND eqt.exam_answer = ea.exans_answer  WHERE ea.axmne_id=".$_SESSION['userId']." AND ea.exam_id=".$exams[0]['ex_id']." AND ea.exans_status='new' ")->result_array();
                    $getQuestions = $this->db->query('select * from image_question_tbl where exam_id="'.$exams[0]['ex_id'].'"and course="'.$exams[0]['subcategory'].'"')->result_array();
                    $getQuestion = $this->db->query('select * from exam_question_tbl where exam_id="'.$exams[0]['ex_id'].'"and course="'.$exams[0]['subcategory'].'"')->result_array();
                    $totalQuestions=count($getQuestions)+count($getQuestion);
                    ?>
                <div class="row">
                    <div class="col-md-3 justify-content-center">
                        <p class="text-left text-dark mt-0 ml-3"><b>Total Questions :</b> <?php echo 
                        $totalQuestions; ?></p>
                    </div>
                    <div class="col-md-3  justify-content-center">
                <p class="text-left text-dark ml-3"><b>Attempted:</b>
                <?php
                $attempted= count($selQuest)+count($selQuests);
                echo $attempted;
                ?></p>
                </div>
                    <div class="col-md-3 align-items-center">
                <p class="text-left text-dark ml-3"><b>Correct:</b> <?php echo count($selScore); ?></p>
                </div>
                    <div class="col-md-3 justify-content-center">
                <p class="text-left text-dark ml-3"><b>Incorrect:</b> <?php echo ($attempted - count($selScore)); ?></p>
                </div>
            </div>
                <div class="col-md-6 float-left">
                <div class="card mb-3 widget-content bg-night-fade">
                    <div class="widget-content-wrapper text-dark">
                        <div class="widget-content-left">
                            <div class="widget-heading"><h5>Score</h5></div>
                            <div class="widget-subheading" style="color: transparent;">/</div>
                        </div>
                        <div class="widget-content-right">
                            <div class="widget-numbers text-dark">
                                <span>
                                    <?php echo $totalcorrect; ?>
                                    <?php 
                                        $over =$totalQuestions* $Questionsmarks;
                                     ?>
                                </span> / <?php echo $over; ?>
                            </div>
                        </div>
                    </div>
                </div>
                </div>
                <div class="col-md-6 float-left">
                <div class="card mb-3 widget-content bg-happy-green">
                    <div class="widget-content-wrapper text-dark">
                        <div class="widget-content-left">
                            <div class="widget-heading"><h5>Percentage</h5></div>
                            <div class="widget-subheading" style="color: transparent;">/</div>
                            </div>
                            <div class="widget-content-right">
                            <div class="widget-numbers text-dark">
                                <span class="h4">
                                    <?php 
                                        $score = count($selScore);
                                        $ans = $totalcorrect / $over * 100;
                                        echo number_format($ans,2);
                                        echo "%";
                                        
                                     ?>
                                </span> 
                            </div>
                        </div>
                    </div>
                </div>
                </div>
            </div>
        </div>
    
    
        </div>
    </div>
    <!-- certificate start -->
    <?php 
        if($ans >= 70)
        {
    ?>
  
    <!-- certificate end -->
    <!-- second certificate -->
    <div class="m-4"></div>
<div class="container">
    <div class="row d-flex justify-content-center" >
        <link href="https://fonts.googleapis.com/css?family=Satisfy" rel="stylesheet">
        <div class=" col-xl-7 col-md-7 col-sm-7 col-lg-7 border border-primary cert img" align="center" id="downloaddiv">
            <!-- website logo row -->
            <div class="row mt-3">
                <div class="col-lg-2 col-md-2 col-sm-6 col-lg-2 mt-2 d-flex justify-content-center "> 
                     <img src="<?php echo base_url(); ?>upload/logo/1.png" alt="logo" class="logo">
                </div>
            </div>
            <!-- website logo row end -->
            <!-- certificate of appreciation -->
            <div class="row pb-3">
                <div class="col-lg-12  col-sm-6 pt-2 d-flex justify-content-center align-items-center">
                    <label class="cer">
                    CERTIFCATE<br><p style="word-spacing:6px; letter-spacing:6px; color:black;">OF APPRECIATION</p></label><hr>
                </div> 
                <div class="col-md-12 col-sm-12  d-flex justify-content-center">
                    <p class="pres">THIS CERTIFICATE PRESENTED TO</p>
                </div>
            </div>
            <div class="row ">
                <!-- student name -->
                <div class="col-md-12  col-sm-12 d-flex justify-content-center mt-3">
                    <label style="font-family:Lucida Handwriting;"><b><?php echo $_SESSION['name']; ?></b></label>
                    <hr>
                </div>
            </div>
            <div class="row mb-5 pb-4">
                <div class="col-md-12 col-md-12 d-flex justify-content-center ">
                    <p class="">
                       For passing this Exam <strong><?php echo $exams[0]['ex_title']; ?></strong>
                       With<strong><?php echo $ans ?></strong>Percentage Marks.
                    </p>
                </div>
            </div>
            <div class="row pb-3">
                 <div class="col-6 d-flex justify-content-center">
                    <p>
                    <b><?php echo date('d-m-y');?></b><br>
                    DATE</p>
                </div>
                 <div class="col-6 d-flex justify-content-center ">
                    <P><img src="<?php echo base_url(); ?>assets/certificate/sign.png" style="width:70%;"><br>
                    SIGNATURE</p>
                </div>
            </div>
        </div>
    </div>  

    <div class="row my-3">
        <div class="col-sm-12 d-flex justify-content-center align-items-center">
            <a href="javascript:Void(0)" onclick="downloadCertificate()" class="btn btn-info">Download Certificate</a>
        </div>
    </div>
</div>
<?php } ?>
<script type="text/javascript" src="<?php echo base_url()?>assets/js/html.min.js"></script>
<script type="text/javascript">
    function downloadCertificate()
    {
        html2canvas(document.querySelector("#downloaddiv")).then(canvas => {
            var anchorTag = document.createElement("a");
            document.body.appendChild(anchorTag);
            anchorTag.download = "certificate.jpg";
            anchorTag.href = canvas.toDataURL();
            anchorTag.target = '_blank';
            anchorTag.click();
        });
    }
</script>
