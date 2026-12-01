<!-- start hero -->
<section class=" dark-bg1 pb-4" id="home" style="padding-top: 150px;">
    <?php
        $copyright=$this->db->query('select * from termsandconditions')->result_array();
    ?>
<!-- <div class="text-block"> -->
<div class="container">
<div class="row ">
<div class="col-lg-12">
    <div class="card rounded shadow" >
  <div class="card-body">
    <h3 class="card-title d-flex justify-content-center" style="font-family:Times New Roman, Times, serif ;">
        <i>Cancellation policy</i>
        <hr>
    </h3>
    <p class="card-text mt-5" style="font-family:Times New Roman, Times, serif ; font-style:italic;" ><?php echo $copyright[0]['cancellation']; ?></p>
    <!-- <a href="#" class="btn btn-primary">Go somewhere</a> -->
  </div>
<!-- </div> -->
</div>
</div>
</div>
</div>

</section>  
