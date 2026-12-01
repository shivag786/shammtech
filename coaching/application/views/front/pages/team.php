<!--Breadcrumb Area-->
  <section class="breadcrumb-area banner-4">
    <div class="text-block">
      <div class="container">
        <div class="row">
          <div class="col-lg-12 v-center">
            <div class="bread-inner">
              <div class="bread-menu">
                <ul>
                  <li><a href="index.html">Home</a></li>
                  <li><a href="#">Team</a></li>
                </ul>
              </div>
              <div class="bread-title">
                <h2>Our Leaders</h2>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>
  <!--End Breadcrumb Area-->
  <!--Start Team Leaders-->
  <section class="team bg-gradient99 pad-tb">
    <div class="container">
      <div class="row justify-content-center">
        <div class="col-lg-8">
          <div class="common-heading ptag">
            <span>We Are Awesome</span>
            <h2>Our Managing Directors</h2>
            <p class="mb0">Lorem Ipsum is simply dummy text of the printing and typesetting industry.</p>
          </div>
        </div>
      </div>
      <div class="row justify-content-center">
        <?php $team=$this->db->order_by('id','desc')->get_where('director')->result_array();
          foreach ($team as $key => $value) {
           ?>
           <div class="col-lg-4 col-sm-6">
          <div class="full-image-card hover-scale">
            <div class="image-div"><a href="#"><img src="<?php echo base_url($value["photo"]); ?>" alt="team" class="img-fluid"/></a></div>
            <div class="info-text-block">
              <h4><a href="#"><?php echo $value['test1']; ?></a></h4>
              <p><?php echo $value['test2']; ?></p>
            </div>
          </div>
        </div>
           <?php
          }
         ?>
       
      </div>
    </div>
  </section>
  <!--End Team Leaders-->
  <!--Start Team Members-->
  <section class="team pad-tb deep-dark">
    <div class="container">
      <div class="row justify-content-center">
        <div class="col-lg-8">
          <div class="common-heading ptag">
            <span>We Are Awesome</span>
            <h2>Our Team Members</h2>
            <p class="mb0">Lorem Ipsum is simply dummy text of the printing and typesetting industry.</p>
          </div>
        </div>
      </div>
      <div class="row">
        <?php $team=$this->db->order_by('id','desc')->get_where('team')->result_array();
          foreach ($team as $key => $value) {
           ?>
           <div class="col-lg-3 col-sm-6">
          <div class="full-image-card hover-scale">
            <div class="image-div"><a href="#"><img src="<?php echo base_url($value["photo"]); ?>" alt="team" class="img-fluid"/></a></div>
            <div class="info-text-block">
              <h4><a href="#"><?php echo $value['test1']; ?></a></h4>
              <p><?php echo $value['test2']; ?></p>
            </div>
          </div>
        </div>
           <?php
          }
         ?>
        
        
        
      </div>
    </div>
  </section>
  <!--End Team Members-->