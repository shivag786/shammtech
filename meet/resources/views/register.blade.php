@php
$form_url=URL::Current();
$otp_config=DB::table('otp_less_config')->get();
@endphp
<!DOCTYPE html>
<html>
<head>
<meta name="viewport" content="width=device-width, initial-scale=1">
<!-- Add icon library -->
<title>{{$otp_config[0]->app_name}} Meeting Portal</title>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
<style>
body {font-family: Arial, Helvetica, sans-serif;
    text-align: -webkit-center;
}
* {box-sizing: border-box;}

.input-container {
  display: -ms-flexbox; /* IE10 */
  display: flex;
  width: 100%;
  margin-bottom: 15px;
}

.icon {
  padding: 10px;
  background: dodgerblue;
  color: white;
  min-width: 50px;
  text-align: center;
}

.input-field {
  width: 100%;
  padding: 10px;
  outline: none;
}

.input-field:focus {
  border: 2px solid dodgerblue;
}

/* Set a style for the submit button */
.btn {
  background-color: dodgerblue;
  color: white;
  padding: 15px 20px;
  border: none;
  cursor: pointer;
  width: 100%;
  opacity: 0.9;
}

.btn:hover {
  opacity: 1;
}
.alert-danger {
    color: #a94442;
    background-color: #f2dede;
    border-color: #ebccd1;
}
.alert {
    padding: 15px;
    margin-bottom: 20px;
    border: 1px solid transparent;
    border-radius: 4px;
        width: fit-content;
}
.alert-success {
    color: #3c763d;
    background-color: #dff0d8;
    border-color: #d6e9c6;
}
</style>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script id="otpless-sdk" type="text/javascript" data-appid="{{$otp_config[0]->app_id}}" src="https://otpless.com/v4/auth.js"></script>
</head>
<body>

<h2 style="text-align:center">{{$otp_config[0]->app_name}} Meeting Portal </h2>
  @if (Session::has('error'))
    	<div class="alert alert-danger fs-19" style="font-size: 16px;">Error - {{ Session::get('error') }}</div>
    @endif
     @if (Session::has('success'))
    	<div class="alert alert-success fs-19" style="font-size: 16px;">Error - {{ Session::get('success') }}</div>
    @endif
<form action="{{URL::Current()}}/" style="max-width:500px;margin:auto" method="POST">
  
 
  @csrf
  <div class="input-container">
    <div id="otpless-login-page"></div>
  </div>

 
</form>

</body>
<script>
    var pre_url="{{$pre_url}}";
    var curr_url="{{URL::Current()}}";
	function otpless(otplessUser) 
    {
        const token = otplessUser.token;
    // console.log('Token:', token);
    // console.log('User Details:', JSON.stringify(otplessUser));
    if(otplessUser.status=='SUCCESS')
    {
        // var mob=otplessUser.identities.identityValue??'n/a';
        location.assign("{{ $form_url }}?token="+token+"&pre_url="+pre_url+"&curr_url="+curr_url)
    }
    }
</script>
</html>
