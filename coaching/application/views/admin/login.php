<div class="container-fluid">
    <div class="row" style="background-color:#d2d6de;background-blend-mode:darken;justify-content:center;align-items:center;
        background-size:cover;background-repeat: no-repeat; height:588px;">
        <div class="col-lg-4 col-sm-12 col-md-6 my-5 border rounded" style="box-shadow:0px 2px 3px grey;padding:2rem; opacity:2;background-color: whitesmoke;">
            <div class="row" >
               
                <div class="col-md-12" style="font-weight:bolder;">
                    <h4>Admin Login</h4>
                </div>
                <div class="col-md-12 my-3"style="letter-spacing:0.25rem;">
                     
                </div>
                <div class="col-12" style="">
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
            <!-- login form -->
            <form action="<?php echo base_url(); ?>admin/postLogin" method="post" id="login" class="" >
                <div class="form-group">
                    <label>Email</label>
                    <input type="email" class="form-control" name="email" required>
                </div>
                <div class="form-group">
                    <label>Password</label>
                    <input type="password" class="form-control" name="password" required>
                </div>
                <div class="form-group ">
                    <button class="btn btn-primary">Login</button>
                </div>
                <a h href="<?php echo base_url(); ?>admin/sendPassword" id="forgot">Forgot Passwords .?</a>
            </form>

        </div>
    </div>
</div>

<script>
    function forgotPassword()
    {
            let data = new FormData();
            $.ajax({
                type : "post",
                processData: false,
                contentType:false,
                url : "<?php echo base_url(); ?>admin/sendPassword",
                data : data,
                success : function(data){
                    let parse = JSON.parse(data);
                    if(parse.res == "success")
                    {
                      Swal.fire(
                        'Success',
                        'Mail Send to Register Email Id',
                        'success'
                      ).then(() => {
                            window.location.reload();  
                      })
                      
                    }else{
                      Swal.fire(
                        'Error',
                        'Something Went Wrong',
                        'error'
                      );  
                    }
                },
            });
        }
    }
</script>
<script src="//cdn.jsdelivr.net/npm/sweetalert2@11"></script>