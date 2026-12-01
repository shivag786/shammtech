<?php 
    $class_ID= $class_table[0]['Id'];
?>
<style>
    .carousel-control-next,
    .carousel-control-prev {
        position: absolute;
        top: 0;
        bottom: 0;
        z-index: 1;
        display: -ms-flexbox;
        display: flex;
        -ms-flex-align: center;
        align-items: center;
        -ms-flex-pack: center;
        justify-content: center;
        width: 15%;
        color: black;
        text-align: center;
        opacity: .5;
        transition: opacity .15s ease;
        background: transparent;
        border: 0;
    }
    .learn_more
    {
        text-decoration: underline;
        color: blue;
        font-weight: 600;
        cursor: pointer;
    }
.owl-dots
{
    display:none !important;
}
.tcd
{
    background:none;
    /*box-shadow: none;*/
    padding: 20px 30px;
}

    button.accordion-button.collapsed {
        width: 100%;
        text-align: left;
        font-size: 22px;
        padding-left: 10px;
    }

    i.fa-angle-up,
    i.fa-angle-down {
        position: absolute;
        right: 12px;
        top: 12px;
    }

    .accordion-body {
        padding-left: 13px;
        background: #f2eae04a;
    }
    /*.mr_off*/
    /*{*/
    /*    margin-right:7%;*/
    /*}*/
    .mr_off {
        margin-left: 6%;
    }
    .font_new_s1
    {
        -webkit-text-stroke: 2px #030b20;
        color: white;
        letter-spacing: 3px;
    }
    .clr3
    {
        background-color:#e31e24;
    }
    .clr2
    {
        background-color:#393185;
    }
    .clr1
    {
        background-color:green;
    } 
    @media only screen and (max-width: 768px)
    {
        .mr_off
        {
            margin:0 10px;
        }
    }
    @media only screen and (max-width: 991px)
    {
        .breadcrumb-area {
    padding: 120px 0 3px 0 !important;
}
    }
    .btn-small {
    width: 94px !important;
    font-size: 0.7rem;
    font-weight: 500;
    padding: 0px 20px;
    line-height: 26px;
}
</style>
<?php
$slug=$class_table[0]['className'];
$getBannerSlider = $this->db->query("select * from banner_slider where status=1 and banner_slug='$slug'")->result_array();
$subject_check= $this->db->query('select * from subject where class="'.$class_ID.'"')->result_array();
?>


<section class="testinomial-section-app bg-none pad-tb1">
  <div class="container">
    <div class="row">
        
      <?php
        if(count($getBannerSlider)>0)
        {
            ?>
            
            <div class="col-lg-12">
                <div class="pl50">
                  <div class="shape shape-a1"><img src="images/shape/shape-3.svg" alt="shape"></div>
                  <div class="testimonial-card-a tcd owl-carousel owl-loaded owl-drag">
        
        
        
                    <div class="owl-stage-outer">
                      <div class="owl-stage"
                        style="transform: translate3d(-1698px, 0px, 0px); transition: all 0.5s ease 0s; width: 3396px;">
                          <?php
                            foreach($getBannerSlider as $k=>$v)
                            {
                                $img_url=base_url().$v['imageUrl'];
                                ?>
                                
                                 
                                    <div class="owl-item"  >
                                      <div class="row">
                                          <div class="col-12" >
                                              <img src="<?= base_url().''.$v['imageUrl']; ?>" class="d-block w-100" alt="..." >
                                          </div>
                                      </div>
                                    </div>
                                <?php
                            }
                          ?>
                      </div>
                    </div>
                    <div class="owl-nav disabled"><button type="button" role="presentation" class="owl-prev"><span
                          aria-label="Previous">‹</span></button><button type="button" role="presentation"
                        class="owl-next"><span aria-label="Next">›</span></button></div>
                    <div class="owl-dots"><button role="button" class="owl-dot"><span></span></button><button role="button"
                        class="owl-dot active"><span></span></button></div>
                  </div>
                </div>
              </div>
            <?php
        }
      ?>
    </div>
  </div>
