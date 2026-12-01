<?php $headings= $this->db->query('select *from dashboard')->result_array(); ?>
<?php
 date_default_timezone_set("Asia/Calcutta");  
 ?>   
<style>
    .table td, .table th
    {
        font-size:15px;
        text-align:center;
    }
</style>
<div class="container-fluid">
    <div class="row">
        <div class="col-lg-12 col-sm-12 col-md-12" style="    height: 40px;
    background: #094e84b8;display:flex;justify-content:center;align-items:center;">
            <sapn class="text-light lblheader">Manage DPP Exam </span>
        </div>
    </div>
</div>
<div class="container-fluid p-2 my-5 col-lg-12" style="box-shadow:0px 2px 3px 0px grey;background: white;">
    <div class="col-12">
        <?php
            if($this->session->flashdata('success'))
            {
                ?>
                    <p class="alert alert-success pl-2 text-white">
                        <?php 
                            echo $this->session->flashdata('success')??'ddd';
                        ?>
                    </p>
                <?php
            }
            if($this->session->flashdata('error'))
            {
                ?>
                    <p class="alert alert-danger pl-2 text-white">
                        <?php 
                            echo $this->session->flashdata('error')??'ddd';
                        ?>
                    </p>
                <?php
            }
        ?>
    </div>
    <div class="form-group row rt1">
        <div class="col-md-12 col-sm-12 col-lg-12 text-right">
            <a href="<?php echo base_url(); ?>admin/dtp_create_exam" class="btn btn-dark">Create DPP Exam</a>
        </div>
    </div>
    <div class="row justify-content-center rt1">
        <div class="col-md-12 table-responsive">
            <table class="table table-bordered text-center" id="datatable">
                <thead>
                    <tr>
                        <th>Action</th>
                        <th>S No</th>
                        <th>Test Name</th>
                        <th>Exam Duration</th>
                        <th>Total No Ques</th>
                        <th>Exam Date & Time</th>
                        <th>Exam Link</th>
                        
                    </tr>
                </thead>
            <tbody>
                <?php 
                    $get_Sch = $this->db->query('select * from dtp_tests')->result_array();
                    if(count($get_Sch) > 0)
                    {
                        foreach($get_Sch as $k=>$v)
                        {
                            $sid=$v['scholar_id'];
                            $total_ques= $this->db->query("select * from scholarship_tests_ques_assign where scholar_id ='$sid'")->result_array();
                            $ques_ids="";
                            foreach ($total_ques as $key => $value) 
                            {
                                $ques_ids=$ques_ids.",".$value['question_ids'];
                            }
                            $ques_ids=ltrim($ques_ids, ',');
                            $total_ques=explode(',',$ques_ids);
                ?>
                <tr>
                    <td>
                        <button type="button"  class="btn btn-outline-primary btn-sm">
                          <a href="<?php echo base_url(); ?>admin/edit-dpp-exam/<?=$v['id']?>">edit</a>
                        </button>
                    </td>
                    <td><?= ++$k; ?></td>
                    
                   
                    <td><?= ucwords($v['name']); ?></td>
                    <td><?= $v['exam_duration']; ?> Min</td>
                    <td><?=$v['no_ques']?></td>
                    <td><?=date('d-m-Y h:i A',strtotime($v['exam_date_time']??'33'));?></td>
                    
                    <td>
                        <a href="<?= base_url()?>scholarship/online_exam_user/<?= $v['scholar_id']; ?>" target="_blank">
                        <?= $v['name']; ?> <i class="fa fa-external-link" aria-hidden="true"></i>

                        </a>
                    </td>
                    
                </tr>
                <?php } }else{ ?>
                <tr>
                    <td colspan="5">No Scholarship Test Found</td>
                </tr>
                <?php } ?>
            </tbody>
            </table>
        </div>
    </div>
    <?php
        if($this->uri->segment(2)=='edit-dpp-exam')
        {
            $qid=$this->uri->segment(3);
            $edit_ques= $this->db->query("select * from dtp_tests where id ='$qid'")->result_array();
            $mandate=explode(',',$edit_ques[0]['mandate_ques']);
            $non_mandate=explode(',',$edit_ques[0]['non_mandate_ques']);
            ?>
            
                <form action="<?=current_url()?>" method="post" class="rt2">
                    <div class="form-group row pl-3 pr-3">
                        <div class="col-sm-12 col-md-3 col-lg-3">
                            <label class="h5 mt-3">Scholarship Name</label><br>
                            <input type="text" class="form-control sch_name" name="sch_name" value="<?= ucwords($edit_ques[0]['name'])?>" placeholder="Ex:Neet ,SSC">
                        </div>
                        
                        <div class="col-sm-12 col-md-3 col-lg-3">
                            <?php
                                $curr_d_time=date('Y-m-dTH:i',strtotime($edit_ques[0]['exam_date_time']));
                                $curr_d_time=str_replace('IST','T',$curr_d_time);
                            ?>
                            <label class="h5 mt-3">Test Start Time</label><br>
                            <input type="datetime-local" class="form-control" value="<?=$curr_d_time?>" name="sch_st_time" placeholder="Ex:10 ,20">
                        </div>
                        <div class="col-sm-12 col-md-3 col-lg-3">
                            <label class="h5 mt-3">No Of Question</label><br>
                            <input type="text" class="form-control numberonly" name="sch_no_ques" value="<?=array_sum($mandate)+array_sum($non_mandate)?>" placeholder="Ex:10 ,20">
                        </div>
                        <div class="col-sm-12 col-md-3 col-lg-3">
                            <label class="h5 mt-3">Test Duration (In Minute )</label><br>
                            <input type="text" class="form-control numberonly" name="exam_duration" value="<?= $edit_ques[0]['exam_duration']?>" placeholder="Ex:120">
                        </div>
                        <div class="col-sm-12 col-md-3 col-lg-3">
                            <label class="h5 mt-3">Timer Type</label><br>
                            <select name="timer_type" id="timer_type" class="form-control">
                                <option value="total" <?= ($edit_ques[0]['timer_type']=='total') ? 'selected': ''?> >Total Time </option>
                                <option value="question" <?= ($edit_ques[0]['timer_type']=='question') ? 'selected': ''?> >Question Time Wise</option>
                            </select>
                        </div>
                        <div class="col-sm-12 col-md-3 col-lg-3">
                            <label class="h5 mt-3">Section</label><br>
                            <select name="section" id="section" class="form-control">
                                <option value="A" <?= ($edit_ques[0]['section']=='A') ? 'selected': ''?> >1 </option>
                                <option value="A,B" <?= ($edit_ques[0]['section']=='A,B') ? 'selected': ''?> >2</option>
                                <option value="A,B,C" <?= ($edit_ques[0]['section']=='A,B,C') ? 'selected': ''?> >3</option>
                            </select>
                        </div>
                        
                        <div class="col-sm-12 col-md-3 col-lg-3 sec_area sec_a">
                            <label class="h5 mt-3">Section A Compulsary Ques.</label><br>
                            <input type="text" class="form-control numberonly " name="mandate_ques[]" placeholder="Ex: 2" value="<?=$mandate[0]??0?>">
                        </div>
                        <div class="col-sm-12 col-md-3 col-lg-3 sec_area sec_a">
                            <label class="h5 mt-3">Section A Optional Ques.</label><br>
                            <input type="text" class="form-control numberonly" name="non_mandate_ques[]" placeholder="Ex: 2" value="<?=$non_mandate[0]??0?>">
                        </div>
                        <div class="col-sm-12 col-md-3 col-lg-3 sec_area sec_b">
                            <label class="h5 mt-3">Section B Compulsary Ques.</label><br>
                            <input type="text" class="form-control numberonly" name="mandate_ques[]" placeholder="Ex: 2" value="<?=$mandate[1]??0?>">
                        </div>
                        <div class="col-sm-12 col-md-3 col-lg-3 sec_area sec_b">
                            <label class="h5 mt-3">Section B Optional Ques.</label><br>
                            <input type="text" class="form-control numberonly" name="non_mandate_ques[]" placeholder="Ex: 2" value="<?=$non_mandate[1]??0?>">
                        </div>
                        <div class="col-sm-12 col-md-3 col-lg-3 sec_area sec_c">
                            <label class="h5 mt-3">Section C Compulsary Ques.</label><br>
                            <input type="text" class="form-control numberonly" name="mandate_ques[]" placeholder="Ex: 2" value="<?=$mandate[2]??0?>">
                        </div>
                        <div class="col-sm-12 col-md-3 col-lg-3 sec_area sec_c">
                            <label class="h5 mt-3">Section C Optional Ques.</label><br>
                            <input type="text" class="form-control numberonly" name="non_mandate_ques[]" placeholder="Ex: 2" value="<?=$non_mandate[2]??0?>">
                        </div>
                        <div class="col-sm-12 col-md-3 col-lg-3 v-center p-3 mt-1">
                            <br>
                            <button type="submit" class="btn btn-success align-left" name="update_btn" >Update DPP Exam</button>
                        </div>
                    </div>
                </form>
            <?php
        }
    ?>
    
