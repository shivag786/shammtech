<div class="container-fluid">
    <div class="row">
        <div class="col-lg-12 col-sm-12 col-md-12" style="background-image:url('<?php echo base_url(); ?>assets/banner1.jpg');background-size:cover;height:300px;background-repeat:no-repeat;background-position:center;">
        </div>
    </div>
</div>

<section style="background-color:white; padding-top:30px;padding-bottom:30px">
<div class="container ">
    <div class="row">
      <div class="col-md-3 text-center" style="
    border: 1px solid white;
    box-shadow: 1px 1px 2px 3px #ded2d2c4;
    padding: 20px;
    background-color: white;
    border-radius: 10px 10px;
    margin:20px;
">
            <img width="60" height="60" src="https://cdn2.exam.net/website-all-languages/wp-content/uploads/2021/08/empower-every-student.png" class="attachment-large size-large" alt="" loading="lazy" style="    margin: 10px;">
            <br>
            <h5 style="color: #5C5C5C;">Empower every student</h5>
            <p class="elementor-heading-title elementor-size-default">Customize exams to empower each student’s individual needs and let their knowledge shine.</p>
        </div>
           <div class="col-md-3 text-center" style="
    border: 1px solid white;
    box-shadow: 1px 1px 2px 3px #ded2d2c4;
    padding: 20px;
    background-color: white;
    border-radius: 10px 10px;
    margin:20px;
">
            <img width="60" height="60" src="https://cdn2.exam.net/website-all-languages/wp-content/uploads/2021/08/everything-you-need-ico.png" class="attachment-large size-large" alt=""
            style="    margin: 10px;"
            loading="lazy">
            <br>
            <h5 style="color: #5C5C5C;">Everything you need</h5>
            <p class="elementor-heading-title elementor-size-default">Customize exams to empower each student’s individual needs and let their knowledge shine.</p>
        </div>
           <div class="col-md-3 text-center" style="
    border: 1px solid white;
    box-shadow: 1px 1px 2px 3px #ded2d2c4;
    padding: 20px;
    background-color: white;
    border-radius: 10px 10px;
    margin: 20px;
">
            <img width="60" height="60" src="https://cdn2.exam.net/website-all-languages/wp-content/uploads/2021/08/make-it-simple-ico.png"
            style="    margin: 10px;"
            class="attachment-large size-large" alt="" loading="lazy">
            <br>
            <h5 style="color: #5C5C5C;">Make it simple</h5>
            <p class="elementor-heading-title elementor-size-default">Customize exams to empower each student’s individual needs and let their knowledge shine.</p>
        </div>
    </div>
    </div>
    </section>

