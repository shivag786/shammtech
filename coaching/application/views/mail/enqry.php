<html lang="en">
  <head>
    <!--  HEAD    -->
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Enquiry Form</title>
    
  </head>
  <?php
    $setting = $this->db->query('select * from about_us')->result_array();
    date_default_timezone_set('Asia/Calcutta'); 

  ?>
  <body style=" font-family: Poppins, sans-serif;
  padding:20px;
  background: #f1f1f1;">
    <div class="container" style="background-color: #000000;
  width:100%;
  max-width:600px;
  margin-left:auto;
  margin-right:auto;">
      <div class="inner_container" style="background-color:#ffffff;
  padding:20px;">
        <header>
            <img src="<?=base_url().$setting[0]['logo']?>" width="100px"/>
            <h1>Enquiry Submission</h1>
          </header>
        <hr style="height: 5px;
    background-color: brown;
    border-color: brown;">
        <div class="email_content">
        <div class="email_inner_section" style="padding:20px 0 50px 0;">
          <section>
          <h3>Hi Admin, you have a new enquiry submission from [<?=$name?>].</h3>
        </section>
          <section class="enquiry_submission">
          <table>
            <tbody>
              <tr>
                <th style="color: brown;   font-weight:900;" >User Name</th>
                <td>[ Mr <?=$name?> ]</td>
              </tr>
              
              <tr>
                <th style="color: brown;   font-weight:900;" >Contact Number</th>
                <td>[ <?=$mobile?> ]</td>
              </tr>
              <tr>
                <th style="color: brown;   font-weight:900;" >Course</th>
                <td><?=$course?></td>
              </tr>
               <tr>
                <th style="color: brown;   font-weight:900;" >Mode</th>
                <td><?=$mode?></td>
              </tr>
              <tr>
                <th style="color: brown;   font-weight:900;" >Date</th>
                <td><?=date("d-m-Y h:i A")?></td>
              </tr>
            </tbody>
          </table>
        </section>
        </div>
      </div>
      </div>
     
    </div>
  </body>
</html>