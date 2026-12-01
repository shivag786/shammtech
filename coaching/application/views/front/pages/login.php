 <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, shrink-to-fit=9">
        <title>National Academy - Sign In</title>
        <link rel="icon" type="image/png" href="<?php echo base_url(); ?>assets/logo.webp">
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
        <link rel="stylesheet" type="text/css" href="<?php echo base_url(); ?>assets/course/vendor/semantic/semantic.min.css">
         <style>
            .swal2-icon.swal2-error.swal2-icon-show {
                margin: 38px 185px 0px 186px;
                border: 1px solid;
            }
            div:where(.swal2-icon).swal2-success {
                border-color: #a5dc86;
                color: #a5dc86;
                margin: 38px 185px 0px 186px;
                border: 1px solid;
            }
        </style>
</head>
<div class="container-fluid sign_in_up_bg pb-5">
    <div class="row" style="justify-content:center;align-items:center;">
        <div class="col-lg-4 col-sm-12 col-md-4 " style="box-shadow:0px 4px 4px grey;padding:3rem; border-radius: 4px; margin-top: 8rem!important; background-color: ghostwhite;">
            <div class="row" style="justify-content:left;align-items:left; opacity:2rem;">
                <div class="col-12">
                    <?php 
                        if(isset($_SESSION['status']) && $_SESSION['status'] == 'error')
                        {
                    ?>
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        <strong><?php echo $_SESSION['message']; ?></strong>
                        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    
                    <?php }else if(isset($_SESSION['status']) && $_SESSION['status'] == 'success'){ ?>
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            <strong><?php echo $_SESSION['message']; ?></strong>
                            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                    <?php } ?>
                    <?php 
                        unset($_SESSION['status']);
                        unset($_SESSION['message']);
                    ?>
                </div> 
            </div>
            <div class="row" style="justify-content:left;align-items:left;">
                <div class="col-12"><h3>Login Here...</h3></div>
                <div class="col-12">
                    <br>
                    <form class="w-100" action="<?php echo base_url(); ?>home/postLogin" method="post">
                        <div class="form-group">
                            <label>Email</label>
                            <input type="email" class="form-control" name="email" required>
                        </div>
                        <label class="form-group">Password </label>
                        <div class="input-group mb-3">
                            <input type="password" class="form-control" name="password" id="passwordinput" required>
                            <div class="input-group-append">
                                <span class="input-group-text"><i class="fa fa-eye text-secondry" id="password"></i></span>
                            </div>
                        </div>
                        <div class="form-group ">
                            <button class="btn btn-primary btn_load">Login</button>
                        </div>
                        <div class="form-group">
                            <a href="<?php echo base_url(); ?>home/forgot_password">Forgot Password ?.</a>
                        </div>
                        <div class="form-group">
                            Don't Have an account? <a href="<?php echo base_url(); ?>home/registration">Create an account</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
<script>
    $('#password').click(function()
    {
        $(this).toggleClass('fa-eye fa-eye-slash');
        var input = $("#passwordinput");
        if (input.attr("type") === "password") {
            input.attr("type", "text");
        } else {
            input.attr("type", "password");
        }
    })
</script>
<?php
    
    if($this->session->flashdata('error'))
    {
        ?>
            <script>
                alert("<?php  echo $this->session->flashdata('error')??'ddd';?>")
            </script>
        <?php
    }
?>