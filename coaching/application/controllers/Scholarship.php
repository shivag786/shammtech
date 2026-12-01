<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Scholarship extends CI_Controller 
{   public $live_session_id='';
    public function __construct()
    {
      	~error_reporting(E_ALL);	
      	
          
        parent::__construct();
        if(isset($_SESSION['userId']))
        {
            $u_data=$this->db->query('select * from users where Id="'.$_SESSION['userId'].'"')->result_array();
            $this->$live_session_id=$u_data[0]['curr_session_id'];
            // print_r($u_data[0]);
        }
        // $this->$live_session_id="ddd";
        
    }
    public function sch_list_show()
    {
        if(!isset($_SESSION['isLogin']))
        {
            if(isset($_SESSION['userId']))
            {
                return redirect(base_url().'step1-login','refresh');       
            }else{
                return redirect('home/new_login','refresh');       
            }
        }
        unset($_SESSION['isRegister']);
        $uid=$_SESSION['userId'] ;
        $page_data['sch_test_list'] = $this->db->query("select * from scholarship_apply_form where user_id='$uid'")->result_array();
        $page_data['sch_test_all_list'] = $this->db->query("select * from scholarship_tests where status=1 and exam_date_time >='".date('Y-m-d')."'")->result_array();
// 		echo "<pre>";
//         print_r($page_data['sch_test_all_list']);
//         die();
		$page_data['page_name'] = 'sch_list_user';
        $this->load->view('course/index',$page_data);
    }
    public function online_exam_user($sch_id='')
    {
         date_default_timezone_set("Asia/Calcutta");  
        if(isset($_SESSION['userId']))
        {
            if($_SESSION['curr_session_id']!=$this->$live_session_id)
            {
                $this->session->set_flashdata('error', 'This Test Exam is Only Open One System At a Time !');
                if(isset($_SESSION['userId']))
                {
                    return redirect(base_url().'step1-login','refresh');       
                }else{
                    return redirect('home/new_login','refresh');       
                }
            }
            // echo $sch_id;
            // echo $roll_no=$this->uri->segment(4);
            // die();
            if(isset($_GET['ins_read']))
            {
                //echo $_GET['ins_read'];
                $page_data['page_name'] = 'ins_read';
                return $this->load->view('course/index',$page_data);
            }
            $roll_no=$this->uri->segment(4);
            if($roll_no=='')
            {
                $this->session->set_flashdata('error', 'Roll Number Missing.');
                
                return  redirect()->back();
                die();
            }
            $uid=$_SESSION['userId'];
            $exam_chk=$this->db->query("select * from sch_test_ques_ans_user where  user_id='$uid' and roll_no='$roll_no' and scholar_id='$sch_id'")->result_array();
            // echo count($exam_chk);
            // die();
            if(count($exam_chk)>0)
            {
                return redirect('scholarship/exam_review/'.$sch_id,'refresh');
                
                die();                
            }
            if(count($_POST)>0)
            {
               
                try 
                {
                   
                    $data['scholar_id']=$_POST['scholar_id']??'00000000';
                    $data['user_id']=$_SESSION['userId'];
                    $data['roll_no']=$roll_no;
                    $data['question_id']=$_POST['total_ques_id']??'';
                    $data['answer']=$_POST['total_ans']??''; 

                    $data['total_ques']=$_POST['total_ques'];
                    $data['no_visit']=$_POST['total_no_visit'];
                    $data['no_answered']=$_POST['total_not_answered'];                
                    $data['total_answer']=$_POST['total_answered'];
                    $insert= $this->db->insert('sch_test_ques_ans_user',$data);
                    
                } catch (\Throwable $e) {
                    echo  $e->getMessage();
                }
                $this->session->set_flashdata('success', 'Exam Successfully Submitted !');
                return redirect('scholarship/exam_review/'.$_POST['scholar_id'],'refresh');
                //return redirect('scholarship/online_exam_user','refresh');
                die();
            }
            if($sch_id=='')
            {
                $data['sch_all_ques']= $this->db->query('select * from scholarship_tests_ques where status =1')->result_array();
            }
            else
            {
                try 
                {
                    //$sch_id=$_POST['ass_sch_id']??'00000000'; 
					$sch_exam_date1=$this->db->query("select * from scholarship_tests where status =1 and scholar_id='$sch_id'")->result_array();
                    $sch_exam_date=$sch_exam_date1[0]['exam_date']??date('Y-m-d');
                    $startTime = date('d-m-Y h:i:s A',strtotime('-3 minutes',strtotime($sch_exam_date1[0]['exam_date_time'])));;
                    
                    $min='+'.($sch_exam_date1[0]['exam_duration'] + 1).' minutes';
                    $endTime = date('d-m-Y h:i:s A',strtotime($min,strtotime($sch_exam_date1[0]['exam_date_time'])));
                    $ques_ids_all=$this->db->query("select * from scholarship_tests_ques_assign where status =1 and scholar_id='$sch_id' and exam_date='$sch_exam_date'")->result_array();
                    //$ques_ids=explode(',',$ques_ids[0]['question_ids']);
                    $ques_ids="";
                    foreach ($ques_ids_all as $key => $value) 
                    {
                        $ques_ids=$ques_ids.",".$value['question_ids'];
                    }
                    $ques_ids=ltrim($ques_ids, ',');
                    
                } 
                catch (\Throwable $e) {
                    echo  $e->getMessage();
                }
                if(count($ques_ids_all)==0)
                {
                    
                    
                     $this->session->set_flashdata('error', 'This Scholarship Test Exam Not Have Questions !');
                    //$this->session->set_flashdata('error', 'Exam will start at '.date('d-m-Y h:i A', strtotime($sch_exam_date1[0]['exam_date_time'])));
                    return  redirect(base_url().'scholarship/online_exam_user/'.$sch_id.'/'.$roll_no.'?ins_read=raedable','refresh');
                    die();
                }
                
                if(strtotime($endTime) <= strtotime(date('d-m-Y h:i:s A')))
                {
                    
                    // $this->session->set_flashdata('error', 'Exam Expired Exam At '.date('d-m-Y h:i A', strtotime($sch_exam_date1[0]['exam_date_time'].'+'.$sch_exam_date1[0]['exam_duration'].' minutes')));
                    $this->session->set_flashdata('error', 'Exam is started you are no longer allowed to enter');
                    
                    return  redirect(base_url().'scholarship/online_exam_user/'.$sch_id.'/'.$roll_no.'?ins_read=raedable','refresh');
                    die();
                }
                
                if(strtotime($startTime) > strtotime(date('d-m-Y h:i:s A')))
                {
                   
                    $this->session->set_flashdata('info', 'Exam will start at '.date('d-m-Y h:i A', strtotime($sch_exam_date1[0]['exam_date_time'])));
                    return  redirect(base_url().'scholarship/online_exam_user/'.$sch_id.'/'.$roll_no.'?ins_read=raedable','refresh');
                    die();
                }
                
                // $ques_ids=$ques_ids[0]['question_ids'];
                // echo "<pre>";
                // print_r($ques_ids);
                
                // die();
                $data['sch_detail_get']= $this->db->query("select * from scholarship_tests where status =1 and scholar_id='$sch_id'")->result_array();
                $data['subject_get']= $this->db->query("select * from scholarship_tests_ques where status =1 and id In ($ques_ids) GROUP BY `subject_id`")->result_array();
                $data['sch_all_ques']= $this->db->query("select * from scholarship_tests_ques where status =1 and id In ($ques_ids)")->result_array();
                $ques_ids=explode(',',$ques_ids);
                $qu_time=[];
                foreach ($ques_ids as $key => $value) 
                {
                    $temp= $this->db->query("select * from scholarship_tests_ques where status =1 and id ='$value'")->result_array();
                    $data['sch_all_ques'][$key]=$temp[0];
                    if($sch_exam_date1[0]['timer_type']=='question')
                    {
                        $ques_times=explode(',',$sch_exam_date1[0]['exam_timer_type']);
                        
                        foreach ($ques_times as $ques_times_v) 
                        {
                            $ti1=explode('-',$ques_times_v);
                            $ti2=explode('_',$ti1[0]);
                             $sub_id=$ti2[1];
                            $time_value=$ti1[1];
                            $time_type=$ti2[0];
                            if($sub_id==$temp[0]['subject_id'])
                            {
                                if($time_type=='min')
                                {
                                    $qu_time[$key]=$time_value;
                                }
                                else
                                {
                                    $qu_time[$key]=(round($time_value/60)==0) ? 1 :round($time_value/60);
                                }
                               
                                $qu_time_type=$time_type;
                            }
                            
                        }
                    }
                }
                if($sch_exam_date1[0]['timer_type']=='question')
                {
                    if($sch_exam_date1[0]['exam_duration']!=array_sum($qu_time))
                    {
                        $data_up['exam_duration'] = array_sum($qu_time);				
                        $data_up['no_ques']=count($data['sch_all_ques']);
                        $this->db->where('id', $sch_exam_date1[0]['id']);
                        $insert= $this->db->update('scholarship_tests',$data_up);
                    }
                }
                
                $data['sch_detail_get']= $this->db->query("select * from scholarship_tests where status =1 and scholar_id='$sch_id'")->result_array();
                // echo "<pre>";
                // print_r(count($data['sch_all_ques']));
                // print_r($sch_exam_date1[0]['no_ques']);
                // print_r(array_sum($qu_time));
                // die();
            }
            try {
                if($sch_exam_date1[0]['timer_type']!='question')
                {
                    $this->load->view('sch_online_exam/online_exam',$data);
                }
                else
                {
                    $this->load->view('sch_online_exam/online_exam_time_wise',$data);
                }
                
            } catch (\Throwable $e) {
                echo  $e->getMessage();
            }
            
        }
        else
        {
            
            if(isset($_SESSION['userId']))
	    	{
	    		return redirect(base_url().'step1-login','refresh');       
	    	}else{
	    		return redirect('home/new_login','refresh');       
	    	}
        }
       
        
    }
    public function answer_key($sch_id='')
    {
        if(isset($_SESSION['userId']))
        {
            if($_SESSION['curr_session_id']!=$this->$live_session_id)
            {
                $this->session->set_flashdata('error', 'This Test Exam is Only Open One System At a Time !');
                if(isset($_SESSION['userId']))
	    	{
	    		return redirect(base_url().'step1-login','refresh');       
	    	}else{
	    		return redirect('home/new_login','refresh');       
	    	}
            }
        }
        else
        {
            
            if(isset($_SESSION['userId']))
	    	{
	    		return redirect(base_url().'step1-login','refresh');       
	    	}else{
	    		return redirect('home/new_login','refresh');       
	    	}
        }
        $uid=$_SESSION['userId'];
        $sid=$this->uri->segment(3);
        //die();
        
        $data['sch_all_ques']= $this->db->query('select * from scholarship_tests_ques where status =1')->result_array();
        $data['sch_id']=$sch_id=$sid;

        $sch_exam_date1=$this->db->query("select * from scholarship_tests where status =1 and scholar_id='$sch_id'")->result_array();
        $sch_exam_date=$sch_exam_date1[0]['exam_date']??date('Y-m-d');
        
        $ques_ids_all=$this->db->query("select * from scholarship_tests_ques_assign where status =1 and scholar_id='$sch_id' and exam_date='$sch_exam_date'")->result_array();
        //$ques_ids=explode(',',$ques_ids[0]['question_ids']);
        $ques_ids="";
        foreach ($ques_ids_all as $key => $value) 
        {
            $ques_ids=$ques_ids.",".$value['question_ids'];
        }
        $ques_ids=ltrim($ques_ids, ',');
        // echo "<pre>";
        // print_r($sch_exam_date1);
        // die();
        $data['sch_detail_get']= $this->db->query("select * from scholarship_tests where status =1 and scholar_id='$sch_id'")->result_array();
        $data['subject_get']= $this->db->query("select * from scholarship_tests_ques where status =1 and id In ($ques_ids) GROUP BY `subject_id`")->result_array();
        $data['sch_all_ques']= $this->db->query("select * from scholarship_tests_ques where status =1 and id In ($ques_ids)")->result_array();
        $ques_ids=explode(',',$ques_ids);
        foreach ($ques_ids as $key => $value) 
        {
            $temp= $this->db->query("select * from scholarship_tests_ques where status =1 and id ='$value'")->result_array();
            $data['sch_all_ques'][$key]=$temp[0];
        }
        return $this->load->view('sch_online_exam/answer_sheet',$data);
    }
    public function exam_review()
    {
        $sch_id=$this->uri->segment(3);
        $uid=$_SESSION['userId'];
        //echo "select * from sch_test_ques_ans_user where status =1 and scholar_id='$sch_id' and user_id='$uid' ";
        $data['ques_ids_all']=$exam_chk=$this->db->query("select * from sch_test_ques_ans_user where status =1 and scholar_id='$sch_id' and user_id='$uid' order By id DESC")->result_array();
        $qt=$exam_chk[0]['ques_attem_review']+1;
        $this->db->query("update sch_test_ques_ans_user set ques_attem_review =$qt where user_id ='$uid' and scholar_id='$sch_id'");
        // echo "<pre>";
        // print_r($ques_ids_all);
        
        // die();
        return $this->load->view('sch_online_exam/ques_attem',$data);
    }

    public function scholarship_form_apply()
    {
        $data['page_name'] 	= 'blog_pages';
        if(count($_POST)>0)
        {
        //     echo "<pre>";
        // print_r($_POST);
        $data['name'] = $_POST['name'];
        $data['email'] = $_POST['email'];
        $data['mobile'] = $_POST['mobile'];
        $data['addess'] = $_POST['city'].','.$_POST['state'];
        $data['pincode'] = $_POST['pincode'];
        $data['scholar_id'] = $_POST['scholar_id'];	
        $data['roll_no'] = rand(100000,999999).$_POST['scholar_id'];				
        $insert= $this->db->insert('scholarship_apply_form',$data);
        $this->session->set_flashdata('success', 'Scholarship Form Applied Successfully !');
        redirect($_SERVER['HTTP_REFERER'], 'refresh');
        die();
        }
        $this->load->view('front/pages/scholarship_form',$data);
    }

    
    public function dpp_test($sch_id='000')
    {
        date_default_timezone_set("Asia/Calcutta");  
        if(isset($_SESSION['userId']))
        {
            if($_SESSION['curr_session_id']!=$this->$live_session_id)
            {
                $this->session->set_flashdata('error', 'This Test Exam is Only Open One System At a Time !');
                if(isset($_SESSION['userId']))
	    	{
	    		return redirect(base_url().'step1-login','refresh');       
	    	}else{
	    		return redirect('home/new_login','refresh');       
	    	}
            }
            
            $uid=$_SESSION['userId'];
            
            $dpp_submit_chk=$this->db->query("select * from student_dpp_ques_ans_user where status =1 and  user_id='$uid' and dpp_name_id= '$sch_id' ")->result_array();
            if(count($dpp_submit_chk)>0)
            {
                $this->session->set_flashdata('info', 'This DPP Already Submit !');
                return redirect('home/student_dpp_list','refresh');
                die();
            }
            
            $data['sch_detail_get']= $sch_chk=$this->db->query("select * from student_dpp_ques where status =1 and  user_id='$uid' and dpp_name= '$sch_id' ")->result_array();
            
            if(count($_POST)>0)
            {
               
                try 
                {
                    //echo "<pre>";
                   
                   $a1=explode(',,' , $_POST['total_ques_id']);
                   $a2=explode(',,' , $_POST['total_ans']);
                   
                   $real_ques_id=explode(',,' , $_POST['real_ques_id']);
                   
                   $dup1=array_unique($a1);
                   $dup2=array_unique($a2);
                   
                    $b11=array_count_values($a1);
                    
                    
                    
                    
                    $new_a1=[]; $new_a2=[];
                    foreach($dup1 as $k=>$r)
                    {
                        $index=$b11[$r]+$k-1;
                        $qid1=$a1[$index];
                        $qid2=$a2[$index];
                        array_push($new_a1,$qid1);
                        array_push($new_a2,$qid2);
                    }
                    
                    if($_POST['real_ques_id']!='')
                    {
                        foreach($new_a1 as $k1=>$r1)
                        {
                            if (!in_array($r1, $real_ques_id))
                            {
                               unset($new_a1[$k1]);
                               unset($new_a2[$k1]);
                            }
                            
                        }
                    }
                    
                    
                    $total_ques_id=implode(',,',$new_a1);
                    $total_ans=implode(',,',$new_a2);
                   
                    $data_in['dpp_name_id']=$_POST['dpp_name_id']??'00000000';
                    $data_in['user_id']=$_SESSION['userId'];
                    $data_in['roll_no']='RN'.$_POST['dpp_name_id']??'00000000';
                    $data_in['question_id']=$total_ques_id??'';
                    $data_in['answer']=$total_ans??''; 

                    $data_in['total_ques']=$_POST['total_ques'];
                    $data_in['no_visit']=$_POST['total_no_visit'];
                    $data_in['no_answered']=$_POST['total_not_answered'];                
                    $data_in['total_answer']=$_POST['total_answered'];
                    $insert= $this->db->insert('student_dpp_ques_ans_user',$data_in);
                    
                } catch (\Throwable $e) {
                    echo  $e->getMessage();
                }
                $this->session->set_flashdata('success', 'DPP Test Successfully Submitted !');
                return redirect('scholarship/dpp_exam_review/'.$_POST['dpp_name_id'],'refresh');
                //return redirect('scholarship/online_exam_user','refresh');
                die();
            }
            
            if(count($sch_chk)==0)
            {
                $this->session->set_flashdata('error', 'This DPP not exit !');
                
                //die('no');
                $sch_chk=$this->db->query("select * from student_dpp_ques where status =2 and  user_id='$uid' and dpp_name= '$sch_id' ")->result_array();
                if(count($sch_chk)>0)
                {
                    $this->session->set_flashdata('info', 'This DPP not final submit is processing... !');
                }
                return redirect('home/student_dpp_list','refresh');
                die();
            }
            $d1=$sch_chk[0]['exam_date'];
            if(strtotime(date('Y-m-d')) < strtotime($d1))
            {
                $this->session->set_flashdata('info', 'This DPP Date Upcomming  - '.date('d-m-Y',strtotime($d1)) );
                return redirect('home/student_dpp_list','refresh');
                die();
            }
            if(strtotime(date('Y-m-d')) > strtotime($d1))
            {
                $this->session->set_flashdata('info', 'This DPP Expired at Date   - '.date('d-m-Y',strtotime($d1)) );
                return redirect('home/student_dpp_list','refresh');
                die();
            }
            
            $subject_ids=$this->db->query("SELECT group_concat(distinct subject_id) as sid FROM `student_dpp_ques` where dpp_name='$sch_id' ")->result_array();
            $sids=$subject_ids[0]['sid']??0;
            $data['subject_get']=$getbook= $this->db->query("select * from books where Id IN ($sids)")->result_array();
            
            $ques_ids= $this->db->query("select * from student_dpp_ques_assign where status =1 and  user_id='$uid' and dpp_name= '$sch_id' and exam_date='$d1' ")->result_array();
            $ques_ids=$ques_ids[0]['question_id']??0;
            $data['sch_all_ques']= $this->db->query("select * from dtp_test_ques where status =1 and  id IN ($ques_ids)  ")->result_array();
            
             $data['dpp_type']='DPP Test';
            $this->load->view('sch_online_exam/dpp_test',$data);
            // echo "<pre>";
            // print_r("select * from student_dpp_ques where status =1 and  user_id='$uid' and dpp_name= '$sch_id' ");
            // die();
            
        }
        else
        {
            
            if(isset($_SESSION['userId']))
	    	{
	    		return redirect(base_url().'step1-login','refresh');       
	    	}else{
	    		return redirect('home/new_login','refresh');       
	    	}
        }
       
        
    }
    
    public function dpp_exam_review()
    {
        $sch_id=$this->uri->segment(3);
        
        $uid=$_SESSION['userId'];
        //echo "select * from sch_test_ques_ans_user where status =1 and scholar_id='$sch_id' and user_id='$uid' ";
        $data['ques_ids_all']=$exam_chk=$this->db->query("select * from student_dpp_ques_ans_user where status =1 and dpp_name_id='$sch_id' and user_id='$uid' order By id DESC")->result_array();
        
        // echo "<pre>";
        // print_r($exam_chk);
        
        // die();
        if(count($exam_chk)>0)
        {
            $d1=date('d-m-Y');
            
            if($exam_chk[0]['dpp_type']=='exam')
            {
                $url='scholarship/dpp_answer_key/'.$sch_id;
                $noti_mess='DPP Test - <i> '.$sch_id.' </i> Final Submitted Successfully At date - <i> '.$d1.' </i> View Answer Key ';
            }
            else
            {
                $url='scholarship/dpp_answer_key/'.$sch_id;
                $noti_mess='DPP Test - <i> '.$sch_id.' </i> Final Submitted Successfully At date - <i> '.$d1.' </i> View Exam Answer Key ';
            }
            
            $this->std_noti_save($uid,$url,$noti_mess);
        }
        
        return $this->load->view('sch_online_exam/dpp_ques_attem',$data);
    }
    
    public function dpp_exam_test($sch_id='000',$rl_no='000')
    {
        //die($rl_no);
        date_default_timezone_set("Asia/Calcutta");  
        if(isset($_SESSION['userId']))
        {
            if($_SESSION['curr_session_id']!=$this->$live_session_id)
            {
                $this->session->set_flashdata('error', 'This Test Exam is Only Open One System At a Time !');
                if(isset($_SESSION['userId']))
	    	{
	    		return redirect(base_url().'step1-login','refresh');       
	    	}else{
	    		return redirect('home/new_login','refresh');       
	    	}
            }
            
            $uid=$_SESSION['userId'];
            
            $dpp_submit_chk=$this->db->query("select * from student_dpp_ques_ans_user where status =1 and  user_id='$uid' and dpp_name_id= '$sch_id' and roll_no='$rl_no' ")->result_array();
            if(count($dpp_submit_chk)>0)
            {
                $this->session->set_flashdata('info', 'This DPP Already Submit !');
                return redirect('home/student_dpp_exam_list','refresh');
                die();
            }
            
            $sch_chk1=$this->db->query("select * from dpp_exam_apply where status =1 and  user_id='$uid' and dtp_id= '$sch_id' and roll_no='$rl_no' ")->result_array();
            if(count($sch_chk1)==0)
            {
                $this->session->set_flashdata('info', 'This Roll Number Missing !');
                return redirect('home/student_dpp_exam_list','refresh');
                die();
            }
            $data['sch_detail_get']= $sch_chk=$this->db->query("select * from dtp_tests where status =1 and dtp_id= '$sch_id' ")->result_array();
            
            if(count($_POST)>0)
            {
               
                try 
                {
                    // echo "<pre>";
                    // print_r($_POST);
                    // die();
                   
                   $a1=explode(',,' , $_POST['total_ques_id']);
                   $a2=explode(',,' , $_POST['total_ans']);
                   
                   $real_ques_id=explode(',,' , $_POST['real_ques_id']);
                   
                   $dup1=array_unique($a1);
                   $dup2=array_unique($a2);
                   
                    $b11=array_count_values($a1);
                    
                    
                    
                    
                    $new_a1=[]; $new_a2=[];
                    foreach($dup1 as $k=>$r)
                    {
                        $index=$b11[$r]+$k-1;
                        $qid1=$a1[$index];
                        $qid2=$a2[$index];
                        array_push($new_a1,$qid1);
                        array_push($new_a2,$qid2);
                    }
                    
                    if($_POST['real_ques_id']!='')
                    {
                        foreach($new_a1 as $k1=>$r1)
                        {
                            if (!in_array($r1, $real_ques_id))
                            {
                               unset($new_a1[$k1]);
                               unset($new_a2[$k1]);
                            }
                            
                        }
                    }
                    
                    
                    $total_ques_id=implode(',,',$new_a1);
                    $total_ans=implode(',,',$new_a2);
                   
                    $data_in['dpp_name_id']=$sch_id??'00000000';
                    $data_in['user_id']=$_SESSION['userId'];
                    $data_in['roll_no']=$rl_no??'00000000';
                    $data_in['question_id']=$total_ques_id??'';
                    $data_in['answer']=$total_ans??''; 

                    $data_in['total_ques']=$_POST['total_ques'];
                    $data_in['no_visit']=$_POST['total_no_visit'];
                    $data_in['no_answered']=$_POST['total_not_answered'];                
                    $data_in['total_answer']=$_POST['total_answered'];
                    $data_in['dpp_type']='exam';
                    
                    $insert= $this->db->insert('student_dpp_ques_ans_user',$data_in);
                    
                } catch (\Throwable $e) {
                    echo  $e->getMessage();
                }
                $this->session->set_flashdata('success', 'DPP Exam Test Successfully Submitted !');
                return redirect('scholarship/dpp_exam_review/'.$sch_id,'refresh');
                //return redirect('scholarship/online_exam_user','refresh');
                die();
            }
            
            if(count($sch_chk)==0)
            {
                $this->session->set_flashdata('error', 'This DPP Exam not exist !');
                
                //die('no');
                $sch_chk=$this->db->query("select * from student_dpp_ques where status =2 and  user_id='$uid' and dpp_name= '$sch_id' ")->result_array();
                if(count($sch_chk)>0)
                {
                    $this->session->set_flashdata('info', 'This DPP not final submit is processing... !');
                }
                return redirect('home/student_dpp_exam_list','refresh');
                die();
            }
            $d1=$sch_chk[0]['exam_date'];
            if(strtotime(date('Y-m-d')) < strtotime($d1))
            {
                $this->session->set_flashdata('info', 'This DPP Exam Date Upcomming  - '.date('d-m-Y',strtotime($d1)) );
                return redirect('home/student_dpp_exam_list','refresh');
                die();
            }
            if(strtotime(date('Y-m-d')) > strtotime($d1))
            {
                $this->session->set_flashdata('info', 'This DPP Exam Expired at Date   - '.date('d-m-Y',strtotime($d1)) );
                return redirect('home/student_dpp_exam_list','refresh');
                die();
            }
            $ques_ids= $this->db->query("select group_concat(question_ids) as question_ids from dtp_test_ques_assign where status =1  and dtp_id= '$sch_id' and exam_date='$d1' ")->result_array();
            $data['ques_ids_sec']=$ques_ids_sec= $this->db->query("select section ,  group_concat(question_ids) as question_ids from dtp_test_ques_assign where status =1  and dtp_id= '$sch_id' and exam_date='$d1' GROUP BY section ORDER BY section ASC")->result_array();
            $ques_ids=$ques_ids[0]['question_ids']??0;
            // echo "<pre>";
            // print_r($ques_ids_sec);
            // die();
            $subject_ids=$this->db->query("SELECT group_concat(distinct subject_id) as sid from dtp_test_ques where status =1 and  id IN ($ques_ids) ")->result_array();
            $sids=$subject_ids[0]['sid']??0;
            $data['subject_get']=$getbook= $this->db->query("select * from books where Id IN ($sids)")->result_array();
            
            
            
            $data['sch_all_ques1']= $this->db->query("select * from dtp_test_ques where status =1 and  id IN ($ques_ids)  ")->result_array();
            
            // echo "<pre>";
            // print_r($data['sch_all_ques']);
            // die();
            
            $data['dpp_type']='DPP Exam';
            $this->load->view('sch_online_exam/dpp_exam_test',$data);
            // echo "<pre>";
            // print_r("select * from student_dpp_ques where status =1 and  user_id='$uid' and dpp_name= '$sch_id' ");
            // die();
            
        }
        else
        {
            
            if(isset($_SESSION['userId']))
	    	{
	    		return redirect(base_url().'step1-login','refresh');       
	    	}else{
	    		return redirect('home/new_login','refresh');       
	    	}
        }
       
        
    }
    
    public function dpp_answer_key($sch_id='none0000')
    {
        $data['uid']=$uid=$_SESSION['userId']??0;
        $data['sid']=$sid=$this->uri->segment(3);
        if(isset($_SESSION['userId']))
        {
            if($_SESSION['curr_session_id']!=$this->$live_session_id)
            {
                $this->session->set_flashdata('error', 'This Test Exam is Only Open One System At a Time !');
                if(isset($_SESSION['userId']))
	    	{
	    		return redirect(base_url().'step1-login','refresh');       
	    	}else{
	    		return redirect('home/new_login','refresh');       
	    	}
            }
            $exam_chk=$this->db->query("select * from student_dpp_ques_ans_user where status =1 and dpp_name_id='$sch_id' and user_id='$uid' order By id DESC")->result_array();
            $roll_no=$this->db->query("select * from student_dpp_ques_ans_user where user_id='$uid' and dpp_name_id='$sch_id'")->result_array();
            if(count($roll_no)==0)
            {
                $this->session->set_flashdata('error', 'This Test Exam Roll No Not Found !');
                return redirect('home/student_dpp_exam_list','refresh');
            }
        }
        else if(isset($_SESSION['adminname']))
        {
            $uid_get= $this->db->query("select * from student_dpp_ques where status =1 and dpp_name='$sch_id'")->result_array();
            $data['uid']=$uid=$uid_get[0]['user_id']??0;
            $exam_chk=$this->db->query("select * from student_dpp_ques_ans_user where status =1 and dpp_name_id='$sch_id'  order By id DESC")->result_array();
        }
        else
        {
            
            if(isset($_SESSION['userId']))
	    	{
	    		return redirect(base_url().'step1-login','refresh');       
	    	}else{
	    		return redirect('home/new_login','refresh');       
	    	}
        }
        
        //die($uid);
        
        $data['sch_detail_get']= $this->db->query("select * from student_dpp_ques where status =1 and dpp_name='$sch_id'")->result_array();
        
        $ques_ids= $this->db->query("select * from student_dpp_ques_assign where status =1 and dpp_name='$sch_id'")->result_array();
        
        $ques_ids=str_replace(",,",",",$ques_ids[0]['question_id']??'00');
        $data['sch_all_ques']= $this->db->query("select * from dtp_test_ques where status =1 and id In ($ques_ids) ")->result_array();
        
        
        // echo "<pre>";
        // print_r($roll_no);
        //     die();
        
        if($exam_chk[0]['dpp_type']=='exam')
        {
            $data['sch_detail_get']= $this->db->query("select * from dtp_tests where status =1 and dtp_id='$sch_id'")->result_array();
            $ques_ids= $this->db->query("select group_concat(question_ids) as question_ids  from dtp_test_ques_assign where status =1 and dtp_id='$sch_id'")->result_array();
        
            $ques_ids=str_replace("," , ",",$ques_ids[0]['question_ids']??'00');
            $data['sch_all_ques']= $this->db->query("select * from dtp_test_ques where status =1 and id In ($ques_ids) ")->result_array();
            
        //       echo "<pre>";
        // print_r($ques_ids);
        //     die();
            return $this->load->view('sch_online_exam/dpp_exam_answer_key',$data);
        }
        else
        {
            return $this->load->view('sch_online_exam/dpp_answer_sheet',$data);
        }
        
    }
    
    
    function std_noti_save($uid,$url,$noti_mess)
	{
	    $data_in_noti['user_id'] = $uid;
	    $data_in_noti['url'] = $url;
	    $data_in_noti['message'] = $noti_mess;
	    $data_in_noti['n_date'] = date('Y-m-d');
	    $insert_noti= $this->db->insert('student_notifications',$data_in_noti);
	}
	
    public function ajax_tbl_question_show()
    {
       
        if(isset($_SESSION['adminname']))
        {
            $sid=explode('$$',$_GET['sid']);$cid=explode('$$',$_GET['cid']);
            // print_r($_GET);
            // die();
            $sid=$sid[0];$cid=$cid[0];
            $data['get_Sch'] = $this->db->query("select * from scholarship_tests_ques where subject_id='$sid' and chapter_id='$cid'")->result_array();
        }
        else
        {
            $data['get_Sch'] = $this->db->query('select * from scholarship_tests_ques where id=00 and chapter_id=0')->result_array();
        }
        
        // print_r($data['get_Sch']);
        // die();
        $this->load->view('sch_online_exam/tbl_question_show',$data);
    }
    public function ajax_getsubject_chapter()
    {
        // echo "<pre>";
        //print_r($_GET);
        $sid=$_GET['subject_id']??1;
        $sch_name= $this->db->query("select * from sch_chapter where status =1 and subject_id='$sid'")->result_array();
       //print_r($sch_name);
       $opt='';
        if (count($sch_name))
        {
            $opt='<option value="">Select Chapter Name</option>';
            foreach($sch_name as $row)
            {
                $id=$row['id']."$$".str_replace(' ','-',$row['name']);
                $opt=$opt."<option value=".$id.">".$row['name']."</option>";
            }
            
        }
        else
        {
            $opt='<option value="">No Chapter Found</option>';
            
        }
        echo $opt;
        die();
    }
}