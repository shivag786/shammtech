<style>
    .shad{
        box-shadow: 0px;
    }
    .shad:hover{
        box-shadow:3px 5px 4px 0px ;
    }
</style>
<div class="wrapper">
    <div class="sa4d25">
        <!-- container of profile -->
        <div class="container">
            <div class="row">
                <!-- profile col -->
                <div class="col-md-5 border rounded offset-sm-1 shad">
                    <div class="row">
                        <h2 class="m-3 pl-2" style="word-spacing:2rem;">
                            <i class="far fa-user"></i>
                            Profile
                        </h2>
                    </div>
                    <div class="row">
                        <div class="col-md-5 ">
                            <div class="bg-primary m-1" style="clip-path:circle();height:9rem;">
                               <a href="#" class="opts_account" title="Account">
                                    <img src="<?php echo base_url(); ?>assets/course/images/hd_dp.jpg" alt=""
                                     style="height: 7rem;width:9rem; justify-content: center;">
                                </a>
                            </div>
                        </div>
                    <!-- user info -->
                        <div class="col-md-6 p-4">
                            <h3><?php echo $_SESSION['name']; ?>
                                <!-- <div class="mef78" title="Verify"> -->
                                    <!-- <i class='uil uil-check-circle'></i> -->
                                <!-- </div> -->
                            </h3    >
                            <span>Email ID:<?php echo $_SESSION['email']; ?></sapn><br>
                            <sapn>Phone Number:<?php echo $_SESSION['mobno']; ?></span><br>
                            <span>Gender:<?php echo $_SESSION['gender']; ?></span><br>
                        </div>
                        <div class="col-md-12 mb-2">
                            <div class="btn btn-primary  d-flex justify-content-center">
                                <a href="<?php echo base_url()?>course/editprofile" style="color: white;font-weight: bold;letter-spacing:1px ;">
                                    Edit Profile
                                </a>
                            </div>
                        </div>
                    </div>
                    <!-- end of div related user info -->
                </div>
                <div class="col-md-5 ml-3 border shad">
                     <div class="row">
                        <h2 class="m-3  pl-2">
                            <i class="far fa-user"></i>
                            user exam info
                        </h2>
                    </div>
                    <div class="row">
                        <div class="col-12">
                            <div class="row mt-3">
                                <div class="col-md-4 p-4 d-flex justify-content-center">
                                    <h3>Exam</h3>
                                    <br>  
                                </div>
                                <div class="col-md-4 p-4 d-flex justify-content-center">
                                    <h3>My Course</h3>
                                </div>
                                <div class="col-md-4 p-4 d-flex justify-content-center">
                                    <h3>Class</h3>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-12 mb-2">
                            <div class="btn btn-primary  d-flex justify-content-center">
                                <a href="<?php echo base_url()?>course/editprofile" style="color: white;font-weight: bold;letter-spacing:1px ;">
                                    Edit Profile
                                </a>
                            </div>
                        </div>
                    </div>
                    <!-- end of div related user info -->
                </div>
                </div>
                <!-- profile end -->
            </div>
        </div>
        <!-- container end profile -->
    </div>
</div>