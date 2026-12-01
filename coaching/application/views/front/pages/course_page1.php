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
    .mr_off
    {
        margin-right:7%;
    }
    .font_new_s1
    {
        -webkit-text-stroke: 3px #030b20;
        color: white;
        letter-spacing: 10px;
    }
    @media only screen and (max-width: 768px)
    {
        .mr_off
        {
            margin:0 10px;
        }
    }
    
</style>
<!--Start Portfolio-->
<section class="portfolio-page ">
    <div class="container">
        <div class="row justify-content-left">
            <div class="col-lg-6">
                <div class="common-heading pp">
                    <span></span>
                    <h2>
                        <?php echo $class_table[0]['className'] ?>
                    </h2>
                </div>
            </div>

        </div>
        <div class="row card-list">

            <div class="col-lg-4 col-md-6 grid-sizer"></div>

            <div class="col-lg-4 col-sm-6 single-card-item home">
                <h4>Course Description</h4>

            </div>
            <!--material-->
            <div class="col-lg-12 col-sm-12 single-card-item Materials mt-0">
                <?php 
                    $getBannerSlider = $this->db->query('select * from banner_slider where status=1')->result_array();
                    if(count($getBannerSlider) > 0)
                    {
                ?>
                <div class="row my-3 justify-content-center">
                    <div class="col-sm-12 col-md-10 col-lg-10">
                        <div id="carouselExampleIndicators" class="carousel slide" data-bs-autoplay="true"
                            data-bs-interval="2000" data-bs-ride="carousel">
                            <?php 
                                foreach($getBannerSlider as $k=>$v)
                                {
                            ?>
                            <div class="carousel-indicators">
                                <button type="button" data-bs-target="#carouselExampleIndicators"
                                    data-bs-slide-to="<?= $k; ?>" class="<?= $k == 0 ? 'active' : '' ?>" <?=$k==0
                                    ? 'aria-current="true"' : '' ?>></button>
                            </div>
                            <?php } ?>
                            <div class="carousel-inner">
                                <?php 
                                    foreach($getBannerSlider as $k=>$v)
                                    {
                                ?>
                                <div class="carousel-item <?= $k == 0 ? 'active' : '' ?>">
                                    <img src="<?= base_url().''.$v['imageUrl']; ?>" class="d-block w-100" alt="..." style="height:400px;">
                                </div>
                                <?php } ?>
                            </div>
                        </div>
                    </div>
                </div>
                <?php } ?>
                <!--subject name  if that availbale in material table -->
                <?php
                $subject_check= $this->db->query('select * from subject where class="'.$class_ID.'"')->result_array();
                
                 ?>

            </div>
            <!--end material-->
            <div class="col-lg-4 col-sm-6 single-card-item graphic">

            </div>
        </div>

        <div class="col-lg-4 col-sm-6 single-card-item app">

        </div>


    </div>
    </div>
</section>
<section class="pad-tb">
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
                                $subject_in_material= $this->db->query('select * from materials_pyq where subject="'.$subject_ID.'"')->result_array();
                            //     echo "<pre>";
                            // print_r($subject_in_material);
                            // echo "</pre>";
                                $book_ID=$subject_in_material[0]['book'];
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
                            foreach($subject_in_material as $object_subject_in_material)
                            {
                                $chapter_lesson_ID=$object_subject_in_material['lessonName'];
                                $book_ID=$object_subject_in_material['book'];
                                ?>



                    <div class="card shadow col-md-5 col-sm-12 mr_off mb-3" style="border-top: 4px solid red; ">
                        <div class="card-body">

                            <h5 class="card-title d-flex justify-content-center">
                                <?php 
                                // book name like physcis, bio name from id
                                 $book_in_material= $this->db->query('select bookName from books where  Id='.$book_ID)->result_array();
                                 //echo $book_in_material[0]['bookName'] ;
                            ?>
                                <?php 
                                                        // chapter name from id
                                                             $subject_in_material= $this->db->query('select lessonName from lessons where  Id='.$chapter_lesson_ID)->result_array();
                                                             echo $subject_in_material[0]['lessonName'] ;
                                                        ?>
                            </h5>
                            <h6 class="card-subtitle mb-2 text-muted">

                            </h6>
                            <p class="card-text"></p>
                            <ul class="list-group list-group-flush">


                                <li class="list-group-item">
                                    <div class="row">
                                        <!--<div class="col-6"><b>Theory :</b></div>-->

                                        <div class="col-4">
                                            <a href="<?php echo $object_subject_in_material['pyq']  ?>"
                                                target="_blank" class="mt110 btn-main btn-small bg-btn3 lnk">PYQ</a>
                                        </div>
                                        <div class="col-4">
                                            <a href="<?php echo $object_subject_in_material['theory']  ?>"
                                                target="_blank" class="mt110 btn-main btn-small bg-btn3 lnk">Theory</a>
                                        </div>
                                        <div class="col-4">
                                            <a href="<?php echo $object_subject_in_material['excercise']  ?>"
                                                target="_blank"
                                                class="mt110 btn-main btn-small bg-btn3 lnk">Excercise</a>
                                        </div>
                                    </div>
                                </li>


                            </ul>
                            <p></p>
                        </div>
                    </div>

                    <?php
                            }
                        
                        ?>
                        </div>
            
        
                        <?php
                    }
                    ?>
                
    </div>
</section>
<!--End Portfolio-->
<script>
    $('#carouselExampleIndicators').carousel({
        interval: 2000,
        wrap: true,
        autoplay: true
    });
    alert();
    $('.accordion-button').click(function () {
        alert();
    });
</script>