<?php

namespace App\Http\Controllers;

use App\Models\Course;
use Carbon\Carbon;
use DB;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function myhome($city, $id = null)
    {
        $schoolId = $id ?? 0;

        if (! $schoolId) {
            return redirect('/');
        }

        // 1. FIXED: leftJoin ke sath duplicate data hatane ke liye distinct aur subcategory_id null filter lagaya
        // Taaki sirf parent categories ka order load ho aur category duplicate na ho.
        $orderedCategories = DB::table('categories')
            ->join('school_menu_order', function ($join) {
                $join->on('categories.id', '=', 'school_menu_order.category_id')
                     ->whereNull('school_menu_order.subcategory_id'); // Sirf parent category ka order check karein
            })
            ->where('categories.school_id', $schoolId)
            ->where('categories.status', 1)
            ->orderBy('school_menu_order.sort_order', 'asc')
            ->select('categories.id', 'categories.name')
            ->distinct() // Duplicate rows strict level par clear karne ke liye
            ->get();

        if ($orderedCategories->isEmpty()) {
            $menuTree = [];

            return view('front.school_page', compact('menuTree'));
        }

        // 2. FIXED: Subcategories ko unke save kiye gaye order ke hisab se fetch kiya
        $categoryIds = $orderedCategories->pluck('id')->toArray();

        $allSubCategories = DB::table('sub_categories')
            ->join('school_menu_order', 'sub_categories.id', '=', 'school_menu_order.subcategory_id')
            ->whereIn('sub_categories.category_id', $categoryIds)
            ->where('sub_categories.status', 1)
            ->where('school_menu_order.school_id', $schoolId)
            ->orderBy('school_menu_order.sort_order', 'asc') // Subcategories ka saved order respect hoga
            ->select('sub_categories.id', 'sub_categories.category_id', 'sub_categories.title', 'sub_categories.content', 'sub_categories.pdf_path', 'sub_categories.image_path')
            ->get()
            ->groupBy('category_id');

        $menuTree = [];

        // 3. Tree Structure Generation
        foreach ($orderedCategories as $cat) {
            $submenusArray = [];

            // Agar is category ki select ki hui subcategories database me hain
            if (isset($allSubCategories[$cat->id])) {
                foreach ($allSubCategories[$cat->id] as $sub) {
                    $submenusArray[] = [
                        'id' => $sub->id,
                        'name' => $sub->title,
                        'content' => $sub->content,
                        'pdf_path' => $sub->pdf_path,
                        'image_path' => $sub->image_path,
                    ];
                }
            }

            // Response array binding
            $menuTree[$cat->id] = [
                'id' => $cat->id,
                'name' => $cat->name,
                'submenus' => $submenusArray,
            ];
        }

        $albums = DB::table('albums')
        ->where('status', 1)
        ->orderBy('event_date', 'desc')

        ->get();

        // Har album ki photos ko fetch karke object me attach kar denge
        foreach ($albums as $album) {
            $album->photos = DB::table('album_photos')
            ->where('album_id', $album->id)

            ->get();
        }
        $today = Carbon::today()->toDateString();

        // 1. Base Query Builder (Sirf common conditions rakhein, date filter nahi)
        $baseQuery = DB::table('announcements')
            ->where('school_id', $schoolId)
            ->where('status', 'active');

        // 2. Fetch Latest News (Jo aaj active hain)
        $latestNews = (clone $baseQuery)
            ->where('type', 'latest_news')
            ->whereDate('from_date', '<=', $today)
            ->whereDate('end_date', '>=', $today)
            ->orderBy('created_at', 'desc')
            ->take(3)
            ->get(['id', 'title', 'from_date', 'end_date', 'show_date', 'content_type', 'content_value', 'created_at']);

        // 3. Fetch Upcoming Events (Sahi Logic: Jo aaj chal rahe hain YA aane wale dinon mein shuru honge)
        $upcomingEvents = (clone $baseQuery)
            ->where('type', 'upcoming_event')
            ->where(function ($query) use ($today) {
                $query->whereDate('from_date', '>=', $today) // Aane wale future events
                    ->orWhere(function ($q) use ($today) {
                        $q->whereDate('from_date', '<=', $today) // Ya jo pehle shuru hue
                            ->whereDate('end_date', '>=', $today); // Aur aaj bhi chal rahe hain
                    });
            })
            ->orderBy('from_date', 'asc') // Jo sabse pehle hone wala hai wo upar aayega
            ->take(3)
            ->get(['id', 'title', 'from_date', 'end_date', 'show_date', 'content_type', 'content_value', 'created_at']);

        // 4. Fetch Notice Board (Jo aaj active hain)
        $notices = (clone $baseQuery)
            ->where('type', 'notice')
            ->whereDate('from_date', '<=', $today)
            ->whereDate('end_date', '>=', $today)
            ->orderBy('created_at', 'desc')
            ->take(4)
            ->get(['id', 'title', 'from_date', 'end_date', 'show_date', 'content_type', 'content_value', 'created_at']);

        $videos = DB::table('video_galleries')
                ->where('school_id', $schoolId)
                ->where('status', 1)
                ->orderBy('id', 'desc')
                ->get();

        // Agar school ka naam ya details bhi chahiye template par dikhane ke liye
        $school = DB::table('schools')->where('id', $schoolId)->first();

        if (! $school) {
            abort(404, 'School not found');
        }
        // dd($menuTree);
        return view('front.school_page', compact('menuTree', 'schoolId', 'albums', 'latestNews', 'upcomingEvents', 'notices', 'videos', 'school'));
    }

    public function index(Request $request)
    {
        $courses = Course::with('tutor')
        ->where('status', 'active')
        ->when($request->category, fn ($q, $v) => $q->where('category', $v))
        ->when($request->mode, fn ($q, $v) => $q->where('mode', $v))
        ->when($request->session_type, fn ($q, $v) => $q->where('session_type', $v))
        ->when($request->school_id, fn ($q, $v) => $q->where('school_id', $v))
        ->when($request->age, fn ($q, $v) => $q->where('age_from', '<=', $v)->where('age_to', '>=', $v))
        ->when($request->search, fn ($q, $v) => $q->where('name', 'like', "%{$v}%"))
        ->orderByDesc('is_featured')
        ->orderByDesc('total_enrolled')
        ->paginate(12);
        $schools = DB::table('schools')->get();
        // dd( $schools );
        return view('welcome', compact('courses', 'schools'));
    }

    public function school()
    {
        $schools = DB::table('schools')->get();

        return view('school', compact('schools'));
    }

    public function schoolShow($slug)
    {
        $school = DB::table('schools')->where('slug', $slug ?? 's')->first();
        $school_gallery = DB::table('school_gallery')->where('id', $school->id ?? 's')->get();
        $school_videos = DB::table('school_videos')->where('id', $school->id ?? 's')->get();
        if (! $school) {
            return redirect('/');
        }

        return view('front.shool_show', compact('school', 'school_gallery', 'school_videos'));
    }

    public function showSubmenu($id)
    {
        // 1. Pehle clicked submenu ka data nikal lo taaki view me details dikha sakein
        $submenu = DB::table('sub_categories')
        ->where('id', $id)
        ->where('status', 1)
        ->first();

        if (! $submenu) {
            abort(404, 'Submenu not found!');
        }

        // 2. [ Asli Khel ]: Is submenu ki category_id se categories table se sahi school_id nikalo
        $category = DB::table('categories')
        ->where('id', $submenu->category_id)
        ->first();

        // Agar category se ya direct table se school_id nahi milti toh fallback default 3 par set karo
        $schoolId = $category->school_id ?? 3;

        // 1. FIXED: leftJoin ko right target karne ke liye inner function bind kiya aur subcategory_id null rakha
        // Isse categories duplicate nahi hongi aur sirf unka unique setup hi load hoga.
        $orderedCategories = DB::table('categories')
            ->join('school_menu_order', function ($join) {
                $join->on('categories.id', '=', 'school_menu_order.category_id')
                     ->whereNull('school_menu_order.subcategory_id'); // Sirf parent category ka layer uthao
            })
            ->where('categories.school_id', $schoolId)
            ->where('categories.status', 1)
            ->orderBy('school_menu_order.sort_order', 'asc') // Ab strict dynamic sequence chalega
            ->select('categories.id', 'categories.name')
            ->distinct() // Double protection taaki multiple rows create na hon
            ->get();

        $menuTree = [];

        if ($orderedCategories->isNotEmpty()) {
            // 2. All Categories IDs collect karo
            $categoryIds = $orderedCategories->pluck('id')->toArray();

            // 3. FIXED: Subcategories ko select kiye gaye school aur unke saved order ke mutabik nikala
            $allSubCategories = DB::table('sub_categories')
                ->join('school_menu_order', 'sub_categories.id', '=', 'school_menu_order.subcategory_id')
                ->whereIn('sub_categories.category_id', $categoryIds)
                ->where('sub_categories.status', 1)
                ->where('school_menu_order.school_id', $schoolId)
                ->orderBy('school_menu_order.sort_order', 'asc') // Subcategory ka drag-drop rank maintain rahega
                ->select('sub_categories.id', 'sub_categories.category_id', 'sub_categories.title', 'sub_categories.content', 'sub_categories.pdf_path', 'sub_categories.image_path')
                ->get()
                ->groupBy('category_id');

            // 4. Makkhan Data Structure Generation
            foreach ($orderedCategories as $cat) {
                $submenusArray = [];

                // Agar is category ke andar admin se check ki hui active subcategories hain
                if (isset($allSubCategories[$cat->id])) {
                    foreach ($allSubCategories[$cat->id] as $sub) {
                        $submenusArray[] = [
                            'id' => $sub->id,
                            'name' => $sub->title, // Frontend target key name ke sath sync
                            'content' => $sub->content,
                            'pdf_path' => $sub->pdf_path,
                            'image_path' => $sub->image_path,
                        ];
                    }
                }

                // Tree structure formatting bina duplication ke
                $menuTree[$cat->id] = [
                    'id' => $cat->id,
                    'name' => $cat->name,
                    'submenus' => $submenusArray,
                ];
            }
        }
        $school = DB::table('schools')->where('id', $schoolId ?? 's')->first();
        // Data ko view file mein pass kar diya ( Details + Poora Navbar Menu )
        return view('front.school_submenu_details', compact('submenu', 'menuTree', 'schoolId', 'school'));
    }

    public function contact($id = null)
    {
        // 1. Agar URL se ID aayi hai toh woh use karega, nahi toh default 3 le lega
        $schoolId = $id ?? 3;

        if (! $schoolId) {
            return redirect('/');
        }

        // 2. FIXED: leftJoin use kiya taaki bina sort order wali categories bhi aayein, aur name1 ko name kiya
        $orderedCategories = DB::table('categories')
        ->leftJoin('school_menu_order', 'categories.id', '=', 'school_menu_order.category_id')
        ->where('categories.school_id', $schoolId) // categories table ke school_id se match karo
        ->where('categories.status', 1)
        ->orderBy(DB::raw('ISNULL(school_menu_order.sort_order), school_menu_order.sort_order'), 'asc') // safe sorting
        ->select('categories.id', 'categories.name') // ⚠️ FIXED: Changed name1 to name
        ->get();

        // Ab aap dd karke check karenge toh saari ( teeno 3, 5, 6, 7 id wali ) categories milengi!
        // dd( $orderedCategories );

        if ($orderedCategories->isEmpty()) {
            $menuTree = [];

            return view('front.myhome', compact('menuTree'));
        }

        // 3. Ek hi baar mein saari subcategories nikal lo ( Optimized Approach )
        $categoryIds = $orderedCategories->pluck('id')->toArray();

        $allSubCategories = DB::table('sub_categories')
        ->whereIn('category_id', $categoryIds)
        ->where('status', 1)
        ->select('id', 'category_id', 'title', 'content', 'pdf_path', 'image_path')
        ->get()
        ->groupBy('category_id');

        $menuTree = [];

        // 4. Data structure taiyar karo bina baar-baar DB query chalaye
        foreach ($orderedCategories as $cat) {
            $submenusArray = [];

            // Agar is category ki subcategories hain, toh loop chalao
            if (isset($allSubCategories[$cat->id])) {
                foreach ($allSubCategories[$cat->id] as $sub) {
                    $submenusArray[] = [
                        'id' => $sub->id,
                        'name' => $sub->title,
                        'content' => $sub->content,
                        'pdf_path' => $sub->pdf_path,
                        'image_path' => $sub->image_path,
                    ];
                }
            }

            // FIXED: Niche loop mein $cat->name galat map ho rha tha use bhi default format me kiya
            $menuTree[$cat->id] = [
                'id' => $cat->id,
                'name' => $cat->name, // Sahi property call
                'submenus' => $submenusArray,
            ];
        }

        return view('front.contact', compact('menuTree'));
    }

    public function gallery_show($id, $sch)
    {
        $album = DB::table('albums')->where('id', $id)->first();

        if (! $album) {
            abort(404, 'School Album Not Found');
        }

        // Safe fetch with fallback array format
        $photosData = DB::table('album_photos')
            ->where('album_id', $id)
            ->get();

        $photos = $photosData ? $photosData->toArray() : [];

        return view('front.gallery_school', compact('album', 'photos'));
    }
}
