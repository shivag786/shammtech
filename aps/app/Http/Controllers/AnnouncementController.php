<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AnnouncementController extends Controller
{
    // Main Dashboard Page
    public function index(Request $request)
    {
        $schools = DB::table( 'schools' )->get();
        $selected_school_id = $request->get('school_id');

        $query = DB::table('announcements');
        if ($selected_school_id) {
            $query->where('school_id', $selected_school_id);
        }
        $announcements = $query->orderBy('id', 'desc')->get();

        // Tumhare existing view path ke hisab se render hoga
        return view('admin.announcements.index', compact('announcements', 'selected_school_id','schools'));
    }

    // Insert Code
    public function store(Request $request)
    {
        $request->validate([
            'school_id'    => 'required|integer',
            'type'         => 'required|in:latest_news,notice,upcoming_event',
            'title'        => 'required|string|max:255',
            'from_date'    => 'required|date',
            'end_date'     => 'required|date|after_or_equal:from_date',
            'show_date'    => 'required|date',
            'status'       => 'required|in:active,inactive',
            'content_type' => 'required|in:text,pdf,image,link',
        ]);

        $contentValue = null;
        $contentType = $request->content_type;

        if ($contentType === 'text') {
            $contentValue = $request->content_text;
        } elseif ($contentType === 'link') {
            $contentValue = $request->content_link;
        } elseif ($contentType === 'pdf' && $request->hasFile('content_pdf')) {
            $file = $request->file('content_pdf');
            $fileName = time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('announcements/pdfs'), $fileName);
            $contentValue = 'announcements/pdfs/' . $fileName;
        }
        // Image extension override logic
        elseif ($contentType === 'image' && $request->hasFile('content_image')) {
            $file = $request->file('content_image');
            $fileName = time() . '_' . uniqid() . '.webp';
            $file->move(public_path('announcements/images'), $fileName);
            $contentValue = 'announcements/images/' . $fileName;
        }

        DB::table('announcements')->insert([
            'school_id'     => $request->school_id,
            'type'          => $request->type,
            'title'         => $request->title,
            'from_date'     => $request->from_date,
            'end_date'      => $request->end_date,
            'show_date'     => $request->show_date,
            'status'        => $request->status,
            'content_type'  => $contentType,
            'content_value' => $contentValue,
            'created_at'    => now(),
            'updated_at'    => now()
        ]);

        return redirect()->back()->with('success', 'Announcement added successfully!');
    }

    // Update Code
    public function update(Request $request, $id)
    {
        $existing = DB::table('announcements')->where('id', $id)->first();
        if (!$existing) {
            return redirect()->back()->with('error', 'Record not found.');
        }

        $contentValue = $existing->content_value;
        $contentType = $request->content_type;

        if ($contentType === 'text') {
            $contentValue = $request->content_text;
        } elseif ($contentType === 'link') {
            $contentValue = $request->content_link;
        } elseif ($contentType === 'pdf' && $request->hasFile('content_pdf')) {
            if ($existing->content_type === 'pdf' && $existing->content_value && file_exists(public_path($existing->content_value))) {
                unlink(public_path($existing->content_value));
            }
            $file = $request->file('content_pdf');
            $fileName = time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('announcements/pdfs'), $fileName);
            $contentValue = 'announcements/pdfs/' . $fileName;
        }
        elseif ($contentType === 'image' && $request->hasFile('content_image')) {
            if ($existing->content_type === 'image' && $existing->content_value && file_exists(public_path($existing->content_value))) {
                unlink(public_path($existing->content_value));
            }
            $file = $request->file('content_image');
            $fileName = time() . '_' . uniqid() . '.webp';
            $file->move(public_path('announcements/images'), $fileName);
            $contentValue = 'announcements/images/' . $fileName;
        }

        DB::table('announcements')->where('id', $id)->update([
            'type'          => $request->type,
            'title'         => $request->title,
            'from_date'     => $request->from_date,
            'end_date'      => $request->end_date,
            'show_date'     => $request->show_date,
            'status'        => $request->status,
            'content_type'  => $contentType,
            'content_value' => $contentValue,
            'updated_at'    => now()
        ]);

        return redirect()->back()->with('success', 'Announcement updated successfully!');
    }

    // Delete Code
    public function delete($id)
    {
        $existing = DB::table('announcements')->where('id', $id)->first();
        if ($existing) {
            if (in_array($existing->content_type, ['pdf', 'image']) && $existing->content_value) {
                $fullPath = public_path($existing->content_value);
                if (file_exists($fullPath)) {
                    unlink($fullPath);
                }
            }
            DB::table('announcements')->where('id', $id)->delete();
            return redirect()->back()->with('success', 'Announcement deleted successfully!');
        }
        return redirect()->back()->with('error', 'Item not found.');
    }
}
