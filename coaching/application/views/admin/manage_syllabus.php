<div class="container-fluid">
    <div class="row">
        <div class="col-lg-12 col-sm-12 col-md-12" 
        style="height: 40px;background: #094e84b8;display:flex;justify-content:center;align-items:center;">
            <h5 class="text-light m-4">Syllabus Table</h5>
             <?php $headings= $this->db->query('select *from dashboard')->result_array(); ?>
   
        </div>
    </div>
</div>
<div class="container p-3 my-5 ">
    <div class="row">
        <!-- coloumn for about us form  -->
        <div class="col-lg-12">
            <div class="card">
                <div class="card-body shadow">
                    <h6 class="card-title">Syllabus & Instruction</h6>
                    <!-- start of table of syllabus -->
                    <div class="col-md-12 table-responsive">
            <table class="table table-bordered text-center" id="datatable">
                <thead>
                    <tr>
                    <th>Exam</th>
                    <th><?php echo $headings[0]['heading1']?> </th>
                    <th><?php echo $headings[0]['heading2']?> </th>
                    <th>Syllabus</th>
                    <th>Instruction</th>
                    <!-- <th>Delete Class</th> -->
                    </tr>
                </thead>
                <tbody>
                <?php 
                    $getClasses = $this->db->query('select * from instruction')->result_array();
                    if(count($getClasses) > 0)
                    {
                        foreach($getClasses as $k=>$v)
                        {
                ?>
                <tr>
                   <!-- edit button -->
                         <!-- <td>
                            <button type="button"  class="btn btn-outline-primary btn-sm">
                               <a href="<?php echo base_url()?>admin/editclass/<?php echo $v['Id']; ?>">edit</a>
                            </button>
                    </td> -->
                    <!--  -->
                    <?php $exam=$this->db->query('select * from exam_tbl where ex_id='.$v['exam'] )->result_array();  ?>   
                    <td><?= $exam[0]['ex_title']; ?></td>
                    <?php $class=$this->db->query('select * from class where Id='.$v['class'] )->result_array();  ?>
                    <td><?= $class[0]['className']; ?></td>
                    <?php $subject=$this->db->query('select * from subject where Id='.$v['subject'] )->result_array();  ?>
                    <td><?= $subject[0]['subjectName']; ?></td>
                    <td><?= $v['syllabus']; ?></td>
                    <td><?= $v['instruction']; ?></td>
                    <!-- <td>
                         <button  type="button" onclick="deleteClass(<?php echo $v['Id']; ?>)" class="btn btn-danger btn-sm">Delete</button>
                    </td> -->
                </tr>
                <?php } }else{ ?>
                <tr>
                    <td colspan="6">No Syllabus Created </td>
                </tr>
                <?php } ?>
            </tbody>
            </table>
        </div>
        <table>
            
        </table>
    </div>
                    <!-- end of syllabus table -->
              </div>
            </div>
        </div>
        <!-- end coloum form about us -->
        <!-- social media link -->
        <!-- <div class="col-lg-5">
            <div class="card">
                <div class="card-body">
                  <h5 class="card-title">Social Media link</h5>
                  
                </div>
            </div>
        </div>
         --><!---->
    </div>
</div>
