
<style>
    hr{
        border:1px solid lightgrey!important;
        width:100%;
    }
    .carousel-control-next, .carousel-control-prev {
    position: absolute;
    top: 0;
    bottom: 0;
    z-index: 1;
    display: -ms-flexbox;
    display: flex;
    -ms-flex-align: center;
    align-items: center;
    -ms-flex-pack: center;
    justify-content: center;
    width: 15%;
    color: black;
    text-align: center;
    opacity: .5;
    transition: opacity .15s ease;
    background: transparent;
    border: 0;
}
div ol
{
    padding-left: 30px;
}
.footer-row2 {
    background: #f2e3e3;
    padding: 50px 0 80px 0;
    margin-top: 39px;
}
.v-center-stk
{
    position: sticky;
    top: 17%;
    align-self: flex-start;
}
.v-center {
    align-self: flex-start;
   
}
.form-block textarea,.form-block input,.form-block select
{
    border: 1px solid #323030;
}
.float_lbl
{
    position: relative;
    top: 16px;
    left: 10px;
    background: white;
    padding: 0px 5px;
    color: black;
}
</style>
<section class="contact-page pad-tb">
    <div class="container-fluid">
        <div class="row justify-content-center">
            <div class="col-lg-4 v-center">
                <div class="col-lg-12 col-sm-12 single-card-item home mb-3">
                    <h2 class="text-center"><?=$join_henry_d[0]['title']??''?></h4>
                    <h4 class="text-center">Facilities</h4>
                    <div class="row">
                        <div class="col-lg-12 col-sm-12 text-center">
                           <?=$join_henry_d[0]['facility']??''?>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-5 v-center-stk">
                <div class="common-heading text-l">
                    <span style="text-transform: uppercase;">Henry Classes Admission Form </span>
                    <h4 class="mt0 mb0">Fill the few details For Admission</h4>
                </div>
                <div class="form-block">
                    <form id="postForm12" class="w-100" action="<?php echo current_url(); ?>" method="post" enctype="multipart/form-data">
                        <div class="row">
                            
                            <div class="form-group col-sm-12 col-md-6">
                                <label class="float_lbl">Admission For</label>
                                <select  name="admission_for" required >
                                    <option value="">Select</option>
                                    <?php 
                                        $getClasses= $this->db->query('select * from class')->result_array();
                                        if(count($getClasses) > 0)
                                        {
                                            foreach($getClasses as $k=>$v)
                                            {
                                               
                                                ?>
                                                    <option value="<?php echo $v['Id']; ?>" ><?php echo $v['className']; ?></option>
                                                <?php    
                                            }
                                        }
                                        else
                                        {
                                            ?> 
                                            <option value="">No Record Found</option> 
                                            <?php 
                                        }
                                    ?>
                                </select>
                            </div>
                            
                            <div class="form-group col-sm-12 col-md-6">
                                <label class="float_lbl">Name</label>
                                <input type="text" name="name" placeholder="Enter student name" required >
                                <div class="help-block with-errors"></div>
                            </div>
                             
                        </div>
                        <div class="row">
                            
                            <div class="form-group col-sm-12 col-md-6">
                                <label class="float_lbl">Father Name</label>
                                <input type="text" name="Fname" placeholder="Enter father name" required >
                                <div class="help-block with-errors"></div>
                            </div>
                            <div class="form-group col-sm-12 col-md-6">
                                <label class="float_lbl">Mother Name</label>
                                <input type="text" name="Mname" placeholder="Enter mother name" required >
                                <div class="help-block with-errors"></div>
                            </div>
                            
                        </div>
                        <div class="row">
                            <div class="form-group col-sm-12 col-md-6">
                                <label class="float_lbl">Mobile No.</label>
                                <input type="text" name="mobile" placeholder="Enter your mobile"  >
                                <div class="help-block with-errors"></div>
                            </div>
                            <div class="form-group col-sm-12 col-md-6">
                                <label class="float_lbl">Father's Mobile No.</label>
                                <input type="text" name="fmobile" placeholder="Enter father mobile"  >
                                <div class="help-block with-errors"></div>
                            </div>
                            <div class="form-group col-sm-12 col-md-4">
                                <label class="float_lbl">Gender</label>
                                <select  name="gender" required >
                                    <option value="">Select Gender</option>
                                    <option value="male">Male</option>
                                    <option value="female">Female</option>
                                </select>
                            </div>
                        </div>
                        <?php
                            if(!isset($_SESSION['userId']))
                            {
                                ?>
                                    <div class="row">
                                        <div class="form-group col-sm-12">
                                            <label class="float_lbl">Email Id</label>
                                            <input type="email" name="email" placeholder="Enter email" required>
                                            <div class="help-block with-errors"></div>
                                        </div>
                                        <div class="form-group col-sm-12 col-md-6">
                                            <label class="float_lbl">Password</label>
                                            <input type="password" name="password" class="password" placeholder="Enter password" required>
                                            <div class="help-block with-errors"></div>
                                        </div>
                                        <div class="form-group col-sm-12 col-md-6">
                                            <label class="float_lbl">Confirm Password</label>
                                            <input type="password" name="cpassword" class="cpassword" placeholder="Enter confirm password" required>
                                            <div class="help-block with-errors"></div>
                                        </div>
                                    </div>
                                <?php
                            }
                        ?>
                        
                        
                        
                        
                        <div class="form-group">
                            <label class="float_lbl">Want to say something</label>
                            <textarea name="remark"  rows="6" placeholder="Want to say something..." ></textarea>
                            <div class="help-block with-errors"></div>
                        </div>
                        <button type="submit"  class="btn lnk btn-main bg-btn btn_apply" onclick="btn_load(this);">Apply  <span class="circle"></span></button>
                        <div id="msgSubmit" class="h3 text-center hidden"></div>
                        <div class="clearfix"></div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>
<script>
    // var cp=$('.cpassword').val();
    // $('form').submit(function(){
    //     alert(cp);
    //     return false;
    // });
    function btn_load(all)
    {
        $(all).html(' <i class="fa fa-spinner fa-spin"></i>  Please wait');
        setTimeout(() => {
            $(all).html('Apply ');
        }, 7000);
        
    }
    
</script>
