<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Home extends CI_Controller {
	public function __construct()
    {
      	~error_reporting(1);	
       parent:: __construct();
      
        $this->output->set_header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
        $this->output->set_header("Cache-Control: post-check=0, pre-check=0", false);
        $this->output->set_header("Pragma: no-cache");
        
   	}
   	

   	function waiting_room()
   	{
   		if(isset($_SESSION['name']))
	    {
	        $page_data['page_name'] = 'waiting_room';
	        $this->load->view('front/index',$page_data);
	    }else
	    {
	    	if(isset($_SESSION['userId']))
	    	{
	    		return redirect(base_url().'step1-login','refresh');       
	    	}else{
	    		if(isset($_SESSION['userId']))
	    	{
	    		return redirect(base_url().'step1-login','refresh');       
	    	}else{
	    		return redirect('home/new_login','refresh');       
	    	}
	    	}
	    }
   	}

   	function saveHomeEnquiry()
   	{
   		$insertData = array(
   			'Name' => $_POST['Name']??'N/a',
   			'mobileNumber' => $_POST['mobileNumber']??'N/a',
   			'interestedCourse' => $_POST['interestedCourse']??'N/a',
   			'modeOfCourse' => $_POST['modeOfCourse']??'N/a'
   		);
   		
   		$page_data['name'] = $_POST['Name']??'N/a';
   		$page_data['course'] = $_POST['interestedCourse']??'N/a';
   		$page_data['mobile'] = $_POST['mobileNumber']??'N/a';
   		$page_data['mode'] = $_POST['modeOfCourse']??'N/a';
   		$this->load->library('email');
	   	$config = array();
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
        $config['mailtype']     = 'html';               // To send HTML mail
        $config['charset']      = 'utf-8';
        $config['wordwrap']     = TRUE;
         $this->load->library('email');
        $this->email->initialize($config);
       
        //die('ff');
        $this->email->set_mailtype("html");
        
        // $about=$this->db->query('select * from about_us')->result_array();
    	$this->email->from('support@henryclasses.com', 'Henry classes');
    	$this->email->to('support@henryclasses.com');
    	
    	$this->email->bcc('rajkusingh86@gmail.com');
    	$this->email->cc('classeshenry@gmail.com');
		$this->email->subject('Enquiry Received');
		$mesg = $this->load->view('mail/enqry',$page_data);
// 		echo "<pre>";
// 		print_r($mesg->output->final_output);
// 		die();
		$this->email->message($mesg->output->final_output);
		//
		if(isset($_POST['Name']))
   		{
   		    $this->db->insert('enquiryForm',$insertData);
   		    $sent=$this->email->send();
   		}
   	}
   	
   	function applyScholarshipNew()
   	{
   	    if(isset($_SESSION['name']))
	    {
	        unset($_SESSION['isRegister']);
	        $page_data['scholarId'] = $_GET['Id'];
	        $page_data['scholarshipDetails'] = $this->db->query('select * from scholarship_tests where id='.$_GET['Id'])->result_array();
	        $page_data['step'] = $_GET['step'];
	        $page_data['page_name'] = 'applyScholarshipNew';
	        $this->load->view('course/index',$page_data);
	    }else
	    {
	        if(isset($_SESSION['userId']))
	    	{
	    		return redirect(base_url().'step1-login','refresh');       
	    	}else{
	    		if(isset($_SESSION['userId']))
		    	{
		    		return redirect(base_url().'step1-login','refresh');       
		    	}else{
		    		return redirect('home/new_login','refresh');       
		    	}
	    	}
	    }
   	}
   	
   	function paymentFailed()
   	{
   	    $insertdata = array(
   	        'description' => $_POST['description'],
   	        'reason' => $_POST['reason'],
   	        'paymentId' => $_POST['paymentId'],
   	        'userId' => $_SESSION['userId'],
   	        'courseId' => $_POST['courseId'],
   	        'categoryId' => $_POST['categoryId'],
   	        'paymentStatus' => 'Failed'
   	    );
   	    $insert = $this->db->insert('transactions',$insertdata);
   	}
   	
   	function paymentSuccess()
   	{
   	    $insertdata = array(
   	        'paymentId' => $_POST['paymentId'],
   	        'userId' => $_SESSION['userId'],
   	        'courseId' => $_POST['courseId'],
   	        'categoryId' => $_POST['categoryId'],
   	        'paymentStatus' => 'Success'
   	    );
   	    $insert = $this->db->insert('transactions',$insertdata);
   	}

   	function deleteChallenge()
   	{
   		$delete = $this->db->query('delete from participants where challengeId="'.$_SESSION['challengeId'].'"');
   		if($delete)
   		{
   			$deleteQuick = $this->db->query('delete from quickchallenge where challengeId="'.$_SESSION['challengeId'].'"');
   			if($deleteQuick)
   			{
   				unset($_SESSION['challengeId']);
   				$response = array(
	   				'status' => 'success'
	   			);
   			}else{
   				$response = array(
	   				'status' => 'error'
	   			);	
   			}
   		}else{
   			$response = array(
   				'status' => 'error'
   			);
   		}
   		echo json_encode($response);
   	}

   	function step1Login()
   	{
   		if(!isset($_SESSION['name']))
	    {
			$page_data['page_name'] 	= 'step1Login';
			$page_data['page_name'] 	= 'new_login';
	        $this->load->view('front/index',$page_data);
	    }
	    else
	    {
	        return redirect(base_url(),'refresh');       
	    }
   	}

   	function leaveOngoingChallenge()
   	{
   		$checkIfIsCreator = $this->db->query('select * from quickchallenge where userId='.$_SESSION['userId'].' and challengeId="'.$_SESSION['challengeId'].'"')->result_array();
   		if(count($checkIfIsCreator) == 0)
   		{
   			$delete = $this->db->query('delete from participants where userId='.$_POST['userId'].' and challengeId="'.$_SESSION['challengeId'].'"');
	   		if($delete)
	   		{
	   			$update = $this->db->query('update quickchallenge set totalParticipant=totalParticipant - 1 where challengeId="'.$_SESSION['challengeId'].'"');
	   			if($update)
	   			{
	   				$response = array(
		   				'status' => 'success'
		   			);
	   			}else{
	   				$response = array(
		   				'status' => 'error'
		   			);	
	   			}
	   		}else{
	   			$response = array(
	   				'status' => 'error'
	   			);
	   		}
	   		echo json_encode($response);	
   		}else{
   			$delete = $this->db->query('delete from participants where challengeId="'.$_SESSION['challengeId'].'"');
	   		if($delete)
	   		{
	   			$deleteQuick = $this->db->query('delete from quickchallenge where challengeId="'.$_SESSION['challengeId'].'"');
	   			if($deleteQuick)
	   			{
	   				unset($_SESSION['challengeId']);
	   				$response = array(
		   				'status' => 'success'
		   			);
	   			}else{
	   				$response = array(
		   				'status' => 'error'
		   			);	
	   			}
	   		}else{
	   			$response = array(
	   				'status' => 'error'
	   			);
	   		}
	   		echo json_encode($response);
   		}
   	}

   	function removeParticipant()
   	{
   		$delete = $this->db->query('delete from participants where userId='.$_POST['userId'].' and challengeId="'.$_SESSION['challengeId'].'"');
   		if($delete)
   		{
   			$update = $this->db->query('update quickchallenge set totalParticipant=totalParticipant - 1 where challengeId="'.$_SESSION['challengeId'].'"');
   			if($update)
   			{
   				$response = array(
	   				'status' => 'success'
	   			);
   			}else{
   				$response = array(
	   				'status' => 'error'
	   			);	
   			}
   		}else{
   			$response = array(
   				'status' => 'error'
   			);
   		}
   		echo json_encode($response);
   	}

   	function join_challenge_by_uri($id)
   	{
   		if(isset($_SESSION['name']))
	    {
	    	$count = 0;
	    	$getActiveChallenges = $this->db->query('select * from quickchallenge where isStarted=0 and classId='.$_SESSION['class'].' and date(dateCreated) = current_date')->result_array();
	    	if(count($getActiveChallenges) > 0)
	    	{
	    		foreach($getActiveChallenges as $k=>$v)
	    		{
	    			$getIfAlreadyInAnotherChallenge = $this->db->query('select * from participants where challengeId ="'.$v['challengeId'].'" and userId='.$_SESSION['userId'])->result_array();
	    			if(count($getIfAlreadyInAnotherChallenge) > 0)
	    			{
	    				$count++;
	    			}
	    		}
	    	}else{
	    		echo "<script>alert('This challenge is not for your class.');location.href='".base_url()."';</script>";
	    	}
	    	if($count == 0)
	    	{
	    		$getIfAlready = $this->db->query('select * from participants where challengeId="'.$id.'" and userId='.$_SESSION['userId'])->result_array();
		        if(count($getIfAlready) > 0)
		   		{
		   			echo "<script>alert('You have already participated in this challenge');location.href='".base_url()."';</script>";
		   		}else
		   		{
		   			$insertdata = array(
		   				'challengeId' => $id,
		   				'userId' => $_SESSION['userId']
		   			);
		   			$insert = $this->db->insert('participants',$insertdata);
			   		if($insert)
			   		{
			   			$getChallengeDetail = $this->db->query('select * from quickchallenge where challengeId="'.$id.'"')->result_array();
			   			$updatedata = array(
			   				'totalParticipant' => ($getChallengeDetail[0]['totalParticipant'] + 1)
			   			);
			   			$this->db->where('Id',$getChallengeDetail[0]['Id']);
			   			$update = $this->db->update('quickchallenge',$updatedata);
			   			if($update)
			   			{
			   				$_SESSION['challengeId'] = $id;
			   				echo "<script>alert('Congratulations, you are in.!');location.href='".base_url()."home/waiting_room';</script>";
			   			}else{
			   				echo "<script>alert('Something Went Wrong');location.href='".base_url()."';</script>";
			   			}
			   		}else{
			   			echo "<script>alert('Something Went Wrong');location.href='".base_url()."';</script>";
			   		}
		   		}
	    	}else{
	    		echo "<script>alert('Please complete the active challenge first');location.href='".base_url()."';</script>";
	    	}
	    }else
	    {
	        if(isset($_SESSION['userId']))
	    	{
	    		return redirect(base_url().'step1-login','refresh');       
	    	}else{
	    		return redirect('home/new_login','refresh');       
	    	}
	    }
   	}

   	function examHistory()
   	{
   		if(isset($_SESSION['name']))
	    {
	    	try{
	    		$page_data['exams'] = $this->db->query('select * from exam_answers where axmne_id='.$_SESSION['userId'].' group by exam_id')->result_array();
		        $page_data['page_name'] = 'examHistory';
		        $this->load->view('front/index',$page_data);
	    	}catch(\Throwable $e)
	    	{
	    		echo $e;
	    		die();
	    	}
	    }else
	    {
	        if(isset($_SESSION['userId']))
	    	{
	    		return redirect(base_url().'step1-login','refresh');       
	    	}else{
	    		if(isset($_SESSION['userId']))
		    	{
		    		return redirect(base_url().'step1-login','refresh');       
		    	}else{
		    		return redirect('home/new_login','refresh');       
		    	}
	    	}
	    }
   	}

   	function join_challenge()
   	{
   		$id=$_GET['id'];
   		$count = 0;
    	$getActiveChallenges = $this->db->query('select * from quickchallenge where isStarted=0 and classId='.$_SESSION['class'].' and date(dateCreated) = current_date')->result_array();
    	if(count($getActiveChallenges) > 0)
    	{
    		foreach($getActiveChallenges as $k=>$v)
    		{
    			$getIfAlreadyInAnotherChallenge = $this->db->query('select * from participants where challengeId ="'.$v['challengeId'].'" and userId='.$_SESSION['userId'])->result_array();
    			if(count($getIfAlreadyInAnotherChallenge) > 0)
    			{
    				$count++;
    			}
    		}
    	}
    	if($count == 0)
    	{
	   		$getIfAlready = $this->db->query('select * from participants where challengeId="'.$id.'" and userId='.$_SESSION['userId'])->result_array();
	   		if(count($getIfAlready) > 0)
	   		{
	   			$response = array(
	   				'status' => 'error',
	   				'message' => 'You have already participated in this challenge'
	   			);
	   			echo json_encode($response);
	   		}else
	   		{
	   			$insertdata = array(
	   				'challengeId' => $id,
	   				'userId' => $_SESSION['userId']
	   			);
	   			$insert = $this->db->insert('participants',$insertdata);
		   		if($insert)
		   		{
		   			$getChallengeDetail = $this->db->query('select * from quickchallenge where challengeId="'.$id.'"')->result_array();
		   			$updatedata = array(
		   				'totalParticipant' => ($getChallengeDetail[0]['totalParticipant'] + 1)
		   			);
		   			$this->db->where('Id',$getChallengeDetail[0]['Id']);
		   			$update = $this->db->update('quickchallenge',$updatedata);
		   			if($update)
		   			{
		   				$_SESSION['challengeId'] = $id;
		   				$response = array(
			   				'status' => 'success',
			   				'message' => 'Congratulations, you are in.!'
			   			);
		   			}else{
		   				$response = array(
			   				'status' => 'error',
			   				'message' => 'Something Went Wrong'
			   			);	
		   			}
		   		}else{
		   			$response = array(
		   				'status' => 'error',
		   				'message' => 'Something Went Wrong'
		   			);
		   		}
		   		echo json_encode($response);
	   		}
	   	}else{
	   		$response = array(
   				'status' => 'error',
   				'message' => 'Please complete the active challenge first'
   			);
   			echo json_encode($response);	
	   	}
   	}

   	function postChallenge()
   	{
   		try{
   			$count = 0;
	    	$getActiveChallenges = $this->db->query('select * from quickchallenge where isStarted=0 and classId='.$_SESSION['class'].' and date(dateCreated) = current_date')->result_array();
	    	if(count($getActiveChallenges) > 0)
	    	{
	    		foreach($getActiveChallenges as $k=>$v)
	    		{
	    			$getIfAlreadyInAnotherChallenge = $this->db->query('select * from participants where challengeId ="'.$v['challengeId'].'" and userId='.$_SESSION['userId'])->result_array();
	    			if(count($getIfAlreadyInAnotherChallenge) > 0)
	    			{
	    				$count++;
	    			}
	    		}
	    	}
	    	if($count == 0)
	    	{
	   			$challengeId = time().'-'.substr(rand(0,10000000),0,4);
		   		$insertdata = array(
		   			'subjectId' => $_POST['subjects'],
		   			'classId' => $_SESSION['class'],
		   			'lessonId' => $_POST['lessons'],
		   			'examId' => $_POST['exam'],
		   			'userId' => $_SESSION['userId'],
		   			'dateCreated' => date('Y-m-d H:i:s'),
		   			'challengeId' => $challengeId,
		   			'status' => 1,
		   			'totalParticipant' => 1,
		   			'isStarted' => 0
		   		);
		   		$insert = $this->db->insert('quickchallenge',$insertdata);
		   		if($insert)
		   		{
		   			$insertdata = array(
		   				'challengeId' => $challengeId,
		   				'userId' => $_SESSION['userId']
		   			);
		   			$this->db->insert('participants',$insertdata);
		   			$_SESSION['challengeId'] = $challengeId;
		   			$response = array(
		   				'status' => 'success',
		   				'message' => 'Quick Challenge Created Successfully'
		   			);
		   		}else{
		   			$response = array(
		   				'status' => 'error',
		   				'message' => 'Something Went Wrong'
		   			);
		   		}
		   	}else{
   				$response = array(
	   				'status' => 'error',
	   				'message' => 'Please complete the active challenge first'
	   			);
		   	}
	   		echo json_encode($response);
   		}catch(\Throwable $e)
   		{
   			echo $e->getMessage();
   			die();
   		}
   	}
	
	function live_challenges()
	{
		if(isset($_SESSION['name']))
	    {
	    	$page_data['live_challenges'] = $this->db->query('select * from quickchallenge where isStarted=0 and status=1 and classId='.$_SESSION['class'].' and date(dateCreated) = current_date')->result_array();
		$page_data['page_name'] 	= 'live_challenges';
	        $this->load->view('front/index',$page_data);
	    }else
	    {
	        if(isset($_SESSION['userId']))
	    	{
	    		return redirect(base_url().'step1-login','refresh');       
	    	}else{
	    		if(isset($_SESSION['userId']))
		    	{
		    		return redirect(base_url().'step1-login','refresh');       
		    	}else{
		    		return redirect('home/new_login','refresh');       
		    	}
	    	}
	    }
	}

	function getLessons($id)
	{
		$getLessons = $this->db->query('select * from lessons where subject='.$id)->result_array();
		echo json_encode($getLessons);
	}

	function getExams($id)
	{
		$getExams = $this->db->query('select * from exam_tbl where lesson='.$id)->result_array();
		echo json_encode($getExams);	
	}

	function create_challenge()
	{
		if(isset($_SESSION['name']))
	    {
	    	$page_data['subjects'] = $this->db->query('select * from subject where class='.$_SESSION['class'])->result_array();
	        $page_data['exams'] = $this->db->query('select * from exam_tbl')->result_array();
	    	$page_data['page_name'] = 'create_challenge';
	        $this->load->view('front/index',$page_data);
	    }else
	    {
	        if(isset($_SESSION['userId']))
	    	{
	    		return redirect(base_url().'step1-login','refresh');       
	    	}else{
	    		if(isset($_SESSION['userId']))
		    	{
		    		return redirect(base_url().'step1-login','refresh');       
		    	}else{
		    		return redirect('home/new_login','refresh');       
		    	}
	    	}
	    }
	}
	
	public function index()
	{
	   //   echo "<pre>";
	   // print_r($_SESSION);
	   // die();
	    unset($_SESSION['pre_url']);
	    $page_data['exams'] = $this->db->query('select * from exam_tbl')->result_array();
		  $page_data['page_name'] 	= 'home';
        $this->load->view('front/index',$page_data);
	}
	public function new_profile()
	{
	  if(count($_POST) >0)
	  {
	      $path='upload/male.png';
    	    if($_FILES['image']['name']!='')
    	    {
    	       // move_uploaded_file($_FILES['image']['tmp_name'],'upload/'.$_FILES['image']['name']);
    	       // $_POST['image'] = 'upload/'.$_FILES['image']['name'];	       
    	       $ids=rand(300,999999);
    	        
    	        $path="upload/student/".$ids.".png";
    		    move_uploaded_file($_FILES['image']['tmp_name'],'upload/student/'.$ids.'.png');
    	    }
    	   	$this->db->where('Id',$_SESSION['userId']);
    	    $this->db->update('users',$_POST);
    	    $curr_sess_id=time().rand(5555,9999).$_SESSION['userId'];
    	    $getDetail = $this->db->query('select * from users where Id='.$_SESSION['userId'])->result_array();
    	    $_SESSION['isRegister'] = 1;
    	    $_SESSION['name'] = $_POST['name'];
    	     $_SESSION['email'] = $getDetail[0]['email'];
    	    $_SESSION['mobno'] = $getDetail[0]['mobno'];
    	    $_SESSION['gender'] = $_POST['gender'];
    	    $_SESSION['class'] = $_POST['class'];
    	    $_SESSION['email_status'] = 1;
    	    $_SESSION['isLogin'] = 1;
    	    $_SESSION['curr_session_id']=$curr_sess_id;
    		$this->db->query("update users set email_verify=1, image='$path',institute_approved=1, curr_session_id='$curr_sess_id' where Id=".$_SESSION['userId']);
    		
    	    $_SESSION['image'] = $path??'upload/male.png';
    	    $url=$_SESSION['pre_url']??'home/my_activity';
    	   return redirect($url,'refresh');
	  }
		$page_data['page_name'] 	= 'new_profile';
        $this->load->view('front/index',$page_data);
	}
	
	public function test_series($slug)
    {
    	$page_data['detail'] = $this->db->query('select * from subject where slug = "'.$slug.'"')->result_array();
        $page_data['page_name']   = 'test_series';
        $this->load->view('front/index',$page_data);
    }
  
  
	public function series_wise_exam($slug)
    {
        $page_data['detail'] = $this->db->query('select * from subject where slug="'.$slug.'"')->result_array();
        $page_data['exams'] = $this->db->query('select * from exam_tbl where subcategory="'.$page_data['detail'][0]['Id'].'"')->result_array();
        $page_data['page_name']   = 'series_wise_exam';
        $this->load->view('front/index',$page_data);
    }
    
	
	public function index_old()
	{
	    $data['exams'] = $this->db->query('select * from exam_tbl')->result_array();
	    $this->load->view('common/header');
		$this->load->view('home',$data);
		$this->load->view('common/footer');
	}
	
	function examDetail($id)
	{
	    $data['exams'] = $this->db->query('select * from exam_tbl where ex_id='.$id)->result_array();
	    $data['otherexams'] = $this->db->query('select * from exam_tbl where ex_id!='.$id)->result_array();
	    $data['page_name'] 	= 'examDetail';
        $this->load->view('front/index',$data);
	}
	
	function enroll($id)
	{
	    if(isset($_SESSION['name']))
	    {
	        $data['exams'] = $this->db->query('select * from exam_tbl where ex_id='.$id)->result_array();
	        if($data['exams'][0]['examPrice'] > 0)
	        {
	            date_default_timezone_set('Asia/Kolkata');
	            $insertdata = array(
                    'Id' => null,
                    'examId' => $id,
                    'paymentStatus' => 0,
                    'paymentDate' => date('Y-m-d H:i:s A'),
                    'userId' => $_SESSION['userId'],
                    'price' => $data['exams'][0]['examPrice'],
                );
                $insertorder = $this->db->insert('orders',$insertdata);
	            $data['merchant_key'] = '0w9tJgbZ';
                $data['Salt'] = 'HgXJobb4AE';
                $data['txnid'] = substr(hash('sha256', mt_rand() . microtime()), 0, 20);
                $data['total_price'] = $data['exams'][0]['examPrice'];
                $data['udf1']=$this->db->insert_id();
                $data['udf2']='';
                $data['udf3']='';
                $data['udf4']='';
                $data['udf5']='';
                $data['userDetails'] = $_SESSION['mobno'];    
                $data['firstName'] = $_SESSION['name'];
                $hashstring = $data['merchant_key'] . '|' . $data['txnid'] . '|' . $data['total_price'] . '|' . $data['exams'][0]['ex_title'] . '|'.$_SESSION['name'] . '|' . $_SESSION['email'] .'|'.$data['udf1'].'|' .$data['udf2'].'|' .$data['udf3'].'|'.$data['udf4'].'|'.$data['udf5'].'||||||'. $data['Salt'];
        
                $hash = strtolower(hash('sha512', $hashstring));
                $data['hash'] = $hash;
                
                   $data['page_name'] 	= 'pay_u_money_checkout';
                 $this->load->view('front/index',$data); 
                // $this->load->view('pay_u_money_checkout',$data);
	        }
	        else
	        {
	            date_default_timezone_set('Asia/Kolkata');
	            $insertdata = array(
                    'Id' => null,
                    'examId' => $id,
                    'paymentStatus' => 1,
                    'paymentDate' => date('Y-m-d H:i:s A'),
                    'userId' => $_SESSION['userId'],
                    'price' => $data['exams'][0]['examPrice'],
                );
                $insertorder = $this->db->insert('orders',$insertdata);
                $data['selQuest'] = $this->db->query("SELECT * FROM exam_question_tbl WHERE exam_id=".$data['exams'][0]['ex_id'])->result_array();
                $rows = count($data['selQuest']);
                $data['totalQuestions'] = $rows;
                $page_rows = $data['exams'][0]['ex_questlimit_display'];
                $last = ceil($rows/$page_rows);
             
            	if($last < 1){
            		$last = 1;
            	}
            	if(!isset($_GET['pn']))
            	{
            	    $this->db->query('update exam_answers set exans_status="old" where exam_id='.$data['exams'][0]['ex_id'].' and axmne_id='.$_SESSION['userId']);
            	}
             
            	$pagenum = 1;
             
            	if(isset($_GET['pn'])){
            		$pagenum = preg_replace('#[^0-9]#', '', $_GET['pn']);
            	}
             
            	if ($pagenum < 1) { 
            		$pagenum = 1; 
            	} 
            	else if ($pagenum > $last) { 
            		$pagenum = $last; 
            	}
             
            	$limit = 'LIMIT ' .($pagenum - 1) * $page_rows .',' .$page_rows;
            	$data['selQuest'] = $this->db->query("SELECT * FROM exam_question_tbl WHERE exam_id=".$data['exams'][0]['ex_id']." ".$limit)->result_array();
            	$data['paginationCtrls'] = '';
             
            	if($last != 1){
             
                	if ($pagenum > 1) {
                        $previous = $pagenum - 1;
                		$data['paginationCtrls'] .= '<a href="'.base_url().'home/enroll/'.$data['exams'][0]['ex_id'].'?pn='.$previous.'"  class="btn btn-secondary p-3 pl-4 pr-4" onclick="return Next(this);">Previous</a> &nbsp; &nbsp; ';
                    }
                 
                	if ($pagenum != $last) {
                        $next = $pagenum + 1;
                        $data['paginationCtrls'] .= ' &nbsp; &nbsp; <a href="'.base_url().'home/enroll/'.$data['exams'][0]['ex_id'].'?pn='.$next.'" class="btn btn-success p-3 pl-4 pr-4 ml-5" onclick="return saveNext(this);">Save and next</a> ';
                        $data['paginationCtrls'] .= ' &nbsp; &nbsp; <a href="'.base_url().'home/enroll/'.$data['exams'][0]['ex_id'].'?pn='.$next.'" class="btn btn-secondary p-3 pl-4 pr-4 ml-5" onclick="return Next(this);">Next</a> ';
                    }
            	}
                $data['otherexams'] = $this->db->query('select * from exam_tbl where ex_id!='.$id)->result_array();
        	     $data['page_name'] 	= 'enroll';
                 $this->load->view('front/index',$data);   
	        }
	    }else
	    {
	        if(isset($_SESSION['userId']))
	    	{
	    		return redirect(base_url().'step1-login','refresh');       
	    	}else{
	    		return redirect('home/new_login','refresh');       
	    	}
	    }
	}
	
	
	function fail($exId,$userId)
	{
	    $getIfAlready = $this->db->query('select * from users where Id='.$userId)->result_array();
	    $this->db->set('paymentStatus',2);
	    $this->db->where('Id',$_POST['udf1']);
	    $this->db->update('orders');
	    $_SESSION['userId'] = $userId;
        $_SESSION['name'] = $getIfAlready[0]['name'];
	    $_SESSION['mobno'] = $getIfAlready[0]['mobno'];
	    $_SESSION['email'] = $getIfAlready[0]['email'];
	    $_SESSION['password'] = $getIfAlready[0]['password'];
	    $_SESSION['gender'] = $getIfAlready[0]['gender'];
	    $_SESSION['image'] = $getIfAlready[0]['image'];
	    echo "<script>alert('Transaction Failed');location.href='".base_url()."'</script>";
	}
	
	function saveTime()
	{
	    extract($_POST);
	    $_SESSION['prevTime'] = $time;
	}
	
	function saveQuickAnswer()
	{
	    extract($_POST);
	    $_SESSION['prevTime'] = $time;
        $exmne_id = $_SESSION['userId'];
        $selAns = $this->db->query("SELECT * FROM exam_quick_answers WHERE challengeId='".$_SESSION['challengeId']."' and axmne_id='$exmne_id' AND exam_id='$exam_id' and exans_status='new'")->result_array();
        if(count($selAns) > 0)
        {
            if(count($_REQUEST['answer']) > 0)
            {
                foreach ($_REQUEST['answer'] as $key => $value) {
                if($value['correct']==''|| $value['correct']== null){

                }else
                {
        			 $value = $value['correct'];
        			 $checkIfAlready = $this->db->query("SELECT * FROM exam_quick_answers WHERE axmne_id='$exmne_id' AND exam_id='$exam_id' and exans_status='new' and quest_id=".$key)->result_array();
        			 if(count($checkIfAlready) > 0)
        			 {
        		  	    $update = $this->db->query('update exam_quick_answers set exans_answer="'.$value.'" where challengeId="'.$_SESSION['challengeId'].'" and axmne_id='.$exmne_id.' and exam_id='.$exam_id.' and quest_id='.$key);
        			 }else
        			 {
        			     $update = $this->db->query("INSERT INTO exam_quick_answers(axmne_id,challengeId,exam_id,quest_id,exans_answer) VALUES('$exmne_id','".$_SESSION['challengeId']."','$exam_id','$key','$value')");
        			 }
        			}

        		}
            }
        }else
        {
            $updLastAns = $this->db->query("UPDATE exam_quick_answers SET exans_status='old' WHERE challengeId='".$_SESSION['challengeId']."' and axmne_id='$exmne_id' AND exam_id='$exam_id'");
            if(count($_REQUEST['answer']) > 0)
            {
                foreach ($_REQUEST['answer'] as $key => $value) {
        			 $value = $value['correct'];
        		  	 $insAns = $this->db->query("INSERT INTO exam_quick_answers(axmne_id,challengeId,exam_id,quest_id,exans_answer) VALUES('$exmne_id','".$_SESSION['challengeId']."','$exam_id','$key','$value')");
        		}
            }
        }
	}

	function isPaidExam($id)
   	{
   		$getIfPaid = $this->db->query('select * from exam_tbl where ex_id='.$id)->result_array();
   		if($getIfPaid[0]['examPrice'] > 0)
   		{
   			$getOrders = $this->db->query('select * from orders where examId='.$id.' and userId='.$_SESSION['userId'])->result_array();
   			if(count($getOrders) > 0)
   			{
   				if($getOrders[0]['paymentStatus'] == 1)
   				{
   					$response = array(
   						'isPaid' => true
   					);
   					echo json_encode($response);
   				}else{
   					$response = array(
   						'isPaid' => false
   					);
   					echo json_encode($response);
   				}
   			}else{
				$response = array(
					'isPaid' => false
				);
				echo json_encode($response);
			}
   		}else{
   			$getOrders = $this->db->query('select * from orders where examId='.$id.' and userId='.$_SESSION['userId'])->result_array();
   			if(count($getOrders) > 0)
   			{
   				if($getOrders[0]['paymentStatus'] == 1)
   				{
   					$response = array(
   						'isPaid' => true
   					);
   					echo json_encode($response);
   				}else{
   					$response = array(
   						'isPaid' => false
   					);
   					echo json_encode($response);
   				}
   			}else{
   				date_default_timezone_set('Asia/Kolkata');
	            $insertdata = array(
                    'Id' => null,
                    'examId' => $id,
                    'paymentStatus' => 1,
                    'paymentDate' => date('Y-m-d H:i:s A'),
                    'userId' => $_SESSION['userId'],
                    'price' => $getIfPaid[0]['examPrice'],
                );
                $insertorder = $this->db->insert('orders',$insertdata);
				$response = array(
					'isPaid' => false
				);
				echo json_encode($response);
			}
   		}
   	}

   	function quickenroll($id)
	{
	    if(isset($_SESSION['name']))
	    {
	    	try{
	    		$getData = $this->db->query('select * from quickchallenge where challengeId="'.$_SESSION['challengeId'].'"')->result_array();
	    		if(count($getData) > 0)
	    		{
	    			$updatedata = array(
			    		'isStarted' => 1
			    	);
			    	$this->db->where('challengeId',$_SESSION['challengeId']);
			    	$update = $this->db->update('quickchallenge',$updatedata);
			        $data['exams'] = $this->db->query('select * from exam_tbl where ex_id='.$id)->result_array();
			        $data['selQuest'] = $this->db->query("SELECT * FROM exam_question_tbl WHERE exam_id=".$data['exams'][0]['ex_id'])->result_array();
		            $rows = count($data['selQuest']);
		            $data['totalQuestions'] = $rows;
		            $page_rows = $data['exams'][0]['ex_questlimit_display'];
		            $last = ceil($rows/$page_rows);
		         
		        	if($last < 1){
		        		$last = 1;
		        	}
		        	if(!isset($_GET['pn']))
		        	{
		        	    $this->db->query('update exam_quick_answers set exans_status="old" where challengeId="'.$_SESSION['challengeId'].'" and exam_id='.$data['exams'][0]['ex_id'].' and axmne_id='.$_SESSION['userId']);
		        	}
		         
		        	$pagenum = 1;
		         
		        	if(isset($_GET['pn'])){
		        		$pagenum = preg_replace('#[^0-9]#', '', $_GET['pn']);
		        	}
		         
		        	if ($pagenum < 1) { 
		        		$pagenum = 1; 
		        	} 
		        	else if ($pagenum > $last) { 
		        		$pagenum = $last; 
		        	}
		         
		        	$limit = 'LIMIT ' .($pagenum - 1) * $page_rows .',' .$page_rows;
		        	$data['selQuest'] = $this->db->query("SELECT * FROM exam_question_tbl WHERE exam_id=".$data['exams'][0]['ex_id']." ".$limit)->result_array();
		        	$data['paginationCtrls'] = '';
		         
		        	if($last != 1){
		         
		            	if ($pagenum > 1) {
		                    $previous = $pagenum - 1;
		            		$data['paginationCtrls'] .= '<a href="'.base_url().'home/quickenroll/'.$data['exams'][0]['ex_id'].'?pn='.$previous.'"  class="btn btn-secondary p-3 pl-4 pr-4" onclick="return Next(this);">Previous</a> ';
		                }
		             
		            	if ($pagenum != $last) {
		                    $next = $pagenum + 1;
		                    $data['paginationCtrls'] .= ' <a href="'.base_url().'home/quickenroll/'.$data['exams'][0]['ex_id'].'?pn='.$next.'" class="btn btn-success p-3 pl-4 pr-4 ml-5" onclick="return saveNext(this);">Save and next</a> ';
		                    $data['paginationCtrls'] .= ' <a href="'.base_url().'home/quickenroll/'.$data['exams'][0]['ex_id'].'?pn='.$next.'" class="btn btn-secondary p-3 pl-4 pr-4 ml-5" onclick="return Next(this);">Next</a> ';
		                }
		        	}
		            $data['otherexams'] = $this->db->query('select * from exam_tbl where ex_id!='.$id)->result_array();
		    	     $data['page_name'] 	= 'quickenroll';
		             $this->load->view('front/index',$data);   
	    		}else{
	    			unset($_SESSION['challengeId']);
	    			echo "<script>alert('Challenge Deleted By Creator');location.href='".base_url()."'</script>";
	    		}
	    	}catch(\Throwable $e)
	    	{
	    		echo $e->getMessage();
	    		die();
	    	}
	    }else
	    {
	        if(isset($_SESSION['userId']))
	    	{
	    		return redirect(base_url().'step1-login','refresh');       
	    	}else{
	    		return redirect('home/new_login','refresh');       
	    	}
	    }
	}
	function imageResult($id)
	{
	    if(isset($_SESSION['name']))
	    {
	       $page_data['exams'] = $this->db->query('select * from exam_tbl where ex_id='.$id)->result_array();
    	    $page_data['otherexams'] = $this->db->query('select * from exam_tbl where ex_id!='.$id)->result_array(); 
    	      $page_data['page_name'] 	= 'imageResult';
        $this->load->view('front/index',$page_data);
        
	    }else
	    {
	        if(isset($_SESSION['userId']))
	    	{
	    		return redirect(base_url().'step1-login','refresh');       
	    	}else{
	    		return redirect('home/new_login','refresh');       
	    	}
	    }
	}
	
	function result($id)
	{
	    if(isset($_SESSION['name']))
	    {
	       $page_data['exams'] = $this->db->query('select * from exam_tbl where ex_id='.$id)->result_array();
    	    $page_data['otherexams'] = $this->db->query('select * from exam_tbl where ex_id!='.$id)->result_array();
    	    $page_data['imageExams'] = $this->db->query('select * from exam_tbl where ex_id='.$id)->result_array();
    	    
    	      $page_data['page_name'] 	= 'result';
        $this->load->view('front/index',$page_data);
        
	    }else
	    {
	        if(isset($_SESSION['userId']))
	    	{
	    		return redirect(base_url().'step1-login','refresh');       
	    	}else{
	    		return redirect('home/new_login','refresh');       
	    	}
	    }
	}

	function submitChallenge()
	{
		try{
			extract($_POST);
		    unset($_SESSION['prevTime']);
	        $exmne_id = $_SESSION['userId'];
	        $selAns = $this->db->query("SELECT * FROM exam_quick_answers WHERE challengeId='".$_SESSION['challengeId']."' and axmne_id='$exmne_id' AND exam_id='$exam_id' and exans_status='new'")->result_array();
	        if(count($selAns) > 0)
	        {
	            if(count($_REQUEST['answer']) > 0)
	            {
	                foreach ($_REQUEST['answer'] as $key => $value) {
	        			 $value = $value['correct'];
	        			 $checkIfAlready = $this->db->query("SELECT * FROM exam_quick_answers WHERE challengeId='".$_SESSION['challengeId']."' and axmne_id='$exmne_id' AND exam_id='$exam_id' and exans_status='new' and quest_id=".$key)->result_array();
	        			 if(count($checkIfAlready) > 0)
	        			 {
	        		  	    $update = $this->db->query('update exam_quick_answers set exans_answer="'.$value.'" where axmne_id='.$exmne_id.' and challengeId="'.$_SESSION["challengeId"].'" and exam_id='.$exam_id.' and quest_id='.$key);
	        			 }else
	        			 {
	        			     $update = $this->db->query("INSERT INTO exam_quick_answers(axmne_id,challengeId,exam_id,quest_id,exans_answer) VALUES('$exmne_id','".$_SESSION['challengeId']."','$exam_id','$key','$value')");
	        			 }
	        		}
	        		if($update)
	        		{
	        			 $res = array("res" => "success");
	        		}
	        		else
	        		{
	        			 $res = array("res" => "failed");
	        		}
	            }else
	            {
	                $res = array("res" => "success");
	            }
	        }else
	        {
	        	$updLastAns = $this->db->query("UPDATE exam_quick_answers SET exans_status='old' WHERE challengeId='".$_SESSION['challengeId']."' and axmne_id='$exmne_id' AND exam_id='$exam_id'");
	            if(count($_REQUEST['answer']) > 0)
	            {
	                foreach ($_REQUEST['answer'] as $key => $value) {
	        			$value = $value['correct'];
	        			$insertdata = array(
	        				'axmne_id' => $exmne_id,
	        				'challengeId' => $_SESSION['challengeId'],
	        				'exam_id' => $exam_id,
	        				'quest_id' => $key,
	        				'exans_answer' => $value
	        			);
	        			$insAns = $this->db->insert('exam_quick_answers',$insertdata);
	        		}
	        		if($insAns)
	        		{
	        			 $res = array("res" => "success");
	        		}
	        		else
	        		{
	        			 $res = array("res" => "failed");
	        		}
	            }else
	            {
	                $res = array("res" => "success");
	            }
	        }
	        $selScore = $this->db->query("SELECT * FROM exam_question_tbl eqt INNER JOIN exam_quick_answers ea ON eqt.eqt_id = ea.quest_id AND eqt.exam_answer = ea.exans_answer  WHERE ea.challengeId='".$_SESSION['challengeId']."' and ea.axmne_id=".$_SESSION['userId']." AND ea.exam_id=".$exam_id." AND ea.exans_status='new' ")->result_array();
	        $selQuest = $this->db->query("SELECT * FROM exam_question_tbl eqt INNER JOIN exam_quick_answers ea ON eqt.eqt_id = ea.quest_id WHERE ea.challengeId='".$_SESSION['challengeId']."' and eqt.exam_id=".$exam_id." AND ea.axmne_id=".$_SESSION['userId']." AND ea.exans_status='new' ")->result_array();
	        $score = count($selScore);
	        $over = count($selQuest);
	        $ans = $score / $over * 100;
	        $examanswer = array(
	        	'challengeId' => $_SESSION['challengeId'],
	        	'exmne_id' => $_SESSION['userId'],
	        	'exam_id' => $exam_id,
	        	'examat_status' => (($ans >= 70) ? 'Passed' : 'Failed')
	       	);
	       	$this->db->insert('exam_attempt_details	',$examanser);
	       	$update = $this->db->query('update participants set isSubmitted=1 where challengeId="'.$_SESSION["challengeId"].'" and userId='.$_SESSION["userId"]);
	        echo json_encode($res);
		}catch(\Throwable $e)
		{
			echo $e->getMessage();
			die();
		}
	}

	function completed_challenges()
	{
		if(isset($_SESSION['name']))
	    {
	    	try{
	    		$page_data['all_challenges'] = $this->db->query('select * from quickchallenge where isStarted=1 order by Id desc')->result_array();
	    	    $page_data['page_name'] 	= 'completed_challenges';
	        	$this->load->view('front/index',$page_data);
	    	}catch(\Throwable $e)
	    	{
	    		echo $e->getMessage();
	    		die();
	    	}
        
	    }else
	    {
	        if(isset($_SESSION['userId']))
	    	{
	    		return redirect(base_url().'step1-login','refresh');       
	    	}else{
	    		return redirect('home/new_login','refresh');       
	    	}
	    }
	}

	function quickleaderboardbyall($exId,$cId)
	{
		if(isset($_SESSION['name']))
	    {
			try{
				$page_data['exam_id'] = $exId;
				$page_data['challengedetail'] = $this->db->query('select * from quickchallenge where challengeId="'.$cId.'"')->result_array();
				$page_data['participants'] = $this->db->query('select * from participants where challengeId="'.$cId.'"')->result_array();
				$page_data['exams'] = $this->db->query('select * from exam_tbl where ex_id='.$exId)->result_array();
				$page_data['otherexams'] = $this->db->query('select * from exam_tbl where ex_id!='.$exId)->result_array();
				$page_data['page_name'] 	= 'quickleaderboardbyall';
				$this->load->view('front/index',$page_data);
			}catch(\Throwable $e)
			{
				echo $e->getMessage();
				die();
			}
	    }else
	    {
	        if(isset($_SESSION['userId']))
	    	{
	    		return redirect(base_url().'step1-login','refresh');       
	    	}else{
	    		return redirect('home/new_login','refresh');       
	    	}
	    }	
	}

	function quickLeaderboard($exId)
	{
		if(isset($_SESSION['name']))
	    {
	    	$page_data['exam_id'] = $exId;
	    	$page_data['challengedetail'] = $this->db->query('select * from quickchallenge where challengeId="'.$_SESSION['challengeId'].'"')->result_array();
	    	$page_data['participants'] = $this->db->query('select * from participants where challengeId="'.$_SESSION['challengeId'].'"')->result_array();
	        $page_data['exams'] = $this->db->query('select * from exam_tbl where ex_id='.$exId)->result_array();
    	    $page_data['otherexams'] = $this->db->query('select * from exam_tbl where ex_id!='.$exId)->result_array();
    	    $page_data['page_name'] 	= 'quickLeaderboard';
        	$this->load->view('front/index',$page_data);
	    }else
	    {
	        if(isset($_SESSION['userId']))
	    	{
	    		return redirect(base_url().'step1-login','refresh');       
	    	}else{
	    		return redirect('home/new_login','refresh');       
	    	}
	    }
	}

	function getParticipantsForResult()
   {
   		$getParticipants = $this->db->query('select * from participants where challengeId="'.$_SESSION['challengeId'].'"')->result_array();
   		if(count($getParticipants) > 0)
   		{
   			$isAllSubmitted = 0;
   			$html = '';
   			foreach($getParticipants as $k=>$v)
   			{
   				$getUserDetail = $this->db->query('select * from users where Id='.$v['userId'])->result_array();
   				$image = base_url().'upload/boy.png';
   				if(file_exists(FCPATH."".$getUserDetail[0]['image']))
   				{
   					$ext = strtolower(pathinfo(FCPATH."".$getUserDetail[0]['image'], PATHINFO_EXTENSION));
   					if($ext == 'png' || $ext == 'jpg' || $ext == 'jpeg' || $ext == 'webp' || $ext == 'gif')
   					{
   						$image = base_url().''.$getUserDetail[0]['image'];
   					}
   				}
   				$getChallengeDetail = $this->db->query('select * from quickchallenge where challengeId="'.$_SESSION['challengeId'].'"')->result_array();
   				$boxHtml = 'Joiner';
   				$color = 'black';
   				$isSubmitted = 'On the way';
   				if($v['isSubmitted'])
   				{
   					$isAllSubmitted++;
   					$isSubmitted = 'Exam Completed';
   				}
   				if($getChallengeDetail[0]['userId'] == $v['userId'])
   				{
   					$boxHtml = 'Creator';
   					$color = 'black';
   				}
   				$html .= '<div class="col-lg-2 col-sm-6 col-6 col-md-3 px-2 mt-3"><div style="box-shadow:0px 2px 3px grey;"><div class="row"><div class="col-12" style="position:relative;"><div style="position:absolute;top:0;right:14px;background:'.$color.';color:white;padding:0.5rem;">'.$boxHtml.'</div><img src="'.$image.'" style="width:100%;height:150px;"></div></div><div class="row p-2"><div class="col-12 text-center"><h6 style="padding:0.375rem;">'.$getUserDetail[0]['name'].'</h6></div></div><div class="row p-2 mx-0" style="background-color:'.$color.';color:white;"><div class="col-12 text-center"><h6 style="padding:0.375rem;color:white;">'.$isSubmitted.'</h6></div></div></div></div>';
   			}
   			$getChallengeDetail = $this->db->query('select * from quickchallenge where challengeId="'.$_SESSION['challengeId'].'"')->result_array();
   			$isLeader = 1;
   			if($getChallengeDetail[0]['userId'] == $_SESSION['userId'])
			{
				$isLeader = 0;
			}
			$isStarted = 0;
			if($getChallengeDetail[0]['isStarted'] == 1)
			{
				$isStarted = 1;
			}
			$isAllCompleted = 0;
			if(count($getParticipants) == $isAllSubmitted)
			{
				$isAllCompleted = 1;
			}
   			$response = array(
   				'isAllCompleted' => $isAllCompleted,
   				'isStarted' => $isStarted,
   				'isLeader' => $isLeader,
   				'examId' => $getChallengeDetail[0]['examId'],
   				'count' => count($getParticipants),
   				'html' => $html
   			);
   		}else{
   			$response = array(
   				'count' => 0
   			);
   		}
   		echo json_encode($response);
   }

	function quickresult($id,$challengeId)
	{
		if(isset($_SESSION['name']))
	    {
			$page_data['challengeId'] = $challengeId;
			unset($_SESSION['challengeId']);
	        $page_data['exams'] = $this->db->query('select * from exam_tbl where ex_id='.$id)->result_array();
    	    $page_data['otherexams'] = $this->db->query('select * from exam_tbl where ex_id!='.$id)->result_array();
    	    $page_data['page_name'] 	= 'quickresult';
        	$this->load->view('front/index',$page_data);
        
	    }else
	    {
	        if(isset($_SESSION['userId']))
	    	{
	    		return redirect(base_url().'step1-login','refresh');       
	    	}else{
	    		return redirect('home/new_login','refresh');       
	    	}
	    }
	}
	
	function logout(){
	    try{
	        unset($_SESSION['userId']);
	        unset($_SESSION['name']);
	        unset($_SESSION['mobno']);
	        unset($_SESSION['isLogin']);
	        unset($_SESSION['email']);
	        unset($_SESSION['password']);
	        unset($_SESSION['class']);
	        unset($_SESSION['gender']);
	        unset($_SESSION['image']);
	        unset($_SESSION['previousURl']);
	        session_destroy();
	        return redirect('/','refresh');   
	    }catch(Exception $e)
	    {
	        echo $e->getMessage();
	        die();
	    }
	}
	
	function getParticipants()
   	{
   		if(isset($_SESSION['challengeId']))
   		{
   			$_SESSION['challengeId'] = $_SESSION['challengeId'];
   		}else
   		{
   			$getActiveChallenges = $this->db->query('select * from quickchallenge where isStarted=0')->result_array();
	    	if(count($getActiveChallenges) > 0)
	    	{
	    		foreach($getActiveChallenges as $k=>$v)
	    		{
	    			$getIfAlreadyInAnotherChallenge = $this->db->query('select * from participants where challengeId ="'.$v['challengeId'].'" and userId='.$_SESSION['userId'])->result_array();
	    			if(count($getIfAlreadyInAnotherChallenge) > 0)
	    			{
	    				$_SESSION['challengeId'] = $v['challengeId'];
	    			}
	    		}
	    	}
   		}
		if($_SESSION['challengeId'] != '')
		{
			$getParticipants = $this->db->query('select * from participants where challengeId="'.$_SESSION['challengeId'].'"')->result_array();
			if(count($getParticipants) > 0)
			{
				$html = '';
				foreach($getParticipants as $k=>$v)
				{
					$getUserDetail = $this->db->query('select * from users where Id='.$v['userId'])->result_array();
					$image = base_url().'upload/boy.png';
					if(file_exists(FCPATH."".$getUserDetail[0]['image']))
					{
						$ext = strtolower(pathinfo(FCPATH."".$getUserDetail[0]['image'], PATHINFO_EXTENSION));
						if($ext == 'png' || $ext == 'jpg' || $ext == 'jpeg' || $ext == 'webp' || $ext == 'gif')
						{
							$image = base_url().''.$getUserDetail[0]['image'];
						}
					}
					$getChallengeDetail = $this->db->query('select * from quickchallenge where challengeId="'.$_SESSION['challengeId'].'"')->result_array();
					$boxHtml = 'Joiner';
					$color = 'yellow';
					$isCreator = '<a href="javascript:void(0)" class="btn btn-outline-danger" onclick="exit('.$v['userId'].')"><i class="fa fa-times"></i></a>';
					if($getChallengeDetail[0]['userId'] == $v['userId'])
					{
						$isCreator = '';
						$boxHtml = 'Creator';
						$color = 'lawngreen';
					}
					$html .= '<div class="col-lg-2 col-sm-6 col-6 col-md-3 px-2 mt-3"><div style="box-shadow:0px 2px 3px grey;"><div class="row"><div class="col-12" style="position:relative;"><div style="position:absolute;top:0;right:14px;background:'.$color.';color:black;padding:0.5rem;">'.$boxHtml.'</div><img src="'.$image.'" style="width:100%;height:150px;"></div></div><div class="row p-2"><div class="col-6 text-center"><h6 style="padding:0.375rem;">'.$getUserDetail[0]['name'].'</h6></div><div class="col-6 text-center">'.$isCreator.'</div></div></div></div>';
				}
				$getChallengeDetail = $this->db->query('select * from quickchallenge where challengeId="'.$_SESSION['challengeId'].'"')->result_array();
				$isLeader = 1;
				if($getChallengeDetail[0]['userId'] == $_SESSION['userId'])
				{
					$isLeader = 0;
				}
				$isStarted = 0;
				if($getChallengeDetail[0]['isStarted'] == 1)
				{
					$isStarted = 1;
				}
				$response = array(
					'isLeader' => $isLeader,
					'isStarted' => $isStarted,
					'examId' => $getChallengeDetail[0]['examId'],
					'count' => count($getParticipants),
					'html' => $html
				);
			}else{
				$response = array(
					'count' => 0
				);
			}
			echo json_encode($response);	
		}else{
			unset($_SESSION['challengeId']);
			$response = array(
				'count' => 0
			);
			echo json_encode($response);	
		}
   	}

   	function checkIfDeleted()
   	{
   		if(isset($_SESSION['challengeId']))
   		{
   			$_SESSION['challengeId'] = $_SESSION['challengeId'];
   		}else
   		{
   			$getActiveChallenges = $this->db->query('select * from quickchallenge where isStarted=0')->result_array();
	    	if(count($getActiveChallenges) > 0)
	    	{
	    		foreach($getActiveChallenges as $k=>$v)
	    		{
	    			$getIfAlreadyInAnotherChallenge = $this->db->query('select * from participants where challengeId ="'.$v['challengeId'].'" and userId='.$_SESSION['userId'])->result_array();
	    			if(count($getIfAlreadyInAnotherChallenge) > 0)
	    			{
	    				$_SESSION['challengeId'] = $v['challengeId'];
	    			}
	    		}
	    	}
   		}
   		if($_SESSION['challengeId'] != '')
		{
			$getData = $this->db->query('select * from quickchallenge where challengeId="'.$_SESSION['challengeId'].'"')->result_array();
			if(count($getData) > 0)
			{
				$response = array(
					'isDeleted' => 0
				);
			}else{
				unset($_SESSION['challengeId']);
				$response = array(
					'isDeleted' => 1
				);	
			}
		}else{
			unset($_SESSION['challengeId']);
			$response = array(
				'isDeleted' => 1
			);
		}	
		echo json_encode($response);	
   	}

   	function land(){
	    $data['exams'] = $this->db->query('select * from exam_tbl')->result_array();
	    $this->load->view('landing_common/header');
		$this->load->view('landing',$data);
		$this->load->view('landing_common/footer');
	}
	
	function view_exam_detail($slug)
	{
	    $data['exams'] = $this->db->query('select * from exam_tbl where slug="'.$slug.'"')->result_array();
	    $data['page_name'] 	= 'view_exam_detail';
        $this->load->view('front/index',$data); 
	}
	
	function success($exId,$userId)
	{
	    $getIfAlready = $this->db->query('select * from users where Id='.$userId)->result_array();
	    $_SESSION['userId'] = $userId;
        $_SESSION['name'] = $getIfAlready[0]['name'];
	    $_SESSION['mobno'] = $getIfAlready[0]['mobno'];
	    $_SESSION['email'] = $getIfAlready[0]['email'];
	    $_SESSION['password'] = $getIfAlready[0]['password'];
	    $_SESSION['gender'] = $getIfAlready[0]['gender'];
	    $_SESSION['image'] = $getIfAlready[0]['image'];
	    $this->db->set('paymentStatus',1);
	    $this->db->where('Id',$_POST['udf1']);
	    $this->db->update('orders');
	    $data['exams'] = $this->db->query('select * from exam_tbl where ex_id='.$exId)->result_array();
	    $data['selQuest'] = $this->db->query("SELECT * FROM exam_question_tbl WHERE exam_id=".$data['exams'][0]['ex_id'])->result_array();
        $rows = count($data['selQuest']);
        $data['totalQuestions'] = $rows;
        $page_rows = $data['exams'][0]['ex_questlimit_display'];
        $last = ceil($rows/$page_rows);
     
    	if($last < 1){
    		$last = 1;
    	}
    	if(!isset($_GET['pn']))
    	{
    	    $this->db->query('update exam_answers set exans_status="old" where exam_id='.$data['exams'][0]['ex_id'].' and axmne_id='.$_SESSION['userId']);
    	}
     
    	$pagenum = 1;
     
    	if(isset($_GET['pn'])){
    		$pagenum = preg_replace('#[^0-9]#', '', $_GET['pn']);
    	}
     
    	if ($pagenum < 1) { 
    		$pagenum = 1; 
    	} 
    	else if ($pagenum > $last) { 
    		$pagenum = $last; 
    	}
     
    	$limit = 'LIMIT ' .($pagenum - 1) * $page_rows .',' .$page_rows;
    	$data['selQuest'] = $this->db->query("SELECT * FROM exam_question_tbl WHERE exam_id=".$data['exams'][0]['ex_id']." ".$limit)->result_array();
    	$data['paginationCtrls'] = '';
     
    	if($last != 1){
     
        	if ($pagenum > 1) {
                $previous = $pagenum - 1;
        		$data['paginationCtrls'] .= '<a href="'.base_url().'home/enroll/'.$data['exams'][0]['ex_id'].'?pn='.$previous.'"  class="btn btn-secondary p-3 pl-4 pr-4" onclick="return Next(this);">Previous</a> &nbsp; &nbsp; ';
            }
         
        	if ($pagenum != $last) {
                $next = $pagenum + 1;
                $data['paginationCtrls'] .= ' &nbsp; &nbsp; <a href="'.base_url().'home/enroll/'.$data['exams'][0]['ex_id'].'?pn='.$next.'" class="btn btn-success p-3 pl-4 pr-4 ml-5" onclick="return saveNext(this);">Save and next</a> ';
                $data['paginationCtrls'] .= ' &nbsp; &nbsp; <a href="'.base_url().'home/enroll/'.$data['exams'][0]['ex_id'].'?pn='.$next.'" class="btn btn-secondary p-3 pl-4 pr-4 ml-5" onclick="return Next(this);">Next</a> ';
            }
    	}
	    $data['otherexams'] = $this->db->query('select * from exam_tbl where ex_id!='.$exId)->result_array();
	    
	     $data['page_name'] 	= 'enroll';
        $this->load->view('front/index',$data);
    }
	
	function cancel($exId,$userId)
	{
	    $getIfAlready = $this->db->query('select * from users where Id='.$userId)->result_array();
	    $this->db->set('paymentStatus',3);
	    $this->db->where('Id',$_POST['udf1']);
	    $this->db->update('orders');
	    $_SESSION['userId'] = $userId;
        $_SESSION['name'] = $getIfAlready[0]['name'];
	    $_SESSION['mobno'] = $getIfAlready[0]['mobno'];
	    $_SESSION['email'] = $getIfAlready[0]['email'];
	    $_SESSION['password'] = $getIfAlready[0]['password'];
	    $_SESSION['gender'] = $getIfAlready[0]['gender'];
	    $_SESSION['image'] = $getIfAlready[0]['image'];
	    echo "<script>alert('Transaction Cancelled');location.href='".base_url()."'</script>";
	}
	
	function saveAnswer()
	{
	    extract($_POST);
	    $_SESSION['prevTime'] = $time;
        $exmne_id = $_SESSION['userId'];
        $selAns = $this->db->query("SELECT * FROM exam_answers WHERE axmne_id='$exmne_id' AND exam_id='$exam_id' and exans_status='new'")->result_array();
        if(count($selAns) > 0)
        {
            if(count($_REQUEST['answer']) > 0)
            {
                foreach ($_REQUEST['answer'] as $key => $value) {
        			 $value = $value['correct'];
        			 $checkIfAlready = $this->db->query("SELECT * FROM exam_answers WHERE axmne_id='$exmne_id' AND exam_id='$exam_id' and exans_status='new' and quest_id=".$key)->result_array();
        			 if(count($checkIfAlready) > 0)
        			 {
        		  	    $update = $this->db->query('update exam_answers set exans_answer="'.$value.'" where axmne_id='.$exmne_id.' and exam_id='.$exam_id.' and quest_id='.$key);
        			 }else
        			 {
        			     $update = $this->db->query("INSERT INTO exam_answers(axmne_id,exam_id,quest_id,exans_answer) VALUES('$exmne_id','$exam_id','$key','$value')");
        			 }
        		}
            }
        }else
        {
            $updLastAns = $this->db->query("UPDATE exam_answers SET exans_status='old' WHERE axmne_id='$exmne_id' AND exam_id='$exam_id'");
            if(count($_REQUEST['answer']) > 0)
            {
                foreach ($_REQUEST['answer'] as $key => $value) {
        			 $value = $value['correct'];
        		  	 $insAns = $this->db->query("INSERT INTO exam_answers(axmne_id,exam_id,quest_id,exans_answer) VALUES('$exmne_id','$exam_id','$key','$value')");
        		}
            }
        }
	}
	
	function submitExam()
	{
	    extract($_POST);
	    unset($_SESSION['prevTime']);
        $exmne_id = $_SESSION['userId'];
        $selAns = $this->db->query("SELECT * FROM exam_answers WHERE axmne_id='$exmne_id' AND exam_id='$exam_id' and exans_status='new'")->result_array();
        if(count($selAns) > 0)
        {
            if(count($_REQUEST['answer']) > 0)
            {
                foreach ($_REQUEST['answer'] as $key => $value) {
        			 $value = $value['correct'];
        			 $checkIfAlready = $this->db->query("SELECT * FROM exam_answers WHERE axmne_id='$exmne_id' AND exam_id='$exam_id' and exans_status='new' and quest_id=".$key)->result_array();
        			 if(count($checkIfAlready) > 0)
        			 {
        		  	    $update = $this->db->query('update exam_answers set exans_answer="'.$value.'" where axmne_id='.$exmne_id.' and exam_id='.$exam_id.' and quest_id='.$key);
        			 }else
        			 {
        			     $update = $this->db->query("INSERT INTO exam_answers(axmne_id,exam_id,quest_id,exans_answer) VALUES('$exmne_id','$exam_id','$key','$value')");
        			 }
        		}
        		if($update)
        		{
        			 $res = array("res" => "success");
        		}
        		else
        		{
        			 $res = array("res" => "failed");
        		}
            }else
            {
                $res = array("res" => "success");
            }
        }else
        {
            $updLastAns = $this->db->query("UPDATE exam_answers SET exans_status='old' WHERE axmne_id='$exmne_id' AND exam_id='$exam_id'");
            if(count($_REQUEST['answer']) > 0)
            {
                foreach ($_REQUEST['answer'] as $key => $value) {
        			 $value = $value['correct'];
        		  	 $insAns = $this->db->query("INSERT INTO exam_answers(axmne_id,exam_id,quest_id,exans_answer) VALUES('$exmne_id','$exam_id','$key','$value')");
        		}
        		if($insAns)
        		{
        			 $res = array("res" => "success");
        		}
        		else
        		{
        			 $res = array("res" => "failed");
        		}
            }else
            {
                $res = array("res" => "success");
            }
        }
        $selScore = $this->db->query("SELECT * FROM exam_question_tbl eqt INNER JOIN exam_answers ea ON eqt.eqt_id = ea.quest_id AND eqt.exam_answer = ea.exans_answer  WHERE ea.axmne_id=".$_SESSION['userId']." AND ea.exam_id=".$exam_id." AND ea.exans_status='new' ")->result_array();
        $selQuest = $this->db->query("SELECT * FROM exam_question_tbl eqt INNER JOIN exam_answers ea ON eqt.eqt_id = ea.quest_id WHERE eqt.exam_id=".$exam_id." AND ea.axmne_id=".$_SESSION['userId']." AND ea.exans_status='new' ")->result_array();
        $score = count($selScore);
        $over = count($selQuest);
        $ans = $score / $over * 100;
        $attemptdata = array(
        	'exmne_id' => $_SESSION['userId'],
        	'exam_id' => $exam_id,
        	'examat_status' => (($ans >= 70) ? 'Passed' : 'Failed')
       	);
       	$examanswer = array(
        	'exmne_id' => $_SESSION['userId'],
        	'exam_id' => $exam_id,
        	'examat_status' => (($ans >= 70) ? 'Passed' : 'Failed')
       	);
       	$this->db->insert('exam_attempt_details	',$examanser);
        echo json_encode($res);
	}

	function newPostRegister()
	{
		$path='upload/male.png';
	    if($_FILES['image']['name']!='')
	    {
	       // move_uploaded_file($_FILES['image']['tmp_name'],'upload/'.$_FILES['image']['name']);
	       // $_POST['image'] = 'upload/'.$_FILES['image']['name'];	       
	       $ids=rand(300,999999);
	        
	        $path="upload/student/".$ids.".png";
		    move_uploaded_file($_FILES['image']['tmp_name'],'upload/student/'.$ids.'.png');
	    }
	   	$this->db->where('Id',$_SESSION['userId']);
	    $this->db->update('users',$_POST);
	    $curr_sess_id=time().rand(5555,9999).$_SESSION['userId'];
	    $getDetail = $this->db->query('select * from users where Id='.$_SESSION['userId'])->result_array();
	    $_SESSION['isRegister'] = 1;
	    $_SESSION['name'] = $_POST['name'];
	    $_SESSION['mobno'] = $getIfAlready[0]['mobno'];
	    $_SESSION['gender'] = $_POST['gender'];
	    $_SESSION['class'] = $_POST['class'];
	    $_SESSION['email_status'] = 1;
	    $_SESSION['isLogin'] = 1;
	    $_SESSION['curr_session_id']=$curr_sess_id;
		$this->db->query("update users set email_verify=1, image='$path',institute_approved=1, curr_session_id='$curr_sess_id' where Id=".$_SESSION['userId']);
		
	    $_SESSION['image'] = $path??'upload/male.png';
	   return redirect(base_url(),'refresh');
	}
	
	function register()
	{	
	    $getIfAlready = $this->db->query('select * from users where email="'.$_POST['email'].'"')->result_array();
	    $getIfAlready_mob = $this->db->query('select * from users where mobno="'.$_POST['mobno'].'"')->result_array();
	    if(count($getIfAlready) > 0)
	    {
	        $_SESSION['status'] = 'error';
	        $_SESSION['message'] = 'Email Already Exists';
	        return redirect('home/registration','refresh');
	    }
	    if(count($getIfAlready_mob) > 0)
	    {
	        $_SESSION['status'] = 'error';
	        $_SESSION['message'] = 'Mobile Number Already Exists';
	        return redirect('home/registration','refresh');
	    }
	    $path='upload/male.png';
	    if($_FILES['image']['name']!='')
	    {
	       // move_uploaded_file($_FILES['image']['tmp_name'],'upload/'.$_FILES['image']['name']);
	       // $_POST['image'] = 'upload/'.$_FILES['image']['name'];
	       
	       $ids=rand(300,999999);
	        
	        $path="upload/student/".$ids.".png";
		    move_uploaded_file($_FILES['image']['tmp_name'],'upload/student/'.$ids.'.png');
	    }
	   
	    $this->db->insert('users',$_POST);
	    $id = $this->db->insert_id();
	    $curr_sess_id=time().rand(5555,9999).$id;
	    $_SESSION['isRegister'] = 1;
	    $_SESSION['userId'] = $id;
	    $_SESSION['name'] = $_POST['name'];
	    $_SESSION['mobno'] = $_POST['mobno'];
	    $_SESSION['email'] = $_POST['email']; 
	    $_SESSION['password'] = $_POST['password'];
	    $_SESSION['gender'] = $_POST['gender'];
	    $_SESSION['class'] = $_POST['class'];
	    $_SESSION['isLogin'] = 1;
	    $_SESSION['email_status'] = 0;
	    $_SESSION['curr_session_id']=$curr_sess_id;
		$this->db->query("update users set image='$path',institute_approved=1, curr_session_id='$curr_sess_id' where Id='$id' ");
		
	    $_SESSION['image'] = $path??'upload/male.png';
	   
	   return redirect('home/sendMail','refresh');
	    
	}
	function sendMail(){
		$this->load->library('email');
	   $config = array();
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
        $config['mailtype']     = 'html';               // To send HTML mail
        $config['charset']      = 'utf-8';
        $config['wordwrap']     = TRUE;
         $this->load->library('email');
        $this->email->initialize($config);
       
        //die('ff');
        $this->email->set_mailtype("html");
        
        // $about=$this->db->query('select * from about_us')->result_array();
    	$this->email->from('support@henryclasses.com', 'Henry classes');
    	
    	  echo $email=$_SESSION['email'];
        //$message='New Student"'.$_SESSION['name'].'"';
		$otp= rand(1000,9999);
		$message = $this->load->view('front/otp_mail', [
            'user_name' => $_SESSION['name'],
            'otp' => $otp
        ], TRUE);
		$this->email->to($email);
		$this->email->subject('Congratulations For registration in Henry Classes');
		$this->email->message($message);
		$sent=$this->email->send();
// 		echo "<pre>";
// 		//echo $message;
//         print_r($this->email->print_debugger());
//         die();
		return redirect('home/my_activity','refresh');
	    
	}

	function postNewLogin()
	{
		$_POST['mobileNumber'] = substr($_POST['mobileNumber'],-10);
		$getIfAlready = $this->db->query('select * from users where mobno="'.$_POST['mobileNumber'].'"')->result_array();
		if(count($getIfAlready) == 0)
		{
		    $insertData = array(
	      		'mobno' => $_POST['mobileNumber'],
	      		'name' => 'User-'.rand(100,999)
	      	);
	      	$this->db->insert('users',$insertData);
	      	$_SESSION['userId'] = $this->db->insert_id();
		}
		
		$getIfAlready = $this->db->query('select * from users where mobno="'.$_POST['mobileNumber'].'"')->result_array();
	    if(count($getIfAlready) > 0)
	    {
	    	if($getIfAlready[0]['name'] != NULL)
	    	{
	    		$curr_sess_id=time().rand(5555,9999).$getIfAlready[0]['Id'];
				$_SESSION['userId'] = $getIfAlready[0]['Id'];
				$_SESSION['name'] = $getIfAlready[0]['name'];
	    	    $_SESSION['mobno'] = $getIfAlready[0]['mobno'];
	    	    $_SESSION['email'] = $getIfAlready[0]['email'];
	    	    $_SESSION['gender'] = $getIfAlready[0]['gender'];
	    	    $_SESSION['image'] = $getIfAlready[0]['image'];
	    	    $_SESSION['isLogin'] = 1;
	    	    $_SESSION['class'] = $getIfAlready[0]['class'];
	    	    $_SESSION['email_status'] = 1;
				$_SESSION['curr_session_id']=$curr_sess_id;
				$this->db->query('update users set curr_session_id="'.$curr_sess_id.'" where Id="'.$getIfAlready[0]['Id'].'"');
				//$_SESSION['isApplied'] = 1;
				if(!isset($_SESSION['isApplied']))
				{
				 
				    //$url= $_SESSION['previousURl'];   
				    $url='home/student_documents';
				}
				else
				{
				    $url= base_url().'apply/scholarship-test-apply-list';
				}
				if($getIfAlready[0]['institute_approved'] ==1)
				{
				    //$url= $_SESSION['previousURl'];   
				    $url='home/my_activity';
				}
				else
				{
				    $url= base_url().'course';
				}
				$url=$_SESSION['pre_url']??$url;
	    	    $response = array(
	    	    	'isVerified' => 1,
	    	    	'url' => $url
	    	    );
	    	    echo json_encode($response);
	    	}
	    	else
	    	{
	    		$_SESSION['userId'] = $getIfAlready[0]['Id'];
	    		$response = array(
	    	    	'isVerified' => 0
	    	    );
	    	    echo json_encode($response);
	    	}
    	}
		else
	    {
	      	$insertData = array(
	      		'mobno' => $_POST['mobileNumber']
	      	);
	      	$this->db->insert('users',$insertData);
	      	$_SESSION['userId'] = $this->db->insert_id();
	      	$response = array(
    	    	'isVerified' => 0
    	    );
    	    echo json_encode($response);
	    }
	}
	
	function postLogin()
	{	
	    
	    $getIfAlready = $this->db->query('select * from users where email="'.$_POST['email'].'"')->result_array();
	    if(count($getIfAlready) > 0 && $getIfAlready[0]['password'] == $_POST['password'])
	    {
			$curr_sess_id=time().rand(5555,9999).$getIfAlready[0]['Id'];
			$_SESSION['userId'] = $getIfAlready[0]['Id'];
			$_SESSION['name'] = $getIfAlready[0]['name'];
    	    $_SESSION['mobno'] = $getIfAlready[0]['mobno'];
    	    $_SESSION['email'] = $getIfAlready[0]['email'];
    	    $_SESSION['password'] = $getIfAlready[0]['password'];
    	    $_SESSION['gender'] = $getIfAlready[0]['gender'];
    	    $_SESSION['image'] = $getIfAlready[0]['image'];
    	    $_SESSION['isLogin'] = 1;
    	    $_SESSION['class'] = $getIfAlready[0]['class'];
    	    $_SESSION['email_status']=$getIfAlready[0]['email_verify'];
			$_SESSION['curr_session_id']=$curr_sess_id;
			$this->db->query('update users set curr_session_id="'.$curr_sess_id.'" where Id="'.$getIfAlready[0]['Id'].'"');
			//$_SESSION['isApplied'] = 1;
			if(!isset($_SESSION['isApplied']))
			{
			 
			    //$url= $_SESSION['previousURl'];   
			    $url='home/student_documents';
			}
			else
			{
			    $url= base_url().'apply/scholarship-test-apply-list';
			}
			if($getIfAlready[0]['institute_approved'] ==1)
			{
			    //$url= $_SESSION['previousURl'];   
			    $url='home/my_activity';
			}
			else
			{
			    $url= base_url().'course';
			}
			//die($url);
			if($_SESSION['email_status']==0)
            {
                $this->session->set_flashdata('success', 'OTP has been send your email id check inbox or spam folder !');   
                redirect('EmailSend/email_opt_send','refresh');
            }
    	    return redirect($url,'refresh');
    	}
		else
	    {
	      $_SESSION['status'] = 'error';
	      $_SESSION['message'] = 'Invalid Credentials';
		  redirect('home/new_login','refresh');
	    }
	}
	
	function login()
	{
	   // echo "<pre>";
	   // print_r($_SESSION);
	   // die();
		$page_data['page_name'] 	= 'login';
		$page_data['page_name'] 	= 'new_login';
		//$_SESSION['pre_url']=$_SERVER['HTTP_REFERER']??'/';
	   $this->load->view('front/index',$page_data);
	}

	function new_login()
	{
		$page_data['page_name'] 	= 'new_login';
	   $this->load->view('front/index',$page_data);
	}
	
	function registration()
	{
	     $page_data['page_name'] 	= 'registration';
        $this->load->view('front/index',$page_data);
	}
	// qiuz exam controller 
	function quizexams()
	{
	     $page_data['page_name'] 	= 'quizexam';
        $this->load->view('front/index',$page_data);
	}
	// controller for challange
	function challange()
	{
	     $page_data['page_name'] 	= 'challange';
        $this->load->view('front/index',$page_data);
	}
	// 25 january 2023 controller for refferal page
	function refferal()
	{
	     $page_data['page_name'] 	= 'refferal';
        $this->load->view('front/index',$page_data);
	}
	function explore()
	{
	     $page_data['page_name'] 	= 'explore';
        $this->load->view('front/index',$page_data);
	}
	 public function course_video()
    {
    	  $page_data['page_name']  = 'course_video';
        $this->load->view('front/index',$page_data);
    }

    public function newRegistration($id)
    {
    	$page_data['page_name']  = 'newRegistration';
    	$page_data['id']  = $id;
        $this->load->view('front/index',$page_data);

    }
   function newRegister()
	{	
		$getIfAlreadyIp=$this->db->query('select * from userrefferal where email="'.$_POST['email'].'"')->result_array();
		if (count($getIfAlreadyIp)>0){
			$_SESSION['status'] = 'error';
	        $_SESSION['message'] = 'You have already used this refferal code';
	        return redirect('home/new_login','refresh');
		}
	    $getIfAlready = $this->db->query('select * from users where email="'.$_POST['email'].'"')->result_array();
	    if(count($getIfAlready) > 0)
	    {
	        $_SESSION['status'] = 'error';
	        $_SESSION['message'] = 'Email Already Exists';
	        return redirect('home/registration','refresh');
	    }
	    move_uploaded_file($_FILES['image']['tmp_name'],'upload/'.$_FILES['image']['name']);
	    $_POST['image'] = 'upload/'.$_FILES['image']['name'];
	    $parentId = $_POST['id'];
	    unset($_POST['id']);
	    $this->db->insert('users',$_POST);
	    $id = $this->db->insert_id();
	    $parnetEarn=$this->db->query('select * from refferal')->result_array();	
	    $instdata=array(
	    	'parentId'=>$parentId,
	    	'email'=>$_POST['email'],
	    	'childId'=>$id,
	    	'earn'=>$parnetEarn[0]['old_user'],
	    	);
	    if($this->db->insert('userrefferal',$instdata))
	    { 
	    	$parnetRefferal =$this->db->query('select * from refferal')->result_array();
	    	$this->db->query('update users set wallet=wallet +"'.$parnetRefferal[0]['old_user'] .'" where Id='.$parentId);
	    	$_SESSION['userId'] = $id;
		    $_SESSION['name'] = $_POST['name'];
		    $_SESSION['mobno'] = $_POST['mobno'];
		    $_SESSION['email'] = $_POST['email'];
		    $_SESSION['password'] = $_POST['password'];
		    $_SESSION['gender'] = $_POST['gender'];
		    $_SESSION['class'] = $_POST['class'];
		     $_SESSION['isLogin'] = 1;
		    $_SESSION['image'] = 'upload/'.$_FILES['image']['name'];
		    return redirect('/','refresh');
	    }else{
	    		$_SESSION['status'] = 'error';
	        	$_SESSION['message'] = 'Something Went Wrog';
	        	return redirect('home/registration','refresh');
	    }
	    
	}
	public function view_course_detail($id)
    {		$page_data['page_name']  = 'view_course_detail';
       
        $this->load->view('front/index',$page_data);
    }
    public function frenchise($slug)
    {	
    	$page_data['course']=$this->db->query('select * from frenchise_details where slug="'.$slug.'"')->result_array();  
    	
    	$page_data['page_name']  = 'frenchise';
      $this->load->view('front/index',$page_data);
    }
    	public function link_to_embed($post_vedio)
	{
		if($post_vedio==''){
			return 0;
		}else{
		if (strpos($post_vedio, 'youtube.com') !== false) 
		{
		   $string = $post_vedio;

		   $search = '/youtube\.com\/watch\?v=([a-zA-Z0-9]+)/smi';
		   $replace= "youtube.com/embed/$1"; 
		}
		else if(strpos($post_vedio, 'youtu.be') !== false)
		{
			$string = $post_vedio;

			$search = '/youtu\.be\/([a-zA-Z0-9]+)/smi';
			$replace= "youtube.com/embed/$1";   
		}
		else
		{
			$post_vedio = $post_vedio;  
		}
		$embed_post_vedio = preg_replace($search,$replace,$string);

		return $embed_post_vedio;

		}

	}
	public function view_course($slug)
    {

    	$page_data['course'] = $this->db->query('select * from subject where slug="'.$slug.'"')->result_array();
        $page_data['page_name']   = 'view_course';
         $_SESSION['pre_url'] =  current_url()??'/';
         $_SESSION['previousURl'] = current_url();	
    //     echo "<pre>";
	   // print_r(previous_url());
	   // die();
        $this->load->view('front/index',$page_data);
        	
    }

   function seeallDemo()
	{
	    $data['course'] = $this->db->query('select * from subject ')->result_array();
	    // $data['otherexams'] = $this->db->query('select * from exam_tbl where ex_id!='.$id)->result_array();
	    $data['page_name'] 	= 'seeall';
        $this->load->view('front/index',$data);
	}
   function postQueries()
	{
		extract($_POST);
	     	$insertdata = array(
    	    	'course_id'=>$_POST['id'],
    	   	'name'=>$_POST['name'],
    	   	'phoneNumber'=>$_POST['number'],
    	   	'email_id'=>$_POST['email'],
    	   	'other_queries'=>$_POST['queries'],
    	   	);
    	   		$delpoli=$this->db->insert('queries',$insertdata);
       	   
        if($delpoli)
        {
        	$res = array("status" => "success");
        }
        else
        {
        	$res = array("status" => "failed");
        }
        echo json_encode($res);
    }

    function copyright()
	{
	   $data['page_name'] 	= 'copyright';
      $this->load->view('front/index',$data);
	}
	 function cancellation()
	{
	   $data['page_name'] 	= 'cancellation';
      $this->load->view('front/index',$data);
	}
	 function privacy_policy()
	{
	   $data['page_name'] 	= 'privacy_policy';
      $this->load->view('front/index',$data);
	}
	 function conditions()
	{
	   $data['page_name'] 	= 'conditions';
      $this->load->view('front/index',$data);
	}
	 function offline($id)
	{	
		$data['video'] = $this->db->query('select * from course_video where course_id="'.$id.'"')->result_array();  
	   $data['page_name'] 	= 'offline';
      $this->load->view('front/index',$data);
	}
	function contact()
	{
	   $data['page_name'] 	= 'about';
      $this->load->view('front/index',$data);
	}
	function about()
	{
	   $data['page_name'] 	= 'about_us';
      $this->load->view('front/index',$data);
	}
	public function postcontact()
	{
		extract($_POST);
		$insertdata = array(
    	   'name'=>$_POST['name'],
    	   'phoneNumber'=>$_POST['mobile'],
    	   'email_id'=>$_POST['email'],
    	   'other_queries'=>$_POST['message'],
    	   

    	   	);
	    $delpoli=$this->db->insert('contact_us',$insertdata);
       	if($delpoli)
        {
        	 $response = array(
    	            'status' => 'success'
    	        );
       	}else{
        	    $response = array(
        	        'status' => 'error',
        	        'message' => 'error',);  
   	    }
   	   	echo json_encode($response);
   	}
   function MoreOffline()
	{
	   $data['page_name'] 	= 'MoreOffline';
      $this->load->view('front/index',$data);
	}
	function newpdf()
	{
	   $data['page_name'] 	= 'newpdf';
      $this->load->view('front/index',$data);
	}
	function CourseExams($id)
	{	
	   $data['page_name'] 	= 'CourseExams';
      $this->load->view('front/index',$data);
      if($_SESSION['name']=''){
      $_SESSION['previousURl'] = current_url();
     	}else{
     	unset($_SESSION['previousURl']);
     	} 
	}
	function enrollExams($id)
	{	
		if(isset($_SESSION['name']))
	    {
	        $data['exams'] = $this->db->query('select * from exam_tbl where ex_id='.$id)->result_array();
	        if($data['exams'][0]['examPrice'] > 0)
	        {
	            date_default_timezone_set('Asia/Kolkata');
	            $insertdata = array(
                    'Id' => null,
                    'examId' => $id,
                    'paymentStatus' => 0,
                    'paymentDate' => date('Y-m-d H:i:s A'),
                    'userId' => $_SESSION['userId'],
                    'price' => $data['exams'][0]['examPrice'],
                );
                $insertorder = $this->db->insert('orders',$insertdata);
	            $data['merchant_key'] = '0w9tJgbZ';
                $data['Salt'] = 'HgXJobb4AE';
                $data['txnid'] = substr(hash('sha256', mt_rand() . microtime()), 0, 20);
                $data['total_price'] = $data['exams'][0]['examPrice'];
                $data['udf1']=$this->db->insert_id();
                $data['udf2']='';
                $data['udf3']='';
                $data['udf4']='';
                $data['udf5']='';
                $data['userDetails'] = $_SESSION['mobno'];    
                $data['firstName'] = $_SESSION['name'];
                $hashstring = $data['merchant_key'] . '|' . $data['txnid'] . '|' . $data['total_price'] . '|' . $data['exams'][0]['ex_title'] . '|'.$_SESSION['name'] . '|' . $_SESSION['email'] .'|'.$data['udf1'].'|' .$data['udf2'].'|' .$data['udf3'].'|'.$data['udf4'].'|'.$data['udf5'].'||||||'. $data['Salt'];
        
                $hash = strtolower(hash('sha512', $hashstring));
                $data['hash'] = $hash;
                
                   $data['page_name'] 	= 'pay_u_money_checkout';
                 $this->load->view('front/index',$data); 
                // $this->load->view('pay_u_money_checkout',$data);
	        }
	        else
	        {
				
	            date_default_timezone_set('Asia/Kolkata');
	            $insertdata = array(
                    'Id' => null,
                    'examId' => $id,
                    'paymentStatus' => 1,
                    'paymentDate' => date('Y-m-d H:i:s A'),
                    'userId' => $_SESSION['userId'],
                    'price' => $data['exams'][0]['examPrice'],
                );
                $insertorder = $this->db->insert('orders',$insertdata);
               $data['selQuest'] = $this->db->query("SELECT * FROM image_question_tbl WHERE exam_id=".$data['exams'][0]['ex_id'])->result_array();
                $rows = count($data['selQuest']);
                $data['totalQuestions'] = $rows;
                $page_rows = $data['exams'][0]['ex_questlimit_display'];
                $last = ceil($rows/$page_rows);
             
            	if($last < 1){
            		$last = 1;
            	}
            	if(!isset($_GET['pn']))
            	{
            	    $this->db->query('update image_exam_answers set exans_status="old" where exam_id='.$data['exams'][0]['ex_id'].' and axmne_id='.$_SESSION['userId']);
            	}
             
            	$pagenum = 1;
             
            	if(isset($_GET['pn'])){
            		$pagenum = preg_replace('#[^0-9]#', '', $_GET['pn']);
            	}
             
            	if ($pagenum < 1) { 
            		$pagenum = 1; 
            	} 
            	else if ($pagenum > $last) { 
            		$pagenum = $last; 
            	}
             
            	$limit = 'LIMIT ' .($pagenum - 1) * $page_rows .',' .$page_rows;
            	$data['selQuest'] = $this->db->query("SELECT * FROM image_question_tbl WHERE exam_id=".$data['exams'][0]['ex_id']." ".$limit)->result_array();
            	$data['paginationCtrls'] = '';
             
            	if($last != 1){
             
                	if ($pagenum > 1) {
                        $previous = $pagenum - 1;
                		// $data['paginationCtrls'] .= '<a href="'.base_url().'home/enrollExams/'.$data['exams'][0]['ex_id'].'?pn='.$previous.'"  class="btn btn-secondary p-3 pl-4 pr-4" onclick="return Next(this);">Previous</a> &nbsp; &nbsp; ';
                    }
                 
                	if ($pagenum != $last) {
                        $next = $pagenum + 1;
                        // $data['paginationCtrls'] .= ' &nbsp; &nbsp; <a href="'.base_url().'home/enrollExams/'.$data['exams'][0]['ex_id'].'?pn='.$next.'" class="btn btn-success p-3 pl-4 pr-4 ml-5" onclick="return saveNext(this);">Save and next</a> ';
                        // $data['paginationCtrls'] .= ' &nbsp; &nbsp; <a href="'.base_url().'home/enrollExams/'.$data['exams'][0]['ex_id'].'?pn='.$next.'" class="btn btn-secondary p-3 pl-4 pr-4 ml-5" onclick="return Next(this);">Next</a> ';
                    }
            	}
            	$data['section']= $this->db->query('select * from marks_management where examId='.$id)->result_array();
               	$data['otherexams'] = $this->db->query('select * from exam_tbl where ex_id!='.$id)->result_array();
				$data['page_name'] = 'image_enroll';

				// echo "<pre>";
				// print_r($data);
				// die();
				$this->load->view('front/index',$data);   
	        }
	    }else
	    {	
	      	if(isset($_SESSION['userId']))
	    	{
	    		return redirect(base_url().'step1-login','refresh');       
	    	}else{
	    		return redirect('home/new_login','refresh');       
	    	}
	    }
	}

	function saveImageAnswer()
	{
	    extract($_POST);
	    $_SESSION['prevTime'] = $time;
        $exmne_id = $_SESSION['userId'];
        
        $selAns = $this->db->query("SELECT * FROM image_exam_answers WHERE axmne_id='$exmne_id' AND exam_id='$exam_id' and exans_status='new'")->result_array();
        if(count($selAns) > 0)
        {

            if(count($_REQUEST['answer']) > 0)
            {
                foreach ($_REQUEST['answer'] as $key => $value) {
                if ($value['correct']==''||$value['correct']==null){}else{
                			
                $value = $value['correct'];
        			 $checkIfAlreadyQuestions= $this->db->query("SELECT * FROM image_exam_answers WHERE axmne_id='$exmne_id' AND exam_id='$exam_id' and exans_status='new' and quest_id=".$key)->result_array();
        			  if(count($checkIfAlreadyQuestions) > 0)
        			 {
        		  	    $update = $this->db->query('update image_exam_answers set exans_answer="'.$value.'" where axmne_id='.$exmne_id.' and exam_id='.$exam_id.' and quest_id='.$key);
        			 }else
        			 {
        			     $update = $this->db->query("INSERT INTO image_exam_answers(axmne_id,exam_id,quest_id,exans_answer) VALUES('$exmne_id','$exam_id','$key','$value')");
        			 }
        			}
      
        		}
            }
        }else
        {
            $updLastAns = $this->db->query("UPDATE image_exam_answers SET exans_status='old' WHERE axmne_id='$exmne_id' AND exam_id='$exam_id'");
            if(count($_REQUEST['answer']) > 0)
            {
                foreach ($_REQUEST['answer'] as $key => $value) {
        			 $value = $value['correct'];
        		  	 $insAns = $this->db->query("INSERT INTO image_exam_answers(axmne_id,exam_id,quest_id,exans_answer) VALUES('$exmne_id','$exam_id','$key','$value')");
        		}
            }
        }
	}

	function submitImageExam()
	{
	   extract($_POST);
	   // $i =0;
	   // echo $_REQUEST['answer']['correct'];
	   // die();
	   unset($_SESSION['prevTime']);
        $exmne_id = $_SESSION['userId'];
        $selAns = $this->db->query("SELECT * FROM image_exam_answers WHERE axmne_id='$exmne_id' AND exam_id='$exam_id' and exans_status='new'")->result_array();
        $section=$this->db->query('select * from marks_management')->result_array();
        if(count($selAns) > 0)
        {
            if(count($_REQUEST['answer'])> 0)
            {
            	
               foreach($_REQUEST['answer'] as $key => $value) {
               	 if ($value['correct']==''||$value['correct']==null){}else{
               		$value = $value['correct']; 
               		$checkIfAlready = $this->db->query("SELECT * FROM image_exam_answers WHERE axmne_id='$exmne_id' AND exam_id='$exam_id' and exans_status='new' and quest_id=".$key)->result_array();
        			 			if(count($checkIfAlready) > 0){
        		  	    			$update = $this->db->query('update image_exam_answers set exans_answer="'.$value.'" where axmne_id='.$exmne_id.' and exam_id='.$exam_id.' and quest_id='.$key);
        			 			}else{
        			 				for($i=1; $i< count($_REQUEST['answer']);$i++){
                		 		$value = $value['correct'][$i]; 
                		 		$update = $this->db->query("INSERT INTO image_exam_answers(axmne_id,exam_id,quest_id,exans_answer) VALUES('$exmne_id','$exam_id','$key','$value')");
                			}
                		}
        			 }
        			 
        		}
        		if($update)
        		{
        			 $res = array("res" => "success");
        		}
        		else
        		{
        			 $res = array("res" => "failed");
        		}
            }else
            {
                $res = array("res" => "success");
            }
        }else
        {
            $updLastAns = $this->db->query("UPDATE image_exam_answers SET exans_status='old' WHERE axmne_id='$exmne_id' AND exam_id='$exam_id'");
            if(count($_REQUEST['answer']) > 0)
            {

                	foreach ($_REQUEST['answer'] as $key => $value) {
                		 if ($value['correct']==''||$value['correct']==null){}else{
                		 	$value = $value['correct'];
          					$data=explode(',', $value);
          					$answer=$data[0];
          					$subject=$data[1];
          					$section=$data[2];
          							$insAns = $this->db->query("INSERT INTO image_exam_answers(axmne_id,exam_id,quest_id,exans_answer,subject,section) VALUES('$exmne_id','$exam_id','$key','$answer','$subject','$section')");
   
          			      // end of section if condition         					
                			
                		}
                	}
		        		if($insAns)
		        		{
		        			 $res = array("res" => "success");
		        		}
		        		else
		        		{
		        			 $res = array("res" => "failed");
		        		}
            }else
            {
                $res = array("res" => "success");
            }
        }
		
        $selScore = $this->db->query("SELECT * FROM image_question_tbl eqt INNER JOIN image_exam_answers ea ON eqt.id = ea.quest_id AND eqt.exam_answer = ea.exans_answer  WHERE ea.axmne_id=".$_SESSION['userId']." AND ea.exam_id=".$exam_id." AND ea.exans_status='new' ")->result_array();
        $selQuest = $this->db->query("SELECT * FROM image_question_tbl eqt INNER JOIN image_exam_answers ea ON eqt.id = ea.quest_id WHERE eqt.exam_id=".$exam_id." AND ea.axmne_id=".$_SESSION['userId']." AND ea.exans_status='new' ")->result_array();
        $score = count($selScore);
        $over = count($selQuest);
        if($over > 0)
        {
        		$ans = $score / $over * 100;
        }else{
        		$ans = 1;
        }
        $attemptdata = array(
        	'exmne_id' => $_SESSION['userId'],
        	'exam_id' => $exam_id,
        	'examat_status' => (($ans >= 70) ? 'Passed' : 'Failed')
       	);
       	$examanswer = array(
        	'exmne_id' => $_SESSION['userId'],
        	'exam_id' => $exam_id,
        	'examat_status' => (($ans >= 70) ? 'Passed' : 'Failed')
       	);
       	$this->db->insert('exam_attempt_details	',$examanser);
        echo json_encode($res);
	}
	// function end

	function Exams()
	{
	   $data['page_name'] 	= 'exams';
      $this->load->view('front/index',$data);
	}

	function form()
	{
	   $data['page_name'] 	= 'newForm';
      $this->load->view('front/index',$data);
	}
	
	function postScholarship()
	{
	    extract($_POST);
		$uid=0;$pass=$_SESSION['password'];
		$email=$_SESSION['email'];
		$getIfAlready = $this->db->query("select * from users where email='$email'")->result_array();
		if(count($getIfAlready)>0)
		{
			$uid=$getIfAlready[0]['Id'];
			$mess='Please Login and get This Test Deatils.';
		}
		else
		{
			
			$data_user['name'] = $_SESSION['name'];
			$data_user['mobno'] = $_SESSION['mobno'];
			$data_user['email'] = $email;
			$data_user['password'] = $_SESSION['password'];
			$data_user['gender'] = $_SESSION['gender'];			
			
			$this->db->insert('users',$data_user);
	    	//$uid = $this->db->insert_id();
			$mess='Login Detail For Test is Email-'.$email.' Password- '.$pass;
	    
		}
		$getIfAlready = $this->db->query("select * from users where email='$email'")->result_array();
		$uid=$getIfAlready[0]['Id'];
		$insertdata = array(
    	   'candedate_name'=>$_SESSION['name'],
    	   'email_Contact'=>$email,
    	   'tenthType' => $_POST['tenthType'],
    	   'twelthType' => $_POST['twelthType'],
    	   'tenth'=> ($_POST['tenthType'] == 'Passout' ? $_POST['tenth'] : NULL),
    	   'twelfth'=>($_POST['twelthType'] == 'Passout' ? $_POST['tenth'] : NULL),
		   'user_id'=>$_SESSION['userId'],
		);
		
		$delpoli=$this->db->insert('candedate_details',$insertdata);

		$data['name'] = $_SESSION['name'];
		$data['email'] = $email;
		$data['user_id'] = $uid;
		$data['mobile'] = $_SESSION['mobno'];
		$data['pincode'] = $_POST['pincode']??000000;
		$data['scholar_id'] = $_POST['scholar_id'];	
		$data['roll_no'] = rand(100000,999999).$_POST['scholar_id'];				
		$insert= $this->db->insert('scholarship_apply_form',$data);

       	if($delpoli)
        {
			$response = array(
				'status' => 'success',
				'message' => $mess,				
			);
       	}
		else
		{
			$response = array(
				'status' => 'error',
				'message' => 'error1',
				'es'=>$getIfAlready
			);  
   	    }
   	   	echo json_encode($response);   
	}
	
	public function postCandedate()
	{
		extract($_POST);
		$uid=0;$pass=rand(10000,99999);
		$email=$_POST['studentEmailPhoneNumber'];
		$getIfAlready = $this->db->query("select * from users where email='$email'")->result_array();
		if(count($getIfAlready)>0)
		{
			$uid=$getIfAlready[0]['Id'];
			$mess='Please Login and get This Test Deatils.';
		}
		else
		{
			
			$data_user['name'] = $_POST['candedate'];
			$data_user['mobno'] = $_POST['studentNumber'];
			$data_user['email'] = $email;
			$data_user['password'] = $pass;
			$data_user['gender'] = 'none';			
			
			$this->db->insert('users',$data_user);
	    	//$uid = $this->db->insert_id();
			$mess='Login Detail For Test is Email-'.$email.' Password- '.$pass;
	    
		}
		$getIfAlready = $this->db->query("select * from users where email='$email'")->result_array();
		$uid=$getIfAlready[0]['Id'];
		$insertdata = array(
    	   'candedate_name'=>$_POST['candedate'],
    	   'cadedate_father_name'=>$_POST['fatherName'],
    	   'father_occuptation'=>$_POST['occupation'],
    	   'adhar_number'=>$_POST['adharcardNumber'],
    	   'dob'=>$_POST['dateofbirth'],
    	   'community'=>$_POST['communtiy'],
    	   'address'=>$_POST['address'],
    	   'contact'=>$_POST['studentNumber'],
    	   'father_contact'=>$_POST['studentFatherNumber'],
    	   'email_Contact'=>$email,
    	   'tenthType' => $_POST['tenthType'],
    	   'twelthType' => $_POST['twelthType'],
    	   'tenth'=> ($_POST['tenthType'] == 'Passout' ? $_POST['tenth'] : NULL),
    	   'twelfth'=>($_POST['twelthType'] == 'Passout' ? $_POST['tenth'] : NULL),
    	   'neet'=>$_POST['neet'],
    	   'admission'=>$_POST['Admisson'],
		   'user_id'=>$uid,
		);
		
		$delpoli=$this->db->insert('candedate_details',$insertdata);

		$data['name'] = $_POST['candedate'];
		$data['email'] = $email;
		$data['user_id'] = $uid;
		$data['mobile'] = $_POST['studentNumber'];
		$data['address'] = $_POST['address'];
		$data['pincode'] = $_POST['pincode']??000000;
		$data['scholar_id'] = $_POST['scholar_id'];	
		$data['roll_no'] = rand(100000,999999).$_POST['scholar_id'];				
		$insert= $this->db->insert('scholarship_apply_form',$data);

       	if($delpoli)
        {
            $_SESSION['isApplied'] = 1;
			$response = array(
				'status' => 'success',
				'message' => $mess,				
			);
       	}
		else
		{
			$response = array(
				'status' => 'error',
				'message' => 'error1',
				'es'=>$getIfAlready
			);  
   	    }
   	   	echo json_encode($response);
   	}
   function mainblogPage($slug)
	{	
		$data['blog']=$this->db->query('select * from blog where slug="'.$slug.'"')->result_array();
	   $data['page_name'] 	= 'mainBlog';
      $this->load->view('front/index',$data);
	}
	function blogs()
	{
	   $data['page_name'] 	= 'blog_pages';
      $this->load->view('front/index',$data);
	}
	function new_home()
	{
	   $data['page_name'] 	= 'new_home';
      $this->load->view('front/index',$data);
	}
    function course_page($slug)
	{
	    $data['class_table']=$this->db->query('select * from class where slug="'.$slug.'"')->result_array();
	    $data['course_name']='JEE';
	   $data['page_name'] 	= 'course_page';
      $this->load->view('front/index',$data);
	}   
	
	function course_detail($slug)
	{
	    $data['class_table']=$this->db->query('select * from class where slug="'.$slug.'"')->result_array();
	    $data['detail']=$this->db->query('select * from courseDetail where mainCourseId='.$data['class_table'][0]['Id'])->result_array();
	   $data['page_name'] 	= 'course_detail';
      $this->load->view('front/index',$data);
	}
	function faq_new()
	{
	  
	   $data['page_name'] 	= 'faq';
      $this->load->view('front/index',$data);
	}
	function join_henry()
	{
	  $data['join_henry_d']= $this->db->query("select * from join_henry")->result_array();
	   $data['page_name'] 	= 'join_henry';
	   if(count($_POST)>0)
        {
        //   echo "<pre>";
        //   print_r($_POST);
           //die();
            if($_POST['name']=='' || $_POST['Fname']==''||$_POST['Mname']=='' || $_POST['admission_for']==0)
            {
                $this->session->set_flashdata('error', 'Please Fill Up Form !');
	            redirect('home/join_henry', 'refresh');
	            die();
            }
            
            $data_in['name'] =	$data_u['name']= $_POST['name'];
            
            $data_in['gender'] = $data_u['gender'] =$_POST['gender']??$_SESSION['gender'];
	    	$data_in['email']  = $email= $data_u['email']= $_POST['email']??$_SESSION['email'];
	    	$data_in['mobile'] = $data_u['mobno']= $_POST['mobile']??$_SESSION['mobno'];
	    	
	    	$data_u['password']=$_POST['password']??'1233';
	    	$data_u['class'] =$_POST['admission_for'];
	    	 
	    	$getIfAlready = $this->db->query("select * from users where email='$email'")->result_array();
	    	$getIfAlready1 = $this->db->query("select * from admission_students where email='$email'")->result_array();
    	    if(count($getIfAlready) > 0 || count($getIfAlready1) > 0)
    	    {
    	       
    	        $this->session->set_flashdata('error', 'Email Already Exists !');
	            return redirect('home/join_henry', 'refresh');
	            die();
    	    }
            if(!isset($_SESSION['userId']))
            {
                if($_POST['password']!=$_POST['cpassword'])
                {
                    $this->session->set_flashdata('error', 'Password Confirm Password Not Match !');
    	            return redirect('home/join_henry', 'refresh');
    	            die();
                }
        	    
        	    $this->db->insert('users',$data_u);
        	    $uid = $this->db->insert_id();
            }
            else
            {
                $uid=$_SESSION['userId'];
            }
            
            
            $data_in['father_name'] = $_POST['Fname'];
            $data_in['father_mobile'] = $_POST['fmobile'];
            $data_in['mother_name'] = $_POST['Mname'];
	    	$data_in['admission_for_id'] = $classid=$_POST['admission_for'];
	    	$data_in['remark'] = $_POST['remark'];
	    	$data_in['admission_id'] = 'H'.rand(11111,999999);
	    	$data_in['admission_date'] = date('Y-m-d');
	    	$data_in['user_id'] = $uid;
	    	
	    	$getClasses= $this->db->query("select * from class where Id ='$classid'")->result_array();
	    	
	    	$data_in['admission_for'] = $getClasses[0]['className']??'N/A';
	    	
			$insert= $this->db->insert('admission_students',$data_in);
			$this->session->set_flashdata('success', ' You Have Successfully Register For Admission !');
			return $this->postLogin();
	        //redirect('home/join_henry', 'refresh');
        }
      $this->load->view('front/index',$data);
	}

    public function pdf_content_show($pdf)
    {
        $data['page_name'] 	= 'pdf_show';
        $data['pdf'] 	= $pdf;
        $this->load->view('front/pages/pdf_show',$data);
    }
    public function student_documents()
    {
        if(!isset($_SESSION['userId']))
        {
            redirect('home/new_login','refresh');
        }
        if($_SESSION['email_status']==0)
        {
            $this->session->set_flashdata('success', 'OTP has been send your email id check inbox or spam folder !');   
            redirect('EmailSend/email_opt_send','refresh');
        }
        $uid=$_SESSION['userId'];
        $page_data['std_info'] =$this->db->query("select * from admission_students where user_id ='$uid'")->result_array();
        if(count($page_data['std_info'])==0)
        {
            $u_info = $this->db->query("select * from users where Id='$uid'")->result_array();
            $data_in['name'] =	 $u_info[0]['name'];
            
            $data_in['gender'] =  $u_info[0]['gender'];
	    	$data_in['email']  =  $u_info[0]['email'];
	    	$data_in['mobile'] =  $u_info[0]['mobno'];
	        $data_in['father_mobile'] =  $u_info[0]['mobno'];
	        
	    	$data_in['admission_for_id'] =$classid= $u_info[0]['class'];
	    	
	    	$data_in['admission_id'] = 'H'.rand(11111,999999);
	    	$data_in['admission_date'] = $u_info[0]['created_at'];
	    	$data_in['user_id'] = $uid;
	    	
	    	$getClasses= $this->db->query("select * from class where Id ='$classid'")->result_array();
	    	
	    	$data_in['admission_for'] = $getClasses[0]['className']??'N/A';
	    	
			$insert= $this->db->insert('admission_students',$data_in);
	    	 
	    	
        }
        $page_data['std_info'] =$this->db->query("select * from admission_students where user_id ='$uid'")->result_array();
        $page_data['std_info_sess'] =$this->db->query("select * from users where Id ='$uid'")->result_array();
        // echo "<pre>";
        // print_r(count($page_data['std_info']));
        // die();
		$page_data['page_name'] = 'student_documents';
        $this->load->view('course/index',$page_data);
    }
    
    public function my_activity()
    {
        if(!isset($_SESSION['userId']))
        {
            redirect('home/new_login','refresh');
        }
        if($_SESSION['email_status']==0)
        {
            $this->session->set_flashdata('success', 'OTP has been send your email id check inbox or spam folder !');   
            redirect('EmailSend/email_opt_send','refresh');
        }
        $uid=$_SESSION['userId'];
        $page_data['std_info'] =$this->db->query("select * from admission_students where user_id ='$uid'")->result_array();
        if(count($page_data['std_info'])==0)
        {
            $u_info = $this->db->query("select * from users where Id='$uid'")->result_array();
            $data_in['name'] =	 $u_info[0]['name'];
            
            $data_in['gender'] =  $u_info[0]['gender'];
	    	$data_in['email']  =  $u_info[0]['email'];
	    	$data_in['mobile'] =  $u_info[0]['mobno'];
	        $data_in['father_mobile'] =  $u_info[0]['mobno'];
	        
	    	$data_in['admission_for_id'] =$classid= $u_info[0]['class'];
	    	
	    	$data_in['admission_id'] = 'H'.rand(11111,999999);
	    	$data_in['admission_date'] = $u_info[0]['created_at'];
	    	$data_in['user_id'] = $uid;
	    	
	    	$getClasses= $this->db->query("select * from class where Id ='$classid'")->result_array();
	    	
	    	$data_in['admission_for'] = $getClasses[0]['className']??'N/A';
	    	
			$insert= $this->db->insert('admission_students',$data_in);
	    	 
	    	
        }
        $page_data['std_info'] =$this->db->query("select * from admission_students where user_id ='$uid'")->result_array();
        $page_data['std_info_sess']=$new_sess =$this->db->query("select * from users where Id ='$uid'")->result_array();
        if($new_sess[0]['class']!=$_SESSION['class'])
        {
          redirect('home/logout','refresh');
        }
        // echo "<pre>";
        // print_r($_SESSION);
        // die();
		$page_data['page_name'] = 'my_activity';
        $this->load->view('course/index',$page_data);
    }
    public function my_photos_sign()
    {
        if(!isset($_SESSION['userId']))
        {
            redirect('home/new_login','refresh');
        }
        if($_SESSION['email_status']==0)
        {
            $this->session->set_flashdata('success', 'OTP has been send your email id check inbox or spam folder !');   
            redirect('EmailSend/email_opt_send','refresh');
        }
        $uid=$_SESSION['userId'];
        $page_data['std_info'] =$this->db->query("select * from admission_students where user_id ='$uid'")->result_array();
        if(isset($_POST['btn_img']))
        {
           if($_FILES['doc_img']['name']!='')
           {
               $flname='upload/my_doc/p'.$uid.$_FILES['doc_img']['name'];
               move_uploaded_file($_FILES['doc_img']['tmp_name'],$flname);
               $this->db->query('update admission_students set doc_img="'.$flname.'" where user_id="'.$uid.'"');
               $st='success';$mess="Your Photo Uploaded Successfully !";
               
           }
           else
           {
               $st='error';$mess="Please Uploaded Photo !";
           }
           $this->session->set_flashdata($st, $mess);
			redirect('home/my_photos_sign', 'refresh');
        }
        if(isset($_POST['btn_sign_img']))
        {
            if($_FILES['doc_sign']['name']!='')
            {
                $flname='upload/my_doc/'.$uid.$_FILES['doc_sign']['name'];
               move_uploaded_file($_FILES['doc_sign']['tmp_name'],$flname);
               $this->db->query('update admission_students set doc_sign="'.$flname.'" where user_id="'.$uid.'"');
               $st='success';$mess="Your Sign Uploaded Successfully !";
            }
            else
            {
                $st='error';$mess="Please Uploaded Sign !";
            }
            $this->session->set_flashdata($st, $mess);
            redirect('home/my_photos_sign', 'refresh');
        }
		$page_data['page_name'] = 'my_photos_sign';
        $this->load->view('course/index',$page_data);
    }
    public function high_school()
    {
        if(!isset($_SESSION['userId']))
        {
            redirect('home/new_login','refresh');
        }
        if($_SESSION['email_status']==0)
        {
            $this->session->set_flashdata('success', 'OTP has been send your email id check inbox or spam folder !');   
            redirect('EmailSend/email_opt_send','refresh');
        }
        $uid=$_SESSION['userId'];
        $page_data['std_info'] =$this->db->query("select * from admission_students where user_id ='$uid'")->result_array();
        if(isset($_POST['btn_img']))
        {
           if($_FILES['doc_img']['name']!='')
           {
               $flname='upload/my_doc/h'.$uid.$_FILES['doc_img']['name'];
               move_uploaded_file($_FILES['doc_img']['tmp_name'],$flname);
               $this->db->query('update admission_students set high_school_img="'.$flname.'" where user_id="'.$uid.'"');
               $st='success';$mess="Your High School Document Uploaded Successfully !";
               
           }
           else
           {
               $st='error';$mess="Please Upload High School Document !";
           }
           $this->session->set_flashdata($st, $mess);
			redirect('home/high_school', 'refresh');
        }
        
		$page_data['page_name'] = 'high_school';
        $this->load->view('course/index',$page_data);
    }
    
    public function inter()
    {
        if(!isset($_SESSION['userId']))
        {
            redirect('home/new_login','refresh');
        }
        if($_SESSION['email_status']==0)
        {
            $this->session->set_flashdata('success', 'OTP has been send your email id check inbox or spam folder !');   
            redirect('EmailSend/email_opt_send','refresh');
        }
        $uid=$_SESSION['userId'];
        $page_data['std_info'] =$this->db->query("select * from admission_students where user_id ='$uid'")->result_array();
        if(isset($_POST['btn_img']))
        {
           if($_FILES['doc_img']['name']!='')
           {
               $flname='upload/my_doc/h'.$uid.$_FILES['doc_img']['name'];
               move_uploaded_file($_FILES['doc_img']['tmp_name'],$flname);
               $this->db->query('update admission_students set inter_img="'.$flname.'" where user_id="'.$uid.'"');
               $st='success';$mess="Your Intermediate Document Uploaded Successfully !";
               
           }
           else
           {
               $st='error';$mess="Please Upload Intermediate Document !";
           }
           $this->session->set_flashdata($st, $mess);
			redirect('home/inter', 'refresh');
        }
        
		$page_data['page_name'] = 'inter';
        $this->load->view('course/index',$page_data);
    }
    
    public function student_assignments()
    {
        if(!isset($_SESSION['userId']))
        {
            redirect('home/new_login','refresh');
        }
        if($_SESSION['email_status']==0)
        {
            $this->session->set_flashdata('success', 'OTP has been send your email id check inbox or spam folder !');   
            redirect('EmailSend/email_opt_send','refresh');
        }
        $page_data['uid']=$uid=$_SESSION['userId'];
        
        $page_data['std_info'] =$std_info=$this->db->query("select * from users where Id ='$uid'")->result_array();
        $cid=$std_info[0]['class'];
        
        $batch_ids=$this->db->query("select batch_id from batches_students where course_id='$cid' and user_id ='$uid' and status=1 ORDER BY id DESC")->result_array();
        $str = '';
        foreach($batch_ids as $key=>$item) {
            $str .= $item['batch_id'].',';
        }
        $bids=rtrim($str, ',');
        // echo "<pre>";
        // print_r($bids);
        // die();
        if(isset($_GET['batch']) && $bids!='')
        {
            if($bids!='')
            {
                $page_data['Ass_info'] =$this->db->query("select * from batches_assignments where course_id='$cid' and batch_id IN (".$_GET['batch'].") ORDER BY id DESC")->result_array();   
            }
            else
            {
                $this->session->set_flashdata('error', 'You are not in batch. ');
    			//redirect('home/student_assignments', 'refresh');
            }
            
            
        }
        
        
        
        if(isset($_POST['btn_img']))
        {
           if($_FILES['doc_img']['name']!='')
           {
              
               $flname='upload/student_assignment_sol/ass'.$uid.$_FILES['doc_img']['name'];
               move_uploaded_file($_FILES['doc_img']['tmp_name'],$flname);
               $cid = $_POST['cid'];
               $bid = $_POST['bid'];
               $b_ass_id = $_POST['b_ass_id'];
              $s_date_chk=$this->db->query("select * from batches_assignments where course_id='$cid' and batch_id ='$bid' and id='$b_ass_id'")->result_array();
              $date1=$s_date_chk[0]['submit_date_time'];
              $date2=date('Y-m-d H:i:s');
              if(strtotime($date1) >= strtotime($date2))
              {
                $s_type='on time';
              }
              else
              {
                $s_type='late';
              }
               $data_in['course_id'] = $_POST['cid'];
               $data_in['batch_id'] = $_POST['bid'];
               $data_in['batch_ass_id'] = $_POST['b_ass_id'];
               $data_in['user_id'] = $uid;
               $data_in['user_submit_date_time'] = date('Y-m-d H:i:s');
               $data_in['user_submit_date'] = date('Y-m-d');
               $data_in['submit_type'] = $s_type;
               $data_in['ass_solution'] =  $flname;
	    	    
			   $insert= $this->db->insert('batches_assignments_submited',$data_in);
               
               $st='success';$mess="Your Assignment  Uploaded Successfully !";
               
           }
           else
           {
               $st='error';$mess="Please Upload Assignment  !";
           }
           $this->session->set_flashdata($st, $mess);
			redirect('home/student_assignments', 'refresh');
        }
        
		$page_data['page_name'] = 'student_assignments';
        $this->load->view('course/index',$page_data);
    }
    public function student_assignments_view($b_ass_id)
    {
        if(!isset($_SESSION['userId']))
        {
            redirect('home/new_login','refresh');
        }
        if($_SESSION['email_status']==0)
        {
            $this->session->set_flashdata('success', 'OTP has been send your email id check inbox or spam folder !');   
            redirect('EmailSend/email_opt_send','refresh');
        }
        $page_data['uid']=$uid=$_SESSION['userId'];
        //$page_data['uid']=$uid =;
        $page_data['std_info'] =$std_info=$this->db->query("select * from users where Id ='$uid'")->result_array();
        $cid=$std_info[0]['class'];
        $bid=$std_info[0]['batch_id'];
        
        
        $batch_ids=$this->db->query("select batch_id from batches_students where  user_id ='$uid' ORDER BY id DESC")->result_array();
        // echo "<pre>";
        
        // print_r($batch_ids);
        // die();
        $str = '';
        foreach($batch_ids as $key=>$item) {
            $str .= $item['batch_id'].',';
        }
        $bids=rtrim($str, ',');
        // die();
        $bid=$std_info[0]['batch_id'];
        if($bids)
        {
            $page_data['Ass_info'] =$this->db->query("select * from batches_assignments where course_id='$cid' and id='$b_ass_id' and batch_id IN ($bids) ORDER BY id DESC")->result_array();   
        }else{
            $page_data['Ass_info'] =$this->db->query("select * from batches_assignments where course_id='$cid' and id='$b_ass_id' ORDER BY id DESC")->result_array();
        }
        
        //   echo "<pre>";
        
        // print_r($page_data['Ass_info']);
        // die();
        if(count($page_data['Ass_info'])==0)
        {
            redirect('home/student_assignments','refresh');
        }
        if(isset($_POST['btn_img']))
        {
           if($_FILES['doc_img']['name']!='')
           {
              
               $flname='upload/student_assignment_sol/ass'.$uid.$_FILES['doc_img']['name'];
               move_uploaded_file($_FILES['doc_img']['tmp_name'],$flname);
               $cid = $_POST['cid'];
               $bid = $_POST['bid'];
               $b_ass_id = $_POST['b_ass_id'];
              $s_date_chk=$this->db->query("select * from batches_assignments where course_id='$cid' and batch_id ='$bid' and id='$b_ass_id'")->result_array();
              $date1=$s_date_chk[0]['submit_date_time'];
              $date2=date('Y-m-d H:i:s');
              if(strtotime($date1) >= strtotime($date2))
              {
                $s_type='on time';
              }
              else
              {
                $s_type='late';
              }
               $data_in['course_id'] = $_POST['cid'];
               $data_in['batch_id'] = $_POST['bid'];
               $data_in['batch_ass_id'] = $_POST['b_ass_id'];
               $data_in['user_id'] = $uid;
               $data_in['user_submit_date_time'] = date('Y-m-d H:i:s');
               $data_in['user_submit_date'] = date('Y-m-d');
               $data_in['submit_type'] = $s_type;
               $data_in['ass_solution'] =  $flname;
	    	    
			   $insert= $this->db->insert('batches_assignments_submited',$data_in);
               
               $st='success';$mess="Your Assignment  Uploaded Successfully !";
               
           }
           else
           {
               $st='error';$mess="Please Upload Assignment  !";
           }
           $this->session->set_flashdata($st, $mess);
			redirect('home/student_assignments_view/'.$b_ass_id, 'refresh');
        }
        
		$page_data['page_name'] = 'student_assignments_view';
        $this->load->view('course/index',$page_data);
    }
    
    public function student_offline_exam_result()
    {
        if(!isset($_SESSION['userId']))
        {
            redirect('home/new_login','refresh');
        }
        if($_SESSION['email_status']==0)
        {
            $this->session->set_flashdata('success', 'OTP has been send your email id check inbox or spam folder !');   
            redirect('EmailSend/email_opt_send','refresh');
        }
        $page_data['uid']=$uid=$_SESSION['userId'];
        
        $page_data['std_info'] =$std_info=$this->db->query("select * from users where Id ='$uid'")->result_array();
        $cid=$std_info[0]['class'];
        
        $batch_ids=$this->db->query("select batch_id from batches_students where course_id='$cid' and user_id ='$uid' ORDER BY id DESC")->result_array();
        $str = '';
        foreach($batch_ids as $key=>$item) {
            $str .= $item['batch_id'].',';
        }
        $bids=rtrim($str, ',');
        $bid=$std_info[0]['batch_id'];
        if(isset($_GET['batch']))
        {
            $page_data['Ass_info'] =$this->db->query("select * from offline_exams_submmited where course_id='$cid' and user_id ='$uid' and batch_id IN (".$_GET['batch'].") ORDER BY id DESC")->result_array();   
        }
        // echo "<pre>";
        // print_r($page_data['Ass_info']);
        // die();
        
        if(isset($_POST['btn_img']))
        {
           if($_FILES['doc_img']['name']!='')
           {
              
               $flname='upload/student_assignment_sol/ass'.$uid.$_FILES['doc_img']['name'];
               move_uploaded_file($_FILES['doc_img']['tmp_name'],$flname);
               $cid = $_POST['cid'];
               $bid = $_POST['bid'];
               $b_ass_id = $_POST['b_ass_id'];
              $s_date_chk=$this->db->query("select * from batches_assignments where course_id='$cid' and batch_id ='$bid' and id='$b_ass_id'")->result_array();
              $date1=$s_date_chk[0]['submit_date_time'];
              $date2=date('Y-m-d H:i:s');
              if(strtotime($date1) >= strtotime($date2))
              {
                $s_type='on time';
              }
              else
              {
                $s_type='late';
              }
               $data_in['course_id'] = $_POST['cid'];
               $data_in['batch_id'] = $_POST['bid'];
               $data_in['batch_ass_id'] = $_POST['b_ass_id'];
               $data_in['user_id'] = $uid;
               $data_in['user_submit_date_time'] = date('Y-m-d H:i:s');
               $data_in['user_submit_date'] = date('Y-m-d');
               $data_in['submit_type'] = $s_type;
               $data_in['ass_solution'] =  $flname;
	    	    
			   $insert= $this->db->insert('batches_assignments_submited',$data_in);
               
               $st='success';$mess="Your Assignment  Uploaded Successfully !";
               
           }
           else
           {
               $st='error';$mess="Please Upload Assignment  !";
           }
           $this->session->set_flashdata($st, $mess);
			redirect('home/student_offline_exam_result', 'refresh');
        }
        
		$page_data['page_name'] = 'student_offline_exam_result';
		
        $this->load->view('course/index',$page_data);
    }
    
    public function student_attendance()
    {
        if(!isset($_SESSION['userId']))
        {
            redirect('home/new_login','refresh');
        }
        $page_data['uid']=$uid=$_SESSION['userId'];
        
        
		if($_SESSION['email_status']==0)
        {
            $this->session->set_flashdata('success', 'OTP has been send your email id check inbox or spam folder !');   
            redirect('EmailSend/email_opt_send','refresh');
        }
		$page_data['page_name'] = 'student_attendance';
        $this->load->view('course/index',$page_data);
    }
    public function  student_dpp()
	{
	    if(!isset($_SESSION['userId']))
        {
            redirect('home/new_login','refresh');
        }
        $page_data['uid']=$uid=$_SESSION['userId'];
        if($_SESSION['email_status']==0)
        {
            $this->session->set_flashdata('success', 'OTP has been send your email id check inbox or spam folder !');   
            redirect('EmailSend/email_opt_send','refresh');
        }
        if(isset($_GET['save_next'])|| isset($_GET['final_save']))
        {
            // echo "<pre>";
            // print_r($_GET);
            // die();   
            
            $n=0;$d_name='';
           foreach($_GET['v_type_id'] as $k=> $v_type_id)
           {
               
           
               $data_in['subject_id'] = $sid=$_GET['subject_id'];
               $data_in['chapter_id'] = $chap_id=$_GET['chapter_id'];
               $data_in['varient_type_id'] = $vtid=$v_type_id;
               $data_in['user_id'] = $uid;
               $data_in['exam_date'] = $d1=$_GET['fromdate1']??date('Y-m-d');
               $data_in['exam_duration'] = $d2=$_GET['exam_duration']??0;
                //   $data_in['options_no_of_ques'] = $_GET['options_no_of_ques']??0;
                //   $data_in['text_no_of_ques'] =$_GET['text_no_of_ques']??0;
        
                $data_in['options_no_of_ques'] = $_GET['no_of_ques1'][$k]??0;
                $data_in['text_no_of_ques'] =$_GET['no_of_ques2'][$k]??0;
               
               
            //   $dpp_chk = $this->db->query("select * from student_dpp_ques where subject_id='$sid' and chapter_id='$chap_id'  and exam_date='$d1' ORDER BY `student_dpp_ques`.`id` DESC ")->result_array();
                  $dpp_chk = $this->db->query("select * from student_dpp_ques where  user_id='$uid'  and  exam_date='$d1' ORDER BY id DESC ")->result_array();
               
               if(count($dpp_chk)>0)
               {
                    // echo "<pre>";
                    // print_r($dpp_chk);
                    // die();  
                    $dpp_chk1 = $this->db->query("select * from student_dpp_ques where user_id='$uid' and subject_id='$sid' and chapter_id='$chap_id'  and exam_date='$d1' and varient_type_id='$vtid' and status=2 ORDER BY `student_dpp_ques`.`id` DESC ")->result_array();
                    if($dpp_chk1[0]['status']==1)
                   {
                       $n=$n+1;
                       $this->session->set_flashdata('error', 'This DPP  already Exist with this  question .');
                      $url='home/student_dpp?subject_id='.$sid.'&chapter_id='.$chap_id.'&v_type='.$vtid.'&fromdate1='.$d1.'&exam_duration='.$d2;
                      redirect($url, 'refresh');
                      break;
    			        //redirect('home/student_dpp', 'refresh');
                   }
                   if($dpp_chk1[0]['varient_type_id']==$vtid)
                   {
                       $n=$n+1;
                       $this->session->set_flashdata('error', 'This DPP  already Exist with this '.$n.' question .');
                      //$url='home/student_dpp?subject_id='.$sid.'&chapter_id='.$chap_id.'&v_type='.$vtid.'&fromdate1='.$d1.'&exam_duration='.$d2;
                      //redirect($url, 'refresh');
    			        //redirect('home/student_dpp', 'refresh');
                   }
                   if( $dpp_chk[0]['status']==2)
                   {
                       $data_in['dpp_name'] = $d_name= $dpp_chk[0]['dpp_name'];
                   }
                   else
                   {
                       $data_in['dpp_name'] =$d_name=  'DPP-'.$uid.date('Ymd').'-'.rand(5555,99999);
                   }
                   
               }
               else
               {
                   $data_in['dpp_name'] = $d_name= 'DPP-'.$uid.date('Ymd').'-'.rand(5555,99999);
               }
               
                if(isset($_GET['save_next']))
                {
                   $data_in['status'] = 2;
                   $st='success';$mess="Your DPP Question  Save Successfully Add More !";
                   $url='home/student_dpp?subject_id='.$sid.'&chapter_id='.$chap_id.'&v_type='.$vtid.'&fromdate1='.$d1.'&exam_duration='.$d2;
                   $url='home/student_dpp';
                   $insert= $this->db->insert('student_dpp_ques',$data_in);
                }
                if(isset($_GET['final_save']))
                {
                    $data_in['status'] = 2;
                    $data_up['status'] = 2;
                    $st='success';$mess="Your DPP Question  Final Save Successfully  !";
                    $insert= $this->db->insert('student_dpp_ques',$data_in);
                    
                    
                    
                }
            }
            if(isset($_GET['final_save']))
            {
                $d1=$_GET['fromdate1']??date('Y-m-d');
                
                $data_in['status'] = 1;
                $data_up['status'] = 1;
                $st='success';$mess="Your DPP Question  Final Save Successfully  !";
                $url='home/student_dpp';
                $this->db->where('exam_date',$d1)->where('user_id',$uid)->update('student_dpp_ques',$data_up);
                
                $this->dpp_ques_assign();
                
                $dpp_chk = $this->db->query("select * from student_dpp_ques where  user_id='$uid'  and  exam_date='$d1' ORDER BY id DESC ")->result_array(); 
                
                
                $dpp_name1=$dpp_chk[0]['dpp_name']??'';
                
                $url1='home/student_dpp_list?view='.$dpp_name1;
                $noti_mess='DPP Test - <i> '.$dpp_name1.' </i> Final Submitted Test date - <i> '.date('d-m-Y',strtotime($d1)).' </i>';
                
                
                $this->std_noti_save($uid,$url1,$noti_mess);
                
            }
            $this->session->set_flashdata($st, $mess);
	        redirect($url, 'refresh');
        }
        
		$page_data['page_name'] = 'student_dpp';
        $this->load->view('course/index',$page_data);
    }
    function dpp_ques_assign()
    {
        $uid=$_SESSION['userId'];
        $dpp_chk = $this->db->query("select * from student_dpp_ques where user_id='$uid' and dpp_ques_ready='no' ")->result_array();
        // echo "<pre>";
        //     print_r($dpp_chk);
        //     die();
        foreach($dpp_chk as $k=> $dpp_info)
        {
            
            $data_in['user_id']=$user_id=$dpp_info['user_id'];
            $data_in['dpp_name']=$test_name=$dpp_info['dpp_name'];
            $data_in['exam_date']=$e_date=$dpp_info['exam_date'];
            $data_in['exam_duration']=$dpp_info['exam_duration'];
            
            $sid=$dpp_info['subject_id'];
            $chapid=$dpp_info['chapter_id'];
            $vtid=$dpp_info['varient_type_id'];
            
            $l1=$dpp_info['options_no_of_ques'];
            $l2=$dpp_info['text_no_of_ques'];
            if($l1==0 && $l2==0)
            {
                continue;
            }
            $data_in['total_ques']=$l1+$l2;
            
            $old_ques_list=$this->db->query("select group_concat( question_id ) as old_id from student_dpp_answer_key where status =1  and user_id='$user_id' and answer_status=1 ")->result_array();
            $old_ques_list=$old_ques_list[0]['old_id']??'0';
            
            $data_ques=[];
            $select_ques1 = $this->db->query("select * from dtp_test_ques where id NOT IN($old_ques_list) and status =1 and subject_id='$sid' and chapter_id='$chapid' and varient_type_id='$vtid' and varient_value='options' limit $l1 ")->result_array();
            $select_ques2 = $this->db->query("select * from dtp_test_ques where id NOT IN($old_ques_list) and status =1 and subject_id='$sid' and chapter_id='$chapid' and varient_type_id='$vtid' and varient_value='text' limit $l2 ")->result_array();
            
            // echo "<pre>";
            // print_r($data_in);
            // die();
            foreach($select_ques1 as $row1)
            {
                array_push($data_ques,$row1['id']);
            }
            foreach($select_ques2 as $row2)
            {
                array_push($data_ques,$row2['id']);
            }
            
            $data_in['question_id']=implode(",",$data_ques);
            
            
            $dpp_chk_ques = $this->db->query("select * from student_dpp_ques_assign where user_id='$user_id' and dpp_name='$test_name' and exam_date='$e_date' ")->result_array();
            
            if(count($dpp_chk_ques)==0)
            {
                $insert= $this->db->insert('student_dpp_ques_assign',$data_in);
            }
            else
            {
                $data_in['question_id']=implode(",",$data_ques).','.$dpp_chk_ques[0]['question_id'];
                $tt=count(explode(",",$data_in['question_id']));
                $data_in['total_ques']=$tt;
                $insert= $this->db->where('user_id',$user_id)->where('dpp_name',$test_name)->where('exam_date',$e_date)->update('student_dpp_ques_assign',$data_in);
                
            }
            $this->db->where('user_id',$user_id)->where('dpp_name',$test_name)->where('exam_date',$e_date)->update('student_dpp_ques',['dpp_ques_ready'=>'yes']);
            
            
        }
    }
    public function  student_dpp_list()
	{
	    if(!isset($_SESSION['userId']))
        {
            redirect('home/new_login','refresh');
        }
        $page_data['uid']=$uid=$_SESSION['userId'];
        if($_SESSION['email_status']==0)
        {
            $this->session->set_flashdata('success', 'OTP has been send your email id check inbox or spam folder !');   
            redirect('EmailSend/email_opt_send','refresh');
        }
        
        $page_data['dpp_list']= $this->db->query("select DISTINCT dpp_name from student_dpp_ques where user_id='$uid' ORDER BY created_at DESC; ")->result_array();
        // echo "<pre>";
        //     print_r($page_data['dpp_list']);
        //     die();   
        if(isset($_GET['final']))
        {
            // echo "<pre>";
            // print_r($_GET);
            // die();
            $d1=$_GET['edate'];
            $dp_name=$_GET['final'];
            
            $data_up['status'] = 1;
            $st='success';$mess="Your DPP Test  Final Save Successfully  !";
            $url='home/student_dpp';
            $this->db->where('exam_date',$d1)->where('user_id',$uid)->where('dpp_name',$dp_name)->update('student_dpp_ques',$data_up);
            
            $this->dpp_ques_assign();
            
            
		    $url='home/student_dpp_list?view='.$dp_name;
            $noti_mess='DPP Test - <i> '.$dp_name.' </i> Final Submitted Test date - <i> '.date('d-m-Y',strtotime($d1)).' </i>';
            $this->std_noti_save($uid,$url,$noti_mess);
            $this->session->set_flashdata($st, $mess);   
            redirect('home/student_dpp_list','refresh');
            die();
        }
        if(isset($_GET['delete1']) && isset($_GET['sid']) && isset($_GET['chapid']))
        {
            // echo "<pre>";
            // print_r($_GET);
            // die();
            $d1=$_GET['edate'];
            $dp_name=$_GET['delete1'];
            $sid=$_GET['sid'];
            $chapid=$_GET['chapid'];
            $exam_chk=$this->db->query("select * from student_dpp_ques_ans_user where status =1 and dpp_name_id='$dp_name' and user_id='$uid' order By id DESC")->result_array();
            
            if(count($exam_chk)>0)
            {
                $st='info';$mess="This  DPP Test  Answer Key generated it is not delete contact admin  !";
            }
            else
            {
                $this->db->where('subject_id',$sid)->where('chapter_id',$chapid)->where('exam_date',$d1)->where('user_id',$uid)->where('dpp_name',$dp_name)->delete('student_dpp_ques');
                $st='success';$mess="Your DPP Test  Deleted Successfully  !";
            }
            
            $url='home/student_dpp?view='.$dp_name;
            $this->session->set_flashdata($st, $mess);   
            redirect('home/student_dpp_list','refresh');
            die();
        }
        if(isset($_GET['delete']))
        {
            // echo "<pre>";
            // print_r($_GET);
            // die();
            $d1=$_GET['edate'];
            $dp_name=$_GET['delete'];
            $exam_chk=$this->db->query("select * from student_dpp_ques_ans_user where status =1 and dpp_name_id='$dp_name' and user_id='$uid' order By id DESC")->result_array();
            
            if(count($exam_chk)>0)
            {
                $st='info';$mess="This  DPP Test  Answer Key generated it is not delete contact admin  !";
            }
            else
            {
                $this->db->where('exam_date',$d1)->where('user_id',$uid)->where('dpp_name',$dp_name)->delete('student_dpp_ques');
                $st='success';$mess="Your DPP Test  Deleted Successfully  !";
            }
            
            $url='home/student_dpp';
            $this->session->set_flashdata($st, $mess);   
            redirect('home/student_dpp_list','refresh');
        }
        $page_data['page_name'] = 'student_dpp_list';
        $this->load->view('course/index',$page_data);
    }
    public function  student_dpp_exam_list()
	{
	    if(!isset($_SESSION['userId']))
        {
            redirect('home/new_login','refresh');
        }
        $page_data['uid']=$uid=$_SESSION['userId'];
        $cid=$_SESSION['class'];
        if($_SESSION['email_status']==0)
        {
            $this->session->set_flashdata('success', 'OTP has been send your email id check inbox or spam folder !');   
            redirect('EmailSend/email_opt_send','refresh');
        }
        
        $page_data['dpp_list']= $this->db->query("select *  from dtp_tests where course_id='$cid' order by created_at DESC")->result_array();
        // echo "<pre>";
        //     print_r($page_data['dpp_list']);
        //     die();   
        $page_data['page_name'] = 'student_dpp_exam_list';
        $this->load->view('course/index',$page_data);
    }
    
    public function student_live_class_list()
    {
        if(!isset($_SESSION['userId']))
        {
            redirect('home/new_login','refresh');
        }
        if($_SESSION['email_status']==0)
        {
            $this->session->set_flashdata('success', 'OTP has been send your email id check inbox or spam folder !');   
            redirect('EmailSend/email_opt_send','refresh');
        }
        $page_data['uid']=$uid=$_SESSION['userId'];
        
        $page_data['std_info'] =$std_info=$this->db->query("select * from users where Id ='$uid'")->result_array();
        $cid=$std_info[0]['class'];
        
        $batch_ids=$this->db->query("select batch_id from batches_students where course_id='$cid' and user_id ='$uid' and status=1 ORDER BY id DESC")->result_array();
        $str = '';
        foreach($batch_ids as $key=>$item) {
            $str .= $item['batch_id'].',';
        }
        $bids=rtrim($str, ',');
        // echo "<pre>";
        // print_r($bids);
        // die();
        if(isset($_GET['batch']) && $bids!='')
        {
            if($bids!='')
            {
                $page_data['Ass_info'] =$this->db->query("select * from meetings where course_id='$cid' and batch_id IN (".$_GET['batch'].") ORDER BY id DESC")->result_array();   
            }
            else
            {
                $this->session->set_flashdata('error', 'You are not in batch. ');
    			//redirect('home/student_assignments', 'refresh');
            }
            
            
        }
        
		$page_data['page_name'] = 'student_live_class_list';
        $this->load->view('course/index',$page_data);
    }
    public function  faqs_home()
	{
        $page_data['page_name'] = 'faqs_home';
        $this->load->view('front/index',$page_data); 
    }
    public function  teachers_home()
	{
        $page_data['page_name'] = 'our_teachers';
        $this->load->view('front/index',$page_data); 
    }
    function forgot_password()
	{
	    if(count($_POST))
	    {
	        $email=$_POST['email'];
	        $getIfAlready = $this->db->query("select * from users where email='$email' ")->result_array();
	        
    	    if(count($getIfAlready) > 0)
    	    {
    	        $id=$getIfAlready[0]['Id'];
    	        redirect('admin/send_mail/'.$id,'refresh');
    	        die();
    	    }
    	    else
    	    {
    	        $this->session->set_flashdata('error', 'This Email Id Not Registred Try Again !');   
    	        redirect('home/forgot_password','refresh');
    	    }
	        
	    }
	   $page_data['page_name'] 	= 'forgot_password';
	   $this->load->view('front/index',$page_data);
	}
	function student_notification()
	{
	    $page_data['uid']=$uid=$_SESSION['userId'];
	   $page_data['noti_mess'] = $this->db->query("select * from student_notifications where user_id='$uid' ORDER BY `created_at` DESC ")->result_array();
	   $data_in['mark_as_read'] = 1;
	    $this->db->where('user_id',$uid)->update('student_notifications',$data_in);
	   $page_data['page_name'] 	= 'student_notification';
	  
        $this->load->view('course/index',$page_data);
	}
	function email_otp_verify()
	{
	    if(!isset($_SESSION['userId']))
        {
            redirect('home/new_login','refresh');
        }
        $page_data['uid']=$uid=$_SESSION['userId'];
	    if(count($_POST))
	    {
	        $email_otp=$_POST['otp'];
	        $getIfAlready = $this->db->query("select * from users where Id='$uid' and email_otp='$email_otp' ")->result_array();
    	    if(count($getIfAlready) > 0)
    	    {
    	        $id=$getIfAlready[0]['Id'];
    	        
        	    $data['email_verify'] =1;
        	    $insert= $this->db->where('Id',$uid)->update('users',$data);
        	    $_SESSION['email_status']=1;
        	    $this->session->set_flashdata('success', 'Email OTP Verification Successful !');   
    	        redirect('home/student_documents','refresh');
    	        die();
    	    }
    	    else
    	    {
    	        $this->session->set_flashdata('error', 'Invalid OTP Try Again !');   
    	        redirect('home/email_otp_verify','refresh');
    	    }
	        
	    }
	    
	   $page_data['page_name'] 	= 'email_otp_verify';
	   $this->load->view('front/index',$page_data);
	}
	
	function std_noti_save($uid,$url,$noti_mess)
	{
	    $data_in_noti['user_id'] = $uid;
	    $data_in_noti['url'] = $url;
	    $data_in_noti['message'] = $noti_mess;
	    $data_in_noti['n_date'] = date('Y-m-d');
	    $insert_noti= $this->db->insert('student_notifications',$data_in_noti);
	}
	function user_postajax_live_notify()
	{
	    $uid=$_SESSION['userId']??'-1';
	    $std=$this->db->query("select * from student_notifications where user_id='$uid' and mark_as_read=0")->result_array();
	    echo count($std);
	}
}

?>
