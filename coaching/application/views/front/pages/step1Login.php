<style>
    /* Chrome, Safari, Edge, Opera */
input::-webkit-outer-spin-button,
input::-webkit-inner-spin-button {
  -webkit-appearance: none;
  margin: 0;
}

/* Firefox */
input[type=number] {
  -moz-appearance: textfield;
</style>
<div class="container-fluid sign_in_up_bg pb-5">
   
    
    <div class="row mt-1" style="display:flex;justify-content:center;align-items:center;" >
        <!-- style="height:700px;display:flex;justify-content:center;align-items:center;" -->
        <!-- <div class="col-lg-12 col-sm-12 col-md-12 mt-5" style="height:60px; "></div> -->
        <div class="col-lg-6 col-sm-12 col-md-6 mt-5" style="">
            <?php 
                if(isset($_SESSION['status']) && $_SESSION['status'] == 'error')
                {
            ?>
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <strong><?php echo $_SESSION['message']; ?></strong>
                <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            
            <?php }else if(isset($_SESSION['status']) && $_SESSION['status'] == 'success'){ ?>
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <strong><?php echo $_SESSION['message']; ?></strong>
                    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
            <?php } ?>

            <form action="<?php echo base_url(); ?>home/newPostRegister" method="post" style="box-shadow:0px 28px 58px grey;padding:2rem;background-color: white;" enctype="multipart/form-data" class="">
                <div class="MT-3 mb-3" style="text-align: center;"><h2>Fill Out Remaining Details to proceed</h2></div>
                <div class="row">  
                    <div class="form-group col-md-6">
                        <label>Name</label>
                        <input type="text" class="form-control" name="name" required>
                    </div>
                    <div class="form-group col-md-6">
                        <?php $getheading=$this->db->query('select * from dashboard')->result_array(); ?>
                        <label><?php echo $getheading[0]['heading1'] ?></label>
                        <select class="form-control" required name="class"> 
                            <?php 
                                $getClasses = $this->db->query('select * from class')->result_array();
                                if(count($getClasses) > 0)
                                {
                            ?>
                            <option value="">Select <?php echo $getheading[0]['heading1'] ?></option>
                            <?php 
                                foreach($getClasses as $k=>$v)
                                {
                            ?>
                            <option value="<?php echo $v['Id']; ?>"><?php echo $v['className']; ?></option>
                            <?php } ?>
                            <?php }else{ ?>
                            <option value="">No Classes Available</option>
                            <?php } ?>
                        </select>
                    </div>
                    <div class="form-group col-md-6">
                        <label>Gender</label>
                        <select class="form-control" name="gender" required>
                            <option value="">Select Gender</option>
                            <option value="male">Male</option>
                            <option value="female">Female</option>
                        </select>
                    </div>
                    <div class="form-group col-md-6">
                        <label>Image</label>
                        <input type="file" class="form-control" name="image"  accept="image/*">
                    </div>
                </div>
                <div class="form-group ">
                    <button class="btn btn-primary btn_load">Save</button>
                </div>
            </form>
        </div>
    </div>
</div>