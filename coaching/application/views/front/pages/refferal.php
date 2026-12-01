<section class="hero-section hero-bg-bg1 bg-gradient dark-bg1" id="home">
    <?php
        $getheading=$this->db->query('select * from refferal')->result_array();
    ?>
<div class="text-block">
<div class="container">
<div class="row">
<div class="col-lg-6 v-center">
<div class="header-heading">
  <h3 class="wow fadeInUp text-left" data-wow-delay=".2s">
      <?php echo $getheading[0]['heading']; ?>
  </h3>
  <p class="wow fadeInUp text-left" data-wow-delay=".4s"><?php echo $getheading[0]['paragraph'];?>.</p>
  <button href="#" onclick="myFunction()" class="btn-main bg-btn lnk wow fadeInUp" data-wow-delay=".6s" id="copybtn">Copy This link 
    <i class="fas fa-chevron-right fa-icon"></i><span class="circle"></span></button>
    <input type="text" value="<?php echo base_url()?>/home/registration<?php echo $value['Id'] ?>/quick" id="myInput" class="form-control mt-2">
    <!-- <a href="<?php echo base_url()?>course" class=" btn-main bg-btn3 lnk nav-link wow fadeInUp mt-2" data-wow-delay=".6s">Learn from Courses
    <i class="fas fa-chevron-right fa-icon"></i> <span class="circle"></span></a>  -->   
</div>
</div>
<div class="col-lg-6 v-center">
<div class="single-image wow fadeIn" data-wow-delay=".5s">
  <!-- <img src="images/home-banner__illust.svg" alt="web development" class="img-fluid" /> -->
  <img src="<?php echo base_url()?>assets/images/refferal.jpg" alt="web development" class="img-fluid" />
</div>
</div>
</div>
</div>
</div>
</section>
<script>
function myFunction() {
  // Get the text field
  var copyText = document.getElementById("myInput");

  // Select the text field
  copyText.select();
  copyText.setSelectionRange(0, 99999); // For mobile devices

  // Copy the text inside the text field
  navigator.clipboard.writeText(copyText.value);
  
  // Alert the copied text
  alert("Copied the text: " + copyText.value);
  document.getElementById("copyy").innerHTML = "url copied !"; 
  
}
</script>
<!--End Hero-->
