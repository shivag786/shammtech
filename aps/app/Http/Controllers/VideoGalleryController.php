<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class VideoGalleryController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $schools = DB::table('schools')->get();
        $videos = collect();
        $selected_school_id = null;

        if ($request->has('school_id') || session('last_school_id')) {
            $selected_school_id = $request->query('school_id', session('last_school_id'));
            session(['last_school_id' => $selected_school_id]);

            $videos = DB::table('video_galleries')
                ->where('school_id', $selected_school_id)
                ->orderBy('id', 'desc')
                ->get();
        }

        if ($request->ajax()) {
            return view('admin.video.index', compact('videos', 'schools', 'selected_school_id'))
                ->fragment('table-rows');
        }

        return view('admin.video.index', compact('schools', 'videos', 'selected_school_id'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'school_id' => 'required',
            'videos' => 'required|array',
            'videos.*.title' => 'required|string|max:255',
            'videos.*.type' => 'required|in:url,file',
            'videos.*.video_url' => 'required_if:videos.*.type,url|nullable|url',
            'videos.*.video_file' => 'required_if:videos.*.type,file|nullable|mimes:mp4,mov,avi,mkv|max:51200', // 50MB Max
        ]);

        $schoolId = $request->school_id;

        foreach ($request->videos as $videoData) {
            $finalPathOrUrl = '';

            if ($videoData['type'] === 'file' && isset($videoData['video_file'])) {
                // 💡 Badlav: Direct public/uploads/videos/ folder me save karne ka logic
                $file = $videoData['video_file'];
                $fileName = time() . '_' . Str::random(10) . '.' . $file->getClientOriginalExtension();

                // File ko direct public path me move kar diya
                $file->move(public_path('uploads/videos'), $fileName);

                // DB me relative path save karenge: 'uploads/videos/filename.mp4'
                $finalPathOrUrl = 'uploads/videos/' . $fileName;
            } else {
                $finalPathOrUrl = $videoData['video_url'];
            }

            DB::table('video_galleries')->insert([
                'school_id' => $schoolId,
                'title' => $videoData['title'],
                'video_url' => $finalPathOrUrl,
                'status' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        return redirect()->back()->with('success', 'Gallery saved successfully!');
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'type' => 'required|in:url,file',
            'video_url' => 'required_if:type,url|nullable|url',
            'video_file' => 'required_if:type,file|nullable|mimes:mp4,mov,avi,mkv|max:51200',
            'status' => 'required|in:0,1',
        ]);

        $currentVideo = DB::table('video_galleries')->where('id', $id)->first();

        if (!$currentVideo) {
            return redirect()->back()->with('error', 'Video not found!');
        }

        $finalPathOrUrl = $currentVideo->video_url;

        // Purani file check karne ke liye logic (agar link nahi hai toh file hogi)
        $isLocalFile = !Str::startsWith($currentVideo->video_url, ['http://', 'https://']);

        if ($request->type === 'file' && $request->hasFile('video_file')) {
            // 💡 Badlav: Agar purani file public path me thi, toh use wahan se delete karo
            if ($isLocalFile && file_exists(public_path($currentVideo->video_url))) {
                @unlink(public_path($currentVideo->video_url));
            }

            // Nayi file ko direct public folder me move karo
            $file = $request->file('video_file');
            $fileName = time() . '_' . Str::random(10) . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('uploads/videos'), $fileName);
            $finalPathOrUrl = 'uploads/videos/' . $fileName;

        } elseif ($request->type === 'url') {
            // Agar type change karke link kar diya, toh purani file uda do
            if ($isLocalFile && file_exists(public_path($currentVideo->video_url))) {
                @unlink(public_path($currentVideo->video_url));
            }
            $finalPathOrUrl = $request->video_url;
        }

        DB::table('video_galleries')->where('id', $id)->update([
            'title' => $request->title,
            'video_url' => $finalPathOrUrl,
            'status' => $request->status,
            'updated_at' => now(),
        ]);

        return redirect()->back()->with('success', 'Video updated successfully!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $video = DB::table('video_galleries')->where('id', $id)->first();

        if ($video) {
            // 💡 Badlav: Delete karte waqt direct public folder se file unlink (delete) hogi
            $isLocalFile = !Str::startsWith($video->video_url, ['http://', 'https://']);

            if ($isLocalFile && file_exists(public_path($video->video_url))) {
                @unlink(public_path($video->video_url));
            }

            DB::table('video_galleries')->where('id', $id)->delete();
        }

        return redirect()->back()->with('success', 'Video removed successfully!');
    }
}
