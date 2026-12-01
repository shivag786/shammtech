<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, shrink-to-fit=9">
    <title>Herny Classes - Sign In</title>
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

            <form action="<?php echo base_url(); ?>home/newRegister" method="post" style="box-shadow:0px 28px 58px grey;padding:2rem;background-color: white;" enctype="multipart/form-data" class="">
                <div class="MT-3 mb-3" style="text-align: center;"><h2>Registration Here</h2></div>
                <div class="row">
                <input type="hidden" name="id" value="<?php echo $id; ?>">
                 <?php $coins =$this->db->query('select * from refferal')->result_array(); ?> 
                <input type="hidden" name="wallet" value="<?php echo $coins[0]['new_user'];?>">  
                <div class="form-group col-md-6">
                    <label>Name</label>
                    <input type="text" class="form-control" name="name" required>
                </div>
                <div class="form-group col-md-6">
                    <label>Mobile Number</label>
                    <input type="number"  id="mobile" class="form-control" name="mobno" onkeyup="check(); return false;" maxlength="10"  pattern="\d*"  required>
                    <samll class="" id="message"></samll>
                </div>
            </div>
                <div class="form-group">
                    <label>Email</label>
                    <input type="email" class="form-control" name="email" required>
                </div>
                <div class="row">
                <div class="form-group col-md-6">
                    <label>Class</label>
                    <select class="form-control" required name="class"> 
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
                <div class="form-group col-md-6">
                    <label>Gender</label>
                    <select class="form-control" name="gender" required>
                        <option value="">Select Gender</option>
                        <option value="male">Male</option>
                        <option value="female">Female</option>
                    </select>
                </div>
            </div>
                <div class="form-group">
                    <label>Password</label>
                    <div class="input-group-append">
                    <input type="password" class="form-control " name="password" id="passwordinput" required>
                    <span class="input-group-text bg-dark"><i class="fa fa-eye text-light" id="password"></i></span>  
                    </div>
                 <!--    <input name="mobile"  id="mobile" type="number" required onkeyup="check(); return false;" >
                    <span id="message"></span> -->
                </div>
                
                <div class="form-group">
                    <label>Image</label>
                    <input type="file" class="form-control" name="image"  accept="image/*">
                    
                </div>
                <div class="form-group ">
                    <button class="btn btn-primary">Save</button>
                </div>
                <div class="form-group">
                    Already Have an account? <a href="<?php echo base_url(); ?>home/login">Login</a>
                </div>
            </form>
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
<script type="text/javascript">
function check()
{

    var mobile = document.getElementById('mobile');
   
    
    var message = document.getElementById('message');

   var redColor = "#f44336";
    var greenColor = "#4caf50";
  
    if(mobile.value.length!=10){
       
        // mobile.style.backgroundColor = badColor;
        message.style.color = redColor;
        message.innerHTML = "Please enter 10 digit mobile number only!"
    }else{
    message.style.color = greenColor;
    message.innerHTML = "Thank You for entering 10 digit mobile number"
	}
}
</script>
<!-- funtion for pic photo  -->
