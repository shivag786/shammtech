<section class="work-category">
    <div class="container-fluid">
        <div class="row">
             <div class="col-lg-12 col-sm-12 col-md-12 mb-5 p-1" style="    height: 40px;
                background: #094e84b8;display:flex;justify-content:center;align-items:center;">
            <h4 class="text-light">Add Test Series</h4>
        </div>
        </div>
      <div class="row ">
          <div class="col-xl-3">
                <div class="shadow p-3 mb-5 bg-white rounded ">
                    <form action="<?php echo base_url(); ?>admin/add_test_series" method="POST" enctype="multipart/form-data">
                        <label class="h6  mt-4 center">Add Test Series</label>
                        <div class="form-group row">
                            <div class="col-sm-12 col-md-12 col-lg-12">
                                <label class="h6 mt-3">Category</label><br>
                                <select  class="container form-control" name="category" onchange="getSubCategory(this.value)" required>
                                    <option value="">Select Categories</option>
                                    <?php
                                     $categries_name= $this->db->query('select * from category')->result_array();
                                    foreach ($categries_name as $key => $cn) { ?>
                                    <option value="<?php echo $cn['id']?>"><?php echo $cn['category_name']?></option>   
                                   <?php }
                                     ?>
                                </select>
                            </div>
                            <div class="col-sm-12 col-md-12 col-lg-12">
                                <label class="h6 mt-3">Select Sub Category</label><br>
                                <select  class="container form-control" name="subcategory" id="subcategory" required>
                                </select>
                            </div>
                            <div class="col-sm-12 col-md-12 col-lg-12">
                                <label class="h6 mt-3">Enter Test Series Name</label><br>
                                <input type="text" class="form-control" name="name" placeholder="Enter Test Series Name" required>
                            </div>
                            <div class="col-sm-12 col-md-12 col-lg-12">
                                <label class="h6 mt-3">Enter Slug</label><br>
                                <input type="text" class="form-control" name="slug" placeholder="Enter Slug" required>
                            </div>
                            <div class="col-sm-12 col-md-12 col-lg-12">
                                <label class="h6 mt-3">Enter Image</label><br>
                                <input type="file" class="form-control" name="image" required>
                            </div>
                            <div class="col-sm-12 col-md-12 col-lg-12">
                                <label class="h6 mt-3">Enter Description</label><br>
                                <textarea class="form-control" id="editor" name="description"></textarea>
                            </div>
                        </div>
                        <div class="row mb-4 mt-4">
                            <div class="col-mg-6">
                                <button type="submit" class="btn-main bg-btn ml-3">
                                     Save Test Series
                                     <span class="circle"></span>
                                </button> 
                            </div>
                            <!--<div class="col-mg-6">-->
                            <!--    <button type="reset" class="btn-main btn-primary ml-3">-->
                            <!--        Clear-->
                            <!--        <span class="circle"></span>-->
                            <!--    </button>-->
                            <!--</div>-->
                        </div>
                    </form>
                </div>
            </div>
            <!-- table start -->
             <div class="col-xl-9">
                <div class="p-3 mb-5 bg-white rounded" style="box-shadow:0px 7px 7px 0px ;">
                    <table class="table table-bordered text-center" id="datatable" >
                        <thead>
                            <tr>
                                <th class="">Category</th>
                                <th class="">Sub Category</th>
                                <th class="">name</th>
                                <th class=" ">slug</th>
                                <th class=" ">image</th>
                                <th class=" ">Description</th>
                                <th> function</th>
                                <th>Hide / Show</th>
                            </tr>
                        </thead>
                        <!-- data filled -->
                        <tbody> 
                        <?php
                            $getExams = $this->db->query('SELECT * FROM test_series')->result_array();
                            if(count($getExams) > 0)
                            {
                                foreach($getExams as $key=>$selExamRow)
                                    {
                                        $getc= $this->db->query('select * from category where id='.$selExamRow['category'])->result_array();
                                        $getsub= $this->db->query('select * from sub_category where id='.$selExamRow['subcategory'])->result_array();
                        ?>
                        <tr>
                        
                            <td><?php echo $getc[0]['category_name']; ?></td>
                            <td><?php echo $getsub[0]['sub_category_name']; ?></td>
                            <td><?php echo $selExamRow['name']; ?></td>
                            <td><?php echo $selExamRow['slug']; ?></td>
                            <td>
                                <img style="height:3rem;" 
                                src="<?php echo base_url()?><?php echo $selExamRow['image']; ?>">
                            </td>
                            <td><?php echo $selExamRow['description']; ?></td>
                            <td class="text-center">
                                <button type="button"  onclick="del_test_series(<?php echo $selExamRow['Id']; ?>)" data-id='<?php echo $selExamRow['Id']; ?>'  class="btn btn-danger btn-sm">
                                    Delete
                                </button>
                            </td>
                            <td>                       
                            <?php 
                                if($selExamRow['status']==1)
                                {
                            ?>
                            <button  type="button" onclick="test_series(<?php echo $selExamRow['Id']; ?>)" class="btn btn-warning btn-sm">Hide Class</button>
                            <?php }else{?>
                            <button  type="button" onclick="showseries(<?php echo $selExamRow['Id']; ?>)" class="btn btn-success btn-sm">show Class</button>
                            <?php } ?>
                            </td>
                        </tr>
                        <?php } }else{ ?>
                        <tr>
                            <td colspan="9">No Exams Created</td>
                        </tr>
                        <?php } ?>
                        </tbody>
                    </table>
                </div>
            <!-- table end -->
        </div>
    </div>
