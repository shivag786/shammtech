<section class="work-category pad-tb">
    <div class="container-fluid">
      <div class="row">
        <div class="col-xl-4">
           <div class="shadow-lg p-3 mb-5 bg-white rounded ">

                <div class="h6  mt-4 d-flex center">Add Exams Categories
                </div>
                <form class=" pt-3 mt-1 rounded  main" action="<?php echo base_url(); ?>admin/add_category" method="POST" enctype="multipart/form-data" >

                    <label class="h6">Category Name</label>
                        <br>
                      <div class="feildsets">
                         <input type="text" placeholder="Category name"  class="form-control" name="txt_category_name" required>
                      </div>
                        <br>
                     <label class="h6">Category Slug</label><br>
                    <input type="text" class="form-control mb-2" placeholder="Slugs" name="txt_category_slug" required>
                        <br>
                   <div class="row">
                       <div class="col-mg-6">
                          <button type="submit" class="lnk btn-main bg-btn ml-3">
                             Save Category
                             <span class="circle"></span>
                          </button> 
                       </div>
                   </div> 
                </form>
            </div>
         </div>
         <!-- categories form end  -->
         <!-- col sub categories start -->       
          <div class="col-xl-7">
             <div class="p-3 mb-5 bg-white rounded">
            <table class="table table-bordered text-center" id="datatable">
                <thead>
                    <tr>
                        <th class="">Category</th>
                        <th class="">Category Slug</th>
                        <th class=" ">function </th>
                    </tr>
                </thead>
                <tbody>
                <?php
                    $getExams = $this->db->query('SELECT * FROM Category')->result_array();
                    if(count($getExams) > 0)
                    {
                        foreach($getExams as $key=>$selExamRow)
                        {
                ?>
                <tr>
                    <td><?php echo $selExamRow['category_name']; ?></td>
                    
                    <td>
                        <?php echo $selExamRow['slug']; ?>
                    </td>
                    <td class="text-center">
                        <button type="button" onclick="delete_category(<?php echo $selExamRow['id']; ?>)" id="deleteExam" data-id='<?php echo $selExamRow['id']; ?>'  class="btn btn-danger btn-sm">Delete</button>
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
        <table>
         </div>
    </div>
    </div>
   
</div>
    <!-- container div end -->
</section>
<!-- function for delete table -->
<script src="//cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    function delete_category(id)
    {
        if(confirm('Are you sure you want to delete the class?'))
        {
            let data = new FormData();
            data.append('id',id);
            $.ajax({
                type : "post",
                processData: false,
                contentType:false,
                url : "<?php echo base_url(); ?>admin/deletecategory",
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