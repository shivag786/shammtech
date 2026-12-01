<?php
defined('BASEPATH') OR exit('No direct script access allowed');

require_once 'vendor/autoload.php';

class EmailSend extends CI_Controller {

	
	public function email_opt_send()
	{
	    
	    if(!isset($_SESSION['userId']))
        {
            redirect('home/login','refresh');
        }
        $page_data['uid']=$uid=$_SESSION['userId'];
        
        $data['email_otp']=$email_otp =123456;//rand(20000,999999);
	    $data['email_verify'] =0;
	    $insert= $this->db->where('Id',$uid)->update('users',$data);
	    
        
        $u_info = $this->db->query("select * from users where Id='$uid'")->result_array();
        // echo "<pre>";
        // print_r($u_info);
        // die();
        $this->load->library('email');
        $name=$u_info[0]['name'];
        $email1=$u_info[0]['email'];
	    $message='<div style="font-family: Helvetica,Arial,sans-serif;min-width:1000px;overflow:auto;line-height:2">
                  <div style="margin:50px auto;width:70%;padding:20px 0">
                    <div style="border-bottom:1px solid #eee">
                      <a href="" style="font-size:1.4em;color: #00466a;text-decoration:none;font-weight:600">Henry Classes </a>
                    </div>
                    <p style="font-size:1.1em">Hi, '.$name.'</p>
                    <p>Thank you for choosing Henry Classes. Use the following OTP to complete your Sign Up procedures. OTP is valid for 5 minutes</p>
                    <h2 style="background: #00466a;margin: 0 auto;width: max-content;padding: 0 10px;color: #fff;border-radius: 4px;letter-spacing: 4px;">'.$email_otp.'</h2>
                    <p style="font-size:0.9em;">Regards,<br />Henry Classes</p>
                    <hr style="border:none;border-top:1px solid #eee" />
                    <div style="float:right;padding:8px 0;color:#aaa;font-size:0.8em;line-height:1;font-weight:300">
                      <p>Henry Classes Inc</p>
                      
                    </div>
                  </div>
                </div>';
      
       $config = array();
        $config['newline'] = "\r\n";
        $config['protocol']    = 'mail';
        // $config['mail_path'] = 'ssl://mail.henryclasses.com';
        $config['smtp_host'] = 'ssl://mail.henryclasses.com';
        $config['smtp_port']    = '465'; 
        $config['smtp_timeout'] = '180000';
        $config['smtp_user']    = 'support@henryclasses.com';
        $config['smtp_pass']    = 'Shivag786@';
        
        $config['mailtype'] = 'html'; // or html
        $config['validation'] = FALSE;
        $this->email->initialize($config);
        $this->load->library('email', $config);
        $this->email->set_mailtype("html");
        
        // $about=$this->db->query('select * from about_us')->result_array();
    	$this->email->from('support@henryclasses.com', 'Henry classes');
    	
		$this->email->to($email1);
		//$this->email->bcc('rk2018cs@gmail.com');
		$this->email->subject('Email OTP Verification');
		$this->email->message($message);
		$sent=$this->email->send();
// 		echo $this->email->print_debugger();

        // echo "<pre>";
        // print_r($this->email->print_debugger());
        // die();
        $this->session->set_flashdata('success', 'OTP has been send your email id check inbox or spam folder ! Default OTP - '.$email_otp);   
        redirect('home/email_otp_verify','refresh');
	}
}
