<!doctype html>
<html lang="en">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <head>
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.0.0/dist/css/bootstrap.min.css" integrity="sha384-Gn5384xqQ1aoWXA+058RXPxPg6fy4IWvTNh0E263XmFcJlSAwiGgFAW/dAiS6JXm" crossorigin="anonymous">
        <link
      rel="stylesheet"
      href="https://cdn.jsdelivr.net/npm/@fancyapps/ui@4.0/dist/fancybox.css"
    />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
        <title>SD Exams</title>
        <script src="<?php echo base_url(); ?>assets/js/sweetalert.js"></script>
        <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.0.0/dist/js/bootstrap.min.js" integrity="sha384-JZR6Spejh4U02d8jOt6vLEHfe/JQGiRRSQQxSfFWpi1MquVdAyjUar5+76PVCmYl" crossorigin="anonymous"></script>
        <script src="https://cdn.jsdelivr.net/npm/@fancyapps/ui@4.0/dist/fancybox.umd.js"></script>
        <style>
            .btn-style-four:hover{
                background-color: #2bc437;
                color:white;
                text-decoration:none;
            }
            .btn-style-four{
                position:relative;
                color:#fff;
                font-size:16px;
                line-height:26px;
                font-weight:600;
                padding:12px 35px;
                border-radius:3px;
                background-color:#403ab4;
                box-shadow:0 11px 21.25px 3.75px rgb(194 191 255/65%);
            }
        </style>
    </head>
    <body style="font-family: "Karla", Sans-serif;">
        <!--style="background-color:#f5f9ff;"-->
        <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
            <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarTogglerDemo03" aria-controls="navbarTogglerDemo03" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <a class="navbar-brand" href="#">Exam</a>
            <div class="collapse navbar-collapse" id="navbarTogglerDemo03">
                <ul class="navbar-nav ml-auto mt-2 mt-lg-0">
                    <li class="nav-item active">
                        <a class="nav-link" href="<?php echo base_url(); ?>">Home <span class="sr-only">(current)</span></a>
                    </li>
                    <?php
                        if($_SESSION['name'] == '')
                        {
                    ?>
                    <li class="nav-item">
                        <a class="nav-link" href="<?php echo base_url(); ?>home/login">Login</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="<?php echo base_url(); ?>home/registration">Registration</a>
                    </li>
                    <?php } ?>
                </ul>
                <?php
                    if($_SESSION['name'] != '')
                    {
                ?>
                <ul class="navbar-nav mt-2 mt-lg-0">
                    <li class="nav-item dropdown">
                        <a class="nav-link" href="#" id="navbarDropdownMenuLink" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                            <img src="<?php echo base_url(); ?><?php echo $_SESSION['image']; ?>" style="border-radius:50%;border:1px solid black;width:50px;height:50px;">
                        </a>
                        <div class="dropdown-menu" aria-labelledby="navbarDropdownMenuLink" style="right:0;left:unset;">
                          <a class="dropdown-item" href="#">Profile</a>
                          <a class="dropdown-item" href="<?php echo base_url(); ?>home/logout">Logout</a>
                        </div>
                    </li>
                </ul>
                <?php } ?>
            </div>
        </nav>