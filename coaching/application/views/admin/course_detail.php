<?php $headings= $this->db->query('select *from dashboard')->result_array(); ?>
<div class="container-fluid">
    <div class="row">
        <div class="col-lg-12 col-sm-12 col-md-12" style="height: 40px; background: #094e84b8;display:flex;justify-content:center;align-items:center;">
            <sapn class="text-light">Course Detail</span>
        </div>
    </div>
</div>
<div class="container p-5" >
    <script type="text/javascript">
        var serial= 0;
        var table = null;
        $(document).ready( function () {
            table = $('#datatable1').DataTable();
        } );
        function btnAddRow(){
            serial++;
            let html = '<tr><td class=""><label>'+serial+'</label></td><td class=""><input type="text" name="subject'+serial+'" class="form-control" placeholder="Input subject"></td><td style="width:15%;"><input type="number" name="subjectSet'+serial+'" class="form-control" placeholder="Input set"></td><td><button class="btn btn-danger" onclick="btnDelete(this)">X</button></td></tr>';
            table.row.add($(html)).draw();
            $('#subjectcount').val(serial);
        }

        function btnDelete(ele){
                table
                .row( $(ele).parents('tr') )
                .remove()
                .draw();
                serial--;
                $('#subjectcount').val(serial);
                
        }
    </script>
    <div class="row">
        <form class="w-100" action="<?php echo base_url(); ?>admin/postsetexam" method="post" enctype="multipart/form-data">
            <div class="row">
                <div class="card col-md-12 col-sm-12">
                    <div class="card-body">
                        <div class="form-group row">
                            <div class="col-sm-12 col-md-4 col-lg-4">
                                <label class="h5 mt-3"><?php echo $headings[0]['heading1']?></label><br>
                                <select  class="container form-control" name="category" id="category"  autofocus required onchange="getsubjectname(this.value)">
                                    <option value="">Select <?php echo $headings[0]['heading1']?></option>
                                    <?php
                                     $class_name= $this->db->query('select * from class')->result_array();
                                    foreach ($class_name as $key => $cn) { ?>
                                    <option value="<?php echo $cn['Id']?>"><?php echo $cn['className']?></option>   
                                   <?php }
                                     ?>
                                </select>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </form>
        <form id="postForm1" class="w-100 mt-4 d-none" action="<?php echo base_url(); ?>admin/courseDetailUpdate" method="post" enctype="multipart/form-data">
            <input type="hidden" name="step" value="1">
            <div class="row">
                <div class="card col-md-12 col-sm-12">
                    <div class="card-body">
                        <div class="form-group row align-items-center">
                            <div class="col-sm-12 col-md-9 col-lg-9">
                                <label class="h5 mt-3">Enter Course Description</label><br>
                                <textarea class="form-control ckeditor" name="courseDescription" id="courseDescription"></textarea>
                            </div>
                            <div class="col-sm-12 col-md-3 col-lg-3">
                                <label class="h5 mt-3">Course Description Status</label><br>
                                <select class="form-control" name="courseDescriptionStatus" id="courseDescriptionStatus">
                                    <option value="">Select Preference</option>
                                    <option value="1">Show</option>
                                    <option value="0">Hide</option>
                                </select>
                            </div>
                        </div>
                        <div class="form-group mb-0 row justify-content-center">
                            <div class="col-sm-12 col-md-auto col-lg-auto">
                                <button type="submit" class="btn btn-primary disabled-on-loading" id="step1Btn"> Update</button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </form>
        <form id="postForm2" class="w-100 mt-4 d-none" action="<?php echo base_url(); ?>admin/courseDetailUpdate" method="post" enctype="multipart/form-data">
            <div class="row">
                <div class="card col-md-12 col-sm-12">
                    <div class="card-body">
                        <h6 class="card-title mb-0"><b>Admission Process</b></h6>
                        <hr class="mb-0">
                        <div class="form-group row align-items-center">
                            <div class="col-sm-12 col-md-9 col-lg-9">
                                <label class="h5 mt-3">Enter Eligibility Description</label><br>
                                <textarea class="form-control ckeditor" name="eligibility" id="eligibility"></textarea>
                            </div>
                            <div class="col-sm-12 col-md-3 col-lg-3">
                                <label class="h5 mt-3">Eligibility Status</label><br>
                                <select class="form-control" name="eligibilityStatus" id="eligibilityStatus">
                                    <option value="">Select Preference</option>
                                    <option value="1">Show</option>
                                    <option value="0" selected>Hide</option>
                                </select>
                            </div>
                        </div>
                        <div class="form-group mb-0 row justify-content-center">
                            <div class="col-sm-12 col-md-auto col-lg-auto">
                                <button type="submit" class="btn btn-primary disabled-on-loading" id="step2Btn"> Update</button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </form>
        <form id="postForm3" class="w-100 mt-4 d-none" action="<?php echo base_url(); ?>admin/courseDetailUpdate" method="post" enctype="multipart/form-data">
            <div class="row">
                <div class="card col-md-12 col-sm-12">
                    <div class="card-body">
                        <div class="form-group row align-items-start">
                            <div class="col-sm-12 col-md-12 col-lg-12">
                                <label class="h5 mt-3">Enter Syllabus Description</label><br>
                                <textarea class="form-control ckeditor" id="syllabusDescription"></textarea>
                            </div>
                            <div class="col-sm-12 col-md-3 col-lg-3 text-center">
                                <label class="h5 mt-3">Select Syllabus File</label><br>
                                <input type="file" name="syllabusFile" class="form-control" accept="application/pdf">
                                <a id="syllabusFilePrev" download class="btn btn-primary mt-3 d-none"><i class="fa fa-download"></i> Preview File</a>
                            </div>
                            <div class="col-sm-12 col-md-3 col-lg-3">
                                <label class="h5 mt-3">Syllabus Status</label><br>
                                <select class="form-control" name="syllabusStatus" id="syllabusStatus">
                                    <option value="">Select Preference</option>
                                    <option value="1">Show</option>
                                    <option value="0" selected>Hide</option>
                                </select>
                            </div>
                        </div>
                        <div class="form-group mb-0 row justify-content-center">
                            <div class="col-sm-12 col-md-auto col-lg-auto">
                                <button type="submit" class="btn btn-primary disabled-on-loading" id="step3Btn"> Update</button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </form>
    </div>
