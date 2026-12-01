<div class="container my-5 p-3 card" style="box-shadow:0px 2px 3px 0px grey;">
    <div class="row   p-1">
        <div class="col-lg-12 col-sm-12 col-md-12 table-responsive ">
            <table class="table table-bordered text-center" id="datatable">
                <thead>
                    <tr>
                        <th class="text-center">Serial No</th>
                        <th class="text-center">Payment Id</th>
                        <th class="text-center">Student Name</th>
                        <th class="text-center">Purchased Courses Name</th>
                        <th class="text-center">Courses Price</th>
                        <th class="text-center">Payment Status</th>
                        <th class="text-center">Payment Date</th>
                        <!-- <th class="text-center">Status</th> -->
                    </tr>
                </thead>
                <tbody>
                    <?php
                        if(count($orders) > 0)
                        {
                            $i=0;
                            foreach($orders as $key=>$selExamRow)
                            {
                                $i++;
                                $getUserDetail= $this->db->query('select * from users where Id="'.$selExamRow['userId'].'"')->result_array();
                                $getExamDetail= $this->db->query('select * from subject where Id="'.$selExamRow['courseId'].'"')->result_array();
                    ?>
                    <tr>
                        <td><?= $i; ?></td>
                        <td class="pl-4"><?php if($selExamRow['paymentId']!= null){
                        echo $selExamRow['paymentId']; }else{
                        echo ' --';}?></td>
                        
                        <td class="pl-4"><?php echo $getUserDetail[0]['name']; ?></td>
                        
                        <td class="pl-4">
                            
                            <?php echo $getExamDetail[0]['subjectName']; ?>
                                
                            </td>
                            <td class="pl-4">
                            
                            <?php echo $getExamDetail[0]['price']; ?>
                                
                            </td>
                        
                        <td>
                                <?php echo $selExamRow['paymentStatus']; ?>
                        
                        </td>
                        <td>
                            <?php echo $selExamRow['paymentDate']; ?>
                        </td>
                        
                    </tr>
                    <?php } }else{ ?>
                        <tr>
                            <td colspan="10" rowsspan="4">
                                No Transactions Found
                            </td>
                        </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
    </div>
</div>