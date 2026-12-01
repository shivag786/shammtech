<style>
marquee a:visited {
  color: yellow;
}
p.ml-2 a:hover {
    color: white !important;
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
button.s_type {
    border: 1px solid #db5555;
    font-weight: 600;
    padding: 6px 14px;
    border-radius: 20px;
}
.t_red
{
    color: #fff;
    border-color: #fb8c00 !important;
    background: #fb8c00 !important;;
}
.t_checked
{
    color: #fff;
    border-color: #4CAF50 !important;
    background: #4CAF50 !important;;
}
.t_unchecked
{
    color: #fff;
    border-color: #fb2300  !important;
    background: #fb2300  !important;;
}
.t_green
{
    color: green;
}
.on_time
{
    color: green;
    border-color: green !important;
}
.late,.Late
{
    color: #db5555;
    border-color: #db5555 !important;
}
.fcrse_content {
    padding: 10px 21px;
    float: left;
    width: 100%;
    position: relative;
    background: white;
    border: 1px solid #e2e0e0;
    border-radius: 3px;
}
.fcrse_1
{
    border: none;
    background:none;
    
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
                <p class="ml-2"><a href="<?=base_url(); ?>home/my_activity">My Activity </a><span class="uil uil-angle-right-b"></span> <span>Attendance</span></p>
                
                
            </div>
            <div class="row">
                <h1>Notifications</h1>
                <?php
                    foreach($noti_mess as $k=>$row)
                    {
                        ?>
                            <div>
                                <?=$row['message']?>
                            </div>
                        <?php
                    }
                ?>
            </div>
        </div>
    </div>
</div>
   