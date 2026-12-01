  <?php 
  $heading= $this->db->query('select * from exam_from')->result_array();  
  date_default_timezone_set("Asia/Calcutta");
  ?>

<section class="breadcrumb-area banner-6">
<div class="text-block">
<div class="container">
<div class="row">
<div class="col-lg-12 v-center">
<div class="bread-inner">
<div class="bread-menu wow fadeInUp" data-wow-delay=".2s">
<ul>
<!-- <li><a href="index.html">Home</a></li> -->
<!-- <li><a href="#">Contact </a></li> -->
</ul>
</div>
<div class="bread-title wow fadeInUp" data-wow-delay=".5s">
<h2><?php echo $heading[0]['heading'];?></h2>
</div>
</div>
</div>
</div>
</div>
</div>
</section>


<section class="contact-page pad-tb">
<div class="container">
<div class="row justify-content-center">
<div class="col-lg-12 v-center">
<div class="common-heading text-l">
<span></span>
<!-- <h2 class="mt0 mb0">Have Question? Write a Message</h2> -->
<!-- <p class="mb60 mt20">We will catch you as early as we receive the message</p> -->
</div>
<div class="form-block">
  <div class="row p-3 rounded shadow">
    <form id="postForm" class="w-100" action="<?php echo base_url(); ?>home/postCandedate" method="post" enctype="multipart/form-data">
      <div class="row">
        <div class="form-group col-sm-6 mt-2">
          <label>Candidate's name</label>
          <input type="text" name="candedate" placeholder="Enter Your Name" required data-error="Please fill Out">
          <div class="help-block with-errors"></div>
        </div>
        <div class="form-group col-sm-6 mt-2">
          <label>Father's Name</label>
          <input type="text" name="fatherName"  placeholder="Enter Your Father's name" required data-error="Please fill Out">
          <div class="help-block with-errors"></div>
        </div>
        <div class="form-group col-sm-3 mt-2">
          <label>Occupation of Father</label>
          <input type="text" name="occupation"  placeholder="Enter your father's occupation" required data-error="Please fill Out">
          <div class="help-block with-errors"></div>
        </div>

        <div class="form-group col-sm-3 mt-2">
          <label>Adhaar Number</label>
          <input type="text" name="adharcardNumber" class="form-control" placeholder="Enter Your Adhaar Number" required data-error="Please fill Out">
          <div class="help-block with-errors"></div>
        </div>
        <div class="form-group col-sm-3 mt-2">
          <label>Date of Birth</label>
          <input type="date" name="dateofbirth" class="form-control" placeholder="Enter name" required data-error="Please fill Out">
          <div class="help-block with-errors"></div>
        </div>
        <div class="form-group col-sm-3 mt-2">
          <label>Community / Category</label>
          <select  name="communtiy" class="form-control" placeholder="Enter name" required data-error="Please fill Out">
            <option value="ST">ST</option>
            <option value="SC">SC</option>
            <option value="OBC">OBC</option>
            <option value="GEN">GEN</option>

          </select>
          <div class="help-block with-errors"></div>
        </div>
        
        <div class="form-group col-sm-12 mt-2">
          <label>Address</label>
          <input type="text" name="address" class="form-control" placeholder="Enter your address" required data-error="Please fill Out">
          <div class="help-block with-errors"></div>
        </div>
      </div>
      <div class="row mt-4">
        <div class="col-sm-3">
          <label>Admission Required for </label>
        </div>
        <div class=" col-md-2 mt-2">
          <label>NEET</label>
          <input type="radio" value="NEET" name="Admisson" style="height:15px!important; width:50%!important;">
        </div>
        <div class=" col-sm-2 mt-2">
          <label>JEE&nbsp;&nbsp;&nbsp; </label>
          
          <input type="radio" value="JEE" name="Admisson" style="height:15px!important; width:50%!important;">
          </div>
          <div class="col-sm-2 mt-2">
            <label>OUAT</label>
          <input type="radio" value="OUAT" name="Admisson" style="height:15px!important; width:50%!important;">
        </div>
      </div>
      <div class="row mt-4">
        <div class="col-sm-12 col-md-4">
          <label class="w">Scholarship Test Name </label><br>
          <?php
            $time=date('Y-m-d H:i:s');
              
          ?>
          <select  class="container form-control scholar_id" name="scholar_id">
              <option value="">Select Scholarship Test Name</option>
              <?php
              
              $sch_test_name= $this->db->query("select * from scholarship_tests where status = 1 and exam_date_time >='".$time."'")->result_array();
              foreach ($sch_test_name as $key => $ctn) 
              { 
                  ?>
                      <option value="<?php echo $ctn['scholar_id']?>" class="st <?=$ctn['timer_type']?>"><?php echo ucwords($ctn['name'])?></option>   
                  <?php 
              }
              ?>
          </select>
        </div>  
      </div>
      <div class="row ">
        <div class="form-group col-sm-12 mt-3 mt-2">
          <h4>Your Contact Information<h4>
          <div class="row  ">
            <div class="form-group col-md-4 mt-2 ">
              <input type="text" name="studentNumber" class="form-control" placeholder="Enter Your Phone Number " required data-error="Please fill Out">
              <div class="help-block with-errors"></div>
            </div>
            <div class="form-group col-sm-4 mt-2">
              <input type="text" name="studentFatherNumber" class="form-control" placeholder="Enter Your Father's Phone Number " required data-error="Please fill Out">
              <div class="help-block with-errors"></div>
            </div>
            <div class="form-group col-sm-4 mt-2" >
              <input type="text" name="studentEmailPhoneNumber" class="form-control" placeholder="Enter Your Email Id " required data-error="Please fill Out">
              <div class="help-block with-errors"></div>
            </div>
            </div>
          </div>
        </div>
        <h4>Details of your Past Result</h4>
        <div class="row ">
            <div class="form-group col-sm-4 mt-2">
                <select class="form-control" name="tenthType" onchange="getAccordingly(10,this.value)">
                    <option value="">Select 10th Exam Type</option>
                    <option value="Appear">Appear</option>
                    <option value="Passout">Passout</option>
                </select>
            </div>
            <div class="d-none col-sm-4" id="tenthDiv">
                <div class="form-group col-sm-12 mt-2">
                  <input type="number" name="tenth" class="form-control" placeholder="Enter Your 10th Percentage " data-error="Please fill Out">
                  <div class="help-block with-errors"></div>
                </div>
            </div>
        </div>
        <div class="row ">
            <div class="form-group col-sm-4 mt-2">
                <select class="form-control" name="twelthType" onchange="getAccordingly(12,this.value)">
                    <option value="">Select 12th Exam Type</option>
                    <option value="Appear">Appear</option>
                    <option value="Passout">Passout</option>
                </select>
            </div>
            <div class="d-none col-sm-4" id="twelthDiv">
                <div class="form-group col-sm-12 mt-2">
                  <input type="number" name="twelfth" class="form-control" placeholder="Enter Your 12th Percentage" data-error="Please fill Out">
                  <div class="help-block with-errors"></div>
                </div>
            </div>
        </div>
        <div class="form-group col-sm-4 mt-2 d-none">
            <input type="Number" name="neet" class="form-control" placeholder="Enter Your NEET Percentage"  value="0">
            <div class="help-block with-errors"></div>
        </div>
        <div class="row">
          <div class="col-sm-3">
            <button type="submit"  class="btn btn-primary">
              Submit <span class="circle"></span>
            </button>
            <div id="msgSubmit" class="h3 text-center hidden"></div>
            <div class="clearfix"></div>
          </div>
        </div>
      </div>
        
      </div>
    </form>
