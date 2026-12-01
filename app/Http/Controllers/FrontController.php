<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use DB;
use Session;
use Illuminate\Support\Facades\File;
use Carbon\Carbon;
use Illuminate\Support\Str;

class FrontController extends Controller
{
    public function index()
    {

        $our_client=DB::table('our_clients')->where('status',1)->get();
        //dd($our_client);
        $testinomials=DB::table('testinomials')->where('status',1)->get();
        $our_services=DB::table('our_services')->where('status',1)->get();
        $our_client_works=DB::table('our_clients_works')->where('status',1)->where('show_order','>',0)->orderBy('show_order','DESC')->get();
        return view('fornt.index',compact('our_client','testinomials','our_services','our_client_works'));
        return view('fornt.index1');
    }
    
    public function indexNew()
    {
        $our_client       = DB::table('our_clients')->where('status', 1)->get();
        $testinomials     = DB::table('testinomials')->where('status', 1)->get();
        $our_services     = DB::table('our_services')->where('status', 1)->get();
        $our_client_works = DB::table('our_clients_works')
                                ->where('status', 1)
                                ->where('show_order', '>', 0)
                                ->orderBy('show_order', 'DESC')
                                ->get();
     
        // Portfolio: active categories
        $portfolio_categories = DB::table('service_category')
                                    ->where('status', 1)
                                    ->orderBy('id', 'ASC')
                                    ->get();
     
        // Portfolio: active works, eager-load category name via join
        $portfolio_works = DB::table('works')
                              ->where('works.status', 1)
                              ->leftJoin('service_category', 'works.category', '=', 'service_category.id')
                              ->select(
                                  'works.*',
                                  'service_category.name as category_name'
                              )
                              ->orderBy('works.id', 'DESC')
                              ->get();
        $team_members = DB::table('teams')
                        ->where('status', 1)
                        ->orderBy('show_order', 'ASC')
                        ->get();
     
        return view('newfront.index', compact(
            'our_client',
            'testinomials',
            'our_services',
            'our_client_works',
            'portfolio_categories',
            'portfolio_works',
            'team_members'
        ));
    }
    
    function indexHome()
    {
        $our_client       = DB::table('our_clients')->where('status', 1)->get();
        $testinomials     = DB::table('testinomials')->where('status', 1)->get();
        $our_services     = DB::table('our_services')->where('status', 1)->get();
        $our_client_works = DB::table('our_clients_works')
                                ->where('status', 1)
                                ->where('show_order', '>', 0)
                                ->orderBy('show_order', 'DESC')
                                ->get();
     
        // Portfolio: active categories
        $portfolio_categories = DB::table('service_category')
                                    ->where('status', 1)
                                    ->orderBy('id', 'ASC')
                                    ->get();
     
        // Portfolio: active works, eager-load category name via join
        $portfolio_works = DB::table('works')
                              ->where('works.status', 1)
                              ->leftJoin('service_category', 'works.category', '=', 'service_category.id')
                              ->select(
                                  'works.*',
                                  'service_category.name as category_name'
                              )
                              ->orderBy('works.id', 'DESC')
                              ->get();
        $team_members = DB::table('teams')
                        ->where('status', 1)
                        ->orderBy('show_order', 'ASC')
                        ->get();
     
        return view('newfront.indexHome', compact(
            'our_client',
            'testinomials',
            'our_services',
            'our_client_works',
            'portfolio_categories',
            'portfolio_works',
            'team_members'
        ));
    }
    
    // Redesigned homepage preview (/new-home). Swap into '/' once approved.
    public function newHome()
    {
        $our_client   = DB::table('our_clients')->where('status', 1)->get();
        $testinomials = DB::table('testinomials')->where('status', 1)->get();
        $our_services = DB::table('our_services')->where('status', 1)->get();
        $works = DB::table('works')
            ->join('service_category', 'works.category', '=', 'service_category.id')
            ->select('works.*', 'service_category.name as category_name')
            ->where('works.status', 1)
            ->where('service_category.status', 1)
            ->orderBy('service_category.name')
            ->orderBy('works.id', 'DESC')
            ->get();
        $worksByCategory = $works->groupBy('category_name');
        $team_members = DB::table('teams')->where('status', 1)->orderBy('show_order')->orderBy('id')->get();

        return view('site.home', compact('our_client', 'testinomials', 'our_services', 'worksByCategory', 'team_members'));
    }

    public function detail($id)
    {
        // Extract numeric ID whether it's a plain ID ("14") or a slug ("my-project-title-14")
        $realId = Str::afterLast($id, '-');
        if (!is_numeric($realId)) {
            $realId = $id;
        }
    
        // Fetch the requested work with its category name
        $work = DB::table('works')
                   ->where('works.id', $realId)
                   ->where('works.status', 1)
                   ->leftJoin('service_category', 'works.category', '=', 'service_category.id')
                   ->select('works.*', 'service_category.name as category_name')
                   ->first();
    
        // 404 if not found
        if (!$work) return response()->view('site.404', [], 404);
    
        // Fetch up to 4 related works from the same category (excluding current)
        $related_works = DB::table('works')
                            ->where('works.status', 1)
                            ->where('works.category', $work->category)
                            ->where('works.id', '!=', $realId)
                            ->leftJoin('service_category', 'works.category', '=', 'service_category.id')
                            ->select('works.*', 'service_category.name as category_name')
                            ->orderBy('works.id', 'DESC')
                            ->limit(4)
                            ->get();
    
        return view('site.portfolio', compact('work', 'related_works'));
    }
    
