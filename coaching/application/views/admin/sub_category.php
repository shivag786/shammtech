<section class="work-category pad-tb">
    <div class="container-fluid">
        <div class="row d-flex align-items-center justify-content-center mb-3"
        style="font-weight: bolder; letter-spacing: 1px;">
            <h3>ADD Sub Category</h3>
        </div>
        <div class="row ">
            <div class="col-xl-4 ">
                <div class="shadow p-3 mb-5 bg-white rounded" style="box-shadow:0px 7px 7px 0px ;">
                    <form action="<?php echo base_url(); ?>admin/add_sub_categ" method="POST" enctype="multipart/form-data">
                        <label class="h6  mt-4 d-flex center">Add Exams Sub Categries</label>
                        <div class="form-group">
                            <label class="h6 mt-3">Categroy</label><br>
                            <select  class="container form-control" name="sub_category_slug">
                                <option value="">categries</option>
                                <?php
                                 $categries_name= $this->db->query('select * from category')->result_array();
                                foreach ($categries_name as $key => $cn) { ?>
                                <option value="<?php echo $cn['id']?>"><?php echo $cn['category_name']?></option>   
                               <?php }
                                 ?>
                                
                            </select>
                            <br>
                            <label class="h6 ">Add Sub category Name</label><br>
                            <input type="text" placeholder="sub categories" class="form-control" name="txt_sub_cate_name">
                            <label class="h6 mt-4">sub Categroy slug</label><br>
                            <input type="text" placeholder="sub categories slug" class="form-control" name="txt_sub_slug">
                            <div class="col-sm-12 col-md-12 col-lg-12 px-0">
                                <label class="h6 mt-3">Enter Image</label><br>
                                <input type="file" class="form-control" name="image" required>
                            </div>
                        </div>
                        <div class="row mb-4 mt-4">
                            <div class="col-mg-6">
                                <button type="submit" class="lnk btn-main bg-btn ml-3">
                                     Save Sub-Category
                                     <span class="circle"></span>
                                </button> 
                            </div>
    
                        </div>
                    </form>
                </div>
            </div>
            <!-- COLUMN end -->
            <!-- start table  -->
            <div class="col-xl-8">
                <div class="p-3 mb-5 bg-white rounded" style="box-shadow:0px 7px 7px 0px ;">
                    <table class="table table-bordered text-center" id="datatable" >
                        <thead>
                            <tr>
                                <th class="">Category</th>
                                <th class="">Sub Category</th>
                                <th class="">Sub Category Slug</th>
                                <th class=" ">Image</th>
                                 <th class=" ">Function</th>
                            </tr>
                        </thead>
                        <!-- data filled -->
                        <tbody>
                        <?php
                            $getExams = $this->db->query('SELECT * FROM sub_category')->result_array();
                            if(count($getExams) > 0)
                            {
                                foreach($getExams as $key=>$selExamRow)
                                    { 
                                        $getc= $this->db->query('select * from category where id='.$selExamRow['category_name'])->result_array();
                        ?>
                        <tr>
                            <td><?php echo $getc[0]['category_name']; ?></td>
                            <td><?php echo $selExamRow['sub_category_name']; ?></td>
                            <td><?php echo $selExamRow['sub_category_slug']; ?></td>
                            <td>
                                <img src="<?php echo base_url()?><?php echo $selExamRow['image']; ?>" style="width: 8rem;"> 
                            </td>
                            <td class="text-center">
                                <button type="button"  onclick="delete_sub_category(<?php echo $selExamRow['id']; ?>)" data-id='<?php echo $selExamRow['id']; ?>'  class="btn btn-danger btn-sm">
                                    Delete
                                </button>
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
        <!-- end table close -->
            </div>
        </div>
    </div>
        </div>
    </div>
</section>
<!-- function for delelte data from table -->
<script src="//cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    function delete_sub_category(id)
    {
        if(confirm('Are you sure you want to delete the class?'))
        {
            let data = new FormData();
            data.append('id',id);
            $.ajax({
                type : "post",
                processData: false,
                contentType:false,
                url : "<?php echo base_url(); ?>admin/delete_sub_category",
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