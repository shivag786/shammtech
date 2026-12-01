<!doctype html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>OTP Email Verification</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
</head>

<body style="font-family: Arial, sans-serif; background-color: #f4f4f4; padding: 0; margin: 0;">
  <div class="container-sec" style="background-color: #ffffff; border-radius: 8px; padding: 20px; margin-top: 30px; box-shadow: 0px 0px 10px rgba(0, 0, 0, 0.1); max-width: 600px;">
    <div class="text-center">
      <div><i class="fas fa-lock otp-lock" style="color: #333; font-size: 80px;"></i></div>
      <div class="welcome-section" style="background: #144fa9db; padding: 30px; border-radius: 4px; color: #fff; font-size: 20px; margin: 20px 0px;">
        <div class="app-name" style="font-size: 30px; font-weight: 800; margin: 7px 0px;">
         Henry Classes
        </div>
        <div class="welcome-text" style="font-family: monospace;">
          Thanks for signing up!
        </div>

        <div class="verify-text" style="margin-top: 25px; font-size: 25px; letter-spacing: 3px;">
          Please Verify Your Email Address
        </div>
        <div class="email-icon">
          <i class="fas fa-envelope-open" style="font-size: 35px !important; color: #ffffff;"></i>
        </div>
      </div>
      <h2>Hello, <?=$user_name??'n/a'?></h2>
      <p>Your One-Time Password (OTP) for verification is:</p>
      <div class="otp-code" style="font-size: 24px; font-weight: bold; background-color: #f8f9fa; padding: 15px; text-align: center; border-radius: 8px; border: 1px dashed #007bff; color: #007bff;">
        <?=$otp??'123456'?>
      </div>
      <p class="mt-4" style="margin-top: 16px;">Please use this OTP to complete your verification. The OTP is valid for the next 10 minutes.</p>
      <a href="#" class="btn-verify" style="display: inline-block; padding: 10px 20px; color: #ffffff; background-color: #007bff; border-radius: 6px; text-decoration: none; font-weight: bold;">Verify Now</a>
    </div>
    <div class="footer-text" style="color: #6c757d; font-size: 14px; text-align: center; margin-top: 20px;">
      <p>If you did not request this OTP, please <a href="#" style="color: #007bff; text-decoration: none;">contact us</a> immediately.</p>
      <p>Thank you,<br>The [Your Company] Team</p>
    </div>
  </div>
</body>

</html>
