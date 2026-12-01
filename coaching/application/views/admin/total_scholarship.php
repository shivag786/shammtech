<div class="container-fluid">
    <div class="row">
        <div class="col-lg-12 col-sm-12 col-md-12" 
        style="height: 50px;background: #094e84b8;display:flex;justify-content:center;align-items:center;">
            <h5 class="text-light m-4">Reviews Management</h5>
        </div>
    </div>
</div>
<div class="container p-3 my-5 ">
    <div class="row">
        <!-- coloumn for heading 1 form  -->
        
        <!-- end of colounm -->
        <div class="col-lg-12 mt-1">
            <div class="card">  
                <div class="card-body shadow">
                    <h5></h5>
                    <div class=" table-responsive">
            <table class="table table-bordered text-center" id="datatable">
                <thead>
                    <tr>                        
                        <th class="text-left pl-4">S</th>
                        <th class="text-left pl-4">Feedback</th>
                        <th class="text-left pl-4">Subject</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                <?php
                    $total_skv = $this->db->query("SELECT * FROM scholarship_tests_ques_assign")->result_array();
                    if(count($total_skv) > 0)
                    {
                        foreach($total_skv as $key=>$skv)
                        {
                ?>
                <tr>
                    
                    
                    <td class="pl-4">
                        <?php echo $skv['student_name']; ?>
                    </td>
                    <td>
                       <?php echo $skv['feedback']; ?> 
                       <br>
                       <?php echo $skv['rating']; ?> 
                    </td>
                    <td>
                       <?php echo $skv['book_name']; ?> 
                    </td>
                    
                    <td class="text-center w-25">
                       <!--  <button type="button" onclick="deleteexamclass(<?php echo $skv['id']; ?>)"   class="btn btn-danger btn-sm">
                            Delete
                        </button> -->
                        <?php 
                            if($skv['approvel']!='rejected')
                            {
                        ?>
                        <button  type="button" onclick="hidebooks(<?php echo $skv['id']; ?>)" class="btn btn-danger btn-sm"> rejected</button>
                        <button  type="button" onclick="approvel(<?php echo $skv['id']; ?>)" class="btn btn-success btn-sm"> approvel</button>
                    <?php }else{ ?>
                        <h4 style="color:red;">Rejected</h4>
                         <?php } ?>
                    </td>
                </tr>
                <?php } }else{ ?>
                    <tr>
                        <td colspan="9">No feedback given by students  </td>
                    </tr>
                <?php } ?>
                </tbody>
            </table>
        </div>
        
                </div>
            </div>
        </div>
        <!-- end fo heading 2 coloumn  -->
    </div>
    <!-- end of first row  -->

    <!-- start of secound row -->
    
</div>
<script src="//cdn.jsdelivr.net/npm/sweetalert2@11"></script>