</section>
<section class="pad-tb1">
    <div class="container">
        <?php
                
                
            foreach($subject_check as $object_subject_check)
            {
                ?>

                    <div class="row justify-content-center">
                        <div class="col-lg-12">
                            <div class="common-heading">
                                <hr>
                                <h2 class="mb0 font_new_s1">
                                    <?php echo $object_subject_check['subjectName'];  ?>
                                </h2>
                                <h4>
                                    <?php 
                                           $subject_ID = $object_subject_check['Id'];
                                            // check data is in material or not 
                                            $books= $this->db->query('select * from books where subject="'.$subject_ID.'"')->result_array();
                                        //     echo "<pre>";
                                        // print_r($subject_in_material);
                                        // echo "</pre>";
                                            $book_ID=$subject_in_material[0]['book']??0;
                                             $book_in_material= $this->db->query('select bookName from books where  Id='.$book_ID)->result_array();
                                             echo $book_in_material[0]['bookName'] ;
                                        ?>
                                </h4>
                                 <hr>
                            </div>
                        </div>
                    </div>

    
                    <div class="row">
            <?php
                    
                    // echo "<pre>";
                    // print_r($subject_check);
                    // echo "</pre>";
                    foreach($books as $b)
                    {
                        
                       
                             
                       $subject_ID = $b['subject'];
                       $bookid=$b['Id'];
                        // check data is in material or not 
                        $subject_in_material= $this->db->query("select * from materials_pyq where subject='$subject_ID' and book='$bookid'")->result_array();
                        
                        $subject_wise_material= $this->db->query("select * from subject_wise_material where course_id='$subject_ID' and subject_id='$bookid' and status=1")->result_array();
                    //     echo "<pre>";
                    // print_r($subject_in_material);
                    // echo "</pre>";
                        $book_ID=$subject_in_material[0]['book']??0;
                         $book_in_material= $this->db->query('select bookName from books where  Id='.$book_ID)->result_array();
                        
                         ?>
                         <div class="col-lg-12 text-center mb-3">
                         <h4>
                             <?php  echo $book_in_material[0]['bookName'] ;?>
                         </h4>
                         <?php
                            foreach($subject_wise_material as $kvb=>$sm)
                            {
                                $rd=rand(22,900);
                                ?>
                                <div class="read_more_<?=$rd?>" data-id="<?=$rd?>"><?= $sm['short_des']?> <span class="learn_more read_more_<?=$rd?>" data-id="<?=$rd?>" onclick="read_more(this);">Learn More</span></div>
                                <div class="d-none read_more_<?=$rd?>" data-id="<?=$rd?>" ><?= $sm['content']?> <span class="learn_more d-none read_more_<?=$rd?>" data-id="<?=$rd?>" onclick="read_more(this);">Less</span></div>
                                <?php
                            }
                         ?>
                         </div>
                         <?php
                    foreach($subject_in_material as $kv=>$object_subject_in_material)
                    {
                        $chapter_lesson_ID=$object_subject_in_material['lessonName']??0;
                        $book_ID=$object_subject_in_material['book']??0;
                        if($kv > 4)
                        {
                            $c_show='d-none';
                        }
                        else
                        {
                            $c_show='';
                        }
                        
                        ?>



                        <div class="card shadow col-md-5 col-sm-12 mr_off mb-3 <?=$c_show??'lll'?> all_c_show_<?=$book_ID?>"  style="border-top: 4px solid #<?=rand(254564,929999)?>; ">
                            <div class="card-body1">
            
                                <h6 class="card-title d-flex justify-content-center" style="text-transform: uppercase;">
                                    <?php 
                                    // book name like physcis, bio name from id
                                     $book_in_material= $this->db->query('select bookName from books where  Id='.$book_ID)->result_array();
                                    
                                         $subject_in_material= $this->db->query('select lessonName from lessons where  Id='.$chapter_lesson_ID)->result_array();
                                         echo $subject_in_material[0]['lessonName']??0 ;
                                    ?>
                                </h6>
                                <h6 class="card-subtitle mb-2 text-muted">
            
                                </h6>
                                <p class="card-text"></p>
                                <ul class="list-group list-group-flush">
            
            
                                    <li class="list-group-item">
                                        <div class="row">
                                            <!--<div class="col-6"><b>Theory :</b></div>-->
            
                                             
                                            <div class="col-4 text-start">
                                                <a href="<?php echo $object_subject_in_material['theory']  ?>"
                                                    target="_blank" class="mt110 btn-main btn-small bg-btn1 clr2 lnk">Theory</a>
                                            </div>
                                            <div class="col-4 text-center">
                                                <a href="<?php echo $object_subject_in_material['pyq']  ?>"
                                                    target="_blank" class="mt110 btn-main btn-small bg-btn1 clr1 lnk">PYQ</a>
                                            </div>
                                            <div class="col-4">
                                                <a href="<?php echo $object_subject_in_material['execercise']  ?>"
                                                    target="_blank"
                                                    class="mt110 btn-main btn-small bg-btn1 clr3 lnk">Excercise</a>
                                                       <!--<a href='javascript:void(0)'  onClick="window.open(location,'_blank','width=800, height=900'); return false;" >Html name </a>-->

                                            </div>
                                        </div>
                                    </li>
            
            
                                </ul>
                                <p></p>
                            </div>
                        </div>
            
                        <?php
                        
                    }
                    if(1==1) 
                    {
                        ?>
                         <div class="col-sm-12 mr_o1ff mb-3 text-center ">
                             <button style="text-align: center;  " class="btn btn-primary" onclick="all_show(this)" data-id="<?=$book_ID?>"><i class="fa fa-refresh"></i> View More</button>
                        </div>
                       <?php
                    }
                    if(count($subject_in_material)==0)
                    {
                       ?>
                         <div class="col-sm-12">
                             <h3 style="text-align: center;  padding-bottom: 23px;">Comming Soon...</h3>
                        </div>
                       <?php
                    }
                    }
                    
                    if(count($books)==0)
                    {
                       ?>
                         <div class="col-sm-12">
                             <h3 style="text-align: center;  padding-bottom: 23px;">Comming Soon...</h3>
                        </div>
                       <?php
                    }
                ?>
                </div>
    

                <?php
            }
            if(count($subject_check)==0)
            {
               ?>
                 <div class="row justify-content-center">
                     <h3>Up Comming ...</h3>
                </div>
               <?php
            }
        ?>
                
    </div>
</section>


<!--End Portfolio-->
<script>
    $('.accordion-button').click(function () {
        alert();
    });
    
    function read_more(dataid)
    {
        var id=$(dataid).attr('data-id');
        $('.read_more_'+id).toggleClass('d-none');
       // alert();
    }
    function all_show(dataid)
    {
        var id=$(dataid).attr('data-id');
        $(dataid).parent().toggleClass('d-none');
        $('.all_c_show_'+id).removeClass('d-none');
        
       //alert(id);
    }
</script>