</div>
</div>
</div>
</div>
</div>
</div>
</div>
</section>

<script src="//cdn.jsdelivr.net/npm/sweetalert2@11"></script>


<script>
  
  $('#postForm').on('submit',function(e)
    {
        e.preventDefault();
        let data = $(this).serialize();
        $.ajax({
            url:$(this).attr('action'),
            data:data,
            type:$(this).attr('method'),
            success:function(res)
            {
                let parse = JSON.parse(res);
                if(parse.status == 'success')
                {
                      Swal.fire(
                        'Congratulation',
                        'Successfully submitted <br> You Can Find Details of the Scholarship Test Login. <br> You Can Login By Email Or Password !',
                        'success'
                      ).then(() => {
                            window.location.href = "<?php echo base_url()?>";  
                      })
                      
                    }else{
                      Swal.fire(
                        'Error',
                        'Something Went Wrong',
                        'error'
                      );  
                    }
            }
        })
    })
    
    function getAccordingly(std,val)
    {
        if(std == 10)
        {
            if(val == 'Passout')
            {
                $('#tenthDiv').removeClass('d-none');
                $('#tenthDiv input').attr('required',true);
            }else{
                $('#tenthDiv').addClass('d-none');
                $('#tenthDiv input').attr('required',false);
            }
        }else{
            if(val == 'Passout')
            {
                $('#twelthDiv').removeClass('d-none');
                $('#twelthDiv input').attr('required',true);
            }else{
                $('#twelthDiv').addClass('d-none');
                $('#twelthDiv input').attr('required',false);
            }
        }
    }
</script>