<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, shrink-to-fit=9">
        <title>National Academy - Sign Up</title>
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
    </head>
    <body>
        <div class="sign_in_up_bg">
            <div class="container">
                <div class="row justify-content-lg-center justify-content-md-center">
                    <div class="col-lg-12">
                        <div class="main_logo25" id="logo">
                            <a href="<?php echo base_url(); ?>course"><img src="<?php echo base_url(); ?>assets/logo.webp" alt="" style="width:100px;height:100px;"></a>
                            <a href="<?php echo base_url(); ?>course"><img class="logo-inverse" src="<?php echo base_url(); ?>assets/logo.webp" style="width:100px;height:100px;" alt=""></a>
                        </div>
                    </div>
                    <div class="col-lg-6 col-md-8">
                        <div class="sign_form">
                            <h2>Welcome to National Academy</h2>
                            <p>Sign Up and Start Learning!</p>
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
                            <form action="<?php echo base_url(); ?>course/register" method="post">
                                <div class="ui search focus">
                                    <div class="ui left icon input swdh11 swdh19">
                                        <input class="prompt srch_explore" type="text" name="name" value="" id="id_name" required="" maxlength="64" placeholder="Full Name">
                                    </div>
                                </div>
                                <div class="ui search focus mt-15">
                                    <select class="ui hj145 dropdown cntry152 prompt srch_explore" required name="gender"> 
                                         <option value="">Select Gender</option>
                                        <option value="1">Male</option>
                                        <option value="2">Female</option>
                                    </select>
                                </div>
                                

                                 <div class="ui search focus mt-15">
                                    <div class="ui left icon input swdh11 swdh19">
                                        <input class="prompt srch_explore" type="text" name="mobno" value="" id="mobno" required="" maxlength="10" placeholder="Mobile Number">
                                    </div>
                                </div>

                                <div class="ui search focus mt-15">
                                    <div class="ui left icon input swdh11 swdh19">
                                        <input class="prompt srch_explore" type="email" name="email" value="" id="id_email" required="" maxlength="64" placeholder="Email Address">
                                    </div>
                                </div>
                                <div class="ui search focus mt-15">
                                    <div class="ui left icon input swdh11 swdh19">
                                        <input class="prompt srch_explore" type="password" name="password" value="" id="id_password" required="" maxlength="64" placeholder="Password">
                                    </div>
                                </div>
                                <div class="ui search focus mt-15">
                                    <select class="ui hj145 dropdown cntry152 prompt srch_explore" required name="class"> 
                                        <?php 
                                            $getClasses = $this->db->query('select * from class')->result_array();
                                            if(count($getClasses) > 0)
                                            {
                                        ?>
                                        <option value="">Select Class</option>
                                        <?php 
                                            foreach($getClasses as $k=>$v)
                                            {
                                        ?>
                                        <option value="<?php echo $v['Id']; ?>"><?php echo $v['className']; ?></option>
                                        <?php } ?>
                                        <?php }else{ ?>
                                        <option value="">No Classes Available</option>
                                        <?php } ?>
                                    </select>
                                </div>
                                
                                <button class="login-btn" type="submit">Next</button>
                            </form>
                            <p class="sgntrm145">By signing up, you agree to our <a href="<?php echo base_url(); ?>course/terms">Terms of Use</a> and <a href="<?php echo base_url(); ?>course/privacy">Privacy Policy</a>.</p>
                            <p class="mb-0 mt-30">Already have an account? <a href="<?php echo base_url(); ?>course/login">Log In</a></p>
                        </div>
                        <div class="sign_footer"><img src="<?php echo base_url(); ?>assets/logo.webp" style="height:50px;width:50px;" alt="">© 2020 <strong>National Academy</strong>. All Rights Reserved.</div>
                    </div>
                </div>
            </div>
        </div>
        <script src="<?php echo base_url(); ?>assets/course/js/jquery-3.3.1.min.js"></script>
        <script src="<?php echo base_url(); ?>assets/course/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
        <script src="<?php echo base_url(); ?>assets/course/vendor/OwlCarousel/owl.carousel.js"></script>
        <script src="<?php echo base_url(); ?>assets/course/vendor/semantic/semantic.min.js"></script>
        <script src="<?php echo base_url(); ?>assets/course/js/custom.js"></script>
        <script src="<?php echo base_url(); ?>assets/course/js/night-mode.js"></script>
    </body>
</html>