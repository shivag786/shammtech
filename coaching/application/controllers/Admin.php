<?php
defined('BASEPATH') OR exit('No direct script access allowed');
use PhpOffice\PhpWord\PhpWord;
require_once 'vendor/autoload.php';

class Admin extends CI_Controller {

	public function __construct() 
	{
        parent::__construct();
        $this->output->set_header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
        $this->output->set_header("Cache-Control: post-check=0, pre-check=0", false);
        $this->output->set_header("Pragma: no-cache");
    }

	public function index()
	{
	    if(isset($_SESSION['adminname']))
	    {
    	    $data['exams'] = $this->db->query('select * from exam_tbl')->result_array();
    	    $this->load->view('admin/common/header');
    		//$this->load->view('admin/dashboard',$data);
    		$this->load->view('admin/home',$data);
    		$this->load->view('admin/common/footer');
	    }else
	    {
	        $this->load->view('admin/common/header');
    		$this->load->view('admin/login');
    		// $this->load->view('admin/common/footer');
	    }
	}

	function new_enquiries()
	{
		if(isset($_SESSION['adminname']))
	    {
    	    $data['exams'] = $this->db->query('select * from enquiryForm')->result_array();
    	    $this->load->view('admin/common/header');
    		//$this->load->view('admin/dashboard',$data);
    		$this->load->view('admin/new_enquiries',$data);
    		$this->load->view('admin/common/footer');
	    }else
	    {
	        $this->load->view('admin/common/header');
    		$this->load->view('admin/login');
    		// $this->load->view('admin/common/footer');
	    }
	}
	
	function courseDetailUpdate()
	{
	    if($_POST['step'] == 1)
	    {
	        $courseDetail = $this->db->query('select * from courseDetail where mainCourseId='.$_POST['courseId'])->result_array();
	        if(count($courseDetail) > 0)
	        {
	            $updateData = array(
	                'courseDescription' => $_POST['courseDescription'],
	                'courseDescriptionStatus' => $_POST['courseDescriptionStatus']
	            ); 
	            $this->db->where('Id',$courseDetail[0]['Id']);
	            $this->db->update('courseDetail',$updateData);
	            $response = array(
	                'msg' => 'Description Updated Successfully'
	            );
	            echo json_encode($response);
	        }else{
	            $updateData = array(
	                'courseDescription' => $_POST['courseDescription'],
	                'mainCourseId'=> $_POST['courseId']
	            ); 
	            $this->db->insert('courseDetail',$updateData);
	            $response = array(
	                'msg' => 'Description Saved Successfully'
	            );
	            echo json_encode($response);
	        }
	    }
	    if($_POST['step'] == 2)
	    {
	        $courseDetail = $this->db->query('select * from courseDetail where mainCourseId='.$_POST['courseId'])->result_array();
	        if(count($courseDetail) > 0)
	        {
	            $updateData = array(
	                'eligibility' => $_POST['eligiblity'],
	                'ntaLink' => $_POST['ntaLink'],
	                'ntaStatus' => $_POST['ntaStatus'],
	                'brochureLink' => $_POST['brochureLink'],
	                'brochureStatus' => $_POST['brochureStatus'],
	                'eligibilityStatus' => $_POST['eligibilityStatus']
	            ); 
	            $this->db->where('Id',$courseDetail[0]['Id']);
	            $this->db->update('courseDetail',$updateData);
	            $response = array(
	                'msg' => 'Admission Process Details Updated Successfully'
	            );
	            echo json_encode($response);
	        }else{
	            $updateData = array(
	                'eligibility' => $_POST['eligiblity'],
	                'ntaLink' => $_POST['ntaLink'],
	                'brochureLink' => $_POST['brochureLink'],
	                'mainCourseId'=> $_POST['courseId']
	            ); 
	            $this->db->insert('courseDetail',$updateData);
	            $response = array(
	                'msg' => 'Admission Process Details Saved Successfully'
	            );
	            echo json_encode($response);
	        }
	    }
	    if($_POST['step'] == 3)
	    {
	        $getParentCourseDetail = $this->db->query('select * from class where Id='.$_POST['courseId'])->result_array();
	        $courseDetail = $this->db->query('select * from courseDetail where mainCourseId='.$_POST['courseId'])->result_array();
	        if(count($courseDetail) > 0)
	        {
	            if(($_FILES['syllabusFile']['name']) != '')
	            {
	                move_uploaded_file($_FILES['syllabusFile']['tmp_name'],'upload/syllabus/'.$getParentCourseDetail[0]['className'].'.pdf');
	                $_POST['syllabusFile']="upload/syllabus/".$getParentCourseDetail[0]['className'].".pdf";   
	            }else{
	                $_POST['syllabusFile']=$courseDetail[0]['syllabusFile'];
	            }
	            $updateData = array(
	                'syllabusFile' => $_POST['syllabusFile'],
	                'syllabusDescription' => $_POST['syllabusDescription'],
	                'syllabusStatus' => $_POST['syllabusStatus']
	            ); 
	            $this->db->where('Id',$courseDetail[0]['Id']);
	            $this->db->update('courseDetail',$updateData);
	            $response = array(
	                'msg' => 'Syllabus Updated Successfully'
	            );
	            echo json_encode($response);
	        }else{
	            $updateData = array(
	                'syllabusFile' => $_POST['syllabusFile'],
	                'syllabusDescription' => $_POST['syllabusDescription'],
	                'mainCourseId'=> $_POST['courseId']
	            ); 
	            $this->db->insert('courseDetail',$updateData);
	            if(($_FILES['syllabusFile']['name']) != '')
	            {
	                move_uploaded_file($_FILES['syllabusFile']['tmp_name'],'upload/syllabus/'.$getParentCourseDetail[0]['className'].'.pdf');
	                $_POST['syllabusFile']="upload/syllabus/".$getParentCourseDetail[0]['className'].".pdf";   
	            }else{
	                $_POST['syllabusFile']=NULL;
	            }
	            $updateData = array(
	                'syllabusFile' => $_POST['syllabusFile'],
	            ); 
	            $this->db->where('Id',$this->db->insert_id());
	            $this->db->update('courseDetail',$updateData);
	            $response = array(
	                'msg' => 'Syllabus Saved Successfully'
	            );
	            echo json_encode($response);
	        }
	    }
	}
	
	function updateBannerStatus()
	{
	    $this->db->query('update banner_slider set status='.$_POST['status'].' where Id='.$_POST['Id']);
	}
	
	function getCourseDetailsAccordingly()
	{
	    $data['courseDetail'] = $this->db->query('select * from courseDetail where mainCourseId='.$_POST['id'])->result_array();
	    echo json_encode($data);
	}
	
	function course_detail()
	{
	    if(isset($_SESSION['adminname']))
	    {
    	    $data['exams'] = $this->db->query('select * from class')->result_array();
    	    $this->load->view('admin/common/header');
    		//$this->load->view('admin/dashboard',$data);
    		$this->load->view('admin/course_detail',$data);
    		$this->load->view('admin/common/footer');
	    }else
	    {
	        $this->load->view('admin/common/header');
    		$this->load->view('admin/login');
    		// $this->load->view('admin/common/footer');
	    }
	}
	
	function banner_slider()
	{
	    if(isset($_SESSION['adminname']))
	    {
	        $data['banner'] = $this->db->query('select * from banner_slider')->result_array();
    	    $this->load->view('admin/common/header');
    		$this->load->view('admin/banner_slider',$data);
    		$this->load->view('admin/common/footer');
	    }else
	    {
	        $this->load->view('admin/common/header');
    		$this->load->view('admin/login');
    		$this->load->view('admin/common/footer');
	    }
	}
	
	function create_content()
	{
	    if(isset($_SESSION['adminname']))
	    {
    	    $this->load->view('admin/common/header');
    		$this->load->view('admin/create_content');
    		$this->load->view('admin/common/footer');
	    }else
	    {
	        $this->load->view('admin/common/header');
    		$this->load->view('admin/login');
    		$this->load->view('admin/common/footer');
	    }
	}
	function filter()
	{
	    if(isset($_SESSION['adminname']))
	    {
    	    $this->load->view('admin/common/header');
    		$this->load->view('admin/filter');
    		$this->load->view('admin/common/footer');
	    }else
	    {
	        $this->load->view('admin/common/header');
    		$this->load->view('admin/login');
    		$this->load->view('admin/common/footer');
	    }
	}
	function manage_contents()
	{
	    if(isset($_SESSION['adminname']))
	    {
    	    $this->load->view('admin/common/header');
    		$this->load->view('admin/manage_contents');
    		$this->load->view('admin/common/footer');
	    }else
	    {
	        $this->load->view('admin/common/header');
    		$this->load->view('admin/login');
    		$this->load->view('admin/common/footer');
	    }
	}
	
	function editContent($id)
	{
	    if(isset($_SESSION['adminname']))
	    {
	        $data['content'] = $this->db->query('select * from content where Id='.$id)->result_array();
    	    $this->load->view('admin/common/header');
    		$this->load->view('admin/editContent',$data);
    		$this->load->view('admin/common/footer');
	    }else
	    {
	        $this->load->view('admin/common/header');
    		$this->load->view('admin/login');
    		$this->load->view('admin/common/footer');
	    }
	    
	}
	
	function getScholarshipMarkings()
	{
	    $getSchoolDetails = $this->db->query('select * from scholarship_tests where scholar_id="'.$_POST['schId'].'"')->result_array();
	    if(count($getSchoolDetails) > 0)
	    {
	        $response = array(
	            'noQuest' => $getSchoolDetails[0]['no_ques'],
	            'noQuestMark' => $getSchoolDetails[0]['question_mark'],
	            'noQuestNegative' => $getSchoolDetails[0]['negative_mark'],
	        );
	    }else{
	        $response = array(
	            'noQuest' => '-',
	            'noQuestMark' => '-',
	            'noQuestNegative' => '-',
	        );
	    }
	    echo json_encode($response);
	}
	
	function getLessons()
	{
	    $getLessons = $this->db->query('select * from lessons where book='.$_POST['id'])->result_array();
	    echo json_encode($getLessons);
	}
	
	function updateContent()
	{
	    $getIfAlready = $this->db->query('select * from content where slug="'.$_POST['slug'].'" and Id !='.$_POST['Id'])->result_array();
	    if(count($getIfAlready) > 0)
	    {
	        $response = array(
	            'status' => 'error',
	            'message' => 'Slug Already Exists',
	        );
	    }else
	    {
	        $getIfAlreadyName = $this->db->query('select * from content where title="'.$_POST['title'].'" and lesson='.$_POST['lesson'].' and Id !='.$_POST['Id'])->result_array();
	        if(count($getIfAlreadyName) == 0)
    	    {
    	        $getPreviousDetail = $this->db->query('select * from content where Id='.$_POST['Id'])->result_array();
				if($_POST['contentType'] == 1)
				{
					$_POST['content'] = $_POST['content1'];
					$_POST['videoDuration'] = $_POST['videoDuration1'];
				}
				if($_POST['contentType'] == 2)
    	        {
    	            if($_FILES['content2']['name'] != '')
    	            {
    	                unlink($getPreviousDetail[0]['content']);
    	                $_POST['content']="upload/content/".$_POST['Id'].".pdf";
                        move_uploaded_file($_FILES['content2']['tmp_name'],'upload/content/'.$_POST['Id'].'.pdf');
    	            }
					$_POST['videoDuration'] = '';
    	        }
    	        if($_POST['contentType'] == 3)
    	        {
    	            if($_FILES['documentContent']['name'] != '')
    	            {
    	                unlink($getPreviousDetail[0]['documentContent']);
    	                $_POST['documentContent']="upload/documentContent/".$roll.".pdf";
                        move_uploaded_file($_FILES['documentContent']['tmp_name'],'upload/documentContent/'.$_POST['Id'].'.pdf');
    	            }
    	            $_POST['content'] = $_POST['content3'];
					$_POST['videoDuration'] = $_POST['videoDuration3'];
    	        }
				unset($_POST['content1']);
				unset($_POST['videoDuration1']);
				unset($_POST['content2']);
				unset($_POST['content3']);
				unset($_POST['videoDuration3']);
    	        if($_FILES['image']['name'] != '')
    	        {	
    	            unlink($getPreviousDetail[0]['image']);
        	        $_POST['image']="upload/imagecontent/".$_POST['Id'].".png";
                    move_uploaded_file($_FILES['image']['tmp_name'],'upload/imagecontent/'.$_POST['Id'].'.png');
    	        }
    	        $this->db->where('Id',$_POST['Id']);
    	        unset($_POST['Id']);
    	        $this->db->update('content',$_POST);
    	        $response = array(
    	            'status' => 'success'
    	        );
    	    }else
    	    {
        	    $response = array(
        	        'status' => 'error',
        	        'message' => 'Title Already Exists For Selected Lesson',
        	    );  
    	    }
	    }
	    echo json_encode($response);
	    // return redirect('admin/manage_contents','refresh');
	}
	
	function postBanner()
	{
	    $getid=$this->db->query("select max(Id) as id from banner_slider")->result_array();
        if($getid[0]["id"]=='')
        {
            $getid[0]["id"]= 1;
            $roll=$getid[0]["id"];
          }
          else{
            $roll=$getid[0]["id"]+1;
        }

        $_POST['Id']=$roll;
		$_POST['imageUrl']="upload/banner_slider/".$roll.".png";
        move_uploaded_file($_FILES['imageFile']['tmp_name'],'upload/banner_slider/'.$roll.'.png');
		unset($_POST['banner_slider']);	
		$this->db->insert('banner_slider',$_POST);
        $response = array(
            'status' => 'success'
        );
	    echo json_encode($response);
	}
	
	function postContent()
	{
	    $getIfAlready = $this->db->query('select * from content where slug="'.$_POST['slug'].'"')->result_array();
	    if(count($getIfAlready) > 0)
	    {
	        $response = array(
	            'status' => 'error',
	            'message' => 'Slug Already Exists',
	        );
	    }else
	    {
	        $getIfAlreadyName = $this->db->query('select * from content where title="'.$_POST['title'].'"')->result_array();
	        if(count($getIfAlreadyName) == 0)
    	    {
    	        $getid=$this->db->query("select max(Id) as id from content")->result_array();
                if($getid[0]["id"]=='')
                {
                    $getid[0]["id"]= 1;
                    $roll=$getid[0]["id"];
                  }
                  else{
                    $roll=$getid[0]["id"]+1;
                }

                $_POST['Id']=$roll;
				if($_POST['contentType'] == 1)
				{
					$_POST['content'] = $_POST['content1'];
					$_POST['videoDuration'] = $_POST['videoDuration1'];
				}
                if($_POST['contentType'] == 2)
    	        {
    	            $_POST['content']="upload/content/".$roll.".pdf";
                    move_uploaded_file($_FILES['content2']['tmp_name'],'upload/content/'.$roll.'.pdf');
					$_POST['assignmentcontent']="upload/assignment/".$roll.".pdf";
                    move_uploaded_file($_FILES['assignmentcontent2']['tmp_name'],'upload/assignment/'.$roll.'.pdf');
					
					$_POST['videoDuration'] = 'null';
    	        }
    	        if($_POST['contentType'] == 3)
    	        {
    	            $_POST['documentContent']="upload/documentContent/".$roll.".pdf";
                    move_uploaded_file($_FILES['documentContent']['tmp_name'],'upload/documentContent/'.$roll.'.pdf');
                    $_POST['assignmentcontent']="upload/assignment/".$roll.".pdf";
                    move_uploaded_file($_FILES['assignmentcontent']['tmp_name'],'upload/assignment/'.$roll.'.pdf');
					
					$_POST['content'] = $_POST['content3'];
					$_POST['videoDuration'] = $_POST['videoDuration3'];
    	        }
				unset($_POST['content1']);
				unset($_POST['videoDuration1']);
				unset($_POST['content2']);
				unset($_POST['content3']);
				unset($_POST['videoDuration3']);	
    	        $_POST['image']="upload/imagecontent/".$roll.".png";
                move_uploaded_file($_FILES['image']['tmp_name'],'upload/imagecontent/'.$roll.'.png');
				$this->db->insert('content',$_POST);
    	        $response = array(
    	            'status' => 'success'
    	        );
    	    }else
    	    {
        	    $response = array(
        	        'status' => 'error',
        	        'message' => 'Title Already Exists For Selected Lesson',
        	    );  
    	    }
	    }
	    echo json_encode($response);
	}
	
	
	function create_book()
	{
	    if(isset($_SESSION['adminname']))
	    {
    	    $this->load->view('admin/common/header');
    		$this->load->view('admin/create_book');
    		$this->load->view('admin/common/footer');
	    }else
	    {
	        $this->load->view('admin/common/header');
    		$this->load->view('admin/login');
    		$this->load->view('admin/common/footer');
	    }
	}
	
	function manage_books()
	{
	    if(isset($_SESSION['adminname']))
	    {
    	    $this->load->view('admin/common/header');
    		$this->load->view('admin/manage_books');
    		$this->load->view('admin/common/footer');
	    }else
	    {
	        $this->load->view('admin/common/header');
    		$this->load->view('admin/login');
    		$this->load->view('admin/common/footer');
	    }
	}
	
	function create_lesson()
	{
	    if(isset($_SESSION['adminname']))
	    {
    	    $this->load->view('admin/common/header');
    		$this->load->view('admin/create_lesson');
    		$this->load->view('admin/common/footer');
	    }else
	    {
	        $this->load->view('admin/common/header');
    		$this->load->view('admin/login');
    		$this->load->view('admin/common/footer');
	    }
	}
	
	
// 	create subject name of course type 21march 2024
function create_subject_name()
	{
	    if(isset($_SESSION['adminname']))
	    {
    	    $this->load->view('admin/common/header');
    		$this->load->view('admin/create_subject_name');
    		$this->load->view('admin/common/footer');
	    }else
	    {
	        $this->load->view('admin/common/header');
    		$this->load->view('admin/login');
    		$this->load->view('admin/common/footer');
	    }
	}
	
	
	function create_materials()
	{
	    if(isset($_SESSION['adminname']))
	    {
	        if(isset($_GET['delid']))
	        {
	            $id=$_GET['delid'];
	            $delExam = $this->db->query("DELETE  FROM materials_pyq WHERE Id='$id'");
	            $this->session->set_flashdata('success', 'Course Materials Deleted Successsfully !');
	            redirect('admin/create_materials');
	        }
    	    $this->load->view('admin/common/header');
    		$this->load->view('admin/create_materials');
    		$this->load->view('admin/common/footer');
	    }else
	    {
	        $this->load->view('admin/common/header');
    		$this->load->view('admin/login');
    		$this->load->view('admin/common/footer');
	    }
	}
	function edit_materials($id)
	{
	    if(isset($_SESSION['adminname']))
	    {
	        $data['edit_material'] =$mat= $this->db->query('select * from materials_pyq where Id='.$id)->result_array();
	        if(count($mat)==0)
	        {
	            redirect('admin/create_materials');
	        }
	        if(isset($_POST['update_btn']))
	        {
	            
	            
    	        $getIfAlreadyName = $this->db->query('select * from materials_pyq where lessonName="'.$_POST['lessonName'].'" and subject='.$_POST['subject'].' and class='.$_POST['class'] .' and Id!='.$id)->result_array();
    	       
        	    if(count($getIfAlreadyName) == 0)
        	    {
        	        
        	   		
        	   		try
        	   		{
        	   		    $roll=$id;
                    
                        if($_FILES['pyq']['tmp_name']!='')
                        {
                            $path_pyq="upload/pyq/".$roll.".pdf";
                            move_uploaded_file($_FILES['pyq']['tmp_name'],'upload/pyq/'.$roll.'.pdf');
                        }
                        if($_FILES['theory']['tmp_name']!='')
                        {
                            $path_theory="upload/theory/".$roll.".pdf";
                            move_uploaded_file($_FILES['theory']['tmp_name'],'upload/theory/'.$roll.'.pdf');
                        }
                        if($_FILES['execercise']['tmp_name']!='')
                        {
                            $path_excercise="upload/excercise/exc".$roll.".pdf";
                            move_uploaded_file($_FILES['execercise']['tmp_name'],'upload/excercise/exc'.$roll.'.pdf');
                        }
                		
                		$getIfAlreadyName = $this->db->query('select * from materials_pyq where Id='.$id)->result_array();
                		
                        
            	   		$insertdata['lessonName']=$_POST['lessonName'];
            	   		$insertdata['book']=$_POST['book'];
            	   		$insertdata['subject']=$_POST['subject'];
            	   		$insertdata['class']=$_POST['class'];
            	   		$insertdata['status']=1;
            	   		$insertdata['pyq']=$path_pyq??$getIfAlreadyName[0]['pyq'];
            	   		$insertdata['theory']=$path_theory??$getIfAlreadyName[0]['theory'];
            	   		$insertdata['execercise']=$path_excercise??$getIfAlreadyName[0]['execercise'];
            	   		$insertdata['upcount']=$getIfAlreadyName[0]['upcount']+1;
        	   		    
                        $this->db->where('Id', $id);
						$insert= $this->db->update('materials_pyq',$insertdata);
                        $this->db->query("UPDATE materials_pyq SET status=1 WHERE Id = " .$id );
        	   		}
        	   		catch(Exception $e)
            	    {
            	        echo $e->getMessage();
            	        die();
            	    }
        	   		
                    
        	        $this->session->set_flashdata('success', 'Course Materials Updated Successsfully !');
        	       
        	    }
        	    else
        	    {
        	        $this->session->set_flashdata('error', 'Lesson Name Already Exists For Selected Book, Subject and Class !');
            	    
        	    }
        	    redirect('admin/create_materials');
	        }
    	    $this->load->view('admin/common/header');
    		$this->load->view('admin/create_materials',$data);
    		$this->load->view('admin/common/footer');
	    }
	    else
	    {
	        $this->load->view('admin/common/header');
    		$this->load->view('admin/login');
    		$this->load->view('admin/common/footer');
	    }
	}
	
	function create_coupon()
	{
	    if(isset($_SESSION['adminname']))
	    {
	        if(isset($_GET['delid']))
	        {
	            $id=$_GET['delid'];
	            $delExam = $this->db->query("DELETE  FROM coupons WHERE Id='$id'");
	            $this->session->set_flashdata('success', 'Coupon Deleted Successsfully !');
	            redirect('admin/create_coupon');
	        }
    	    $this->load->view('admin/common/header');
    		$this->load->view('admin/create_coupon');
    		$this->load->view('admin/common/footer');
	    }else
	    {
	        $this->load->view('admin/common/header');
    		$this->load->view('admin/login');
    		$this->load->view('admin/common/footer');
	    }
	}
	function postCoupons()
	{	
	    extract($_POST);
		
	        $getIfAlreadyName = $this->db->query('select * from coupons where name="'.$_POST['cname'].'" and course_id='.$_POST['subject'].' and course_cat_id='.$_POST['class'])->result_array();
	        
	       
    	    if(count($getIfAlreadyName) == 0)
    	    {
    	        
                $insertdata = array(
                   
    	    	'name'=>$_POST['cname'],
    	   		 'amount'=>$_POST['camt'],
    	   		'course_id'=>$_POST['subject'],
    	   		'course_cat_id'=>$_POST['class'],
    	   		'expiry_date'=>date('Y-m-d', strtotime('+25 day'))
    	   	
    	   		);
               
    	        $this->db->insert('coupons',$insertdata);
    	        $response = array(
    	            'status' => 'success'
    	        );
    	    }else
    	    {
        	    $response = array(
        	        'status' => 'error',
        	        'message' => 'Coupon Name Already Exists For Selected Course ',
        	    );  
    	    }
	    
	    echo json_encode($response);
	}
	function edit_coupons($id)
	{
	    if(isset($_SESSION['adminname']))
	    {
	        $data['edit_material'] =$mat= $this->db->query('select * from coupons where id='.$id)->result_array();
	        if(count($mat)==0)
	        {
	            redirect('admin/create_coupon');
	        }
	        if(isset($_POST['update_btn']))
	        {
	            
	            
    	        $getIfAlreadyName = $this->db->query('select * from coupons where name="'.$_POST['cname'].'" and course_id='.$_POST['subject'].' and course_cat_id='.$_POST['class'] .' and Id!='.$id)->result_array();
    	       
        	    if(count($getIfAlreadyName) == 0)
        	    {
        	        
        	   		
        	   		try
        	   		{
        	   		    $roll=$id;
                    
                		
                		$getIfAlreadyName = $this->db->query('select * from coupons where Id='.$id)->result_array();
                		
                        
            	   		$insertdata['name']=$_POST['cname'];
            	   		$insertdata['course_id']=$_POST['subject'];
            	   		$insertdata['course_cat_id']=$_POST['class'];
            	   		$insertdata['amount']=$_POST['camt'];
        	   		    
                        $this->db->where('id', $id);
						$insert= $this->db->update('coupons',$insertdata);
                       // $this->db->query("UPDATE coupons SET status=1 WHERE Id = " .$id );
        	   		}
        	   		catch(Exception $e)
            	    {
            	        echo $e->getMessage();
            	        die();
            	    }
        	   		
                    
        	        $this->session->set_flashdata('success', 'Coupon Details Updated Successsfully !');
        	       
        	    }
        	    else
        	    {
        	        $this->session->set_flashdata('error', 'Coupon Name Already Exists For Course!');
            	    
        	    }
        	    redirect('admin/create_coupon');
	        }
    	    $this->load->view('admin/common/header');
    		$this->load->view('admin/create_coupon',$data);
    		$this->load->view('admin/common/footer');
	    }
	    else
	    {
	        $this->load->view('admin/common/header');
    		$this->load->view('admin/login');
    		$this->load->view('admin/common/footer');
	    }
	}
	function manage_lessons()
	{
	    if(isset($_SESSION['adminname']))
	    {
    	    $this->load->view('admin/common/header');
    		$this->load->view('admin/manage_lessons');
    		$this->load->view('admin/common/footer');
	    }else
	    {
	        $this->load->view('admin/common/header');
    		$this->load->view('admin/login');
    		$this->load->view('admin/common/footer');
	    }
	}
	
	function getBooks()
	{
	    $getBooks = $this->db->query('select * from books where subject='.$_POST['id'])->result_array();
	    echo json_encode($getBooks);
	}
	function getChapter()
	{
	    $getBooks = $this->db->query('select * from lessons where subject='.$_POST['id'])->result_array();
	    echo json_encode($getBooks);
	}
	
	function getLesson()
	{
	    $getBooks = $this->db->query('select * from lessons where book='.$_POST['id'])->result_array();
	    echo json_encode($getBooks);
	}
	
	
	function postLessons()
	{	extract($_POST);
		$getid=$this->db->query("select max(Id) as id from lessons")->result_array();
        		if($getid[0]["id"]=='')
        		{
                    $getid[0]["id"]= 1;
                    $roll=$getid[0]["id"];
        		}
            	else{
            	$roll=$getid[0]["id"]+1;
        		}
              
		//move_uploaded_file($_FILES['pdffile']['tmp_name'],'upload/pdf/'.$roll.'.pdf');
	    $getIfAlready = $this->db->query('select * from lessons where slug="'.$_POST['slug'].'"')->result_array();
	    if(count($getIfAlready) > 0)
	    {
	        $response = array(
	            'status' => 'error',
	            'message' => 'Slug Already Exists',
	        );
	    }else
	    {
	        $getIfAlreadyName = $this->db->query('select * from lessons where lessonName="'.$_POST['lessonName'].'" and subject='.$_POST['subject'].' and class='.$_POST['class'])->result_array();
    	    if(count($getIfAlreadyName) == 0)
    	    {
    	        $getid=$this->db->query("select max(Id) as id from lessons")->result_array();
                if($getid[0]["id"]=='')
                {
                    $getid[0]["id"]= 1;
                    $roll=$getid[0]["id"];
                  }
                  else{
                    $roll=$getid[0]["id"]+1;
                }
                extract($_POST);
				$getid=$this->db->query("select max(Id) as id from lessons")->result_array();
        		if($getid[0]["id"]=='')
        		{
                    $getid[0]["id"]= 1;
                    $roll=$getid[0]["id"];
        		}
            	else{
            	$roll=$getid[0]["id"]+1;
        		}
              
                if($_FILES['pdffile']['name']!='')
                {
                    $path="upload/pdf/".$roll.".pdf";
            		// move_uploaded_file($_FILEsS['pdffile']['tmp_name'],'upload/pdf/'.$roll.'.pdf');
            		move_uploaded_file($_FILES['pdffile']['tmp_name'],'upload/pdf/'.$roll.'.pdf');
                }
        		

                $insertdata = array(
        	    	'lessonName'=>$_POST['lessonName'],
        	   		 'book'=>$_POST['book'],
        	   		'subject'=>$_POST['subject'],
        	   		'class'=>$_POST['class'],
        	   	    'slug'=>$_POST['slug'],
        	   		'file'=>$path??'',
    	   		);
                // $_POST['Id']=$roll;
                // $_POST['filecontent']=$path;
    	        $this->db->insert('lessons',$insertdata);
    	        $response = array(
    	            'status' => 'success'
    	        );
    	    }else
    	    {
        	    $response = array(
        	        'status' => 'error',
        	        'message' => 'Lesson Name Already Exists For Selected Book, Subject and Class',
        	    );  
    	    }
	    }
	    echo json_encode($response);
	}

