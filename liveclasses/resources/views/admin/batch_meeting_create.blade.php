
@extends("super_admin_layout.main")
@section('template_title')
    Create Batch Meeting
@endsection
@section('content')
@push('css_scr_link')
    <style>
        .menu {
      
      position: initial;
      background-color: #fff;
      border: 1px solid #ccc;
      box-shadow: 0px 2px 10px rgba(0, 0, 0, 0.1);
      width: fit-content;
      z-index: 1000;
      margin-left: 4rem;
      top: 3rem;
      border-radius: 5px;
    }

    /* Menu List */
    .menu-list {
      list-style: none;
      padding: 0;
      margin: 0;
    }

    /* Menu Item */
    .menu-item {
      display: flex;
      align-items: center;
      padding: 10px 15px;
      cursor: pointer;
      transition: background-color 0.3s;
    }

    .menu-item:hover {
      background-color: #f0f0f0;
    }

    /* Icon Styling */
    .icon {
      margin-right: 10px;
      font-size: 18px;
    }

    /* Text Styling */
    .menu-item span {
      font-size: 14px;
      color: #333;
    }
    .pr-1
    {
        padding-right: 1rem;
    }
    </style>
@endpush
@php
date_default_timezone_set('Asia/Kolkata');
@endphp
<div class="page-header">
    <div class="row">
        <div class="col-sm-12">
            <h3 class="page-title">{{$type??'Create Batch Meeting'}}</h3>
            <ul class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{url('/staff-dashboard')}}">Dashboard</a></li>
                <li class="breadcrumb-item active">Create Batch Meeting</li>
            </ul>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-sm-12">
        <div class="card">
            <div class="card-body custom-edit-service">

               <form action="{{url('/')}}/create/{{$mid}}" method="POST" class="form1" enctype="multipart/form-data">
                        @csrf
                        <div class="service-fields mb-3">
                            <div class="row">
                                <input type="hidden" class="form-control" placeholder="mid" name="mid" id="mid" value="{{ $mid??'nono' }}">
                                <input type="hidden" class="form-control" placeholder="type" name="type" id="type" value="admin">
                                <input type="hidden" class="form-control" placeholder="mtype" name="mtype" id="mtype" value="instent">
                                <div class="col-lg-3">
                                    <div class="mb-3">
                                        <label class="mb-2">Category <span class="text-danger">*</span></label>
                                        <select class="form-s1elect form-control course_id" name="course_id" id="course_id" >
                                            @php
                                                $category = DB::table('class')->where('status',1)->get();
                                            @endphp
                                            <option value="">Select Course Category</option>
                                            @foreach ($category as $c)
                                                <option value="{{$c->Id}}">{{$c->className}}</option>
                                            @endforeach
                                            
                                            
                                        </select>
                                    </div>
                                </div>
                                <div class="col-lg-3">
                                    <div class="mb-3">
                                        <label class="mb-2">Batch <span class="text-danger">*</span></label>
                                        <select class="form-selec1t form-control" name="batch_id"  id="batch_id">
                                            @php
                                                $batches = DB::table('batches')->where('status',1)->get();
                                            @endphp
                                            <option value="">Select Batch </option>
                                            @foreach ($batches as $b)
                                                <option value="{{$b->id}}" class="bt b{{$b->course_id}}" >{{$b->name}}</option>
                                                
                                            @endforeach
                                            
                                            
                                        </select>
                                    </div>
                                </div>
                                <div class="col-lg-3">
                                    <div class="mb-3">
                                        <label class="mb-2">Meeting Date & Time <span class="text-danger">*</span></label>
                                        <input type="datetime-local" class="form-control" placeholder="mtype" min="{{date('Y-m-d H:i')}}" name="meet_date_time" id="meet_date_time" value="{{date('Y-m-d\TH:i')}}">
                                    </div>
                                </div>
                                <div class="col-lg-3">
                                    <div class="mb-3">
                                        <label class="mb-2">Duration<span class="text-danger">*</span></label>
                                        <input type="text" class="form-control" placeholder="ex:20" name="duration" id="duration" value="10">
                                    </div>
                                </div>
                                <div class="col-lg-4">
                                    <div class="submit-section1" style="    margin-top: 2rem;" >
                                        <button class="btn btn-primary submit-ddbtn btnload" type="button" name="form_submit" id="btn1"
                                            value="submit">Create New Meeting</button>
                                    </div>
                                    <div class="menu d-none" id="menu">
                                        <ul class="menu-list">
                                          <li class="menu-item text-dark item1" data-mtype="later">
                                            <i class="fe fe-link pr-1"></i> Create a meeting for later
                                          </li>
                                          <li class="menu-item text-dark item2" data-mtype="instent">
                                            <i class="fe fe-plus pr-1"></i>  Start an instant meeting
                                          </li>
                                          
                                        </ul>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        
                        
                    </form>

            </div>
        </div>
    </div>
</div>
@endsection
@section('script')
<script>
    
    $('#btn1').click(function(){
        $('#menu').toggleClass('d-none');
    });
    $('.menu-item').click(function(){
        var mtype=$(this).attr('data-mtype')??'instent';
        $('#mtype').val(mtype);
        
        $('.form1').submit();
    });
    $('#meet_date_time').change(function () {
        $('#menu').addClass('d-none');
        var mdt=$('#meet_date_time').val();
        var d1 = new Date();
        var d2 = new Date(mdt);
        $('.item1').addClass('d-none');
        $('.item2').addClass('d-none');
        if(d1.getFullYear() === d2.getFullYear() && d1.getDate() === d2.getDate() && d1.getMonth() === d2.getMonth())
        {
            $('.item1').removeClass('d-none');
            $('.item2').removeClass('d-none');
        }
        else
        {
            $('.item1').removeClass('d-none');
            $('#mtype').val('later');
        }
    });
    $('#meet_date_time').click(function () {
        $('#menu').addClass('d-none');
       
    });
   $('.bt').addClass('d-none');
    $('.course_id').change(function () {
           var id=$(this).val();
           $('.bt').addClass('d-none');
           $('.b'+id).removeClass('d-none');
           $("#batch_id").prop("selectedIndex", 0).val(); 
           $('#btn1').attr('disabled','disabled');
           $('#menu').addClass('d-none');
          
    });
    $('#btn1').attr('disabled','disabled');
    $('#batch_id').change(function () {
        $('#menu').addClass('d-none')
          var id=$(this).val();
          if(id=='')
          {
              $('#btn1').attr('disabled','disabled');
          }
          else
          {
             
              $('#btn1').removeAttr('disabled');
          }
          
    });

    $('.form1').submit(function(e) {
        // alert($('#mtype').val())
        // e.preventDefault(); 
        var c_name=$('#course_id').val();
        var b_name=$('#batch_id').val();
        if(c_name=='')
        {
            toastr.error("Please Select Course Category  !");
            return false;
        }
        if(b_name=='')
        {
            toastr.error("Please Select Batch  !");
            return false;
        }


    });
        
</script>
@if($errors)
    @foreach ($errors->all() as $error)
        <script>
            toastr.error("{{ $error }}");
        </script>
        
    @endforeach
@endif
@endsection