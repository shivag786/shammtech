<!--Breadcrumb Area-->
  <section class="breadcrumb-area banner-1" data-background="images/banner/9.jpg">
    <div class="text-block">
      <div class="container">
        <div class="row">
          <div class="col-lg-12 v-center">
            <div class="bread-inner">
              <div class="bread-menu mt-4">
                <ul>
                  <li><a href="<?php echo base_url()?>">Home</a></li>
                  <li><a href="javascript:void(0)">Blogs</a></li>
                </ul>
              </div>
              <div class="bread-title">
                <h2>Blogs</h2>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>
  <!--End Breadcrumb Area-->
  <!--Start About-->
<section class="about-agency pad-tb block-1">
    <div class="container p-4 ">
        <div class="row">
            <div class="col-md-9 col-sm-9 col-lg-9">
                <div class="row">
                <?php
                $blog=$this->db->query('select * from blog where status="active"')->result_array(); 
                if (count($blog)>0) {
                foreach ($blog as $key => $blogcontent) {
                ?>
                <div class="col-md-6 col-lg-6 col-xl-6 col-sm-6  rounded p-3">
                    <img class="card-img-top rounded-top border" style="height:14rem;" src="<?php echo base_url(); ?><?php echo $blogcontent['image']; ?>" alt="Card image cap">
                    <div class="rounded-bottom p-4   color-black bg-white border shadow">
                        <label>
                        <b><?php echo $blogcontent['name'];?></b>
                        </label>
                        <p class="p-1"style="height:5rem!important;">
                        <?php echo substr($blogcontent['short_description'],0,70);?>
                        </p>
                        <a href="<?php echo base_url()?>home/mainblogPage/<?php echo $blogcontent['slug'];?>" class="color-red">Read Post</a>
                    </div>
                </div>
                <?php
                 } 
                ?>
                <?php  } ?>
                </div>
            </div>
        </div>
    </div>
</section>
