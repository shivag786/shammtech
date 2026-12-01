<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;

class AlbumController extends Controller
{
    /**
     * 1. Tab Views and AJAX sync load
     */
    public function index(Request $request)
    {
        try {
            $schools = DB::table('schools')->get();

            // Agar dynamic AJAX call aayi hai dropdown selector se
            if ($request->ajax()) {
                $schoolId = $request->get('school_id');
                $albums = DB::table('albums')->where('school_id', $schoolId)->get();

                return response()->json([
                    'status' => 'success',
                    'albums' => $albums
                ]);
            }

            $albums = DB::table('albums')->get();
            return view('admin.album.index', compact('schools', 'albums'));

        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Index Load Error: ' . $e->getMessage());
        }
    }

    /**
     * 2. Fetch standalone images via Ajax request
     */
    public function getPhotosByAlbum(Request $request)
    {
        if ($request->ajax()) {
            try {
                $albumId = $request->get('album_id');
                $photos = DB::table('album_photos')->where('album_id', $albumId)->get();

                return response()->json([
                    'status' => 'success',
                    'photos' => $photos
                ]);
            } catch (\Exception $e) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'Fetch Photos Error: ' . $e->getMessage()
                ], 500);
            }
        }
    }

    /**
     * 3. Create fresh Album instance (Saved directly to public folder)
     */
    public function store(Request $request)
    {
        // Agar ye validation fail hogi, toh automatic redirect hoga errors ke saath
        $request->validate([
            'school_id'  => 'required',
            'name'       => 'required|string|max:255',
            'event_date' => 'required|date',
            'status'     => 'required|in:1,0',
            'image'      => 'required|image|mimes:jpeg,png,jpg,webp|max:5120', // Max 5MB
        ]);

        try {
            $dbPath = null;
            if ($request->hasFile('image')) {
                $file = $request->file('image');

                // Unique filename generate kiya
                $filename = time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();

                // public/uploads/albums/covers folder path
                $destinationPath = public_path('uploads/albums/covers');

                // File ko public folder me move kiya
                $file->move($destinationPath, $filename);

                // DB entry relative path string
                $dbPath = 'uploads/albums/covers/' . $filename;
            }

            DB::table('albums')->insert([
                'school_id'  => $request->school_id,
                'name'       => ucwords($request->name),
                'event_date' => $request->event_date,
                'status'     => $request->status,
                'image'      => $dbPath,
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            return redirect()->back()->with('success', 'Album created successfully with event timeline.');

        } catch (\Exception $e) {
            // Database ya file upload ka koi bhi fault hoga toh yahan catch hoga
            return redirect()->back()->with('error', 'Store Operational Fault: ' . $e->getMessage())->withInput();
        }
    }

    /**
     * 4. Update core instance configurations
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'name'       => 'required|string|max:255',
            'event_date' => 'required|date',
            'status'     => 'required|in:1,0',
        ]);

        try {
            DB::table('albums')->where('id', $id)->update([
                'name'       => ucwords($request->name),
                'event_date' => $request->event_date,
                'status'     => $request->status,
                'updated_at' => now(),
            ]);

            return redirect()->back()->with('success', 'Album metadata updated successfully.');

        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Update Operational Fault: ' . $e->getMessage())->withInput();
        }
    }

    /**
     * 5. Delete entire album ecosystem cascading (From Public Folder & DB)
     */
    public function destroy($id)
    {
        try {
            $album = DB::table('albums')->where('id', $id)->first();
            if ($album) {
                // Cover image ko public folder se physically remove kiya
                if ($album->image) {
                    $coverPath = public_path($album->image);
                    if (File::exists($coverPath)) {
                        File::delete($coverPath);
                    }
                }

                // Saari gallery photos ko public folder se remove kiya loop chala kar
                $photos = DB::table('album_photos')->where('album_id', $id)->get();
                foreach ($photos as $photo) {
                    if ($photo->file_path) {
                        $galleryPath = public_path($photo->file_path);
                        if (File::exists($galleryPath)) {
                            File::delete($galleryPath);
                        }
                    }
                }

                // Pehle child entries delete ki fir parent album data row clear kiya
                DB::table('album_photos')->where('album_id', $id)->delete();
                DB::table('albums')->where('id', $id)->delete();

                return redirect()->back()->with('success', 'Album and all nested photos removed successfully.');
            }

            return redirect()->back()->with('error', 'Album record trace not found in ecosystem.');

        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Destroy Operational Fault: ' . $e->getMessage());
        }
    }

    /**
     * 6. Bulk Assets Multi-Stream Storage Processing (Saved directly to public folder)
     */
    public function uploadPhotos(Request $request)
    {
        $request->validate([
            'album_id' => 'required',
            'photos'   => 'required',
            'photos.*' => 'image|mimes:jpeg,png,jpg,webp|max:5120' // Max 5MB per photo
        ]);

        try {
            if ($request->hasFile('photos')) {
                $destinationPath = public_path('uploads/albums/gallery');

                foreach ($request->file('photos') as $photoFile) {
                    // Loop me har photo ka unique identity name generate kiya
                    $filename = time() . '_' . uniqid() . '.' . $photoFile->getClientOriginalExtension();

                    // File directly public gallery folder me dump ki
                    $photoFile->move($destinationPath, $filename);

                    $dbPath = 'uploads/albums/gallery/' . $filename;

                    DB::table('album_photos')->insert([
                        'album_id'   => $request->album_id,
                        'file_path'  => $dbPath,
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]);
                }

                return redirect()->back()->with('success', 'Images uploaded inside requested registry scope.');
            }

            return redirect()->back()->with('error', 'Multi-stream execution trace failed: No files captured.');

        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Bulk Upload Fault: ' . $e->getMessage())->withInput();
        }
    }

    /**
     * 7. Remove micro asset row entry from system (Single photo delete)
     */
    public function deletePhoto($id)
    {
        try {
            $photo = DB::table('album_photos')->where('id', $id)->first();
            if ($photo) {
                // File trace ko public folder se clear kiya
                if ($photo->file_path) {
                    $photoPath = public_path($photo->file_path);
                    if (File::exists($photoPath)) {
                        File::delete($photoPath);
                    }
                }

                // Row record purge kiya system database se
                DB::table('album_photos')->where('id', $id)->delete();

                return redirect()->back()->with('success', 'Photo deleted successfully.');
            }

            return redirect()->back()->with('error', 'Asset entry trace not found.');

        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Delete Photo Fault: ' . $e->getMessage());
        }
    }
    
   public function banner_index(Request $request) 
    {
        $schools = DB::table('schools')->get();
        $banners = collect(); // Default: khali table

        // Agar dropdown se value aayi, tabhi query chalegi
        if ($request->has('school_id') && $request->school_id != '') {
            $banners = DB::table('banners')
                ->join('schools', 'banners.school_id', '=', 'schools.id')
                ->select('banners.*', 'schools.name as school_name')
                ->where('banners.school_id', $request->school_id)
                ->orderBy('banners.id', 'desc')
                ->get();
        }
        
        return view('admin.banner', compact('schools', 'banners'));
    }
    public function banner_store(Request $request) {
        $filename = time() . '_' . $request->file('banner_image')->getClientOriginalName();
        $request->file('banner_image')->move(public_path('uploads/banners'), $filename);
        
        DB::table('banners')->insert([
            'school_id'  => $request->school_id,
            'title'      => $request->title,
            'content'    => $request->content,
            'image_path' => 'uploads/banners/' . $filename,
            'status'     => 1
        ]);
        return back()->with('success', 'Banner Saved!');
    }

    public function banner_toggleStatus($id) {
        $banner = DB::table('banners')->where('id', $id)->first();
        DB::table('banners')->where('id', $id)->update(['status' => !$banner->status]);
        return back();
    }

    public function banner_destroy($id) {
        $b = DB::table('banners')->where('id', $id)->first();
        if (File::exists(public_path($b->image_path))) File::delete(public_path($b->image_path));
        DB::table('banners')->where('id', $id)->delete();
        return back();
    }
}
