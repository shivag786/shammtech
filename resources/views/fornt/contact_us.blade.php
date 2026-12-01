@extends('front_layout.main')
@section('title','Contact us')
@section('content')
@push('css_scr_link')
    <style>
        .pbmit-title-bar-content .pbmit-tbar-title
        {
            font-size: 30px;
        }
        tbody, td, tfoot, th, thead, tr {
    /* border-color: inherit; */
    border-style: solid;
    border-width: 1px;
    text-align: center;
}
.form-control
{
    margin-bottom: 10px;
}

    </style>
@endpush
@php 
     $setting = DB::table('settings')->get();
@endphp
        <div class="pbmit-title-bar-wrapper">
            <div class="container">
                <div class="pbmit-title-bar-content min-h-0 pt-3 pb-3">
                    <div class="pbmit-title-bar-content-inner">
                        <div class="pbmit-tbar">
                            <div class="pbmit-tbar-inner container">
                                <h4 class="pbmit-tbar-title">Contact us</h4>
                            </div>
                        </div>
    
                    </div>
                </div>
            </div>
        </div>

        <div class="page-content">

            <section class="contact-section-home1">
                <div class="container">
                    <div class="section-lg">
                        <div class="row">
                            <div class="col-md-5">
                                <div class="pbmit-heading-subheading">
                                    <h4 class="pbmit-subtitle-white">CONTACT WITH US</h4>
                                    <h2 class="pbmit-title">Feel free to get in touch with experts</h2>
                                    <div class="mt-2">Trusted by more than 4,200 customers</div>
                                </div>
                                <ul class="pbmit-social-links">
                                    <li class="pbmit-social-li pbmit-social-facebook ">
                                        <a href="{{$setting[13]->value??'#'}}" target="_blank">
                                            <span><i class="pbmit-base-icon-facebook-squared"></i></span>
                                        </a>
                                    </li>
                                    <li class="pbmit-social-li pbmit-social-twitter ">
                                        <a href="{{$setting[12]->value??'#'}}" target="_blank">
                                            <span><i class="pbmit-base-icon-twitter"></i></span>
                                        </a>
                                    </li>
                                    <li class="pbmit-social-li pbmit-social-instagram ">
                                        <a href="{{$setting[11]->value??'#'}}" target="_blank">
                                            <span><i class="pbmit-base-icon-instagram"></i></span>
                                        </a>
                                    </li>
                                    <li class="pbmit-social-li pbmit-social-youtube ">
                                        <a href="{{$setting[10]->value??'#'}}" target="_blank">
                                            <span><i class="pbmit-base-icon-youtube-play"></i></span>
                                        </a>
                                    </li>
                                </ul>
                            </div>
                            <div class="col-md-7 contact-left-section">
                                @if (Session::has('success'))
                                    <div class="alert alert-success">
                                        {{Session::get('success')}}
                                    </div>
                                @endif
                                @if (Session::has('error'))
                                    <div class="alert alert-danger">
                                        {{Session::get('error')}}
                                    </div>
                                @endif
                                <form action="{{URL::Current()}}" method="POST">
                                    @csrf
                                    <div class="row">
                                        <div class="col-lg-6 col-md-6">
                                            <input type="text" class="form-control" placeholder="Full Name"  name="name" value="{{ old('name')??''}}">
                                            <span class="text-danger">
                                                @error('name')
                                                    {{$message}}
                                                @enderror
                                            </span>
                                        </div>
                                        <div class="col-lg-6 col-md-6">
                                            <input type="text" class="form-control" name="mobile" placeholder="Mobile No" value="{{ old('mobile')??''}}">
                                            <span class="text-danger">
                                                @error('mobile')
                                                    {{$message}}
                                                @enderror
                                            </span>
                                        </div>
                                        <div class="col-lg-12 col-md-12">
                                            <input type="email" class="form-control" placeholder="Email Address" name="email" value="{{ old('email')??''}}">
                                            <span class="text-danger">
                                                @error('email')
                                                    {{$message}}
                                                @enderror
                                            </span>
                                        </div>
                                        <div class="col-lg-12 col-sm-12">
                                            <textarea class="form-control" name="message" rows="4" placeholder="Write Message">{{ old('message')??''}}</textarea>
                                            <span class="text-danger">
                                                @error('message')
                                                    {{$message}}
                                                @enderror
                                            </span>
                                        </div>
                                        <div class="col-lg-12 col-sm-12">
                                            <button href="#" class="pbmit-btn pbmit-btn-hover-secondary">
                                                <span>Send</span>
                                            </button>
                                        </div>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                    <div class="contact-section-home1-bottom">
                        <div class="row">
                            <div class="col-md-4">
                                <div class="pbmit-ihbox-style-20">
                                    <div class="pbmit-ihbox-box d-flex align-items-center">
                                        <div class="pbmit-ihbox-icon">
                                            <div class="pbmit-ihbox-icon-wrapper">
                                                <div class="pbmit-icon-wrapper pbmit-icon-type-icon">
                                                    <i class="pbmit-xido-icon pbmit-xido-icon-location"></i>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="pbmit-ihbox-contents">
                                            <div class="pbmit-heading-desc">Visit Our Store</div>
                                            <h2 class="pbmit-element-title">{{$setting[1]->value??'#'}}</h2>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="pbmit-ihbox-style-20">
                                    <div class="pbmit-ihbox-box d-flex align-items-center">
                                        <div class="pbmit-ihbox-icon">
                                            <div class="pbmit-ihbox-icon-wrapper">
                                                <div class="pbmit-icon-wrapper pbmit-icon-type-icon">
                                                    <i class="pbmit-xido-icon-email"></i>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="pbmit-ihbox-contents">
                                            <div class="pbmit-heading-desc">Send Email</div>
                                            <h2 class="pbmit-element-title"><a
                                                    href="mail:{{$setting[2]->value??'#'}}"
                                                    class="__cf_email__"
                                                    data-cfemail="{{$setting[2]->value??'#'}}">{{$setting[2]->value??'#'}}</a>
                                            </h2>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-4 d-none">
                                <div class="pbmit-ihbox-style-20">
                                    <div class="pbmit-ihbox-box d-flex align-items-center">
                                        <div class="pbmit-ihbox-icon">
                                            <div class="pbmit-ihbox-icon-wrapper">
                                                <div class="pbmit-icon-wrapper pbmit-icon-type-icon">
                                                    <i class="pbmit-xido-icon pbmit-xido-icon-call"></i>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="pbmit-ihbox-contents">
                                            <div class="pbmit-heading-desc">Call Anytime</div>
                                            <h2 class="pbmit-element-title"><a href="tel:{{$setting[3]->value??'#'}}">{{$setting[3]->value??'#'}}</a></h2>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </section>
            

        </div>
@endsection
@section('script')
<script>
     setTimeout(function() {
            $('.alert').remove();
        }, 5000);
</script>
@endsection