<div class="container my-5 p-3" style="box-shadow:0px 2px 3px 0px grey;">
    <div class="row">
        <div class="col-lg-12 col-sm-12 col-md-12 table-responsive">
            <table class="table table-bordered text-center" id="datatable">
                <thead>
                    <tr>
                        <th class="text-center">Serial Number</th>
                        <th class="text-center">Student Name</th>
                        <th class="text-center">Exam Name</th>
                        <th class="text-center">Payment Status</th>
                        <th class="text-center">Payment Date</th>
                        <th class="text-center">Price</th>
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
                                $getUserDetail= $this->db->query('select * from users where Id='.$selExamRow['userId'])->result_array();
                                $getExamDetail= $this->db->query('select * from exam_tbl where ex_id='.$selExamRow['examId'])->result_array();
                    ?>
                    <tr>
                        <td><?= $i; ?></td>
                        <td class="pl-4"><?php echo $getUserDetail[0]['name']; ?></td>
                        <td class="pl-4"><?php echo $getExamDetail[0]['ex_title']; ?></td>
                        <td>
                            <?php 
                                if($selExamRow['paymentStatus'] == 0)
                                {
                                    echo "Pending";
                                }
                                else if($selExamRow['paymentStatus'] == 1)
                                {
                                    echo "Success";
                                }
                                else if($selExamRow['paymentStatus'] == 2)
                                {
                                    echo "Failed";
                                }
                                else if($selExamRow['paymentStatus'] == 3)
                                {
                                    echo "Cancelled";
                                }
                            ?>
                        </td>
                        <td>
                            <?php echo $selExamRow['paymentDate']; ?>
                        </td>
                        <td>
                            <?php echo ($selExamRow['price'] > 0) ? 'Rs. '.$selExamRow['price'] : 'Free'; ?>
                        </td>
                    </tr>
                    <?php } }else{ ?>
                        <tr>
                            <td colspan="3">No Transactions Found</td>
                        </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
    </div>
</div>