<?php

namespace App\Http\Controllers;
use Session;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\DB;

class MeetController extends Controller
{
    public function index(Request $request)
    {
       
        // echo "<pre>";
        // print_r(Session::all());
        // die();
        $mid = Str::random(5).'-'.Str::random(5).'-'.Str::random(5).'-'.Str::random(5);
        //dd($mid);
        $mid=trim($mid);
        return view('meeting_home',compact('mid'));
    }
    public function login(Request $request)
    {
       $pre_url=Session::get('pre_url')??'/meeting-list';
        if(count($_GET)>0)
        {
            try 
            {
                $otp_config=DB::table('otp_less_config')->get();
                $headers = [
                    'Content-Type' => 'application/json',
                    'clientId' => $otp_config[0]->client_id, 
                    'clientSecret' => $otp_config[0]->secret_id
                ];
        
                $body = [
                    'token' => $request->token??'dd'
                ];
        
                $response = Http::withHeaders($headers)->post('https://user-auth.otpless.app/auth/v1/validate/token', $body);
        
                // echo $response->status();
                //dd($otp_config);
                if ($response->successful()) 
                {
                    // // Handle success
                    // echo $response->body();
                    $api_res=json_decode($response->body());
                    $mobile=$api_res->identities[0]->identityValue??'none';
                    $mobile=substr($mobile, 2);
                    $userinfo1=DB::table('admin_guest')->where('mobile',$mobile)->get();
                    if(count($userinfo1) == 0)
                    {
                       $data=[
                                'name'=> 'Guest-'.rand(1000,9999),
                                'mobile'=> $mobile,
                        ];
                        $ids= DB::table('admin_guest')->insertGetId($data);
                        
                    }
                    $userinfo1=DB::table('admin_guest')->where('mobile',$mobile)->get();
                    
                    //dd($userinfo1);
                    $mid=Session::get('mid')??0;
                    Session::put('key',$userinfo1[0]);
                    //dd(Session::get('user'));
                    return redirect('/meeting-list');
                    
                } 
                else 
                {
                    // Handle error
                    //echo "Error: " . $response->status();
                    $api_res=json_decode($response->body());
                   
                    //dd($api_res);
                    
                    return  redirect('/admin') ->with('error',$api_res->message.' '.$api_res->description);
                }
            } 
            catch (\Exception $e) {

                //dd($e);
                return  redirect('/admin') ->with('error','Server Error');
            }
            
            
        }
         
        return view('register',compact('pre_url'));
        die();
        $admin_info = DB::table('admin')->where('email',$request->email??'nono')->where('password',$request->password??'nono')->get();
        if(count($admin_info) > 0)
        {
            $admin_info=$admin_info[0];
            Session::put('key','admin');
             return  redirect('/meeting-list');
        }
        else
        {
            Session::flash('error','This Account not authorized');
        }
        return view('admin.auth.login');
        
    }
    public function meeting_list(Request $request)
    {
      
        $title='dashboard';
        //dd(Session::get('key'));
        $admin_info = DB::table('admin_guest')->where('id',Session::get('key')->id??1)->get();
        $admin_info=$admin_info[0];
       
        $mid = Str::random(5).'-'.Str::random(5).'-'.Str::random(5).'-'.Str::random(5);
        $mlist = DB::table('meetings')->where('mobile',Session::get('key')->mobile??1)->orderBy('created_at','DESC')->get();
        $mid=trim($mid);
        if(isset($_GET['delid']))
        {
            DB::table('meetings')->where('meet_id',trim($_GET['delid']))->delete();
            return redirect()->back()->with('success','Meeting Deleted successfully');
        }
        //dd($mid);
        return view('admin.meeting_list',compact('mlist','mid','admin_info'));
    }
    public function batch_meeting_create(Request $request)
    {
        if(count($_POST)>0)
        {
            dd($_POST);
        }
        $mid = Str::random(5).'-'.Str::random(5).'-'.Str::random(5).'-'.Str::random(5); 
        return view('admin.batch_meeting_create',compact('mid'));
    }
    public function create_meeting(Request $request,$mid)
    {
        date_default_timezone_set('Asia/Kolkata');
        // if(count($_POST)>0)
        // {
        //     echo date('Y-m-d H:i',strtotime($request->meet_date_time));
        //     dd($_POST);
        // }
        $by=$request->type??'student';
        $mtype=$request->mtype??'instent';
        $mob=Session::get('user')->mobile??'00';
        if($by=='admin')
        {
            $mob=Session::get('key')->mobile??'9966554455';
        }
        $this->meet_insert( $request,$mob,trim($mid),$by,$mtype);
        if($mtype=='instent')
        {
            $meet_info= DB::table('meetings')->where('meet_id',trim($mid))->get();
            if(count($meet_info) <=0 )
            {
                return redirect()->back()->with('error','Meeting Not Exist ');
            }
            
            $meet_info[0]->meet_date_time;
             $d1=date('Y-m-d H:i:s');
            //die();
            //echo "<pre>";
            $start = date_create($d1);
            $end = date_create($meet_info[0]->meet_date_time);
            $diff1 = date_diff($start, $end);
            date_add($end, date_interval_create_from_date_string($meet_info[0]->duration.' minutes'));
            $diff = date_diff($start, $end);
           
            if ($start > $end) 
            {
                $mess= "Meeting Expired at  ".date("d-m-Y h:i A",strtotime($meet_info[0]->meet_date_time. ' +'.$meet_info[0]->duration.' minutes'));
                return redirect('/meeting-list')->with('error',$mess);
            }
            if($diff->days > 0)
            {
                $mess= "Meeting Start at ".date("d-m-Y h:i A",strtotime($meet_info[0]->meet_date_time));
                return redirect('/meeting-list')->with('error',$mess);
            }
            $mins=floor(($meet_info[0]->duration*1000*60)-(($diff1->i*1000*60)+abs(($diff1->s*1000))));
            //  print_r($mins);
            // die();
            if($mins <=0 )
            {
                $mess= "Meeting Expired at  ".date("d-m-Y h:i A",strtotime($meet_info[0]->meet_date_time. ' +'.$meet_info[0]->duration.' minutes'));
                return redirect('/meeting-list')->with('error',$mess);
            }
            //die();
            return view('video_m',compact('mid','mins'));
        }
        else
        {
            return redirect()->back()->with('success','Meeting Created successfully');
        }
        
    }
    public function join_meeting(Request $request,$mid)
    {
        // dd(url()->current());
        date_default_timezone_set('Asia/Kolkata');
        $uid=$request->user_id??0;
        $meet_info= DB::table('meetings')->where('meet_id',trim($mid))->get();
        //dd(trim($mid));
        if(count($meet_info) ==0)
        {
            return redirect('/')->with('error','Invalid Join Meeting Id Please try again !');
        }
        $meet_info= DB::table('meetings')->where('meet_id',trim($mid))->get();
        if(count($meet_info) <=0 )
        {
            return redirect()->back()->with('error','Meeting Not Exist ');
        }
        $meet_info[0]->meet_date_time;
         $d1=date('Y-m-d H:i:s');
        //  echo $meet_info[0]->duration;
        // die();
        // echo "<pre>";
        $start = date_create($d1);
        $end = date_create($meet_info[0]->meet_date_time);
        date_add($end, date_interval_create_from_date_string($meet_info[0]->duration.' minutes'));
        $diff = date_diff($start, $end);
        if ($start > $end) 
        {
            $mess= "Meeting Expired at  ".date("d-m-Y h:i A",strtotime($meet_info[0]->meet_date_time. ' +'.$meet_info[0]->duration.' minutes'));
            return redirect('/')->with('error',$mess);
        }
        
    //   print_r($diff);
    //     die();
        if($diff->days > 0)
        {
            $mess= "Meeting Start at ".date("d-m-Y h:i A",strtotime($meet_info[0]->meet_date_time));
            return redirect('/')->with('error',$mess);
        }
        $mins=floor(($meet_info[0]->duration*1000*60)-(($diff->i*1000*60)+abs(($diff->s*1000))));
        // print_r($mins);
        // print_r($diff);
        // die();
        if($mins <=0 )
        {
            $mess= "Meeting Expired at  ".date("d-m-Y h:i A",strtotime($meet_info[0]->meet_date_time. ' +'.$meet_info[0]->duration.' minutes'));
            return redirect('/')->with('error',$mess);
        }
        if(Session::has('user'))
        {
            $uid=Session::get('user')->Id??Session::get('user')->id??0;
        }
        // dd(count($batch_ids));
        $userinfo1=DB::table('users')->where('Id',$uid)->get();
        if($meet_info[0]->course_id!=0 && $meet_info[0]->batch_id!=0)
        {
            $batch_ids=DB::table('batches_students')->where('course_id',$meet_info[0]->course_id??0) ->where('batch_id',$meet_info[0]->batch_id??0)->where('user_id',$uid)->get();
        
            if(count($batch_ids) <= 0)
            {
                return redirect('/')->with('error','This Class Not exist in your batch !');
            }
        }
        
        //dd(($userinfo1));
        if(count($userinfo1) > 0)
        {
            
            Session::put('user',$userinfo1[0]);
            $mobile=Session::get('user')->mobno??'00';
        }
        if(Session::has('user_table'))
        {
            $userinfo1=DB::table('users_guest')->where('id',$uid)->get();
            Session::put('user',$userinfo1[0]);
            $mobile=Session::get('user')->mobile??'00';
        }
        Session::put('pre_url',url()->current());
        Session::put('mid',$mid);
        $j_std= DB::table('meetings_join')->where('meet_id',trim($mid))->get();
        DB::table('meetings')->where('meet_id',trim($mid))->update(['joined_student'=> count($j_std)]);
        if(Session::has('user'))
        {
            
            $cnckh= DB::table('meetings_join')->where('user_mobile',trim($mobile))->where('meet_id',trim($mid))->get();
            if(count($cnckh)==0)
            {
                $data=[
                    'user_mobile'=> $mobile,
                    'user_id'=> $uid??0,
                    'meet_id'=> $mid??'00',
                    'join_date'=> date('Y-m-d'),
                                 
                ];
                $ids= DB::table('meetings_join')->insertGetId($data);
                $j_std= DB::table('meetings_join')->where('meet_id',trim($mid))->get();
                DB::table('meetings')->where('meet_id',trim($mid))->update(['joined_student'=> count($j_std)]);
            }
            
            return view('video_join');
        }
       return redirect('register/');
    }
    public function register(Request $request)
    {
        $pre_url=Session::get('pre_url')??'/';
        if(count($_GET)>0)
        {
            try 
            {
                $otp_config=DB::table('otp_less_config')->get();
                $headers = [
                    'Content-Type' => 'application/json',
                    'clientId' => $otp_config[0]->client_id, 
                    'clientSecret' => $otp_config[0]->secret_id
                ];
        
                $body = [
                    'token' => $request->token??'dd'
                ];
        
                $response = Http::withHeaders($headers)->post('https://user-auth.otpless.app/auth/v1/validate/token', $body);
        
                // echo $response->status();
                // dd($response->body());
                if ($response->successful()) 
                {
                    // // Handle success
                    // echo $response->body();
                    $api_res=json_decode($response->body());
                    $mobile=$api_res->identities[0]->identityValue??'none';
                    $mobile=substr($mobile, 2);
                    $userinfo1=DB::table('users')->where('mobile',$mobile)->get();
                    if(count($userinfo1) == 0)
                    {
                        $userinfo1=DB::table('users_guest')->where('mobile',$mobile)->get();
                        if(count($userinfo1) == 0)
                        {
                            $data=[
                                'name'=> 'Guest-'.rand(1000,9999),
                                'mobile'=> $mobile,
                                
                                             
                            ];
                            $ids= DB::table('users_guest')->insertGetId($data);
                        }
                        $userinfo1=DB::table('users_guest')->where('mobile',$mobile)->get();
                    }
                    $mid=Session::get('mid')??0;
                    Session::put('user',$userinfo1[0]);
                    //dd(Session::get('user'));
                    return redirect('/join/'.$mid);
                    
                } 
                else 
                {
                    // Handle error
                    //echo "Error: " . $response->status();
                    $api_res=json_decode($response->body());
                   
                    
                    return  redirect('register') ->with('error',$api_res->message.' '.$api_res->description);
                }
            } 
            catch (\Exception $e) {

                //dd($e);
                return  redirect('register') ->with('error','Server Error');
            }
            
            
        }
        
        return view('register',compact('pre_url'));
    }
    public function meet_insert(Request $request,$mob,$mid,$by,$mtype='instent')
    {
        date_default_timezone_set('Asia/Kolkata');
        $mobile=$mob??'00';
        $cnckh= DB::table('meetings')->where('meet_id',trim($mid))->get();
        $cls_info=DB::table('class')->where('Id',$request->course_id??0)->get();
        if(count($cnckh)==0)
        {
            $data=[
                'course_id'=> $request->course_id??0,
                'batch_id'=> $request->batch_id??0,
                'mobile'=> $mobile,
                'm_type'=> $mtype,
                'meet_id'=> $mid??'00',
                'meet_date'=> $request->meet_date_time??date('Y-m-d'),
                'meet_date_time'=> date('Y-m-d H:i',strtotime($request->meet_date_time??date('Y-m-d H:i'))),
                'duration'=> $request->duration??rand(20,30),
                'created_by'=> $by??'admin',
                'status'=>1               
            ];
            $ids= DB::table('meetings')->insertGetId($data);
            $batch_ids=DB::table('batches_students')->where('course_id',$request->course_id??0) ->where('batch_id',$request->batch_id??0)->get();
            foreach($batch_ids as $key=>$item) 
            {
                $uid=$item->user_id;
                $url=url('/').'/join/'.$mid;
                $noti_mess='Live Class - <i> '. $cls_info[0]->className .' </i> created ';
                $this->std_noti_save($uid,$url,$noti_mess);
            }
            
        }
    }
    public function std_noti_save($uid,$url,$noti_mess)
	{
	    $data_in_noti['user_id'] = $uid;
	    $data_in_noti['url'] = $url;
	    $data_in_noti['message'] = $noti_mess;
	    $data_in_noti['n_date'] = date('Y-m-d');
	    $insert_noti= DB::table('student_notifications')->insertGetId($data_in_noti);
	}
    public function call_out(Request $request)
    {
        
        return redirect('/');
    }
    public function logout(Request $request)
    {
        Session::flush();
       return  redirect('/meeting-list');
    }
   
   

    
}
