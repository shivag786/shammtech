<!--Breadcrumb Area-->
    <section class="breadcrumb-area banner-3">
      <div class="text-block">
        <div class="container">
          <div class="row">
            <div class="col-lg-12 v-center">
              <div class="bread-inner">
                <?php 
                  if($this->uri->segment('2') == 'new_login')
                  {
                ?>
                <div class="bread-menu">
                  <ul>
                    <li><a href="<?php echo base_url(); ?>">Home</a></li>
                    <li><a >Sign in with mobile number</a></li>
                  </ul>
                </div>
                <div class="bread-title">
                  <h2><a >Sign in with mobile number</a></h2>
                </div>
                <?php }else{ ?>
                <div class="bread-menu">
                  <ul>
                    <li><a href="<?php echo base_url(); ?>">Home</a></li>
                    <li><a ><?php echo $class_table[0]['className']??ucwords(str_replace('_',' ',$this->uri->segment(2))) ?></a></li>
                  </ul>
                </div>
                <div class="bread-title">
                  <h2><a ><?php echo $class_table[0]['className']??ucwords(str_replace('_',' ',$this->uri->segment(2))) ?></a></h2>
                </div>
                <?php } ?>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>
    <!--End Breadcrumb Area-->