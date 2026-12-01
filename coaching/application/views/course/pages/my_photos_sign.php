<style>
marquee a:visited {
  color: yellow;
}
.fcrse_2 {
    background: #fff;
   
    float: left;
    padding: 9px;
    border-radius: 3px;
    border: 1px solid #efefef;
    transition: all .2s ease-in-out;
    cursor: pointer;
}
.fcrse_2 img
{
    width:100%;
}

.rh1
{
    background: #70ffcb;
    padding: 10px !important;
    font-weight: 600;
}
p.p1
{
    font-weight: 600;
}
.form-control{
   
    height: calc(1.5em + 0.75rem + 8px);
}
@media screen and (max-width: 768px) {
  .fcrse_2 img
    {
        width:200px;
    }

}
</style>
<div class="wrapper">
    <div class="sa4d25">
        <div class="container-fluid">
            
            <div class="row mb-3 p-1 rounded rh1">
                <p class="ml-2"><a href="<?=base_url(); ?>home/student_documents">My Documents </a><span class="uil uil-angle-right-b"></span> <span>My Photos & sign</span></p>
                
                
            </div>
               <?php
                if($std_info[0]['doc_img']=='')
                {
                    ?>
                    <p class="p1">You are not upload photos . Please Upload Latest Photos.</p>
                    <?php
                }
                if($std_info[0]['doc_sign']=='')
                {
                    ?>
                    <p class="p1">You are not upload sign . Please Upload Latest Sign.</p>
                    <?php
                }
               ?>
            <div class="row">
                
                <div class="col-md-4 text-center">
                    <div class="fcrse_2">
                        <form action="<?=current_url()?>" method="post" enctype="multipart/form-data">
                            <label>Upload Photo</label>
                            <input class="form-control" type="file" name="doc_img">
                            <button class="btn btn-primary mt-2" name="btn_img">Upload</button>
                        </form>
                        
                    </div>
                </div>
                <div class="col-md-2 text-center">
                    <div class="right_side">
                         <div class="fcrse_2 mb-30">
                            <?php
                                if($std_info[0]['doc_img']!='')
                                {
                                    ?>
                                        <img src="<?php echo base_url(); ?><?php echo $std_info[0]['doc_img'] ;?>" alt="<?=$std_info[0]['doc_img']?>">
                                        <p>Uploaded</p>
                                    <?php
                                }
                                else
                                {
                                    ?>
                                        <img src="<?php echo base_url(); ?><?php echo $_SESSION['image'] ;?>" alt="">
                                        <p>Not Uploaded</p>
                                    <?php
                                }
                                        
                            ?>
                        </div>
                    </div>
                </div>
                <div class="col-md-4 text-center">
                    <div class="fcrse_2">
                        <form action="<?=current_url()?>" method="post" enctype="multipart/form-data">
                            <label>Upload Sign</label>
                            <input class="form-control" type="file" name="doc_sign">
                            <button class="btn btn-primary mt-2" name="btn_sign_img">Upload</button>
                        </form>
                        
                    </div>
                </div>
                
                <div class="col-md-2 text-center">
                    <div class="right_side">
                        <div class="fcrse_2 mb-30">
                            <?php
                                if($std_info[0]['doc_sign']!='')
                                {
                                    ?>
                                        <img src="<?php echo base_url(); ?><?php echo $std_info[0]['doc_sign'] ;?>" alt="<?=$std_info[0]['doc_sign']?>">
                                        <p>Uploaded</p>
                                    <?php
                                }
                                else
                                {
                                    ?>
                                        <img src="<?php echo base_url(); ?>assets/images/sign_blnk.jpg" alt="">
                                        <p>Not Uploaded</p>
                                    <?php
                                }
                                        
                            ?>
                            
                        </div>
                    </div>
                </div>
                
            </div>
        </div>
    </div>
</div>
   