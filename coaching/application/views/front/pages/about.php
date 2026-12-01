    <?php $logo= $this->db->query('select * from about_us')->result_array();  ?>

<section class="breadcrumb-area banner-6">
<div class="text-block">
<div class="container">
<div class="row">
<div class="col-lg-12 v-center">
<div class="bread-inner">
<div class="bread-menu wow fadeInUp" data-wow-delay=".2s">
<ul>
<!-- <li><a href="index.html">Home</a></li> -->
<!-- <li><a href="#">Contact </a></li> -->
</ul>
</div>
<div class="bread-title wow fadeInUp" data-wow-delay=".5s">
<h2>Contact Us</h2>
</div>
</div>
</div>
</div>
</div>
</div>
</section>


<section class="contact-page pad-tb">
<div class="container">
<div class="row justify-content-center">
<div class="col-lg-6 v-center">
<div class="common-heading text-l">
<span>Contact Now</span>
<h2 class="mt0 mb0">Have Question? Write a Message</h2>
<p class="mb60 mt20">We will catch you as early as we receive the message</p>
</div>
<div class="form-block">
<form id="postForm" class="w-100" action="<?php echo base_url(); ?>home/postcontact" method="post" enctype="multipart/form-data">
<div class="row">
<div class="form-group col-sm-6">
<input type="text" name="name" placeholder="Enter name" required data-error="Please fill Out">
<div class="help-block with-errors"></div>
</div>
<div class="form-group col-sm-6">
<input type="email" name="email" placeholder="Enter email" required>
<div class="help-block with-errors"></div>
</div>
</div>
<div class="row">
<div class="form-group col-sm-6">

<input type="text" name="mobile" placeholder="Enter mobile" required data-error="Please fill Out">
<div class="help-block with-errors"></div>
 </div>
<div class="form-group col-sm-6">
<!-- <select name="Dtype" id="Dtype" required>
<option value="">Select Requirement</option> 
<option value="web">web</opti$on>
<option value="graphic">graphic</option>
<option value="video">video</option>
</select> -->
<div class="help-block with-errors"></div>
</div>
</div>
<div class="form-group">
<textarea name="message"  rows="6" placeholder="Enter your message" required></textarea>
<div class="help-block with-errors"></div>
</div>
<button type="submit"  class="btn lnk btn-main bg-btn">Submit <span class="circle"></span></button>
<div id="msgSubmit" class="h3 text-center hidden"></div>
<div class="clearfix"></div>
</form>
</div>
</div>
<div class="col-lg-5 v-center">
<div class="contact-details">
<div class="contact-card wow fadeIn" data-wow-delay=".2s">
<div class="info-card v-center">
<span><i class="fas fa-phone-alt"></i> Phone:</span>
<div class="info-body">
<p>Assistance hours: Monday – Friday, 9 am to 5 pm</p>
<a href="<?php echo $logo[0]['contact1']?>"><?php echo $logo[0]['contact1']?></a>
</div>
</div>
</div>
<div class="email-card mt30 wow fadeIn" data-wow-delay=".5s">
<div class="info-card v-center">
<span><i class="fas fa-envelope"></i> Email:</span>
<div class="info-body">
<p>Our support team will get back to in 24-h during standard business hours.</p>
<a href="<?php echo $logo[0]['email']?>"><span class="__cf_email__" data-cfemail="ef86818980af8d9a9c86818a9c9c818e828ac18c8082"><?php echo $logo[0]['email']?></span></a>

</div>
</div>
</div>
<div class="skype-card mt30 wow fadeIn" data-wow-delay=".9s">
<div class="info-card v-center">
<span><i class="fa fa-map-marker"></i> Address:</span>
<div class="info-body">
<p>We Are Available: Monday – Saturday, 9 am to 5 pm</p>
<a href="skype:niwax.company?call"><?php echo $logo[0]['address']?></a>
</div>
</div>
</div>
</div>
</div>
</div>
</div>
</section>

<script src="//cdn.jsdelivr.net/npm/sweetalert2@11"></script>


<script>
  
  $('#postForm').on('submit',function(e)
    {
        e.preventDefault();
        let data = $(this).serialize();
        $.ajax({
            url:$(this).attr('action'),
            data:data,
            type:$(this).attr('method'),
            success:function(res)
            {
                let parse = JSON.parse(res);
                if(parse.status == 'success')
                {
                      Swal.fire(
                        'Success',
                        'Thank You For Enqiry  We Will revert you Soon . ',
                        'success'
                      ).then(() => {
                            window.location.reload();  
                      })
                      
                    }else{
                      Swal.fire(
                        'Error',
                        'Something Went Wrong',
                        'error'
                      );  
                    }
            }
        })
    })
</script>