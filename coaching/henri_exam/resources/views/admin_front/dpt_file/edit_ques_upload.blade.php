@extends('layout_admin.main')

@section('template_title')
    Upload Question By Word File 
@endsection

@section('content')
@push('css_or_link')
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/css/bootstrap.min.css">
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/js/bootstrap.min.js"></script>
    
    <link href="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote.min.js"></script>
    <style>
        textarea.form-control 
        {
            height: auto !important;
        }
        mo,mi,mn
        {
            font-size:17px;
        }
        
    </style>
    
    <style>
        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background-color: #f4f4f4;
        }
    
        .editor-container {
            border-radius: 5px;
            margin: auto;
            border: 1px solid #ddd3d3;;
            background-color: #fff;
        }
    
        .editor-header {
            background-color: #007bff;
            color: white;
            padding: 10px;
            text-align: center;
        }
    
        .editor {
            flex: 1;
            padding: 10px;
        }
    
        textarea {
            width: 100%;
            height: 100%;
            /* border: none; */
            resize: none;
            padding: 10px;
            font-size: 16px;
            box-sizing: border-box;
        }
    
        .editor-footer {
            background-color: #f1f1f1;
            padding: 10px;
            text-align: center;
        }
    
        button {
            padding: 10px 20px;
            margin: 5px;
            border: none;
            border-radius: 4px;
            background-color: #007bff;
            color: white;
            cursor: pointer;
        }
    
        button:hover {
            background-color: #0056b3;
        }
        .note-editable {
        min-height: 140px;
        }
    
        .tools 
        {
            padding: 5px;
            height: 115px;
            overflow-y: scroll;
        }
    
        .tools-items {
            border: 1px solid black;
            padding: 5px 12px;
            border-radius: 4px;
            cursor: pointer;
            width: fit-content;
            margin: 4px;
            display: inline-block;
        }
    
        .tools-items:hover {
            background: red;
            color: white;
        }
    
        .w-f {
            width: fit-content;
            border: 1px solid black;
            padding: 5px 12px;
            border-radius: 4px;
            cursor: pointer;
            width: fit-content;
            height: fit-content;
            margin: 4px;
        }
    
        .dialog-wrapper.hide {
            display: none !important;
        }
    
        .dialog-wrapper {
            position: fixed;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            background-color: rgba(0, 0, 0, 0.5);
            z-index: 9999;
            width: 100%;
            height: 100%;
            display: flex;
            justify-content: center;
            align-items: center;
        }
    
        .dialog {
            background-color: white;
            padding: 20px;
            border-radius: 8px;
            width: 400px;
            box-shadow: 0px 0px 20px rgba(0, 0, 0, 0.2);
        }
    
        .close-btn1 {
    
            background-color: #08091785;
            font-size: 23px;
            cursor: pointer;
            float: right;
            padding: 0px 10px;
            border-radius: 50%;
        }
    
        .dialog-title {
            color: #f38181;
        }
    
        .dialog-description {
            margin-top: 10px;
            color: #666;
        }
    
        .frac {
            display: inline-block;
            position: relative;
            vertical-align: middle;
            letter-spacing: 0.001em;
            text-align: center;
        }
    
        .frac>span {
            display: block;
            padding: 0.1em;
        }
    
        .frac span.bottom {
            border-top: thin solid black;
        }
    
        .frac span.symbol {
            display: none;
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
            left: -6px;
            border-right: 0px;
        }
    
        .matrix:after {
            right: -6px;
            border-left: 0px;
        }
    
        .matrix td {
            padding: 5px;
            text-align: center;
    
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
        }
        .sqrt {
            display: inline-block;
            border-top: 1px solid black;
            padding-left: 5px;
            margin-left: 5px;
            position: relative;
        }
        .sqrt::before {
            content: "√";
            position: absolute;
            left: -15px;
            top: -6px;
            font-size: 28px;
        }
        .brackets {
            display: inline-block;
            vertical-align: middle;
        }
        ul.nav.nav-pills {
        padding-left: 10px;
        padding-top: 15px;
    }
        .mt-3 {
    margin-top: 10px;
}
.toast-success,.toast-info,.toast-warning,.toast-error
{
    font-size:1.5rem;
}
.pl-2
{
        padding-left: 12px;
}
button#Btnback {
    background-color: red;
}
    </style>
    
@endpush
@php
     $ccid=$ques_lists->course_cat_id??0;
    $cid=$ques_lists->course_id??0;
    $subid =$ques_lists->subject_id??0;
    $chapid=$ques_lists->chapter_id??0;
    $vtid=$ques_lists->varient_type_id??0;
    $vvt=$ques_lists->varient_value??0;
    
     $opts=json_decode($ques_lists->options_name);
