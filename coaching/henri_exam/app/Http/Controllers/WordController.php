<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use PhpOffice\PhpWord\PhpWord;
use PhpOffice\PhpWord\TemplateProcessor;
use PhpOffice\PhpWord\IOFactory;
use PhpOffice\PhpWord\Element\TextRun;
use DB;
use stdClass;
class WordController extends Controller
{
    public function upload_view(Request $request)
    {
        $title='dashboard';$title1='dashboard1';
        return view('admin_front.word_file.create',compact('title','title1'));
    }
    public function upload_ques_list(Request $request)
    {
        $title='dashboard';$title1='dashboard2';
        $ques_lists=DB::table('scholarship_tests_ques')->get();
        return view('admin_front.word_file.ques_list',compact('title','title1','ques_lists'));
    }

    public function dpt_upload_view(Request $request)
    {
        $title='dpt';$title1='dpt1';
        $page_name1='DPT-Upload Question By MS Word File';
        return view('admin_front.dpt_file.create',compact('title','title1','page_name1'));
    }
    public function dpt_upload_ques_list(Request $request)
    {
        $title='dpt';$title1='dpt2';
        $page_name1='DPT-Uploaded Question List';
        $ques_lists=DB::table('dtp_test_ques')->get();
        if(isset($_GET['delid']))
        {
            $id=$_GET['delid'];
            DB::table('dtp_test_ques')->where('id',$id)->delete();
            return redirect()->back()->with('success','Question Deleted Successfully !');
        }
        if(isset($_POST['cb_del']))
        {
            $id=explode(',',$_POST['qids']);
            DB::table('dtp_test_ques')->whereIn('id',$id)->delete();
            return redirect()->back()->with('success',count($id).' - Question Deleted Successfully !');
        }
        
        
        if(isset($_GET['sch_subject_id']))
        {
            $sid=$_GET['sch_subject_id']??0;
            $chapid=$_GET['sch_chapter_id']??0;
            $ques_lists=DB::table('dtp_test_ques')->where('subject_id',$sid)->where('chapter_id',$chapid)->get();
            
        }
        return view('admin_front.dpt_file.ques_list',compact('title','title1','ques_lists','page_name1'));
    }
    
    public function uploadWord(Request $request)
    {
        $request->validate([
            'word_file' => 'required|mimes:doc,docx|max:5120',
            'sch_subject_id'=>'required',
            'sch_chapter_id'=>'required',
        ],
        [
            'sch_subject_id.required'=>'Subject Name is Required !',
            'sch_chapter_id.required'=>'Chapter Name is Required !',
            'word_file.required'=>'Please Upload Word File !',
            'word_file.mimes'=>'Please Upload Valid Word File !',
            'word_file.max'=>'Please Upload Maximum 5 MB Size Word File !',
        ]
        );

        $wordFile = $request->file('word_file');
        
        $phpWord = IOFactory::load($wordFile->getPathname());

        //dd($phpWord->getSections());
        // Extract images from the Word document
        //dd($phpWord->getSections()[0]->getElements()[21]);
        //dd($phpWord->getSections()[0]->getElements()[21] instanceof \PhpOffice\PhpWord\Element\TextRun);
        $quesData = [];$all_ques='';
        foreach ($phpWord->getSections() as $c=>$section) 
        {
            if($phpWord->getSections()[0]->getElements()[$c] instanceof \PhpOffice\PhpWord\Element\TextRun)
            {

                foreach ($section->getElements() as $d=>$element) 
                {
                    $quname='';
                    //dd($section->getElements());
                    //dd($section->getElements()[$d] instanceof \PhpOffice\PhpWord\Element\TextRun);
                    if($section->getElements()[$d] instanceof \PhpOffice\PhpWord\Element\TextRun)
                    {

                    
                        foreach ($element->getElements() as $key => $value) 
                        {
                            
                            if($element->getElements()[$key] instanceof \PhpOffice\PhpWord\Element\Image)
                            {
                                $w=$value->getStyle()->getWidth();
                                $h=$value->getStyle()->getHeight();
                                $filename=time().rand(200,999).'ques.png';
                                $src=$value->getImageString();
                                //dd($value->getName());
                                file_put_contents(public_path('ques_img/' . $filename), $src);
                                $imgtag='<img src="'.url('/ques_img').'/'.$filename.'" style="width:'.$w.'px;height:'.$h.'px;" title="questions_img" alt="questions_img"> ';
                                $quname=$quname.$imgtag;
                            }
                            else
                            {
                                
                                $quname=$quname.$value->getText();
                            }
                        }
                    }
                    $all_ques=$all_ques.$quname;
                    
                }
            }
            //dd($all_ques);
        }
        // $_POST['sch_subject_id']='1$$Math';
        // $_POST['sch_chapter_id']='7$$Algebra';
        $all_ques1=explode('-$-',$all_ques);
		$sch_sub_id=explode('$$',$_POST['sch_subject_id']);
		$sch_chap_id=explode('$$',$_POST['sch_chapter_id']);
		// print_r($sch_sub_id);
		// print_r($sch_chap_id);
		// die();
		foreach ($all_ques1 as $key => $q) 
		{
			$q_a=explode('#',$q);	
			$options=[];
			if(isset($q_a[1]))
			{
			    $options=explode(';;',$q_a[1]);	
			}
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
            $data['solutions'] = str_replace('Solu:','',$options[4]??'none');
			$data['answer'] = $options[5]??'opt1';
			$data['write_type_src']='Word_file';
			$data['subject_id']=$sch_sub_id[0]??0;
			$data['chapter_id']=$sch_chap_id[0]??0;
			$data['subject_name']=$sch_sub_id[1]??'';
			$data['chapter_name']=$sch_chap_id[1]??'';
			//$insert= $this->db->insert('scholarship_tests_ques',$data);
            $insert=DB::table('scholarship_tests_ques')->insertGetId($data);

		}
        return redirect()->back()->with('success',count($all_ques1).'- Question Added Successfully !');
        //print_r(count($all_ques1).'Question Add');
        die();
        return response()->json(['images' => $images]);
    }
    