<!--<section style="background-color:#fafafa;    padding: 30px;">-->
<section style="background-color: #152235;
    background-image: url(https://cdn2.exam.net/website-all-languages/wp-content/uploads/2021/08/pattern-testimonial.png);
    background-position: center center;
    background-repeat: no-repeat;
    background-size: cover;
    padding:20px;
    color:white">
<div class="container ">
    <h3 class="text-center mt-3">A Revolutionary Step in the Online Examination System</h3>
    <hr>
    <div class="row my-3 text-center">
        <!--<div class="col-lg-4 col-sm-12 col-md-4">-->
        <!--    <img src="<?php echo base_url(); ?>assets/about.png" style="width:100%;height:400px;object-fit:cover;opacity:0.8;">-->
        <!--</div>-->
        <div class="col-lg-12 col-sm-12 col-md-12">
           
            <p style="font-family:ui-sans-serif;">It is an exceptional platform for conducting online exams and
solving all your preparation doubts. It is a smooth platform to use and enhances the flow of information.
One stop solution for online examination and assessment. It would solve all your problems in preparation for the exam. The platform is effortless to use and transmit information
Easy registration, click away tricks, and simple test creation. Signing in and concurring. Safe data encrypted information.</p>
        </div>
    </div>
</div> 
</section>
<section style="background-color:white; padding: 20px;">
<div class="container">
    <div class="row">
        <div class="col-lg-12 col-sm-12 col-md-12">
            <h3 class="text-center my-3" style=
            "font-family: "Karla", Sans-serif;">Choose your exam</h3>
            <hr>
            <?php 
                if(count($exams) > 0)
                {
            ?>
                <div class="row mb-3">
                    <?php
                        foreach($exams as $key=>$value)
                        {
                    ?>
                    <div class="col-lg-3 col-sm-12 col-md-4 p-3" style="height:425px;margin:5px">
                        <div style="background-color:white;
                        box-shadow:0px 1px 2px 1px grey;border-radius:3px 3px;" class="px-3 pt-3 pb-3 w-100 text-center">
                            <img src="<?php echo base_url(); ?><?php echo $value['examImage']; ?>" class="w-100" style="height:150px;">
                            <hr>
                            <a href="<?php echo base_url(); ?>home/examDetail/<?php echo $value['ex_id']; ?>" style="text-decoration:none;text-align:justify"><b><?php echo $value['ex_title']; ?></b></a>
                            
                            <p style="height:100px;"><?php echo substr($value['ex_description'],0,100); ?></p>
                            <p class="mb-4" style="font-size:20px;font-weight:bold;font-style:italic;"><?php echo ($value['examPrice'] > 0 ) ? ('Rs.'.$value['examPrice']) : '<i>Free</i>' ; ?></p>
                            <a class="btn-style-four startQuiz mt-2 mb-2" href="<?php echo base_url(); ?>home/enroll/<?php echo $value['ex_id']; ?>">Start Exam</a>
                        </div>
                        
                    </div>
                    <?php } ?>
                </div>
            <?php  
                }else{
            ?>
                <h3>No Exams Found</h3>
            <?php } ?>
        </div>
    </div>
</div>
</section>

<style>
    .ell {
    color: #FFFFFF;
    font-family: "Karla", Sans-serif;
    font-size: 21px;
    font-weight: 400;
    line-height: 24.55px;
    margin-top:10px;
}
.ttitle {
    color: #F89831;
    font-family: "Karla", Sans-serif;
    font-size: 21px;
    font-weight: 700;
    line-height: 24.55px;
}
</style>
<section style="background-color: #152235;
    background-image: url(https://cdn2.exam.net/website-all-languages/wp-content/uploads/2021/08/pattern-testimonial.png);
    background-position: center center;
    background-repeat: no-repeat;
    background-size: cover;
    padding:20px">
<div class="container text-center" style="    max-width: 797px;
    min-height: 350px;padding-top:35px">
    <img width="46" height="35" src="https://cdn2.exam.net/website-all-languages/wp-content/uploads/2021/08/quote.png" class="attachment-large size-large" alt="" loading="lazy">
    <br>
    <p class="ell">we has saved me so much time. I use it for all homework tests and exams.  It's easy to create exams, easy to correct, easy to attach documents and audio files. Clear for students. It is good that the students can get a response directly in self-correcting tests.</p>
    <br>
    <p class="ttitle">Nepe Kuqi</p>
    </div>
    </section>

<style>
    .batches-section {
    padding: 100px 0 !important;
    height: auto !important;
}
.batchs-box img {
    width: 60px;
    height: 60px;
}
.batchs-box h2 {
    width: 100%;
    display: block;
    font-size: 20px;
    font-family: 'Manrope-Bold';
    margin: 10px 0px 20px;
    padding: 0px;
    font-weight: normal;
}
.batchs-box p {
    color: #707176;
    display: block;
    margin: 0px;
    padding: 0px;
}
.common-paragraph {
    font-family: 'Manrope-Regular';
    font-size: 16px;
    font-weight: normal;
    line-height: 28px;
    margin: 0px;
    padding: 0px;
}
.batchs-box {
    width: 309px;
    height: 250px;
    text-align: center;
    display: inline-block;
    padding: 25px;
    
</style>
<div class="batches-section">
  <h2 class="page-title wow fadeInUp text-center" data-wow-duration="300" data-wow-delay="200ms" style="visibility: visible; animation-delay: 200ms; animation-name: fadeInUp;">Hurry up! </h2>
  <div class="container">
    <div class="row">
      <div class="col-md-3 col-xs-6">
        <div class="card batchs-box wow fadeInUp" data-wow-duration="300" data-wow-delay="100ms" style="visibility: visible; animation-delay: 100ms; animation-name: fadeInUp;"> <img src="http://examwinnerapp.com/public/images/front/batches/batch-icon01.png" alt="">
          <h2>Classroom</h2>
          <p class="common-paragraph">Lorem ipsum dolor sit amet, eam ex probo tation tractatos. Ut vel hinc solet tincidunt.</p>
        </div>
      </div>
      <div class="col-md-3 col-xs-6">
        <div class="card batchs-box wow fadeInDown" data-wow-duration="300" data-wow-delay="100ms" style="visibility: visible; animation-delay: 100ms; animation-name: fadeInDown;"> <img src="http://examwinnerapp.com/public/images/front/batches/batch-icon02.png" alt="">
          <h2>Online Test Series</h2>
          <p class="common-paragraph">Lorem ipsum dolor sit amet, eam ex probo tation tractatos. Ut vel hinc solet tincidunt.</p>
        </div>
      </div>
      <div class="col-md-3 col-xs-6">
        <div class="card batchs-box wow fadeInUp" data-wow-duration="300" data-wow-delay="100ms" style="visibility: visible; animation-delay: 100ms; animation-name: fadeInUp;"> <img src="http://examwinnerapp.com/public/images/front/batches/batch-icon03.png" alt="">
          <h2>Live Classes</h2>
          <p class="common-paragraph">Lorem ipsum dolor sit amet, eam ex probo tation tractatos. Ut vel hinc solet tincidunt.</p>
        </div>
      </div>
      <div class="col-md-3 col-xs-6">
        <div class="card batchs-box wow fadeInDown" data-wow-duration="300" data-wow-delay="100ms" style="visibility: visible; animation-delay: 100ms; animation-name: fadeInDown;"> <img src="http://examwinnerapp.com/public/images/front/batches/batch-icon04.png" alt="">
          <h2>Past Year Papers</h2>
          <p class="common-paragraph">Lorem ipsum dolor sit amet, eam ex probo tation tractatos. Ut vel hinc solet tincidunt.</p>
        </div>
      </div>
      <div class="col-md-3 col-xs-6">
        <div class="card batchs-box wow fadeInUp" data-wow-duration="300" data-wow-delay="200ms" style="visibility: visible; animation-delay: 200ms; animation-name: fadeInUp;"> <img src="http://examwinnerapp.com/public/images/front/batches/batch-icon05.png" alt="">
          <h2>Concept Videos</h2>
          <p class="common-paragraph">Lorem ipsum dolor sit amet, eam ex probo tation tractatos. Ut vel hinc solet tincidunt.</p>
        </div>
      </div>
      <div class="col-md-3 col-xs-6">
        <div class="card batchs-box wow fadeInDown" data-wow-duration="300" data-wow-delay="200ms" style="visibility: visible; animation-delay: 200ms; animation-name: fadeInDown;"> <img src="http://examwinnerapp.com/public/images/front/batches/batch-icon06.png" alt="">
          <h2>Study Material</h2>
          <p class="common-paragraph">Lorem ipsum dolor sit amet, eam ex probo tation tractatos. Ut vel hinc solet tincidunt.</p>
        </div>
      </div>
      <div class="col-md-3 col-xs-6">
        <div class="card batchs-box wow fadeInUp" data-wow-duration="300" data-wow-delay="200ms" style="visibility: visible; animation-delay: 200ms; animation-name: fadeInUp;"> <img src="http://examwinnerapp.com/public/images/front/batches/batch-icon07.png" alt="">
          <h2>Motivation &amp; Guidance</h2>
          <p class="common-paragraph">Lorem ipsum dolor sit amet, eam ex probo tation tractatos. Ut vel hinc solet tincidunt.</p>
        </div>
      </div>
      <div class="col-md-3 col-xs-6">
        <div class="card batchs-box wow fadeInDown" data-wow-duration="300" data-wow-delay="200ms" style="visibility: visible; animation-delay: 200ms; animation-name: fadeInDown;"> <img src="http://examwinnerapp.com/public/images/front/batches/batch-icon08.png" alt="">
          <h2>Exams</h2>
          <p class="common-paragraph">Lorem ipsum dolor sit amet, eam ex probo tation tractatos. Ut vel hinc solet tincidunt.</p>
        </div>
      </div>
    </div>
  </div>
</div>



<section style="background-color:white">
<div class="container">
    <div class="row mb-5">
        <div class="col-lg-12 col-sm-12 col-md-12">
            <h3 class="text-center my-3">Exam Winners</h3>
            <hr>
            <div class="row text-center" style="justify-content:space-around;">
                <div class="col-lg-2 col-sm-12 col-md-3 p-3" style="text-align:-webkit-center;box-shadow:0px 2px 3px black;">
                    <div style="border:1px solid black;border-radius:50%;background-image:url('<?php echo base_url(); ?>upload/propic.png');background-size:contain;height:100px;max-width:100px;background-position:center;" class="pb-3 w-100 text-center">
                    </div>
                    <p><b>Hiren Shah</b></p>
                </div>
                <div class="col-lg-2 col-sm-12 col-md-3 p-3" style="text-align:-webkit-center;box-shadow:0px 2px 3px red;">
                    <div style="border:1px solid red;border-radius:50%;background-image:url('<?php echo base_url(); ?>upload/propic.png');background-size:contain;height:100px;max-width:100px;background-position:center;" class="pb-3 w-100 text-center">
                    </div>
                    <p><b>Sahil Khurana</b></p>
                </div>
                <div class="col-lg-2 col-sm-12 col-md-3 p-3" style="text-align:-webkit-center;box-shadow:0px 2px 3px blue;">
                    <div style="border:1px solid blue;border-radius:50%;background-image:url('<?php echo base_url(); ?>upload/propic.png');background-size:contain;height:100px;max-width:100px;background-position:center;" class="pb-3 w-100 text-center">
                    </div>
                    <p><b>Aryan Godani</b></p>
                </div>
                <div class="col-lg-2 col-sm-12 col-md-3 p-3" style="text-align:-webkit-center;box-shadow:0px 2px 3px green;">
                    <div style="border:1px solid green;border-radius:50%;background-image:url('<?php echo base_url(); ?>upload/propic.png');background-size:contain;height:100px;max-width:100px;background-position:center;" class="pb-3 w-100 text-center">
                    </div>
                    <p><b>Uday Shekhawat</b></p>
                </div>
                <div class="col-lg-2 col-sm-12 col-md-3 p-3" style="text-align:-webkit-center;box-shadow:0px 2px 3px orange;">
                    <div style="border:1px solid orange;border-radius:50%;background-image:url('<?php echo base_url(); ?>upload/propic.png');background-size:contain;height:100px;max-width:100px;background-position:center;" class="pb-3 w-100 text-center">
                    </div>
                    <p><b>Shiva Gupta</b></p>
                </div>
            </div>
        </div>
    </div>
</div>
</section>
