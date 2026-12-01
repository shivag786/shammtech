<style>
    input[type=checkbox], input[type=radio] {
    box-sizing: border-box;
    padding: 0;
    height: 19px;
    width: 20px;
}
.not_appr
{
    color:red;
}
.appr
{
    color:green;
}
</style>
<div class="container-fluid my-5 p-3 table-responsive bg-white" style="box-shadow:0px 2px 3px 0px grey;">
    <div>
        <form action="<?=current_url()?>" method="post">
            <input type="hidden" value="0" class="all_uid" name="uids">
            <button  class="btn btn-info btn_all" type="button" ><input type="checkbox" value="0000" class="all_cb" > Check All</button>
            <button class="btn btn-primary btn_load">Approved </button>
        </form>
    </div>
    <div class="row">
        <div class="ml-4 col-lg-10 col-sm-12 col-md-12  mt-3 pt-4 rounded">
            <table class="table table-bordered"id="datatable">
                <thead class="thead-dark">
                <tr>
                    <th class=" pl-4">SNO</th>
                    <th class=" pl-4">Class</th>
                    <th class=" pl-4">Name</th>
                    <th class="">Mobile Number</th>
                    <th class="">Email</th>  
                    <th class="">Password</th>
                    <th> Gender</th>
                     <th>Institute Approved</th>
                    <th>Student Photo</th>
                    <th>Edit Function</th>
                </tr>
                </thead>
                <tbody class="text-center ">
                <?php
                    if(count($users) > 0)
                    {
                        foreach($users as $key=>$selExamRow)
                        {
                ?>
                <tr >
                    <?php
                    $class= $this->db->query('select * from class where Id="'.$selExamRow['class'].'"')->result_array(); 
                            
                    ?>
                    <td class="align-middle">
                         <input type="checkbox" value="<?=$selExamRow['Id']?>" class="one_cb">
                        <?php echo ++$key; ?>
                    </td>
                    <td class="align-middle"><?php echo $class[0]['className']; ?></td>
                    <td class="align-middle"><?php echo $selExamRow['name']; ?></td>
                    <td class="align-middle"><?php echo substr($selExamRow['mobno'],0); ?></td>
                    <td class="align-middle"><?php echo $selExamRow['email']; ?></td>
                    <td class="align-middle"><?php echo $selExamRow['password']; ?></td>
                    <?php 
                    $gren= ($selExamRow['gender'] == 'male') ? 'male' : 'female' ;
                    ?>
                    <td class="align-middle"><?php echo $gren; ?></td>
                    <td class="align-middle"><?=($selExamRow['institute_approved'] == 0) ? '<span class="not_appr">Not Approved</span>' : '<span class="appr">Approved</span>'?></td>
                    <td>
                        <?php if($selExamRow['image'] !='') { ?>
                        <a href="<?php echo base_url(); ?><?php echo $selExamRow['image']; ?>" title="Click here to view image" target="_blank">
                            <img src="<?php echo base_url(); ?><?php echo $selExamRow['image']; ?>" style="height:40px;">
                        </a>
                    <?php } else{
                        ?>
                        <span>No Image</span>
                        <?php
                    } ?>
                    </td>
                    <td>
                        <a href="<?php echo base_url()?>admin/editStudent/<?php echo $selExamRow['Id']; ?>" class="btn btn-primary"><i class="fa fa-pencil"></i></a>
                    </td>
                </tr>
                <?php } }else{ ?>
                    <tr>
                        <td colspan="9">No Users Created</td>
                    </tr>
                <?php } ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
<script>
    function get_checked_uid()
    {
        var uids='';
        $('.one_cb').each(function () {
           if (this.checked) {
               //alert($(this).val()); 
               if(uids!='')
               {
                    uids=uids+','+$(this).val();
               }
               else
               {
                    uids=uids+$(this).val();
               }
              
           }
           
        });
        $('.all_uid').val(uids);
    }
    $('.all_cb').change(function () {
        if (this.checked)
        {
             $('.one_cb').prop('checked',true);
        }
        else
        {
             $('.one_cb').prop('checked',false);
        }
          
    });
    
    $('input[type=checkbox]').change(function () {
           get_checked_uid();
    });
    <?php
        if($this->session->flashdata('success'))
        {
            ?>
            toastr.success("<?=$this->session->flashdata('success')?>");
            <?php
        }
         if($this->session->flashdata('info'))
        {
            ?>
            toastr.warning("<?=$this->session->flashdata('info')?>");
            <?php
        }
    ?>
</script>