@endphp
<div class="data-table-area1 mg-b-15 " style="margin-top: 5.2rem;">
      <div class="container-fluid">
        <div class="row">
          <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
            <div class="sparkline13-list">
              <div class="sparkline13-hd">
                <div class="main-sparkline13-hd">
                  <h1><i class="fa fa-table"></i> {{$page_name1??"Create Questions"}} 
                    <a href="{{url('/')}}/dpt-upload-question-list" class="btn btn-primary  pull-right btn_load">
                           Back
                        </a>
                  </h1>
                  
                </div>
              </div>
              <div class="sparkline13-graph">
                <div class="datatable-dashv1-list custom-datatable-overright">
                    <form action="{{ URL::Current()}}" method="POST" enctype="multipart/form-data">
                  <section class="content">
                      <hr>
                      @if (Session::has('success'))
                        <div class="alert alert-success">{{ Session::get('success') }}</div>
                        @endif
                        @if (Session::has('error'))
                        <div class="alert alert-danger">{{ Session::get('error') }}</div>
                        @endif
                        
                        <div class="row">
                            <div class="col-md-12">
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
                                            
                                                
                                        </div>
                                
                                    </div>
                                </div>
                                <div class="col-12">
                                    <label >Enter Question</label><br>
                                </div>
                                <div class="editor-container container1">
                                    
                                    @php
                                        $tool_type = DB::table('editor_tools')->where('status',1)->get()->groupBy('type');
                                    @endphp
                                    
                                        <div class="container1">
                                        
                                        {{-- <div class="w-f pre_tools1 model1" data-value="ab<sup>2</sup> + bx + c" data-txt="textArea">
                                            
                                        </div> --}}
                                        <ul class="nav nav-pills">
                                            @foreach ($tool_type as $t_n => $type)
                                                <li class="active1"><a data-toggle="pill" href="#{{ str_replace(' ','_',$t_n) }}">{{ $t_n }}</a></li>
                                            @endforeach
                                            
                                            {{-- <li><a data-toggle="pill" href="#menu2">Menu 2</a></li> --}}
                                            <li><a data-toggle="pill" href="#menu3">Define Equation</a></li>
                                        </ul>
                            
                                        <div class="tab-content">
                                            @foreach ($tool_type as $t_n => $type)
                                                <div id="{{ str_replace(' ','_',$t_n) }}" class="act1 tab-pane fade in ">
                                                    <hr>
                                                    @if($type[0]->symbol=='Same')
                                                    
                                                    <div class="tools" style="display: flex;">
                                                    @else
                                                    <div class="tools" >
                                                    @endif
                                                        @foreach ($type as $k => $t_item)
                                                            @if($t_item->symbol=='Same')
                                                                <div class="w-f rr pre_tools" data-value="{!! $t_item->name !!}" data-txt="textArea"
                                                                    title="{!! $t_item->name !!}">{!! $t_item->code !!}
                                                                </div>
                                                            @else
                                                                <div class="tools-items" data-value="{!! $t_item->code !!}" data-txt="textArea"
                                                                    title="{!! $t_item->name !!}">{!! $t_item->code !!}
                                                                </div>
                                                            @endif
                                                        @endforeach
                            
                            
                                                    </div>
                                                </div>
                                            @endforeach
                            
                                            <div id="menu3" class="tab-pane fade in">
                                                <hr>
                                                <div class="tools" style="display: flex;">
                                                    <div class="w-f pre_tools" data-value="ab<sup>2</sup> + bx + c" data-txt="textArea" >ab<sup>2</sup> + bx + c</div>
                                                    <div class="w-f pre_tools" data-txt="textArea">1
                                                        <div class="frac">
                                                            <span>1</span>
                                                            <span class="symbol">/</span>
                                                            <span class="bottom">2</span>
                            
                                                        </div>&nbsp;
                                                    </div>
                            
                                                    <div class="w-f pre_tools" data-txt="textArea">
                                                        <div class="mat">
                                                            <table class="w3-large">
                                                                <tbody>
                                                                    <tr>
                                                                        <td>C =&nbsp;&nbsp;</td>
                                                                        <td>
                                                                            <table class="matrix">
                                                                                <tbody>
                                                                                    <tr>
                                                                                        <td>1</td>
                                                                                        <td>1</td>
                                                                                        <td>1</td>                                                        
                                                                                    </tr>
                                                                                    <tr>
                                                                                        <td>1</td>
                                                                                        <td>1</td>
                                                                                        <td>1</td>                                                        
                                                                                    </tr>
                                                                                    <tr>
                                                                                        <td>1</td>
                                                                                        <td>1</td>
                                                                                        <td>1</td>                                                        
                                                                                    </tr>
                                            
                                                                                </tbody>
                                                                            </table>
                                                                        </td>
                                                                    </tr>
                                                                </tbody>
                                                            </table>
                                                            
                                                        </div>
                                                        
                                                    </div>
                            
                                                    <div class="w-f pre_tools" data-txt="textArea">
                                                        <div class="formula">
                                                            <div class="fraction">
                                                                <span>-b ± <span class="sqrt">(b² - 4ac)</span></span>            
                                                                <span>2a</span>            
                                                            </div>
                                                        </div>
                                                        &nbsp;
                                                    </div>
                                                </div>
                                            </div>
                            
                                        </div>
                                    </div>
                                    
                                        @csrf
                                        
                                        <div class="editor">
                            
                            
                            
                                            <textarea id="textArea" name="ques" placeholder="Start typing here...">{{$ques_lists->question_name}}</textarea>
                            
                                        </div>
                                        <div class="col-12 pl-2 options_show">
                                            <label >Option 1</label><br>
                                        </div>
                                        <div class="container1 options_show">
                                        
                                            
                                            <ul class="nav nav-pills">
                                                @foreach ($tool_type as $t_n => $type)
                                                    <li class="active1"><a data-toggle="pill" href="#q1{{ str_replace(' ','_',$t_n) }}">{{ $t_n }}</a></li>
                                                @endforeach
                                                
                                                {{-- <li><a data-toggle="pill" href="#menu2">Menu 2</a></li> --}}
                                                <li><a data-toggle="pill" href="#q1menu3">Define Equation</a></li>
                                            </ul>
                                
                                            <div class="tab-content">
                                                @foreach ($tool_type as $t_n => $type)
                                                    <div id="q1{{ str_replace(' ','_',$t_n) }}" class="act1 tab-pane fade in ">
                                                        <hr>
                                                        @if($type[0]->symbol=='Same')
                                                    
                                                        <div class="tools" style="display: flex;">
                                                        @else
                                                        <div class="tools" >
                                                        @endif
                                                            @foreach ($type as $k => $t_item)
                                                                @if($t_item->symbol=='Same')
                                                                    <div class="w-f rr pre_tools" data-value="{!! $t_item->name !!}" data-txt="textArea1"
                                                                        title="{!! $t_item->name !!}">{!! $t_item->code !!}
                                                                    </div>
                                                                @else
                                                                    <div class="tools-items" data-value="{!! $t_item->code !!}" data-txt="textArea1"
                                                                        title="{!! $t_item->name !!}">{!! $t_item->code !!}
                                                                    </div>
                                                                @endif
                                                            @endforeach
                                
                                
                                                        </div>
                                                    </div>
                                                @endforeach
                                
                                                <div id="q1menu3" class="tab-pane fade in">
                                                    <hr>
                                                    <div class="tools" style="display: flex;">
                                                        <div class="w-f pre_tools" data-value="ab<sup>2</sup> + bx + c" data-txt="textArea1">ab<sup>2</sup> + bx + c</div>
                                                        <div class="w-f pre_tools" data-txt="textArea1">1
                                                            <div class="frac">
                                                                <span>1</span>
                                                                <span class="symbol">/</span>
                                                                <span class="bottom">2</span>
                                
                                                            </div>&nbsp;
                                                        </div>
                                
                                                        <div class="w-f pre_tools" data-txt="textArea1">
                                                            <div class="mat">
                                                                <table class="w3-large">
                                                                    <tbody>
                                                                        <tr>
                                                                            <td>C =&nbsp;&nbsp;</td>
                                                                            <td>
                                                                                <table class="matrix">
                                                                                    <tbody>
                                                                                        <tr>
                                                                                            <td>1</td>
                                                                                            <td>1</td>
                                                                                            <td>1</td>                                                        
                                                                                        </tr>
                                                                                        <tr>
                                                                                            <td>1</td>
                                                                                            <td>1</td>
                                                                                            <td>1</td>                                                        
                                                                                        </tr>
                                                                                        <tr>
                                                                                            <td>1</td>
                                                                                            <td>1</td>
                                                                                            <td>1</td>                                                        
                                                                                        </tr>
                                                
                                                                                    </tbody>
                                                                                </table>
                                                                            </td>
                                                                        </tr>
                                                                    </tbody>
                                                                </table>
                                                                
                                                            </div>
                                                            
                                                        </div>
                                
                                                        <div class="w-f pre_tools" data-txt="textArea1">
                                                            <div class="formula">
                                                                <div class="fraction">
                                                                    <span>-b ± <span class="sqrt">(b² - 4ac)</span></span>            
                                                                    <span>2a</span>            
                                                                </div>
                                                            </div>
                                                            &nbsp;
                                                        </div>
                                                    </div>
                                                </div>
                                
                                            </div>
                                        </div>
                                    
                                        
                                        <div class="editor options_show">
                            
                            
                            
                                            <textarea id="textArea1" name="opt1" placeholder="Start typing here...">{{$opts->opt1}}</textarea>
                            
                                        </div>
                                        
                                        <div class="col-12 pl-2 options_show">
                                            <label >Option 2</label><br>
                                        </div>
                                        <div class="container1 options_show">
                                        
                                            
                                            <ul class="nav nav-pills">
                                                @foreach ($tool_type as $t_n => $type)
                                                    <li class="active1"><a data-toggle="pill" href="#q2{{ str_replace(' ','_',$t_n) }}">{{ $t_n }}</a></li>
                                                @endforeach
                                                
                                                {{-- <li><a data-toggle="pill" href="#menu2">Menu 2</a></li> --}}
                                                <li><a data-toggle="pill" href="#q2menu3">Define Equation</a></li>
                                            </ul>
                                
                                            <div class="tab-content">
                                                @foreach ($tool_type as $t_n => $type)
                                                    <div id="q2{{ str_replace(' ','_',$t_n) }}" class="act1 tab-pane fade in ">
                                                        <hr>
                                                        @if($type[0]->symbol=='Same')
                                                        
                                                        <div class="tools" style="display: flex;">
                                                        @else
                                                        <div class="tools" >
                                                        @endif
                                                            @foreach ($type as $k => $t_item)
                                                                @if($t_item->symbol=='Same')
                                                                    <div class="w-f rr pre_tools" data-value="{!! $t_item->name !!}" data-txt="textArea2"
                                                                        title="{!! $t_item->name !!}">{!! $t_item->code !!}
                                                                    </div>
                                                                @else
                                                                    <div class="tools-items" data-value="{!! $t_item->code !!}" data-txt="textArea2"
                                                                        title="{!! $t_item->name !!}">{!! $t_item->code !!}
                                                                    </div>
                                                                @endif
                                                            @endforeach
                                
                                
                                                        </div>
                                                    </div>
                                                @endforeach
                                
                                                <div id="q2menu3" class="tab-pane fade in">
                                                    <hr>
                                                    <div class="tools" style="display: flex;">
                                                        <div class="w-f pre_tools" data-value="ab<sup>2</sup> + bx + c" data-txt="textArea2">ab<sup>2</sup> + bx + c</div>
                                                        <div class="w-f pre_tools" data-txt="textArea2">1
                                                            <div class="frac">
                                                                <span>1</span>
                                                                <span class="symbol">/</span>
                                                                <span class="bottom">2</span>
                                
                                                            </div>&nbsp;
                                                        </div>
                                
                                                        <div class="w-f pre_tools" data-txt="textArea2">
                                                            <div class="mat">
                                                                <table class="w3-large">
                                                                    <tbody>
                                                                        <tr>
                                                                            <td>C =&nbsp;&nbsp;</td>
                                                                            <td>
                                                                                <table class="matrix">
                                                                                    <tbody>
                                                                                        <tr>
                                                                                            <td>1</td>
                                                                                            <td>1</td>
                                                                                            <td>1</td>                                                        
                                                                                        </tr>
                                                                                        <tr>
                                                                                            <td>1</td>
                                                                                            <td>1</td>
                                                                                            <td>1</td>                                                        
                                                                                        </tr>
                                                                                        <tr>
                                                                                            <td>1</td>
                                                                                            <td>1</td>
                                                                                            <td>1</td>                                                        
                                                                                        </tr>
                                                
                                                                                    </tbody>
                                                                                </table>
                                                                            </td>
                                                                        </tr>
                                                                    </tbody>
                                                                </table>
                                                                
                                                            </div>
                                                            
                                                        </div>
                                
                                                        <div class="w-f pre_tools" data-txt="textArea2">
                                                            <div class="formula">
                                                                <div class="fraction">
                                                                    <span>-b ± <span class="sqrt">(b² - 4ac)</span></span>            
                                                                    <span>2a</span>            
                                                                </div>
                                                            </div>
                                                            &nbsp;
                                                        </div>
                                                    </div>
                                                </div>
                                
                                            </div>
                                        </div>
                                    
                                        
                                        <div class="editor options_show">
                            
                            
                            
                                            <textarea id="textArea2" name="opt2" placeholder="Start typing here...">{{$opts->opt2}}</textarea>
                            
                                        </div>
                                        
                                        <div class="col-12 pl-2 options_show">
                                            <label >Option 3</label><br>
                                        </div>
                                        <div class="container1 options_show">
                                        
                                            
                                            <ul class="nav nav-pills">
                                                @foreach ($tool_type as $t_n => $type)
                                                    <li class="active1"><a data-toggle="pill" href="#q3{{ str_replace(' ','_',$t_n) }}">{{ $t_n }}</a></li>
                                                @endforeach
                                                
                                                {{-- <li><a data-toggle="pill" href="#menu2">Menu 2</a></li> --}}
                                                <li><a data-toggle="pill" href="#q3menu3">Define Equation</a></li>
                                            </ul>
                                
                                            <div class="tab-content">
                                                @foreach ($tool_type as $t_n => $type)
                                                    <div id="q3{{ str_replace(' ','_',$t_n) }}" class="act1 tab-pane fade in ">
                                                        <hr>
                                                        @if($type[0]->symbol=='Same')
                                                    
                                                        <div class="tools" style="display: flex;">
                                                        @else
                                                        <div class="tools" >
                                                        @endif
                                                            @foreach ($type as $k => $t_item)
                                                                @if($t_item->symbol=='Same')
                                                                    <div class="w-f rr pre_tools" data-value="{!! $t_item->name !!}" data-txt="textArea3"
                                                                        title="{!! $t_item->name !!}">{!! $t_item->code !!}
                                                                    </div>
                                                                @else
                                                                    <div class="tools-items" data-value="{!! $t_item->code !!}" data-txt="textArea3"
                                                                        title="{!! $t_item->name !!}">{!! $t_item->code !!}
                                                                    </div>
                                                                @endif
                                                            @endforeach
                                
                                
                                                        </div>
                                                    </div>
                                                @endforeach
                                
                                                <div id="q3menu3" class="tab-pane fade in">
                                                    <hr>
                                                    <div class="tools" style="display: flex;">
                                                        <div class="w-f pre_tools" data-value="ab<sup>2</sup> + bx + c" data-txt="textArea3">ab<sup>2</sup> + bx + c</div>
                                                        <div class="w-f pre_tools" data-value="1" data-txt="textArea3">1
                                                            <div class="frac">
                                                                <span>1</span>
                                                                <span class="symbol">/</span>
                                                                <span class="bottom">2</span>
                                
                                                            </div>&nbsp;
                                                        </div>
                                
                                                        <div class="w-f pre_tools" data-txt="textArea3">
                                                            <div class="mat">
                                                                <table class="w3-large">
                                                                    <tbody>
                                                                        <tr>
                                                                            <td>C =&nbsp;&nbsp;</td>
                                                                            <td>
                                                                                <table class="matrix">
                                                                                    <tbody>
                                                                                        <tr>
                                                                                            <td>1</td>
                                                                                            <td>1</td>
                                                                                            <td>1</td>                                                        
                                                                                        </tr>
                                                                                        <tr>
                                                                                            <td>1</td>
                                                                                            <td>1</td>
                                                                                            <td>1</td>                                                        
                                                                                        </tr>
                                                                                        <tr>
                                                                                            <td>1</td>
                                                                                            <td>1</td>
                                                                                            <td>1</td>                                                        
                                                                                        </tr>
                                                
                                                                                    </tbody>
                                                                                </table>
                                                                            </td>
                                                                        </tr>
                                                                    </tbody>
                                                                </table>
                                                                
                                                            </div>
                                                            
                                                        </div>
                                
                                                        <div class="w-f pre_tools" data-txt="textArea3">
                                                            <div class="formula">
                                                                <div class="fraction">
                                                                    <span>-b ± <span class="sqrt">(b² - 4ac)</span></span>            
                                                                    <span>2a</span>            
                                                                </div>
                                                            </div>
                                                            &nbsp;
                                                        </div>
                                                    </div>
                                                </div>
                                
                                            </div>
                                        </div>
                                    
                                        
                                        <div class="editor options_show">
                            
                            
                            
                                            <textarea id="textArea3" name="opt3" placeholder="Start typing here...">{{$opts->opt3}}</textarea>
                            
                                        </div>
                                        <div class="col-12 pl-2 options_show">
                                            <label >Option 4</label><br>
                                        </div>
                                        <div class="container1 options_show">
                                        
                                            
                                            <ul class="nav nav-pills">
                                                @foreach ($tool_type as $t_n => $type)
                                                    <li class="active1"><a data-toggle="pill" href="#q4{{ str_replace(' ','_',$t_n) }}">{{ $t_n }}</a></li>
                                                @endforeach
                                                
                                                {{-- <li><a data-toggle="pill" href="#menu2">Menu 2</a></li> --}}
                                                <li><a data-toggle="pill" href="#q4menu3">Define Equation</a></li>
                                            </ul>
                                
                                            <div class="tab-content">
                                                @foreach ($tool_type as $t_n => $type)
                                                    <div id="q4{{ str_replace(' ','_',$t_n) }}" class="act1 tab-pane fade in ">
                                                        <hr>
                                                        @if($type[0]->symbol=='Same')
                                                        
                                                        <div class="tools" style="display: flex;">
                                                        @else
                                                        <div class="tools" >
                                                        @endif
                                                            @foreach ($type as $k => $t_item)
                                                                @if($t_item->symbol=='Same')
                                                                    <div class="w-f rr pre_tools" data-value="{!! $t_item->name !!}" data-txt="textArea4"
                                                                        title="{!! $t_item->name !!}">{!! $t_item->code !!}
                                                                    </div>
                                                                @else
                                                                    <div class="tools-items" data-value="{!! $t_item->code !!}" data-txt="textArea4"
                                                                        title="{!! $t_item->name !!}">{!! $t_item->code !!}
                                                                    </div>
                                                                @endif
                                                            @endforeach
                                
                                
                                                        </div>
                                                    </div>
                                                @endforeach
                                
                                                <div id="q4menu3" class="tab-pane fade in">
                                                    <hr>
                                                    <div class="tools" style="display: flex;">
                                                        <div class="w-f pre_tools" data-value="ab<sup>2</sup> + bx + c" data-txt="textArea4">ab<sup>2</sup> + bx + c</div>
                                                        <div class="w-f pre_tools" data-value="1" data-txt="textArea4">1
                                                            <div class="frac">
                                                                <span>1</span>
                                                                <span class="symbol">/</span>
                                                                <span class="bottom">2</span>
                                
                                                            </div>&nbsp;
                                                        </div>
                                
                                                        <div class="w-f pre_tools" data-txt="textArea4">
                                                            <div class="mat">
                                                                <table class="w3-large">
                                                                    <tbody>
                                                                        <tr>
                                                                            <td>C =&nbsp;&nbsp;</td>
                                                                            <td>
                                                                                <table class="matrix">
                                                                                    <tbody>
                                                                                        <tr>
                                                                                            <td>1</td>
                                                                                            <td>1</td>
                                                                                            <td>1</td>                                                        
                                                                                        </tr>
                                                                                        <tr>
                                                                                            <td>1</td>
                                                                                            <td>1</td>
                                                                                            <td>1</td>                                                        
                                                                                        </tr>
                                                                                        <tr>
                                                                                            <td>1</td>
                                                                                            <td>1</td>
                                                                                            <td>1</td>                                                        
                                                                                        </tr>
                                                
                                                                                    </tbody>
                                                                                </table>
                                                                            </td>
                                                                        </tr>
                                                                    </tbody>
                                                                </table>
                                                                
                                                            </div>
                                                            
                                                        </div>
                                
                                                        <div class="w-f pre_tools" data-txt="textArea4">
                                                            <div class="formula">
                                                                <div class="fraction">
                                                                    <span>-b ± <span class="sqrt">(b² - 4ac)</span></span>            
                                                                    <span>2a</span>            
                                                                </div>
                                                            </div>
                                                            &nbsp;
                                                        </div>
                                                    </div>
                                                </div>
                                
                                            </div>
                                        </div>
                                    
                                        
                                        <div class="editor options_show">
                            
                                            <textarea id="textArea4" name="opt4" placeholder="Start typing here...">{{$opts->opt4}}</textarea>
                            
                                        </div>
                                        
                                        <div class="col-12 pl-2">
                                            <label >Solution ( For showing in Answer Key )</label><br>
                                        </div>
                                        <div class="container1">
                                        
                                            
                                            <ul class="nav nav-pills">
                                                @foreach ($tool_type as $t_n => $type)
                                                    <li class="active1"><a data-toggle="pill" href="#q5{{ str_replace(' ','_',$t_n) }}">{{ $t_n }}</a></li>
                                                @endforeach
                                                
                                                <li><a data-toggle="pill" href="#q5menu3">Define Equation</a></li>
                                            </ul>
                                
                                            <div class="tab-content">
                                                @foreach ($tool_type as $t_n => $type)
                                                    <div id="q5{{ str_replace(' ','_',$t_n) }}" class="act1 tab-pane fade in ">
                                                        <hr>
                                                        @if($type[0]->symbol=='Same')
                                                        
                                                        <div class="tools" style="display: flex;">
                                                        @else
                                                        <div class="tools" >
                                                        @endif
                                                            @foreach ($type as $k => $t_item)
                                                                @if($t_item->symbol=='Same')
                                                                    <div class="w-f rr pre_tools" data-value="{!! $t_item->name !!}" data-txt="textArea5"
                                                                        title="{!! $t_item->name !!}">{!! $t_item->code !!}
                                                                    </div>
                                                                @else
                                                                    <div class="tools-items" data-value="{!! $t_item->code !!}" data-txt="textArea5"
                                                                        title="{!! $t_item->name !!}">{!! $t_item->code !!}
                                                                    </div>
                                                                @endif
                                                            @endforeach
                                
                                
                                                        </div>
                                                    </div>
                                                @endforeach
                                
                                                <div id="q5menu3" class="tab-pane fade in">
                                                    <hr>
                                                    <div class="tools" style="display: flex;">
                                                        <div class="w-f pre_tools" data-value="ab<sup>2</sup> + bx + c" data-txt="textArea5">ab<sup>2</sup> + bx + c</div>
                                                        <div class="w-f pre_tools" data-value="1" data-txt="textArea5">1
                                                            <div class="frac">
                                                                <span>1</span>
                                                                <span class="symbol">/</span>
                                                                <span class="bottom">2</span>
                                
                                                            </div>&nbsp;
                                                        </div>
                                
                                                        <div class="w-f pre_tools" data-txt="textArea5">
                                                            <div class="mat">
                                                                <table class="w3-large">
                                                                    <tbody>
                                                                        <tr>
                                                                            <td>C =&nbsp;&nbsp;</td>
                                                                            <td>
                                                                                <table class="matrix">
                                                                                    <tbody>
                                                                                        <tr>
                                                                                            <td>1</td>
                                                                                            <td>1</td>
                                                                                            <td>1</td>                                                        
                                                                                        </tr>
                                                                                        <tr>
                                                                                            <td>1</td>
                                                                                            <td>1</td>
                                                                                            <td>1</td>                                                        
                                                                                        </tr>
                                                                                        <tr>
                                                                                            <td>1</td>
                                                                                            <td>1</td>
                                                                                            <td>1</td>                                                        
                                                                                        </tr>
                                                
                                                                                    </tbody>
                                                                                </table>
                                                                            </td>
                                                                        </tr>
                                                                    </tbody>
                                                                </table>
                                                                
                                                            </div>
                                                            
                                                        </div>
                                
                                                        <div class="w-f pre_tools" data-txt="textArea5">
                                                            <div class="formula">
                                                                <div class="fraction">
                                                                    <span>-b ± <span class="sqrt">(b² - 4ac)</span></span>            
                                                                    <span>2a</span>            
                                                                </div>
                                                            </div>
                                                            &nbsp;
                                                        </div>
                                                    </div>
                                                </div>
                                
                                            </div>
                                        </div>
                                    
                                        
                                        <div class="editor">
                            
                            
                            
                                            <textarea id="textArea5" name="sol_img" placeholder="Start typing here...">{{$ques_lists->solutions_img}}</textarea>
                            
                                        </div>
                                        
                                        <div class="col-md-6 options_show">
                                            <label class="h5-1 mt-3">Correct Answer</label>
                                            <select  class="form-control" name="ans" id="ans"  required>
                                                <option value="opt1"  <?=($ques_lists->answer=='$opt1' || $ques_lists->answer=='Ans: A') ?'selected' : 'll' ?> >Option 1 </option>
                                                <option value="opt2"  <?=($ques_lists->answer=='$opt2' || $ques_lists->answer=='Ans: B') ? 'selected' : '' ?>  >Option 2 </option>
                                                <option value="opt3"  <?=($ques_lists->answer=='$opt3' || $ques_lists->answer=='Ans: C') ? 'selected' : '' ?> >Option 3 </option>
                                                <option value="opt4"  <?=($ques_lists->answer=='$opt4' || $ques_lists->answer=='Ans: D') ? 'selected' : '' ?>  >Option 4 </option>
                                            </select>
                                        </div>
                                        <div class="col-md-12">
                                            <label class="h5-1 mt-3">Solution ( For checking )</label>
                                            <textarea class="form-control solu1 editortext6" name="solu" placeholder="You have multiple answers then enter with comma seperated Ex: ans1,ans2,ans3,ans4">{{$ques_lists->solutions}}</textarea>
                                        </div>
                                        <footer class="editor-footer col-md-12 mt-3">
                                            <button id="saveBtn" type="submit" name="s" class="btn_load">Update</button>
                                             <button id="Btnback" type="button" name="sback" class="btn_load">Back</button>
                            
                                        </footer>
                                        
                                    <!--</form>-->
                                </div>
                            
                            
                                <div class="dialog-wrapper hide" id="myModal">
                                    <div class="dialog">
                                        <button class="close-btn1 float-right">×</button>
                                        <h4 class="dialog-title">Equation </h4>
                                        <hr>
                            
                                        <div class="w-f pre_tools" data-value="ab<sup>2</sup> + bx + c">ab<sup>2</sup> + bx + c</div>
                                        <div class="w-f pre_tools" data-value="1">1
                                            <div class="frac">
                                                <span>1</span>
                                                <span class="symbol">/</span>
                                                <span class="bottom">2</span>
                            
                                            </div>&nbsp;
                                        </div>
                                        <hr>
                                        <ul>Note : Update this equation automatic add.</ul>
                                    </div>
                                </div>
                            
                            </div>
                        </div>
                    </section>
                  </form>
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
        
        $('#varient_value').change(function(){
            var type=$(this).val();
           $('.options_show').addClass('d-none');
           $('.'+type+'_show').removeClass('d-none');
        });
    </script>
    @if($errors)
        @foreach ($errors->all() as $error)
            <script>
                 toastr.error('{{ $error }}');
            </script>
            
        @endforeach
    @endif
