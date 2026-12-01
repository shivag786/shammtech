
<!DOCTYPE html>
<html class="no-js" lang="zxx <?$page_name??'n/a'?>">
    <?php 
 include('inc-header.php');
    ?>
    <body >
    
        <?php include('header.php'); ?>
        	<?php 
    	    if($page_name!='home' && $page_name!='login' && $page_name!='new_login' && 
    	        $page_name!='forgot_password' && $page_name!='registration' && $page_name!= 'email_otp_verify' && $page_name!='view_course' && $page_name !='new_profile' )
    	    {
    	        include('breadcrumb.php');
    	    }
    	?>
        <?php include('pages/'.$page_name.'.php'); ?>
        <?php include('footer.php'); ?>
        <?php include('inc-footer.php'); ?>
    </body>

</html>