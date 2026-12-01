<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Artisan;
use DB;
use Session;

class ServiceController extends Controller
{
   public function index(Request $request)
   {
        if(isset($_POST['delid']))
        {
            //dd($request->delid);
            $ids=DB::table('our_services')->where('id',$request->delid??0)->delete();
            if($ids)
            {
                $st='success';$mess='You have successfully Deleted Service Details.';
            }
            else
            {
                $st='error';$mess='Error while Delete this details try again.';
            }
            return back() ->with($st,$mess);
        }
        $our_services=DB::table('our_services')->get();
      
        return view('admin.service.index', compact('our_services'));
   }
   public function add_service(Request $request)
   {
        if(count($_POST) > 0)
        {
            $validatedData = $request->validate([
                'm_name'=>'required',
                'category_id'=>'required',
                'm_desc'=>'required'
                
            ]);
            
            $cat_name=DB::table('service_category')->where('id',$request->category_id??0)->get();
            $data['name']=$request->m_name;
            $data['cat_id']=$request->category_id;
            $data['cat_name']=$cat_name[0]->name??'N/a';
            $data['descr']=$request->m_desc;
            $data['slug']=str_replace(' ','-',strtolower($request->m_name)); 
            if($_FILES['m_img']['name']!="")
            {
                $validatedData = $request->validate([
                    
                    'm_img' => 'required|file|mimes:jpg,jpeg,bmp,png'
                ]);
                $fileName = time().str_replace(' ', '',$_FILES['m_img']['name']);
                $img=$request->m_img->move(public_path('uploads/service_img/'), $fileName);
                $data['img']='uploads/service_img/'.$fileName;
            }
            
            $ids= DB::table('our_services')->insertGetId($data);
            if($ids)
            {
                $st='success';$mess='You have successfully Created Service Details.';
            }
            else
            {
                $st='error';$mess='Error while add this details try again.';
            }
            return back() ->with($st,$mess);
        }
        return view('admin.service.add_service');
   }
   public function edit_service(Request $request,$id)
   {
        $our_services=DB::table('our_services')->where('id',$id??0)->get();
        $type='Update Service';
        if(count($our_services)==0)
        {
            $st='error';$mess='Service Data Not Exist.';
            return back() ->with($st,$mess);
        }
        $our_services=$our_services[0];
        if(count($_POST) > 0)
        {
            // dd($_POST);
            // $validatedData = $request->validate([
            //     'm_name'=>'required',
            //     'category_id'=>'required',
            //     'm_desc'=>'required'
                
            // ]);
            
            $cat_name=DB::table('service_category')->where('id',$request->category_id??0)->get();
            $data['name']=$request->m_name;
            $data['cat_id']=$request->category_id;
            $data['cat_name']=$cat_name[0]->name??'N/a';
            $data['descr']=$request->m_desc;
            $data['slug']=str_replace(' ','-',strtolower($request->m_name)); 
            if($_FILES['m_img']['name']!="")
            {
                $validatedData = $request->validate([
                    
                    'm_img' => 'required|file|mimes:jpg,jpeg,bmp,png'
                ]);
                $fileName = time().str_replace(' ', '',$_FILES['m_img']['name']);
                $img=$request->m_img->move(public_path('uploads/service_img/'), $fileName);
                $data['img']='uploads/service_img/'.$fileName;
            }
            
            $ids= DB::table('our_services')->where('id',$request->id??0)->update($data);
            if($ids)
            {
                $st='success';$mess='You have successfully Updated Service Details.';
            }
            else
            {
                $st='error';$mess='Error while add this details try again.';
            }
            return back() ->with($st,$mess);
        }
        return view('admin.service.add_service',compact('our_services','type'));
   }

   public function setting_index(Request $request)
    {
        $setting = DB::table('settings')->get();
        $title="settings";
        if(count($_POST))
        {
            // print_r($_POST);
            // die();
            if(isset($_POST['savenew']))
            {
                $validatedData = $request->validate([ 
                    'name'=>'required',
                    'value'=>'required'
                    
                    ]);
                $data=[
                    'name'=>$request->name,
                    'value'=>$request->value
                    
                ];
                $i= DB::table('settings')->insertGetId($data);
                return back() ->with('success','You have successfully Added Settings.');
            }
            else
            {
                $data=[
                    'value'=>$request->value1
                    
                ];
                $i= DB::table('settings')->where('id',$request->id)->update($data);
            }
            
        // print_r($i);
        // die();
        return back() ->with('success','You have successfully Updated Settings.');
        }
       return view('admin.setting.index',compact('setting','title'));
    }
    
    public function clearCache()
    {
        // Clearing various caches
        Artisan::call('cache:clear');
        Artisan::call('config:clear');
        Artisan::call('route:clear');
        Artisan::call('view:clear');

        // Return a success message
        return response()->json(['message' => 'Cache cleared successfully!']);
    }
}
