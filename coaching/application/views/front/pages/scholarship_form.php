<!DOCTYPE html>
<html lang="en" dir="ltr">

<head>
  <meta charset="utf-8">
  <!-- Responsive Coding Created By Shift Media Solutions| https://shiftmediaegy.blogspot.com -->
  <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="description" content="Responsive Checkout Form">
  <meta name="author" content="Shift Media">
  <title>Responsive Checkout Form | Shift Media</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
  <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
  <style>
    .row {
  display: -ms-flexbox;
  display: flex;
  -ms-flex-wrap: wrap;
  flex-wrap: wrap;
  margin: 0x;
}

/* Responsive Css Coding Created By Shift Media Solutions| SMS */

.col-25 {
  -ms-flex: 25%;
  flex: 25%;
}

.col-50 {
  -ms-flex: 50%;
  flex: 50%;
}

.col-75 {
  -ms-flex: 75%;
  flex: 75%;
}

.col-25,
.col-50,
.col-75 {
  padding: 0 16px;
}

/* Responsive Css Coding Created By Shift Media Solutions| SMS */

.container {
  background-image: linear-gradient(
    45deg,
    #ff7878,
    #ffc898,
    #fff89a,
    #cdf2ca,
    #a2cdcd,
    #d1e8e4,
    #cab8ff
  );
  padding: 5px 20px 15px 20px;
  border: 2px solid lightgrey;
  border-radius: 10px;
}

input[type="text"],select {
    width: 100%;
    margin-bottom: 3px;
    padding: 6px;
    border: 1px solid #c93f38;
    border-radius: 3px;
}

label {
  margin-bottom: 10px;
  display: block;
}

.icon-container {
  margin-bottom: 20px;
  padding: 7px 0;
  font-size: 24px;
}

/* Responsive Css Coding Created By Shift Media Solutions| SMS */

.btn {
  background-color: #000099;
  color: white;
  padding: 12px;
  margin: 10px 0;
  border: 2px solid #88ffcc;
  width: auto;
  border-radius: 15px;
  cursor: pointer;
  font-size: 17px;
}

.btn:hover {
  background-color: #191970;
}

a {
  color: #2196f3;
}

hr {
  border: 1px solid lightgrey;
}

span.price {
  float: right;
  color: grey;
}

/* Responsive Coding Created By: Shift Media Solutions| SMS️ */

* {
  box-sizing: border-box;
}

body {
  margin: 0;
  padding: 0;
  display: flex;
  flex-direction: column;
  width: 100%;
  font-family: sans-serif;
  background-image: repeating-linear-gradient(
      45deg,
      rgba(0, 0, 0, 0.04),
      rgba(0, 0, 0, 0.08),
      rgba(0, 0, 0, 0.05),
      rgba(0, 0, 0, 0.04),
      rgba(0, 0, 0, 0.01),
      rgba(0, 0, 0, 0.1),
      rgba(0, 0, 0, 0.09),
      rgba(0, 0, 0, 0.1),
      rgba(0, 0, 0, 0.03),
      transparent,
      rgba(0, 0, 0, 0.07),
      rgba(0, 0, 0, 0.03),
      rgba(0, 0, 0, 0.06) 4px
    ),
    linear-gradient(90deg, rgb(193, 255, 253), rgb(59, 104, 247));
}

/* Header Shift Media Solutions| SMS */

.heading-shift {
  margin: 0;
  padding: 10px 0;
  color: #efe1d2;
  font-size: 20px;
  text-align: center;
  background: #393185;
  border-bottom: 3px solid #00fbff;
  opacity: 1;
  user-select: none;
}

.heading-shift .highlight {
  color: #c2ced2;
}

.container-shift {
  margin: 40px auto;
  padding: 20px;
  width: 90%;
  text-align: center;
  background-image: linear-gradient(
    65deg,
    #ff3030,
    #ff7230,
    #ffb330,
    #fff530,
    #c8ff30,
    #87ff30
  );
  border-radius: 8px;
  border: 1px solid #00fbff;
  box-shadow: 0 0 5px rgba(0, 0, 0, 0.3);
}

/* footer Shift Media Solutions| SMS */

