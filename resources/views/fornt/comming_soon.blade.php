@php
    $setting = DB::table('settings')->get();
@endphp
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Website Under Construction</title>
    <link rel="shortcut icon" href="{{url('/')}}/{{$setting[6]->value}}" type="image/x-icon">
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
            background-color: #f4f4f4;
            color: #333;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            text-align: center;
        }
        .container {
            background-color: #fff;
            padding: 40px;
            border-radius: 8px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            text-align: center;
        }
        h1 {
            font-size: 3em;
            margin-bottom: 20px;
        }
        p {
            font-size: 1.2em;
            margin-bottom: 20px;
        }
        .cta {
            margin-top: 20px;
            font-size: 1em;
            color: #007bff;
        }
        .cta a {
            text-decoration: none;
            color: #ff0000;
            font-weight: bold;
        }
        .cta a:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>

<div class="container">
    <div style="width: 100px; text-align: center;   margin: 0 auto;">
        <img src="{{url('/')}}/{{$setting[6]->value}}" alt="" style="width: 100%">
    </div>
    <h1>Website is under Contruction</h1>
    <p>Our website is under construction. We are working hard to bring you something amazing. Stay tuned!</p>
    <div class="cta">
        <p>Contact Us <a href="tel:{{$setting[3]->value}}">{{$setting[3]->value}}</a> and <a href="mailto:{{$setting[2]->value}}">{{$setting[2]->value}}</a> for updates.</p>
    </div>
    <div style="width: 100px; text-align: center;   margin: 0 auto;">
        <a href="{{url('/')}}/" style="
    text-decoration: none;
    background: blue;
    padding: 10px;
    border-radius: 5px;
    font-size: 1.2rem;
    color: white;
    font-weight: 600;
">Home</a>
    </div>
</div>

</body>
</html>
