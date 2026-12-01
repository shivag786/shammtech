<style>
    .btn-primary:hover{
        color:white!important;
        background-color:red!important;
        border-color: red!important;
    }
</style>
<div class="wrapper">
<div class="sa4d25">
<div class="container-fluid">
    <div class="row">
        <div class="col-lg-12 col-sm-12 col-md-12" style="height:3rem;background-color:#ed2a26;display:flex;justify-content:center;align-items:center;"><?php
            $idd = $this->uri->segment(3);
            $getbookexam =$this->db->query('select * from books where Id='.$idd)->result_array();
                
        ?>
            <h1 class="text-light"><?php echo $getbookexam[0]['bookName']?></h1>
        </div>
    </div>
    <!-- row for subject books of exam -->
    <div class="row mt-2 pt-2">
        
        <div class="col-md-6 border  p-2 mb-2 offset-md-3">
            <h1><?php echo $getbookexam[0]['bookName']?></h1>
            <p><?php echo $getbookexam[0]['long_desc']?></p>
        <?php
            // $idd = $this->uri->segment(3);
            $getbookexam =$this->db->query('select * from lessons where book='.$idd)->result_array();
           
        ?>
       
        <div class="col-md-mb-2 ml-1 p-1 rounded shadow 0ffset-md-6 ">
            <?php 
                if(count($getbookexam)>0)
                    {
                        foreach ($getbookexam as $key => $v)
                        {$exm= $this->db->query('select * from  exam_tbl where lesson='.$v['Id'])->result_array();
            ?>
            <div>
            <?php 
                if(count($exm)>0){
                    foreach ($exm as $key => $exmv)
                        {
            ?> 
            <table class="align-middle mb-0 table table-borderless table-striped table-hover" id="tableList">
            <tr><a href="<?php echo base_url(); ?>home/enroll/<?php echo $exmv['ex_id']; ?>"  class="btn btn-primary m-1 col-md-11">
                <h4><?php echo $exmv['ex_title']?></h4>
            </a></tr><br>
                    <?php }}?>
            </table>
        </div>
        
        <?php } ?>
        </div>
            
        <!-- close secound row -->
    </div>
    <?php }else{?>
            <h2 class="d-flex justify-content-center align-items-center"> No lesson found</h2>
        <?php } ?>
    </div>

    <!-- exam slider for student class related -->
    <!-- container fluid end div                   -->
</div>
</div>
</div>