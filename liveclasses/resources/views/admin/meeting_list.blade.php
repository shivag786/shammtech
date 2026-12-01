@extends('super_admin_layout.main')

@section('template_title')
    Users
@endsection

@section('content')
@push('css_scr_link')
    <style>
       .menu {
      
      position: absolute;
      background-color: #fff;
      border: 1px solid #ccc;
      box-shadow: 0px 2px 10px rgba(0, 0, 0, 0.1);
      width: fit-content;
      z-index: 1000;
      left: 4rem;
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
    <div class="page-header">
        <div class="row">
            <div class="col">
                <h3 class="page-title">Meeting List</h3>
                <ul class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{url('/admin')}">Dashboard</a></li>
                    <li class="breadcrumb-item active">Meeting List</li>
                </ul>
            </div>
        </div>
    </div>
     <div class="row">
        <div class="col-sm-12">
            <div class="card">
                <div class="card-header">
                    <button class="btn btn-primary btn-sm pull-right" id="btn1">
                        {{ __('Create Meeting') }}
                    </button>
                </div>
                <div class="menu d-none" id="menu">
                    <ul class="menu-list">
                      <a class="menu-item text-dark" href="{{url('/')}}/create/{{$mid}}?type=admin&mtype=later">
                        <i class="fe fe-link pr-1"></i> Create a meeting for later
                      </a>
                      <a class="menu-item text-dark" href="{{url('/')}}/create/{{$mid}}?type=admin">
                        <i class="fe fe-plus pr-1"></i>  Start an instant meeting
                      </a>
                      
                    </ul>
                  </div>
                @if ($message = Session::get('success'))
                    <div class="alert alert-success">
                        <p>{{ $message }}</p>
                    </div>
                @endif

                <div class="card-body">
                    <div class="table-responsive">
                       <table id="meetingTable" class="datatable table table-hover table-center mb-0">
                            <thead class="thead-dark">
                                <tr>
                                    <th>#</th>
                                    <th>Course Name</th>
                                    <th>Batch Name</th>
                                    <th>Meeting Name</th>
                                     <th>Created By</th>
                                    <th>Meeting Type</th>
                                    <th>Date & Time</th>
                                    <th>Duration</th>
                                     <th>Joined Student</th>
                                    <th>Join </th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($mlist as $k=>$ml)
                                    @php
                                        $category = DB::table('class')->where('Id',$ml->course_id)->get();
                                        $batches = DB::table('batches')->where('id',$ml->batch_id)->get();
                                    @endphp
                                    <tr>
                                        <td>{{++$k}}</td>
                                        <td>{{$category[0]->className??'No'}}</td>
                                        <td>{{$batches[0]->name??'No'}}</td>
                                        <td>{!!wordwrap($ml->meet_id, 10, "<br />\n",true)!!}</td>
                                        <td>{{ucwords($ml->created_by)}} <br> ( {{$ml->mobile}} )</td>
                                        <td>{{$ml->m_type}}</td>
                                        <td>{{date('d-m-Y',strtotime($ml->meet_date))}} <br> {{date('h:i A',strtotime($ml->meet_date_time))}}</td>
                                        <td>{{$ml->duration}} Min</td>
                                        <td>{{$ml->joined_student}}</td>
                                        
                                        <td>
                                            <button class="btn btn-sm btn-info text-white join_btn" data-link="{{$ml->meet_id}}">Join & Share Link</button>
                                            
                                        </td>
                                        <td>
                                            <a class="btn btn-sm btn-danger text-white dddd" href="{{URL::Current()}}?delid={{$ml->meet_id}}">Delete Link</a>
                                            
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
    

@endsection
@section('script')
    <script>
        $('#btn1').click(function(){
            $('#menu').toggleClass('d-none')
        });
        function copyFunction(copyText) 
        {
          var link="{{url('/')}}/join/" + copyText;
          navigator.clipboard.writeText(link);
          // Alert the copied text
          toastr.info("Copies Link , Share and Join");
        }
        $('.join_btn').click(function(){
            var link=$(this).attr('data-link');
            copyFunction(link);
            setTimeout(function() {
                location.assign("{{url('/')}}/create/"+link);
            }, 1000);
        });
    </script>
@endsection