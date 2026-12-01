<div class="container-fluid sign_in_up_bg pb-5">
    <div class="row" style="justify-content:center;align-items:center;">
        <div class="col-lg-4 col-sm-12 col-md-4 " style="box-shadow:0px 4px 4px grey;padding:3rem; border-radius: 4px; margin-top: 8rem!important; background-color: ghostwhite;">
            <div class="row" style="justify-content:left;align-items:left; opacity:2rem;">
                <div class="col-12">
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
                    <?php 
                        unset($_SESSION['status']);
                        unset($_SESSION['message']);
                    ?>
                </div>
            </div>
            <div class="row" style="justify-content:left;align-items:left;">
                <div class="col-12"><h5>Create Challenge Here...</h5></div>
                <div class="col-12">
                    <br>
                    <form class="w-100" action="<?php echo base_url(); ?>home/postChallenge" method="post" id="challengeform">
                        <div class="form-group">
                            <label>Select Subjects</label>
                            <select class="form-control" required name="subjects" id="subjects" onchange="getLessons(this.value)">
                                <?php 
                                    if(count($subjects) > 0)
                                    {
                                ?>        
                                <option value="">Select Subjects</option>
                                <?php
                                    foreach($subjects as $k=>$v)
                                    {
                                ?>
                                <option value="<?php echo $v['Id']; ?>"><?php echo $v['subjectName']; ?></option>
                                <?php } }else{ 
                                ?>
                                <option value="">No Subjects Available</option>
                                <?php } ?>
                            </select>
                        </div>
                        <div class="form-group">
                            <label>Select Lessons</label>
                            <select class="form-control" required name="lessons" id="lessons" onchange="getExams(this.value)">
                                <option value="">Select Lessons</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label>Select Exams</label>
                            <select class="form-control" name="exam" id="exam" onchange="getAccordingly(this.value)">
                                <option value="">Select Exams</option>
                            </select>
                        </div>
                        <div class="form-group d-none" id="createChallenge">
                            <button class="btn btn-primary">Create Challenge</button>
                        </div>
                        <div class="form-group d-none" id="payChallenge">
                            <button class="btn btn-primary" type="button" id="payNow">Pay Now</button>
                        </div>
                        <div class="form-group">
                            Want to join a challenge? <a href="<?php echo base_url(); ?>live_challenges">Join a challenge</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
<style type="text/css">
    #toast-container > div { opacity:1!important; }
</style>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css" />
<script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>
<script type="text/javascript">
    $('#payNow').click(function()
    {
        location.href="<?php echo base_url(); ?>home/payForChallenge/"+($('#exam').val());
    })

    function getLessons(val)
    {
        $('#lessons').empty();
        $('#exam').empty();
        $('#payChallenge').addClass('d-none');
        $('#createChallenge').addClass('d-none');
        $('#exam').append('<option value="">Select Exams</option>');
        if(val != '')
        {
            $.ajax({
                url:'<?php echo base_url(); ?>home/getLessons/'+val,
                type:'get',
                success:function(res)
                {
                    let parse = JSON.parse(res);
                    if(parse.length > 0)
                    {
                        $('#lessons').append('<option value="">Select Lessons</option>');
                        $.each(parse,function(key,value){
                            $('#lessons').append('<option value="'+value.Id+'">'+value.lessonName+'</option>');
                        })
                    }else{
                        $('#lessons').append('<option value="">No Lessons Available</option>');
                    }
                }
            })
        }
        else{
            toastr.error('Please select subject to continue');
            $('#lessons').append('<option value="">Select Lessons</option>');
        }
    }

    function getExams(val)
    {
        $('#exam').empty();
        $('#payChallenge').addClass('d-none');
        $('#createChallenge').addClass('d-none');
        if(val != '')
        {
            $.ajax({
                url:'<?php echo base_url(); ?>home/getExams/'+val,
                type:'get',
                success:function(res)
                {
                    let parse = JSON.parse(res);
                    if(parse.length > 0)
                    {
                        $('#exam').append('<option value="">Select Exams</option>');
                        $.each(parse,function(key,value){
                            $('#exam').append('<option value="'+value.ex_id+'">'+value.ex_title+'</option>');
                        })
                    }else{
                        $('#exam').append('<option value="">No Exams Available</option>');
                    }
                }
            })
        }
        else{
            toastr.error('Please select Lesson to continue');
            $('#exam').append('<option value="">Select Exams</option>');
        }
    }

    function getAccordingly(exId)
    {
        if(exId != '')
        {
            $.ajax({
                url:'<?php echo base_url(); ?>home/isPaidExam/'+exId,
                type:'get',
                success:function(res)
                {
                    let parse = JSON.parse(res);
                    if(parse.isPaid)
                    {
                        $('#createChallenge').removeClass('d-none');
                        $('#payChallenge').addClass('d-none');
                    }else{
                        $('#createChallenge').addClass('d-none');
                        $('#payChallenge').removeClass('d-none');
                    }
                }
            })
        }
        else{
            toastr.error('Please select exam to continue');
            $('#payChallenge').addClass('d-none');
            $('#createChallenge').addClass('d-none');
        }
    }

    $('#challengeform').on('submit',function(e)
    {
        e.preventDefault();
        let data = new FormData(this);
        $.ajax({
            url:$(this).attr('action'),
            data:data,
            type:'post',
            processData:false,
            contentType:false,
            cache:false,
            success:function(res)
            {
                let parse = JSON.parse(res);
                if(parse.status == 'success')
                {
                    toastr.success(parse.message);
                    setTimeout(function()
                    {
                        location.href="<?php echo base_url(); ?>home/waiting_room";
                    },3000);
                }else{
                    toastr.error(parse.message);
                }
            }
        })
    })
</script>