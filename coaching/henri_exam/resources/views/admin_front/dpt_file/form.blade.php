<div class="box">
    {{-- @error('service_img')
    <div class="alert alert-danger">{{ $message }}</div>
@enderror --}}
@if (Session::has('success'))
<div class="alert alert-success">{{ Session::get('success') }}</div>
@endif
@if($errors->any())
<div class="alert alert-danger">
    @foreach ($errors->all() as $error)
        
        {{ $error }} <br>
    @endforeach
</div>
@endif
<style>
    .d-done
    {
        display:none !important;
    }
    .text-danger
    {
        color: #ed110c !important;
    }
</style>
@php
     $ccid=$_GET['ccid']??0;
    $cid=$_GET['cid'] ??0;
    $subid =$_GET['subid']??0;
    $chapid=$_GET['chapid'] ??0;
    $vtid=$_GET['vtid']??0;
    $vvt=$_GET['vvt']??0;
@endphp
    <div class="box-body ">
        <div class="row">
            <div class="col-md-12"> 
                <div class="form-group col-md-4">
                    <label >Select Course Category</label><br>
                    <select class="container form-control" name="course_cat_id"  onchange="getSubjects(this.value)">
                        <option value="">Select Course Category</option>
                        <?php 
                            $getClasses= DB::table('class')->get(); 
                            if(count($getClasses) > 0)
                            {
                                foreach($getClasses as $k=>$v)
                                {
                                    
                                    ?>
                                        <option value="<?php echo $v->Id; ?>" <?=($ccid==$v->Id) ?'selected' : 'll' ?> ><?php echo $v->className; ?></option>
                                    <?php    
                                }
                            }
                            else
                            {
                                ?>
                                <option value="">No Course Category</option>
                                <?php 
                            }
                        ?>
                    </select>
                </div>
                <div class="form-group col-md-4">
                    <label >Select Course</label><br>
                    <select class="form-control" name="course_id" id="subject"  onchange="getBooks(this.value)">
                        <option value="">Select Course</option>
                        <?php
                            
                            $getsub= DB::table('subject')->where('class',$ccid)->get();
                            if(count($getsub) > 0)
                            {
                                foreach($getsub as $k=>$v1)
                                {
                                    
                                    ?>
                                        <option value="<?php echo $v1->Id; ?>" <?=($cid==$v1->Id) ?'selected' : 'll' ?> ><?php echo $v1->subjectName; ?></option>
                                    <?php    
                                }
                            }
                        ?>
                    </select>
                </div>
                
                <div class="form-group col-md-4">
                    <label for="Name">Subject Name </label>
                    <select  class="container form-control sch_id1" name="sch_subject_id" id="book"  onchange="getChapters(this.value)" >
                        <option value="">Select Subject Name</option>
                        <?php
                        //$sch_name= $this->db->query('select * from sch_subject where status =1')->result_array();
                        $sch_name= DB::table('books')->where('subject',$cid)->get();
                        
                        ?>
                        @foreach ($sch_name as $key => $cn)
                            <option value="<?php echo $cn->Id ?>" <?=($subid==$cn->Id) ?'selected' : 'll' ?> ><?php echo $cn->bookName?></option>   
                        @endforeach
                    </select>
                </div>
                <div class="form-group col-md-4">
                    <label >Chapter Name </label>
                    <select  class="container form-control sch_chap_id1" name="sch_chapter_id" id="lessonName"   >
                        <option value="">Select Chapter Name</option>
                        <?php
                            $getbook= DB::table('lessons')->where('book',$subid)->get();
                        ?>          
                        @foreach($getbook as $k=>$v1)
                            <option value="<?php echo $v1->Id; ?>" <?=($chapid==$v1->Id) ?'selected' : 'll' ?> ><?php echo $v1->lessonName; ?></option>
                        @endforeach
                    </select>
                </div>
                <div class="form-group col-md-4">
                    <label for="Name">Varient Type Name</label><br>
                    <select class="form-control" name="varient_type" id="varient_type"  >
                        <option value="">Select Varient Type</option>
                        <?php
                            $getV_type= DB::table('dtp_varient_type')->where('status',1)->get();
                            foreach($getV_type as $k=>$vt)
                            {
                                
                                ?>
                                    <option value="<?php echo $vt->id; ?>" <?=($vtid==$vt->id) ?'selected' : 'll' ?> ><?php echo $vt->name; ?></option>
                                <?php    
                            }
                        ?>
                        
                        
                    </select>
                    
                </div>
                <div class="form-group col-md-4">
                    <label for="Name">Varient Value  Name</label><br>
                    <select class="form-control" name="varient_value" id="varient_value"  >
                        <option value="">Select Value Type</option>
                        <option value="options" <?=($vvt=='options') ?'selected' : 'selected' ?>>Options</option>
                        <option value="text" <?=($vvt=='text') ?'selected' : 'll' ?> >Text</option>
                        
                    </select>
                    
                </div>
                <div class="form-group col-md-4">
                    <label for="Name">Upload A word File With format ( Sample File )</label>
                    <input type="file" class="form-control word_file" name="word_file">
                    
                </div>
                
                <div class="form-group col-md-12">
                    
                    <label class="text-danger">Note : Upload A word File With Text Format <a href="https://henryclasses.com/word_ques/ques.docx">( Sample File )</a> </label><br>
                    <label class="text-danger">Note : Upload A word File With Image & Text Format <a href="https://henryclasses.com/word_ques/imgques.docx">( Sample File )</a> </label>
                    
                    
                </div>
                    
            </div>
    
        </div>
    </div>
    <div class="box-footer mt20">
        <button type="submit" class="btn btn-primary btn_up">Submit </button>
        <a class="btn btn-danger" href="{{ url('/dpt-upload-question') }}">Back</a>
        
    </div>
