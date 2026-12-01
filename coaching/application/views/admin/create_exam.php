<?php $headings= $this->db->query('select *from dashboard')->result_array(); ?>
<div class="container-fluid">
    <div class="row">
        <div class="col-lg-12 col-sm-12 col-md-12" style="height: 40px; background: #094e84b8;display:flex;justify-content:center;align-items:center;">
            <sapn class="text-light">Add Exam</span>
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
        <div class="col-md-12 col-sm-12 col-lg-12 text-right m-1">
            <!-- <a href="<?php echo base_url(); ?>admin/addquestions" class="btn btn-primary">Create Questions</a> -->
            <a href="<?php echo base_url(); ?>admin/manage_exam" class="btn btn-dark">Exams list</a>
        </div>
    </div>
    
    <div class="row">
        <form id="postForm1" class="w-100" action="<?php echo base_url(); ?>admin/postsetexam" method="post" enctype="multipart/form-data">
            <div class="row">
            <div class="card col-md-12 col-sm-12">
                <div class="card-body">
                <div class="form-group row">
                    <div class="col-sm-12 col-md-3 col-lg-3">
                        <label class="h5 mt-3"><?php echo $headings[0]['heading1']?></label><br>
                        <select  class="container form-control" name="category"  autofocus required onchange="getsubjectname(this.value)">
                            <option value="">Select <?php echo $headings[0]['heading1']?></option>
                            <?php
                             $class_name= $this->db->query('select * from class')->result_array();
                            foreach ($class_name as $key => $cn) { ?>
                            <option value="<?php echo $cn['Id']?>"><?php echo $cn['className']?></option>   
                           <?php }
                             ?>
                        </select>
                    </div>
                    <div class="col-sm-12 col-md-3 col-lg-3">
                        <label class="h5 mt-3"><?php echo $headings[0]['heading2']?></label><br>
                        <select  class="container form-control" name="course" id="subjectname"  required  onchange="getTestSeries(this.value)">
                            <option value="">Select <?php echo $headings[0]['heading2']?></option>
                        </select>
                    </div>
                    <div class="col-sm-12 col-md-3 col-lg-3">
                        <label class="h5 mt-3">Select exam</label><br>
                        <select class="form-control" id="examName" name="examName" required>
                            <option value="">Select exam</option>
                        </select>
                    </div>
                    <!-- <div class="col-sm-12 col-md-3 col-lg-3">
                        <label class="h5 mt-3">Exam Sets</label><br>
                        <select class="form-control" name="class" >
                            <option value="">Chooses Sets</option>
                            <option value="1">1</option>
                            <option value="2">2</option>
                            <option value="3">3</option>
                        </select>
                    </div> -->
                    <div class="col-sm-12 col-md-3 col-lg-3 v-center p-3 text-right">
                        <button type="button" class="btn btn-success align-left" onclick="btnAddRow()">Add Subject</button>
                    </div>
                </div>
                <input type="hidden" id="subjectcount" value="0" name="subjectcount">
                <div class="row mb-3">
                    <div class="col-md-12 table-responsive">
            <table class="table table-bordered text-center" id="datatable1">   
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Subject Name</th>
                        <th>Subject Section</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody id="tbody">
                </tbody>
            </table>
            </div>
            <button type="submit" class="btn btn-primary mt-2 ml-1">Add Now</button>
            <button type="reset" class="btn btn-danger mt-2 ml-1">Cancel</button>
        </form>
    </div>
</div>

<script src="//cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>

    function checkExamStatus(val)
    {
        if(val != '')
        {
            $.ajax({
                url:'<?php echo base_url(); ?>admin/checkExamStatus/'+val,
                type:'get',
                success:function(response)
                {
                    let parse = JSON.parse(response);
                    if(parse.result == 'error')
                    {
                        toastr.error('Exam set already created.');
                        setTimeout(function()
                        {
                            location.reload();
                        },3000);
                    }
                }
            })
        }
    }

    $('#postForm1').on('submit',function(e)
    {
        e.preventDefault();
        let data = $(this).serializeArray();
        $.ajax({
            url:$(this).attr('action'),
            data:data,
            type:$(this).attr('method'),
            success:function(res)
            {
                let parse = JSON.parse(res);
                if(parse.status == 'success')
                {
                     toastr.success('Add Sets exam Successfully');
                    setTimeout(function()
                    {
                        location.href="<?php echo base_url();?>admin/setexam/"+$('#examName').val();
                    },5000);
                    
                }else
                {   
                   toastr.error('something went wrong');
                    $("#postForm1")[0].reset();

                }
            }
        })
    })
</script>
<script>
   function getsubjectname(val)
    {
        $('#subjectname').empty();
        $('#examName').empty();
        if(val != '')
        {
            $.ajax({
                url:'<?php echo base_url(); ?>Admin/getsubject',
                data:{id:val},
                type:'post',
                success:function(res)
                {
                    let parse = JSON.parse(res);
                    if(parse.length > 0)
                    {
                        $('#subjectname').append('<option value="">Choose <?php echo $headings[0]['heading2']?></option>');
                        $('#examName').append('<option value="">select Exams</option>');;
                        for(let i=0;i<parse.length;i++)
                        {
                            $('#subjectname').append('<option value="'+parse[i].Id+'">'+parse[i].subjectName+'</option>');
                        }
                    }else
                    {
                        $('#subjectname').append('<option value="">No <?php echo $headings[0]['heading2']?> Found</option>');
                    }
                }
            })
        }else
        {
            $('#subjectname').append('<option value="">Please Select <?php echo $headings[0]['heading1']?></option>');
        }
    }
</script>
<script>
    function getTestSeries(val)
    {
        $('#examName').empty();
        if(val != '')
        {
            $.ajax({
                url:'<?php echo base_url(); ?>Admin/getExamSeries',
                data:{id:val},
                type:'post',
                success:function(res)
                {
                    let parse = JSON.parse(res);
                    if(parse.length > 0)
                    {    $('#examName').append('<option value="">Select Exams</option>');
                        for(let i=0;i<parse.length;i++)
                        {
                            $('#examName').append('<option value="'+parse[i].ex_id+'">'+parse[i].ex_title+'</option>');
                        }
                    }else
                    {
                        $('#examName').append('<option value="">No Exams Found</option>');
                    }
                }
            })
        }else
        {
            $('#examName').append('<option value="">Please Select <?php echo $headings[0]['heading2']?></option>');
        }
    }
</script>