</section>
<script src="https://cdn.ckeditor.com/ckeditor5/35.1.0/classic/ckeditor.js"></script>
<script>
    ClassicEditor
            .create( document.querySelector( '#editor' ) )
            .then( editor => {
                    console.log( editor );
            } )
            .catch( error => {
                    console.error( error );
            } );
</script>
<script>
    function getSubCategory(val)
    {
        $('#subcategory').empty();
        if(val != '')
        {
            $.ajax({
                url:'<?php echo base_url(); ?>Admin/getSubCategories',
                data:{id:val},
                type:'post',
                success:function(res)
                {
                    let parse = JSON.parse(res);
                    if(parse.length > 0)
                    {
                        for(let i=0;i<parse.length;i++)
                        {
                            $('#subcategory').append('<option value="'+parse[i].id+'">'+parse[i].sub_category_name+'</option>');
                        }
                    }else
                    {
                        $('#subcategory').append('<option value="">No Sub Category Found</option>');
                    }
                }
            })
        }else
        {
            $('#subcategory').append('<option value="">Please Select Category</option>');
        }
    }
</script>
<script src="//cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    function del_test_series(id)
    {
        if(confirm('Are you sure you want to delete this test series ?'))
        {
            let data = new FormData();
            data.append('id',id);
            $.ajax({
                type : "post",
                processData: false,
                contentType:false,
                url : "<?php echo base_url(); ?>admin/delseries",
                data : data,
                success : function(data){
                    let parse = JSON.parse(data);
                    if(parse.res == "success")
                    {
                      Swal.fire(
                        'Success',
                        'Selected books successfully deleted',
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
<!-- function for hide -->
<script>
   function test_series(id)
   {
    if(confirm('are you sure you want to hide test series?'))
    {
         let data = new FormData();
            data.append('id',id);
        $.ajax({
            type : "post",
            processData: false,
            contentType:false,
            url : "<?php echo base_url(); ?>admin/hideseries",
            data : data,
            success : function(data){
            let parse = JSON.parse(data);
            if(parse.res == "success")
                {
                    Swal.fire(
                        'Success',
                        'successfully Status has been changed.',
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
        }
    });
   }
}
// fuinction for showClass
function showseries(id)
   {
    if(confirm('are you sure you want to unhide test series?'))
    {
         let data = new FormData();
            data.append('id',id);
        $.ajax({
            type : "post",
            processData: false,
            contentType:false,
            url : "<?php echo base_url(); ?>admin/showseries",
            data : data,
            success : function(data){
            let parse = JSON.parse(data);
            if(parse.res == "success")
                {
                    Swal.fire(
                        'Success',
                        'successfully Status has been changed.',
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
        }
    });
   }
}
</script>