<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
<script src="<?php echo base_url(); ?>assets/course/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
<script src="<?php echo base_url(); ?>assets/js/vendor/modernizr-3.5.0.min.js"></script>
<script src="<?php echo base_url(); ?>assets/js/plugin.min.js"></script>
<script src="<?php echo base_url(); ?>assets/js/main.js"></script>
<!-- link for slick slider -->

<script type="text/javascript" src="//code.jquery.com/jquery-migrate-1.2.1.min.js"></script>
<script type="text/javascript" src="<?php echo base_url()?>slick/slick/slick.min.js"></script>
<script src="<?php echo base_url(); ?>assets/course/vendor/OwlCarousel/owl.carousel.js"></script>

 <!-- js placed at the end of the document so the pages load faster -->
      <!--common script file-->
      <script src="<?php echo base_url(); ?>js/main.js"></script>      
      <script src="<?php echo base_url(); ?>js/swiper.min.js"></script>      
      <script>
   $(window).on('load',function(){
   var delayMs = 4000; // delay in milliseconds
   setTimeout(function(){
        $('#leadModal').modal('show');
    }, delayMs);
   });   
      </script>    



 <script type="text/javascript">

$(document).ready(function(){
    $('.nav-title').html('HENRY CLASSES');
  $('.owl-carousel').owlCarousel({
    loop:false,
    margin:10,
    spaceBetween: 10,   
    navText:["<div class='nav-btn prev-slide'><</div>","<div class='nav-btn next-slide'>></div>"],
    nav:true,
    responsive:{
        0:{
            items:1
        },
        600:{
            items:2
        },
        1000:{
            items:4
        }
    }
});
});

$('.center').slick({
  centerMode: true,
  centerPadding: '60px',
  slidesToShow: 3,
  responsive: [
    {
      breakpoint: 768,
      settings: {
        arrows: false,
        centerMode: true,
        centerPadding: '40px',
        slidesToShow: 3
      }
    },
    {
      breakpoint: 480,
      settings: {
        arrows: false,
        centerMode: true,
        centerPadding: '40px',
        slidesToShow: 1
      }
    }
  ]
});
</script>
<script >
$('#carouselExampleIndicators').carousel({
        interval: 2000,
        wrap: true,
        autoplay: true
    });
$('.slider').slick({
  centerMode: true,
  centerPadding: '50px',
  slidesToShow: 4,
  responsive: [
    {
      breakpoint: 768,
      settings: {
        arrows: false,
        centerMode: true,
        centerPadding: '40px',
        slidesToShow: 3
      }
    },
    {
      breakpoint: 480,
      settings: {
        arrows: false,
        centerMode: true,
        centerPadding: '10px',
        slidesToShow: 1
      }
    }
  ]
});
</script>
<script>
    var swiper = new Swiper(".mySwiper", {
      slidesPerView: 3,
      spaceBetween: 10,
      slidesPerGroup: 3,
      loop: true,
      loopFillGroupWithBlank: true,
      pagination: {
        el: ".swiper-pagination",
        clickable: true,
      },
      navigation: {
        nextEl: ".swiper-button-next",
        prevEl: ".swiper-button-prev",
      },
    });
// $('.autoplay').slick({
//   slidesToShow: 1,
//   slidesToScroll: 1,
//   autoplay: true,
//   autoplaySpeed: 2000,
// });


$('.btn_load').click(function(){
   var oname=$(this).html();
   
    $(this).html(' <i class="fa fa-spinner fa-spin"></i>  Please wait');
    
    setTimeout(function(){
       
        $('.btn_load').html(oname);
    }, 3300);
     
     
});
</script>
<script src="//cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<?php
if($this->session->flashdata('success'))
{
  
  ?>
    <script>
        Swal.fire('Success', '<?=$this->session->flashdata('success')?>', 'success');
    </script>
  <?php
}
if($this->session->flashdata('error'))
{
  ?>
    <script>
        Swal.fire('Error','<?=$this->session->flashdata('error')?>', 'error' );  
    </script>
  <?php
}
?>

<?php 
    if(isset($_SESSION['isRegister_2222']))
    {
        ?>
        <script>
        Swal.fire({
            icon:"info",
            html:"<div class='form-group'><h5>Do you want to apply Scholarship Form?</h5></div>",
            confirmButton:true,
            confirmButtonText:"Yes",
            cancelButtonText:"No",
            showCancelButton:true
        }).then((result) => {
            if(result.isConfirmed)
            {
                location.href="<?= base_url(); ?>apply/scholarship-test-apply-list";   
            }
        });
        </script>
        <?php 
    }
    unset($_SESSION['isRegister']);
   
    if($page_name !='new_profile' && $page_name !='new_login' &&  $page_name !='login')
    {
        if(($_SESSION['name'] && $_SESSION['gender'] == '') )
        {
            ?>
            <script>
               
                location.assign('/home/new_profile' );  
                
            </script>
          <?php
        }
        if( ($_SESSION['name'] && $_SESSION['email'] == ''))
        {
            ?>
            <script>
               
                location.assign('/home/new_profile' );  
                
            </script>
          <?php
        }
        if( ($_SESSION['name'] && $_SESSION['class'] == ''))
        {
            ?>
            <script>
               
                location.assign('/home/new_profile' );  
                
            </script>
          <?php
        }
      
    }
    
?>

<?php
unset($_SESSION);
?>