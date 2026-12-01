<div class="container-fluid">
    <div class="row">
        <div class="col-lg-12 col-sm-12 col-md-12" 
        style="height: 50px;background: #094e84b8;display:flex;justify-content:center;align-items:center;">
            <h5 class="text-light m-4">Faqs Management.</h5>
        </div>
    </div>
</div>
<div class="container p-3 my-5 ">
    <div class="row">
        <!-- coloumn for heading 1 form  -->
        <div class="col-lg-12 mt-1">
            <div class="card">
              
              <div class="card-body shadow">
                <h5 class="card-title">Site Settings</h5>
                <!-- about form start -->
                <?php
                  $getchanges= $this->db->query('select *from faq_home')->result_array();
                  
                ?>
                <form id="postForm1" class="w-100" action="<?php echo current_url(); ?>" method="post" enctype="multipart/form-data">
                    <div class="form-group row">
                        
                        <div class="col-sm-12 col-md-12 col-lg-12">
                            <label class="h4 mt-3">Question</label><br>
                            <input type="text" name="question" class="form-control"  value="" id="f_question">
                            <input type="hidden" value="add" name="btn_type" id="btn_type">
                            <input type="hidden" value="0" name="sid" id="sid">
                        </div>
                        <div class="col-sm-12 col-md-12 col-lg-12">
                            <label class="h5 mt-3">Answer</label><br>
                            <textarea type="text" name="answer" class="form-control" value="" id="f_answer"></textarea>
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
                    <th>Question</th>
                    <th>Answer</th>
                    <th>Status</th>
                    <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                <?php 
                    $getfaqs = $this->db->query("SELECT  *, CASE WHEN status = 1 THEN 'Active' ELSE 'Inactive'  END AS curr_status FROM faq_home ")->result_array();
                    if(count($getfaqs) > 0)
                    {
                        foreach($getfaqs as $k=>$v)
                        {
                ?>
                <tr>
                    <td><?=++$k?></td>
                    <td><?= $v['question']; ?></td>
                    <td><?php echo substr($v['answer'],0,100); ?></td>
                    <td><?= $v['curr_status']; ?></td>
                    <td>
                        <button type="button"  class="btn btn-outline-primary btn-sm btn_edit" data-question="<?= $v['question']; ?>" 
                        data-answer="<?= $v['answer']; ?>" data-sid="<?= $v['id']; ?>">
                           <i class="fa fa-pencil"></i>
                        </button>
                    </td>
                    </tr>
                    <?php } }else{ ?>
                    <tr>
                        <td colspan="6">No Faqs .</td>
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
        var ques=$(this).attr('data-question');       
        var answer=$(this).attr('data-answer');
        
        $('#f_question').val(ques);
        $('#f_answer').val(answer);
        
        $('.f_add').text('Update');
        $('#btn_type').val('update');
        $('#sid').val($(this).attr('data-sid')??0);
        
        
    });
$('#postForm11').on('submit',function(e)
{
    e.preventDefault();
    let data = new FormData(this);
    $.ajax({
        url:$(this).attr('action'),
        data:data,
        processData:false,
        cache:false,
        contentType:false,
        type:$(this).attr('method'),
        success:function(res)
        {
            let parse = JSON.parse(res);
            //console.log(parse);
            if(parse.status == 'success')
            {
              toastr.success(parse.msg);
              setTimeout(function()
                    {
                        location.href="<?php echo base_url();?>admin/seo";
                    },2000);         
            
              
            }else{   
              toastr.error(parse.message);
              
            }
        }
    })
})
</script>
<?php if ($this->session->flashdata('success')) { ?>

        <script>
            toastr.success("<?=$this->session->flashdata('success')?>");
        </script>

<?php } ?>

<?php if ($this->session->flashdata('error')) { ?>

        <script>
            toastr.success("<?=$this->session->flashdata('error')?>");
        </script>

<?php } ?>
