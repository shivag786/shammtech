<div class="wrapper">
    <div class="sa4d25">
        <div class="container-fluid">
            <div class="row">
                <div class="col-xl-6 col-lg-6 col-md-6 col-sm-6">
                    <div class="value_content">
                        <h4>My Profile</h4>
                        <p></p>
                    </div>
                </div>
                <div class="col-xl-6 col-lg-6 col-md-6 col-sm-6">
                    <div class="value_content">
                        <!-- <h4>Refferal & Earn</h4> -->
                        <!--<p>Enjoy lifetime access to courses on Edututs+'s website</p>-->
                    </div>
                </div>
            </div>
            <!-- END of ROW -->
            <div class="row">
                <div class="col-xl-6 col-lg-12 col-md-6">
                    <div class="value_props">
                        <div class="img148">
                           <img src="<?php echo base_url(); ?><?php echo $_SESSION['image'] ;?>" alt="">
                        </div>
                        <!-- <div class="value_icon">
                            <i class='uil uil-user-check'></i>
                        </div> -->
                        <div class="value_content">
                            <div class="row">
                                <div class="col-md-12 text-center">
                                    <label><b>Name : </b></label>  <?php echo $_SESSION['name'];?><br>
                                    <label><b>Mobile :  </b></label>  <?php echo $_SESSION['mobno'];?><br>
                                    <label><b>Email : </b></label> <?php echo $_SESSION['email'];?><br>
                                    <?php
                                    $getClasses= $this->db->query('select * from class where Id='.$_SESSION['class'])->result_array();
                                    ?>
                                    <label><b>Course</b></label>: &nbsp;&nbsp;&nbsp;&nbsp;<?php echo  $getClasses[0]['className'];?> &nbsp; &nbsp;&nbsp;&nbsp;<br>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-xl-6 col-lg-12 col-md-6">
                    <div class="value_props">
                        <div class="row">
                            <div class="col-md-4 p-2">
                            <div class="value_icon">
                                <i class='uil uil-wallet'></i>
                            </div>
                            <div class="value_content">
                                <?php $earn=$this->db->query('select * from users where name="'.$_SESSION['name'].'"')->result_array(); ?>    
          
                                <h5> Wallet Amount</h5>
                                <p style="font-size: 50px;" class="pt-4"><b>
                                    <?php if ($earn[0]['wallet']!='') {
                                      echo $earn[0]['wallet']; 
                                    ?>
                                    <?php } else { ?>
                                        0
                                    <?php }
                                     ?>
                                </b></p>
                            </div>
                            </div>
                            <div class="col-md-4 p-2">
                            <div class="value_icon">
                                <i class='uil uil-play-circle'></i>
                            </div>
                            <div class="value_content">
                                <h5>Total Refferal Earn</h5>
                                <p style="font-size: 50px;" class="pt-4"><b>0</b></p>
                            </div>
                            </div>
                            <div class="col-md-4">
                            <div class="value_icon">
                                <img src="<?php echo base_url() ?>assets/course/images/refferal.png" style="width:10rem;">
                            </div>
                            <div class="value_content">
                                <h4>Refferal Link</h4>
                                <p>
                                      <input type="hidden" value="<?php echo base_url()?>/home/newRegistration/<?php echo $_SESSION['userId'] ?>" id="myInput" class="form-control" readonly>
                                    <?php 
                                        $url = base_url().'home/newRegistration/'.$_SESSION['userId'];
                                    ?>
                                    <a href="whatsapp://send?text=<?php echo $url; ?>" data-action="share/whatsapp/share" class="live_link mt-2">Refferal  code</a>
                                </p>
                            </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="row p-4  mt-3"style="border:2px dashed red;" >
                <label class="h3"><b>Puchases History</b></label>
            </div>
            <div class="row">
                <div class="col-xl-12 col-lg-12 col-md-12 mt-4">
                    <div>
                        <table class="table table-bordered" id="datatable">
                <thead class="thead-dark">
                <tr>
                    <th class="">Transation Id</th>
                    <th class=" pl-4">Course Name</th>
                    <th class="">Price</th>  
                    <th>Status</th>
                </tr>
                </thead>
                <tbody>

                <?php
                $users=$this->db->query('select * from transactions where userId='.$_SESSION['userId'])->result_array();
                    if(count($users) > 0)
                    {
                        foreach($users as $key=>$selExamRow)
                        {
                ?>
                <tr>
                    <td><?php echo $selExamRow['paymentId']; ?></td>
                    <?php $earn=$this->db->query('select * from subject where Id='.$selExamRow['courseId'])->result_array(); ?>    
                    
                    <td><?php echo $earn[0]['subjectName']; ?></td>
                    <td><?php echo $earn[0]['price']; ?></td>
                     <?php if($selExamRow['paymentStatus']=='Success'){ ?>   
                    <td class="text-success"style="font-size: 14px;"><b><?php echo $selExamRow['paymentStatus']; ?></b></td>
                    <?php }else{ ?>
                         <td class="text-danger" style="font-size: 18px;"><b><?php echo $selExamRow['paymentStatus']; ?></b></td>
                   <?php } ?>
                </tr>
                <?php } }else{ ?>
                    <tr>
                        <td colspan="9">No One</td>
                    </tr>
                <?php } ?>
                </tbody>
            </table>
        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<script>
function myFunction() {
  // Get the text field
  var copyText = document.getElementById("myInput");

  // Select the text field
  copyText.select();
  copyText.setSelectionRange(0, 99999); // For mobile devices

  // Copy the text inside the text field
  navigator.clipboard.writeText(copyText.value);
  
  // Alert the copied text
  alert("Copied the refferal link: " + copyText.value);
  document.getElementById("copyy").innerHTML = "url copied !"; 
  
}
</script>
