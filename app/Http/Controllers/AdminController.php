<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use DB;
use Session;
class AdminController extends Controller
{
    public function dashboard()
    {
        $title='dashboard';
        
        return view('admin.dashboard.home',compact('title'));
    }
    
    function qualityLogs()
    {
        $title='Quality Logs';
        $logs = DB::table('qualityLogs')->orderBy('id', 'desc')->get();
        return view('admin.quality.logs',compact('title','logs'));
    }
    
    function updateLimit(Request $request)
    {
        if(count($_POST) > 0)
        {
            DB::table('qualityPackages')->update(['fetchlimit' => $request->limit]);
            return response()->json([
                'success' => true,
                'message' => 'Limit updated successfully',
            ]);
        }
        $title='Quality Limit';
        
        return view('admin.quality.limit',compact('title'));
    }
    
    public function login(Request $request)
    {
        if(count($_POST) > 0)
        {
            $admin_info = DB::table('admin')->where('email',$request->email??'nono')->where('password',$request->password??'nono')->get();
            if(count($admin_info) > 0)
            {
                $admin_info=$admin_info[0];
                Session::put('key','admin');
                return  redirect('/admin/dashboard');
            }
            else
            {
                return redirect()->back()->with('error','This Account not authorized');
                
            }
        }
        return view('admin.auth.login');
        
       
    }
    public function contact_us(Request $request)
    {
        $title='contact_us';
        $con_list = DB::table('contact_us')->get();
        if(isset($_GET['delid']))
        {
            DB::table('contact_us')->where('id',$request->delid??0)->delete();
            return redirect()->back()->with('success','Contact Details Deleted successfully');
        }
        return view('admin.dashboard.contact_us',compact('title','con_list'));
    }
    
    
    public function ckeditor_image_upload(Request $request)
    {
        $upload_dir = public_path('/uploads/ckeditor_ser/');

        if ($_FILES['upload']) 
        {
            // Get the file info
            $file = $_FILES['upload'];
            $target_file = $upload_dir . basename($file['name']);
            $imageFileType = pathinfo($target_file, PATHINFO_EXTENSION);

            // Check if it's a valid image (this can be enhanced further)
            if (in_array($imageFileType, ['jpg', 'jpeg', 'png', 'gif'])) 
            {
                $fileName = time().str_replace(' ', '',$_FILES['upload']['name']);
                $img=$request->upload->move(public_path('uploads/ckeditor_ser/'), $fileName);
                if ($img) {
                    // Return the URL of the uploaded image in a JSON format
                    echo json_encode([
                        'uploaded' => true,
                        'fileName' => basename($file['name']),
                        'url' => url('uploads/ckeditor_ser/') . '/'.$fileName
                    ]);
                } else {
                    echo json_encode(['uploaded' => false, 'error' => 'Failed to upload image.']);
                }
            } else {
                echo json_encode(['uploaded' => false, 'error' => 'Invalid image type.']);
            }
        }
        else
        {
            echo json_encode(['uploaded' => false, 'error' => 'Missing Some Data.']);
        }
    }
    public function logout()
    {
        Session::flush();
        return  redirect('/admin/dashboard');
    }
    
}
