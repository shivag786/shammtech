<div class="container-fluid">
        <?php $headings= $this->db->query('select *from dashboard')->result_array(); ?>
    <div class="row">
        <div class="col-lg-12 col-sm-12 col-md-12" style="    height: 40px;
    background: #094e84b8;display:flex;justify-content:center;align-items:center;">
            <span class="text-light">New Enquiries</span>
        </div>
    </div>
</div>
<div class="container p-3 my-5 col-lg-11" style="box-shadow:0px 2px 3px 0px grey;background: white;">
    <div class="form-group row">
        <div class="col-md-12 col-sm-12 col-lg-12 text-right">
            <a href="<?php echo base_url(); ?>admin" class="btn btn-dark">Go to Dashboard </a>
        </div>
    </div>
    <div class="row">
        <h4 class="p-4">Enquiry Related Online and Offline Courses</h4>
    </div>
    <div class="row justify-content-center">
        <div class="col-md-12 table-responsive">
            <table class="table table-bordered text-center" id="datatable">
                <thead>
                    <tr>
                    <th>Interested Course</th>
                    <th>New Student Name</th>
                    <th>Phone Number</th>
                    <th>Mode Of Course</th>
                    <th>Enquiry Date and Time</th>
                    </tr>
                </thead>
                <tbody>
                <?php 
                    if(count($exams) > 0)
                    {
                        foreach($exams as $k=>$v)
                        {
                ?>
                <tr>
                    <td><?php echo $v['interestedCourse']; ?></td>
                    <td><?= $v['Name']; ?></td>
                    <td><?= $v['mobileNumber']; ?></td>
                    <td><?= $v['modeOfCourse']; ?></td>
                    <td><?php echo  date('d-m-Y h:i A',strtotime($v['dateCreated'])); ?></td>
                </tr>
                <?php } }else{ ?>
                <tr>
                    <td colspan="5">No Queries</td>
                </tr>
                <?php } ?>
            </tbody>
            </table>
        </div>
        <table>
            
        </table>
    </div>
</div>