    function privacy_policy()
    {
        return view('site.legal.privacy');
    }
    
    function terms()
    {
        return view('site.legal.terms');
    }
    
    function disclaimer()
    {
        return view('site.legal.disclaimer');
    }
    
    function cookies_policy()
    {
        return view('site.legal.cookies');
    }
    
    function refund_policy()
    {
        return view('site.legal.refund');
    }
    
    public function user_login(Request $request)
    {
        if ($request->isMethod('post')) {
    
            $email = $request->email;
            $password = $request->password;
    
            // Fetch user from DB
            $user = DB::table('users')
                        ->where('email', $email)
                        ->where('password', $password) // since password is plain
                        ->first();
    
            if ($user) {
    
                // Save session
                Session::put('key', 'user');
                Session::put('id', $user->id);
                Session::put('email', $user->email);
    
                return redirect()->route('user.dashboard')
                                 ->with('success', 'Login successful!');
            } 
            else {
                return back()->with('error', 'Invalid email or password')->withInput();
            }
        }
    
        return view('site.login');
    }
    
    public function thankyou(Request $request)
    {
        // You can also fetch flash message or API key from session
        $successMessage = session('success', 'Thank you for your purchase!');

        // Latest package bought by the signed-in user (user_packages has no expiry column)
        $lastPackage = null;
        if (Session::get('email')) {
            $lastPackage = DB::table('user_packages')
                ->leftJoin('packages', 'user_packages.package_id', '=', 'packages.id')
                ->where('user_packages.email', Session::get('email'))
                ->orderBy('user_packages.id', 'desc')
                ->select('user_packages.*', 'packages.name', 'packages.duration')
                ->first();
        }

        return view('site.thankyou', compact('successMessage', 'lastPackage'));
    }
    
    public function purchasePackage(Request $request)
    {
        $package = DB::table('packages')->where('id', $request->package_id)->first();
    
        if (!$package) {
            return response()->json(['status' => 'error', 'message' => 'Invalid package'], 400);
        }
    
        DB::table('user_packages')->insert([
            'email'      => Session::get('email'),
            'package_id' => $package->id,
            'status'     => 'active',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        
        DB::table('qualityPackages')->increment('fetchlimit', $package->duration);
    
        return response()->json([
            'status' => 'success',
            'message' => 'Package activated successfully!',
            'redirect_url' => route('thankyou')
        ]);
    }
    
    function buyPackage($id)
    {
        $package = DB::table('packages')->where('id', $id)->first();

        if (!$package) {
            return redirect()->back()->with('error', 'Package not found.');
        }

        // Show checkout page (with Razorpay/Stripe/PayPal)
        return view('site.checkout', compact('package'));
    }
    
    public function package()
    {
        return view('fornt.package');
    }
    
    public function service_details($slug)
    {
        $ser_del=DB::table('our_services')->where('status',1)->where('slug',$slug??'na')->get();
        if(count($ser_del)==0)
        {
            return  redirect('/');
        }
        $ser_del=$ser_del[0];
        $works = DB::table('works')
            ->leftJoin('service_category', 'works.category', '=', 'service_category.id')
            ->select('works.*', 'service_category.name as category_name')
            ->where('works.status', 1)
            ->orderBy('works.id', 'DESC')
            ->limit(3)
            ->get();
        return view('site.service',compact('slug','ser_del','works'));
    }
    
    public function contact_us(Request $request)
    {
        if ($request->isMethod('post')) {
            $validatedData = $request->validate([
                'name'    => 'required|string|max:255',
                'mobile'  => 'required|numeric|digits_between:10,11',
                'email'   => 'required|email',
                'message' => 'required|string',
            ]);
    
            $data['name']       = $request->name;
            $data['mobile']     = $request->mobile;
            $data['email']      = $request->email;
            $data['message']    = $request->message;
            $data['created_at'] = now();
    
            $id = DB::table('contact_us')->insertGetId($data);
    
            return response()->json([
                'status'  => $id ? 'success' : 'error',
                'message' => $id
                    ? 'You have successfully sent your message. We will contact you soon.'
                    : 'Error while submitting your details. Please try again.',
            ]);
        }
    
        return view('site.contact');
    }
    
    public function comming_soon($slug='na')
    {
        $ser_del=DB::table('our_services')->where('status',1)->where('slug',$slug??'na')->get();
        if(count($ser_del) > 0)
        {
            return  $this->service_details($slug);
        }
        return response()->view('site.404', [], 404);
    }
    public function foldertoDB()
    {
        $folderPath = public_path('uploads/client_data');  // Access the public/uploads folder

        // Check if the folder exists
        if (File::exists($folderPath))
        {
            // Get all files in the folder
            $files = File::files($folderPath);

              // dd($files);
                foreach ($files as $file) {
                    // Extract file data, like name, size, and path
                    $fileName = $file->getFilename();
                    $fileSize = $file->getSize();
                    $filePath = 'uploads/client_data/' . $file->getFilename();  // Path relative to public directory

                    // Insert data into the database
                    DB::table('our_clients')->insert([
                        'name' => ucwords(str_replace('.PNG','',$fileName)),
                        'alt' =>'Shammtech IT Client',
                        'logo_img' => $filePath,  // Store the relative path in the database
                        
                    ]);
            }
        }
    }
}
