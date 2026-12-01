<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Home extends CI_Controller {
public function __construct()
    {
      	~error_reporting(1);	
       parent:: __construct();
    
   }
   
   function waiting_room()
   {
   		if(isset($_SESSION['name']))
	    {
	        $page_data['page_name'] = 'waiting_room';
	        $this->load->view('front/index',$page_data);
	    }else
	    {
	        return redirect('home/login','refresh');       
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
   			$response = array(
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

   function join_challenge_by_uri($id)
   {
   		if(isset($_SESSION['name']))
	    {
	    	$count = 0;
	    	$getActiveChallenges = $this->db->query('select * from quickchallenge where challengeId !="'.$id.'" and isStarted=0')->result_array();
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
			   				'totalParticipant' => ($getChallengeDetail[0]['totalChallenge'] + 1)
			   			);
			   			$this->db->where('Id',$getChallengeDetail[0]['Id']);
			   			$update = $this->db->update('quickChallenge',$updatedata);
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
	        return redirect('home/login','refresh');       
	    }
   }

   	function join_challenge()
   	{
   		$id=$_GET['id'];
   		$count = 0;
    	$getActiveChallenges = $this->db->query('select * from quickchallenge where challengeId !="'.$id.'" and isStarted=0')->result_array();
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
		   				'totalParticipant' => ($getChallengeDetail[0]['totalChallenge'] + 1)
		   			);
		   			$this->db->where('Id',$getChallengeDetail[0]['Id']);
		   			$update = $this->db->update('quickChallenge',$updatedata);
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
   			$challengeId = time().'-'.substr(rand(0,10000000),0,4);
	   		$insertdata = array(
	   			'examId' => $_POST['exam'],
	   			'userId' => $_SESSION['userId'],
	   			'dateCreated' => date('Y-m-d H:i:s'),
	   			'challengeId' => $challengeId,
	   			'status' => 1,
	   			'totalParticipant' => 1,
	   			'isStarted' => 0
	   		);
	   		$insert = $this->db->insert('quickChallenge',$insertdata);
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
	   		echo json_encode($response);
   		}catch(\Throwable $e)
   		{
   			echo $e->getMessage();
   			die();
   		}
   }
	
	function live_challenges()
	{
		$page_data['live_challenges'] = $this->db->query('select * from quickchallenge where isStarted=0 and status=1')->result_array();
		$page_data['page_name'] 	= 'live_challenges';
        $this->load->view('front/index',$page_data);
	}

	function create_challenge()
	{
		if(isset($_SESSION['name']))
	    {
	        $page_data['exams'] = $this->db->query('select * from exam_tbl')->result_array();
	    	$page_data['page_name'] = 'create_challenge';
	        $this->load->view('front/index',$page_data);
	    }else
	    {
	        return redirect('home/login','refresh');       
	    }
	}
	
	public function index()
	{
	    $page_data['exams'] = $this->db->query('select * from exam_tbl')->result_array();
		  $page_data['page_name'] 	= 'home';
        $this->load->view('front/index',$page_data);
	}
	
	public function test_series($slug)
    {
        $page_data['detail'] = $this->db->query('select * from sub_category where sub_category_slug="'.$slug.'"')->result_array();
        $page_data['test_series'] = $this->db->query('select * from test_series where subcategory='.$page_data['detail'][0]['id'])->result_array();
        $page_data['page_name']   = 'test_series';
        $this->load->view('front/index',$page_data);
    }
  
  
	public function series_wise_exam($slug)
    {
        $page_data['detail'] = $this->db->query('select * from test_series where slug="'.$slug.'"')->result_array();
        $page_data['exams'] = $this->db->query('select * from exam_tbl where testseries='.$page_data['detail'][0]['Id'])->result_array();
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
// 	    $this->load->view('common/header');
// 		$this->load->view('examDetail',$data);
// 		$this->load->view('common/footer');
	}
	
	function land(){
	    $data['exams'] = $this->db->query('select * from exam_tbl')->result_array();
	    $this->load->view('landing_common/header');
		$this->load->view('landing',$data);
		$this->load->view('landing_common/footer');
	}
	
	function view_exam_detail($id)
	{
	    $data['exams'] = $this->db->query('select * from exam_tbl where ex_id='.$id)->result_array();
	    $data['page_name'] 	= 'view_exam_detail';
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
	        return redirect('home/login','refresh');       
	    }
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
	
	function saveTime()
	{
	    extract($_POST);
	    $_SESSION['prevTime'] = $time;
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
	
	function result($id)
	{
	    if(isset($_SESSION['name']))
	    {
	        $page_data['exams'] = $this->db->query('select * from exam_tbl where ex_id='.$id)->result_array();
    	    $page_data['otherexams'] = $this->db->query('select * from exam_tbl where ex_id!='.$id)->result_array();
    	    
    	      $page_data['page_name'] 	= 'result';
        $this->load->view('front/index',$page_data);
        
	    }else
	    {
	        return redirect('home/login','refresh');       
	    }
	}
	
	function register()
	{
	    $getIfAlready = $this->db->query('select * from users where email="'.$_POST['email'].'"')->result_array();
	    if(count($getIfAlready) > 0)
	    {
	        $_SESSION['status'] = 'error';
	        $_SESSION['message'] = 'Email Already Exists';
	        return redirect('home/registration','refresh');
	    }
	    move_uploaded_file($_FILES['image']['tmp_name'],'upload/'.$_FILES['image']['name']);
	    $_POST['image'] = 'upload/'.$_FILES['image']['name'];
	    $this->db->insert('users',$_POST);
	    $id = $this->db->insert_id();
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
	    
	}
	
	function logout(){
	    try{
	        unset($_SESSION['name']);
	        unset($_SESSION['mobno']);
	        unset($_SESSION['email']);
	        unset($_SESSION['password']);
	        unset($_SESSION['gender']);
	        unset($_SESSION['image']);
	        return redirect('/','refresh');   
	    }catch(Exception $e)
	    {
	        echo $e->getMessage();
	        die();
	    }
	}
	
	function postLogin()
	{
	    $getIfAlready = $this->db->query('select * from users where email="'.$_POST['email'].'"')->result_array();
	    if(count($getIfAlready) > 0 && $getIfAlready[0]['password'] == $_POST['password'])
	    {
	        $_SESSION['userId'] = $getIfAlready[0]['Id'];
	        $_SESSION['name'] = $getIfAlready[0]['name'];
    	    $_SESSION['mobno'] = $getIfAlready[0]['mobno'];
    	    $_SESSION['email'] = $getIfAlready[0]['email'];
    	    $_SESSION['password'] = $getIfAlready[0]['password'];
    	    $_SESSION['gender'] = $getIfAlready[0]['gender'];
    	    $_SESSION['image'] = $getIfAlready[0]['image'];
    	     $_SESSION['isLogin'] = 1;
    	     $_SESSION['class'] = $getIfAlready[0]['class'];
    	    return redirect('/','refresh');
	    }else
	    {
	        $_SESSION['status'] = 'error';
	        $_SESSION['message'] = 'Invalid Credentials';
	        return redirect('home/login','refresh');
	    }
	}
	
	function login()
	{
	     $page_data['page_name'] 	= 'login';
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
}
