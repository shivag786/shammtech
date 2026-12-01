
<div class="container-fluid">
    <div class="row">
        <div class="col-lg-12 col-sm-12 col-md-12" 
        style="height: 50px;background: #094e84b8;display:flex;justify-content:center;align-items:center;">
            <h5 class="text-light m-4">Create /  Update DPT Varient Type</h5>
        </div>
    </div>
</div>
<div class="container p-3 my-5 ">
    <div class="row">
        <!-- coloumn for heading 1 form  -->
        
        <?php
        
            if(isset($_GET['edit_vtype']))
            {
                ?>
                    <div class="col-lg-6 mt-1">
                        <div class="card">
                          
                            <div class="card-body shadow">
                                <h5 class="card-title"> Update Varient Details <a  href="<?=current_url();?>" class="btn btn-success btn-sm"><i class="fa fa-plus"></i> Add New</a></h5>
                                <!-- about form start -->
                                
                                <form id="postForm1" class="w-100" action="<?php echo current_url(); ?>"  method="post" enctype="multipart/form-data">
                                    <div class="form-group row">
                                        <div class="col-sm-12 col-md-12 col-lg-12">
                                            <label class="h4 mt-3">Varient Type Name</label><br>
                                            <input type="text" name="vid" class="form-control" value="<?=$v_type_info[0]['id']?>" placeholder="Varient Type Name" hidden>
                                            <input type="text" name="name" class="form-control" value="<?=$v_type_info[0]['name']?>" placeholder="Varient Type Name">
                                        </div> 
                                        <div class="col-sm-12 col-md-4 col-lg-4">
                                            <label class="h4 mt-3">Positive Mark</label><br>
                                            <input type="text" inputmode="numeric" name="p_mark" value="<?=$v_type_info[0]['positive_mark']?>"  class="form-control numberonly " placeholder="Ex:2">
                                        </div> 
                                        <div class="col-sm-12 col-md-4 col-lg-4">
                                            <label class="h4 mt-3">Negative Mark</label><br>
                                            <input type="text" inputmode="numeric" name="n_mark" value="<?=$v_type_info[0]['negative_mark']?>"  class="form-control numberonly " placeholder="Ex:2" value="<?='s'?>">
                                        </div> 
                                        
                                    </div>
                                    <button type="submit" class="btn btn-primary btn_load" name="btn_update">Update</button>   
                                    <a href="<?php echo current_url(); ?>" class="btn btn-danger" title="Back">Back</a>
                                </form>
                            </div>
                        </div> 
                    </div>
                <?php
            }
            else
            {
                ?>
                    <div class="col-lg-6 mt-1">
                        <div class="card">
                          
                            <div class="card-body shadow">
                                <h5 class="card-title"> Create New Varient</h5>
                                <!-- about form start -->
                                
                                <form id="postForm1" class="w-100" action="<?php echo current_url(); ?>"  method="post" enctype="multipart/form-data">
                                    <div class="form-group row">
                                        <div class="col-sm-12 col-md-12 col-lg-12">
                                            <label class="h4 mt-3">Varient Type Name</label><br>
                                            <input type="text" name="name" class="form-control" placeholder="Varient Type Name">
                                        </div>      
                                        <div class="col-sm-12 col-md-4 col-lg-4">
                                            <label class="h4 mt-3">Positive Mark</label><br>
                                            <input type="text" inputmode="numeric" name="p_mark" value=""  class="form-control numberonly " placeholder="Ex:2">
                                        </div> 
                                        <div class="col-sm-12 col-md-4 col-lg-4">
                                            <label class="h4 mt-3">Negative Mark</label><br>
                                            <input type="text" inputmode="numeric" name="n_mark" value=""  class="form-control numberonly " placeholder="Ex:2" value="<?='s'?>">
                                        </div> 
                                    </div>
                                    <button type="submit" class="btn btn-primary btn_load" name="btn_add">Save</button>   
                                </form>
                            </div>
                        </div>
                    </div>
                <?php
            }
        ?>
        <!-- hello -->
        <div class="col-lg-6 mt-1">
            <div class="card">  
                <div class="card-body shadow">
                    <div class="table-responsive">
                        <table class="table table-bordered text-center" id="datatable">
                            <thead>
                                <tr>
                                <th>S.No.</th>    
                                <th>Varient Type Name</th>
                                <th>Positive Mark</th>
                                <th>Negative Mark</th>
                                <th style="width:60px">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php 
                                    $get_v_type = $this->db->query('select * from dtp_varient_type')->result_array();
                                    if(count($get_v_type) > 0)
                                    {
                                        foreach($get_v_type as $k=>$v)
                                        {
                                            ?>
                                                <tr>
                                                   <!-- edit button -->
                                                    <td><?= ++$k; ?></td>
                                                    <td><?= $v['name']; ?></td>
                                                    <td><?= $v['positive_mark']; ?></td>
                                                    <td><?= $v['negative_mark']; ?></td>
                                                    <td>
                                                        <a  href="<?=current_url();?>?edit_vtype=<?=$v['id']; ?>" class="btn btn-success btn-sm mr-2"><i class="fa fa-pencil"></i></a>
                                                         <a  href="<?=current_url();?>?delid=<?=$v['id']; ?>" class="btn btn-danger btn-sm"><i class="fa fa-trash"></i></a>
                                                    </td>
                                                    
                                                </tr>
                                            <?php
                                        } 
                                    }
                                    else
                                    { 
                                        ?>
                                        <tr>
                                            <td colspan="4">No Varient Type  Found</td>
                                        </tr>
                                        <?php
                                    } 
                                ?>
                            </tbody>
                        </table>
                    </div>
                </div>
                
                </div>
            </div>
            
        </div>
        
    </div>
</div>
<script src="//cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<?php
        if($this->session->flashdata('success'))
        {
            ?>
            <script>
            toastr.success("<?=$this->session->flashdata('success')?>");
            </script>
            <?php
        }
        if($this->session->flashdata('info'))
        {
            ?>
            <script>
            toastr.warning("<?=$this->session->flashdata('info')?>");
            </script>
            <?php
        }
    ?>

