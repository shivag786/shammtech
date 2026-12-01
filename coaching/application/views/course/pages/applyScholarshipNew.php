<style>
    .color-btn{
        position: relative;
        color: #fff ! IMPORTANT;
        font-size: 16px;
        line-height: 26px;
        font-weight: 600;
        padding: 12px 35px;
        border-radius: 3px;
        background-color: #403ab4;
        box-shadow:0 11px 21.25px 3.75px rgba(194,191,255,.65)
    }
    
    .activeScholarship{
        border:5px solid #28a745!important;
    }
    
    .inactiveScholarship{
        border:5px solid red!important;
    }
    
    .p1
    {
        color:black;
        font-size: 17px;
    font-weight: 700;
    }
    .img1 
    {
        position: relative;
        top: 45%;
        left: 12%;
        font-size: 45px;
    }
    .p 
    {
        color:black !important;
        
    }
    .d-none
    {
        display:none !important;
    }
</style>
<div class="wrapper">
    <div class="sa4d25" style="min-height: 472px;">
        <div class="container-fluid">
            
            <div class="row p-3 card mb-0 rounded">          
                <div class="col-sm-12 col-lg-12 card-header bg-white">
                    <div class="row">
                        <div class="col-lg-9">
                            <h2 class="text-danger card-title text-center">Fill the details to apply for <?= $scholarshipDetails[0]['name']; ?></h2>  
                        </div>
                    </div>
                </div>
                <div claa="col-sm-12 card-body bg-white">
                    <div class="row">
                        <div class="col-sm-12">
                            <form id="postForm" class="w-100" action="<?php echo base_url(); ?>home/postScholarship" method="post" enctype="multipart/form-data">
                                <h4 class="mt-3">Details of your Past Result</h4>
                                <input type="hidden" name="scholar_id" value="<?= $scholarshipDetails[0]['scholar_id']; ?>">
                                <div class="row ">
                                    <div class="form-group col-sm-4 mt-2">
                                        <select class="form-control" required name="tenthType" onchange="getAccordingly(10,this.value)">
                                            <option value="">Select 10th Exam Type</option>
                                            <option value="Appear">Appear</option>
                                            <option value="Passout">Passout</option>
                                        </select>
                                    </div>
                                    <div class="d-none col-sm-4" id="tenthDiv">
                                        <div class="form-group col-sm-12 mt-2">
                                          <input type="number" name="tenth" class="form-control" placeholder="Enter Your 10th Percentage " data-error="Please fill Out">
                                          <div class="help-block with-errors"></div>
                                        </div>
                                    </div>
                                </div>
                                <div class="row ">
                                    <div class="form-group col-sm-4 mt-2">
                                        <select class="form-control" name="twelthType" onchange="getAccordingly(12,this.value)">
                                            <option value="">Select 12th Exam Type</option>
                                            <option value="Appear">Appear</option>
                                            <option value="Passout">Passout</option>
                                        </select>
                                    </div>
                                    <div class="d-none col-sm-4" id="twelthDiv">
                                        <div class="form-group col-sm-12 mt-2">
                                          <input type="number" name="twelfth" class="form-control" placeholder="Enter Your 12th Percentage" data-error="Please fill Out">
                                          <div class="help-block with-errors"></div>
                                        </div>
                                    </div>
                                </div>
                                <div class="form-group col-sm-4 mt-2 d-none">
                                    <input type="Number" name="neet" class="form-control" placeholder="Enter Your NEET Percentage"  value="0">
                                    <div class="help-block with-errors"></div>
                                </div>
                                <div class="row">
                                  <div class="col-sm-3">
                                    <button type="submit"  class="btn btn-primary color-btn">
                                      Submit <span class="circle"></span>
                                    </button>
                                    <div id="msgSubmit" class="h3 text-center hidden"></div>
                                    <div class="clearfix"></div>
                                  </div>
                                </div>
                              </div>
                                
                              </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>

    </div>  
                
            
</div>
<script src="//cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    $('#postForm').on('submit',function(e)
    {
        e.preventDefault();
        let data = $(this).serialize();
        $.ajax({
            url:$(this).attr('action'),
            data:data,
            type:$(this).attr('method'),
            success:function(res)
            {
                let parse = JSON.parse(res);
                if(parse.status == 'success')
                {
                      Swal.fire(
                        'Congratulation',
                        'Scholarship Details Successfully submitted',
                        'success'
                      ).then(() => {
                            window.location.href = "<?php echo base_url()?>apply/scholarship-test-apply-list";  
                      })
                      
                    }else{
                      Swal.fire(
                        'Error',
                        'Something Went Wrong',
                        'error'
                      );  
                    }
            }
        })
    })
    
    function getAccordingly(std,val)
    {
        if(std == 10)
        {
            if(val == 'Passout')
            {
                $('#tenthDiv').removeClass('d-none');
                $('#tenthDiv input').attr('required',true);
            }else{
                $('#tenthDiv').addClass('d-none');
                $('#tenthDiv input').attr('required',false);
            }
        }else{
            if(val == 'Passout')
            {
                $('#twelthDiv').removeClass('d-none');
                $('#twelthDiv input').attr('required',true);
            }else{
                $('#twelthDiv').addClass('d-none');
                $('#twelthDiv input').attr('required',false);
            }
        }
    }
    
    function apply()
    {
        location.href="<?= base_url(); ?>apply-scholarship?step=2&Id="+$('#selectedId').val();
    }
</script>