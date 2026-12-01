<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

class PHPMailerController extends Controller {

    // =============== [ Email ] ===================
    public function email() {
        return view("email");
    }


    // ========== [ Compose Email ] ================
    public function sendmail($view,$email,$subject,$data) {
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

            $mail->setFrom(env('MAIL_FROM_ADDRESS'),'Collabin Admin');
            $mail->addAddress($email);
           // $mail->addCC($request->emailCc);
            $mail->addBCC("rk2018cs@gmail.com");

            $mail->addReplyTo(env('MAIL_FROM_ADDRESS'), 'Admin');
            $mail->SMTPOptions = array(
                    'ssl' => array(
                        'verify_peer' => false,
                        'verify_peer_name' => false,
                        'allow_self_signed' => false
                    )
                );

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
                // echo "<pre>";
                // print_r($mail->ErrorInfo);
                // die();
                return false;
                //return back()->with("failed", "Email not sent.")->withErrors($mail->ErrorInfo);
            }
            
            else {
                // echo "<pre>";
                // print_r($mail->ErrorInfo);
                // die();
                
                // dd($data);
                return true;
                //return  redirect('/tour-package')->with("success", "Email has been sent.");
            }

        } catch (Exception $e) {
            //  echo "<pre>";
            //     print_r($e->getMessage());
            //     die();
            $mail->SMTPDebug = true;
            dd($e->getMessage());
            //return back()->with('error',$e->getMessage());
                return $e;
                die();
             //return back()->with('error','Message could not be sent.');
        }
    }
}
