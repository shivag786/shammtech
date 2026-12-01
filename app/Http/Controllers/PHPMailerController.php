<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;
use Illuminate\Support\Facades\DB;

class PHPMailerController extends Controller {

    // =============== [ Email ] ===================
    public function email() {
        // dd('d');
         $data=['user_name'=>$request->name??'ddd','email' => $request->email??'test123@gmail.com','password' => '232323' ];
            $email=$request->email??'test123@gmail.com';
            $subject='Registration';
            $view='mail.user_register';
            $details=$data;
            $result = (new PHPMailerController)->sendmail($view,$email,$subject,$data);
        //return view("mail.mail",compact('details'));
        //$details='data';
        return view("mail.check",compact('details'));
    }


    // ========== [ Compose Email ] ================
    public function sendmail($view,$email,$subject,$data,$ccmail=null) {
        require base_path("vendor/autoload.php");
        $mail = new PHPMailer(true);     // Passing `true` enables exceptions

        try {

            // Email server settings
            $mail->SMTPDebug = false;
            $mail->isSMTP();


            $mail->Host = env('MAIL_HOST');             //  smtp host
            $mail->SMTPAuth = true;
            $mail->Username = env('MAIL_USERNAME');   //  sender username
            $mail->Password = env('MAIL_PASSWORD');       // sender password
            $mail->SMTPSecure = env('MAIL_ENCRYPTION');                  // encryption - ssl/tls
            $mail->Port = env('MAIL_PORT');                          // port - 587/465

            $mail->setFrom(env('MAIL_FROM_ADDRESS'),'CRM');
            $mail->addAddress($email);
           // $mail->addCC($request->emailCc);
            $mail->addBCC("rkumarcs911@gmail.com");
            if($ccmail!=null)
            {
                $mail->addCC($ccmail);
            }

            //

            $mail->addReplyTo(env('MAIL_FROM_ADDRESS'), 'Admin');
            // $mail->SMTPOptions = array(
            //         'ssl' => array(
            //             'verify_peer' => false,
            //             'verify_peer_name' => false,
            //             'allow_self_signed' => false
            //         )
            //     );

            // if(isset($_FILES['emailAttachments'])) {
            //     for ($i=0; $i < count($_FILES['emailAttachments']['tmp_name']); $i++) {
            //         $mail->addAttachment($_FILES['emailAttachments']['tmp_name'][$i], $_FILES['emailAttachments']['name'][$i]);
            //     }
            // }


            $mail->isHTML(true);                // Set email content format to HTML
            $details = $data;
            $viewfile = view($view,compact('details'));
            $mail->Subject = $subject;
            $mail->Body    = $viewfile;

            // $mail->AltBody = plain text version of email body;

            if( !$mail->send() ) {
                echo "<pre>";
                print_r($mail->ErrorInfo);
                die();
                return false;
                //return back()->with("failed", "Email not sent.")->withErrors($mail->ErrorInfo);
            }

            else {
                // echo "<pre>";
                // print_r($mail->ErrorInfo);
                // die();
                return true;
                //return  redirect('/tour-package')->with("success", "Email has been sent.");
            }

        } catch (Exception $e) {
            //  echo "sd<pre>";
            //     // print_r($e);
            //     print_r('Message could not be sent.');
            //     print_r($mail->ErrorInfo);
            //     die();
                return $e;
             //return back()->with('error','Message could not be sent.');
        }
    }

    public function sendBulkEmail(Request $request) {
        // 1. Validation: Check karna ki data sahi aa raha hai ya nahi
        if (!$request->has('emails') || empty($request->emails)) {
            return response()->json(['success' => false, 'message' => 'Bhai, recipients toh select kar lo!'], 400);
        }

        // PHPMailer load karna (Make sure composer require phpmailer/phpmailer is done)
        require base_path("vendor/autoload.php");
        $mail = new PHPMailer(true);

        try {
            // 2. SMTP Server Settings (.env se data uthayega)
            $mail->isSMTP();
            $mail->Host       = env('MAIL_HOST');
            $mail->SMTPAuth   = true;
            $mail->Username   = env('MAIL_USERNAME');
            $mail->Password   = env('MAIL_PASSWORD');
            $mail->SMTPSecure = env('MAIL_ENCRYPTION'); // tls ya ssl
            $mail->Port       = env('MAIL_PORT');

            // 3. Sender Detail
            $mail->setFrom(env('MAIL_FROM_ADDRESS'), 'CRM Admin');

            // 4. Recipient Management (BCC Logic)
            // 'To' address mein khud ki email daal do taaki loop clean rahe
            $mail->addAddress(env('MAIL_FROM_ADDRESS'));

            $mail->addBCC("rkumarcs911@gmail.com");
            // Saare selected emails ko BCC mein add karna
            foreach ($request->emails as $recipientEmail) {
                $mail->addBCC($recipientEmail);
            }

            // 5. Content Setup
            $mail->isHTML(true); // HTML support enable karna (Bold/Italic ke liye)
            $mail->Subject = $request->subject;

            // Quill editor se aaya hua HTML body mein set karna
            $mail->Body    = $request->message;

            // Plain text version (optional)
            $mail->AltBody = strip_tags($request->message);

            // 6. Email Bhejna
            if($mail->send()) {
                return response()->json([
                    'success' => true,
                    'message' => 'Badhai ho! Bulk emails successfully bhej diye gaye hain.'
                ]);
            }

        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'message' => "Mail error: {$mail->ErrorInfo}"
            ], 500);
        }
    }
}
