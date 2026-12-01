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
    <div class="box-body ">
        <div class="row">
            <div class="col-md-12"> 
                <div class="form-group col-md-6">
                    <label for="Name">Subject Name </label>
                    <select  class="container form-control sch_id" name="sch_subject_id"  >
                        <option value="">Select Subject Name</option>
                        <?php
                        //$sch_name= $this->db->query('select * from sch_subject where status =1')->result_array();
                        $sch_name= DB::table('sch_subject')->where('status',1)->get();
                        
                        ?>
                        @foreach ($sch_name as $key => $cn)
                            <option value="<?php echo $cn->id.'$$'.$cn->name?>"><?php echo $cn->name?></option>   
                        @endforeach
                    </select>
                </div>
                <div class="form-group col-md-6">
                    <label >Chapter Name </label>
                    <select  class="container form-control sch_chap_id" name="sch_chapter_id"  >
                        <option value="">Select Chapter Name</option>
                        
                    </select>
                </div>
                <div class="form-group col-md-6">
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
        <a class="btn btn-danger" href="{{ url('/upload-question') }}">Back</a>
        
    </div>
</div>

@section('script1')

    <script>
        
        function btn_load(btn_cls)
        {
            $(btn_cls).html('<i class="fa fa-spinner fa-spin"></i> Please Wait...');
            $(btn_cls).attr('disabled','disabled');
            setTimeout(() => {
                $(btn_cls).html('Submit');
                $(btn_cls).removeAttr('disabled');
            }, 2000);
        }
        $('.up_form').submit(function(){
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