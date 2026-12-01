<?php

namespace App\Http\Controllers;
use Session;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class MeetController extends Controller
{
    public function index(Request $request)
    {
        $mid = Str::random(5).'-'.Str::random(5).'-'.Str::random(5).'-'.Str::random(5);
        //dd($mid);
        return view('user_meet.meeting_home',compact('mid'));
    }
    public function create_meeting(Request $request,$mid)
    {
        return view('user_meet.video_m',compact('mid'));
    }
    public function join_meeting(Request $request,$mid)
    {
        Session::put('mid',$mid);
        if(Session::has('user'))
        {
            return view('user_meet.video_join');
        }
       return redirect('register/');
    }
    public function register(Request $request)
    {
        if(count($_POST)>0)
        {
            $mid=Session::get('mid')??0;
            Session::put('user',$_POST);
            return redirect('/join/'.$mid);
        }
        return view('user_meet.register');
    }
    public function call_out(Request $request)
    {
        Session::flush();
        return redirect('/create-meeting');
    }
    
}
