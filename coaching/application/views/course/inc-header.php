<?php
$logo= $this->db->query('select * from about_us')->result_array();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, shrink-to-fit=9">
    <meta name="description" content="hc classes">
    <meta name="author" content="hc classes">
    <title>Henry Classes</title>

    <script src="<?php echo base_url(); ?>assets/course/js/jquery-3.3.1.min.js"></script>   
    <link rel="icon" type="image/png" href="<?php echo base_url(); ?><?php echo $logo[0]['logo']?>">
    <link rel="stylesheet"href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.2.1/css/all.min.css"/>
    
    <link href="https://fonts.googleapis.com/css?family=Roboto:400,700,500" rel='stylesheet'>
    <link href='<?php echo base_url(); ?>assets/course/vendor/unicons-2.0.1/css/unicons.css' rel='stylesheet'>
    <link href="<?php echo base_url(); ?>assets/course/css/vertical-responsive-menu.min.css" rel="stylesheet">
    <link href="<?php echo base_url(); ?>assets/course/css/style.css" rel="stylesheet">
    <link href="<?php echo base_url(); ?>assets/course/css/responsive.css" rel="stylesheet">
    <link href="<?php echo base_url(); ?>assets/course/css/night-mode.css" rel="stylesheet">
    
    <link href="<?php echo base_url(); ?>assets/course/vendor/fontawesome-free/css/all.min.css" rel="stylesheet">
    <link href="<?php echo base_url(); ?>assets/course/vendor/OwlCarousel/assets/owl.carousel.css" rel="stylesheet">
    <link href="<?php echo base_url(); ?>assets/course/vendor/OwlCarousel/assets/owl.theme.default.min.css" rel="stylesheet">
    <link href="<?php echo base_url(); ?>assets/course/vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">
    <!-- toaster -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css" />
    <script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>
    <!-- toaster -->
    <link rel="stylesheet" type="text/css" href="<?php echo base_url(); ?>assets/course/vendor/semantic/semantic.min.css">
    <link href="//cdn.datatables.net/1.12.1/css/jquery.dataTables.min.css" rel="stylesheet">
        

    <script src="//cdn.datatables.net/1.12.1/js/jquery.dataTables.min.js"></script>
    <script>
        $(document).ready( function () {
            //$('#datatable').DataTable();
            $('.datatable').DataTable();
        } );
    </script>
    <style>
        .left_footer_content p 
        {
            font-size: 12px;
            font-weight: 400;
            font-family: 'Roboto', sans-serif;
            color: #000000;
            text-align: left;
            line-height: 24px;
        }
    </style>
</head>