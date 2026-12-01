<div class="container-fluid">
    <div class="row">
        <div class="col-lg-12 col-sm-12 col-md-12" 
        style="height: 50px;background: #094e84b8;display:flex;justify-content:center;align-items:center;">
            <h5 class="text-light m-4"><?php echo $blog[0]['name']??'N/a';?></h5>
        </div>
    </div>
</div>
<div class="container p-3 my-5 ">
    <div class="row">
        <!-- coloumn for heading 1 form  -->
        <div class="col-lg-12 mt-1">
            <div class="card">      
            <div class="card-body shadow">
                <div class="row">
                    <div class="col-lg-8  p-1 ">
                        <h3>Introduction <?php echo $blog[0]['name']??'N/a'?></h3>
                        <br>
                        <p><?php echo $blog[0]['paragraph']??'Na'?></p>
                    </div>
                    <div class="col-lg-4">
                        <div> 
                        <img src="<?php echo $blog[0]['image']??'na.png';?>" width="100%" class="p-1">
                        </div>
                        <div class="common-heading text-l bg-gray  rounded">
                        <span>Advertisment</span>
                        </div>
                    </div>
                </div>
            </div>
            </div>
        </div>
        <!-- end of colounm -->
        
     </div>
            </div>
        </div>
    </div>
    <!-- end of first row  -->

    <!-- start of secound row -->
    </div>
</div>
<script src="//cdn.jsdelivr.net/npm/sweetalert2@11"></script>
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
            console.log(parse);
            if(parse.status == 'success')
            {
              toastr.success('Blog Add successfully');
               setTimeout(function()
                    {
                        location.href="<?php echo base_url();?>admin/blog";
                    },3000);          
            }else{   
              toastr.error(parse.message);
               // setTimeout(location.reload(),10000);
            }
        }
    })
})
</script>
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
    
    function deleteClass(id)
    {
        if(confirm('Are you sure you want to delete ?'))
        {
            let data = new FormData();
            data.append('id',id);
            $.ajax({
                type : "post",
                processData: false,
                contentType:false,
                url : "<?php echo base_url(); ?>admin/deletefrenchise",
                data : data,
                success : function(data){
                    let parse = JSON.parse(data);
                    if(parse.res == "success")
                    {
                      Swal.fire(
                        'Success',
                        'Selected Course successfully deleted',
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
<script src="//cdn.jsdelivr.net/npm/sweetalert2@11"></script>