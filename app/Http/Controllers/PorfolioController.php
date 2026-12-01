<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class PorfolioController extends Controller
{
    //
    public function index()
    {
        $works = DB::table('works')
        ->join('service_category', 'works.category', '=', 'service_category.id')
        ->select('works.*', 'service_category.id as category_id', 'service_category.name as category_name')
        ->orderBy('works.id', 'desc')
        ->get();

        $type=' Portfolio List';
        return view('admin.portfolio.index', compact('works','type'));
    }

    function portfolio_category_list()
    {
        $type='Portfolio Category List';
        return view('admin.portfolio.portfolio_category_list',compact('type'));
    }

    function add_service_category()
    {
        if(count($_POST) > 0)
        {
            $checkIfAlready = DB::table('service_category')->where('name',$_POST['name'])->get();
            if($checkIfAlready->count() > 0)
            {
                return response()->json(['success' => false, 'message' => 'Category Already Exists']);
            }else{
                DB::table('service_category')->insert(array('name' => $_POST['name']));
                return response()->json(['success' => true, 'message' => 'Category Added successfully']);
            }
        }
        $type='Add Service Category';
        return view('admin.portfolio.add_service_category',compact('type'));
    }

    function portfolio_category_edit($id)
    {
        $type='Portfolio Category Edit';
        $category = DB::table('service_category')->where('id',$id)->get();
        return view('admin.portfolio.portfolio_category_edit',compact('type','category'));
    }

    function update_service_category()
    {
        DB::table('service_category')->where('id', $_POST['id'])->update(['name' => $_POST['name']]);
        return response()->json(['success' => true, 'message' => 'Category Updated Successfully']);
    }

    function portfolio_category_status($id)
    {
        $work = DB::table('service_category')->where('id', $id)->first();
        if ($work) {
            $newStatus = $work->status ? 0 : 1;
            DB::table('service_category')->where('id', $id)->update(['status' => $newStatus]);
            return response()->json(['success' => true, 'status' => $newStatus]);
        }
        return response()->json(['success' => false]);
    }

    public function destroy($id)
    {
        $work = DB::table('works')->where('id', $id)->first();

        if ($work) {
            // delete main image
            if ($work->main_image && file_exists(public_path($work->main_image))) {
                unlink(public_path($work->main_image));
            }

            // delete extra images
            $images = DB::table('work_images')->where('work_id', $id)->get();
            foreach ($images as $img) {
                if ($img->image_path && file_exists(public_path($img->image_path))) {
                    unlink(public_path($img->image_path));
                }
            }

            DB::table('work_images')->where('work_id', $id)->delete();
            DB::table('work_videos')->where('work_id', $id)->delete();
            DB::table('works')->where('id', $id)->delete();

            return response()->json(['success' => true, 'message' => 'Work deleted successfully']);
        }

        return response()->json(['success' => false, 'message' => 'Work not found']);
    }

    public function toggleStatus($id)
    {
        $work = DB::table('works')->where('id', $id)->first();
        if ($work) {
            $newStatus = $work->status ? 0 : 1;
            DB::table('works')->where('id', $id)->update(['status' => $newStatus]);
            return response()->json(['success' => true, 'status' => $newStatus]);
        }
        return response()->json(['success' => false]);
    }

    public function add_new(Request $request)
    {
        $type='Add Portfolio';
        return view('admin.portfolio.add_new',compact('type'));
    }
    public function store(Request $request)
    {
        // Validation
        $request->validate([
            'category_id' => 'required',
            'title'    => 'required|string|max:255',
            'main_image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'photos.*'  => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        // Generate URL if empty
        $url = $request->url ?: Str::slug($request->title);

        // Handle main image (save in public/portfolio_img/)
        $mainImagePath = null;
        if ($request->hasFile('main_image')) {
            $filename = time() . '_' . uniqid() . '.' . $request->main_image->getClientOriginalExtension();
            $request->main_image->move(public_path('portfolio_img'), $filename);
            $mainImagePath = 'portfolio_img/' . $filename;
        }

        // Insert into works
        $workId = DB::table('works')->insertGetId([
            'category'        => $request->category_id,
            'title'           => $request->title,
            'url'             => $url,
            'main_image'      => $mainImagePath,
            'short_description' => $request->short_desc ?? '',
            'description'     => $request->m_desc??'',
            'visit_website'   => $request->visit_website,
            'status'          => $request->has('status') ? 1 : 0,
            'meta_title'      => $request->meta_title,
            'meta_description'=> $request->meta_description,
            'meta_keywords'   => $request->meta_keywords,
            'created_at'      => now(),
            'updated_at'      => now(),
        ]);

        // Additional photos (max 10)
        if ($request->hasFile('photos')) {
            foreach ($request->file('photos') as $index => $photo) {
                if ($index >= 10) break;
                $filename = time() . '_' . uniqid() . '.' . $photo->getClientOriginalExtension();
                $photo->move(public_path('portfolio_img'), $filename);
                $path = 'portfolio_img/' . $filename;

                DB::table('work_images')->insert([
                    'work_id'   => $workId,
                    'image_path'=> $path,
                    'created_at'=> now(),
                ]);
            }
        }

        // Videos (multiple lines)
        if ($request->filled('videos')) {
            $videos = preg_split('/\r\n|\r|\n/', trim($request->videos));
            foreach ($videos as $video) {
                if (!empty($video)) {
                    DB::table('work_videos')->insert([
                        'work_id' => $workId,
                        'youtube_url' => trim($video),
                        'created_at'  => now(),
                    ]);
                }
            }
        }

        return response()->json(['success' => true, 'message' => 'Work saved successfully!']);
    }
    public function edit($id)
    {
        $work = DB::table('works')->where('id', $id)->first();
        $images = DB::table('work_images')->where('work_id', $id)->get();
        $videos = DB::table('work_videos')->where('work_id', $id)->pluck('youtube_url')->toArray();

        return view('admin.portfolio.edit', compact('work', 'images', 'videos'));
    }
    public function update(Request $request, $id)
    {
        $request->validate([
            'category_id' => 'required|string|max:50',
            'title'    => 'required|string|max:255',
            'main_image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'photos.*'  => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        $url = $request->url ?: \Str::slug($request->title);

        // Current data
        $work = DB::table('works')->where('id', $id)->first();
        $mainImagePath = $work->main_image;

        // Replace main image if uploaded
        if ($request->hasFile('main_image')) {
            $filename = time() . '_' . uniqid() . '.' . $request->main_image->getClientOriginalExtension();
            $request->main_image->move(public_path('uploads'), $filename);
            $mainImagePath = 'uploads/' . $filename;
        }

        // Update works
        DB::table('works')->where('id', $id)->update([
            'category'        => $request->category_id,
            'title'           => $request->title,
            'url'             => $url,
            'main_image'      => $mainImagePath,
            'short_description' => $request->short_desc ?? '',
            'description'     => $request->m_desc,
            'visit_website'   => $request->visit_website,
            'status'          => $request->has('status') ? 1 : 0,
            'meta_title'      => $request->meta_title,
            'meta_description'=> $request->meta_description,
            'meta_keywords'   => $request->meta_keywords,
            'updated_at'      => now(),
        ]);

        // Add new photos (keep old ones unless user deletes)
        if ($request->hasFile('photos')) {
            foreach ($request->file('photos') as $index => $photo) {
                if ($index >= 10) break;
                $filename = time() . '_' . uniqid() . '.' . $photo->getClientOriginalExtension();
                $photo->move(public_path('uploads'), $filename);
                $path = 'uploads/' . $filename;

                DB::table('work_images')->insert([
                    'work_id'   => $id,
                    'image_path'=> $path,
                    'created_at'=> now(),
                ]);
            }
        }

        // Replace videos
        DB::table('work_videos')->where('work_id', $id)->delete();
        if ($request->filled('videos')) {
            $videos = preg_split('/\r\n|\r|\n/', trim($request->videos));
            foreach ($videos as $video) {
                if (!empty($video)) {
                    DB::table('work_videos')->insert([
                        'work_id' => $id,
                        'youtube_url' => trim($video),
                        'created_at'  => now(),
                    ]);
                }
            }
        }

        return response()->json(['success' => true, 'message' => 'Work updated successfully!']);
    }


    public function deleteImage($id)
    {
        $image = DB::table('work_images')->where('id', $id)->first();

        if ($image) {
            // Delete from folder
            $filePath = public_path($image->image_path);
            if (file_exists($filePath)) {
                unlink($filePath);
            }

            // Delete from DB
            DB::table('work_images')->where('id', $id)->delete();

            return response()->json(['success' => true, 'message' => 'Image deleted successfully']);
        }

        return response()->json(['success' => false, 'message' => 'Image not found']);
    }


}