.footer-shift {
  bottom: 0;
  padding: 10px;
  text-align: center;
  border-top: 3px solid #00fbff;
  background: #000099;
  opacity: 0.9;
  user-select: none;
}

.footer-shift p {
  color: #c2ced2;
  font-size: 16px;
  text-transform: uppercase;
}

.footer-shift a {
  color: #eec87c;
  text-decoration: none;
}

.footer-shift a:hover {
  color: #3cbcfc;
}
.footer-shift img
{
    margin: -1px 3px;
    background: white;
    border-radius: 50%;
    width: 40px;
    height: 39px;
}
.text-success
{
    color:#1bc91b;
}
.text-danger
{
    color:red;
}
@media only screen and (max-width: 1080px) {
  .body {
    width: 100%;
    overflow: auto;
  }
}

  </style>
</head>

<body>
  <header>
    <div class="heading-shift">
      <h1><span class="highlight">Scholarship Form </span>| <?=date('Y')?></h1>
    </div>
  </header>
  <div class="row">
    <div class="25"></div>
    <div class="col-50">
      <div class="container">
        <div class="row">
            <h4 class="text-success text-danger ser-mess"></h4>
        </div>
        <form action="<?=current_url()?>" method="post">

          <div class="row">
            
            <div class="col-50">
                <label for="cname">Applied For ScholarShip</label>
                <select name="" id="">
                    <option value="">Select </option>
                    <?php
                        $sch_all=$this->db->query("select * from scholarship_tests where status =1 ")->result_array();
                        foreach ($sch_all as $key => $sch) 
                        {
                            ?>
                                <option value="<?=$sch['scholar_id']?>"><?=ucwords($sch['name'])?></option>
                            <?php
                        }
                    ?>
                    </select>
                <h3>Student Information</h3>

                <label for="fname"><i class="fa fa-user"></i> Full Name</label>
                <input type="text" id="fname" name="name" placeholder="Enter Name">
                <label for="email"><i class="fa fa-envelope"></i> Email</label>
                <input type="text" id="email" name="email" placeholder="shiftmedia@example.com">
                
                <label for="mobile"><i class="fa fa-phone"></i> Mobile</label>
                <input type="text" id="mobile" name="mobile" placeholder="Enter Mobile No.">
                <label for="adr"><i class="fa fa-address-card-o"></i> Address</label>
                <input type="text" id="adr" name="address" placeholder="15th Street">
                <label for="city"><i class="fa fa-institution"></i> City</label>
                <input type="text" id="city" name="city" placeholder="Alexandria">

                <div class="row">
                    <div class="col-50">
                    <label for="state">State</label>
                    <input type="text" id="state" name="state" placeholder="EG">
                    </div>
                    <div class="col-50">
                    <label for="zip">Pincode</label>
                    <input type="text" id="pincode" name="pincode" placeholder="20201">
                    </div>
                </div>
                <button type="submit" name="apply_btn" class="btn"> Apply</button>
            </div>
           

          </div>
            
          
        </form>
      </div>
    </div>
    <div class="25"></div>
  </div>
  <footer class="footer-shift">
    <p><strong>Powered by digitechmax </strong>:
      <a target="_blank" href="https://shiftmediaegy.blogspot.com/">&copy;  <?=date('Y')?> henryclases.<img width="24" height="24" src="<?=base_url()?>upload/logo/1.png" alt="logo">
      </a><strong>All Rights Reserved</strong>
    </p>
  </footer>
  
 
</body>
<?php
    if($this->session->flashdata('success'))
    {
        ?>
            <script>
                alert("<?php   echo $this->session->flashdata('success')??'ddd'; ?>");
                $('.ser-mess').html("<?php   echo $this->session->flashdata('success')??'ddd'; ?>");
                $('.ser-mess').removeClass('text-danger');
            </script>
        <?php
    }
    if($this->session->flashdata('error'))
    {
        ?>
            <script>
                alert("<?php   echo $this->session->flashdata('error')??'ddd'; ?>");
                $('.ser-mess').html("<?php   echo $this->session->flashdata('error')??'ddd'; ?>");
                $('.ser-mess').removeClass('text-success');
            </script>
        <?php
    }
    ?>
</html>