	function postMaterial()
	{	
	    extract($_POST);
		
	        $getIfAlreadyName = $this->db->query('select * from materials_pyq where lessonName="'.$_POST['lessonName'].'" and subject='.$_POST['subject'].' and class='.$_POST['class'])->result_array();
	        
	       
    	    if(count($getIfAlreadyName) == 0)
    	    {
    	        $getid=$this->db->query("select max(Id) as id from materials_pyq")->result_array();
                if($getid[0]["id"]=='')
                {
                    $getid[0]["id"]= 1;
                    $roll=$getid[0]["id"];
                  }
                  else{
                    $roll=$getid[0]["id"]+1;
                }
                
              
        		$path_pyq="upload/pyq/".$roll.".pdf";
        		$path_theory="upload/theory/".$roll.".pdf";
        		$path_excercise="upload/excercise/exc".$roll.".pdf";
        		 move_uploaded_file($_FILES['pyq']['tmp_name'],'upload/pyq/'.$roll.'.pdf');
        		move_uploaded_file($_FILES['theory']['tmp_name'],'upload/theory/'.$roll.'.pdf');
        		move_uploaded_file($_FILES['execercise']['tmp_name'],'upload/excercise/exc'.$roll.'.pdf');

                $insertdata = array(
                    'Id'=>$roll,
    	    	'lessonName'=>$_POST['lessonName'],
    	   		 'book'=>$_POST['book'],
    	   		'subject'=>$_POST['subject'],
    	   		'class'=>$_POST['class'],
    	   		'pyq'=>$path_pyq,
    	   		'theory'=>$path_theory,
    	   		'execercise'=>$path_excercise,
    	   		);
               
    	        $this->db->insert('materials_pyq',$insertdata);
    	        $response = array(
    	            'status' => 'success'
    	        );
    	    }else
    	    {
        	    $response = array(
        	        'status' => 'error',
        	        'message' => 'Lesson Name Already Exists For Selected Book, Subject and Class',
        	    );  
    	    }
	    
	    echo json_encode($response);
	}
	

	function get_choose_exam()
	{
	    $getchexam = $this->db->query('select * from exam_tbl where lesson='.$_POST['id'])->result_array();
	    echo json_encode($getchexam);
	}
	
	function getSubjects()
	{
	    $getSubjects = $this->db->query('select * from subject where class='.$_POST['id'])->result_array();
	    echo json_encode($getSubjects);
	}
	
