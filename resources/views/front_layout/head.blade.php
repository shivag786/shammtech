<meta charset="utf-8">
    <meta http-equiv="x-ua-compatible" content="ie=edge">
    <title>@yield('title')</title>
    <meta name="robots" content="noindex, follow" />
    <meta name="description" content="">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">


    <meta name="facebook-domain-verification" content="3s6g86huzzi809gj1hip5z3fta75le" />
    <link rel="shortcut icon" type="image/x-icon" href="{{url('/front_assets')}}/images/logo/logo_new.png">


    <link rel="stylesheet" href="{{url('/front_assets')}}/css/bootstrap.min.css">

    <link rel="stylesheet" href="{{url('/front_assets')}}/css/fontawesome.css">

    <link rel="stylesheet" href="{{url('/front_assets')}}/css/flaticon.css">

    <link rel="stylesheet" href="{{url('/front_assets')}}/css/pbminfotech-base-icons.css">

    <link rel="stylesheet" href="{{url('/front_assets')}}/css/swiper.min.css">

    <link rel="stylesheet" href="{{url('/front_assets')}}/css/magnific-popup.css">

    <link rel="stylesheet" href="{{url('/front_assets')}}/css/shortcode.css">

    <link rel="stylesheet" href="{{url('/front_assets')}}/css/demo-creative.css">

    <link rel="stylesheet" href="{{url('/front_assets')}}/css/base.css">

    <link rel="stylesheet" href="{{url('/front_assets')}}/css/style.css">

    <link rel="stylesheet" href="{{url('/front_assets')}}/css/responsive.css">
    <style>
        .bg-dark
        {
            background: black !important;
        }
        .pbmit-footer-logo {
    width: 85px;
    text-align: center;
    background: white;
    border-radius: 5px;
    padding: 6px;
}
.w_166_55 {
    width: 16rem;
    height: 100px;
    padding: 0 10px;
}
.w_166_55 img
{
    height: inherit;
    object-fit: contain;
}
.marquee-container {
            width: 100%;
            overflow: hidden;
            /* background: #222; */
            color: #fff;
            padding: 10px 0;
            white-space: nowrap;
            position: relative;
        }

        /* Flexbox for continuous scrolling */
        .marquee-content {
            display: flex;
            animation: marquee 20s linear infinite;
            min-width: 200%; /* Double width to create seamless effect */
        }

        /* Individual div styles */
        .marquee-content div1 {
            background: #ff5722;
            padding: 10px 20px;
            border-radius: 5px;
            font-size: 18px;
            margin-right: 5px; /* Small spacing */
        }
        .marquee-container:hover .marquee-content {
            animation-play-state: paused;
        }
        /* Keyframes for smooth scrolling */
        @keyframes marquee {
            from { transform: translateX(0%); }
            to { transform: translateX(-100%); } /* Move by half to make it seamless */
        }
.team_ch
{
    background: red;
    padding: 32px;
    border-radius: 50%;
    text-align: center;
    color: white;
    font-weight: 900;
    font-size: 39px;
    /* width: 90px;
    height: 90px; */
}
img.pbmit-main-logo {
    width: 100%;
}
.modal-dialog {
            max-width: 100%;
            margin: 0;
            height: 100%;
        }
        .modal-content {
            height: 100%;
            background: rgba(0, 0, 0, 0.9); /* Dark background for the modal */
        }
        .modal-body {
            height: 100%;
            display: flex;
            justify-content: center;
            align-items: center;
            position: relative;
        }
        #modalImage {
            max-height: 90%; /* Ensure image fits within the screen */
            max-width: 100%;
            object-fit: contain;
            border-radius: 10px;
        }
        #prevBtn {
            color: #fff;
        }
        #nextBtn {
           color: #fff;
        }
        .h-120 {
            height: 120px;
        }
        .over-hidden.p-2.mb-0 {
    overflow: auto;
    height: 110px;
}
.fs-12
{
    font-size: 12px;
}
.min-h-0
{
    min-height: unset;
}
        @media screen and (max-width: 480px) 
        {
            .h-120 {
            height: fit-content;
            }
            #prevBtn {
                color: #fff;
                position: absolute;
                top: 20%;
            }
            #nextBtn {
    color: #fff;
    bottom: 20%;
    position: absolute;
}
        }
    </style>