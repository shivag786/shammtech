<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use DB;
use Session;
class UserController extends Controller
{
    public function dashboard()
    {
        $title = 'Quality Logs';
    
        // Default — today
        $logs = DB::table('qualityLogs')
            ->whereDate('created_at', date('Y-m-d'))
            ->orderBy('id', 'desc')
            ->get();
        $getCredits = DB::table('qualityPackages')->get();
        $availableCredits = $getCredits[0]->fetchlimit;
    
        return view('user.quality.logs', compact('title', 'logs', 'availableCredits'));
    }
    
    public function filterLogs(Request $request)
    {
        $range = $request->range;
    
        if ($range == "today") {
            $logs = DB::table("qualityLogs")
                ->whereDate("created_at", today())
                ->get();
    
        } elseif ($range == "yesterday") {
            $logs = DB::table("qualityLogs")
                ->whereDate("created_at", today()->subDay())
                ->get();
    
        } elseif ($range == "7days") {
            $logs = DB::table("qualityLogs")
                ->where("created_at", ">=", now()->subDays(7))
                ->get();
    
        } elseif ($range == "3months") {
            $logs = DB::table("qualityLogs")
                ->where("created_at", ">=", now()->subMonths(3))
                ->get();
    
        } elseif ($range == "custom") {
    
            $start = $request->start;
            $end = $request->end;
    
            $logs = DB::table("qualityLogs")
                ->whereDate("created_at", ">=", $start)
                ->whereDate("created_at", "<=", $end)
                ->get();
    
        } else {
            $logs = collect([]);
        }
    
        return response()->json($logs);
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
        return  redirect('/user/dashboard');
    }
    
    public function index()
    {
        return view('admin.users.index');
    }
    public function role_index()
    {
        return view('admin.users.role_permission');
    }
    public function list()
    {
        $users = DB::table('users')
            ->leftJoin('roles', 'users.role_id', '=', 'roles.id')
            ->select('users.*', 'roles.name as role_name')
            ->get();

        foreach ($users as $u) {
            $u->permissions = DB::table('role_permissions')
                ->join('permissions', 'role_permissions.permission_id', '=', 'permissions.id')
                ->where('role_permissions.role_id', $u->role_id)
                ->pluck('permissions.slug')
                ->toArray();
        }

        return response()->json($users);
    }

    public function show($id)
    {
        $user = DB::table('users')->where('id', $id)->first();

        if (!$user) {
            return response()->json(['error' => 'User not found'], 404);
        }

        return response()->json($user);
    }
    public function save(Request $request)
    {
        $data = [
            'name' => $request->name,
            'email' => $request->email,
            'role_id' => $request->role_id,
        ];

        if ($request->id) {
            $old = DB::table('users')->where('id', $request->id)->first();
            DB::table('users')->where('id', $request->id)->update($data);
            $new = DB::table('users')->where('id', $request->id)->first();
            
            return response()->json(['status' => 'updated','message'=>'User Updated Successfully']);
        } else {
            $data['password'] =$pass= rand(11111,99999999); // default pass
            $ids=DB::table('users')->insertGetId($data);
            

            return response()->json(['status' => 'added']);
        }
    }

    public function delete(Request $req)
    {
        DB::table('users')->where('id', $req->id)->delete();
        return response()->json(['status' => 'deleted']);
    }
    
}
