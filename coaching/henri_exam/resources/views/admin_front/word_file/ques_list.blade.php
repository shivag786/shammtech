@extends('layout_admin.main')

@section('template_title')
    Question List
@endsection

@section('content')
<style>
    img.image_resized {
    width: 80px !important;
}
</style>
    <div class="data-table-area mg-b-15 " style="margin-top: 5.2rem;">
      <div class="container-fluid">
        <div class="row">
          <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
            <div class="sparkline13-list">
              <div class="sparkline13-hd">
                <div class="main-sparkline13-hd">
                  <h1><i class="fa fa-table"></i> Question List
                  <a href="https://henryclasses.com/admin/scholarship-question" class="btn btn-primary btn-sm  pull-right ml-2" style="    margin-left: 10px;">
                           Back
                        </a>
                    <a href="{{ url('upload-question') }}" class="btn btn-primary btn-sm pull-right">
                            {{ __('Create New Question') }}
                        </a>
                        
                  </h1>
                  
                </div>
              </div>
              <div class="sparkline13-graph">
                <div class="datatable-dashv1-list custom-datatable-overright">
                  <div id="toolbar" class="v-none">
                    <select class="form-control dt-tb">
                      <option value>Export Basic</option>
                      <option value="all">Export All</option>
                      <option value="selected">Export Selected</option>
                    </select>
                  </div>
                  <table id="table" data-toggle="table" data-pagination="true" data-search="true"
                    data-show-columns="true" data-show-pagination-switch="true" data-show-refresh="true"
                    data-key-events="true" data-show-toggle="true" data-resizable="true" data-cookie="true"
                    data-cookie-id-table="saveId" data-show-export="true" data-click-to-select="true"
                    data-toolbar="#toolbar">
                    <thead>
                      <tr>
                        
                        <th>S.No</th>
                        <th>Subject / Chapter Name</th>
                        <th>Question </th>
                        <th>Answer</th>
                        <th>Option 1</th>
                        <th>Option 2</th>
                        <th>Option 3</th>
                        <th>Option 4</th>
                        <th>Solution</th>
                        
                      </tr>
                    </thead>
                    <tbody>
                        @foreach ($ques_lists as $key => $row)
                            @php
                                $opts=json_decode($row->options_name);
                                $ans=$row->answer;
                                if($row->answer=='$opt1')
                                {
                                    $ans='Ans: A';
                                }
                                if($row->answer=='$opt2')
                                {
                                    $ans='Ans: B';
                                }
                                if($row->answer=='$opt3')
                                {
                                    $ans='Ans: C';
                                }
                                if($row->answer=='$opt4')
                                {
                                    $ans='Ans: D';
                                }
                            @endphp
                            <tr >
                                <td >{{ ++$key }}</td>
                                <td>{{ucwords($row->subject_name)}} / <?= ucwords($row->chapter_name); ?></td>
                   
                                <td>{!!$row->question_name!!}</td>
                                <td>{!!$ans!!}</td>
                                
                                <td>{!!$opts->opt1??''!!}</td>
                                <td>{!!$opts->opt2??''!!}</td>
                                <td>{!!$opts->opt3??''!!}</td>
                                <td>{!!$opts->opt4??''!!}</td>
                                
                                <td>{!!$row->solutions??''!!}</td>
                                
                                
                            </tr>
                        @endforeach
                    </tbody>
                  </table>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>

    
@endsection