	function postBooks()
	{
	    $getIfAlready = $this->db->query('select * from books where slug="'.$_POST['slug'].'"')->result_array();
	    if(count($getIfAlready) > 0)
	    {
	        $response = array(
	            'status' => 'error',
	            'message' => 'Slug Already Exists',
	        );
	    }else
	    {
	        $getIfAlreadyName = $this->db->query('select * from books where bookName="'.$_POST['bookName'].'" and subject='.$_POST['subject'].' and class='.$_POST['class'])->result_array();
    	    if(count($getIfAlreadyName) == 0)
    	    {
    	        $getid=$this->db->query("select max(Id) as id from books")->result_array();
                if($getid[0]["id"]=='')
                {
                    $getid[0]["id"]= 1;
                    $roll=$getid[0]["id"];
                  }
                  else{
                    $roll=$getid[0]["id"]+1;
                }
                $_POST['Id']=$roll;
                $_POST['image']="upload/book/".$roll.".png";
                move_uploaded_file($_FILES['image']['tmp_name'],'upload/book/'.$roll.'.png');
    	        $this->db->insert('books',$_POST);
    	        $this->db->query('INSERT INTO test_series (category,subcategory,name,slug,image,description) 
    	        	VALUES("'.$_POST['class'].'","'.$_POST['subject'].'","'.$_POST['bookName'].'","'.$_POST['slug'].'","'.$_POST['image'].'","'.$_POST['long_desc'].'")');
    	        $response = array(
    	            'status' => 'success'
    	        );
    	    }else
    	    {
        	    $response = array(
        	        'status' => 'error',
        	        'message' => 'Book Name Already Exists For Selected Subject and Class',
        	    );  
    	    }
	    }
	    echo json_encode($response);
	}
	
	function create_subject()
	{
	    if(isset($_SESSION['adminname']))
	    {
    	    $this->load->view('admin/common/header');
    		$this->load->view('admin/create_subject');
    		$this->load->view('admin/common/footer');
	    }else
	    {
	        $this->load->view('admin/common/header');
    		$this->load->view('admin/login');
    		$this->load->view('admin/common/footer');
	    }
	}
	
	
	
	function manage_subject()
	{
	    if(isset($_SESSION['adminname']))
	    {
    	    $this->load->view('admin/common/header');
    		$this->load->view('admin/manage_subject');
    		$this->load->view('admin/common/footer');
	    }else
	    {
	        $this->load->view('admin/common/header');
    		$this->load->view('admin/login');
    		$this->load->view('admin/common/footer');
	    }
	}
	
	function postSubject()
	{
		extract($_POST);
	    // $img = $_FILES['examFile']['name'];
        // $tmp = $_FILES['examFile']['tmp_name'];
        // $path = 'upload/';

        // $final_image = rand(1000,1000000).$img;
        // $path = $path.strtolower($final_image);
        // move_uploaded_file($tmp,$path);	
        $getid=$this->db->query("select max(Id) as id from subject")->result_array();
                if($getid[0]["id"]=='')
                {
                    $getid[0]["id"]= 1;
                    $roll=$getid[0]["id"];
                  }
                  else{
                    $roll=$getid[0]["id"]+1;
                }
              
               $path="upload/subject/".$roll.".png";
                move_uploaded_file($_FILES['examFile']['tmp_name'],'upload/subject/'.$roll.'.png');


	    $getIfAlready = $this->db->query('select * from subject where slug="'.$_POST['slug'].'"')->result_array();
	    if(count($getIfAlready) > 0)
	    {
	        $response = array(
	            'status' => 'error',
	            'message' => 'Slug Already Exists',
	        );
	    }else
	    {
	        $getIfAlreadyName = $this->db->query('select * from subject where subjectName="'.$_POST['subjectName'].'" and class='.$_POST['class'])->result_array();
    	    if(count($getIfAlreadyName) == 0)
    	    {
    	    	$insertdata = array(
    	    		'subjectName' => $_POST['subjectName'],
    	    		'class'	=>$_POST['class'],
    	    		'slug'=>$_POST['slug'],
    	    		'type'	=>$_POST['type'],
    	    		'price'=>$_POST['price'],
    	    		'couseDuration'=>$_POST['duration'],
    	    		'durationOptions'	=>$_POST['days'],
    	    		'lectures'=>$_POST['lectures'],
    	    		'enrollStundent'=>$_POST['enrollStudent'],
    	    		'language'	=>$_POST['language'],
    	    		'filter'=>$_POST['filter'],
    	    		'demoVideo'=>$_POST['demoFile'],
    	    		'image'=>$path,
    	    		'description' => $_POST['description']
    	
    	    	);
    	        $this->db->insert('subject',$insertdata);
    	        $this->db->query('INSERT INTO sub_category (category_name,sub_category_name,sub_category_slug,image) 
    	        	VALUES("'.$_POST['class'].'","'.$_POST['subjectName'].'","'.$_POST['slug'].'","'.$path.'")');
    	        $response = array(
    	            'status' => 'success'
    	        );
    	    }else
    	    {
        	    $response = array(
        	        'status' => 'error',
        	        'message' => 'Subject Name Already Exists For Selected Class',
        	    );  
    	    }
	    }
	    echo json_encode($response);
	}
	
	
	function create_class()
	{
	    if(isset($_SESSION['adminname']))
	    {
    	    $this->load->view('admin/common/header');
    		$this->load->view('admin/create_class');
    		$this->load->view('admin/common/footer');
	    }else
	    {
	        $this->load->view('admin/common/header');
    		$this->load->view('admin/login');
    		$this->load->view('admin/common/footer');
	    }
	}
	function manage_class_exam()
	{
	    if(isset($_SESSION['adminname']))
	    {
    	    $this->load->view('admin/common/header');
    		$this->load->view('admin/manage_class_exam');
    		$this->load->view('admin/common/footer');
	    }else
	    {
	        $this->load->view('admin/common/header');
    		$this->load->view('admin/login');
    		$this->load->view('admin/common/footer');
	    }
	}
	
	
	
	function manage_class()
	{
	    if(isset($_SESSION['adminname']))
	    {
    	    $this->load->view('admin/common/header');
    		$this->load->view('admin/manage_class');
    		$this->load->view('admin/common/footer');
	    }else
	    {
	        $this->load->view('admin/common/header');
    		$this->load->view('admin/login');
    		$this->load->view('admin/common/footer');
	    }
	}
	
	function postClasss()
	{ 	
		// echo $_POST['className'];

	    $getIfAlready = $this->db->query('select * from class where slug="'.$_POST['slug'].'"')->result_array();
	    if(count($getIfAlready) > 0)
	    {
	        $response = array(
	            'status' => 'error',
	            'message' => 'Slug Already Exists',
	        );
	    }else
	    {
	        $getIfAlreadyName = $this->db->query('select * from class where className="'.$_POST['className'].'"')->result_array();
    	    if(count($getIfAlreadyName) == 0)
    	    {
    	        $this->db->insert('class',$_POST);
    	        $this->db->query('INSERT INTO category (category_name,slug) VALUES("'.$_POST['className'].'","'.$_POST['slug'].'")');
    	        $response = array(
    	            'status' => 'success'
    	        );
    	    }else
    	    {
        	    $response = array(
        	        'status' => 'error',
        	        'message' => 'Class Name Already Exists',
        	    );  
    	    }
	    }
	    echo json_encode($response);
	}
	

	function updateQuestionStatus()
	{
	    $this->db->query('update exam_question_tbl set exam_status="'.$_POST['status'].'" where eqt_id='.$_POST['id']);
	    echo json_encode(array('res'=>'success'));
	}
	function updateImageQuestionStatus()
	{
	    $this->db->query('update image_question_tbl set exam_status="'.$_POST['status'].'" where id='.$_POST['id']);
	    echo json_encode(array('res'=>'success'));
	}
	function updateExamStatus()
	{
	    $this->db->query('update exam_tbl set status="'.$_POST['status'].'" where ex_id='.$_POST['id']);
	    echo json_encode(array('res'=>'success'));
	}
	function updateCourseStatus()
	{
	    $this->db->query('update subject set status="'.$_POST['status'].'" where Id="'.$_POST['Id'].'"');
	    echo json_encode(array('res'=>'success'));
	}
	function getSubject()
	{
	    $getsub = $this->db->query('select * from subject where class='.$_POST['id'])->result_array();
	    echo json_encode($getsub);
	}
	function postGetExam()
	{
	    $getsub = $this->db->query('select * from exam_tbl where subcategory = '.$_POST['id'])->result_array();
	    echo json_encode($getsub);
	}
	function getExamSubject()
	{
	    $getsub = $this->db->query('select * from single_exam_tbl where examId ='.$_POST['id'])->result_array();
	    echo json_encode($getsub);
	}
	function books_name_series()
	{
	    $getbooksname = $this->db->query('select * from books where subject='.$_POST['id'])->result_array();
	    echo json_encode($getbooksname);
	}
	function get_section()
	{	extract($_POST);
	    $getlessonsname = $this->db->query("select * from marks_management where subjectName ='".$_POST['id']."' and examId ='".$_POST['exam']."'")->result_array();

	    echo json_encode($getlessonsname);
	}
	function get_lesson_series()
	{
	    $getlessonsname = $this->db->query('select * from lessons where book ='.$_POST['id'])->result_array();
	    echo json_encode($getlessonsname);
	}
	function get_exam_series()
	{
	    $getexamname = $this->db->query('select * from exam_tbl where lesson ='.$_POST['id'])->result_array();
	    echo json_encode($getexamname);
	}

	function getSubCategories()
	{
	    $getCategories = $this->db->query('select * from sub_category where category_name='.$_POST['id'])->result_array();
	    echo json_encode($getCategories);
	}
	
	function getTestSeries()
	{
	    $getTestSeries = $this->db->query('select * from test_series where subcategory='.$_POST['id'])->result_array();
	    echo json_encode($getTestSeries);
	}
	function getExamSeries()
	{
	    $getexamname = $this->db->query('select * from exam_tbl where subcategory ='.$_POST['id'])->result_array();
	    echo json_encode($getexamname);
	}
	
	function transactions()
	{
	    if(isset($_SESSION['adminname']))
	    {
    	    $data['orders'] = $this->db->query('select * from orders')->result_array();
    	    $this->load->view('admin/common/header');
    		$this->load->view('admin/transactions',$data);
    		$this->load->view('admin/common/footer');
	    }else
	    {
	        $this->load->view('admin/common/header');
    		$this->load->view('admin/login');
    		$this->load->view('admin/common/footer');
	    }
	}
	
	function courseOrder()
	{
	    if(isset($_SESSION['adminname']))
	    {
    	    $data['orders'] = $this->db->query('select * from transactions')->result_array();
    	    $this->load->view('admin/common/header');
    		$this->load->view('admin/courseOrder',$data);
    		$this->load->view('admin/common/footer');
	    }else
	    {
	        $this->load->view('admin/common/header');
    		$this->load->view('admin/login');
    		$this->load->view('admin/common/footer');
	    }
	}

	function viewResult($id)
	{
	    if(isset($_SESSION['adminname']))
	    {
    	    $data['users'] = $this->db->query('select ea.*,users.* from exam_answers as ea join users on ea.axmne_id=users.Id')->result_array();
    	    $this->load->view('admin/common/header');
    		$this->load->view('admin/viewResult',$data);
    		$this->load->view('admin/common/footer');
	    }else
	    {
	        $this->load->view('admin/common/header');
    		$this->load->view('admin/login');
    		$this->load->view('admin/common/footer');
	    }
	}
	
	function viewStudentResult($exId,$userId)
	{
	    if(isset($_SESSION['adminname']))
	    {
    	    $data['users'] = $this->db->query('select ea.*,users.* from exam_answers as ea join users on ea.axmne_id=users.Id where users.Id='.$userId.' order by ea.quest_id asc')->result_array();
    	    $selScore = $this->db->query("SELECT * FROM exam_question_tbl eqt INNER JOIN exam_answers ea ON eqt.eqt_id = ea.quest_id AND eqt.exam_answer = ea.exans_answer  WHERE ea.axmne_id=".$userId." AND ea.exam_id=".$exId." AND ea.exans_status='new' ")->result_array();
    	    $data['score'] = count($selScore);
    	    $this->load->view('admin/common/header');
    		$this->load->view('admin/viewStudentResult',$data);
    		$this->load->view('admin/common/footer'); 
	    }else
	    {
	        $this->load->view('admin/common/header');
    		$this->load->view('admin/login');
    		$this->load->view('admin/common/footer');
	    }
	}
	
	function students()
	{
	    if(isset($_SESSION['adminname']))
	    {
	        $this->db->query("delete from users where name='' and email='' ");
	       
    	    $data['users'] = $this->db->query('select * from users ORDER BY Id DESC')->result_array();
    	    if(count($_POST)>0)
    	    {
    	        $uids=$_POST['uids'];
    	        $up_sql="UPDATE `users` SET `institute_approved`=1 WHERE `Id` IN ($uids)";
    	        $this->db->query($up_sql);
    	        $std_c=explode(',',$_POST['uids']);
    	        $this->session->set_flashdata('success', count($std_c).' Students Institute Approval Successfully !'); 
	            redirect('admin/students', 'refresh');
    	    }
    	    
    	    $this->load->view('admin/common/header');
    		$this->load->view('admin/users',$data);
    		$this->load->view('admin/common/footer');
	    }else
	    {
	        $this->load->view('admin/common/header');
    		$this->load->view('admin/login');
    		$this->load->view('admin/common/footer');
	    }
	}
	
	function postQuestion()
	{
	    $data['imageQuestion'] = '';
	    $data['option1Image'] = '';
	    $data['option2Image'] = '';
	    $data['option3Image'] = '';
	    $data['option4Image'] = '';
	    $data['option5Image'] = '';
	    $data['exam_ch1'] = '';
	    $data['exam_ch2'] = '';
	    $data['exam_ch3'] = '';
	    $data['exam_ch4'] = '';
	    $data['exam_ch5'] = '';
	    $getid=$this->db->query("select max(eqt_id) as id from exam_question_tbl")->result_array();
                if($getid[0]["id"]=='')
                {
                    $getid[0]["id"]= 1;
                    $roll=$getid[0]["id"];
                  }
                  else{
                    $roll=$getid[0]["id"]+1;
                }
              

	    if(isset($_POST['isImageQuestion']))
	    {
	        $data['imageQuestion'] ='upload/question/'.$roll.'.png';
	        move_uploaded_file($_FILES['imageQuestion']['tmp_name'],'upload/question/'.$roll.'.png');
	    }
	    for($i=1;$i<=5;$i++)
	    {
	        if(isset($_POST['exam_ch'.$i]))
    	    {
    	        $data['exam_ch'.$i] = $_POST['exam_ch'.$i];
    	    }
    	    if(isset($_POST['isImageOption'.$i]))
    	    {
    	        
    	        $data['option'.$i.'Image'] = 'upload/question_chnl/'.$roll.$i.'.png';
    	        move_uploaded_file($_FILES['option'.$i.'Image']['tmp_name'],'upload/question_chnl/'.$roll.$i.'.png');
    	    }
	    }
	    $data['subject'] = $_POST['subject'];
	    $data['section'] = $_POST['section'];
	    $data['course'] = $_POST['course'];
	    $data['exam_id'] = $_POST['exam_id'];
	    $data['exam_question'] = $_POST['exam_question'];
	    $data['exam_answer'] = $_POST['exam_answer'];
	    $this->db->insert('exam_question_tbl',$data);
	    if($data)
        {
        	$res = array("status" => "success");
        }
        else
        {
        	$res = array("status" => "failed");
        }
        echo json_encode($res);
	}
	function add_class_Questions()
	{
	    if(isset($_SESSION['adminname']))
	    {
    	    $data['exams'] = $this->db->query('select * from exam_tbl')->result_array();
    	    $this->load->view('admin/common/header');
    		$this->load->view('admin/class_question',$data);
    		$this->load->view('admin/common/footer');
	    }else
	    {
	        $this->load->view('admin/common/header');
    		$this->load->view('admin/login');
    		$this->load->view('admin/common/footer');
	    }
	}
	function addQuestions()
	{
	    if(isset($_SESSION['adminname']))
	    {
    	    // $data['exams'] = $this->db->query('select * from exam_tbl')->result_array();
    	    $this->load->view('admin/common/header');
    		$this->load->view('admin/addQuestions');
    		$this->load->view('admin/common/footer');
	    }else
	    {
	        $this->load->view('admin/common/header');
    		$this->load->view('admin/login');
    		$this->load->view('admin/common/footer');
	    }
	}
	function quiz_question_list()
	{
	    if(isset($_SESSION['adminname']))
	    {
    	    $this->load->view('admin/common/header');
    		$this->load->view('admin/quiz_question_list');
    		$this->load->view('admin/common/footer');
	    }else
	    {
	        $this->load->view('admin/common/header');
    		$this->load->view('admin/login');
    		$this->load->view('admin/common/footer');
	    }
	}
	
	function editQuestions($id)
	{
	    if(isset($_SESSION['adminname']))
	    {
    	    $data['question'] = $this->db->query('select * from exam_question_tbl where eqt_id='.$id)->result_array();
    	    $data['exams'] = $this->db->query('select * from exam_tbl')->result_array();
    	    $this->load->view('admin/common/header');
    		$this->load->view('admin/editQuestions',$data);
    		$this->load->view('admin/common/footer');
	    }else
	    {
	        $this->load->view('admin/common/header');
    		$this->load->view('admin/login');
    		$this->load->view('admin/common/footer');
	    }
	}
	function class_exam_question()
	{
	    if(isset($_SESSION['adminname']))
	    {
    	    $data['exams'] = $this->db->query('select * from exam_question_tbl order by eqt_id desc')->result_array();
    	    $this->load->view('admin/common/header');
    		$this->load->view('admin/class_exam_question',$data);
    		$this->load->view('admin/common/footer');
	    }else
	    {
	        $this->load->view('admin/common/header');
    		$this->load->view('admin/login');
    		$this->load->view('admin/common/footer');
	    }
	}
	
	function ImageQuestions()
	{
	    if(isset($_SESSION['adminname']))
	    {
    	  $data['exams'] = $this->db->query('select * from image_question_tbl order by id desc')->result_array();
    	    $this->load->view('admin/common/header');
    		$this->load->view('admin/ImageQuestions',$data);
    		$this->load->view('admin/common/footer');
	    }else{
	        $this->load->view('admin/common/header');
    		$this->load->view('admin/login');
    		$this->load->view('admin/common/footer');
	    }
	}
	function questions()
	{
	    if(isset($_SESSION['adminname']))
	    {
    	    $data['exams'] = $this->db->query('select * from exam_question_tbl order by eqt_id desc')->result_array();
    	    $this->load->view('admin/common/header');
    		$this->load->view('admin/questions',$data);
    		$this->load->view('admin/common/footer');
	    }else
	    {
	        $this->load->view('admin/common/header');
    		$this->load->view('admin/login');
    		$this->load->view('admin/common/footer');
	    }
	}
	
	function updateQuestion($id)
	{
	    $data['imageQuestion'] = $_POST['oldquestionimage'];
	    $data['option1Image'] = $_POST['oldoption1image'];
	    $data['option2Image'] = $_POST['oldoption2image'];
	    $data['option3Image'] = $_POST['oldoption3image'];
	    $data['option4Image'] = $_POST['oldoption4image'];
	    $data['option5Image'] = $_POST['oldoption5image'];
	    $data['exam_ch1'] = '';
	    $data['exam_ch2'] = '';
	    $data['exam_ch3'] = '';
	    $data['exam_ch4'] = '';
	    $data['exam_ch5'] = '';
	    if(isset($_POST['isImageQuestion']))
	    {
	        $data['imageQuestion'] = $_FILES['imageQuestion']['name'];
	        move_uploaded_file($_FILES['imageQuestion']['tmp_name'],'upload/'.$data['imageQuestion']);
	    }
	    for($i=1;$i<=5;$i++)
	    {
	        if(isset($_POST['exam_ch'.$i]))
    	    {
    	        $data['exam_ch'.$i] = $_POST['exam_ch'.$i];
    	    }
    	    if(isset($_POST['isImageOption'.$i]))
    	    {
    	        
    	        $data['option'.$i.'Image'] = $_FILES['option'.$i.'Image']['name'];
    	        move_uploaded_file($_FILES['option'.$i.'Image']['tmp_name'],'upload/'.$data['option'.$i.'Image']);
    	    }
	    }
	    $data['exam_id'] = $_POST['exam_id'];
	    $data['exam_question'] = $_POST['exam_question'];
	    $data['exam_ch1'] = $_POST['exam_ch1'];
	    $data['exam_ch2'] = $_POST['exam_ch2'];
	    $data['exam_ch3'] = $_POST['exam_ch3'];
	    $data['exam_ch4'] = $_POST['exam_ch4'];
	    $data['exam_answer'] = $_POST['exam_answer'];
	    $this->db->set($data);
        $this->db->where('eqt_id', $id);
        $this->db->update('exam_question_tbl');
        return redirect('/admin/questions','refresh');
	}
	
	function upexams($id)
	{
		if($_FILES['examFile']['tmp_name']!='')
		{

			unlink('upload/'.$id.'.png');

			move_uploaded_file($_FILES['image']['tmp_name'],'upload/book/'.$id.'.png');
		}

		
        // zero for hide
	    $updateExam = $this->db->query("UPDATE exam_tbl SET ex_title ='".$examTitle."', ex_time_limit ='".$timeLimit."',ex_questlimit_display ='".$examQuestDipLimit."',subcategory ='".$subcategory."'testseries ='".$testseries."',lesson ='".$selectlesson."',ex_description ='".$examDesc."',slug ='".$slug."',link ='".$link."',type ='".$type."',examPrice ='".$examPrice."',category ='".$category."'
	    	 WHERE ex_id=".$id);
	    // return redirect('/admin/manage_exam','refresh');
	    // if($updateExam)
        // {
            
        // 	$res = array("status" => "success");
        // }
        // else
        // {
        // 	$res = array("status" => "failed");
        // }
        
        
        // 	echo json_encode($res);

       	}
	
	function deleteExam()
	{
	    extract($_POST);
        $delExam = $this->db->query("DELETE  FROM exam_tbl WHERE ex_id='$id'");
        if($delExam)
        {
            
        	$res = array("res" => "success");
        }
        else
        {
        	$res = array("res" => "failed");
        }
        
        
        	echo json_encode($res);
	}
	function deletecontent()
	{
	    extract($_POST);
        $delcont = $this->db->query("DELETE  FROM content WHERE Id='$id'  ");
        if($delcont)
        {
            $delQuestions = $this->db->query("DELETE  FROM exam_question_tbl WHERE exam_id='$id'  ");
        	$res = array("res" => "success");
        }
        else
        {
        	$res = array("res" => "failed");
        }
        
        
        	echo json_encode($res);
	}
	
	function deletebannerslider()
	{
	    extract($_POST);
        $delcont = $this->db->query("DELETE  FROM banner_slider WHERE Id='$id'  ");
        if($delcont)
        {
        	$res = array("res" => "success");
        }
        else
        {
        	$res = array("res" => "failed");
        }
        
        
        	echo json_encode($res);
	}
	
	function deleteQuestions()
	{
	    extract($_POST);
        $delExam = $this->db->query("DELETE  FROM exam_question_tbl WHERE eqt_id='$id'  ");
        if($delExam)
        {
        	$res = array("res" => "success");
        }
        else
        {
        	$res = array("res" => "failed");
        }
        
        
        	echo json_encode($res);
	}
	function deleteImageQuestions()
	{
	    extract($_POST);
        $delExam = $this->db->query("DELETE  FROM image_question_tbl WHERE id='$id'  ");
        if($delExam)
        {
        	$res = array("res" => "success");
        }
        else
        {
        	$res = array("res" => "failed");
        }
        
        
        	echo json_encode($res);
	}
	
	function editExam($id)
	{
	    if(isset($_SESSION['adminname']))
	    {
    	    $data['editExam'] = $this->db->query('select * from exam_tbl where ex_id='.$id)->result_array();
    	    $this->load->view('admin/common/header');
    		$this->load->view('admin/editExam',$data);
    		$this->load->view('admin/common/footer');
	    }else
	    {
	        $this->load->view('admin/common/header');
    		$this->load->view('admin/login');
    		$this->load->view('admin/common/footer');
	    }
	}
	
	function editBannerSlider($id)
	{
	    if(isset($_SESSION['adminname']))
	    {
    	    $data['editBannerSlider'] = $this->db->query('select * from banner_slider where Id='.$id)->result_array();
    	    $this->load->view('admin/common/header');
    		$this->load->view('admin/editBannerSlider',$data);
    		$this->load->view('admin/common/footer');
	    }else
	    {
	        $this->load->view('admin/common/header');
    		$this->load->view('admin/login');
    		$this->load->view('admin/common/footer');
	    }
	}
	
	function postExam()
	{

	    extract($_POST);
	    $getid=$this->db->query("select max(ex_id) as id from exam_tbl")->result_array();
                if($getid[0]["id"]=='')
                {
                    $getid[0]["id"]= 1;
                    $roll=$getid[0]["id"];
                  }
                  else{
                    $roll=$getid[0]["id"]+1;
                }
               $path="upload/exam/".$roll.".png";
                move_uploaded_file($_FILES['examFile']['tmp_name'],'upload/exam/'.$roll.'.png');

         try{
            if ($_POST['testseries']!= ' ') {
                $insertdata = array(
                'link'=>$_POST['link'],
    	    	'examPrice'=>$_POST['examPrice'],
    	   		'examVideo'=>$_POST['examVideo'],
    	   		'ex_title'=>$_POST['examTitle'],
    	   		'ex_time_limit'=>$_POST['timeLimit'],
    	   		'ex_questlimit_display'=>$_POST['examQuestDipLimit'],
    	   		'ex_description'=>$_POST['examDesc'],
    	   		'category'=>$_POST['category'],
    	   		'subcategory'=>$_POST['subcategory'],
    	   		'slug'=>$_POST['slug'],
    	   		'type'=>$_POST['type'],
    	   		// 'lesson'=>$_POST['selectlesson'],
    	   		'examImage'=>$path,
    	   		);
    	   		$delpoli=$this->db->insert('exam_tbl',$insertdata);
       	   
            }else
            {
            	$insertdata = array(
            	'link'=>$_POST['link'],
            	'type'=>$_POST['type'],
    	    	'examPrice'=>$_POST['examPrice'],
    	   		'examVideo'=>$_POST['examVideo'],
    	   		'ex_title'=>$_POST['examTitle'],
    	   		'ex_time_limit'=>$_POST['timeLimit'],
    	   		'ex_questlimit_display'=>$_POST['examQuestDipLimit'],
    	   		'ex_description'=>$_POST['examDesc'],
    	   		'category'=>$_POST['category'],
    	   		'subcategory'=>$_POST['subcategory'],
    	   		'slug'=>$_POST['slug'],
    	   		
    	   		'examImage'=>$path,
    	   		);
            	$delpoli=$this->db->insert('exam_tbl',$insertdata);
       	    }
        }catch(Exception $e)
        {}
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
	
	function addExams()
	{
	    if(isset($_SESSION['adminname']))
	    {
    	    $this->load->view('admin/common/header');
    		$this->load->view('admin/addExam');
    		$this->load->view('admin/common/footer');
	    }else
	    {
	        $this->load->view('admin/common/header');
    		$this->load->view('admin/login');
    		$this->load->view('admin/common/footer');
	    }
	}
	
	function logout(){
	    try{
	        unset($_SESSION['adminname']);
	        unset($_SESSION['email']);
	        unset($_SESSION['image']);
	        unset($_SESSION);
	        session_destroy();
	        return redirect('/admin','refresh');   
	    }catch(Exception $e)
	    {
	        echo $e->getMessage();
	        die();
	    }
	}
	
	function postLogin()
	{
	    $getIfAlready = $this->db->query('select * from admin where email="'.$_POST['email'].'"')->result_array();
	    if(count($getIfAlready) > 0 && $getIfAlready[0]['password'] == $_POST['password'])
	    {
	        $_SESSION['adminname'] = $getIfAlready[0]['name'];
    	    $_SESSION['email'] = $getIfAlready[0]['email'];
    	    $_SESSION['pass'] = $getIfAlready[0]['password'];
    	    $_SESSION['image'] = $getIfAlready[0]['image'];
    	    return redirect('/admin','refresh');
	    }else
	    {
	        $_SESSION['status'] = 'error';
	        $_SESSION['message'] = 'Invalid Credentials';
	        return redirect('admin','refresh');
	    }
	}
	
	function login()
	{
	    $this->load->view('admin/common/header');
		$this->load->view('admin/login');
		$this->load->view('admin/common/footer');
	}
	
	function subcategory()
	{
	    if(isset($_SESSION['adminname']))
	    {
    	    $this->load->view('admin/common/header');
    		$this->load->view('admin/sub_category');
    		$this->load->view('admin/common/footer');
	    }else
	    {
	        $this->load->view('admin/common/header');
    		$this->load->view('admin/login');
    		$this->load->view('admin/common/footer');
	    }
	}
	
	function testseries()
	{
	    if(isset($_SESSION['adminname']))
	    {
    	    $this->load->view('admin/common/header');
    		$this->load->view('admin/testseries');
    		$this->load->view('admin/common/footer');
	    }else
	    {
	        $this->load->view('admin/common/header');
    		$this->load->view('admin/login');
    		$this->load->view('admin/common/footer');
	    }
	}
	
	
	
	public function category()
	{
	    if(isset($_SESSION['adminname']))
	    {
    	    $this->load->view('admin/common/header');
    		$this->load->view('admin/category');
    		$this->load->view('admin/common/footer');
	    }else
	    {
	        $this->load->view('admin/common/header');
    		$this->load->view('admin/login');
    		$this->load->view('admin/common/footer');
	    }
	}

	public function add_category()
	{
		extract($_POST);
	   try{
        	
        	$ins_category = $this->db->query("INSERT INTO category(category_name,slug) VALUES('$txt_category_name','$txt_category_slug') ");  
        	
            
        }catch(Exception $e)
        {
            echo $e->getMessage();
            die();
        }
        return redirect('/admin/category','refresh');
	}
	public function add_sub_categ(){

		extract($_POST); try{
        	$getid=$this->db->query("select max(Id) as id from sub_category")->result_array();
                if($getid[0]["id"]=='')
                {
                    $getid[0]["id"]= 1;
                    $roll=$getid[0]["id"];
                  }
                  else{
                    $roll=$getid[0]["id"]+1;
                }
              
               $path="upload/exam/".$roll.".png";
                move_uploaded_file($_FILES['examFile']['tmp_name'],'upload/'.$roll.'.png');

        	$ins_category = $this->db->query("INSERT INTO sub_category(category_name,sub_category_name,sub_category_slug,image)
        	 VALUES('$sub_category_slug','$txt_sub_cate_name','$txt_sub_slug','".($path)."')");  
        	echo "<script>
            alert('Sub cateogry name add successfully');
            window.location.href='/admin/category';
            </script>";
            
        }catch(Exception $e)
        {
            echo $e->getMessage();
            die();
        }
        return redirect('/admin','refresh');

	}
	function deleteclass(){
	    extract($_POST);
	    $delclass = $this->db->query("DELETE  FROM class WHERE Id=".$id);
	    $delcat = $this->db->query("DELETE  FROM category WHERE id=".$id);
        if($delclass)
        {
        	$res = array("res" => "success");
        }
        else
        {
        	$res = array("res" => "failed");
        }
        echo json_encode($res);
	}
	function deletefilter(){
	    extract($_POST);
	    $delfilter = $this->db->query("DELETE  FROM filters WHERE id=".$id);
        if($delfilter)
        {
        	$res = array("res" => "success");
        }
        else
        {
        	$res = array("res" => "failed");
        }
        echo json_encode($res);
	}
	function deleterefferal(){
	    extract($_POST);
	    $delclass = $this->db->query("DELETE  FROM refferal WHERE Id=".$id);
        if($delclass)
        {
        	$res = array("res" => "success");
        }
        else
        {
        	$res = array("res" => "failed");
        }
        echo json_encode($res);
	}
	
	function add_test_series()
	{
	    extract($_POST); 
	    try{
	       $getid=$this->db->query("select max(Id) as id from test_series")->result_array();
                if($getid[0]["id"]=='')
                {
                    $getid[0]["id"]= 1;
                    $roll=$getid[0]["id"];
                  }
                  else{
                    $roll=$getid[0]["id"]+1;
                }
              
               $path="upload/exam/".$roll.".png";
                move_uploaded_file($_FILES['examFile']['tmp_name'],'upload/'.$roll.'.png');

        	$ins_test_series = $this->db->query("INSERT INTO test_series(category,subcategory,name,slug,image,description)
        	 VALUES('$category','$subcategory','$name','$slug','$path','$description')");  
        	echo "<script>
            alert('Test Series added successfully');
            window.location.href='/admin/category';
            </script>";
            
        }catch(Exception $e)
        {
            echo $e->getMessage();
            die();
        }
        return redirect('/admin','refresh');
	}
	//function for delete books
	function deletclasswiseexam(){
	    extract($_POST);
	    $delexamclass = $this->db->query("DELETE  FROM exam_class_wise_tbl WHERE ex_id=".$id);
        if($delexamclass)
        {
        	$res = array("res" => "success");
        }
        else
        {
        	$res = array("res" => "failed");
        }
        echo json_encode($res);
	}
	function deletebook(){
	    extract($_POST);
	    $delbook = $this->db->query("DELETE  FROM books WHERE Id=".$id);
	    $delbook = $this->db->query("DELETE  FROM test_series WHERE Id=".$id);
        if($delbook)
        {
        	$res = array("res" => "success");
        }
        else
        {
        	$res = array("res" => "failed");
        }
        echo json_encode($res);
	}
	function deletesubject(){
	    extract($_POST);
	    $delclass = $this->db->query("DELETE  FROM subject WHERE Id=".$id);
        if($delclass)
        {
        	$res = array("res" => "success");
        }
        else
        {
        	$res = array("res" => "failed");
        }
        echo json_encode($res);
	}
	function deletelesson(){
	    extract($_POST);
	    $delclass = $this->db->query("DELETE  FROM lessons WHERE Id=".$id);
        if($delclass)
        {
        	$res = array("res" => "success");
        }
        else
        {
        	$res = array("res" => "failed");
        }
        echo json_encode($res);
	}
	// function deleteexam(){
	//     extract($_POST);
	//     $delclass = $this->db->query("DELETE  FROM lessons WHERE Id=".$id);
    //     if($delclass)
    //     {
    //     	$res = array("res" => "success");
    //     }
    //     else
    //     {
    //     	$res = array("res" => "failed");
    //     }
    //     echo json_encode($res);
	// }
	

	function manage_exam()
	{
	    if(isset($_SESSION['adminname']))
	    {
    	    $this->load->view('admin/common/header');
    		$this->load->view('admin/manage_exam');
    		$this->load->view('admin/common/footer');
	    }else
	    {
	        $this->load->view('admin/common/header');
    		$this->load->view('admin/login');
    		$this->load->view('admin/common/footer');
	    }
	}
	function about()
	{
	    if(isset($_SESSION['adminname']))
	    {
    	    $this->load->view('admin/common/header');
    		$this->load->view('admin/about_us');
    		$this->load->view('admin/common/footer');
	    }else
	    {
	        $this->load->view('admin/common/header');
    		$this->load->view('admin/login');
    		$this->load->view('admin/common/footer');
	    }
	}
	function logo_change()
	{
	    if(isset($_SESSION['adminname']))
	    {
    	    $this->load->view('admin/common/header');
    		$this->load->view('admin/logo_setting');
    		$this->load->view('admin/common/footer');
	    }else
	    {
	        $this->load->view('admin/common/header');
    		$this->load->view('admin/login');
    		$this->load->view('admin/common/footer');
	    }
	}
	function setexam()
	{
	    if(isset($_SESSION['adminname']))
	    {
    	    $this->load->view('admin/common/header');
    		$this->load->view('admin/manage_set_exam');
    		$this->load->view('admin/common/footer');
	    }else
	    {
	        $this->load->view('admin/common/header');
    		$this->load->view('admin/login');
    		$this->load->view('admin/common/footer');
	    }
	}
	function payment_gateways()
	{
	    if(isset($_SESSION['adminname']))
	    {
    	    $this->load->view('admin/common/header');
    		$this->load->view('admin/gateway');
    		$this->load->view('admin/common/footer');
	    }else
	    {
	        $this->load->view('admin/common/header');
    		$this->load->view('admin/login');
    		$this->load->view('admin/common/footer');
	    }
	}
	function create_exam()
	{
	    if(isset($_SESSION['adminname']))
	    {
    	    $this->load->view('admin/common/header');
    		$this->load->view('admin/create_exam');
    		$this->load->view('admin/common/footer');
	    }else
	    {
	        $this->load->view('admin/common/header');
    		$this->load->view('admin/login');
    		$this->load->view('admin/common/footer');
	    }
	}
	function manage_syllabus()
	{
	    if(isset($_SESSION['adminname']))
	    {
    	    $this->load->view('admin/common/header');
    		$this->load->view('admin/manage_syllabus');
    		$this->load->view('admin/common/footer');
	    }else
	    {
	        $this->load->view('admin/common/header');
    		$this->load->view('admin/login');
    		$this->load->view('admin/common/footer');
	    }
	}
	function admin_edit()
	{
	    if(isset($_SESSION['adminname']))
	    {
    	    $this->load->view('admin/common/header');
    		$this->load->view('admin/edit_admin');
    		$this->load->view('admin/common/footer');
	    }else
	    {
	        $this->load->view('admin/common/header');
    		$this->load->view('admin/login');
    		$this->load->view('admin/common/footer');
	    }
	}
	function refferal()
	{
	    if(isset($_SESSION['adminname']))
	    {
    	    $this->load->view('admin/common/header');
    		$this->load->view('admin/refferal');
    		$this->load->view('admin/common/footer');
	    }else
	    {
	        $this->load->view('admin/common/header');
    		$this->load->view('admin/login');
    		$this->load->view('admin/common/footer');
	    }
	}
	function seo()
	{
	    if(isset($_SESSION['adminname']))
	    {
    	    $this->load->view('admin/common/header');
    		$this->load->view('admin/seo');
    		$this->load->view('admin/common/footer');
	    }else
	    {
	        $this->load->view('admin/common/header');
    		$this->load->view('admin/login');
    		$this->load->view('admin/common/footer');
	    }
	}
	function syllabus()
	{
	    if(isset($_SESSION['adminname']))
	    {
    	    $this->load->view('admin/common/header');
    		$this->load->view('admin/syllabus');
    		$this->load->view('admin/common/footer');
	    }else
	    {
	        $this->load->view('admin/common/header');
    		$this->load->view('admin/login');
    		$this->load->view('admin/common/footer');
	    }
	}
	function manage_front()
	{
	    if(isset($_SESSION['adminname']))
	    {
    	    $this->load->view('admin/common/header');
    		$this->load->view('admin/manage_front_page');
    		$this->load->view('admin/common/footer');
	    }else
	    {
	        $this->load->view('admin/common/header');
    		$this->load->view('admin/login');
    		$this->load->view('admin/common/footer');
	    }
	}
	// function for deletesub categorys
	function delete_sub_category(){
	    extract($_POST);
	    $delsub = $this->db->query("DELETE  FROM sub_category WHERE Id=".$id);
        if($delsub)
        {
        	$res = array("res" => "success");
        }
        else
        {
        	$res = array("res" => "failed");
        }
        echo json_encode($res);
	}
	// function for delete table category
	function deletecategory(){
	    extract($_POST);
	    $delsub = $this->db->query("DELETE  FROM category WHERE Id=".$id);
        if($delsub)
        {
        	$res = array("res" => "success");
        }
        else
        {
        	$res = array("res" => "failed");
        }
        echo json_encode($res);
	}
	function hideclass(){
	    extract($_POST);
	    // zero for hide
	    $hideclass = $this->db->query("UPDATE class SET status =0 WHERE Id=".$id);
	    $hidecat = $this->db->query("UPDATE category SET status =0 WHERE id=".$id);
        if($hideclass)
        {
        	$res = array("res" => "success");
        }
        else
        {
        	$res = array("res" => "failed");
        }
        echo json_encode($res);
	}
	function showclass(){
	    extract($_POST);
	    // zero for hide
	    $hidecat = $this->db->query("UPDATE category SET status =1 WHERE id=".$id);
	    $hideclass = $this->db->query("UPDATE class SET status =1 WHERE Id=".$id);
        if($hideclass)
        {
        	$res = array("res" => "success");
        }
        else
        {
        	$res = array("res" => "failed");
        }
        echo json_encode($res);
	}
	function editclass($id)
	{
	    if(isset($_SESSION['adminname']))
	    {
	    	$data['editclass'] = $this->db->query('select * from class where id='.$id)->result_array();
	    	// $data['exams'] = $this->db->query('select * from class')->result_array();
    	    $this->load->view('admin/common/header');
    		$this->load->view('admin/editclass',$data);
    		$this->load->view('admin/common/footer');
	    }else
	    {
	        $this->load->view('admin/common/header');
    		$this->load->view('admin/login');
    		$this->load->view('admin/common/footer');
	    }
	}
	function updateclass($id)
	{
		extract($_POST);
	    // zero for hide
	    $hideclass = $this->db->query("UPDATE class SET className ='".$className."',slug='".$slug."' WHERE Id=".$id);
	    $upcategory = $this->db->query("UPDATE category SET category_name ='".$className."',slug='".$slug."' WHERE id=".$id);
        if($hideclass)
        {
        	$res = array("status" => "success");
        }
        else
        {
        	$res = array("res" => "failed");
        }
        echo json_encode($res);
	
	}

	// subject function
	function updatesubject($id)
	{
		extract($_POST);
		
		if($_POST['examFile']!='')
		{
			echo $id;
			die();
			unlink('upload/subject/'.$id.'.png');	
		}
		$path=$_POST['examFile']="upload/subject/".$id.".png";
		move_uploaded_file($_FILES['examFile']['tmp_name'],'upload/subject/'.$id.'.png');
	    $insertdata = array(
      			'description' => $_POST['description'],

	    		'demoVideo'=>$_POST['demoFile'],
    	   		'subjectName' => $_POST['subjectName'],
    	   		'class'	=>$_POST['class'],
    	   		'slug'=>$_POST['slug'],
    	    	'type'	=>$_POST['type'],
    	    	'price'=>$_POST['price'],
    	   		'couseDuration'=>$_POST['duration'],
    	   		'durationOptions'	=>$_POST['days'],
    	   		'lectures'=>$_POST['lectures'],
    	   		'enrollStundent'=>$_POST['enrollStudent'],
    	    	'language'	=>$_POST['language'],
    	    	'filter'=>$_POST['filter'],
      			'image'=>$path
       	); $this->db->where("Id", $id);  
    	$hideclass=	$this->db->update('subject',$insertdata);
    	        
	    $hideclass = $this->db->query("UPDATE subject SET subjectName ='".$subjectName."',class ='".$class."',slug='".$slug."' WHERE Id=".$id);
	    $subcate = $this->db->query("UPDATE sub_category SET sub_category_name ='".$subjectName."',category_name ='".$class."',sub_category_slug='".$slug."' WHERE id=".$id);
        if($hideclass)
        {
        	$res = array("status" => "success");
        }
        else
        {
        	$res = array("res" => "failed");
        }
        echo json_encode($res);
	
	}
	function editsubject($id)
	{
	    if(isset($_SESSION['adminname']))
	    {
	    	$data['editsubject'] = $this->db->query('select * from subject where Id='.$id)->result_array();
	    	
	    	// $data['exams'] = $this->db->query('select * from class')->result_array();
    	    $this->load->view('admin/common/header');
    		$this->load->view('admin/editsubject',$data);
    		$this->load->view('admin/common/footer');
	    }else
	    {
	        $this->load->view('admin/common/header');
    		$this->load->view('admin/login');
    		$this->load->view('admin/common/footer');
	    }
	}
	function hidesubject(){
	    extract($_POST);
	    // zero for hide
	    $hideclass = $this->db->query("UPDATE subject SET status =0 WHERE Id=".$id);
	    $hideclass = $this->db->query("UPDATE sub_category SET status =0 WHERE id=".$id);
        if($hideclass)
        {
        	$res = array("res" => "success");
        }
        else
        {
        	$res = array("res" => "failed");
        }
        echo json_encode($res);
	}
	function showsubject(){
	    extract($_POST);
	    // zero for hide
	    $showsubject = $this->db->query("UPDATE subject SET status =1 WHERE Id=".$id);
	    $showsubject = $this->db->query("UPDATE sub_category SET status =1 WHERE id=".$id);
        if($showsubject)
        {
        	$res = array("res" => "success");
        }
        else
        {
        	$res = array("res" => "failed");
        }
        echo json_encode($res);
	}
	
	function updateBannerSlider()
	{
	    extract($_POST);
		
		if($_FILES['image']['tmp_name']!='')
		{

			unlink('upload/banner_slider/'.$Id.'.png');

			move_uploaded_file($_FILES['image']['tmp_name'],'upload/banner_slider/'.$Id.'.png');
		}
	    $res = array("status" => "success");
        echo json_encode($res);
	}
	// function edit for books
	function updatebook($id)
	{
		extract($_POST);
		
		if($_FILES['image']['tmp_name']!='')
		{

			unlink('upload/book/'.$id.'.png');

			move_uploaded_file($_FILES['image']['tmp_name'],'upload/book/'.$id.'.png');
		}

		
        // zero for hide
	    $upbook = $this->db->query("UPDATE books SET bookName ='".$bookName."', subject ='".$subject."',class ='".$class."',
	    	slug='".$slug."',short_desc ='".$short_desc."',long_desc ='".$long_desc."'
	    	 WHERE Id=".$id);
	    $upbook = $this->db->query("UPDATE test_series SET name ='".$bookName."', category ='".$subject."',subcategory ='".$class."',
	    	slug='".$slug."',description ='".$long_desc."'
	    	 WHERE Id=".$id);
        if($upbook)
        {
        	$res = array("status" => "success");
        }
        else
        {
        	$res = array("res" => "failed");
        }
        echo json_encode($res);

	}

	function editbooks($id)
	{
	    if(isset($_SESSION['adminname']))
	    {
	    	$data['editbooks'] = $this->db->query('select * from books where Id='.$id)->result_array();
	    	$data['exams'] = $this->db->query('select * from class')->result_array();
    	    $this->load->view('admin/common/header');
    		$this->load->view('admin/editbooks',$data);
    		$this->load->view('admin/common/footer');
	    }else
	    {
	        $this->load->view('admin/common/header');
    		$this->load->view('admin/login');
    		$this->load->view('admin/common/footer');
	    }
	}
	function hidebook(){
	    extract($_POST);
	    // zero for hide
	    $hidebook = $this->db->query("UPDATE books SET status =0 WHERE Id=".$id);
	    $hidebook = $this->db->query("UPDATE test_series SET status =0 WHERE Id=".$id);
        if($hidebook)
        {
        	$res = array("res" => "success");
        }
        else
        {
        	$res = array("res" => "failed");
        }
        echo json_encode($res);
	}
	function showbook(){
	    extract($_POST);
	    // zero for hide
	    $showbook = $this->db->query("UPDATE books SET status =1 WHERE Id=".$id);
	    $showbook = $this->db->query("UPDATE test_series SET status =1 WHERE Id=".$id);
        if($showbook)
        {
        	$res = array("res" => "success");
        }
        else
        {
        	$res = array("res" => "failed");
        }
        echo json_encode($res);
	}
	// lessons hide 
	function hidelesson(){
	    extract($_POST);
	    // zero for hide
	    $hideclass = $this->db->query("UPDATE lessons SET status =0 WHERE Id=".$id);
        if($hideclass)
        {
        	$res = array("res" => "success");
        }
        else
        {
        	$res = array("res" => "failed");
        }
        echo json_encode($res);
	}
	function showlesson(){
	    extract($_POST);
	    // zero for hide
	    $hideclass = $this->db->query("UPDATE lessons SET status =1 WHERE Id=".$id);
        if($hideclass)
        {
        	$res = array("res" => "success");
        }
        else
        {
        	$res = array("res" => "failed");
        }
        echo json_encode($res);
	}
	// end of lesson hide and show
	function editlesson($id)
	{
	    if(isset($_SESSION['adminname']))
	    {
	    	$data['editlesson'] = $this->db->query('select * from lessons where Id='.$id)->result_array();
	    	// $data['exams'] = $this->db->query('select * from class')->result_array();
    	    $this->load->view('admin/common/header');
    		$this->load->view('admin/editlesson',$data);
    		$this->load->view('admin/common/footer');
	    }else
	    {
	        $this->load->view('admin/common/header');
    		$this->load->view('admin/login');
    		$this->load->view('admin/common/footer');
	    }
	}
	function updatelesson($id)
	{
		extract($_POST);
	    // zero for hide

	    $uplesson = $this->db->query("UPDATE lessons SET lessonName ='".$lessonName."', book ='".$book."',subject ='".$subject."',
	    	class='".$class."',slug ='".$slug."'
	    	 WHERE Id=".$id);
        if($uplesson)
        {
        	echo "<script>
            alert('Updated successfully');
            window.location.href='".base_url()."admin/manage_lessons';
            </script>";

        }
        else
        {
        	echo "<script>
            alert('Something Went wrong');
            window.location.href='".base_url()."admin/manage_lessons';
            </script>";
        }
	}
	function delseries(){
	    extract($_POST);
	    $delclass = $this->db->query("DELETE  FROM test_series WHERE Id=".$id);
        if($delclass)
        {
        	$res = array("res" => "success");
        }
        else
        {
        	$res = array("res" => "failed");
        }
        echo json_encode($res);
	}
	// series for hide and show
	function showseries(){
	    extract($_POST);
	    // zero for hide
	    $showseries= $this->db->query("UPDATE test_series SET status =1 WHERE Id=".$id);
        if($showseries)
        {
        	$res = array("res" => "success");
        }
        else
        {
        	$res = array("res" => "failed");
        }
        echo json_encode($res);
	}
	function classexam()
	{
	    if(isset($_SESSION['adminname']))
	    {
    	    $this->load->view('admin/common/header');
    		$this->load->view('admin/class_exam');
    		$this->load->view('admin/common/footer');
	    }else
	    {
	        $this->load->view('admin/common/header');
    		$this->load->view('admin/login');
    		$this->load->view('admin/common/footer');
	    }
	}
	// quiz question
	function qiuzquestion()
	{
	    if(isset($_SESSION['adminname']))
	    {
    	    $this->load->view('admin/common/header');
    		$this->load->view('admin/qiuzquestion');
    		$this->load->view('admin/common/footer');
	    }else
	    {
	        $this->load->view('admin/common/header');
    		$this->load->view('admin/login');
    		$this->load->view('admin/common/footer');
	    }
	}
	function hideseries(){
	    extract($_POST);
	    // zero for hide
	    $hidetest = $this->db->query("UPDATE test_series SET status =0 WHERE Id=".$id);
        if($hidetest)
        {
        	$res = array("res" => "success");
        }
        else
        {
        	$res = array("res" => "failed");
        }
        echo json_encode($res);
	}

	function post_class_exam()
	{
		extract($_POST);
		$img = $_FILES['examFile']['name'];
        $tmp = $_FILES['examFile']['tmp_name'];
        $path = 'upload/';
        $final_image = rand(1000,1000000).$img;
        $path = $path.strtolower($final_image); 
        move_uploaded_file($tmp,$path);
	    $insertdata = array(
	    	'examPrice' => $examPrice,
	    	'examVideo'	=> $examVideo,
	    	'examImage' => $path,
	    	'ex_title' =>  $examTitle,
	    	'ex_time_limit'=>$timeLimit,
	    	'ex_questlimit_display'=> $examQuestDipLimit,
	    	'ex_description'=> $examDesc,
	    	'class'=>$class,
	    	'subject'=>$subject,
	    	'book'=>$book,
	    	'lesson'=>$lessonname,
	    );

	    $insert = $this->db->insert('exam_class_wise_tbl',$insertdata);
	    if($insert)
	    {
	    	$response = array(
	    		'res' => 'success'
	    	);
	    }else{
	    	$response = array(
	    		'res' => 'error'
	    	);
	    }
	    echo json_encode($response);
        // return redirect('/admin/classexam','refresh');
	}
	function post_class_question()
	{
		extract($_POST);
		$img = $_FILES['examFile']['name'];
        $tmp = $_FILES['examFile']['tmp_name'];
        $path = 'upload/';
        $final_image = rand(1000,1000000).$img;
        $path = $path.strtolower($final_image); 
        move_uploaded_file($tmp,$path);
	    $insertdata = array(
	    	'exam_id' => $examPrice,
	    	'exam_question'	=> $examVideo,
	    	'exam_ch1' => $path,
	    	'exam_ch2' =>  $examTitle,
	    	'exam_ch3'=>$timeLimit,
	    	'exam_ch4'=> $examQuestDipLimit,
	    	'exam_ch5'=> $examDesc,
	    	'exam_answer'=>$class,
	    	'exam'=>$subject,
	    	'book'=>$book,
	    	'lesson'=>$lessonname,
	    );

	    $insert = $this->db->insert('exam_class_wise_tbl',$insertdata);
	    if($insert)
	    {
	    	$response = array(
	    		'res' => 'success'
	    	);
	    }else{
	    	$response = array(
	    		'res' => 'error'
	    	);
	    }
	    echo json_encode($response);
        // return redirect('/admin/classexam','refresh');
	}	function postclassQuestion()
	{
	    $data['imageQuestion'] = '';
	    $data['option1Image'] = '';
	    $data['option2Image'] = '';
	    $data['option3Image'] = '';
	    $data['option4Image'] = '';
	    $data['option5Image'] = '';
	    $data['exam_ch1'] = '';
	    $data['exam_ch2'] = '';
	    $data['exam_ch3'] = '';
	    $data['exam_ch4'] = '';
	    $data['exam_ch5'] = ''; 
	    if(isset($_POST['isImageQuestion']))
	    {
	        $data['imageQuestion'] = $_FILES['imageQuestion']['name'];
	        move_uploaded_file($_FILES['imageQuestion']['tmp_name'],'upload/'.$data['imageQuestion']);
	    }
	    for($i=1;$i<=5;$i++)
	    {
	        if(isset($_POST['exam_ch'.$i]))
    	    {
    	        $data['exam_ch'.$i] = $_POST['exam_ch'.$i];
    	    }
    	    if(isset($_POST['isImageOption'.$i]))
    	    {
    	        
    	        $data['option'.$i.'Image'] = $_FILES['option'.$i.'Image']['name'];
    	        move_uploaded_file($_FILES['option'.$i.'Image']['tmp_name'],'upload/'.$data['option'.$i.'Image']);
    	    }
	    }
	    $data['exam_id'] = $_POST['exam_id'];
	    $data['exam_question'] = $_POST['exam_question'];
	    $data['exam_answer'] = $_POST['exam_answer'];
	    $ints = $this->db->insert('exam_class_question_tbl',$data);
	    	if($ints)
	    {
	    	$response = array(
	    		'res' => 'success'
	    	);
	    }else{
	    	$response = array(
	    		'res' => 'error'
	    	);
	    }
	    echo json_encode($response);
	    return redirect('/admin/','refresh');
	}
	function editImagequestion($id)
	{
	    if(isset($_SESSION['adminname']))
	    {
	    	$data['question'] = $this->db->query('select * from image_question_tbl where id='.$id)->result_array();
	    	$data['exams'] = $this->db->query('select * from exam_class_wise_tbl')->result_array();
    	    $this->load->view('admin/common/header');
    		$this->load->view('admin/editclassquestion',$data);
    		$this->load->view('admin/common/footer');
	    }else
	    {
	        $this->load->view('admin/common/header');
    		$this->load->view('admin/login');
    		$this->load->view('admin/common/footer');
	    }
	}
	function updateQuestionImage($id){
	if($_FILES['file']['name'] != ''){
		// $id=$_POST['id'];
		unlink('upload/questionImages/'.$id.'.png');
		$file_names = '';
		$total = count($_FILES['file']['name']);
		for($i=0; $i<$total; $i++){
  		$filename = $_FILES['file']['name'][$i]; // Get the Uploaded file Name.
  		$extension = pathinfo($filename,PATHINFO_EXTENSION); //Get the Extension of uploded file
		$valid_extensions = array("png","jpg","jpeg");
  		$getid=$this->db->query("select max(id) as id from image_question_tbl")->result_array();
            if($getid[0]["id"]=='')
                {
                    $getid[0]["id"]= 1;
                    $roll=$getid[0]["id"];
                }else{
                    $roll=$getid[0]["id"]+1;
                }
			if(in_array($extension, $valid_extensions)){ // check if upload file is a valid image file.
  				$new_name = $id. ".". 'png';
  				$path = "upload/questionImages/" . $new_name;
				move_uploaded_file($_FILES['file']['tmp_name'][$i], $path);
				$file_names .= $new_name . " , ";
  			}else{
  				echo 'false';
  			}
  		}}}
  
	function updateImageQuestion($id)
	{
		
		
      $image ='upload/questionImages/'.$id.'.png';
        
	    $data['exam_id'] = $_POST['exam_id'];
	    $data['category'] = $_POST['category'];
	    $data['imageQuestion'] = $image;
	    $data['exam_answer'] = $_POST['answer'];
	    $data['course'] = $_POST['course'];
	    $data['subject'] = $_POST['subject'];
	    $data['section'] = $_POST['section'];
	    $this->db->set($data);
        $this->db->where('id', $id);
        $insert= $this->db->update('image_question_tbl');
        if($insert)
    	       	{
    	        $res = array(
    	            'status' => 'update'
    	        );
   	    	}else{
        	    $res = array(
        	      	  'status' => 'error',
        	        'message' => 'something went wrong ?',);
        	}
    	    echo json_encode($res);
    	    
        }
	function postquiz()
	{
	   
	    $data['exam_ch1'] = $_POST['exam_ch1'];
	    $data['exam_ch2'] = $_POST['exam_ch2'];
	    $data['exam_ch3'] = $_POST['exam_ch3'];
	    $data['exam_ch4'] = $_POST['exam_ch4'];
	 	$data['exam_question'] = $_POST['exam_question'];
	    $data['exam_answer'] = $_POST['exam_answer'];
	    $this->db->insert('quiz_question',$data);
	   
	    return redirect('/admin/qiuzquestion','refresh');
	}
	public function change_general()
	{
		extract($_POST);
		$data=$this->db->query("select * from about_us")->result_array();
		if($data[0]['id']=="1"){
			// $id=$data[0]['id'];
			// unlink('upload/logo/'.$id.'.png');
			// unlink('upload/favicon/'.$id.'.png');
			// $logo=$_POST['logo']="upload/logo/".$id.".png";
        	// move_uploaded_file($_FILES['logo']['tmp_name'],'upload/logo/'.$id.'.png');
        	// $favicon=$_POST['favicon']="upload/favicon/".$id.".png";
        	// move_uploaded_file($_FILES['favicon']['tmp_name'],'upload/favicon/'.$id.'.png');
		
			$insertdata = array(
    	    	
    	    	'contact1'=>$_POST['contact1'],
    	   		'contact2'=>$_POST['contact2'],
    	   		'email'=>$_POST['email'],
    	   		'address'=>$_POST['address'],
    	   		'about'=>$_POST['about'],
   	    	);
   	        $intdata =$this->db->update('about_us',$insertdata);
   	        if($intdata)
    	       	{
    	        $response = array(
    	        	'logo' => base_url().''.$logo,
    	            'status' => 'update'
    	        );
   	    	}else{
        	    $response = array(
        	        'status' => 'error',
        	        'message' => 'error',);
        	}
    	    echo json_encode($response);
    	    // window.location.reload('".base_url()."admin/gateway');  
		}else{
			// $getid=$this->db->query("select max(id) as id from about_us")->result_array();
            //     if($getid[0]["id"]=='')
            //     {
            //         $getid[0]["id"]= 1;
            //         $roll=$getid[0]["id"];
            //       }
            //       else{
            //         $roll=$getid[0]["id"]+1;
            //     }
            //     // $_POST['id']=$roll;
            //     $logo=$_POST['logo']="upload/logo/".$roll.".png";
            //     move_uploaded_file($_FILES['logo']['tmp_name'],'upload/logo/'.$roll.'.png');
            //     $favicon=$_POST['favicon']="upload/favicon/".$roll.".png";
            //     move_uploaded_file($_FILES['favicon']['tmp_name'],'upload/favicon/'.$roll.'.png');
    	
	    	$insertdata = array(
    	   		'contact1'=>$_POST['contact1'],
    	   		'contact2'=>$_POST['contact2'],
    	   		'email'=>$_POST['email'],
    	   		'address'=>$_POST['address'],
    	   		'about'=>$_POST['about'],

    	   	);
	    $delpoli=$this->db->insert('about_us',$insertdata);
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
	   
	}
	public function change_logo()
	{
		extract($_POST);
		$data=$this->db->query("select * from about_us")->result_array();
		if($data[0]['id']=="1"){
			$id='l'.rand(100,999).$data[0]['id'];
			unlink('upload/logo/'.$id.'.png');
			unlink('upload/favicon/'.$id.'.png');
			$logo=$_POST['logo']="upload/logo/".$id.".png";
        	move_uploaded_file($_FILES['logo']['tmp_name'],'upload/logo/'.$id.'.png');
        	$favicon=$_POST['favicon']="upload/favicon/".$id.".png";
        	move_uploaded_file($_FILES['favicon']['tmp_name'],'upload/favicon/'.$id.'.png');
		
			$insertdata = array(
    	    	'logo'=>$_POST['logo'],
        		'favicon'=>$_POST['favicon'],
   	    	);
   	    	$insertdata=$this->db->update('about_us',$insertdata);
   	         return redirect('admin/logo_change','reload');   
		}else{
			$getid=$this->db->query("select max(id) as id from about_us")->result_array();
                if($getid[0]["id"]=='')
                {
                    $getid[0]["id"]= 1;
                    $roll=$getid[0]["id"];
                  }
                  else{
                    $roll=$getid[0]["id"]+1;
                }
                // $_POST['id']=$roll;
                $logo=$_POST['logo']="upload/logo/".$roll.".png";
                move_uploaded_file($_FILES['logo']['tmp_name'],'upload/logo/'.$roll.'.png');
                $favicon=$_POST['favicon']="upload/favicon/".$roll.".png";
                move_uploaded_file($_FILES['favicon']['tmp_name'],'upload/favicon/'.$roll.'.png');
    	
	    	$insertdata = array(
    	    	'logo'=>$logo,
    	   		'favicon'=>$favicon,
    	   	);
	    	$insertdata=$this->db->insert('about_us',$insertdata);
       		// echo json_encode($response);
       		return redirect('admin/logo_change','refresh');
		}
	   
	}
	//link for social media
	public function changes_link()
	{
		extract($_POST);
		$data=$this->db->query("select * from link")->result_array();
		if($data[0]['id']=="1"){	
			$insertdata = array(
    	    	'facebook'=>$_POST['facebook'],
    	    	'instagram'=>$_POST['instagram'],
    	   		'pintrest'=>$_POST['pintrest'],
   	    	);
   	        $intdata =$this->db->update('link',$insertdata);
   	        if($intdata)
    	       	{
    	        $response = array(
    	            'status' => 'update'
    	        );
   	    	}else{
        	    $response = array(
        	        'status' => 'error',
        	        'message' => 'error',);
        	}
    	    echo json_encode($response);
    	    // window.location.reload('".base_url()."admin/gateway');  
		}else{
			$insertdata = array(
    	    	'facebook'=>$_POST['facebook'],
    	    	'instagram'=>$_POST['instagram'],
    	   		'pintrest'=>$_POST['pintrest'],
    	   	);
	    $delpoli=$this->db->insert('link',$insertdata);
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
	   
	}
	// heading 1 
	public function homepage1()
	{
		extract($_POST);
		$data=$this->db->query("select * from home_page")->result_array();
		if($data[0]['id']=="1"){
			$id=$data[0]['id'];
			if ($_post['image1']!="") {
				unlink('upload/heading1/'.$id.'.png');
			}
				
			$image=$_POST['image1']="upload/heading1/".$id.".png";
        	move_uploaded_file($_FILES['image1']['tmp_name'],'upload/heading1/'.$id.'.png');
			$insertdata = array(
    	    	'heading1'=>$_POST['heading1'],
    	   		'paragraph1'=>$_POST['pragraph1'],
    	   		'image1'=>$image,
   	    	);
   	        $intdata =$this->db->update('home_page',$insertdata);
   	        if($intdata)
    	       	{
    	        $response = array(
    	            'status' => 'update'
    	        );
   	    	}else{
        	    $response = array(
        	        'status' => 'error',
        	        'message' => 'error',);
        	}
    	    echo json_encode($response);
    	    // window.location.reload('".base_url()."admin/gateway');  
		}else{
			$getid=$this->db->query("select max(id) as id from home_page")->result_array();
                if($getid[0]["id"]=='')
                {
                    $getid[0]["id"]= 1;
                    $roll=$getid[0]["id"];
                  }
                  else{
                    $roll=$getid[0]["id"]+1;
                }
                // $_POST['id']=$roll;
                $image=$_POST['image1']="upload/heading1/".$roll.".png";
                move_uploaded_file($_FILES['image1']['tmp_name'],'upload/heading1/'.$roll.'.png');
                
	    	$insertdata = array(
    	    	'heading1'=>$_POST['heading1'],
    	   		'paragraph1'=>$_POST['pragraph1'],
    	   		'image1'=>$image,
    	   	);
	    $delpoli=$this->db->insert('home_page',$insertdata);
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
	   
	}
	// heading2 for
	public function homepage2()
	{
		extract($_POST);
		$data=$this->db->query("select * from home_page")->result_array();
		if($data[0]['id']=="1"){
			$id=$data[0]['id'];
			if ($_post['image2']!="") {
				unlink('upload/heading2/'.$id.'.png');
			}
			$image=$_POST['image2']="upload/heading2/".$id.".png";
        	move_uploaded_file($_FILES['image2']['tmp_name'],'upload/heading2/'.$id.'.png');
			$insertdata = array(
    	    	'heading2'=>$_POST['heading2'],
    	   		'paragraph2'=>$_POST['paragraph2'],
    	   		'image2'=>$image,
   	    	);
   	        $intdata =$this->db->update('home_page',$insertdata);
   	        if($intdata)
    	       	{
    	        $response = array(
    	            'status' => 'update'
    	        );
   	    	}else{
        	    $response = array(
        	        'status' => 'error',
        	        'message' => 'error',);
        	}
    	    echo json_encode($response);
    	    // window.location.reload('".base_url()."admin/gateway');  
		}else{
			$getid=$this->db->query("select max(id) as id from home_page")->result_array();
                if($getid[0]["id"]=='')
                {
                    $getid[0]["id"]= 1;
                    $roll=$getid[0]["id"];
                  }
                  else{
                    $roll=$getid[0]["id"]+1;
                }
                // $_POST['id']=$roll;
                $image=$_POST['image2']="upload/heading2/".$roll.".png";
                move_uploaded_file($_FILES['image2']['tmp_name'],'upload/heading2/'.$roll.'.png');
                
	    	$insertdata = array(
    	    	'heading2'=>$_POST['heading2'],
    	   		'paragraph2'=>$_POST['paragraph2'],
    	   		'image2'=>$image,
    	   	);
	    $delpoli=$this->db->insert('home_page',$insertdata);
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
	   
	}
	// heading 3 for
	public function homepage3()
	{
		extract($_POST);
		$data=$this->db->query("select * from home_page")->result_array();
		if($data[0]['id']=="1"){
			$id=$data[0]['id'];
			if ($_post['image3']!="") {
				unlink('upload/heading3/'.$id.'.png');
			}
			$image=$_POST['image3']="upload/heading3/".$id.".png";
        	move_uploaded_file($_FILES['image3']['tmp_name'],'upload/heading3/'.$id.'.png');
			$insertdata = array(
    	    	'heading3'=>$_POST['heading3'],
    	   		'paragraph3'=>$_POST['paragraph3'],
    	   		'image3'=>$image,
   	    	);
   	        $intdata =$this->db->update('home_page',$insertdata);
   	        if($intdata)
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
    	    // window.location.reload('".base_url()."admin/gateway');  
		}else{
			$getid=$this->db->query("select max(id) as id from home_page")->result_array();
                if($getid[0]["id"]=='')
                {
                    $getid[0]["id"]= 1;
                    $roll=$getid[0]["id"];
                  }
                  else{
                    $roll=$getid[0]["id"]+1;
                }
                // $_POST['id']=$roll;
                $image=$_POST['image3']="upload/heading3/".$roll.".png";
                move_uploaded_file($_FILES['image3']['tmp_name'],'upload/heading3/'.$roll.'.png');
                
	    	$insertdata = array(
    	    	'heading3'=>$_POST['heading3'],
    	   		'paragraph3'=>$_POST['paragraph3'],
    	   		'image3'=>$image,
    	   	);
	    $delpoli=$this->db->insert('home_page',$insertdata);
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
	   
	}
	// for heading4
	public function homepage4()
	{
		extract($_POST);
		$data=$this->db->query("select * from home_page")->result_array();
		if($data[0]['id']=="1"){
			$id=$data[0]['id'];
			if ($_post['image4']!="") {
				unlink('upload/heading4/'.$id.'.png');
			}
			$image=$_POST['image4']="upload/heading4/".$id.".png";
        	move_uploaded_file($_FILES['image4']['tmp_name'],'upload/heading4/'.$id.'.png');
			$insertdata = array(
    	    	'heading4'=>$_POST['heading4'],
    	   		'paragraph4'=>$_POST['paragraph4'],
    	   		'image4'=>$image,
   	    	);
   	        $intdata =$this->db->update('home_page',$insertdata);
   	        if($intdata)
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
    	    // window.location.reload('".base_url()."admin/gateway');  
		}else{
			$getid=$this->db->query("select max(id) as id from home_page")->result_array();
                if($getid[0]["id"]=='')
                {
                    $getid[0]["id"]= 1;
                    $roll=$getid[0]["id"];
                  }
                  else{
                    $roll=$getid[0]["id"]+1;
                }
                // $_POST['id']=$roll;
                $image=$_POST['image4']="upload/heading4/".$roll.".png";
                move_uploaded_file($_FILES['image4']['tmp_name'],'upload/heading4/'.$roll.'.png');
                
	    	$insertdata = array(
    	    	'heading4'=>$_POST['heading4'],
    	   		'paragraph4'=>$_POST['paragraph4'],
    	   		'image4'=>$image,
    	   	);
	    $delpoli=$this->db->insert('home_page',$insertdata);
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
	   
	}
	// homepge 5 controller 
	public function homepage5()
	{
		extract($_POST);
		$data=$this->db->query("select * from home_page")->result_array();
		if($data[0]['id']=="1"){
			$id=$data[0]['id'];
			unlink('upload/icons/'.$id.'.png');
			$image=$_POST['image1']="upload/heading5/".$id.".png";
        	move_uploaded_file($_FILES['image1']['tmp_name'],'upload/heading5/'.$id.'.png');
			$insertdata = array(
    	    	'heading5'=>$_POST['heading5'],
    	   		'paragraph5'=>$_POST['paragraph5'],
    	   		'sub_heading1'=>$_POST['subheading1'],
    	   		'sub_paragraph1'=>$_POST['subparagraph1'],
    	   		'icon1'=>$_POST['icon1'],
    	   		'sub_heading2'=>$_POST['subheading2'],
    	   		'sub_paragraph2'=>$_POST['subparagraph2'],
    	   		'icon2'=>$_POST['icon2'],
    	   		'sub_heading3'=>$_POST['subheading3'],
    	   		'sub_paragraph3'=>$_POST['subparagraph3'],
    	   		'icon3'=>$_POST['icon3'],
    	   		'sub_heading4'=>$_POST['subheading4'],
    	   		'sub_paragraph4'=>$_POST['subparagraph4'],
    	   		'icon4'=>$_POST['icon4'],
   	    	);
   	        $intdata =$this->db->update('home_page',$insertdata);
   	        if($intdata)
    	       	{
    	        $response = array(
    	            'status' => 'update'
    	        );
   	    	}else{
        	    $response = array(
        	        'status' => 'error',
        	        'message' => 'error',);
        	}
    	    echo json_encode($response);
    	    // window.location.reload('".base_url()."admin/gateway');  
		}else{
			$getid=$this->db->query("select max(id) as id from home_page")->result_array();
                if($getid[0]["id"]=='')
                {
                    $getid[0]["id"]= 1;
                    $roll=$getid[0]["id"];
                  }
                  else{
                    $roll=$getid[0]["id"]+1;
                }
                // $_POST['id']=$roll;
                $image=$_POST['image1']="upload/heading1/".$roll.".png";
                move_uploaded_file($_FILES['image1']['tmp_name'],'upload/heading1/'.$roll.'.png');
                
	    	$insertdata = array(
    	    	'heading5'=>$_POST['heading5'],
    	   		'paragraph5'=>$_POST['paragraph5'],
    	   		'sub_heading1'=>$_POST['subheading1'],
    	   		'sub_paragraph1'=>$_POST['subparagraph1'],
    	   		'icon1'=>$_POST['icon1'],
    	   		'sub_heading2'=>$_POST['subheading2'],
    	   		'sub_paragraph2'=>$_POST['subparagraph2'],
    	   		'icon2'=>$_POST['icon2'],
    	   		'sub_heading3'=>$_POST['subheading3'],
    	   		'sub_paragraph3'=>$_POST['subparagraph3'],
    	   		'icon3'=>$_POST['icon3'],
    	   		'sub_heading4'=>$_POST['subheading4'],
    	   		'sub_paragraph4'=>$_POST['subparagraph4'],
    	   		'icon4'=>$_POST['icon4'],
    	   	);
	    $delpoli=$this->db->insert('home_page',$insertdata);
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
	   
	}
	public function syllabus_instruction()
	{
		extract($_POST);
		$insertdata = array(
				'class'=>$_POST['class'],
				'subject'=>$_POST['subject'],
				'books'=>$_POST['books'],
				'lesson'=>$_POST['lesson'],
				'exam'=>$_POST['exam'],
				'syllabus'=>$_POST['syllabus'],
    	    	'instruction'=>$_POST['instraction'],
    	   	);
	    $delpoli=$this->db->insert('instruction',$insertdata);
       	if($delpoli)
        {
        	 $response = array(
    	            'status' => 'success'
    	        );
        	}else{
        	    $response = array(
        	        'status' => 'error',
        	        'message' => 'some went wrong',);  
   	    	}
   	    	echo json_encode($response);
		} 

		function Razorpay(){
		extract($_POST);
		$data=$this->db->query("select * from razorpay")->result_array();
		if($data[0]['id']==""){
			$insertdata = array(
    	    		'api_key'=>$_POST['api_key'],
    	    		'merchant_key'=>$_POST['merchant_key'],
    	    		'secret_key'=>$_POST['secret_key'],
    	    		'status'=>$_POST['status'],
    	    	);
    	       $intdata =$this->db->insert('razorpay',$insertdata);
    	        if($intdata)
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
    	    // 	 window.location.reload('".base_url()."admin/gateway');  
		}else{

	    				$insertdata = array(
    	    		'api_key'=>$_POST['api_key'],
    	    		'merchant_key'=>$_POST['merchant_key'],
    	    		'secret_key'=>$_POST['secret_key'],
    	    		'status'=>$_POST['status'],
    	    	);
	    $delpoli=$this->db->update('razorpay',$insertdata);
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
	   
	}
	function payu(){
		extract($_POST);
		 $data=$this->db->query("select * from pay_u_money")->result_array();
		if($data[0]['id']==""){
			$insertdata = array(
    	    		'api_key'=>$_POST['api_key'],
    	    		'merchant_key'=>$_POST['merchant_key'],
    	    		'secret_key'=>$_POST['secret_key'],
    	    		'status'=>$_POST['status'],
    	    	);
    	        $intdata =$this->db->insert('pay_u_money',$insertdata);
    	        if($intdata)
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
		}else{
	    				$insertdata = array(
    	    		'api_key'=>$_POST['api_key'],
    	    		'merchant_key'=>$_POST['merchant_key'],
    	    		'secret_key'=>$_POST['secret_key'],
    	    		'status'=>$_POST['status'],
    	    	);
	    $delpoli=$this->db->update('pay_u_money',$insertdata);
       	if($delpoli)
        {
        	$res = array("res" => "successfully update");
        }
        else
        {
        	$res = array("res" => "failed");
        }
        echo json_encode($res);
		}
	   
	}
	public function updateseo()
	{
		extract($_POST);
		$getIfAlready = $this->db->query('select * from seo where course="'.$_POST['course'].'"')->result_array();
	    if(count($getIfAlready) > 0)
	    {
	        $response = array(
	            'status' => 'error',
	            'message' => 'Page S.E.O Already Exists',
	        );
	    }else{
			$insertdata = array(
    	    	'title'=>$_POST['title'],
    	   		'keyword'=>$_POST['keyWord'],
    	   		'description'=>$_POST['Description'],
    	   		'course'=>$_POST['course']
   	    	
   	    	);
   	        $intdata =$this->db->insert('seo',$insertdata);
   	        if($intdata)
    	       	{
    	        $response = array(
    	            'status' => 'success'
    	        );
   	    	}else{
        	    $response = array(
        	        'status' => 'error',
        	        'message' => 'Something Went Worng.',);
        	}
        }
    	    echo json_encode($response);
	}
	public function change_refferal()
	{
		extract($_POST);
		$insertdata = array(
    	    	'old_user'=>$_POST['olduser'],
    	    	'new_user'=>$_POST['newuser'],
    	    	'refferal_title'=>$_POST['title'],
    	    	'slug'=>$_POST['slug'],
   	    	);
   	        $intdata =$this->db->insert('refferal',$insertdata);
   	        if($intdata)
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
    	    // window.location.reload('".base_url()."admin/gateway');  
	}
	public function refferal_page()
	{
		extract($_POST);
		$insertdata = array(
    	    	'heading'=>$_POST['heading'],
    	    	'paragraph'=>$_POST['paragraph'],
    	    	
   	    	);
   	        $intdata =$this->db->update('refferal_front_page',$insertdata);
   	        if($intdata)
    	       	{
    	        $response = array(
    	            'status' => 'update'
    	        );
   	    	}else{
        	    $response = array(
        	        'status' => 'error',
        	        'message' => 'error',);
        	}
    	    echo json_encode($response);
    	    // window.location.reload('".base_url()."admin/gateway');  
	}
	// 26january code for admin visual settings
	public function editdashboard()
	{
		extract($_POST);
			$insertdata = array(
    	    	'heading1'=>$_POST['heading1'],
    	   		'heading2'=>$_POST['heading2'],
    	   		'heading3'=>$_POST['heading3'],
    	   		'heading4'=>$_POST['heading4'],	
   	    	);
   	        $intdata =$this->db->update('dashboard',$insertdata);
   	        if($intdata)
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
	public function answerstyle()
	{
		extract($_POST);
			$insertdata = array(
    	    	'ans_style'=>$_POST['options'],
    	   		);
   	        $intdata =$this->db->update('answer_style',$insertdata);
   	        if($intdata)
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
    	    // window.location.reload('".base_url()."admin/gateway');  
	 
	}
	public function filters()
	{
		extract($_POST);
	    	$insertdata = array(
    	   		'filter_name'=>$_POST['filter'],
    	   	);
	    $delpoli=$this->db->insert('filters',$insertdata);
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
	// 16 feb 2023
	function frenchise($id)
	{
	    if(isset($_SESSION['adminname']))
	    {
	    	$data['edit'] = $this->db->query('select * from frenchise_details where id='.$id)->result_array();
    	    $this->load->view('admin/common/header');
    		$this->load->view('admin/frenchise',$data);
    		$this->load->view('admin/common/footer');
	    }else
	    {
	        $this->load->view('admin/com-mon/header');
    		$this->load->view('admin/login');
    		$this->load->view('admin/common/-footer');
	    }
	}
	 function postfrenchise()
	{
		extract($_POST);
		$getIfAlready = $this->db->query('select * from frenchise_details where slug="'.$_POST['slug'].'"')->result_array();
	    if(count($getIfAlready) > 0)
	    {
	        $response = array(
	            'status' => 'error',
	            'message' => 'Slug Already Exists',
	        );
	    }else
	    {
			$getid=$this->db->query("select max(id) as id from frenchise_details")->result_array();
                if($getid[0]["id"]=='')
                {
                    $getid[0]["id"]= 1;
                    $roll=$getid[0]["id"];
                  }
                  else{
                    $roll=$getid[0]["id"]+1;
                }
        
			$image=$_POST['image']="upload/frenchise/".$roll.".png";
        	move_uploaded_file($_FILES['image']['tmp_name'],'upload/frenchise/'.$roll.'.png');
			$insertdata = array(
				'name'=>$_POST['Company'],
    	    	'slug'=>$_POST['slug'],
    	   		'image'=>$image,
   	    	);
   	        $intdata =$this->db->insert('frenchise_details',$insertdata);
   	        if($intdata)
    	       	{
    	        $response = array(
    	            'status' => 'success'
    	        );
   	    	}else{
        	    $response = array(
        	        'status' => 'error',
        	        'message' => 'something went wrong',);
        	}
        }
        echo json_encode($response);
    	
	}
	function createfrenchise()
	{
	    if(isset($_SESSION['adminname']))
	    {	
	    	$this->load->view('admin/common/header');
    		$this->load->view('admin/create_frenchise');
    		$this->load->view('admin/common/footer');
	    }else
	    {
	        $this->load->view('admin/common/header');
    		$this->load->view('admin/login');
    		$this->load->view('admin/common/footer');
	    }
	}
	function editfrenchise($id)
	{
		extract($_POST);
	    $hideclass = $this->db->query("UPDATE frenchise_details SET title ='".$heading2."',paragraph='".$paragraph2."',phone='".$number."',email='".$email."',address='".$address."' WHERE id=".$id);
        if($hideclass)
        {
        	$res = array("status" => "success");
        }
        else
        {
        	$res = array("res" => "failed");
        }
        echo json_encode($res);
	
	}
	function deletefrenchise(){
	    extract($_POST);
	    $delclass = $this->db->query("DELETE  FROM frenchise_details WHERE id=".$id);
	    if($delclass)
        {
        	$res = array("res" => "success");
        }
        else
        {
        	$res = array("res" => "failed");
        }
        echo json_encode($res);
	}
	function testimonial()
	{
	    if(isset($_SESSION['adminname']))
	    {
    	    $this->load->view('admin/common/header');
    		$this->load->view('admin/testimonial');
    		$this->load->view('admin/common/footer');
	    }else
	    {
	        $this->load->view('admin/common/header');
    		$this->load->view('admin/login');
    		$this->load->view('admin/common/footer');
	    }
	}
	function delete_reviews(){
	    extract($_POST);
	    $delclass = $this->db->query("DELETE  FROM student_feedback WHERE id=".$id);
	    if($delclass)
        {
        	$res = array("res" => "success");
        }
        else
        {
        	$res = array("res" => "failed");
        }
        echo json_encode($res);
	}
	public function post_testimonials()
	{
		extract($_POST);
		$getid=$this->db->query("select max(id) as id from testimonial")->result_array();
                if($getid[0]["id"]=='')
                {
                    $getid[0]["id"]= 1;
                    $roll=$getid[0]["id"];
                  }
                  else{
                    $roll=$getid[0]["id"]+1;
                }
                // $_POST['id']=$roll;
                $image=$_POST['image1']="upload/testimonial/".$roll.".png";
                move_uploaded_file($_FILES['image1']['tmp_name'],'upload/testimonial/'.$roll.'.png');
                
	    	$insertdata = array(
    	    	'name'=>$_POST['heading1'],
    	   		'details'=>$_POST['pragraph1'],
    	   		'image'=>$image,
    	   	);
	    $delpoli=$this->db->insert('testimonial',$insertdata);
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
	function deletetestimonial(){
	    extract($_POST);
	    $delclass = $this->db->query("DELETE  FROM testimonial WHERE id=".$id);
	    if($delclass)
        {
        	$res = array("res" => "success");
        }
        else
        {
        	$res = array("res" => "failed");
        }
        echo json_encode($res);
	}
	function approve()
	{
	    if(isset($_SESSION['adminname']))
	    {
    	    $this->load->view('admin/common/header');
    		$this->load->view('admin/approve');
    		$this->load->view('admin/common/footer');
	    }else
	    {
	        $this->load->view('admin/common/header');
    		$this->load->view('admin/login');
    		$this->load->view('admin/common/footer');
	    }
	}
	function reviewReject(){
	    extract($_POST);
	    // zero for hide
	    $hidebook = $this->db->query("UPDATE student_feedback SET approvel ='rejected' WHERE id=".$id);
        if($hidebook)
        {
        	$res = array("res" => "success");
        }
        else
        {
        	$res = array("res" => "failed");
        }
        echo json_encode($res);
	}
	function approvelReview(){
	    extract($_POST);
	    // zero for hide
	    $hidebook = $this->db->query("UPDATE student_feedback SET approvel ='approve' WHERE id=".$id);
        if($hidebook)
        {
        	$res = array("res" => "success");
        }
        else
        {
        	$res = array("res" => "failed");
        }
        echo json_encode($res);
	}
	function deletephoto(){
	    extract($_POST);
	    $delclass = $this->db->query("DELETE  FROM gallery WHERE id=".$id);
	    if($delclass)
        {
        	$res = array("res" => "success");
        }
        else
        {
        	$res = array("res" => "failed");
        }
        echo json_encode($res);
	}
	function insertGallery($id)
	{
		extract($_POST);
		$getid=$this->db->query("select max(id) as id from gallery")->result_array();
                if($getid[0]["id"]=='')
                {
                    $getid[0]["id"]= 1;
                    $roll=$getid[0]["id"];
                  }
                  else{
                    $roll=$getid[0]["id"]+1;
                }
        
			$image=$_POST['image1']="upload/frenchiseGallery/".$roll.".png";
        	move_uploaded_file($_FILES['image1']['tmp_name'],'upload/frenchiseGallery/'.$roll.'.png');
			$insertdata = array(
    	    	'company_id'=>$id,
    	   		'image'=>$image,
   	    	);
   	        $intdata =$this->db->insert('gallery',$insertdata);
   	        if($intdata)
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
	 function updateFrenchise($id)
	{
		extract($_POST);
		$data=$this->db->query("select * from frenchise_details where id=" .$id)->result_array();
		$id=$data[0]['id'];
		if ($_POST['companyImage']!=" "){
			unlink('upload/frenchise/'.$id.'.png');
		}
		$image=$_POST['companyImage']="upload/frenchise/".$id.".png";
        move_uploaded_file($_FILES['companyImage']['tmp_name'],'upload/frenchise/'.$id.'.png');

		 $intdata = $this->db->query("UPDATE frenchise_details SET name ='".$compnayName."',image='".$image."' WHERE id=".$id);
	       if($intdata)
    	       	{
    	        $response = array(
    	        	// 'logo' => base_url().''.$logo,
    	            'status' => 'update'
    	        );
   	    	}else{
        	    $response = array(
        	        'status' => 'error',
        	        'message' => 'error',);
        	}
    	    echo json_encode($response);
    }
    function create_subject_details()
	{
	    if(isset($_SESSION['adminname']))
	    {
    	    $this->load->view('admin/common/header');
    		$this->load->view('admin/create_subject_details');
    		$this->load->view('admin/common/footer');
	    }else
	    {
	        $this->load->view('admin/common/header');
    		$this->load->view('admin/login');
    		$this->load->view('admin/common/footer');
	    }
	}
	function sliderphoto()
	{
		extract($_POST);
		$getid=$this->db->query("select max(id) as id from heading_gallery")->result_array();
                if($getid[0]["id"]=='')
                {
                    $getid[0]["id"]= 1;
                    $roll=$getid[0]["id"];
                  }
                  else{
                    $roll=$getid[0]["id"]+1;
                }
        
			$image=$_POST['bannerImages']="upload/banner/".$roll.".png";
        	move_uploaded_file($_FILES['bannerImages']['tmp_name'],'upload/banner/'.$roll.'.png');
			$insertdata = array(
    	   		'image'=>$image,
   	    	);
   	        $intdata =$this->db->insert('heading_gallery',$insertdata);
   	        if($intdata)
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
	function deletebanner(){
	    extract($_POST);
	    $delclass = $this->db->query("DELETE  FROM heading_gallery WHERE id=".$id);
	    if($delclass)
        {
        	$res = array("res" => "success");
        }
        else
        {
        	$res = array("res" => "failed");
        }
        echo json_encode($res);
	}
	
    function what_we_learn()
	{
	    if(isset($_SESSION['adminname']))
	    {
    	    $this->load->view('admin/common/header');
    		$this->load->view('admin/what_we_learn');
    		$this->load->view('admin/common/footer');
	    }else
	    {
	        $this->load->view('admin/common/header');
    		$this->load->view('admin/login');
    		$this->load->view('admin/common/footer');
	    }
	}
	function postlist()
	{

	    extract($_POST);
	        $insertdata = array(
    	    	'text'=>$_POST['list'],
    	   		'subject_id'=>$_POST['subject'],
    	   	);
    	   		$delpoli=$this->db->insert('what_we_learn',$insertdata);
       	   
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
    function deletelist()
	{
	    extract($_POST);
        $delExam = $this->db->query("DELETE  FROM what_we_learn WHERE id='$id'");
        if($delExam)
        {
            
        	$res = array("res" => "success");
        }
        else
        {
        	$res = array("res" => "failed");
        }
        
        
        	echo json_encode($res);
	}
	function copyWrite()
	{
	    if(isset($_SESSION['adminname']))
	    {
    	    $this->load->view('admin/common/header');
    		$this->load->view('admin/copyWrite');
    		$this->load->view('admin/common/footer');
	    }else
	    {
	        $this->load->view('admin/common/header');
    		$this->load->view('admin/login');
    		$this->load->view('admin/common/footer');
	    }
	}
	public function policy()
	{
		extract($_POST);
		$insertdata = array(
    	    'polcy'=>$_POST['pragraph1'],
    	   	);
	    $delpoli=$this->db->update('termsandconditions',$insertdata);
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
	public function postTerms()
	{
		extract($_POST);
		$insertdata = array(
    	    'conditions'=>$_POST['paragraph2'],
    	   	);
	    $delpoli=$this->db->update('termsandconditions',$insertdata);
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

	 public function copyRight()
	{
		extract($_POST);
		$insertdata = array(
    	    'copyright'=>$_POST['paragraph3'],
    	   	);
	    $delpoli=$this->db->update('termsandconditions',$insertdata);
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
   	function Cancellation()
	{
		extract($_POST);
		$insertdata = array(
    	    'Cancellation'=>$_POST['paragraph4'],
    	   	);
	    $delpoli=$this->db->update('termsandconditions',$insertdata);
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
   	function enquiry()
	{
	    if(isset($_SESSION['adminname']))
	    {
    	    $this->load->view('admin/common/header');
    		$this->load->view('admin/enquiry');
    		$this->load->view('admin/common/footer');
	    }else
	    {
	        $this->load->view('admin/common/header');
    		$this->load->view('admin/login');
    		$this->load->view('admin/common/footer');
	    }
	}
	function contact_us()
	{
	    if(isset($_SESSION['adminname']))
	    {
    	    $this->load->view('admin/common/header');
    		$this->load->view('admin/contact_us');
    		$this->load->view('admin/common/footer');
	    }else
	    {
	        $this->load->view('admin/common/header');
    		$this->load->view('admin/login');
    		$this->load->view('admin/common/footer');
	    }
	}

	
	function postvideo($id)
	{
		extract($_POST);
			$insertdata = array(
    	    	'course_id'=>$id,
    	   		'link'=>$_POST['video'],
   	    	);
   	        $intdata =$this->db->insert('course_video',$insertdata);
   	        if($intdata)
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
	function  deletevideo(){
	    extract($_POST);
	    $delclass = $this->db->query("DELETE  FROM course_video WHERE id=".$id);
	    if($delclass)
        {
        	$res = array("res" => "success");
        }
        else
        {
        	$res = array("res" => "failed");
        }
        echo json_encode($res);
	}
	 function postabout_us()
	{
		extract($_POST);
		$data=$this->db->query("select * from about")->result_array();
		if($data[0]['id']=="1")
		{
			$id=$data[0]['id'];}
			if ($_post['image1']!="") {
				unlink('upload/heading1/'.$id.'.png');
			}	
			$image=$_POST['image']="upload/about/".$id.".png";
        	move_uploaded_file($_FILES['image']['tmp_name'],'upload/about/'.$id.'.png');
			$insertdata = array(
    	    	'heading'=>$_POST['heading'],
    	   		'paragraph'=>$_POST['pragraph'],
    	   		'image'=>$image,
   	    	);
   	        $intdata =$this->db->update('about',$insertdata);
   	        if($intdata)
    	       	{
    	        $response = array(
    	            'status' => 'update'
    	        );
   	    	}else{
        	    $response = array(
        	        'status' => 'error',
        	        'message' => 'error',);
        	}
    	    echo json_encode($response);
    	
	}
	function checkExamStatus($id){
		$getIfAlreadyName= $this->db->query('select * from single_exam_tbl where examId='.$id)->result_array();
		if (count($getIfAlreadyName)>0) {
			if(date('Y-m-d') == date('Y-m-d',strtotime($getIfAlreadyName)))
			{
				$response=array(
				'result'=>'error',
			);
			}else{
				$response=array(
					'result'=>'success',
				);
			}
		} else {
			$response=array(
				'result'=>'success',
			);
		}
		echo json_encode($response);	

	}
	function postsetexam()
	{

	    extract($_POST);
	    if($subjectcount!=0)
	    {
	    	for($i=1;$i<=$subjectcount;$i++)
	    	{
	    		$subjectName = $_POST['subject'.$i];
	    		$subjectSet = $_POST['subjectSet'.$i];

	    		$insertdata = array(
	    			'examId' => $examName,
	    			'category' => $category,
    	    		'course' => $course,
    	    		'setName'=>$subjectSet,
    	   			'subjectName'=>$subjectName,
    	   			// 'examSet' => $class
    	   			);
    	   		$delpoli=$this->db->insert('single_exam_tbl',$insertdata);
    	   			if($i == $subjectcount)
    	   			{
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
	    	}
	    }else{
	    	$res = array("status" => "failed");
	    	echo json_encode($res);
	    }
    }
	function postExamSubject()
	{

	   extract($_POST); 
	   $getexamSet= $this->db->query('select * from single_exam_tbl where examId='.$id)->result_array();
	   	$all=0;
		for($a=0; $a<= count($getexamSet); $a++)
	    {
	    	$section= $getexamSet[$a]['setName'];
			$subject= $getexamSet[$a]['subjectName'];
		$all++;	
	    	for($i=1; $i <= $section; $i++) {
	    		
	    		$id = $_POST['id'];
	    		$subjectname = $_POST['subjectname'.$all];
	    		// print_r($_POST['subjectname'.$i]);
	    		// die();
	    		$questionsNumber = $_POST['questionsNumber'.$subject.$i];
	    		$examName = $_POST['questionType'.$subject. $i];
	    		$correct = $_POST['correct'.$subject. $i];
	    		$incorrect = $_POST['incorrect'.$subject. $i];


	    		$insertdata = array(
    			'examId' => $id,
	    		'subjectName'=>$subjectname,
	   			'section'=>$i,
	   			'numberOfQuestions' => $questionsNumber,
	   			'QuestionType' => $examName,
	   			'correct' => $correct,
	   			'incorrect' => $incorrect,
	   			);
	   			$delpoli=$this->db->insert('marks_management',$insertdata);
	   		}

	   			if($a == count($getexamSet))
	   			{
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
	   		}

	    	
    }
    function addImageQuestions()
	{
	    if(isset($_SESSION['adminname']))
	    {
    	    // $data['exams'] = $this->db->query('select * from exam_tbl')->result_array();
    	    $this->load->view('admin/common/header');
    		$this->load->view('admin/addImageQuestions');
    		$this->load->view('admin/common/footer');
	    }else
	    {
	        $this->load->view('admin/common/header');
    		$this->load->view('admin/login');
    		$this->load->view('admin/common/footer');
	    }
	}
	function editCourseSeo($id)
	{
	    if(isset($_SESSION['adminname']))
	    {
    	    $data['getchanges'] = $this->db->query('select * from courseseo where id ="'.$id.'"')->result_array();
    	    $this->load->view('admin/common/header');
    		$this->load->view('admin/editCourseSeo',$data);
    		$this->load->view('admin/common/footer');
	    }else
	    {
	        $this->load->view('admin/common/header');
    		$this->load->view('admin/login');
    		$this->load->view('admin/common/footer');
	    }
	}
	function coureSeo()
	{
	    if(isset($_SESSION['adminname']))
	    {
    	    // $data['orders'] = $this->db->query('select * from courseseo')->result_array();
    	    $this->load->view('admin/common/header');
    		$this->load->view('admin/courseSeo');
    		$this->load->view('admin/common/footer');
	    }else
	    {
	        $this->load->view('admin/common/header');
    		$this->load->view('admin/login');
    		$this->load->view('admin/common/footer');
	    }
	}
	function edit_Seo($id)
	{
	    if(isset($_SESSION['adminname']))
	    {
    	    $data['pagesSeo'] = $this->db->query('select * from seo where id="'.$id.'"')->result_array();
    	    $this->load->view('admin/common/header');
    		$this->load->view('admin/edit_seo',$data);
    		$this->load->view('admin/common/footer');
	    }else
	    {
	        $this->load->view('admin/common/header');
    		$this->load->view('admin/login');
    		$this->load->view('admin/common/footer');
	    }
	}
	function postImageQuestion()
	{
		  $this->uploadQuestionImage();
   
	    extract($_POST);
	    $getid=$this->db->query("select max(id) as id from image_question_tbl")->result_array();
                if($getid[0]["id"]=='')
                {
                    $getid[0]["id"]= 1;
                    $roll=$getid[0]["id"];
                  }
                  else{
                    $roll=$getid[0]["id"]+1;
                }
         	$image ='upload/questionImages/'.$roll.'.png';
         	$data['type'] = $_POST['type'];        
         	$data['category'] = $_POST['category'];        
	    	$data['section'] = $_POST['section'];
	    	$data['subject'] = $_POST['subject'];    
	    	$data['course'] = $_POST['course'];
	    	$data['exam_id'] = $_POST['exam_id'];
	    	$data['exam_answer'] = $_POST['answer'];
	    	$data['imageQuestion']=$image;
	    	$insert= $this->db->insert('image_question_tbl',$data);
			if($insert)
        	{
        		$res = array("status" => "success");
        	}
        	else
        	{
        		$res = array("status" => "failed");
        	}
        echo json_encode($res);
	}
	
	function uploadQuestionImage(){
	if($_FILES['file']['name'] != ''){
		$file_names = '';
		$total = count($_FILES['file']['name']);
		for($i=0; $i<$total; $i++){
  		$filename = $_FILES['file']['name'][$i]; // Get the Uploaded file Name.
  		$extension = pathinfo($filename,PATHINFO_EXTENSION); //Get the Extension of uploded file
		$valid_extensions = array("png","jpg","jpeg");
  		$getid=$this->db->query("select max(id) as id from image_question_tbl")->result_array();
            if($getid[0]["id"]=='')
                {
                    $getid[0]["id"]= 1;
                    $roll=$getid[0]["id"];
                }else{
                    $roll=$getid[0]["id"]+1;
                }
			if(in_array($extension, $valid_extensions)){ // check if upload file is a valid image file.
  				$new_name = $roll . ".". 'png';
  				$path = "upload/questionImages/" . $new_name;
				move_uploaded_file($_FILES['file']['tmp_name'][$i], $path);
				$file_names .= $new_name . " , ";
  			}else{
  				echo 'false';
  			}
  		}}}
  
  
	function postCourseSeo($id)
	{
		extract($_POST);
			$data['couse_id'] = $_POST['course'];    
	    	$data['title'] = $_POST['title'];
	    	$data['keywords'] = $_POST['keyWord'];
	    	$data['description'] = $_POST['Description'];
			$this->db->where('id',$id);
	    	$insert= $this->db->update('courseseo',$data);
	    	if($insert)
        	{
        		$res = array("status" => "success");
        	}
        	else
        	{
        		$res = array("status" => "failed");
        	}
        echo json_encode($res);
	}

	function updatePageSeo($id)
	{
		extract($_POST);
			$data['course'] = $_POST['course'];    
	    	$data['title'] = $_POST['title'];
	    	$data['keyword'] = $_POST['keyWord'];
	    	$data['description'] = $_POST['Description'];
			$this->db->where('id',$id);
	    	$insert= $this->db->update('seo',$data);
	    	if($insert)
        	{
        		$res = array("status" => "success");
        	}
        	else
        	{
        		$res = array("status" => "failed");
        	}
        echo json_encode($res);
	}
	 function CourseSeoPost()
	{
		extract($_POST);
		$getIfAlready = $this->db->query('select * from courseseo where couse_id="'.$_POST['course'].'"')->result_array();
	    if(count($getIfAlready) > 0)
	    {
	        $response = array(
	            'status' => 'error',
	            'message' => 'This Course S.E.O Already Exists',
	        );
	    }else{
			$insertdata = array(
    	    	'title'=>$_POST['title'],
    	   		'keywords'=>$_POST['keyWord'],
    	   		'description'=>$_POST['Description'],
    	   		'couse_id'=>$_POST['course']
   	    	
   	    	);
   	        $intdata =$this->db->insert('courseseo',$insertdata);
   	        if($intdata)
    	       	{
    	        $response = array(
    	            'status' => 'success'
    	        );
   	    	}else{
        	    $response = array(
        	        'status' => 'error',
        	        'message' => 'Something Went Worng.',);
        	}
        }
    	    echo json_encode($response);
	}
	function examDetial($id)
	{
	    if(isset($_SESSION['adminname']))
	    {
    	    $data['exam'] = $this->db->query('select * from exam_tbl where ex_id="'.$id.'"')->result_array();
    	    $this->load->view('admin/common/header');
    		$this->load->view('admin/examDetial',$data);
    		$this->load->view('admin/common/footer');
	    }else
	    {
	        $this->load->view('admin/common/header');
    		$this->load->view('admin/login');
    		$this->load->view('admin/common/footer');
	    }
	}
	function liveClasses()
	{
	    if(isset($_SESSION['adminname']))
	    {
    	    $this->load->view('admin/common/header');
    		$this->load->view('admin/liveClasses');
    		$this->load->view('admin/common/footer');
	    }else
	    {
	        $this->load->view('admin/common/header');
    		$this->load->view('admin/login');
    		$this->load->view('admin/common/footer');
	    }
	}
	function postliveClass(){
		extract($_POST);
		 $data_new=$this->db->query("select * from live_class__link where course=".$_POST['course'])->result_array();
	

		if($data_new[0]['course'] !=""){
			// print_r($data_new[0]['course']);
			// die();
			$time=date("Y-m-d h:i:s");
			$status='new';
			$insertdata = array(
    	    		'category'=>$_POST['category'],
    	    		'course'=>$_POST['course'],
    	    		'link'=>$_POST['link'],
    	    		'notification'=>$_POST['notification'],
    	    		'description'=>$_POST['description'],
    	    		'status'=>$status,
    	    		'time'=>$time,
    	    	);
				$id=$data_new[0]['id'];
				$this->db->where('id',$id);
    	        $intdata =$this->db->update('live_class__link',$insertdata);
    	        if($intdata)
    	       	{
    	        $response = array(
    	            'status' => 'success',
    	            'message' => 'Update And Share link On Site',
    	        );
    	    	}else{
        	    $response = array(
        	        'status' => 'error',
        	        'message' => 'something went wrong ?',);  
    	    	}
    	    	echo json_encode($response);
		}else{
	    				$insertdata = array(
    	    		'category'=>$_POST['category'],
    	    		'course'=>$_POST['course'],
    	    		'link'=>$_POST['link'],
    	    		'notification'=>$_POST['notification'],
    	    		'description'=>$_POST['description'],
    	    	);
	    $delpoli=$this->db->insert('live_class__link',$insertdata);
       	if($delpoli)
        {
        	$response = array('status' => 'success',
    	            'message' => 'insert And Share On Site',);
        }
        else
        {
        	$response = array('status' => 'error',
        	        'message' => 'error',);
        }
        echo json_encode($response);
		}


	}
	function editStudent($id)
	{
	    if(isset($_SESSION['adminname']))
	    {
	    	$data['user'] = $this->db->query('select * from users where Id='.$id)->result_array();
    	    $this->load->view('admin/common/header');
    		$this->load->view('admin/editStudent',$data);
    		$this->load->view('admin/common/footer');
	    }else
	    {
	        $this->load->view('admin/common/header');
    		$this->load->view('admin/login');
    		$this->load->view('admin/common/footer');
	    }
	}
	function updatestudent($id){
		extract($_POST);
		
		if($_FILES['image']['name']!='')
		{
			unlink('upload/student/'.$id.'.png');	
			$path="upload/student/".$id.".png";
		    move_uploaded_file($_FILES['image']['tmp_name'],'upload/student/'.$id.'.png');
		    
		    $insertdata_img=['image'=>$path];
		    $hideclass=	$this->db->update('users',$insertdata_img);
		}
		
	    $insertdata = array(
      			'name'=>$_POST['name'],
    	   		'mobno' => $_POST['number'],
    	   		'email'=>$_POST['email'],
    	    	'password'	=>$_POST['password'],
    	    	'class'	=>$_POST['course_id'],
    	    	'gender'=>$_POST['gender'],
    	    	'institute_approved'=>$_POST['institute_approved'],
    	   		
       	); $this->db->where("Id", $id);  
       	
    	$hideclass=	$this->db->update('users',$insertdata);
    	if($hideclass)
        {
        	$res = array("status" => "success",'id'=>$id);
        }
        else
        {
        	$res = array("res" => "failed");
        }
        echo json_encode($res);
	
	}
	function send_mail()
	{
		$id=$this->uri->segment(3);
		$usersData =$this->db->query('select * from users where Id='.$id)->result_array();
		
		$this->load->library('email');
	    $name= $usersData[0]['name'];
	    $email= $usersData[0]['email'];
	    $email1=$usersData[0]['email'];
	    $password= $usersData[0]['password'];
	    $number= $usersData[0]['mobno'];
	    $gender= $usersData[0]['gender'];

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
    	$about=$this->db->query('select * from about_us')->result_array();
        $email=$_SESSION['email'];

        $message='<!doctype html><html lang="en-US"><head><meta content="text/html; charset=utf-8" http-equiv="Content-Type"><title>New Account Email Template</title><meta name="description" content="New Account Email Template."><style type="text/css">a:hover{text-decoration:underline!important}</style></head><body marginheight="0" topmargin="0" marginwidth="0" style="margin:0;background-color:#f2f3f8" leftmargin="0"><table cellspacing="0" border="0" cellpadding="0" width="100%" bgcolor="#f2f3f8" style="@import url(https://fonts.googleapis.com/css?family=Rubik:300,400,500,700|Open+Sans:300,400,600,700);font-family:	,sans-serif"><tr><td><table style="background-color:#f2f3f8;max-width:670px;margin:0 auto" width="100%" border="0" align="center" cellpadding="0" cellspacing="0"><tr><td style="height:80px">&nbsp;</td></tr><tr><td style="text-align:center"><a href="https://henryclasses.com/upload/logo/1.png" title="logo" target="_blank"><img width="60" src="https://henryclasses.com/upload/logo/1.png" title="logo" alt="logo"></a></td></tr><tr><td style="height:20px">&nbsp;</td></tr><tr><td><table width="95%" border="0" align="center" cellpadding="0" cellspacing="0" style="max-width:670px;background:#fff;border-radius:3px;text-align:center;-webkit-box-shadow:0 6px 18px 0 rgba(0,0,0,.06);-moz-box-shadow:0 6px 18px 0 rgba(0,0,0,.06);box-shadow:0 6px 18px 0 rgba(0,0,0,.06)"><tr><td style="height:40px">&nbsp;</td></tr><tr><td style="padding:0 35px"><h1 style="color:#1e1e2d;font-weight:500;margin:0;font-size:32px;font-family:Rubik,sans-serif">Get started</h1><p style="font-size:15px;color:#455056;margin:8px 0 0;line-height:24px">Your Users Account has been Updated.<br><strong>Please Don&#39;t Share Your Password With Others.</strong>.</p><span style="display:inline-block;vertical-align:middle;margin:29px 0 26px;border-bottom:1px solid #cecece;width:100px"></span><p style="color:#455056;font-size:18px;line-height:20px;margin:0;font-weight:500"><strong style="display:block;font-size:13px;margin:0 0 4px;color:rgba(0,0,0,.64);font-weight:400">Username</strong>'.$email1.'<strong style="display:block;font-size:13px;margin:24px 0 4px 0;font-weight:400;color:rgba(0,0,0,.64)">Password</strong>'.$password.'</p><a href="https://henryclasses.com/home/login" style="background:#20e277;text-decoration:none!important;display:inline-block;font-weight:500;margin-top:24px;color:#fff;text-transform:uppercase;font-size:14px;padding:10px 24px;display:inline-block;border-radius:50px">Login to your Account</a></td></tr><tr><td style="height:40px">&nbsp;</td></tr></table></td></tr><tr><td style="height:20px">&nbsp;</td></tr><tr><td style="height:80px">&nbsp;</td></tr></table></td></tr></table></body></html>';
        
        // echo "<pre>";
        // print_r($usersData);
        // die();
		$this->email->from('support@henryclasses.com', 'Henry classes');
		$this->email->to($email1);
		$this->email->subject('Reset your password & UserId');
		$this->email->message($message);
		$sent=$this->email->send();
// 		echo $this->email->print_debugger();

        // echo "<pre>";
        // print_r($this->email->print_debugger());
        // die();
        $this->session->set_flashdata('success', 'Password has been send Your Registered Email Id Check Inbox or Spam Folder !');   
		return redirect('/home/login','refresh');
	    
	}
	public function blog()
	{
	    if(isset($_SESSION['adminname']))
	    {
    	    $this->load->view('admin/common/header');
    		$this->load->view('admin/blog',$data);
    		$this->load->view('admin/common/footer');
	    }else
	    {
	        $this->load->view('admin/common/header');
    		$this->load->view('admin/login');
    		// $this->load->view('admin/common/footer');
	    }
	}
	function uploadblog(){
		$getid=$this->db->query("select max(Id) as id from blog")->result_array();
		if($getid[0]["id"]=='')
		{
            $getid[0]["id"]= 1;
            $roll=$getid[0]["id"];
		}
    	else{
    	$roll=$getid[0]["id"]+1;
		}          
		move_uploaded_file($_FILES['upload']['tmp_name'],'upload/blog/'.$roll.'.png');
	}

	function postblog()
	{
		extract($_POST);
		$getid=$this->db->query("select max(Id) as id from blog")->result_array();
		if($getid[0]["id"]=='')
		{
            $getid[0]["id"]= 1;
            $roll=$getid[0]["id"];
		}
    	else{
    		$roll=$getid[0]["id"]+1;
		}  
		move_uploaded_file($_FILES['image']['tmp_name'],'upload/blog/'.$roll.'.png');
	    $image ='upload/blog/'.$roll.'.png';
      
			$data['name'] = $_POST['title'];
	    	$data['image'] = $image;
	    	$data['short_description'] = $_POST['shortDescription'];
	    	$data['paragraph'] = $_POST['description'];
	    	$data['slug'] = $_POST['slug'];
			$insert= $this->db->insert('blog',$data);
	        return redirect('admin/blog','refresh');
	    	
	    }
	function manage_candedate()
	{
	    if(isset($_SESSION['adminname']))
	    {
    	    $this->load->view('admin/common/header');
    		$this->load->view('admin/manage_candedate');
    		$this->load->view('admin/common/footer');
	    }else
	    {
	        $this->load->view('admin/common/header');
    		$this->load->view('admin/login');
    		$this->load->view('admin/common/footer');
	    }
	}
	function Candedate_details($id)
	{
	    if(isset($_SESSION['adminname']))
	    {
	    	$data['details'] = $this->db->query('select * from candedate_details where id='.$id)->result_array();
    	    
    	    $this->load->view('admin/common/header');
    		$this->load->view('admin/Candedate_details',$data);
    		$this->load->view('admin/common/footer');
	    }else
	    {
	        $this->load->view('admin/common/header');
    		$this->load->view('admin/login');
    		$this->load->view('admin/common/footer');
	    }
	}
	function form()
	{
	    if(isset($_SESSION['adminname']))
	    {
	    	
    	    $this->load->view('admin/common/header');
    		$this->load->view('admin/form_tag');
    		$this->load->view('admin/common/footer');
	    }else
	    {
	        $this->load->view('admin/common/header');
    		$this->load->view('admin/login');
    		$this->load->view('admin/common/footer');
	    }
	}
	public function updateform()
	{
		extract($_POST);
		$insertdata = array(
    	   'heading'=>$_POST['heading'],
    	   'exam_form_title'=>$_POST['title'],
    	   );
   	        $intdata =$this->db->update('exam_from',$insertdata);
   	        if($intdata)
    	       	{
    	        $response = array(
    	            'status' => 'success'
    	        );
   	    	}else{
        	    $response = array(
        	        'status' => 'error',
        	        'message' => 'Something Went Worng.',);
        	}
    	    echo json_encode($response);
	}
	function manage_blog()
	{
	    if(isset($_SESSION['adminname']))
	    {
	        $blog= $this->db->query('select * from blog')->result_array();
	    	
	    	
	    	foreach ($blog as $b)
	    	{
	    	    if($b['slug']=='')
    	    	{
    	    	    $this->db->where('id',$b['id'])->update('blog',['slug' => str_replace(' ','-',$b['name'])]);
    	    	    
    	    	}
    	    	
	    	}
	    	
    	    $this->load->view('admin/common/header');
    		$this->load->view('admin/manage_blog');
    		$this->load->view('admin/common/footer');
	    }else
	    {
	        $this->load->view('admin/common/header');
    		$this->load->view('admin/login');
    		$this->load->view('admin/common/footer');
	    }
	}
	function view_details($slug)
	{
	    if(isset($_SESSION['adminname']))
	    {
	    	$data['blog'] = $this->db->query('select * from blog where slug="'.$slug.'"')->result_array();
	    	
	    	
	    
    	    $this->load->view('admin/common/header');
    		$this->load->view('admin/view_detail',$data);
    		$this->load->view('admin/common/footer');
	    }else
	    {
	        $this->load->view('admin/common/header');
    		$this->load->view('admin/login');
    		$this->load->view('admin/common/footer');
	    }
	}
	function editblog($id)
	{
	    if(isset($_SESSION['adminname']))
	    {
	    	$data['blog'] = $this->db->query('select * from blog where id='.$id)->result_array();
    	    $this->load->view('admin/common/header');
    		$this->load->view('admin/edit_blog',$data);
    		$this->load->view('admin/common/footer');
	    }else
	    {
	        $this->load->view('admin/common/header');
    		$this->load->view('admin/login');
    		$this->load->view('admin/common/footer');
	    }
	}
	function updateblog($id)
	{
		extract($_POST);
			$image ='upload/blog/'.$id.'.png';
		if ($_POST['image']=='') {
			$image ='upload/blog/'.$id.'.png';
		}else{
		move_uploaded_file($_FILES['image']['tmp_name'],'upload/blog/'.$id.'.png');
	    $image ='upload/blog/'.$id.'.png';
      	}

			$data['name'] = $_POST['title'];
	    	$data['image'] = $image;
	    	$data['short_description'] = $_POST['shortDescription'];
	    	$data['paragraph'] = $_POST['description'];
	    	$data['slug'] = $_POST['slug'];
	    	$this->db->where('id',$id);
			$insert= $this->db->update('blog',$data);
	    	if($insert)
        	{
        		$res = array("status" => "success");
        	}
        	else
        	{
        		$res = array("status" => "failed");
        	}
        echo json_encode($res);
	}
	function deleteblog()
	{
	    extract($_POST);
        $delcont = $this->db->query("DELETE  FROM blog WHERE id='$id'");
        if($delcont)
        {
            $res = array("res" => "success");
        }
        else
        {
        	$res = array("res" => "failed");
        }
        
        
        	echo json_encode($res);
	}
	function updateblogStatus()
	{
	    $this->db->query('update blog set status="'.$_POST['status'].'" where id='.$_POST['id']);
	    echo json_encode(array('res'=>'success'));
	}
	function password()
	{
	    if(isset($_SESSION['adminname']))
	    {
    	    $this->load->view('admin/common/header');
    		$this->load->view('admin/admin_password');
    		$this->load->view('admin/common/footer');
	    }else
	    {
	        $this->load->view('admin/common/header');
    		$this->load->view('admin/login');
    		$this->load->view('admin/common/footer');
	    }
	}
	function updateAdmin()
	{
		extract($_POST);
			$data['email'] = $_POST['userid'];
	    	$data['password'] = $_POST['password'];
	    	$insert= $this->db->update('admin',$data);
	    	if($insert)
        	{
        		$res = array("status" => "success");
        	}
        	else
        	{
        		$res = array("status" => "failed");
        	}
        echo json_encode($res);
	}
	function advertisement()
	{
	    if(isset($_SESSION['adminname']))
	    {
    	    $this->load->view('admin/common/header');
    		$this->load->view('admin/advertisement');
    		$this->load->view('admin/common/footer');
	    }else
	    {
	        $this->load->view('admin/common/header');
    		$this->load->view('admin/login');
    		$this->load->view('admin/common/footer');
	    }
	}
	function postadvertisement()
	{
		extract($_POST);
	    $getid=$this->db->query("select max(id) as id from pop_up")->result_array();
        if($getid[0]["id"]=='')
        {
            $getid[0]["id"]= 1;
            $roll=$getid[0]["id"];
        }else{
            $roll=$getid[0]["id"]+1;
        }
        if ($_POST['image']!=" ") {
        move_uploaded_file($_FILES['image']['tmp_name'],'upload/poster/'.$roll.'.png');
        }
        $path="upload/poster/".$roll.".png";
        $insertdata = array(
    		'url' => $_POST['url'],
    		'images'=>$path,
    	);
    	$delpoli= $this->db->update('pop_up',$insertdata);
    	if($delpoli)
        {
        	$res = array("status" => "success");
        }else{
        	$res = array("status" => "failed");
        }	    
	    echo json_encode($res);
	}
	function updatepopupStatus()
	{
	    $this->db->query('update pop_up set status="'.$_POST['status'].'" where id='.$_POST['id']);
	    echo json_encode(array('res'=>'success'));
	}
	function forgot_password()
	{
	    if(isset($_SESSION['adminname']))
	    {
    	    $this->load->view('admin/common/header');
    		$this->load->view('admin/forgot_password');
    		$this->load->view('admin/common/footer');
	    }else
	    {
	        $this->load->view('admin/common/header');
    		$this->load->view('admin/forgot_password');
    		$this->load->view('admin/common/footer');
	    }
	}
	function sendPassword()
	{
		$newpassword = rand(1000,9999);
		$newpassword = 7268;
		$data['password'] =$newpassword;
	    $insert= $this->db->update('admin',$data);
	    	
		$admin = $this->db->query('select * from admin')->result_array();
		$this->load->library('email');
	    $email= $admin[0]['email'];
	    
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
		$this->email->to($email);
		$this->email->subject('Password Change');
		$this->email->message('New Password '.$newpassword.'  Dont Share this Password ');
		$sent=$this->email->send();
// 		echo $this->email->print_debugger();
// 		die();
		return redirect('admin/','refresh');
	    
	}

	public function scholarship()
	{
		if(isset($_SESSION['adminname']))
	    {
			if(count($_POST)>0)
			{
			    $sch_id='SCH'.rand(20000,99999);
			    
				if(isset($_POST['create_btn']))
				{
					$curr_d_time=str_replace('T',' ',$_POST['sch_st_time']);
					$exam_date=date('Y-m-d',strtotime($curr_d_time));
					$data['name'] = $name=$_POST['sch_name'];
					$data['exam_date'] = $exam_date;
					$data['no_ques'] = $_POST['sch_no_ques'];
					$data['negative_mark'] = $_POST['negative_mark'];
					$data['question_mark'] = $_POST['question_mark'];
					$data['exam_date_time'] = $curr_d_time ;
					$data['exam_duration'] = $_POST['exam_duration']??122;
					$data['timer_type'] = $_POST['timer_type']??'total';
					$data['scholar_id'] = $sch_id;		
					
					$sch_name= $this->db->query("select * from scholarship_tests where name ='$name'")->result_array();
					if(count($sch_name)>0)
					{
					    $response = array(
					        'status' => 'error',
					        'msg' => 'This Scholarship Test [ '.$name.' ] Already Exist !'
					    );
						echo json_encode($response);
					}
					else
					{
						$insert= $this->db->insert('scholarship_tests',$data);
						$response = array(
					        'status' => 'success',
					    );
					    
				    	$all_user = $this->db->query('select * from users ')->result_array();
        				foreach($all_user as $user)
        				{
        				    $uid=$user['Id'];
        				    $url='apply/scholarship-test-apply-list';
                            $noti_mess='New Scholarship - <i> '.$_POST['sch_name'].' </i> Announced ';
                            $this->std_noti_save($uid,$url,$noti_mess);
        				}
						echo json_encode($response);
					}
					
				}
				if(isset($_POST['ques_btn']))
				{
				    // echo "<pre>";
				    // print_r($_POST);
				    // die();
				    try{
				        $sch_sub_id=explode('$$',$_POST['sch_subject_id']);
    					$sch_chap_id=explode('$$',$_POST['sch_chapter_id']);
    					$this->session->set_flashdata('chap_name', $sch_chap_id[1]??'');
    					$this->session->set_flashdata('chap_id', $sch_chap_id[0]??0);
    					$this->session->set_flashdata('sub_id', $sch_sub_id[0]??0);
    					foreach ($_POST['ques'] as $k => $q) 
    					{
    						
    						
    						$myObj = new stdClass();
    						$myObj->opt1 = ($_POST['opt1'][$k]!='') ? $_POST['opt1'][$k] : rand(10,20);
    						$myObj->opt2 = ($_POST['opt2'][$k]!='') ? $_POST['opt2'][$k] : rand(10,20);
    						$myObj->opt3 = ($_POST['opt3'][$k]!='') ? $_POST['opt3'][$k] : rand(10,20);
    						$myObj->opt4 = ($_POST['opt4'][$k]!='') ? $_POST['opt4'][$k] : rand(10,20);
    						$myOPT = json_encode($myObj);
    	
    						$data['question_name'] = $q;
    						$data['scholar_id'] = '000000';
    						$data['options_name'] = $myOPT;
    						$data['answer'] = $_POST['ans'][$k]??'opt1';
    						$data['solutions']	= $_POST['solu'][$k]??'';
    						$data['write_type_src']='written';
    						$data['subject_id']=$sch_sub_id[0]??0;
    						$data['chapter_id']=$sch_chap_id[0]??0;
    						$data['subject_name']=$sch_sub_id[1]??'';
    						$data['chapter_name']=$sch_chap_id[1]??'';
    
    						
    						try {
    							if($q!='')
    							{
    								$insert= $this->db->insert('scholarship_tests_ques',$data);
    							}
    							
    							//print_r($sch_sub_id);
    						} catch (\Throwable $e) {
    							echo  $e->getMessage();
    							die();
    						}
    					
    					}
    					$this->session->set_flashdata('success', 'Scholarship Test Questions Created Successfully !');   
    					//die();
				    }catch(\Throwable $e)
				    {
				        echo $e;
				        die();
				    }
				
				}
				if(isset($_POST['create_question_ids']))
				{
					//echo "<pre>";
					if($_POST['question_ids']=="")
					{
						$this->session->set_flashdata('error', 'Select Some Questions !');
						redirect($_SERVER['HTTP_REFERER'], 'refresh');
						die();
					}
					$sch_id=$_POST['ass_sch_id']??'00000000'; 
					$sch_exam_date=$this->db->query("select * from scholarship_tests where status =1 and scholar_id='$sch_id'")->result_array();

					$data_up['exam_timer_type'] = $_POST['subject_wise_time']??'';
					
					$this->db->where('id', $sch_exam_date[0]['id']);
					$insert= $this->db->update('scholarship_tests',$data_up);
					
					$ques_ids=str_replace('ques_id','',$_POST['question_ids']);
					$data['scholar_id']=$_POST['ass_sch_id']??'00000000';                    
                    $data['question_ids']=$ques_ids??'';
					
                    $data['exam_date']=$sch_exam_date[0]['exam_date']??date('Y-m-d');
                    $insert= $this->db->insert('scholarship_tests_ques_assign',$data);
					$this->session->set_flashdata('success', 'Question Assigned In Scholarship Test Successfully !');
					redirect($_SERVER['HTTP_REFERER'], 'refresh');
					die();
				}
				//echo $_SERVER['HTTP_REFERER'];
				redirect('admin/scholarship-question', 'refresh');
				//print_r($insert);
				die();
			}
    	    $this->load->view('admin/common/header');
    		$this->load->view('admin/create_scholarship');
    		$this->load->view('admin/common/footer');
	    }
        else
	    {
	        $this->load->view('admin/common/header');
    		$this->load->view('admin/login');
    		$this->load->view('admin/common/footer');
	    }
	}

	public function manage_scholarship()
	{
		if(isset($_SESSION['adminname']))
		{
			if(isset($_POST['update_btn']))
			{
				//print_r($_POST);
				$qid=$this->uri->segment(3);
				$curr_d_time=str_replace('T',' ',$_POST['sch_st_time']);
				$exam_date=date('Y-m-d',strtotime($curr_d_time));
				$data['name'] = $_POST['sch_name'];
				$data['exam_date'] = $exam_date;
				$data['exam_date_time'] = $curr_d_time ;
				$data['exam_duration'] = $_POST['exam_duration']??122;
				$data['timer_type'] = $_POST['timer_type']??'total';
				$data['no_ques']=$_POST['sch_no_ques']??0;
				$this->db->where('id', $qid);
				$insert= $this->db->update('scholarship_tests',$data);
				$this->session->set_flashdata('success', 'Scholarship Test Details Updated Successfully !');
				
				$all_user = $this->db->query('select * from users ')->result_array();
				foreach($all_user as $user)
				{
				    $uid=$user['Id'];
				    $url='apply/scholarship-test-apply-list';
                    $noti_mess=' Scholarship <i> '.$_POST['sch_name'].' </i> Details Updated  ';
                    $this->std_noti_save($uid,$url,$noti_mess);
				}
				
				return redirect($_SERVER['HTTP_REFERER'], 'refresh');
				die();
			}
			$this->load->view('admin/common/header');
    		$this->load->view('admin/manage_scholarship');
    		$this->load->view('admin/common/footer');
	    }
        else
	    {
	        $this->load->view('admin/common/header');
    		$this->load->view('admin/login');
    		$this->load->view('admin/common/footer');
		}
	}
	public function manage_questions()
	{
		if(isset($_SESSION['adminname']))
		{
			if(isset($_POST['ques_btn_edit']))
			{
				// echo "<pre>";
				// print_r($_POST);
				// die();
				foreach ($_POST['ques'] as $k => $q) 
				{
					
					
					$myObj = new stdClass();
					$myObj->opt1 = ($_POST['opt1'][$k]!='') ? $_POST['opt1'][$k] : rand(10,20);
					$myObj->opt2 = ($_POST['opt2'][$k]!='') ? $_POST['opt2'][$k] : rand(10,20);
					$myObj->opt3 = ($_POST['opt3'][$k]!='') ? $_POST['opt3'][$k] : rand(10,20);
					$myObj->opt4 = ($_POST['opt4'][$k]!='') ? $_POST['opt4'][$k] : rand(10,20);
					$myOPT = json_encode($myObj);

					$data['question_name'] = $q;
					$data['scholar_id'] = '000000';
					$data['options_name'] = $myOPT;
					$data['answer'] = $_POST['ans'][$k]??'opt1';
					$data['solutions']	= $_POST['solu'][$k]??'';
					// $data['write_type_src']='written';
					$qid=$this->uri->segment(3);
					if($q!='')
					{
						$this->db->where('id', $qid);
						$insert= $this->db->update('scholarship_tests_ques',$data);
					}
					
				}
				$this->session->set_flashdata('success', 'Question Updated Successfully !');
				return redirect($_SERVER['HTTP_REFERER'], 'refresh');
				die();
			}
			$this->load->view('admin/common/header');
    		$this->load->view('admin/manage_questions');
    		$this->load->view('admin/common/footer');
	    }
        else
	    {
	        $this->load->view('admin/common/header');
    		$this->load->view('admin/login');
    		$this->load->view('admin/common/footer');
		}
	}
	public function scholarship_subject_chapter()
	{
		if(isset($_SESSION['adminname']))
		{
			if(count($_POST)>0)
			{
				if(isset($_POST['sub_create']))
				{
					$name=ucwords($_POST['subject_name']);
					$data['name'] = $name;
					$sch_name= $this->db->query("select * from sch_subject where name ='$name'")->result_array();
					if(count($sch_name)>0)
					{
						$this->session->set_flashdata('error', ' Subject Already Exist !');
						redirect($_SERVER['HTTP_REFERER'], 'refresh');
						die();
					}				
					$insert= $this->db->insert('sch_subject',$data);
					$this->session->set_flashdata('success', ' Subject Create Successfully !');
				}
				if(isset($_POST['chap_create']))
				{
					
					$name=ucwords($_POST['chapter_name']);
					$data['subject_id'] = $sid=$_POST['sch_subject_id'];
					$data['name'] = $name;
					$sch_name= $this->db->query("select * from sch_chapter where subject_id='$sid' and name ='$name'")->result_array();
					if(count($sch_name)>0)
					{
						$this->session->set_flashdata('error', ' Chapetr Name Already Exist !');
						redirect($_SERVER['HTTP_REFERER'], 'refresh');
						die();
					}				
					
									
					$insert= $this->db->insert('sch_chapter',$data);
					$this->session->set_flashdata('success', ' Chapter Create Successfully !');
				}
				redirect($_SERVER['HTTP_REFERER'], 'refresh');
				die();
			}
			$this->load->view('admin/common/header');
    		$this->load->view('admin/create_scholarship_subject_chapter');
    		$this->load->view('admin/common/footer');
		}
		else
	    {
	        $this->load->view('admin/common/header');
    		$this->load->view('admin/login');
    		$this->load->view('admin/common/footer');
	    }
	}
	public function read_word_ques()
	{
		
		
		//echo $w_dir=base_url().'word_ques/';
		if (!is_dir('word_ques')) 
		{
			mkdir('word_ques', 0755, TRUE);
			//echo "yes c";
		}
		// echo "<pre>";
		// print_r($_FILES);
		if($_FILES['word_up_file']['name']=='')
		{
			$this->session->set_flashdata('error', 'Please Upload Word File !');
			redirect('admin/scholarship', 'refresh');
			die();
		}
		else
		{
			$filename=time().$_FILES['word_up_file']['name'];
			move_uploaded_file($_FILES['word_up_file']['tmp_name'],'word_ques/'.$filename);
		}
		//die();
		try 
		{
			$random_name = $filename;
			$contents = \PhpOffice\PhpWord\IOFactory::load('word_ques/'.$random_name);
			echo "<pre>";
			//print_r($random_name);
			$contents1=json_decode(json_encode($contents),true);
			$sections = $contents->getSections();
			$elements = $sections[0]->getElements();
			//$sub_elements=$elements[0]->getElements();
			//print_r($elements);
			// die();
			foreach ($elements as $key => $sub_elements) 
			{
				if($sub_elements->getText())
				{
					$all_ques=$all_ques.$sub_elements->getText();
				}
				
			}
			
			//print_r($all_ques);
		} 
		catch (\Throwable $e) 
		{
			
			echo $e->getMessage();
			die();
		}
		//die();
		$all_ques1=explode('-$-',$all_ques);
		$sch_sub_id=explode('$$',$_POST['sch_subject_id']);
		$sch_chap_id=explode('$$',$_POST['sch_chapter_id']);
		// print_r($sch_sub_id);
		// print_r($sch_chap_id);
		// die();
		foreach ($all_ques1 as $key => $q) 
		{
			$q_a=explode('?',$q);	
			$options=explode(';',$q_a[1]);	
			//print_r(count($options));
			$myObj = new stdClass();
			if(count($options)>4)
			{
				$myObj->opt1 = ($options[0]!='') ? $options[0] : rand(10,20);
				$myObj->opt2 = ($options[1]!='') ? $options[1] : rand(10,20);
				$myObj->opt3 = ($options[2]!='') ? $options[2] : rand(10,20);
				$myObj->opt4 = ($options[3]!='') ? $options[3] : rand(10,20);
			}
			else
			{
				$myObj->opt1 =rand(10,20);
				$myObj->opt2 =  rand(10,20);
				$myObj->opt3 =  rand(10,20);
				$myObj->opt4 =  rand(10,20);
			}
			
			$myOPT = json_encode($myObj);

			//print_r($myOPT);
			$data['question_name'] = $q_a[0];
			$data['scholar_id'] = $sch_id??'00000000';
			$data['options_name'] = $myOPT;
			$data['answer'] = $options[4]??'opt1';
			$data['write_type_src']='Word_file';
			$data['subject_id']=$sch_sub_id[0]??0;
			$data['chapter_id']=$sch_chap_id[0]??0;
			$data['subject_name']=$sch_sub_id[1]??'';
			$data['chapter_name']=$sch_chap_id[1]??'';
			$insert= $this->db->insert('scholarship_tests_ques',$data);

		}
		$this->session->set_flashdata('success', '( '.count($all_ques1).' - Questions ) Created Successfully !');
		redirect('admin/scholarship-question', 'refresh');
		die();

	}

	public function add_instruction_exam()
	{
		if(isset($_SESSION['adminname']))
		{
			if(count($_POST)>0)
			{
				// print_r($_POST);
				// die();
				$qid=$_POST['ass_scholar_id'];
				$data['instructions']=$_POST['instructions']??'No Instructions';
				$this->db->where('id', $qid);
				$insert= $this->db->update('scholarship_tests',$data);
				$this->session->set_flashdata('success', 'Instructions Add Successfully !');
				return redirect($_SERVER['HTTP_REFERER'], 'refresh');
				die();
			}
			$data['name']='s';
			$this->load->view('admin/common/header');
    		$this->load->view('admin/add_exam_ins',$data);
    		$this->load->view('admin/common/footer');
		}
		else
	    {
	        $this->load->view('admin/common/header');
    		$this->load->view('admin/login');
    		$this->load->view('admin/common/footer');
		}
	}
	public function home_page_slider()
	{
	    if(isset($_SESSION['adminname']))
	    {
	        $getchanges= $this->db->query('select *from home_page_slider')->result_array();
	        
	        if(isset($_GET['del_name']))
            {
                $d_name=$_GET['del_name'];
                
                $iname = str_replace($d_name,'',$getchanges[0]['images']);
                $iname=ltrim($iname, ',');
                $iname=rtrim($iname, ',');
                $data['images']=str_replace(',,','',$iname);
                
                $id=$getchanges[0]['id'];
                $this->db->where('id', $id);
			    $insert= $this->db->update('home_page_slider',$data);
                $this->session->set_flashdata('success', 'Slider Image Deleted !');
			    return redirect('admin/home_page_slider', 'refresh');
			    die();
            }
	        if(count($_POST)>0)
	        {
	           
	            $getchanges= $this->db->query('select *from home_page_slider')->result_array();
	            
	            
	            if(isset($_POST['content']))
	            {
	                $data['heading_1']=$_POST['heading1']??'N/A';
        			$data['para_1']=$_POST['pragraph1']??'N/A';
        			$data['btn_name']=$_POST['btn_name']??'N/A';
        			$mess='Content Added  Successfully !';
        			if(count($getchanges)>0)
        			{
        			    if($getchanges[0]['heading_1']!='')
        			    {
        			        $mess='Content Updated Successfully !';
        			    }
        			}
        			
	            }
	            if(isset($_POST['video']))
	            {
	                $data['v_heading']=$_POST['v_heading']??'';
        			$data['v_para']=$_POST['v_para']??'';
        			$data['v_link']=$_POST['v_link']??'';
        			$mess='Video Added Successfully !';
        			if(count($getchanges)>0)
        			{
        			    if($getchanges[0]['v_link']!='')
        			    {
        			        $mess='Video Updated Successfully !';
        			    }
        			}
	            }
	            if(isset($_POST['images']))
	            {
                   $img_name=[];
        			$mess='Sliders Add Successfully !';
        			for($i=0;$i<count($_FILES['bannerImages']['name']); $i++)
    	            {
    	               $temp=$_FILES['bannerImages']['tmp_name'][$i];
    	               $id='sl'.time().rand(20,99);
        			    $image="upload/heading1/".$id.".png";
        	            move_uploaded_file($temp,'upload/heading1/'.$id.'.png');
        	            array_push($img_name,$image);
    	            }
        			$data['images']=implode(",",$img_name);
        			if(count($getchanges)>0)
        			{
        			    if($getchanges[0]['images']!='')
        			    {
        			        $data['images']=$getchanges[0]['images'].','.implode(",",$img_name);
        			    }
        			}
        			
	            }
	            
	            if(count($getchanges)==0)
	            {
	                $insert= $this->db->insert('home_page_slider',$data);
	                //$this->session->set_flashdata('success', 'Add '.$mess);
	            }
	            else
	            {
	                $id=$getchanges[0]['id'];
	                $this->db->where('id', $id);
				    $insert= $this->db->update('home_page_slider',$data);
				    //$this->session->set_flashdata('success', 'Update '.$mess);
	            }
        	    $this->session->set_flashdata('success', $mess);
				return redirect('admin/home_page_slider', 'refresh');
	            
	            die();
	        }
	        
    	    $this->load->view('admin/common/header');
    		$this->load->view('admin/home_page_slider');
    		$this->load->view('admin/common/footer');
	    }
	    else
	    {
	        $this->load->view('admin/common/header');
    		$this->load->view('admin/login');
    		$this->load->view('admin/common/footer');
	    }
	}
	
	public function manage_join_shammtech_page()
	{
	    if(isset($_SESSION['adminname']))
	    {
	        $data['join_henry']= $this->db->query("select * from join_henry")->result_array();
	        if(count($_POST)>0)
	        {
	            
	            $this->db->query("TRUNCATE TABLE `join_henry`");
	            $data_in['title'] = $_POST['title'];
    	    	$data_in['facility'] = $_POST['des'];
    			$insert= $this->db->insert('join_henry',$data_in);
    			$this->session->set_flashdata('success', ' Details Save Successfully !');
		        redirect('admin/manage_join_henry_page', 'refresh');
	        }
	       // print_r( $join_henry[0]['title']);
	       // die();
	        $this->load->view('admin/common/header');
    		$this->load->view('admin/manage_join_henry_page',$data);
    		$this->load->view('admin/common/footer');
		}
		else
	    {
	        $this->load->view('admin/common/header');
    		$this->load->view('admin/login');
    		$this->load->view('admin/common/footer');
		}
	}
	public function faqs_manage()
	{
	    if(isset($_SESSION['adminname']))
	    {
	        $data['p']='faqs';
	        if(isset($_POST['create_btn']))
			{
			    
				$data_in['answer'] = $ans=$_POST['answer']??'total';
				$data_in['question']=$ques=$_POST['question']??'A';
				$sid=$_POST['sid']??0;
				//print_r($data_in);
			    if($sid >0 &&  $_POST['btn_type']=='update')
			    {
			        $this->db->where('id', $sid);
				    $dtup= $this->db->update('faq_home',$data_in);
				    $this->session->set_flashdata('success', 'Faq update  Successfully !');
				    redirect('admin/faqs_manage', 'refresh');
			    }
				$sch_name= $this->db->query("select * from faq_home where question ='$ques'")->result_array();
				if(count($sch_name)>0)
				{
				   $this->session->set_flashdata('error', 'Faq Added  Successfully !');
				}
				else 
				{
					if($sid==0)
					{
					    $insert= $this->db->insert('faq_home',$data_in);
					
					$this->session->set_flashdata('success', 'Faq Added  Successfully !');
					}
				}
				  
			}
	        $this->load->view('admin/common/header');
    		$this->load->view('admin/faqs',$data);
    		$this->load->view('admin/common/footer');
		}
		else
	    {
	        $this->load->view('admin/common/header');
    		$this->load->view('admin/login');
    		$this->load->view('admin/common/footer');
		}
	}
	public function teachers_manage()
	{
	    if(isset($_SESSION['adminname']))
	    {
	        $data['p']='faqs';
	        if(isset($_POST['create_btn']))
			{
			    
				$data_in['name'] = $name=$_POST['name']??'--';
				$data_in['subject']=$subject=$_POST['subject']??'--';
				$data_in['qualification']=$_POST['qualification']??'--';
				$data_in['des']=$_POST['des']??'--';
				$sid=$_POST['sid']??0;
				//print_r($data_in);
				$roll='tch'.rand(10,99).time();
				if ($_FILES['image']!=" ") 
				{
                    move_uploaded_file($_FILES['image']['tmp_name'],'upload/teachers/'.$roll.'.png');
                    $data_in['img']='upload/teachers/'.$roll.'.png';
                }
                
			    if($sid >0 &&  $_POST['btn_type']=='update')
			    {
			        $this->db->where('id', $sid);
				    $dtup= $this->db->update('teachers',$data_in);
				    $this->session->set_flashdata('success', 'Teachers Deatils update  Successfully !');
				    redirect('admin/teachers_manage', 'refresh');
			    }
				$sch_name= $this->db->query("select * from teachers where name ='$ques'")->result_array();
				if(count($sch_name)>0)
				{
				   $this->session->set_flashdata('error', 'Teachers Details Already exist !');
				}
				else 
				{
					if($sid==0)
					{
                        $insert= $this->db->insert('teachers',$data_in);
                        
                        $this->session->set_flashdata('success', 'Teachers Details Added  Successfully !');
                        redirect('admin/teachers_manage', 'refresh');
					}
				}
				  
			}
	        $this->load->view('admin/common/header');
    		$this->load->view('admin/teachers',$data);
    		$this->load->view('admin/common/footer');
		}
		else
	    {
	        $this->load->view('admin/common/header');
    		$this->load->view('admin/login');
    		$this->load->view('admin/common/footer');
		}
	}
	public function student_enqury_list()
	{
	    if(isset($_SESSION['adminname']))
	    {
	       // $data['student_enquiry']= $this->db->query("select * from student_enquiry")->result_array();
	        $data['student_enquiry']= $this->db->query("select * from admission_students order By id DESC")->result_array();
	        $this->db->query("UPDATE `admission_students` SET `noti_view`= 1 WHERE id > 0");
	        $this->load->view('admin/common/header');
    		$this->load->view('admin/student_enqury_list',$data);
    		$this->load->view('admin/common/footer');
		}
		else
	    {
	        $this->load->view('admin/common/header');
    		$this->load->view('admin/login');
    		$this->load->view('admin/common/footer');
		}
	}
	public function today_student_enqury_list()
	{
	    if(isset($_SESSION['adminname']))
	    {
	       // $data['student_enquiry']= $this->db->query("select * from student_enquiry")->result_array();
	       $today=date('Y-m-d');
	        $data['student_enquiry']= $this->db->query("select * from admission_students where admission_date='$today'")->result_array();
	        $this->db->query("UPDATE `admission_students` SET `noti_view`= 1 WHERE id > 0");
	        $this->load->view('admin/common/header');
    		$this->load->view('admin/student_enqury_list',$data);
    		$this->load->view('admin/common/footer');
		}
		else
	    {
	        $this->load->view('admin/common/header');
    		$this->load->view('admin/login');
    		$this->load->view('admin/common/footer');
		}
	}
	
	
	public function dtp()
	{
	    if(isset($_SESSION['adminname']))
	    {
	       // $data['student_enquiry']= $this->db->query("select * from student_enquiry")->result_array();
	        if(count($_POST))
	        {
	            if(isset($_POST['create_btn']))
				{
				    $dtp_id='DTP'.rand(30000,99999);
					$curr_d_time=str_replace('T',' ',$_POST['sch_st_time']);
					$exam_date=date('Y-m-d',strtotime($curr_d_time));
					$data['name'] = $name=$_POST['sch_name'];
					$data['exam_date'] = $exam_date;
					$data['no_ques'] = $_POST['sch_no_ques'];
					$data['negative_mark'] = $_POST['negative_mark'];
					$data['question_mark'] = $_POST['question_mark'];
					$data['exam_date_time'] = $curr_d_time ;
					$data['exam_duration'] = $_POST['exam_duration']??122;
					$data['timer_type'] = $_POST['timer_type']??'total';
					$data['ass_ques_type']=$_POST['ass_ques_type']??'A';
					$data['dtp_id'] = $dtp_id;		
					
					$sch_name= $this->db->query("select * from dtp_tests where name ='$name'")->result_array();
					if(count($sch_name)>0)
					{
					    $response = array(
					        'status' => 'error',
					        'msg' => 'This Daily Practice Test [ '.$name.' ] Already Exist !'
					    );
						echo json_encode($response);
					}
					else
					{
						$insert= $this->db->insert('dtp_tests',$data);
						$response = array(
					        'status' => 'success',
					    );
						echo json_encode($response);
					}
					die();
				}
				
				if(isset($_POST['dtp_ques_btn']))
				{
				    // echo "<pre>";
				    // print_r($_POST);
				    // die();
				    try{
				        $sub_id=$_POST['subject_id'];
    					$chap_id=$_POST['chapter_id'];
    					$vvt =$_POST['varient_value']??0;
    					
    					$sub_info=$this->db->query("select * from books where Id=".$sub_id)->result_array();
    					$ch_info=$this->db->query("select * from lessons where Id=".$chap_id)->result_array();
    					
    					foreach ($_POST['ques'] as $k => $q) 
    					{
    						
    						
    						$myObj = new stdClass();
    						$myObj->opt1 = ($_POST['opt1'][$k]!='') ? $_POST['opt1'][$k] : rand(10,20);
    						$myObj->opt2 = ($_POST['opt2'][$k]!='') ? $_POST['opt2'][$k] : rand(10,20);
    						$myObj->opt3 = ($_POST['opt3'][$k]!='') ? $_POST['opt3'][$k] : rand(10,20);
    						$myObj->opt4 = ($_POST['opt4'][$k]!='') ? $_POST['opt4'][$k] : rand(10,20);
    						//$myOPT = json_encode($myObj);
    	
    						$data['question_name'] = $q;
    						$data['course_cat_id'] = $_POST['course_cat_id'];
    						$data['course_id'] = $_POST['course_id'];
    						$data['varient_type_id'] = $_POST['varient_type'];
    						$data['varient_value'] = $_POST['varient_value'];
    						
    						if($vvt=='text')
                			{
                			    $data['answer'] = $_POST['solu'][$k]??'';
    						    $data['solutions']	= $_POST['solu'][$k]??'';
                			    
                			    $myObj->opt1 ='none';
                				$myObj->opt2 =  'none';
                				$myObj->opt3 =  'none';
                				$myObj->opt4 =  'none';
                			}
                			else
                			{
                			    $data['answer'] = $_POST['ans'][$k]??'opt1';
    						    $data['solutions']	= $_POST['solu'][$k]??'';
                			}
                            $myOPT = json_encode($myObj);
    						$data['options_name'] = $myOPT;
    						
    						$data['write_type_src']='written';
    						$data['subject_id']=$sub_info[0]['Id']??0;
    						$data['chapter_id']=$ch_info[0]['Id']??0;
    						$data['subject_name']=$sub_info[0]['bookName']??'';
    						$data['chapter_name']=$ch_info[0]['lessonName']??'';
    
    						
    						try {
    							if($q!='')
    							{
    								$insert= $this->db->insert('dtp_test_ques',$data);
    							}
    							
    							//print_r($sch_sub_id);
    						} catch (\Throwable $e) {
    							echo  $e->getMessage();
    							die();
    						}
    					
    					}
    					$this->session->set_flashdata('success', 'DPT Questions Created Successfully !');  
    					
    					$ccid=$_POST['course_cat_id'];
                        $cid=$_POST['course_id'] ;
                        $subid =$_POST['subject_id'];
                        $chapid=$_POST['chapter_id'] ;
                        $vtid=$_POST['varient_type'];
                        $vvt =$_POST['varient_value'];
    					redirect('admin/dtp?ccid='.$ccid.'&cid='.$cid.'&subid='.$subid.'&chapid='.$chapid.'&vtid='.$vtid.'&vvt='.$vvt, 'refresh');
    					//die();
				    }catch(\Throwable $e)
				    {
				        echo $e;
				        die();
				    }
				
	            }
				
	        }	
            $this->load->view('admin/common/header');
    		//$this->load->view('admin/dtp/create_daily_test',$data);
    		$this->load->view('admin/dtp/create_question_dtp_test',$data);
    		
    		$this->load->view('admin/common/footer');
		}
        else
	    {
	        $this->load->view('admin/common/header');
    		$this->load->view('admin/login');
    		$this->load->view('admin/common/footer');
	    }
	    
	}
	
	public function dtp_create_exam()
	{
	    if(isset($_SESSION['adminname']))
	    {
	       // $data['student_enquiry']= $this->db->query("select * from student_enquiry")->result_array();
	        if(count($_POST))
	        {
	           // echo "<pre>";
	           // prinr_r($_POST);
	           // //print_r(implode(" ",$_POST['mandate_ques']??['0']));
	           // die();
	            if(isset($_POST['create_btn']))
				{
				    $dtp_id='DTP'.rand(30000,99999);
					$curr_d_time=str_replace('T',' ',$_POST['sch_st_time']);
					$exam_date=date('Y-m-d',strtotime($curr_d_time));
					$data['name'] = $name=$_POST['sch_name'];
					$data['exam_date'] = $exam_date;
					$data['no_ques'] = $_POST['sch_no_ques'];
					$data['course_id'] =$cid= $_POST['course_id']??0;
					$data['negative_mark'] = $_POST['negative_mark'];
					$data['question_mark'] = $_POST['question_mark'];
					$data['exam_date_time'] = $curr_d_time ;
					$data['exam_duration'] = $_POST['exam_duration']??122;
					$data['timer_type'] = $_POST['timer_type']??'total';
					$data['ass_ques_type']=$_POST['ass_ques_type']??'A';
					$data['section']=$_POST['section']??'A';
					$data['mandate_ques']=implode(",",$_POST['mandate_ques']??['0,0,0']);
					$data['non_mandate_ques']=implode(",",$_POST['non_mandate_ques']??['0,0,0']);
					$data['dtp_id'] = $dtp_id;		
					
					$sch_name= $this->db->query("select * from dtp_tests where name ='$name'")->result_array();
					if(count($sch_name)>0)
					{
					    $response = array(
					        'status' => 'error',
					        'msg' => 'This Daily Practice Test [ '.$name.' ] Already Exist !'
					    );
						echo json_encode($response);
					}
					else
					{
						$insert= $this->db->insert('dtp_tests',$data);
						
						$all_user = $this->db->query("select * from users  where class='$cid'")->result_array();
        				foreach($all_user as $user)
        				{
        				    
        				    $uid=$user['Id'];
        				    $dtp_id=$dtp_id;
        				    $rlno=$dtp_id.$uid.rand(20000,999999);
        				    $apply_info= $this->db->query("select * from dpp_exam_apply where dtp_id='$dtp_id' and user_id ='$uid'")->result_array();
        				    if(count($apply_info)==0)
        				    {
                                $data_in['roll_no'] = $rlno;
                                $data_in['user_id'] = $uid;
                                $data_in['dtp_id'] = $dtp_id;
        				        $insert= $this->db->insert('dpp_exam_apply',$data_in);
        				    }
        				    else
        				    {
        				        $rlno=$apply_info[0]['roll_no'];
        				    }
        				    $url='home/dpp_exam_test/'.$dtp_id.'/'.$rlno;
                            $noti_mess=' New DPP Exam -  <i> '.$_POST['sch_name'].' </i> Created  ';
                            $this->std_noti_save($uid,$url,$noti_mess);
        				}
						$response = array(
					        'status' => 'success',
					    );
						echo json_encode($response);
					}
					die();
				}
				
				if(isset($_POST['dtp_ques_btn']))
				{
				    // echo "<pre>";
				    // print_r($_POST);
				    // die();
				    try{
				        $sub_id=$_POST['subject_id'];
    					$chap_id=$_POST['chapter_id'];
    					$sub_info=$this->db->query("select * from books where Id=".$sub_id)->result_array();
    					$ch_info=$this->db->query("select * from lessons where Id=".$chap_id)->result_array();
    					
    					foreach ($_POST['ques'] as $k => $q) 
    					{
    						
    						
    						$myObj = new stdClass();
    						$myObj->opt1 = ($_POST['opt1'][$k]!='') ? $_POST['opt1'][$k] : rand(10,20);
    						$myObj->opt2 = ($_POST['opt2'][$k]!='') ? $_POST['opt2'][$k] : rand(10,20);
    						$myObj->opt3 = ($_POST['opt3'][$k]!='') ? $_POST['opt3'][$k] : rand(10,20);
    						$myObj->opt4 = ($_POST['opt4'][$k]!='') ? $_POST['opt4'][$k] : rand(10,20);
    						$myOPT = json_encode($myObj);
    	
    						$data['question_name'] = $q;
    						$data['course_cat_id'] = $_POST['course_cat_id'];
    						$data['course_id'] = $_POST['course_id'];
    						$data['varient_type_id'] = $_POST['varient_type'];
    						$data['varient_value'] = $_POST['varient_value'];
    						$data['options_name'] = $myOPT;
    						$data['answer'] = $_POST['ans'][$k]??'opt1';
    						$data['solutions']	= $_POST['solu'][$k]??'';
    						$data['write_type_src']='written';
    						$data['subject_id']=$sub_info[0]['Id']??0;
    						$data['chapter_id']=$ch_info[0]['Id']??0;
    						$data['subject_name']=$sub_info[0]['bookName']??'';
    						$data['chapter_name']=$ch_info[0]['lessonName']??'';
    
    						
    						try {
    							if($q!='')
    							{
    								$insert= $this->db->insert('dtp_test_ques',$data);
    							}
    							
    							//print_r($sch_sub_id);
    						} catch (\Throwable $e) {
    							echo  $e->getMessage();
    							die();
    						}
    					
    					}
    					$this->session->set_flashdata('success', 'DPT Questions Created Successfully !');   
    					//die();
				    }catch(\Throwable $e)
				    {
				        echo $e;
				        die();
				    }
				
	            }
	            
	            if(isset($_POST['create_question_ids']))
				{
					//echo "<pre>";
					if($_POST['question_ids']=="")
					{
						$this->session->set_flashdata('error', 'Select Some Questions !');
						redirect($_SERVER['HTTP_REFERER'], 'refresh');
						die();
					}
					$sch_id=$_POST['ass_sch_id']??'00000000'; 
					$sch_exam_date=$this->db->query("select * from dtp_tests where status =1 and dtp_id='$sch_id'")->result_array();

					$data_up['exam_timer_type'] = $_POST['subject_wise_time']??'';
					
					$this->db->where('id', $sch_exam_date[0]['id']);
					$insert= $this->db->update('dtp_tests',$data_up);
					
					$ques_ids=str_replace('ques_id','',$_POST['question_ids']);
					$data['dtp_id']=$_POST['ass_sch_id']??'00000000'; 
					$data['section']=$_POST['txt_section_dpp']??'none'; 
                    $data['question_ids']=$ques_ids??'';
					
                    $data['exam_date']=$sch_exam_date[0]['exam_date']??date('Y-m-d');
                    $insert= $this->db->insert('dtp_test_ques_assign',$data);
					$this->session->set_flashdata('success', 'Question Assigned In DPP Test Successfully !');
					redirect($_SERVER['HTTP_REFERER'], 'refresh');
					die();
				}
				
	        }	
            $this->load->view('admin/common/header');
    		$this->load->view('admin/dtp/create_daily_test',$data);
    		//$this->load->view('admin/dtp/create_question_dtp_test',$data);
    		
    		$this->load->view('admin/common/footer');
		}
        else
	    {
	        $this->load->view('admin/common/header');
    		$this->load->view('admin/login');
    		$this->load->view('admin/common/footer');
	    }
	    
	}
	public function manage_dpp_list()
	{
		if(isset($_SESSION['adminname']))
		{
			if(isset($_POST['update_btn']))
			{
			 //   echo "<pre>";
				// print_r(array_sum($_POST['mandate_ques'])+array_sum($_POST['non_mandate_ques']));
				// die();
				$qid=$this->uri->segment(3);
				$dpp_ques_info= $this->db->query("select * from dtp_tests where id ='$qid'")->result_array();
				
				$curr_d_time=str_replace('T',' ',$_POST['sch_st_time']);
				$exam_date=date('Y-m-d',strtotime($curr_d_time));
				$data['name'] = $_POST['sch_name'];
				$data['exam_date'] = $exam_date;
				$data['exam_date_time'] = $curr_d_time ;
				$data['exam_duration'] = $_POST['exam_duration']??122;
				$data['timer_type'] = $_POST['timer_type']??'total';
				$data['no_ques']=(array_sum($_POST['mandate_ques'])+array_sum($_POST['non_mandate_ques']))??0;
				$data['section']=$_POST['section']??'A';
				$data['mandate_ques']=implode(",",$_POST['mandate_ques']??['0,0,0']);
				$data['non_mandate_ques']=implode(",",$_POST['non_mandate_ques']??['0,0,0']);
				
				$this->db->where('id', $qid);
				$insert= $this->db->update('dtp_tests',$data);
				$this->session->set_flashdata('success', 'DPP Exam Details Updated Successfully !');
				
				$dtp_id=$dpp_ques_info[0]['dtp_id'];
				$data_in['exam_date']=$sch_exam_date[0]['exam_date']??date('Y-m-d');
				
				$this->db->where('dtp_id', $dtp_id);
				$dtup= $this->db->update('dtp_test_ques_assign',$data_in);
                
                    
				$cid=$dpp_ques_info[0]['course_id']??0;
				$all_user = $this->db->query("select * from users  where class='$cid'")->result_array();
				foreach($all_user as $user)
				{
				    
				    $uid=$user['Id'];
				    $dtp_id=$dpp_ques_info[0]['dtp_id'];
				    $rlno=$dtp_id.$uid.rand(20000,999999);
				    $apply_info= $this->db->query("select * from dpp_exam_apply where dtp_id='$dtp_id' and user_id ='$uid'")->result_array();
				    if(count($apply_info)==0)
				    {
                        $data_in['roll_no'] = $rlno;
                        $data_in['user_id'] = $uid;
                        $data_in['dtp_id'] = $dpp_ques_info[0]['dtp_id'];
				        $insert= $this->db->insert('dpp_exam_apply',$data_in);
				    }
				    else
				    {
				        $rlno=$apply_info[0]['roll_no'];
				    }
				    $url='home/dpp_exam_test/'.$dpp_ques_info[0]['dtp_id'].'/'.$rlno;
                    $noti_mess=' DPP Exam -  <i> '.$_POST['sch_name'].' </i> Details Updated  ';
                    $this->std_noti_save($uid,$url,$noti_mess);
				}
				
				return redirect($_SERVER['HTTP_REFERER'], 'refresh');
				die();
			}
			$this->load->view('admin/common/header');
    		$this->load->view('admin/dtp/manage_dpp_list');
    		$this->load->view('admin/common/footer');
	    }
        else
	    {
	        $this->load->view('admin/common/header');
    		$this->load->view('admin/login');
    		$this->load->view('admin/common/footer');
		}
	}
	
	function updateBatchStatus()
	{
	    $this->db->query('update batches set status='.$_POST['status'].' where id='.$_POST['Id']);
	}
	
	function deleteBatch()
	{
	    $this->db->query('delete from batches where id='.$_POST['Id']);
	}
	
	public function dtp_varient_type()
	{
	    if(isset($_SESSION['adminname']))
	    {
	       if(count($_POST)>0)
	       {
	           if(isset($_POST['btn_update']))
	           {
	               $data['name']=$_POST['name'];
	               $data['positive_mark']=$_POST['p_mark'];
	               $data['negative_mark']=$_POST['n_mark'];
	               $insert= $this->db->where('id',$_POST['vid']??0)->update('dtp_varient_type',$data);
                    $this->session->set_flashdata('success', 'Varient Type Details Updated Successfully !');   
                    redirect('admin/dtp_varient_type', 'refresh');
	               die();
	           }
	           if($_POST['name']=='')
	           {
	               $this->session->set_flashdata('info', 'Enter Varient Type Name !');   
                    redirect('admin/dtp_varient_type', 'refresh');
	           }
	            $data['name']=$_POST['name'];
                $insert= $this->db->insert('dtp_varient_type',$data);
                $this->session->set_flashdata('success', 'Varient Type Created Successfully !');   
                redirect('admin/dtp_varient_type', 'refresh');
                
	       }
	       if(isset($_GET['delid']))
	       {
	           $id=$_GET['delid'];
	           $this->db->query("DELETE FROM `dtp_varient_type` WHERE id='$id'");
	           $this->session->set_flashdata('success', 'Varient Type Deleted Successfully !');   
                redirect('admin/dtp_varient_type', 'refresh');
	       }
	       
	       if(isset($_GET['edit_vtype']))
	       {
	           
	           $vid=$_GET['edit_vtype']??0;
	           if($vid=='')
	           {
	               $vid=0;
	           }
	           //die();
	           $page_data['v_type_info']=$v_chk=$this->db->query("select * FROM `dtp_varient_type` WHERE id='$vid'")->result_array();
	           if(count($v_chk)==0)
	           {
	               redirect('admin/dtp_varient_type', 'refresh');
	               
	           }
	       }
    	    $this->load->view('admin/common/header');
    		$this->load->view('admin/dtp/create_varient_type',$page_data);
    		$this->load->view('admin/common/footer');
	    }else
	    {
	        $this->load->view('admin/common/header');
    		$this->load->view('admin/login');
    		$this->load->view('admin/common/footer');
	    }
	}
	public function subject_wise_material($id=0)
	{
	     if(isset($_SESSION['adminname']))
	    {
            if(count($_POST)>0)
	       {
	           //echo "<pre>";
	           //print_r($_POST);
	           //die();
	           if($_POST['content']=='')
	           {
	               $this->session->set_flashdata('info', 'Enter the Content !');   
                    redirect('admin/subject_wise_material', 'refresh');
	           }
	           $ccid=$_POST['course_cat_id'];
	           $cid=$_POST['course_id'];
	           $sid=$_POST['subject_id'];
	           
	           $data['course_cat_id']=$_POST['course_cat_id'];
	           $data['course_id']=$_POST['course_id'];
	           $data['subject_id']=$_POST['subject_id'];
	            $data['content']=$_POST['content'];
	            $data['short_des']=$_POST['short_des'];
	            if($id==0)
	            {
	                $mat_info=$this->db->query("select * from subject_wise_material where course_cat_id='$ccid' and course_id='$cid' and subject_id='$sid'")->result_array();
    	           if(count($mat_info)>0)
    	           {
    	                $this->session->set_flashdata('info', 'This Material Description Already Exist Please Edit !');   
                        redirect('admin/subject_wise_material/'.$mat_info[0]['id'], 'refresh');
    	           }
	                $insert= $this->db->insert('subject_wise_material',$data);
	                $this->session->set_flashdata('success', 'Material Description Successfully Saved !');   
	            }
	            else
	            {
	                $mat_info=$this->db->query("select * from subject_wise_material where course_cat_id='$ccid' and course_id='$cid' and subject_id='$sid' and id!='$id'")->result_array();
	               
    	           if(count($mat_info)>0)
    	           {   
    	                $this->session->set_flashdata('info', 'This Material Description Already Exist Please Edit !');   
                        redirect('admin/subject_wise_material/'.$mat_info[0]['id'], 'refresh');
    	           }
	                $this->db->where('id', $id); 
			        $insert= $this->db->update('subject_wise_material',$data);
	                //$insert= $this->db->insert('subject_wise_material',$data);
	                $this->session->set_flashdata('success', 'Material Description  Successfully Updated !'); 
	                redirect('admin/subject_wise_material/'.$id, 'refresh');
	            }
                
                
                redirect('admin/subject_wise_material', 'refresh');
                
	       }
	       
	        $this->load->view('admin/common/header');
	        if($id!=0)
	        {
	           $mat_info=$this->db->query("select * from subject_wise_material where Id=".$id)->result_array();
	           $data['edit_material']=$mat_info;
	           $this->load->view('admin/dtp/subject_wise_material',$data);
	        }
	        else
	        {
	         $this->load->view('admin/dtp/subject_wise_material');   
	        }
    		
    		$this->load->view('admin/common/footer');
	    }
	    else
	    {
	        $this->load->view('admin/common/header');
    		$this->load->view('admin/login');
    		$this->load->view('admin/common/footer');
	    }
	}
	public function manage_subject_wise_material()
	{
	    if(isset($_SESSION['adminname']))
	    {
	        $this->load->view('admin/common/header');
	        $this->load->view('admin/dtp/manage_subject_wise_material');   
	       
    		$this->load->view('admin/common/footer');
	    }
	    else
	    {
	        $this->load->view('admin/common/header');
    		$this->load->view('admin/login');
    		$this->load->view('admin/common/footer');
	    }
	}
	public function batches_create()
	{
	    if(isset($_SESSION['adminname']))
	    {
	        if(count($_POST)>0)
	        {
	            
	            if(isset($_POST['create_btn_batch']))
	            {
	                $data_in['course_id']=$cid=$_POST['course_id'];
    	            $data_in['name']=$bname=$_POST['name'];
    	            $data_in['no_students']=$_POST['no_students'];
    	            $data_in['batch_date']=date('Y-m-d');
    	            $bat_info=$this->db->query("select * from batches where course_id= '$cid' and name = '$bname'")->result_array();
    	            if(count($bat_info)>0)
    	            {
    	                $this->session->set_flashdata('error', 'This Batch Already Created  !');   
                        redirect('admin/batches_create', 'refresh');
                        die();
    	            }
                    $insert= $this->db->insert('batches',$data_in);
                    
                    $this->session->set_flashdata('success', 'Batch Created Successfully !');  
                    redirect('admin/batches_create', 'refresh');
                    die();
	            }
	            if(isset($_POST['ass_btn_batch']))
	            {
	               // echo "<pre>";
	               // print_r($_POST);
	                $uids=explode(',',$_POST['uids']);
	                $n=0;
	                foreach($uids as $uid)
	                {
	                    $data_in['course_id']=$cid=$_POST['course_id'];
        	            $data_in['batch_id']=$bid=$_POST['batch_id'];
        	            $data_in['user_id']=$uid;
        	            $data_in['ass_date']=date('Y-m-d');
        	            $bat_info=$this->db->query("select * from batches_students where course_id= '$cid' and batch_id = '$bid' and user_id='$uid'")->result_array();
        	            if(count($bat_info)==0)
        	            {
        	                $insert= $this->db->insert('batches_students',$data_in);
        	                $n++;
        	            }
                        
	                }
	                $ids=$_POST['uids'];
	                $up_sql="UPDATE `users` SET `batch_id`='$bid' WHERE `Id` IN ($ids)";
    	            $this->db->query($up_sql);
    	            
	                $bat_info1=$this->db->query("select * from batches_students where course_id= '$cid' and batch_id = '$bid'")->result_array();
	                

	                $bat_info2=$this->db->query("select * from batches where course_id= '$cid' and id = '$bid'")->result_array();
	                $j_std=count($bat_info1);
	                $rem_std=$bat_info2[0]['no_students']-$j_std;
	                if($rem_std <=0 )
	                {
	                    $this->db->query("UPDATE `batches` SET `join_students` = '$j_std', `batch_remark` = 'Batch Full'  where course_id= '$cid' and id = '$bid'");
	                }
	                else
	                {
	                    $this->db->query("UPDATE `batches` SET `join_students` = '$j_std'  where course_id= '$cid' and id = '$bid'");
	                }
	                
	                
	                $this->session->set_flashdata('success', $n.' - Student Assigned in Batch  Successfully !');   
	                //die();
	            }
                redirect('admin/batches_create?cid='.$cid.'&bid='.$bid, 'refresh');
	        }
	        $cls=$_GET['cid']??0;
	        $data['users'] = $this->db->query("select * from users where class='$cls' and batch_id= 0 and institute_approved=1 ORDER BY Id DESC")->result_array();
	        $this->load->view('admin/common/header');
	        $this->load->view('admin/batches_create',$data);   
	       
    		$this->load->view('admin/common/footer');
	    }
	    else
	    {
	        $this->load->view('admin/common/header');
    		$this->load->view('admin/login');
    		$this->load->view('admin/common/footer');
	    }
	}
	
	public function assign_student_in_batch()
	{
	    if(isset($_SESSION['adminname']))
	    {
	        if(count($_POST)>0)
	        {
	            
	            if(isset($_POST['create_btn_batch']))
	            {
	                $data_in['course_id']=$cid=$_POST['course_id'];
    	            $data_in['name']=$bname=$_POST['name'];
    	            $data_in['no_students']=$_POST['no_students'];
    	            $data_in['batch_date']=date('Y-m-d');
    	            $bat_info=$this->db->query("select * from batches where course_id= '$cid' and name = '$bname'")->result_array();
    	            if(count($bat_info)>0)
    	            {
    	                $this->session->set_flashdata('error', 'This Batch Already Created  !');   
                        redirect('admin/batches_create', 'refresh');
                        die();
    	            }
                    $insert= $this->db->insert('batches',$data_in);
                    
                    $this->session->set_flashdata('success', 'Batch Created Successfully !');  
                    redirect('admin/batches_create', 'refresh');
                    die();
	            }
	            if(isset($_POST['ass_btn_batch']))
	            {
	               // echo "<pre>";
	               // print_r($_POST);
	                $uids=explode(',',$_POST['uids']);
	                $n=0;
	                $cid=$_POST['course_id'];
        	        $bid=$_POST['batch_id'];
	                $bat_info2=$this->db->query("select * from batches where course_id= '$cid' and id = '$bid'")->result_array();
	                if($bat_info2[0]['no_students'] < count($uids))
	                {
	                    
        	       
	                    $this->session->set_flashdata('error', 'Batch Limit is '.$bat_info2[0]['no_students'].' Student');  
                        redirect('admin/assign_student_in_batch?cid='.$cid.'&bid='.$bid, 'refresh');
                        die();
	                }
	                if($bat_info2[0]['batch_remark'] =='Batch Full')
	                {
	                    
        	       
	                    $this->session->set_flashdata('error', 'You have not assign new student because  '.$bat_info2[0]['batch_remark']);  
                        redirect('admin/assign_student_in_batch?cid='.$cid.'&bid='.$bid, 'refresh');
                        die();
	                }
	                foreach($uids as $uid)
	                {
	                    $data_in['course_id']=$cid=$_POST['course_id'];
        	            $data_in['batch_id']=$bid=$_POST['batch_id'];
        	            $data_in['user_id']=$uid;
        	            $data_in['ass_date']=date('Y-m-d');
        	            $bat_info=$this->db->query("select * from batches_students where course_id= '$cid' and batch_id = '$bid' and user_id='$uid'")->result_array();
        	            
        	            $getBatches = $this->db->query("select * from batches where course_id='$cid' and  id  ='$bid' and status=1")->result_array();
        	            if(count($bat_info)==0)
        	            {
        	                $insert= $this->db->insert('batches_students',$data_in);
        	                $n++;
        	                
        	                $url='home/student_assignments?batch='.$bid;
                            $noti_mess=' You Assigned  in Batch - '.$getBatches[0]['name'];
                            $this->std_noti_save($uid,$url,$noti_mess);
        	            }
                        
	                }
	                $ids=$_POST['uids'];
	                $up_sql="UPDATE `users` SET `batch_id`='$bid' WHERE `Id` IN ($ids)";
    	            $this->db->query($up_sql);
    	            
	                $bat_info1=$this->db->query("select * from batches_students where course_id= '$cid' and batch_id = '$bid'")->result_array();
	                

	                $bat_info2=$this->db->query("select * from batches where course_id= '$cid' and id = '$bid'")->result_array();
	                $j_std=count($bat_info1);
	                $rem_std=$bat_info2[0]['no_students']-$j_std;
	                
	                
	                if($rem_std <=0 )
	                {
	                    $this->db->query("UPDATE `batches` SET `join_students` = '$j_std', `batch_remark` = 'Batch Full'  where course_id= '$cid' and id = '$bid'");
	                }
	                else
	                {
	                    $this->db->query("UPDATE `batches` SET `join_students` = '$j_std',`batch_remark` = 'Not Full'  where course_id= '$cid' and id = '$bid'");
	                }
	                
	                
	                $this->session->set_flashdata('success', $n.' - Student Assigned in Batch  Successfully !');   
	                //die();
	            }
                redirect('admin/assign_student_in_batch?cid='.$cid.'&bid='.$bid, 'refresh');
	        }
	        $cls=$_GET['cid']??0;
	        
	        if(isset($_GET['cid']) && isset($_GET['bid']))
	        {
	            $cid=$_GET['cid'];
    	        $bid=$_GET['bid'];
                $bat_info1=$this->db->query("select * from batches_students where course_id= '$cid' and batch_id = '$bid' and status=1")->result_array();
                

                $bat_info2=$this->db->query("select * from batches where course_id= '$cid' and id = '$bid'")->result_array();
                $j_std=count($bat_info1);
                $rem_std=$bat_info2[0]['no_students']-$j_std;
                
                
                if($rem_std <=0 )
                {
                    $this->db->query("UPDATE `batches` SET `join_students` = '$j_std', `batch_remark` = 'Batch Full'  where course_id= '$cid' and id = '$bid'");
                }
                else
                {
                    $this->db->query("UPDATE `batches` SET `join_students` = '$j_std',`batch_remark` = 'Not Full'  where course_id= '$cid' and id = '$bid'");
                }
	        }
	        $data['users'] = $this->db->query("select * from users where class='$cls'  and institute_approved=1 ORDER BY Id DESC")->result_array();
	        $this->load->view('admin/common/header');
	        $this->load->view('admin/assign_student_in_batch',$data);   
	       
    		$this->load->view('admin/common/footer');
	    }
	    else
	    {
	        $this->load->view('admin/common/header');
    		$this->load->view('admin/login');
    		$this->load->view('admin/common/footer');
	    }
	}
	public function batch_student_list()
	{
	    
	    if(isset($_SESSION['adminname']))
	    {
	        $this->db->query("DELETE FROM `batches_students` WHERE user_id=0");
	        $cls=$cid=$_GET['cid']??0;
	        $bid=$_GET['bid']??-1;
	        
	        $getBatches = $this->db->query("select * from batches where course_id='$cid' and  id  ='$bid' and status=1")->result_array();
	        
	        if(isset($_POST['rejoinBatch']))
	        {
	            $uid=$_POST['rejoinBatch'];
	            $this->db->query("UPDATE `batches_students` SET  `status` = 1  where course_id= '$cid' and batch_id = '$bid' and user_id='$uid' ");
	            $url='home/student_assignments?batch='.$bid;
                $noti_mess=' Your Rejoining  in Batch - '.$getBatches[0]['name'];
                $this->std_noti_save($uid,$url,$noti_mess);
	            echo "rejoin";
	            die();
	        }
	        if(count($_POST)>0)
	        {
	            $reason=$_POST['reason'];
	            $uid=$_POST['pid'];
	            $this->db->query("UPDATE `batches_students` SET `reason` = '$reason', `status` = 2  where course_id= '$cid' and batch_id = '$bid' and user_id='$uid' ");
	            $this->session->set_flashdata('success', 'Student Removed in Batch  Successfully !');  
	            
	            $url='home/student_assignments?batch='.$bid;
               $noti_mess=' You Removed in Batch - '.$getBatches[0]['name'];
               $this->std_noti_save($uid,$url,$noti_mess);
	            redirect('admin/batch_student_list?cid='.$cid.'&bid='.$bid, 'refresh');
	        }
	        $data['users'] = $this->db->query("select * from users where class='$cls'  and institute_approved=1 ORDER BY Id DESC")->result_array();
	        
	        $this->load->view('admin/common/header');
	        $this->load->view('admin/batch_student_list',$data);   
	       
    		$this->load->view('admin/common/footer');
	    }
	    else
	    {
	        $this->load->view('admin/common/header');
    		$this->load->view('admin/login');
    		$this->load->view('admin/common/footer');
	    }
	}
	
	public function create_batch_assignment()
	{
	    if(isset($_SESSION['adminname']))
	    {
	        $p_name='create_batch_assignment';
	        if(isset($_GET['update']))
	        {
	            $p_name='update_batch_assignment';
	        }
	        if(count($_POST)>0)
	        {
	           // echo "<pre>";
	           // print_r($_POST);
	           // die();
	       
	            $data_in['course_id']=$cid=$cid=$_POST['course_id']??0;
	            $data_in['batch_id']=$bid=$_POST['batch_id']??-1;
	            $data_in['submit_date']=$_POST['ass_date']??date('Y-m-d');
	            $data_in['submit_date_time']=$_POST['ass_date'].' '.$_POST['ass_time']??date('Y-m-d');
	            $data_in['publish_date']=$_POST['ass_pdate']??date('Y-m-d');
	            $data_in['name']=$_POST['ass_name'];
	            $data_in['ass_details']=$_POST['ass_details'];
	           
	            
        	    if($_POST['ass_name']=='')
        	    {
            	     $this->session->set_flashdata('error', 'Please Enter Assignment  Name !');   
    	            redirect('admin/create_batch_assignment?cid='.$cid.'&bid='.$bid, 'refresh');   
        	    }
        	    if(isset($_POST['btn_update']))
        	    {
        	        $upid=$_POST['upid'];
        	        if($_FILES['ass_file']['name']!='')
            	    {
                	     $tm=time();
                	    move_uploaded_file($_FILES['ass_file']['tmp_name'],'upload/batch_ass/'.$tm.'.pdf');
        	            $data_in['question_content']='upload/batch_ass/'.$tm.'.pdf'; 
            	    }
            	    
            	    $up=$this->db->where('id',$upid)->update('batches_assignments',$data_in);
    	            $this->session->set_flashdata('success', 'Assignment Details Updated  Successfully !');  
    	            
    	            $batch_ids=$this->db->query("select * from batches_students where course_id='$cid' and batch_id ='$bid' and status=1 ORDER BY id DESC")->result_array();
                    $batch_info = $this->db->query("select * from batches where id ='$bid' ")->result_array();
                    foreach($batch_ids as $key=>$item) 
                    {
                        $uid=$item['user_id'];
                        $url='home/student_assignments_view/'.$upid;
                        $noti_mess=' Assignment - <i> '. $_POST['ass_name'].' </i> details updated in batch - <i> '. $batch_info[0]['name'].' </i>';
                        $this->std_noti_save($uid,$url,$noti_mess);
                    }
    	            redirect('admin/create_batch_assignment?update='.$upid, 'refresh');
    	            die();
        	    }
        	   // if($_FILES['ass_file']['name']=='')
        	   // {
            // 	     $this->session->set_flashdata('error', 'Please Upload Valid File !');   
    	       //     redirect('admin/create_batch_assignment?cid='.$cid.'&bid='.$bid, 'refresh');   
        	   // }
        	    
	           if($_FILES['ass_file']['name']!='')
        	    {
            	     $tm=time();
            	    move_uploaded_file($_FILES['ass_file']['tmp_name'],'upload/batch_ass/'.$tm.'.pdf');
    	            $data_in['question_content']='upload/batch_ass/'.$tm.'.pdf'; 
        	    }
	            
	            $insert= $this->db->insert('batches_assignments',$data_in);
	            $lastId = $this->db->insert_id();
	            $this->session->set_flashdata('success', 'Assignment Created  Successfully !');   
	            
	            $batch_ids=$this->db->query("select * from batches_students where course_id='$cid' and batch_id ='$bid' and status=1 ORDER BY id DESC")->result_array();
                $batch_info = $this->db->query("select * from batches where id ='$bid' ")->result_array();
                foreach($batch_ids as $key=>$item) 
                {
                    $uid=$item['user_id'];
                    $url='home/student_assignments_view/'.$lastId;
                    $noti_mess=' New Assignment - <i> '. $_POST['ass_name'].' </i> created in batch - <i> '. $batch_info[0]['name'].' </i>';
                    $this->std_noti_save($uid,$url,$noti_mess);
                }
	            
                   
	            redirect('admin/create_batch_assignment?cid='.$cid.'&bid='.$bid, 'refresh');
	        }
	        $cid=$cid=$_GET['cid']??0;
	        $bid=$_GET['bid']??-1;
	        $data['batch_ass'] = $this->db->query("select * from batches_assignments where course_id='$cid' and batch_id='$bid' ORDER BY Id DESC")->result_array();
	        
	       // echo "<pre>";
	       //     print_r($data['batch_ass']);
	       //     die();
	        $this->load->view('admin/common/header');
	        $this->load->view('admin/'.$p_name,$data);   
	       
    		$this->load->view('admin/common/footer');
	    }
	    else
	    {
	        $this->load->view('admin/common/header');
    		$this->load->view('admin/login');
    		$this->load->view('admin/common/footer');
	    }
	}
	
	
	public function upload_mark_student()
	{
	    if(isset($_SESSION['adminname']))
	    {
	        
	        $cls=$cid=$_GET['cid']??0;
	        $bid=$_GET['bid']??-1; 
	        $b_ass_id=$_GET['b_ass_id']??-1;
	        
	       // if(count($_POST)>0)
	       // {
	       //     echo "<pre>"; 
	       //     print_r($_POST); 
	       //     print_r(count($_FILES['file']['name'])); 
	            
	            
	            
	       //     die();
	            
	            
	       // }
	        $data['users'] = $this->db->query("select * from users where class='$cls' and institute_approved=1 ORDER BY Id DESC")->result_array();
	        if(isset($_POST['btn_scr']))
            {
                $cid=$_POST['cid']??0;
    	        $bid=$_POST['bid']??-1;
    	        $b_ass_id=$_POST['b_ass_id']??-1;
    	        
                foreach($_POST['uids1'] as $k =>$value)
                {
                    $uid=$_POST['uids1'][$k];
                    
                   $data_in['course_id'] = $cid;
                   $data_in['batch_id'] = $bid;
                   $data_in['exam_ass_id'] = $b_ass_id;
                   $data_in['user_id'] = $uid;
                   $data_in['score'] = $_POST['scr_'.$uid][0]??1; 
                   $data_in['submit_date'] = date('Y-m-d');
                   $s_date_chk=$this->db->query("select * from offline_exams_submmited where course_id='$cid' and batch_id ='$bid' and exam_ass_id='$b_ass_id' and user_id='$uid'")->result_array();
                   
                   $name_chk=$this->db->query("select * from offline_exams where course_id='$cid' and batch_id='$bid' and id='$b_ass_id' ORDER BY Id DESC")->result_array();
                   
                   
                   if(count($s_date_chk)==0)
                   {
                       $insert= $this->db->insert('offline_exams_submmited',$data_in);
                       
                       $url='home/student_offline_exam_result?batch='.$bid;
                       $noti_mess=' Your '.$name_chk[0]['name'].' Result Uploaded ';
                       $this->std_noti_save($uid,$url,$noti_mess);
                   }
                   else
                   {
                       $this->db->where('course_id',$cid)->where('batch_id',$bid)->where('exam_ass_id',$b_ass_id)->where('user_id',$uid)->update('offline_exams_submmited',$data_in);
                       
                       $url='home/student_offline_exam_result?batch='.$bid;
                       $noti_mess=' Your '.$name_chk[0]['name'].'  Result Updated ';
                       $this->std_noti_save($uid,$url,$noti_mess);
                   }
                   
                    
                }
                
                $this->session->set_flashdata('success', 'Result Uploaded  Successfully !');   
                redirect('admin/upload_mark_student?cid='.$cid.'&bid='.$bid.'&b_ass_id='.$b_ass_id, 'refresh');
                die();
            }
	        if(count($_POST)>0 && isset($_FILES['file']['name']))
	        {
	           // echo "<pre>"; 
	           // print_r($_POST); 
	           // print_r($_FILES); 
	           // die();
              //$s_date_chk=$this->db->query("select * from batches_assignments where course_id='$cid' and batch_id ='$bid' and id='$b_ass_id'")->result_array();
                $cid=$_POST['cid']??0;
    	        $bid=$_POST['bid']??-1;
    	        $b_ass_id=$_POST['b_ass_id']??-1;
              
                
        	    $f_count=0;
              foreach($_FILES['file']['name'] as $k =>$value)
              {
                  if($_FILES['file']['name'][$k]!='')
                  {
                      $uid=$_POST['uids'][$k];
                    $flname='upload/student_result_sol/res'.$uid.$_FILES['file']['name'][$k];
                    move_uploaded_file($_FILES['file']['tmp_name'][$k],$flname);
                    $data_in['result_file'] =  $flname;
                    $data_in['course_id'] = $cid;
                   $data_in['batch_id'] = $bid;
                   $data_in['exam_ass_id'] = $b_ass_id;
                   $data_in['user_id'] = $uid;
                   $data_in['score'] = $_POST['scr_'.$uid][0]??1; 
                   $data_in['submit_date'] = date('Y-m-d');
                   
                   $s_date_chk=$this->db->query("select * from offline_exams_submmited where course_id='$cid' and batch_id ='$bid' and exam_ass_id='$b_ass_id' and user_id='$uid'")->result_array();
                   
                   $name_chk=$this->db->query("select * from offline_exams where course_id='$cid' and batch_id='$bid' and id='$b_ass_id' ORDER BY Id DESC")->result_array();
                   
                   if(count($s_date_chk)==0)
                   {
                       $insert= $this->db->insert('offline_exams_submmited',$data_in);
                       
                       $url='home/student_offline_exam_result?batch='.$bid;
                       $noti_mess=' Your '.$name_chk[0]['name'].' Result Uploaded ';
                       $this->std_noti_save($uid,$url,$noti_mess);
                   }
                   else
                   {
                       $this->db->where('course_id',$cid)->where('batch_id',$bid)->where('exam_ass_id',$b_ass_id)->where('user_id',$uid)->update('offline_exams_submmited',$data_in);
                       
                       $url='home/student_offline_exam_result?batch='.$bid;
                       $noti_mess=' Your '.$name_chk[0]['name'].' Result Uploaded ';
                       $this->std_noti_save($uid,$url,$noti_mess);
                       
                   }
                   
                  }
                  else
                  {
                      $f_count++;
                  }
                
              }
               
	    	    if(count($_FILES['file']['name'])==$f_count)
        	    {
            	     $this->session->set_flashdata('error', 'Please Upload Valid Result File !');   
    	           redirect('admin/upload_mark_student?cid='.$cid.'&bid='.$bid.'&b_ass_id='.$b_ass_id, 'refresh');
        	    }
	    	   
			   $this->session->set_flashdata('success', 'Result Uploaded  Successfully !');   
                redirect('admin/upload_mark_student?cid='.$cid.'&bid='.$bid.'&b_ass_id='.$b_ass_id, 'refresh');
                die();
	        }
	        $this->load->view('admin/common/header');
	        $this->load->view('admin/upload_mark_student',$data);   
	       
    		$this->load->view('admin/common/footer');
	    }
	    else
	    {
	        $this->load->view('admin/common/header');
    		$this->load->view('admin/login');
    		$this->load->view('admin/common/footer');
	    }
	}
	public function offline_exam_create()
	{
	    if(isset($_SESSION['adminname']))
	    {
	        $cid=$cid=$_GET['cid']??0;
	        $bid=$_GET['bid']??-1;
	        $p_name='offline_exam_create';
	        if(isset($_GET['update']))
	        {
	            $p_name='offline_exam_edit';
	        }
	        if(count($_POST)>0)
	        {
	           // echo "<pre>";
	           // print_r($_POST);
	           // die();
	       
	            $data_in['course_id']=$cid=$cid=$_POST['course_id']??0;
	            $data_in['batch_id']=$bid=$_POST['batch_id']??-1;  
	            $data_in['make_date']=date('Y-m-d');
	            
	            $data_in['name']=$ename=$_POST['ass_name'];
	            $data_in['total_mark']=$_POST['total_mark']??100; 
	           
	            if(isset($_POST['btn_update']))
	            {
	                $upid=$_POST['upid'];
	                $name_chk=$this->db->query("select * from offline_exams where course_id='$cid' and batch_id='$bid' and name='$ename' and id!='$upid' ORDER BY Id DESC")->result_array();
    	            if(count($name_chk)>0)
    	            {
    	                $this->session->set_flashdata('error', 'This Exam  Name Already Exist This Batch !');   
        	            redirect('admin/offline_exam_create?cid='.$cid.'&bid='.$bid, 'refresh');  
    	            }
	            }
	            else
	            {
	                $name_chk=$this->db->query("select * from offline_exams where course_id='$cid' and batch_id='$bid' and name='$ename' ORDER BY Id DESC")->result_array();
    	            if(count($name_chk)>0)
    	            {
    	                $this->session->set_flashdata('error', 'This Exam  Name Already Exist This Batch !');   
        	            redirect('admin/offline_exam_create?cid='.$cid.'&bid='.$bid, 'refresh');  
    	            }
	            }
	            
        	    if($_POST['ass_name']=='')
        	    {
            	     $this->session->set_flashdata('error', 'Please Enter Exam  Name !');   
    	            redirect('admin/offline_exam_create?cid='.$cid.'&bid='.$bid, 'refresh');   
        	    }
        	    if(isset($_POST['btn_update']))
        	    {
        	        $upid=$_POST['upid'];$tm=time();
        	        if($_FILES['ques_ass_file']['name']!='')
            	    {
                	     
                	    move_uploaded_file($_FILES['ques_ass_file']['tmp_name'],'upload/offline_exam_file/ques'.$tm.'.pdf');
        	            $data_in['question_file']='upload/offline_exam_file/ques'.$tm.'.pdf';
            	    }
            	    if($_FILES['ans_ass_file']['name']!='')
            	    {
                	    move_uploaded_file($_FILES['ans_ass_file']['tmp_name'],'upload/offline_exam_file/ans'.$tm.'.pdf');
        	            $data_in['answer_file']='upload/offline_exam_file/ans'.$tm.'.pdf';
            	    }
            	    
            	    $up=$this->db->where('id',$upid)->update('offline_exams',$data_in);
    	            $this->session->set_flashdata('success', 'Exam Details Updated  Successfully !');   
    	            redirect('admin/offline_exam_create?update='.$upid, 'refresh');
    	            die();
        	    }
        	     $tm=time();
        	    if($_FILES['ques_ass_file']['name']!='')
        	    {
            	   //  $this->session->set_flashdata('error', 'Please Upload Valid Question File !');   
    	           // redirect('admin/offline_exam_create?cid='.$cid.'&bid='.$bid, 'refresh');   
    	           move_uploaded_file($_FILES['ques_ass_file']['tmp_name'],'upload/offline_exam_file/ques'.$tm.'.pdf');
	                $data_in['question_file']='upload/offline_exam_file/ques'.$tm.'.pdf';
        	    }
        	    if($_FILES['ans_ass_file']['name']!='')
        	    {
            	   //  $this->session->set_flashdata('error', 'Please Upload Valid Answer File !');   
    	           // redirect('admin/offline_exam_create?cid='.$cid.'&bid='.$bid, 'refresh');
    	           move_uploaded_file($_FILES['ans_ass_file']['tmp_name'],'upload/offline_exam_file/ans'.$tm.'.pdf');
	                $data_in['answer_file']='upload/offline_exam_file/ans'.$tm.'.pdf';
        	    }
        	   
        	    
	            
	            
	           
	            
	            $insert= $this->db->insert('offline_exams',$data_in);
	            $this->session->set_flashdata('success', 'Exam Created  Successfully !');   
	            redirect('admin/offline_exam_create?cid='.$cid.'&bid='.$bid, 'refresh');
	        }
	        $data['batch_ass'] = $this->db->query("select * from offline_exams where course_id='$cid' and batch_id='$bid' ORDER BY Id DESC")->result_array();
	        $this->load->view('admin/common/header');
            $this->load->view('admin/'.$p_name,$data);   
           
    		$this->load->view('admin/common/footer');
	    }
	    else
	    {
	        $this->load->view('admin/common/header');
    		$this->load->view('admin/login');
    		$this->load->view('admin/common/footer');
	    }
	}
	
	public function assignment_submit_student_list()
	{
	    if(isset($_SESSION['adminname']))
	    {
	        
	        $cls=$cid=$_GET['cid']??0;
	        $bid=$_GET['bid']??-1;
	        $b_ass_id=$_GET['b_ass_id']??-1;
	        
	        $bat_info1=$this->db->query("select * from batches_students where course_id= '$cid' and batch_id = '$bid' and  status=1 ")->result_array();
	        $bat_info2=$this->db->query("select * from batches where course_id= '$cid' and id = '$bid'")->result_array();
	        $j_std=count($bat_info1);
            $rem_std=$bat_info2[0]['no_students']-$j_std;
            if($rem_std <=0 )
            {
                $this->db->query("UPDATE `batches` SET `join_students` = '$j_std', `batch_remark` = 'Batch Full'  where course_id= '$cid' and id = '$bid'");
            }
            else
            {
                $this->db->query("UPDATE `batches` SET `join_students` = '$j_std'  where course_id= '$cid' and id = '$bid'");
            }
            
	        $data['users'] = $this->db->query("select * from users where class='$cls' and institute_approved=1 ORDER BY Id DESC")->result_array();
	        if(isset($_POST['btn_checked']))
	        {
	            
              $s_date_chk=$s_date_chk1=$this->db->query("select * from batches_assignments where course_id='$cid' and batch_id ='$bid' and id='$b_ass_id'")->result_array();
              
              $uid=$_POST['uid'];
              $pid=$_POST['pid'];
              $date1=$s_date_chk[0]['submit_date_time'];
              $date2=date('Y-m-d H:i:s',strtotime($_POST['s_datetime']));
              if(strtotime($date1) >= strtotime($date2))
              {
                $s_type='on time';
              }
              else
              {
                $s_type='late';
              }
              if($_FILES['doc_img']['name']!='')
              {
              
                $flname='upload/student_assignment_sol/ass'.$uid.$_FILES['doc_img']['name'];
                move_uploaded_file($_FILES['doc_img']['tmp_name'],$flname);
                $data_in['ass_solution'] =  $flname;
              }
               $data_in['course_id'] = $cid;
               $data_in['batch_id'] = $bid;
               $data_in['batch_ass_id'] = $b_ass_id;
               $data_in['user_id'] = $uid;
               $data_in['user_submit_date_time'] = $date2;
               $data_in['user_submit_date'] = $date2;
               $data_in['submit_type'] = $s_type;
               
               
               $data_in['submit_plateform'] = $_POST['sstype'];
               $data_in['ass_checked'] = $_POST['ass_checked'];
               $data_in['ass_remark'] = $_POST['remark'];
               $data_in['checked_date_time'] = date('Y-m-d H:i:s');
	    	    
	    	   $s_ass_chk=$this->db->query("select * from batches_assignments_submited where user_id='$uid' and id='$pid'")->result_array();
	    	   
	    	   if(count($s_ass_chk)==0)
	    	   {
	    	       $insert= $this->db->insert('batches_assignments_submited',$data_in);
	    	   }
	    	   else
	    	   {
	    	       $this->db->where('user_id',$uid)->where('id',$pid)->update('batches_assignments_submited',$data_in);
	    	   }
			 
			   if($_POST['ass_checked']==0)
			   {
			       $this->session->set_flashdata('success', 'Assignment Submit  Successfully !');   
			       
			       $url='home/student_assignments_view/'.$b_ass_id;
                   $noti_mess=' Your '.$s_date_chk1[0]['name'].' Assignment - '. $s_type.' Submitted';
                   $this->std_noti_save($uid,$url,$noti_mess);
			   }
			   else
			   {
			       $this->session->set_flashdata('success', 'Assignment Checked  Successfully !');   
			       
			       $url='home/student_assignments_view/'.$b_ass_id;
                   $noti_mess=' Your '.$s_date_chk1[0]['name'].' Assignment Checked ';
                   $this->std_noti_save($uid,$url,$noti_mess);
			   }
                redirect('admin/assignment_submit_student_list?cid='.$cid.'&bid='.$bid.'&b_ass_id='.$b_ass_id, 'refresh');
                die();
	        }
	        $this->load->view('admin/common/header');
	        $this->load->view('admin/assignment_submit_student_list',$data);   
	       
    		$this->load->view('admin/common/footer');
	    }
	    else
	    {
	        $this->load->view('admin/common/header');
    		$this->load->view('admin/login');
    		$this->load->view('admin/common/footer');
	    }
	}
	
	public function upload_student_attendance()
	{
	    if(isset($_SESSION['adminname']))
	    {
	        
	        $cls=$cid=$_GET['cid']??0;
	        $bid=$_GET['bid']??-1; 
	        $b_ass_id=$_GET['b_ass_id']??-1;
	        
	       // if(count($_POST)>0)
	       // {
	       //     echo "<pre>"; 
	       //     print_r($_POST); 
	            
	       //     die();
	            
	            
	       // }
	        
	        if(isset($_POST['btn_scr']))
            {
                $cid=$_POST['cid']??0;
    	        $bid=$_POST['bid']??-1;
    	        
    	        
                foreach($_POST['uids'] as $k =>$value)
                {
                        $uid=$_POST['uids'][$k];
                    
                        $data_in['course_id'] = $cid;
                       $data_in['batch_id'] = $bid;
                       
                       $data_in['user_id'] = $uid;
                       
                       $data_in['status'] = $_POST['a_type_'.$uid]??'0';
                       $data_in['p_date'] = date('Y-m-d');
                       $t_date = date('Y-m-d');
                       $s_date_chk=$this->db->query("select * from student_attendance where course_id='$cid' and batch_id ='$bid' and user_id='$uid' and p_date='$t_date' ")->result_array();
                       if(count($s_date_chk)==0)
                       {
                           $insert= $this->db->insert('student_attendance',$data_in);
                           $url='home/student_attendance?batch='.$bid.'&fromdate1='.$t_date.'&todate1='.$t_date;
                           if($data_in['status']==0)
                           {
                               $p_type='Your are Absent Mark';
                           }
                           else
                           {
                               $p_type='Your are Present Mark';
                           }
                           $noti_mess=date('d-m-Y ',strtotime($t_date)).' Date Your Attendance uploaded - <i> '.$p_type.' </i>';
                           $this->std_noti_save($uid,$url,$noti_mess);
                       }
                       else
                       {
                           $this->db->where('exam_ass_id',$b_ass_id)->where('user_id',$uid)->update('student_attendance',$data_in);
                       }
                   
                    
                  }
                 $this->session->set_flashdata('success', 'Students Attendance Uploaded  Successfully !');   
                redirect('admin/upload_student_attendance?cid='.$cid.'&bid='.$bid, 'refresh');
                die();
            }
	        $data['users'] = $this->db->query("select * from users where class='$cls' and institute_approved=1 ORDER BY Id DESC")->result_array();
	        
	        $this->load->view('admin/common/header');
	        $this->load->view('admin/upload_student_attendance',$data);   
	       
    		$this->load->view('admin/common/footer');
	    }
	    else
	    {
	        $this->load->view('admin/common/header');
    		$this->load->view('admin/login');
    		$this->load->view('admin/common/footer');
	    }
	}
	
	public function upload_student_attendance_date()
	{
	    if(isset($_SESSION['adminname']))
	    {
	        
	        $cls=$cid=$_GET['cid']??0;
	        $bid=$_GET['bid']??-1; 
	        $b_ass_id=$_GET['b_ass_id']??-1;
	        
	       // if(count($_POST)>0)
	       // {
	       //     echo "<pre>"; 
	       //     print_r($_POST); 
	            
	       //     die();
	            
	            
	       // }
	        
	        if(isset($_POST['btn_scr']))
            {
                $cid=$_POST['cid']??0;
    	        $bid=$_POST['bid']??-1;
    	        
    	        
                foreach($_POST['uids'] as $k =>$value)
                {
                        $uid=$_POST['uids'][$k];
                    
                        $data_in['course_id'] = $cid;
                       $data_in['batch_id'] = $bid;
                       
                       $data_in['user_id'] = $uid;
                       
                       $data_in['status'] = $_POST['a_type_'.$uid]??'0';
                       $data_in['p_date'] = $_POST['tdate']??date('Y-m-d');
                       $t_date = $_POST['tdate']??date('Y-m-d');
                       $s_date_chk=$this->db->query("select * from student_attendance where course_id='$cid' and batch_id ='$bid' and user_id='$uid' and p_date='$t_date' ")->result_array();
                       
                       if($data_in['status']==0)
                       {
                           $p_type='Your are Absent Mark';
                       }
                       else
                       {
                           $p_type='Your are Present Mark';
                       }
                       
                       if(count($s_date_chk)==0)
                       {
                           $insert= $this->db->insert('student_attendance',$data_in);
                           $noti_mess=date('d-m-Y ',strtotime($t_date)).' Date Your Attendance uploaded - <i> '.$p_type.' </i>';
                           
                       }
                       else
                       {
                           $t_date=$s_date_chk[0]['p_date'];
                           $this->db->where('course_id',$cid)->where('batch_id',$bid)->where('user_id',$uid)->where('p_date',$s_date_chk[0]['p_date'])->update('student_attendance',$data_in);
                           $noti_mess=date('d-m-Y ',strtotime($t_date)).' Date Your Attendance updated - <i> '.$p_type.' </i>';
                           
                       }
                       $url='home/student_attendance?batch='.$bid.'&fromdate1='.$t_date.'&todate1='.$t_date;
                       
                       
                       
                       $this->std_noti_save($uid,$url,$noti_mess);
                   
                    
                  }
                 $this->session->set_flashdata('success', 'Students Attendance Uploaded  Successfully !');   
                redirect('admin/upload_student_attendance_date?cid='.$cid.'&bid='.$bid.'&tdate='.$t_date, 'refresh');
                die();
            }
            if(isset($_POST['btn_reset_all']))
            {
                // echo "<pre>";
                // print_r($_POST);
                $cid=$_POST['cid']??0;
    	        $bid=$_POST['bid']??-1;
    	        $t_date=$_POST['tdate'];
    	        $this->db->where('course_id',$cid)->where('batch_id',$bid)->where('p_date',$t_date)->delete('student_attendance');
    	        $this->session->set_flashdata('success', 'Students Attendance Reset  Successfully !');   
                redirect('admin/upload_student_attendance_date?cid='.$cid.'&bid='.$bid.'&tdate='.$t_date, 'refresh');
                die();
                
            }
	        $data['users'] = $this->db->query("select * from users where class='$cls' and institute_approved=1 ORDER BY Id DESC")->result_array();
	        
	        $this->load->view('admin/common/header');
	        $this->load->view('admin/upload_student_attendance_date',$data);   
	       
    		$this->load->view('admin/common/footer');
	    }
	    else
	    {
	        $this->load->view('admin/common/header');
    		$this->load->view('admin/login');
    		$this->load->view('admin/common/footer');
	    }
	}
	
	public function upload_student_attendance_history()
	{
	    if(isset($_SESSION['adminname']))
	    {
	        
	        $cls=$cid=$_GET['cid']??0;
	        $bid=$_GET['bid']??-1; 
	        $b_ass_id=$_GET['b_ass_id']??-1;
	        
	       // if(count($_POST)>0)
	       // {
	       //     echo "<pre>"; 
	       //     print_r($_POST); 
	            
	       //     die();
	            
	            
	       // }
	        
	        if(isset($_POST['btn_scr']))
            {
                $cid=$_POST['cid']??0;
    	        $bid=$_POST['bid']??-1;
    	        
    	        echo "<pre>"; 
	            print_r($_POST); 
	            
	            die();
    	        
                foreach($_POST['uids'] as $k =>$value)
                {
                        $uid=$_POST['uids'][$k];
                    
                        $data_in['course_id'] = $cid;
                       $data_in['batch_id'] = $bid;
                       
                       $data_in['user_id'] = $uid;
                       
                       $data_in['status'] = $_POST['a_type_'.$uid]??'0';
                       $data_in['p_date'] = date('Y-m-d');
                       $t_date = date('Y-m-d');
                       $s_date_chk=$this->db->query("select * from student_attendance where course_id='$cid' and batch_id ='$bid' and user_id='$uid' and p_date='$t_date' ")->result_array();
                       
                       if($data_in['status']==0)
                       {
                           $p_type='Your are Absent Mark';
                       }
                       else
                       {
                           $p_type='Your are Present Mark';
                       }
                       if(count($s_date_chk)==0)
                       {
                           $insert= $this->db->insert('student_attendance',$data_in);
                           $noti_mess=date('d-m-Y ',strtotime($t_date)).' Date Your Attendance uploaded - <i> '.$p_type.' </i>';
                       }
                       else
                       {
                           $tdate=$s_date_chk[0]['p_date'];
                           $this->db->where('course_id',$cid)->where('batch_id',$bid)->where('user_id',$uid)->where('p_date',$s_date_chk[0]['p_date'])->update('student_attendance',$data_in);
                           $noti_mess=date('d-m-Y ',strtotime($t_date)).' Date Your Attendance uploaded - <i> '.$p_type.' </i>';
                       }
                       
                       $url='home/student_attendance?batch='.$bid.'&fromdate1='.$t_date.'&todate1='.$t_date;
       
       
                        $this->std_noti_save($uid,$url,$noti_mess);
                   
                    
                  }
                 $this->session->set_flashdata('success', 'Students Attendance Uploaded  Successfully !');   
                redirect('admin/upload_student_attendance_history?cid='.$cid.'&bid='.$bid.'&b_ass_id='.$b_ass_id, 'refresh');
                die();
            }
	        $data['users'] = $this->db->query("select * from users where class='$cls' and institute_approved=1 ORDER BY Id DESC")->result_array();
	        
	        $this->load->view('admin/common/header');
	        $this->load->view('admin/upload_student_attendance_history',$data);   
	       
    		$this->load->view('admin/common/footer');
	    }
	    else
	    {
	        $this->load->view('admin/common/header');
    		$this->load->view('admin/login');
    		$this->load->view('admin/common/footer');
	    }
	}
	public function student_all_dpp_list()
	{
	    if(isset($_SESSION['adminname']))
	    {
	        
	        $d1=$d2=date('Y-m-d');
	        if(isset($_GET['fromdate1']))
	        {
	            $d1=$_GET['fromdate1']??date('Y-m-d');
	            $d2=$_GET['todate1']??date('Y-m-d');
	        }
	        $data['dpp_list']= $this->db->query("select DISTINCT dpp_name from student_dpp_ques WHERE exam_date BETWEEN '$d1' AND '$d2' ORDER BY created_at DESC;")->result_array();
	        
	        $this->load->view('admin/common/header');
	        $this->load->view('admin/dtp/student_all_dpp_list',$data);   
	       
    		$this->load->view('admin/common/footer');
	    }
	    else
	    {
	        $this->load->view('admin/common/header');
    		$this->load->view('admin/login');
    		$this->load->view('admin/common/footer');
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
	function postajax_live_atten()
	{
	    $uid=$_POST['uid'];
                    
        $data_in['course_id'] = $cid=$_POST['cid']??-1;
       $data_in['batch_id'] = $bid=$_POST['bid']??-1;
       
       $data_in['user_id'] = $uid;
       
       $data_in['status'] = $_POST['ptype']??'0';
       $data_in['p_date'] = $_POST['pdate']??date('Y-m-d');
       $t_date = $_POST['pdate']??date('Y-m-d');
       $s_date_chk=$this->db->query("select * from student_attendance where course_id='$cid' and batch_id ='$bid' and user_id='$uid' and p_date='$t_date' ")->result_array();
       
       if($data_in['status']==0)
       {
           $p_type='Your are Absent Mark';
       }
       else
       {
           $p_type='Your are Present Mark';
       }
       
       if(count($s_date_chk)==0)
       {
           $insert= $this->db->insert('student_attendance',$data_in);
           $mess="Students Attendance Uploaded  Successfully !";
           $noti_mess=date('d-m-Y ',strtotime($t_date)).' Date Your Attendance uploaded - <i> '.$p_type.' </i>';
       }
       else
       {
           $this->db->where('course_id',$cid)->where('batch_id',$bid)->where('p_date',$t_date)->where('user_id',$uid)->update('student_attendance',$data_in);
           $mess="Students Attendance Updated  Successfully !";
           $noti_mess=date('d-m-Y ',strtotime($t_date)).' Date Your Attendance updated - <i> '.$p_type.' </i>';
       }
       
       $url='home/student_attendance?batch='.$bid.'&fromdate1='.$t_date.'&todate1='.$t_date;
       
       
       $this->std_noti_save($uid,$url,$noti_mess);
       echo $mess; 
	}
	function postajax_live_notify()
	{
	    $std=$this->db->query("select * from admission_students where noti_view=0")->result_array();
	    echo count($std);
	}
	//end of controller
}
		