@endsection
@section('script')
<script src="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote.min.js"></script>
<script>
    $(document).ready(function() {
        $('#textArea').summernote({
          placeholder: 'Enter Question here...',
        
        });
        $('#textArea1').summernote({
          placeholder: 'Enetr option 1 here...'
        });
        $('#textArea2').summernote({
          placeholder: 'Enetr option 2 here...'
        });
        $('#textArea3').summernote({
          placeholder: 'Enetr option 3 here...'
        });
        $('#textArea4').summernote({
          placeholder: 'Enetr option 3 here...'
        });
        $('#textArea5').summernote({
          placeholder: 'Enetr Solution for showing Answer Key here...',
          
        });
    });
    $(".tools-items").click(function() {
        var t_val = $(this).attr('data-value');
        var t_txt = $(this).attr('data-txt');
        //alert(t_val);
        
        //alert(old_data)
        tool_value(t_txt,t_val);
        
    });
    
    function tool_value(editor_id,t_val)
    {
        var old_data = $('#'+editor_id).val();
        $('#'+editor_id).val(old_data + t_val);

        executeCode(editor_id);
        $('#'+editor_id).summernote('code', old_data + t_val);

        $('#'+editor_id).focus();
    }
    // $('.active1').first().addClass('active');
    // $('.act1').first().addClass('active');


    $(".pre_tools").click(function() {
        var t_val = $(this).attr('data-value')??'none';
        var t_html = $(this).html();
        var t_html1 = $(this).text();
        if (t_html == '') {
            $(this).html(t_val);
        }
        var t_txt = $(this).attr('data-txt');
        tool_value(t_txt,t_html);
    });

    function executeCode(edi) {
        // Get the HTML code from the textarea
        const code = document.getElementById(edi).value;

        // Create a temporary container to parse and render the HTML code
        const tempDiv = document.createElement('div');
        tempDiv.innerHTML = code;


        // Get the rendered HTML as text
        const renderedText = tempDiv.innerText || tempDiv.textContent;

        var renderedText1 = renderedText.replace('/</g', "&lt;");
        renderedText1 = renderedText1.replace('/>/g', "&gt;");

        // Set the text of the textarea to the rendered HTML
        document.getElementById(edi).value = renderedText;
    }


    $(".model1").click(function() {

        $('#myModal').removeClass('hide');

    });
    $(".close-btn1").click(function() {

        $('#myModal').addClass('hide');

    });
    $('.btn_load').click(function(){
        $(this).html(' <i class="fa fa-spinner fa-spin"></i>  Please wait');
         
    });
    $('#Btnback').click(function(){
        var urll="{{url('/')}}/dpt-upload-question-list";
        // alert(urll);
        location.assign(urll);
         
    });
    
</script>

    @if(isset($vvt))
    <script>
         $('.options_show').addClass('d-none');
            $(".<?=$vvt?>_show").removeClass('d-none');
    </script>
@endif
@endsection