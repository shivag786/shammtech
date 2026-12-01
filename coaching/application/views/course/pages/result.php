<style>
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
    margin-left: auto;
}
.widget-content .widget-content-left .widget-heading {
    opacity: .8;
    font-weight: bold;
}

.widget-content .widget-content-left .widget-subheading {
    opacity: .5;
}

.widget-content .widget-numbers {
    font-weight: bold;
    font-size: 1.8rem;
    display: block;
}
</style>


 <!--Breadcrumb Area-->
  <section class="breadcrumb-area banner-1" data-background="images/banner/9.jpg">
    <div class="text-block">
      <div class="container">
        <div class="row">
          <div class="col-lg-12 v-center">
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
    <div class="row">
        <div class="col-lg-12 col-sm-12 col-md-12">  
            <h6 class="text-center">Applicant Name: <?php echo $_SESSION['name']; ?></h6>
        </div>
    </div>
</div>

<div class="container mt-2 mb-5">
    <div class="row">
        <div class="col-lg-12 col-sm-12 col-md-12">
            <div class="row col-md-12">
            	<h6 class="text-primary">RESULT'S</h6>
            </div>
            <div class="row col-md-6 float-left">
            	<div class="main-card mb-3 card w-100" style="max-height:300px;overflow:auto;">
                    <div class="card-body">
                    	<h6 class="card-title">Your Answer's</h6>
            			<table class="align-middle mb-0 table table-borderless table-striped table-hover" id="tableList">
                        <?php 
                        	$selQuest = $this->db->query("SELECT * FROM exam_question_tbl eqt INNER JOIN exam_answers ea ON eqt.eqt_id = ea.quest_id WHERE eqt.exam_id=".$exams[0]['ex_id']." AND ea.axmne_id=".$_SESSION['userId']." AND ea.exans_status='new' ")->result_array();
                        	$i = 1;
                        	foreach($selQuest as $key=>$selQuestRow) { ?>
                        		<tr>
                        			<td>
                        				<b><p><?php echo $i++; ?>) <?php echo $selQuestRow['exam_question']; ?></p></b>
                        				<label class="text-dark">
                        					Answer : 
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
                        				<label class="text-dark d-block"><?php echo $selQuestRow['exam_answer']; ?></label>
                        			</td>
                        		</tr>
                        	<?php }
                         ?>
    	                 </table>
                    </div>
                </div>
            </div>
    
            <div class="col-md-6 float-left">
                <?php 
                    $selScore = $this->db->query("SELECT * FROM exam_question_tbl eqt INNER JOIN exam_answers ea ON eqt.eqt_id = ea.quest_id AND eqt.exam_answer = ea.exans_answer  WHERE ea.axmne_id=".$_SESSION['userId']." AND ea.exam_id=".$exams[0]['ex_id']." AND ea.exans_status='new' ")->result_array();
                    $getQuestions = $this->db->query('select * from exam_question_tbl where exam_id='.$exams[0]['ex_id'])->result_array();
                ?>
                <p class="text-left text-dark mt-0 ml-3"><b>Total Questions :</b> <?php echo count($getQuestions); ?></p>
                <hr>
                <p class="text-left text-dark ml-3"><b>Attempted:</b> <?php echo count($selQuest); ?></p>
                <hr>
                <p class="text-left text-dark ml-3"><b>Correct:</b> <?php echo count($selScore); ?></p>
                <hr>
                <p class="text-left text-dark ml-3"><b>Incorrect:</b> <?php echo (count($selQuest) - count($selScore)); ?></p>
                <hr>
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
                                    <?php echo count($selScore); ?>
                                    <?php 
                                        $over  = count($selQuest);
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
                                <span>
                                    <?php 
                                        $score = count($selScore);
                                        $ans = $score / $over * 100;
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
    
    <section class="work-category pad-tb">
            <div class="container">
                <div class="row justify-content-center">
                    <div class="col-lg-8">
                        <div class="common-heading ptag">
                            <span>We Have Worked Across Multiple Industries</span>
                            <h2>POPULAR EXAMS</h2>
                            <p>Successfully delivered digital products Lorem Ipsum is simply dummy text of the printing and typesetting industry.</p>
                        </div>
                    </div>
                </div>
                <div class="row mt30">
                    <div class="col-lg-12" style="box-shadow:0px 2px 3px lightgrey;border-radius:5px;padding:2rem;background:white;">
                        <style>
                            .carousel{
                              width:90%;
                              margin:0px auto;
                            }
                            .slick-slide{
                              margin:10px;
                            }
                            .wow{
                                visibility:visible!important;
                            }
                            .slick-slide img{
                              width:100%;
                              border: 2px solid #fff;
                            }
                            .slick-prev::before,.slick-next::before{
                                color:grey;
                            }
                            .slick-dots li button:before {
                              font-size:20px;
                              color:white;
                            }
                            .parent{
                                display:flex;
                                flex-wrap:wrap;
                            }
                        </style>
                        <div class="carousel">
                            <?php $cate=$this->db->query('select * from category')->result_array(); ?>
                            <?php
                            $i=0;
                            foreach($cate as $ct) { ?>
                                
                            <a href="javascript:void(0)" class="btn btn-outline-primary <?php if($i==0){ echo "active"; } ?>"  onclick="showAccordingly(this,'<?php echo $ct['id']; ?>',<?php echo $i; ?>)" style="border-radius:25px;"><?php echo $ct['category_name']; ?></a>    
                        <?php   $i++;
                        }
                            ?>
                            
                           
                        </div>
                    </div>
                    <script>
                        function showAccordingly(ele,type,index)
                        {
                            $('.carousel a').removeClass('active');
                            $(ele).addClass('active');
                            let parent = $('.exam-content').find('.parent');
                            for(let i=0;i<parent.length;i++)
                            {
                                if(i !=index)
                                {
                                    $(parent[i]).addClass('d-none');
                                    
                                }else
                                {
                                    $(parent[i]).removeClass('d-none');
                                }
                            }
                        }
                        
                        $(document).ready(function(){
                          $('.carousel').slick({
                          slidesToShow: 5,
                          variableWidth: true,
                          dots:false,
                          centerMode: false,
                          });
                        });
                    </script>
                </div>
                <div class="row mt30">
                    <div class="exam-content" style="width:100%;">
                        <?php
                            $i=0;
                            foreach($cate as $ctt) {
                                
                            ?>
                        <div style="width:100%;" class="parent <?php echo $ctt['id']; ?> <?php if($i !=0){ echo "d-none"; } ?>">
                            <?php  
                                $sub_cate=$this->db->query('select * from sub_category where category_name='.$ctt['id'].'')->result_array(); 
                                foreach($sub_cate as $sc) { 
                            ?>
                            <div class="col-lg-3 col-sm-6 col-6 wow fadeIn" data-wow-delay="0.1s"> 
                                <a href="<?php echo base_url(); ?>test-series/<?php echo $sc['sub_category_slug']; ?>">
                                    <div class="industry-workfor hoshd">
                                        <img src="<?php echo base_url(); ?>upload/<?php echo $sc['image']; ?>" alt="img">
                                        <h6><?php echo $sc['sub_category_name']; ?></h6>
                                    </div>
                                 </a>
                            </div>
                            <?php } ?>
                        </div>    
                        <?php $i++; }  ?>
                    </div>
                </div>
            </div>
        </section>
