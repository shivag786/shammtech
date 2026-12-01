<div class="container-fluid" style="background: linear-gradient(to bottom,#fffdf2 0,#ffeff5 100%);height:auto;">
    <div class="row">
        <div class="col-lg-12 col-sm-12 col-md-12">
            <div class="container">
                <div class="row" style="align-items:center;">
                    <div class="col-lg-4 col-sm-12 col-md-4">
                        <h1>Exam</h1>
                    </div>
                    <div class="col-lg-4 col-sm-12 col-md-4 mt-4">
                        <ul>
                            <li style="list-style:none;font-weight:bold;">- Home</li>
                            <li style="list-style:none;font-weight:bold;">- About Us</li>
                            <li style="list-style:none;font-weight:bold;">- Contact Us</li>
                        </ul>
                    </div>
                    <div class="col-lg-4 col-sm-12 col-md-4 mt-4">
                        <ul>
                            <li style="list-style:none;font-weight:bold;">- Privacy Policy</li>
                            <li style="list-style:none;font-weight:bold;">- Site Map</li>
                            <li style="list-style:none;font-weight:bold;">- Terms & Conditions</li>
                        </ul>
                    </div>
                </div>
                <div class="row" style="align-items:center;justify-content:center">
                    <div class="col-lg-4 col-sm-12 col-md-4">
                        <a href="javascript:void(0);" class="text-dark"><b>Email:</b> info@exam.com</a>
                    </div>
                    <div class="col-lg-4 col-sm-12 col-md-4">
                        <a href="javascript:void(0);" class="text-dark"><b>Phone:</b> 1234567890</a>
                    </div>
                    <div class="col-lg-4 col-sm-12 col-md-4">
                        <a href="javascript:void(0);" class="text-dark"><b>Connect With Us:</b> <i class="fa fa-facebook-square fa-2x text-primary"></i></a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
</body>
</html>
<script>
    $('.startQuiz').click(function(e)
    {
        e.preventDefault();
        Swal.fire({
            title: 'Are you sure?',
            text: 'You want to take this exam now, your time will start automaticaly',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#3085d6',
            cancelButtonColor: '#d33',
            confirmButtonText: 'Yes, start now!'
        }).then((result) => {
            if(result.value)
            {
                window.location.href=$(this).attr('href');    
            }
        });
    })
</script>