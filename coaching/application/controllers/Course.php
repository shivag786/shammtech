<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Course extends CI_Controller {
public function __construct()
    {
      	~error_reporting(E_ALL);	
       parent:: __construct();
        
   }
   
	public function index()
	{
		// if(!isset($_SESSION['isLogin'] ) )
		if($_SESSION['isLogin']!=1)
        {
        	if(isset($_SESSION['userId']))
            {
                return redirect(base_url().'step1-login','refresh');       
            }else{
                return redirect('home/new_login','refresh');       
            }
        }
	    $page_data['page_name'] 	= 'home';
        $this->load->view('course/index',$page_data);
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
		public function show_vedo($link){
			$embed=$this->link_to_embed($link);
			return $embed;
		}

	
	function watchVideo($slug)
	{
	    if(!isset($_SESSION['isLogin']))
        {
            redirect('home/new_login','refresh');
        }
        $page_data['content'] = $this->db->query('select * from content where slug="'.$slug.'"')->result_array();
		$page_data['embed'] = $this->show_vedo($page_data['content'][0]['content']);
		$page_data['page_name'] = 'watchVideo';
        $this->load->view('course/index',$page_data);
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
	        if(isset($_SESSION['userId']))
            {
                return redirect(base_url().'step1-login','refresh');       
            }else{
                return redirect('home/new_login','refresh');       
            }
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
	        if(isset($_SESSION['userId']))
            {
                return redirect(base_url().'step1-login','refresh');       
            }else{
                return redirect('home/new_login','refresh');       
            }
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
	    return redirect('/course','refresh');
	    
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
	        return redirect('/course','refresh');   
	    }catch(Exception $e)
	    {
	        echo $e->getMessage();
	        die();
	    }
	}
	
	public function postLogin()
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
    	    return redirect('/course','refresh');
	    }else
	    {
	        $_SESSION['status'] = 'error';
	        $_SESSION['message'] = 'Invalid Credentials';
	        if(isset($_SESSION['userId']))
            {
                return redirect(base_url().'step1-login','refresh');       
            }else{
                return redirect('home/new_login','refresh');       
            }
	    }
	}
	
	function login()
	{
	    $this->load->view('home/new_login');
	}
	function profile()
	{
		 $page_data['page_name'] 	= 'profile';
        $this->load->view('course/index',$page_data);
	}
	
	function registration()
	{
	     $this->load->view('course/pages/registration');
	}
	function quiz()
	{
		 $page_data['page_name'] 	= 'quick';
        $this->load->view('course/index',$page_data);
	}
		function courseexam()
	{
		 $page_data['page_name'] 	= 'examcourse';
        $this->load->view('course/index',$page_data);
    }
    
	function startexam($ex_id)
	{
	    if(isset($_SESSION['name']))
	    {
	        $data['exams'] = $this->db->query('select * from exam_tbl where category='.$id)->result_array();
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
        	    $page_data['page_name'] 	= 'enrollexam';
        		$this->load->view('course/index',$page_data);   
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
	// coltroller for lesson list
	function lessonlist()
	{	
		$page_data['page_name'] 	= 'lessonlist';
        $this->load->view('course/index',$page_data);
	}
	function refferal()
	{
	    if($_SESSION['email_status']==0)
        {
            $this->session->set_flashdata('success', 'OTP has been send your email id check inbox or spam folder !');   
            redirect('EmailSend/email_opt_send','refresh');
        }
		$page_data['page_name'] = 'refferal';
        $this->load->view('course/index',$page_data);
	}
	public function feedback()
    {

		extract($_POST);
		$insertdata = array(
			'book_name'=>$_POST['subject_name'],
			'rating'=>$_POST['rating'],
    	    'feedback'=>$_POST['feedback'],
    	   	'student_name'=>$_SESSION['name'],
    	   	'image'=>$_SESSION['image'],
    	   	);
	    $delpoli=$this->db->insert('student_feedback',$insertdata);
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

	// function book($id)
	// {
	//     if(!isset($_SESSION['isLogin']))
    //     {
    //         redirect('home/new_login','refresh');
    //     }
    //     $this->db->query('update books set views=views + 1 where Id="'.$id.'"');
    //     $page_data['book'] = $this->db->query('select * from books where Id="'.$id.'"')->result_array();
	//     $page_data['page_name'] = 'book';
    //     $this->load->view('course/index',$page_data);
	// }
	function book($slug)
	{
	    if(!isset($_SESSION['isLogin']))
        {
            redirect('home/new_login','refresh');
        }
        $this->db->query('update subject set views=views + 1 where slug="'.$slug.'"');
        $page_data['book'] = $this->db->query('select * from subject where slug="'.$slug.'"')->result_array();
        $page_data['review'] = $this->db->query('select * from student_feedback  where approvel="approve" and book_name="'.$slug.'" order by id desc limit 4')->result_array();
	    $page_data['page_name'] 	= 'book';
        $this->load->view('course/index',$page_data);
	}
    function view_more($filter)
	{
	    if(!isset($_SESSION['isLogin']))
        {
            redirect('home/new_login','refresh');
        }
        $page_data['filter'] = $this->db->query('select * from filters where filter_name="'.$filter.'"')->result_array();
        $page_data['page_name'] 	= 'view_more';
        $this->load->view('course/index',$page_data);
	}
	function test()
	{
	    if(!isset($_SESSION['isLogin']))
        {
            redirect('home/new_login','refresh');
        }
        // $page_data['filter'] = $this->db->query('select * from filters where filter_name="'.$filter.'"')->result_array();
        $page_data['page_name'] 	= 'test';
        $this->load->view('course/index',$page_data);
	}
	function purchases()
	{
	    if(!isset($_SESSION['isLogin']))
        {
            redirect('home/new_login','refresh');
        }
        // $page_data['filter'] = $this->db->query('select * from filters where filter_name="'.$filter.'"')->result_array();
        $page_data['page_name'] = 'purchase_courses';
        $this->load->view('course/index',$page_data);
	}
	function userCourses()
	{
	    if(!isset($_SESSION['isLogin']))
        {
            redirect('home/new_login','refresh');
        }
        $page_data['page_name'] = 'userCourses';
        $this->load->view('course/index',$page_data);
	}
	function allCourse()
	{
	    if(!isset($_SESSION['isLogin']))
        {
            redirect('home/new_login','refresh');
        }
        $page_data['page_name'] = 'allCourse';
        $this->load->view('course/index',$page_data);
	}
	function viewBooks($slug)
	{
	    if(!isset($_SESSION['isLogin']))
        {
            redirect('home/new_login','refresh');
        }
        $page_data['categories'] =$this->db->query('select * from class where slug="'.$slug.'"')->result_array();
        $page_data['page_name'] = 'view_books';
        $this->load->view('course/index',$page_data);
	}
	public function postComments()
    {

		extract($_POST);
		$insertdata = array(
			'comments'=>$_POST['feedback'],
    	   	'student_name'=>$_SESSION['name'],
    	   	'image'=>$_SESSION['image'],
    	   	);
	    $delpoli=$this->db->insert('live_comments',$insertdata);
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
	 public function loadcomments(){
		$comments=$this->db->query('select * from live_comments')->result_array();
	}
	

}
