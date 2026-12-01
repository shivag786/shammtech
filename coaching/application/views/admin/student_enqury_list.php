<style>
    .table td, .table th {
    padding: 0.75rem;
    vertical-align: middle;
    border-top: 1px solid #dee2e6;
    text-align: center !important;
    font-size: larger;
}
.modal-backdrop.show {
    opacity: 0;
}
.modal-backdrop.show {
    opacity: 0;
    z-index: unset;
}
</style>
<div class="container-fluid">
    <div class="row">
        <div class="col-lg-12 col-sm-12 col-md-12" style="    height: 40px;
    background: #094e84b8;display:flex;justify-content:center;align-items:center;">
            <span class="text-light">Student Enquiry List</sapn>
        </div>
    </div>
</div>
<div class="container p-3 my-5 col-lg-12" style="box-shadow:0px 2px 3px 0px grey;background: white;">
    <div class="form-group row">
        <!--<div class="col-md-12 col-sm-12 col-lg-12 text-right">-->
        <!--    <a href="<?php echo base_url(); ?>admin/blog" class="btn btn-dark">Create blog</a>-->
        <!--</div>-->
    </div>
    <div class="row justify-content-center">
        <div class="col-md-12 table-responsive">
            <table class="table table-bordered text-center" id="datatable">
                <thead>
                    <tr>
                    <th>Serial no</th>
                    <th>Name</th>
                    <th>Father Name</th>
                    <th>Mother Name</th>
                    <th>Email</th>
                    <th>Mobile No</th>
                    <th>Father Mobile No</th>
                    <th>Admission For </th>
                    
                    <th>Admission Enquiry Date</th>
                    <th>View Details</th>
                </tr>
                </thead>
                <tbody>
                <?php 
                    
                    if(count($student_enquiry) > 0)
                    {
                        foreach($student_enquiry as $k=>$v)
                        {
                    ?>
                <tr>
                    <td><?= ++$k; ?></td>
                    <td><?= $v['name']; ?></td>
                    <td><?= $v['father_name']; ?></td>
                    <td><?= $v['mother_name']; ?></td>
                    <td>
                        <?= $v['email']; ?>
                    </td>
                    <td>
                        <?= $v['mobile']; ?>
                    </td>
                    <td>
                        <?= $v['father_mobile']; ?>
                    </td>
                     <td>
                        <?= $v['admission_for']; ?>
                    </td>
                     
                     <td>
                        <?= date('d-m-Y h:i A',strtotime($v['created_at'])); ?>
                    </td>
                    <td>
                        <button type="button" class="btn btn-primary view_btn" data-toggle="modal" data-target="#exampleModalCenter"
                            data-sname="<?=$v['name']; ?>" data-fname="<?=$v['father_name']; ?>" data-mname="<?=$v['mother_name']; ?>" data-des="<?=$v['remark']; ?>">
                          View Details
                        </button>
                    </td>
                </tr>
                <?php } }else{ ?>
                <tr>
                    <td colspan="10">No Record Found </td>
                </tr>
                <?php } ?>
                </tbody>
            </table>
        </div>
        <table>
            
        </table>
    </div>
</div>
<!-- Button trigger modal -->


<!-- Modal -->
<div class="modal fade" id="exampleModalCenter" tabindex="-1" role="dialog" aria-labelledby="exampleModalCenterTitle" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLongTitle">Modal title</h5>
        <button type="button" class="close cls" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body">
        ...
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary cls" data-dismiss="modal">Close</button>
        
      </div>
    </div>
  </div>
</div>
<script src="//cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>

    $('.view_btn').click(function(){
        
        var name=$(this).attr('data-sname');
        var fname=$(this).attr('data-fname');
        var mname=$(this).attr('data-mname');
        var des=$(this).attr('data-des');
        //alert(name);
        $('.modal-title').html('Student Name : '+name);
        $('.modal-body').html('Father Name : '+fname);
        $('.modal-body').append('</br>');
        $('.modal-body').append('Mother Name : '+mname);
         $('.modal-body').append('</br>');
        $('.modal-body').append('Description : '+des);
    });
    $('.cls').click(function(){
        $('#exampleModalCenter').removeClass('show')
    });
</script>

