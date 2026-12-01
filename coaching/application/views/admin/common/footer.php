



<?php
 if($this->uri->segment(2)=='edit-question' || $this->uri->segment(2)=='scholarship-question')
 {
    
 }
 else
 {
    ?>
        <script type="text/javascript" src="<?php echo base_url();?>assets/admin/ckeditor/ckeditor.js"></script>
    <?php
 }
?>


<!-- <script src="//cdn.ckeditor.com/4.20.1/standard/ckeditor.js"></script> -->
<!-- <script  src="<?php echo base_url()?>ckeditor/ckeditor.js"></script>
<script  src="<?php echo base_url()?>ckeditor/style.js"></script>
<script  src="<?php echo base_url()?>ckeditor/config.js"></script> -->

<script type="text/javascript">
    $(document).ready(function () {
        $('#sidebarCollapse').on('click', function () {
            $('#sidebar').toggleClass('active');
        });
        $(".<?php echo $this->uri->segment(2)??'nn';?>").addClass('active');
        $(".<?php echo $this->uri->segment(2)??'nn';?> ul").addClass('show');
    });
    $( document ).on( 'keypress', '.numberonly', function(e){
        var charCode = (e.which) ? e.which : e.keyCode
        if (String.fromCharCode(charCode).match(/[^0-9]/g))
            return false;
    } );
    function live_nitify()
    {
        var CSRF_TOKEN = '{{csrf_token()}}';
        var url="<?= base_url()?>";
        var pid="<?=rand(20,999)?>";
        $.ajax({
            
            url: url+'admin/postajax_live_notify',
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
        }, 10000);
    
    $('.btn_load').click(function(){
        $(this).html(' <i class="fa fa-spinner fa-spin"></i>  Please wait');
         
    });
</script>
</body>
</html>