</div>

@section('script1')

    <script>
        var api_url="{{Request::server ('HTTP_HOST')}}";
        function getBooks(val)
        {
            $('#book').empty();
            $('#lessonName').empty();
            if(val != '')
            {
                $.ajax({
                    url:'/Admin/getBooks',
                    data:{id:val},
                    type:'post',
                    success:function(res)
                    {
                        let parse = JSON.parse(res);
                        $('#lessonName').append('<option value="">Select Course</option>');
                        if(parse.length > 0)
                        {
                            $('#book').append('<option value="">Choose Course</option>');
                            for(let i=0;i<parse.length;i++)
                            {
                                $('#book').append('<option value="'+parse[i].Id+'">'+parse[i].bookName+'</option>');
                                
                            }
                        }else
                        {
                            $('#book').append('<option value="">No Course Found </option>');
                            
                        }
                    }
                })
            }else
            {
                $('#lessonName').append('<option value="">Select Chapter</option>');
                $('#book').append('<option value="">Select Subject</option>');
                
            }
        }
    
        function getSubjects(val)
        {
            $('#subject').empty();
            $('#lessonName').empty();
            $('#book').empty();
            if(val != '')
            {
                $.ajax({
                    url:'/Admin/getSubjects',
                    data:{id:val},
                    type:'post',
                    success:function(res)
                    {
                        let parse = JSON.parse(res);
                        $('#lessonName').append('<option value="">Select Chapter</option>');
                        $('#book').append('<option value="">Select Subject</option>');
                        if(parse.length > 0)
                        {
                            $('#subject').append('<option value="">Choose Course</option>');
                            for(let i=0;i<parse.length;i++)
                            {
                                $('#subject').append('<option value="'+parse[i].Id+'">'+parse[i].subjectName+'</option>');
                            }
                        }else
                        {
                            $('#subject').append('<option value="">No Course</option>');
                            $('#lessonName').append('<option value="">Select Chapter</option>');
                        }
                    }
                })
            }else
            {
                $('#subject').append('<option value="">Select Course</option>');
                $('#lessonName').append('<option value="">Select Chapter</option>');
                $('#book').append('<option value="">Select Subject</option>');
            }
        }
        
        function getChapters(val)
        {
            $('#lessonName').empty();
            if(val != '')
            {
                $.ajax({
                    url:'/Admin/getLesson',
                    data:{id:val},
                    type:'post',
                    success:function(res)
                    {
                        let parse = JSON.parse(res);
                        if(parse.length > 0)
                        {
                            $('#lessonName').append('<option value="">Choose Chapter</option>');
                            for(let i=0;i<parse.length;i++)
                            {
                                $('#lessonName').append('<option value="'+parse[i].Id+'">'+parse[i].lessonName+'</option>');
                            }
                        }else
                        {
                            $('#lessonName').append('<option value="">No Chapter Found </option>');
                        }
                    }
                })
            }else
            {
                $('#lessonName').append('<option value="">Select Chapter</option>');
            }
        }
    
        function btn_load(btn_cls)
        {
            $(btn_cls).html('<i class="fa fa-spinner fa-spin"></i> Please Wait...');
            $(btn_cls).attr('disabled','disabled');
            setTimeout(() => {
                $(btn_cls).html('Submit');
                $(btn_cls).removeAttr('disabled');
            }, 2000);
        }
        $('.up_form1').submit(function(){
            var sid=$(".sch_id").val();
            var cid=$(".sch_chap_id").val();
            var word_file=$(".word_file").val();
            //alert(word_file);
            btn_load('.btn_up');
            if(sid=='')
            {
                $(".sch_id").focus();
                toastr.error('Please Select Subject Name');
                return false;
            }
            if(cid=='')
            {
                $(".sch_chap_id").focus();
                toastr.error('Please Select Chapter Name');
                return false;
            }
            if(word_file=='')
            {
                $(".word_file").focus();
                toastr.error('Please Upload Valid Word File !');
                return false;
            }
        });
        
        $(".sch_id").change(function(){
            var id=$(this).val();
            getsubcat(id);
            
    
        });
        var url="{{url('/')}}/";
        function getsubcat(id)
        {
        
            $.ajax({
                url:url+'scholarship/ajax_getsubject_chapter',
                type:'GET',
                data:'subject_id='+id,
                success:function(output)
                {
                    $(".sch_chap_id").html(output);
                    
                }
            
            });
        }
    </script>
    @if($errors)
        @foreach ($errors->all() as $error)
            <script>
                 toastr.error('{{ $error }}');
            </script>
            
        @endforeach
    @endif
@endsection