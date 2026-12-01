<script data-cfasync="false" src="<?php echo base_url(); ?>assets/course/cdn-cgi/scripts/5c5dd728/cloudflare-static/email-decode.min.js"></script>
<script src="<?php echo base_url(); ?>assets/course/js/vertical-responsive-menu.min.js"></script>
<script src="<?php echo base_url(); ?>assets/course/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
<script src="<?php echo base_url(); ?>assets/course/vendor/OwlCarousel/owl.carousel.js"></script>
<script src="<?php echo base_url(); ?>assets/course/vendor/semantic/semantic.min.js"></script>
<script src="<?php echo base_url(); ?>assets/course/js/custom.js"></script>
<script src="<?php echo base_url(); ?>assets/course/js/night-mode.js"></script>
<script type="text/javascript">
    $(document).ready(function () {
       var tt1="<?=$this->uri->segment(1)?>";
       if(tt1=='book')
       {
           $("."+tt1).addClass('active');
       }
        else
        
        {
            $(".<?php echo $this->uri->segment(2)?? $this->uri->segment(1)??'nn';?>").addClass('active');
        }
        
    });
    
    function live_nitify()
    {
        var CSRF_TOKEN = '{{csrf_token()}}';
        var url="<?= base_url()?>";
        var pid="<?=rand(20,999)?>";
        $.ajax({
            
            url: url+'home/user_postajax_live_notify',
            type: 'POST',
            /* send the csrf-token and the input to the controller */
            data: {_token: CSRF_TOKEN, pid:pid},
            dataType: 'text',
            /* remind that 'data' is the response of the AjaxController */
            success: function (data) { 
                // alert(data.btn_name);
                
                $('.live_noti_span').html(data);
                
                
            }
        }); 
        
    }
    setInterval(() => {
            live_nitify();
        }, 2000);
    $('.btn_load').click(function(){
        $(this).html(' <i class="fa fa-spinner fa-spin"></i>  Please wait');
         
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
if($this->session->flashdata('info'))
{
  ?>
    <script>
        Swal.fire('Information','<?=$this->session->flashdata('info')?>', 'info' );  
    </script>
  <?php
}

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

</body>
</html>