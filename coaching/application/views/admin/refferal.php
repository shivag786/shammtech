<div class="container-fluid">
    <div class="row">
        <div class="col-lg-12 col-sm-12 col-md-12" 
        style="height: 40px;background: #094e84b8;display:flex;justify-content:center;align-items:center;">
            <h5 class="text-light m-4">Refferal settings</h5>
        </div>
    </div>
</div>
<div class="container p-3 my-5 ">
    <div class="row">
        <!-- coloumn for about us form  -->
        <div class="col-lg-7">
            <div class="card">
              
              <div class="card-body shadow">
                <h6 class="card-title"></h6>
                <!-- about form start -->
                <?php
                  $coins= $this->db->query('select *from refferal')->result_array();
                  
                ?>
                <form id="postForm" class="w-100 form-group" action="<?php echo base_url(); ?>admin/change_refferal" method="post" enctype="multipart/form-data">
                    <div class="row">
                        <div class="form-group mt-3 col-md-6">
                            <h5>Reward For new User</h5>
                            <p>When New user user refferal code.</p>
                            <input type="number" name="newuser" class="form-control" placeholder="new Users coins" value="<?php echo $coins[0]['new_user'];?>">
                        </div>
                        <div class="form-group mt-3 col-md-6">
                            <h5>Reward For old User</h5>
                            <p>When New user used old users
                             refferal code.</p>
                            <input type="number" name="olduser" class="form-control" placeholder="Old Users coins" value="<?php echo $coins[0]['old_user'];?>">
                        </div>

                    </div>
                    <button class="btn btn-primary" type="submit">save Changes</button>
                </form>
                </div>
            </div>
        </div>
        
    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<script src="//cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
        function blockSpecialChar(e){
        var k;
        document.all ? k = e.keyCode : k = e.which;
        return ((k > 64 && k < 91) || (k > 96 && k < 123) || k == 8 || k == 32 || (k >= 48 && k <= 57));
    }
    
    function createSlug(val)
    {
        let slug = val.replaceAll(' ','-');
        $('#slug').val(slug);
    }
    

    $('#postForm').on('submit',function(e)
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
                console.log(parse);
                if(parse.status == 'success')
                {
                  toastr.success('Successfully Updated ');
                    location.reload();   
                }else
                {   
                  toastr.error('something went wrong');
                }
            }
        })
    })
</script>
<script>
    $('#postForm1').on('submit',function(e)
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
                if(parse.status == 'success')
                {
                  toastr.success('Add General');
                    $("#postForm1")[0].reload();
                    
                }else
                {   
                  toastr.success('updated heading');
                  $("#postForm1")[0].reload();
                }
            }
        })
    })

 function deleteClass(id)
    {
        if(confirm('Are you sure you want to delete this refferal?'))
        {
            let data = new FormData();
            data.append('id',id);
            $.ajax({
                type : "post",
                processData: false,
                contentType:false,
                url : "<?php echo base_url(); ?>admin/deleterefferal",
                data : data,
                success : function(data){
                    let parse = JSON.parse(data);
                    if(parse.res == "success")
                    {
                      Swal.fire(
                        'Success',
                        'Selected class successfully deleted',
                        'success'
                      ).then(() => {
                            window.location.reload();  
                      })
                      
                    }else{
                      Swal.fire(
                        'Error',
                        'Something Went Wrong',
                        'error'
                      );  
                    }
                },
            });
        }
    }
</script>
<script >
    CKEDITOR.replace('editor');
</script>