@extends('layout_admin.main')

@section('template_title')
    DPT Question List
@endsection

@section('content')
<style>
       img.image_resized {
    width: 80px !important;
}
.matrix {
    position: relative;
}

.matrix:before,
.matrix:after {
    content: "";
    position: absolute;
    top: 0;
    border: 1px solid #000;
    width: 6px;
    height: 100%;
}

.matrix:before {
    left: -4px;
    border-right: 0px;
}

.matrix:after {
    right: -2px;
    border-left: 0px;
}

.matrix td {
    padding: 5px;
    text-align: center;

}
.bdr-none
{
    border: none !important;
}
.matrix > tbody > tr> td {
    border: none;
}
.w3-large > tbody > tr > td {
    border: none;
}
.formula {
            font-size: 24px;
            line-height: 1.6;
            display: inline-block;
            /* flex-direction: column;
            align-items: center; */
        }
        .fraction {
            display: inline-flex;
            flex-direction: column;
            align-items: center;
            position: relative;
            font-size: 24px;
        }
        .fraction::before {
            content: "";
            border-top: 1px solid black;
            width: 100%;
            position: absolute;
            top: 50%;
            left: 0;
        }
        .fraction > span {
            display: block;
            text-align: center;
            font-size: 14px;
        }
        .sqrt {
            display: inline-block;
            border-top: 1px solid black;
            padding-left: 5px;
            margin-left: 15px;
            position: relative;
        }
        .sqrt::before {
            content: "√";
            position: absolute;
            left: -12px;
            top: -5px;
            font-size: 23px;
        }
        .brackets {
            display: inline-block;
            vertical-align: middle;
        }
        span.f-20 
        {
            font-size: 20px;
        }
</style>
@php
     
    $subid =$_GET['sch_subject_id']??0;
    $chapid=$_GET['sch_chapter_id'] ??0;
    
@endphp
    <div class="data-table-area mg-b-15 " style="margin-top: 5.2rem;">
      <div class="container-fluid">
        <div class="row">
          <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
            <div class="sparkline13-list">
              <div class="sparkline13-hd">
                <div class="main-sparkline13-hd">
                  <h1><i class="fa fa-table"></i> {{$page_name1??""}}
                  <a href="{{$mainDomain}}/admin/dtp" class="btn btn-primary btn-sm  pull-right ml-2" style="    margin-left: 10px;">
                           Back
                        </a>
                    <a href="{{ url('/dpt-upload-question') }}" class="btn btn-primary btn-sm pull-right">
                            {{ __('Create New Question') }}
                        </a>
                        
                  </h1>
                  
                </div>
                @if (Session::has('success'))
                    <div class="alert alert-success">{{ Session::get('success') }}</div>
                @endif
              </div>
              <hr>
              <div class="row">
                    <form action="{{URL::Current()}}" method="get">
                        <div class="col-md-12"> 
                            
                            <div class="form-group col-md-4">
                                <label for="Name">Subject Name </label>
                                <select  class="container form-control sch_id1" name="sch_subject_id" id="book"  onchange="getChapters(this.value)" >
                                    <option value="">Select Subject Name</option>
                                    <?php
                                    //$sch_name= $this->db->query('select * from sch_subject where status =1')->result_array();
                                    $sch_name= DB::table('books')->where('status',1)->get();
                                    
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
                            <div class="form-group col-md-4 " style="margin-top: 27px;">
                                <button type="submit" class="btn btn-primary btn_up">Search </button>
                                <a class="btn btn-danger" href="{{ url('/dpt-upload-question') }}">Back</a>
                                
                            </div>
                            <div class="form-group col-md-12"><b>Total Question : {{count($ques_lists)}}</b></div>
                                
                        </div>
                    </form>
                    <form action="{{URL::Current()}}" method="post">
                        @csrf
                        <div class="form-group col-md-4 " style="margin-top: 27px;">
                            <input type="hidden" value="" id="qids" name="qids">
                            <button type="submit" class="btn btn-primary btn_load btn_del" name="cb_del">Selected Delete </button>
                                
                        </div>
                    </form>
                    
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
                        
                        <th><input type="checkbox" value="all" class="cb_all" onchange=" cb_all(this);"> S.No</th>
                        <th>Edit</th>
                        <th>Subject / Chapter Name</th>
                        <th>Question Type </th>
                        <th>Question Type Value</th>
                        <th>Question </th>
                        <th>Answer</th>
                        <th>Option 1</th>
                        <th>Option 2</th>
                        <th>Option 3</th>
                        <th>Option 4</th>
                        <th>Solution</th>
                        <th>Action</th>
                        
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
                                $q_type=DB::table('dtp_varient_type')->where('id',$row->varient_type_id)->get();
                            @endphp
                            <tr >
                                <td >
                                    <input type="checkbox" value="{{$row->id}}" class="cb_tbl" onchange="tbl_check();">
                                    {{ ++$key }}
                                </td>
                                <td>
                                    <a href="{{url('/')}}/dpp-edit-question/{{$row->id}}">
                                        <button class="btn-sm btn-info waves-effect waves-light1">
                                        <i class="fa fa-fw fa-pencil"></i> </button>
                                    </a>
                                </td>
                                <td>{{ucwords($row->subject_name)}} / <?= ucwords($row->chapter_name); ?></td>
                                <td>
                                    {{$q_type[0]->name??'N/A'}}
                                </td>
                                <td>{!!$row->varient_value!!}</td>
                                <td>{!!$row->question_name!!}</td>
                                <td>{!!$ans!!}</td>
                                
                                <td>{!!$opts->opt1??''!!}</td>
                                <td>{!!$opts->opt2??''!!}</td>
                                <td>{!!$opts->opt3??''!!}</td>
                                <td>{!!$opts->opt4??''!!}</td>
                                
                                <td>{!!$row->solutions??''!!}</td>
                                <td>
                                    <a href="{{URL::Current()}}?delid={{$row->id}}">
                                        <button class="btn-sm btn-danger waves-effect waves-light1">
                                        <i class="fa fa-fw fa-trash"></i> </button>
                                    </a>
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
      </div>
    </div>

    
@endsection
@section('script1')

    <script>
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
        
        
        
        function cb_all(ele)
        {
            //$('.cb_tbl').removeAttr('checked');
            //alert($(ele).is(':checked'));
            if ($(ele).is(':checked')) 
            {
                $('.cb_tbl').attr('checked','checked');
                //alert('y');
            } 
            else 
            {
                $('.cb_tbl').removeAttr('checked');
                //alert('nnn');
            }    
            tbl_check()
        }
        function btn_del_show()
        {
            var qids=$('#qids').val();
            if(qids=='')
            {
                $('.btn_del').attr('disabled','disabled');
            }
            else
            {
                $('.btn_del').removeAttr('disabled');
            }
        }
         btn_del_show();
        function tbl_check()
        {
            var qid='';
            $('.cb_tbl').each(function () {
              if ($(this).is(':checked')) 
              {
                  if(qid!='')
                  {
                      qid=qid + ',' +$(this).val(); 
                  }
                  else
                  {
                      qid=$(this).val(); 
                  }
              }
            });
            $('#qids').val(qid);
             btn_del_show();
            // alert(qid);
        }
        $('.cb_tbl').change(function(){
            tbl_check();
             
        });
        $('.btn_load').click(function(){
            $(this).html(' <i class="fa fa-spinner fa-spin"></i>  Please wait');
             
        });
    </script>
        
@endsection

