<style>
    .btn:hover:{
        color:white!important;
    }

    .btn-success:hover {
            color: #fff!important;
            }
</style>
<div class="wrapper">
<div class="sa4d25">
<div class="container-fluid">
    <div class="row">
        <div class="col-lg-12 col-sm-12 col-md-12" style="height:3rem;background-color:#ed2a26;display:flex;justify-content:center;align-items:center;">
            <h1 class="text-light">Books</h1>
        </div>
    </div>
    <!-- row for subject books of exam -->
    <div class="row mt-2 pt-2 ">
        <?php
            $getbookexam =$this->db->query('select * from books ')->result_array();
            if(count($getbookexam)> 0)
            {
                foreach ($getbookexam as $key => $v)
                {
                
        ?>
        <div class="col-md-4 mb-2">
            <div class="card shadow" style="width:;">
                <a href="<?php echo base_url(); ?>home/lessonlist/<?php echo $v['Id']; ?>" >
                       
                <img class="card-img-top shodow-sm" src="<?php echo base_url()?><?php echo $v['image']?>" alt="Card image cap"style="width:100%; height:15rem;">
            </a>
                <div class="card-body">
                    <!-- <a href="<?php echo base_url()?>course/startexam/<?php echo $v['Id'] ?>" class=""> -->
                        <!-- book name  in center  -->
                    <h2 class="card-title d-flex justify-content-center"><?php echo $v['bookName']?></h2>
                        <!-- description of book -->

                    <p class="card-text "><?php echo substr( $v['short_desc'], 0 ,50) ?>.</p>
                   
                      
                        <span>lessons :- </span>
                        
                        <a href="<?php echo base_url(); ?>course/lessonlist/<?php echo $v['Id'] ?>" class="btn btn-success mb-2">
                            go to lessons
                        </a>

                    </div>
                </a>
                </div>
            </div>
             <?php } ?>
        <?php } ?>
        </div>
       
        <!-- close secound row -->
    </div>
    <!-- exam slider for student class related -->
    <!-- container fluid end div                   -->
</div>
</div>
</div>
<!-- <a href="<?php echo base_url(); ?>home/enroll/<?php echo $exmv['ex_id']; ?>" class="live_link mb-2">
                         <?php echo  $exmv['ex_title']?>
                        </a><br> -->