</div>

<script src="//cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
   function getsubjectname(val)
    {
        if(val != '')
        {
            $.ajax({
                url:'<?php echo base_url(); ?>Admin/getCourseDetailsAccordingly',
                data:{id:val},
                type:'post',
                success:function(res)
                {
                    let parse = JSON.parse(res);
                    $('#postForm1').removeClass('d-none');
                    $('#postForm2').removeClass('d-none');
                    $('#postForm3').removeClass('d-none');
                    if(parse.courseDetail.length > 0)
                    {
                        $('#step1Btn').html('Update');
                        $('#step3Btn').html('Update');
                        $('#step2Btn').html('Update');
                        $('#ntaLink').val(parse.courseDetail[0].ntaLink);
                        $('#syllabusStatus').val(parse.courseDetail[0].syllabusStatus);
                        $('#ntaStatus').val(parse.courseDetail[0].ntaStatus);
                        if(parse.courseDetail[0].syllabusFile != null)
                        {
                            $('#syllabusFilePrev').attr('href','<?= base_url(); ?>'+parse.courseDetail[0].syllabusFile).removeClass('d-none');
                        }
                        $('#courseDescriptionStatus').val(parse.courseDetail[0].courseDescriptionStatus);
                        $('#brochureLink').val(parse.courseDetail[0].brochureLink);
                        $('#brochureStatus').val(parse.courseDetail[0].brochureStatus);
                        $('#eligibilityStatus').val(parse.courseDetail[0].eligibilityStatus);
                        CKEDITOR.instances['courseDescription'].setData(parse.courseDetail[0].courseDescription);
                        CKEDITOR.instances['syllabusDescription'].setData(parse.courseDetail[0].syllabusDescription);
                        CKEDITOR.instances['eligibility'].setData(parse.courseDetail[0].eligibility);
                    }else{
                        $('#step1Btn').html('Save');
                        $('#step2Btn').html('Save');
                        $('#step3Btn').html('Save');
                    }
                }
            })
        }else
        {
            $('#postForm1').addClass('d-none');
            $('#postForm2').addClass('d-none');
            $('#postForm3').addClass('d-none');
        }
    }
    
    $('#postForm1').on('submit',function(e)
    {
        $('#step1Btn').attr('disabled','disabled');
        e.preventDefault();
        let data = new FormData();
        data.append('step',1);
        data.append('courseDescription',CKEDITOR.instances.courseDescription.getData());
        data.append('courseDescriptionStatus',$('#courseDescriptionStatus').val());
        data.append('courseId',$('#category').val());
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
                $('#step1Btn').html('Update');
                $('#step1Btn').attr('disabled',false);
                toastr.success(parse.msg);
            }
        })
    })
    
    $('#postForm2').on('submit',function(e)
    {
        $('#step2Btn').attr('disabled','disabled');
        e.preventDefault();
        let data = new FormData();
        data.append('step',2);
        data.append('eligiblity',CKEDITOR.instances.eligibility.getData());
        data.append('courseId',$('#category').val());
        data.append('ntaLink',$('#ntaLink').val());
        data.append('ntaStatus',$('#ntaStatus').val());
        data.append('brochureLink',$('#brochureLink').val());
        data.append('brochureStatus',$('#brochureStatus').val());
        data.append('eligibilityStatus',$('#eligibilityStatus').val());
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
                $('#step2Btn').html('Update');
                $('#step2Btn').attr('disabled',false);
                toastr.success(parse.msg);
            }
        })
    })
    
    $('#postForm3').on('submit',function(e)
    {
        $('#step3Btn').attr('disabled','disabled');
        e.preventDefault();
        let data = new FormData(this);
        data.append('step',3);
        data.append('syllabusDescription',CKEDITOR.instances.syllabusDescription.getData());
        data.append('courseId',$('#category').val());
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
                $('#step3Btn').html('Update');
                $('#step3Btn').attr('disabled',false);
                toastr.success(parse.msg);
            }
        })
    })
</script>