</div>
<script>
    //$('.sec_area').addClass('d-none');
    $('.sec_a').removeClass('d-none');
    $('#section').change(function() {
        var type=$(this).val();
        $('.sec_area').addClass('d-none');
        
        if(type=='A')
        {
            $('.sec_a').removeClass('d-none');
            $('.sec_b input').val('0');
            $('.sec_c input').val('0');
        }
        else if(type=='A,B')
        {
            $('.sec_a').removeClass('d-none');
            $('.sec_b').removeClass('d-none');
            $('.sec_c input').val('0');
        }
        else if(type=='A,B,C')
        {
            $('.sec_area').removeClass('d-none');
            
        }
    });
    function sec(type)
    {
        $('.sec_area').addClass('d-none');
        if(type=='A')
        {
            $('.sec_a').removeClass('d-none');
            
        }
        else if(type=='A,B')
        {
            $('.sec_a').removeClass('d-none');
            $('.sec_b').removeClass('d-none');
        }
        else if(type=='A,B,C')
        {
            $('.sec_area').removeClass('d-none');
            
        }
    }
</script>
<?php 
    if($this->uri->segment(2)=='edit-dpp-exam')
    {
        ?>
            <script>
                $('.rt1').addClass('d-none');
                $('.lblheader').html('Update DPP Exam');
                 var type1=$('#section').val();
                 
                sec(type1);
            </script>
        <?php
    }
    else
    {
        ?>
            <script>
                $('.rt2').addClass('d-none');
                
            </script>
        <?php
    }
?>

