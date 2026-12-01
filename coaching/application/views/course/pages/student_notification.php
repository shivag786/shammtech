<style>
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
.n_box {
    background: #ffffff;
    padding: 10px 16px 22px 16px;
    border-radius: 3px;
    border: 1px solid #fff;
    box-shadow: 0px 1px 3px 0px;
}
.fl-r
{
    float:right;
}
.n_box>h3>i {
    font-style: italic;
    color: black;
}
a.btn-sm:hover,a.btn:hover
    {
        color:white !important;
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
                
                <div class="col-lg-10 col-6">
                    <p class="ml-2"><a href="<?=base_url(); ?>home/my_activity">My Activity </a><span class="uil uil-angle-right-b"></span> <span>Notifications</span></p>
                </div>
                <div class="col-lg-2 col-6">
                    <a class="btn-sm btn-danger float-right btn_load text-white" href="<?=base_url()?>home/my_activity"> Back</a>
                </div>
            </div>
            <div class="row">
                <div class="col-12 mb-2">
                    <h1>Notifications</h1>
                </div>
                <?php
                    if(count($noti_mess)==0)
                    {
                        ?>
                            <div class="col-12 mb-3">
                                <a href="#" >
                                    <div class="n_box">
                                        
                                            <h3>No New Updates.</h3>
                                        
                                            
                                       
                                    </div>
                                 </a>
                                        
                            </div>
                        <?php
                    }
                    foreach($noti_mess as $k=>$row)
                    {
                        $hurl=$row['url'];
                        ?>
                            <div class="col-12 mb-3">
                                
                                <a href="<?=$hurl?>" target="blank">
                                    <div class="n_box">
                                        
                                            <h3><?=$row['message']?></h3>
                                        
                                            <div class="fl-r">
                                                <?=date('d-m-Y h:i A',strtotime($row['created_at']))?>
                                            </div>
                                       
                                    </div>
                                 </a>
                                        
                            </div>
                        <?php
                    }
                ?>
            </div>
        </div>
    </div>
</div>
   