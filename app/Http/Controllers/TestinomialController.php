<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use DB;
class TestinomialController extends Controller
{
    public function index()
    {
        $testinomials=DB::table('testinomials')->get();
        return view('admin.testinomial.index', compact('testinomials'));
    }

    
    public function create()
    {
        //
    }

    
    public function store(Request $request)
    {
        // dd($_POST);
        $validatedData = $request->validate([
            'cname'=>'required',
            'degi'=>'required',
            'des'=>'required'
            
        ]);
        
        
        $data['name']=$request->cname;
        $data['designation']=$request->degi;
        $data['address']=$request->address;
        $data['descr']=$request->des;
        if($_FILES['m_img']['name']!="")
        {
            $validatedData = $request->validate([
                
                'm_img' => 'required|file|mimes:jpg,jpeg,bmp,png'
            ]);
            $fileName = time().str_replace(' ', '',$_FILES['m_img']['name']);
            $img=$request->m_img->move(public_path('uploads/team/'), $fileName);
            $data['img']='uploads/team/'.$fileName;
        }
        
        $ids= DB::table('testinomials')->insertGetId($data);
        if($ids)
        {
            $st='success';$mess='You have successfully Created Testinomials Profile.';
        }
        else
        {
            $st='error';$mess='Error while add this details try again.';
        }
        return back() ->with($st,$mess);
    }

    public function show($id)
    {
        //
    }

    public function edit($id)
    {
        //
    }

   
    public function update(Request $request, $id)
    {
        //dd($_POST);
        $validatedData = $request->validate([
            'cname'=>'required',
            'degi'=>'required',
            'des'=>'required'
            
        ]);
        
        
        $data['name']=$request->cname;
        $data['designation']=$request->degi;
        $data['address']=$request->address;
        $data['descr']=$request->des;
        if($_FILES['m_img']['name']!="")
        {
            $validatedData = $request->validate([
                
                'm_img' => 'required|file|mimes:jpg,jpeg,bmp,png'
            ]);
            $fileName = time().str_replace(' ', '',$_FILES['m_img']['name']);
            $img=$request->m_img->move(public_path('uploads/team/'), $fileName);
            $data['img']='uploads/team/'.$fileName;
        }
        
        $ids= DB::table('testinomials')->where('id',$request->upid)->update($data);
        if($ids)
        {
            $st='success';$mess='You have successfully Updated Testinomials Profile.';
        }
        else
        {
            $st='error';$mess='Error while add this details try again.';
        }
        return back() ->with($st,$mess);
    }

    
    public function destroy($id)
    {
        //
    }
}
