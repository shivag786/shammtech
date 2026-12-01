@extends('layout_admin.main')

@section('template_title')
    Upload Question By Word File 
@endsection

@section('content')
<div class="data-table-area mg-b-15 " style="margin-top: 5.2rem;">
      <div class="container-fluid">
        <div class="row">
          <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
            <div class="sparkline13-list">
              <div class="sparkline13-hd">
                <div class="main-sparkline13-hd">
                  <h1><i class="fa fa-table"></i> Upload Question By MS Word File
                    <a href="{{$mainDomain}}/admin/scholarship-question" class="btn btn-primary  pull-right">
                           Back
                        </a>
                  </h1>
                  
                </div>
              </div>
              <div class="sparkline13-graph">
                <div class="datatable-dashv1-list custom-datatable-overright">
                  <section class="content">
                      
                      <hr>
                        <div class="row">
                            <div class="col-md-12">
                
                                @includeif('partials.errors')
                
                                <div class="serviced serviced-default">
                                    
                                    <div class="serviced-body">
                                        <form method="POST" action="{{ route('upload.word') }}"  role="form" enctype="multipart/form-data" class="up_form">
                                            @csrf
                
                                            @include('admin_front.word_file.form')
                
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </section>
                  
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>

@endsection
