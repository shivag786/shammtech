<style>
    .photo-box {
    border: 1px solid #000;
    width: 155px;
    height: 122px;
    margin: 10px auto;
    display: block;
}
span.cn1 {
    position: absolute;
    top: 42%;
    left: 35%;
}
</style>
<div class="container-fluid">
    <div class="row">
        <div class="col-lg-12 col-sm-12 col-md-12" 
        style="height: 50px;background: #094e84b8;display:flex;justify-content:center;align-items:center;">
            <h5 class="text-light m-4">Teachers Management.</h5>
        </div>
    </div>
</div>
<div class="container p-3 my-5 ">
    <div class="row">
        <!-- coloumn for heading 1 form  -->
        <div class="col-lg-12 mt-1">
            <div class="card">
              
              <div class="card-body shadow">
                <h5 class="card-title">Add/Update Teacher Details</h5>
                <!-- about form start -->
                <?php
                  $getchanges= $this->db->query('select *from teachers')->result_array();
                  
                ?>
                <form id="postForm11" class="w-100" action="<?php echo current_url(); ?>" method="post" enctype="multipart/form-data">
                    <div class="form-group row">
                        
                        <div class="col-sm-12 col-md-4">
                            <label class="h4 mt-3">Name</label><br>
                            <input type="text" name="name" class="form-control"  value="" id="f_name" placeholder="Please Enter teacher name">
                            <input type="hidden" value="add" name="btn_type" id="btn_type">
                            <input type="hidden" value="0" name="sid" id="sid">
                        </div>
                        <div class="col-sm-12 col-md-4">
                            <label class="h4 mt-3">Subject</label><br>
                            <input type="text" name="subject" class="form-control"  value="" id="f_subject" placeholder="Please Enter teacher subject">
                            
                        </div>
                        <div class="col-sm-12 col-md-4">
                            <label class="h4 mt-3">Qualification</label><br>
                            <input type="text" name="qualification" class="form-control"  value="" id="f_qualification" placeholder="Please Enter Qualification">
                            
                        </div>
                        <div class="col-sm-12 col-md-8">
                            <label class="h5 mt-3">Description (Seperate by comma ',')</label><br>
                            <textarea type="text" name="des" class="form-control" value="" id="f_des" placeholder="Please Enter Description (Seperate by comma ',')"></textarea>
                        </div>   
                        <div class="col-sm-12 col-md-4">
                            <label class="photo-box h4 mt-3" for="user_img">
                                <span class="cn1"> Upload Photo </span>
                                <img src="{{$urlD}}" class="rounded mx-auto d-none cn2" alt="logo" id="profile-pic" style="width: 100%;height: 100%;">
                            </label>
                            <input type="file" name="image" id="user_img" hidden>
                        </div>   
                        
                    </div>
                    <button type="submit" class="btn btn-primary f_add" name="create_btn">Add Now</button>
                            
                </form>
                <!-- about form end -->
                <!-- <button href="#" class="btn btn-primary">Go somewhere</button> -->
              </div>
            </div>
        </div>
        <div class="col-lg-12 mt-4">
            <div class="card">
              <div class="card-body shadow">
                <div class="table-responsive">
            <table class="table table-bordered text-center" id="datatable">
                <thead>
                    <tr>
                    <th>SNO</th>
                    <th>Image</th>
                    <th>Name</th>
                    <th>Subject</th>
                     <th>Qualification</th>
                    <th>Description</th>
                    <th>Status</th>
                    <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                <?php 
                    $getteachers = $this->db->query("SELECT  *, CASE WHEN status = 1 THEN 'Active' ELSE 'Inactive'  END AS curr_status FROM teachers ")->result_array();
                    if(count($getteachers) > 0)
                    {
                        foreach($getteachers as $k=>$v)
                        {
                ?>
                <tr>
                    <td><?=++$k?></td>
                    <td>
                        <div style="width:50px">
                            <img src="<?=base_url().$v['img']?>" style="width:100%">
                          
                        </div>
                    </td>
                    <td>
                        <?= $v['name']; ?>
                    </td>
                    <td><?= $v['subject']; ?></td>
                    <td><?= $v['qualification']; ?></td>
                    <td><?php echo substr($v['des'],0,100); ?></td>
                    <td><?= $v['curr_status']; ?></td>
                    <td>
                        <button type="button"  class="btn btn-outline-primary btn-sm btn_edit" data-name="<?= $v['name']; ?>" 
                        data-subject="<?= $v['subject']; ?>" data-qualification="<?= $v['qualification']; ?>"
                         data-img="<?= $v['img']; ?>" data-des="<?= $v['des']; ?>" data-sid="<?= $v['id']; ?>">
                           <i class="fa fa-pencil"></i>
                        </button>
                    </td>
                    </tr>
                    <?php } }else{ ?>
                    <tr>
                        <td colspan="6">No Teachers .</td>
                    </tr>
                    <?php } ?>
                </tbody>
                </table>
            </div>
              </div>
            </div>
        </div>
        
        <!-- end of colounm -->
            </div>
</div>
<script src="//cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
$('.btn_edit').click(function(){
        var name=$(this).attr('data-name');       
        var subject=$(this).attr('data-subject');
        var qualification=$(this).attr('data-qualification');       
        var des=$(this).attr('data-des');
        var img=$(this).attr('data-img');

        $('#f_name').val(name);
        $('#f_subject').val(subject);
        $('#f_qualification').val(qualification);
        $('#f_des').val(des);
        
        $('.f_add').text('Update');
        $('#btn_type').val('update');
        $('#sid').val($(this).attr('data-sid')??0);
        
        profile.src=img;
        $('.cn1').addClass('d-none');
        $('.cn2').addClass('d-block');
        $('.cn2').removeClass('d-none');
        
    });
$('#postForm1').on('submit',function(e)
{
    var name=$('#f_name').val();
    var subject=$('#f_subject').val();
    var qualification=$('#f_qualification').val();
    var des=$('#f_des').val();
    if(name=='')
    {
        toastr.error("Please Enter teacher name");
        $('#f_name').focus();
        return false;
    }
    if(subject=='')
    {
        toastr.error("Please Enter teacher subject");
        $('#f_subject').focus();
        return false;
    }
    if(qualification)
    {
        toastr.error("Please Enter teacher qualification");
        $('#f_qualification').focus();
        return false;
    }
    if(des=='')
    {
        toastr.error("Please Enter teacher description");
        $('#f_qualification').focus();
        return false;
    }
})
let profile=document.getElementById('profile-pic');
let inputFile=document.getElementById('user_img');
inputFile.onchange=function()
{
    profile.src=URL.createObjectURL(inputFile.files[0]);
    $('.cn1').addClass('d-none');
    $('.cn2').addClass('d-block');
    $('.cn2').removeClass('d-none');
    //window.print();
}
</script>
<?php if ($this->session->flashdata('success')) { ?>

        <script>
            toastr.success("<?=$this->session->flashdata('success')?>");
        </script>

<?php } ?>

<?php if ($this->session->flashdata('error')) { ?>

        <script>
            toastr.error("<?=$this->session->flashdata('error')?>");
        </script>

<?php } ?>