    public function dpt_uploadWord(Request $request)
    {
       
        $request->validate([
            'course_cat_id'=>'required',
            'course_id'=>'required',
            'sch_subject_id'=>'required',
            'sch_chapter_id'=>'required',
            
            'varient_type'=>'required',
            'varient_value'=>'required',
            'word_file' => 'required|mimes:doc,docx|max:5120',
            
        ],
        [
            'sch_subject_id.required'=>'Subject Name is Required !',
            'sch_chapter_id.required'=>'Chapter Name is Required !',
            'course_cat_id.required'=>'Course Category is Required !',
            'course_id.required'=>'Course is Required !',
            'varient_value.required'=>'Varient Type Name is Required !',
            'sch_chapter_id.required'=>'Varient Value  is Required !',
            'word_file.required'=>'Please Upload Word File !',
            'word_file.mimes'=>'Please Upload Valid Word File !',
            'word_file.max'=>'Please Upload Maximum 5 MB Size Word File !',
        ]
        );
        
        $ccid=$_POST['course_cat_id']??0;
        $cid=$_POST['course_id']??0 ;
        $subid =$_POST['sch_subject_id']??0;
        $chapid=$_POST['sch_chapter_id']??0 ;
        $vtid=$_POST['varient_type']??0;
        $vvt =$_POST['varient_value']??0;
        
        $sub_info=DB::table('books')->where('Id',$subid)->get(); 
		$ch_info=DB::table('lessons')->where('Id',$chapid)->get();
        
        $wordFile = $request->file('word_file');
        //  echo $wordFile->getPathname();
        // die();
        // Load the Word document
        //$phpWord = new PhpWord();
        //$phpWord->load($wordFile->getPathname());
        $phpWord = IOFactory::load($wordFile->getPathname());

        // Extract images from the Word document
        //dd($phpWord->getSections()[0]->getElements()[21]);
        //dd($phpWord->getSections()[0]->getElements()[21] instanceof \PhpOffice\PhpWord\Element\TextRun);
        $quesData = [];$all_ques='';
        foreach ($phpWord->getSections() as $c=>$section) 
        {
            if($phpWord->getSections()[0]->getElements()[$c] instanceof \PhpOffice\PhpWord\Element\TextRun)
            {

                foreach ($section->getElements() as $d=>$element) 
                {
                    $quname='';
                    //dd($section->getElements());
                    //dd($section->getElements()[$d] instanceof \PhpOffice\PhpWord\Element\TextRun);
                    if($section->getElements()[$d] instanceof \PhpOffice\PhpWord\Element\TextRun)
                    {

                    
                        foreach ($element->getElements() as $key => $value) 
                        {
                            
                            if($element->getElements()[$key] instanceof \PhpOffice\PhpWord\Element\Image)
                            {
                                $w=$value->getStyle()->getWidth();
                                $h=$value->getStyle()->getHeight();
                                $filename=time().rand(200,999).'ques.png';
                                $src=$value->getImageString();
                                //dd($value->getName());
                                file_put_contents(public_path('ques_img/' . $filename), $src);
                                $imgtag='<img src="'.url('/ques_img').'/'.$filename.'" style="width:'.$w.'px;height:'.$h.'px;" title="questions_img" alt="questions_img"> ';
                                $quname=$quname.$imgtag;
                            }
                            else
                            {
                                
                                $quname=$quname.$value->getText();
                            }
                        }
                    }
                    $all_ques=$all_ques.$quname;
                    
                }
            }
            //dd($all_ques);
        }
        // $_POST['sch_subject_id']='1$$Math';
        // $_POST['sch_chapter_id']='7$$Algebra';
        $all_ques1=explode('-$-',$all_ques);
		
		// print_r($sch_sub_id);
		// print_r($sch_chap_id);
		// die();
		foreach ($all_ques1 as $key => $q) 
		{
			$q_a=explode('#',$q);	
			$options=[];
			if(isset($q_a[1]))
			{
			    $options=explode(';;',$q_a[1]);	
			}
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
				$myObj->opt1 ='none';
				$myObj->opt2 =  'none';
				$myObj->opt3 =  'none';
				$myObj->opt4 =  'none';
			}
			
			

			//print_r($myOPT);
			$data['question_name'] = $q_a[0];
			
			
			if($vvt=='text')
			{
			    $data['solutions'] = str_replace('Solu:','',$options[0]??'none');
			    $data['answer'] = $options[0]??'opt1';
			    
			    $myObj->opt1 ='none';
				$myObj->opt2 =  'none';
				$myObj->opt3 =  'none';
				$myObj->opt4 =  'none';
			}
			else
			{
			    $data['solutions'] = str_replace('Solu:','',$options[4]??'none');
			    $data['answer'] = $options[5]??'opt1';
			}
            $myOPT = json_encode($myObj);
			$data['options_name'] = $myOPT;
			$data['write_type_src']='Word_file';
			
			$data['course_cat_id'] = $ccid;
			$data['course_id'] = $cid;
			$data['varient_type_id'] = $vtid;
			$data['varient_value'] = $vvt;
			$data['subject_id']=$sub_info[0]->Id??0;
			$data['chapter_id']=$ch_info[0]->Id??0;
			$data['subject_name']=$sub_info[0]->bookName??'';
			$data['chapter_name']=$ch_info[0]->lessonName??'';
			
            $insert=DB::table('dtp_test_ques')->insertGetId($data);

		}
		
		
        return redirect('/dpt-upload-question?ccid='.$ccid.'&cid='.$cid.'&subid='.$subid.'&chapid='.$chapid.'&vtid='.$vtid.'&vvt='.$vvt)
            ->with('success',count($all_ques1).'- Question Added Successfully !');
        //print_r(count($all_ques1).'Question Add');
        die();
        return response()->json(['images' => $images]);
    }

    public function ajax_getsubject_chapter()
    {
        echo "<pre>";
        //print_r($_GET);
        $sid=$_GET['subject_id']??1;
        //$sch_name= $this->db->query("select * from sch_chapter where status =1 and subject_id='$sid'")->result_array();
        $sch_name= DB::table('sch_chapter')->where('status',1)->where('subject_id',$sid)->get();
      
       $opt='';
        if (count($sch_name))
        {
            $opt='<option value="">Select Chapter Name</option>';
            foreach($sch_name as $row)
            {
                $id=$row->id."$$".str_replace(' ','-',$row->name);
                $opt=$opt."<option value=".$id.">".$row->name."</option>";
            }
            
        }
        else
        {
            $opt='<option value="">No Chapter Found</option>';
            
        }
        echo $opt;
        die();
    }
    
    
    public function ck5pp(Request $request)
    {
        if(count($_POST)>0)
        {
            //dd($_POST);
                $request->validate([
                    'course_cat_id'=>'required',
                    'course_id'=>'required',
                    'sch_subject_id'=>'required',
                    'sch_chapter_id'=>'required',
                    
                    'varient_type'=>'required',
                    'varient_value'=>'required',
                    
                    
                ],
                [
                    'sch_subject_id.required'=>'Subject Name is Required !',
                    'sch_chapter_id.required'=>'Chapter Name is Required !',
                    'course_cat_id.required'=>'Course Category is Required !',
                    'course_id.required'=>'Course is Required !',
                    'varient_value.required'=>'Varient Type Name is Required !',
                    'sch_chapter_id.required'=>'Varient Value  is Required !',
                    
                ]
                );
                
		        $sub_id=$_POST['sch_subject_id']??0;
				$chap_id=$_POST['sch_chapter_id']??0;
				$vvt =$_POST['varient_value']??0;
				
				$sub_info=DB::table('books')->where('Id',$sub_id)->get(); 
		        $ch_info=DB::table('lessons')->where('Id',$chap_id)->get();
				
				$myObj = new stdClass();
				$myObj->opt1 = ($_POST['opt1']!='') ? $_POST['opt1'] : rand(10,20);
				$myObj->opt2 = ($_POST['opt2']!='') ? $_POST['opt2'] : rand(10,20);
				$myObj->opt3 = ($_POST['opt3']!='') ? $_POST['opt3'] : rand(10,20);
				$myObj->opt4 = ($_POST['opt4']!='') ? $_POST['opt4'] : rand(10,20);
				//$myOPT = json_encode($myObj);

                $q=$_POST['ques'];
				$data['question_name'] = $q??'none';
				$data['course_cat_id'] = $_POST['course_cat_id'];
				$data['course_id'] = $_POST['course_id'];
				$data['varient_type_id'] = $_POST['varient_type'];
				$data['varient_value'] = $_POST['varient_value'];
				
				if($vvt=='text')
    			{
    			    $data['answer'] = $_POST['solu']??'';
				    
    			    
    			    $myObj->opt1 ='none';
    				$myObj->opt2 =  'none';
    				$myObj->opt3 =  'none';
    				$myObj->opt4 =  'none';
    			}
    			else
    			{
    			    $data['answer'] = $_POST['ans']??'opt1';
    			}
    			
    			$data['solutions']	= $_POST['solu']??'';
    			$data['solutions_img']	= $_POST['sol_img']??'';
    			
                $myOPT = json_encode($myObj);
				$data['options_name'] = $myOPT;
				
				$data['write_type_src']='written';
				$data['subject_id']=$sub_info[0]->Id??0;
				$data['chapter_id']=$ch_info[0]->Id??0;
				$data['subject_name']=$sub_info[0]->bookName??'';
				$data['chapter_name']=$ch_info[0]->lessonName??'';

				
				try {
					if($q!='')
					{
						$insert=DB::table('dtp_test_ques')->insertGetId($data);
					}
					
					//print_r($sch_sub_id);
				} catch (\Throwable $e) {
					echo  $e->getMessage();
					die();
				}
				
				
				$ccid=$_POST['course_cat_id'];
                $cid=$_POST['course_id'] ;
                $subid =$_POST['sch_subject_id'];
                $chapid=$_POST['sch_chapter_id'] ;
                $vtid=$_POST['varient_type'];
                $vvt =$_POST['varient_value'];
				
				return redirect('/dpp-create-question?ccid='.$ccid.'&cid='.$cid.'&subid='.$subid.'&chapid='.$chapid.'&vtid='.$vtid.'&vvt='.$vvt)
                ->with('success',' Question Added Successfully !');
                die();
		   }
        
        $title='dpt';$title1='dpt3';
        return view('admin_front.dpt_file.ques_upload',compact('title','title1'));
    }
    
    public function ck5pp_edit_ques(Request $request,$id)
    {
        if(count($_POST)>0)
        {
            //dd($_POST);
                $request->validate([
                    'course_cat_id'=>'required',
                    'course_id'=>'required',
                    'sch_subject_id'=>'required',
                    'sch_chapter_id'=>'required',
                    
                    'varient_type'=>'required',
                    'varient_value'=>'required',
                    
                    
                ],
                [
                    'sch_subject_id.required'=>'Subject Name is Required !',
                    'sch_chapter_id.required'=>'Chapter Name is Required !',
                    'course_cat_id.required'=>'Course Category is Required !',
                    'course_id.required'=>'Course is Required !',
                    'varient_value.required'=>'Varient Type Name is Required !',
                    'sch_chapter_id.required'=>'Varient Value  is Required !',
                    
                ]
                );
                
		        $sub_id=$_POST['sch_subject_id']??0;
				$chap_id=$_POST['sch_chapter_id']??0;
				$vvt =$_POST['varient_value']??0;
				
				$sub_info=DB::table('books')->where('Id',$sub_id)->get(); 
		        $ch_info=DB::table('lessons')->where('Id',$chap_id)->get();
				
				$myObj = new stdClass();
				$myObj->opt1 = ($_POST['opt1']!='') ? $_POST['opt1'] : rand(10,20);
				$myObj->opt2 = ($_POST['opt2']!='') ? $_POST['opt2'] : rand(10,20);
				$myObj->opt3 = ($_POST['opt3']!='') ? $_POST['opt3'] : rand(10,20);
				$myObj->opt4 = ($_POST['opt4']!='') ? $_POST['opt4'] : rand(10,20);
				//$myOPT = json_encode($myObj);

                $q=$_POST['ques'];
				$data['question_name'] = $q??'none';
				$data['course_cat_id'] = $_POST['course_cat_id'];
				$data['course_id'] = $_POST['course_id'];
				$data['varient_type_id'] = $_POST['varient_type'];
				$data['varient_value'] = $_POST['varient_value'];
				
				if($vvt=='text')
    			{
    			    $data['answer'] = $_POST['solu']??'';
				    
    			    
    			    $myObj->opt1 ='none';
    				$myObj->opt2 =  'none';
    				$myObj->opt3 =  'none';
    				$myObj->opt4 =  'none';
    			}
    			else
    			{
    			    $data['answer'] = $_POST['ans']??'opt1';
				    
    			}
    			
    			$data['solutions']	= $_POST['solu']??'';
    			$data['solutions_img']	= $_POST['sol_img']??'';
    			
                $myOPT = json_encode($myObj);
				$data['options_name'] = $myOPT;
				
				$data['write_type_src']='written';
				$data['subject_id']=$sub_info[0]->Id??0;
				$data['chapter_id']=$ch_info[0]->Id??0;
				$data['subject_name']=$sub_info[0]->bookName??'';
				$data['chapter_name']=$ch_info[0]->lessonName??'';

				
				try {
					if($q!='')
					{
						$insert=DB::table('dtp_test_ques')->where('id',$id)->update($data);
					}
					
					//print_r($sch_sub_id);
				} catch (\Throwable $e) {
					echo  $e->getMessage();
					die();
				}
				
				
				$ccid=$_POST['course_cat_id'];
                $cid=$_POST['course_id'] ;
                $subid =$_POST['sch_subject_id'];
                $chapid=$_POST['sch_chapter_id'] ;
                $vtid=$_POST['varient_type'];
                $vvt =$_POST['varient_value'];
				
				return redirect('/dpp-edit-question/'.$id.'?ccid='.$ccid.'&cid='.$cid.'&subid='.$subid.'&chapid='.$chapid.'&vtid='.$vtid.'&vvt='.$vvt)
                ->with('success',' Question Updated Successfully !');
                die();
		   }
        $ques_lists=DB::table('dtp_test_ques')->where('id',$id)->get();
        if(count($ques_lists)==0)
        {
            return redirect()->back()->with('info',' This Question Not Found try again !');
        }
        
        $title='dpt';$title1='dpt3';$page_name1='Edit Question';
        $ques_lists=$ques_lists[0];
        return view('admin_front.dpt_file.edit_ques_upload',compact('title','title1','ques_lists','page_name1'));
    }
    
    
}
