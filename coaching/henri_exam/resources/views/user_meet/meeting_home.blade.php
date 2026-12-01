<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Video Meet </title>
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@300;400;500;700&display=swap" rel="stylesheet">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Roboto', sans-serif;
        }
        body {
            background-color: #f8f9fa;
        }
        .navbar {
            display: flex;
            justify-content: space-between;
            padding: 15px 30px;
            align-items: center;
            background: white;
            box-shadow: 0px 2px 5px rgba(0, 0, 0, 0.1);
        }
        .navbar .logo {
            font-size: 22px;
            font-weight: 500;
            color: #1a73e8;
        }
        .navbar .time {
            font-size: 14px;
            color: gray;
        }
        .container {
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            height: 80vh;
            text-align: center;
        }
        .container h1 {
            font-size: 28px;
            margin-bottom: 10px;
        }
        .container p {
            font-size: 16px;
            color: gray;
            margin-bottom: 20px;
        }
        .button {
            display: inline-block;
            padding: 12px 20px;
            background: #1a73e8;
            color: white;
            text-decoration: none;
            border-radius: 5px;
            font-size: 16px;
            font-weight: 500;
        }
        .input-container {
            display: flex;
            gap: 10px;
            margin-top: 15px;
        }
        .input-box {
            padding: 10px;
            border: 1px solid #ccc;
            border-radius: 5px;
            width: 250px;
        }
        .join-btn {
            padding: 10px 15px;
            background: #1a73e8;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 16px;
        }
        .join-btn.disabled
        {
            background: gray;
            cursor: not-allowed;
            opacity: 0.5;
             
        }
    </style>
</head>
@php
date_default_timezone_set('Asia/Calcutta'); 
@endphp
<body>
    <div class="navbar">
        <div class="logo">Video Meet</div>
        <div class="time">{{date('h:s A  •  D,  M  d')}}</div>
    </div>
    
    <div class="container">
        <h1>Video calls and meetings for everyone</h1>
        <p>Connect, collaborate, and celebrate from anywhere with Video Meet </p>
        <a href="{{url('/')}}/create/{{$mid}}" class="button">New Meeting</a>
        <div class="input-container">
            <input type="text" class="input-box meetid" placeholder="Enter a code ">
            <button class="join-btn">Join</button>
        </div>
    </div>
</body>
<script>
    join_btn_chk();
    function join_btn_chk()
    {
        var id=$('.meetid').val();
        if(!id)
        {
            $('.join-btn').attr('disabled','disabled');
            $('.join-btn').addClass('disabled');
        }
        else
        {
            $('.join-btn').removeAttr('disabled','disabled');
            $('.join-btn').removeClass('disabled');
        }
    }
    $('.meetid').change(function(){
        join_btn_chk();
    });
    $('.meetid').keypress(function(){
        join_btn_chk();
    });
    $('.meetid').keyup(function(){
        join_btn_chk();
    });
    $('.meetid').blur(function(){
        join_btn_chk();
    });
    $('.join-btn').click(function(){
        var id=$('.meetid').val();
        location.assign("{{url('/')}}/join/"+id);
    });
</script>
</html>
