<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, shrink-to-fit=9">
    <title>Henry Classes - Sign In</title>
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
<style>
    /* Chrome, Safari, Edge, Opera */
input::-webkit-outer-spin-button,
input::-webkit-inner-spin-button {
  -webkit-appearance: none;
  margin: 0;
}

/* Firefox */
input[type=number] {
  -moz-appearance: textfield;
</style>
<div class="container-fluid sign_in_up_bg pb-5">
   
    
    <div class="row mt-1" style="display:flex;justify-content:center;align-items:center;" >
        <!-- style="height:700px;display:flex;justify-content:center;align-items:center;" -->
        <!-- <div class="col-lg-12 col-sm-12 col-md-12 mt-5" style="height:60px; "></div> -->
        <div class="col-lg-6 col-sm-12 col-md-6 mt-5" style="">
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

            <form action="<?php echo current_url(); ?>/" method="post" style="box-shadow:0px 28px 58px grey;padding:2rem;background-color: white;" enctype="multipart/form-data" class="prfm">
                <div class="MT-3 mb-3" style="text-align: center;"><h2>Create Profile</h2></div>
                <div class="row">  
                <div class="form-group col-md-6">
                    <label>Name</label>
                    <input type="text" class="form-control" name="name" id="name" >
                    <span class="text-danger mess_name"></span>
                </div>
               <div class="form-group col-md-6">
                    <label>Email</label>
                    <input type="email" class="form-control" name="email" id="email" >
                    <span class="text-danger mess_email"></span>
                </div>
            </div>
                
                <div class="row">
                <div class="form-group col-md-6">
                    <?php $getheading=$this->db->query('select * from dashboard')->result_array(); ?>
                    <label><?php echo $getheading[0]['heading1'] ?></label>
                    <select class="form-control"  name="class"id="course" > 
                        <?php 
                            $getClasses = $this->db->query('select * from class')->result_array();
                            if(count($getClasses) > 0)
                            {
                        ?>
                        <option value="">Select <?php echo $getheading[0]['heading1'] ?></option>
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
                    <span class="text-danger mess_course"></span>
                </div>
                <div class="form-group col-md-6">
                    <label>Gender</label>
                    <select class="form-control" name="gender" id="gender" >
                        <option value="">Select Gender</option>
                        <option value="male">Male</option>
                        <option value="female">Female</option>
                    </select>
                    <span class="text-danger mess_gender"></span>
                </div>
            </div>
                
                
                
                <div class="form-group ">
                    <button class="btn btn-primary btn_save">Save</button>
                </div>
                
            </form>
        </div>
    </div>
</div>

<script>
    $('.prfm').submit(function()
    {
         
        var name = $("#name").val();
        var email = $("#email").val();
        var gender = $("#gender").val();
        var course = $("#course").val();
        if(name=="")
        {
            $("#name").focus();
            $('.mess_name').html('Please Enter Name');
            return false;
        }
        if(email=="")
        {
            $("#email").focus();
            $('.mess_email').html('Please Enter Email'); 
            return false;
        }
        if(course=="")
        {
            $("#course").focus();
            $('.mess_course').html('Please Enter Course'); 
            return false;
        }
        if(gender=="")
        {
            $("#gender").focus();
            $('.mess_gender').html('Please Enter Genger'); 
            return false;
        }
       $('.btn_save').html(' <i class="fa fa-spinner fa-spin"></i>  Please wait');
        
    })
</script>
