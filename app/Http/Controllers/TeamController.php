<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class TeamController extends Controller
{
    // ── Admin Index View ──────────────────────────────────────────────────────
    public function index()
    {
        return view('admin.teams.index');
    }

    // ── List All (DataTable / AJAX) ───────────────────────────────────────────
    public function list()
    {
        $teams = DB::table('teams')
                    ->orderBy('show_order', 'ASC')
                    ->get();

        return response()->json($teams);
    }

    // ── Single Record (for edit modal) ────────────────────────────────────────
    public function show($id)
    {
        $team = DB::table('teams')->where('id', $id)->first();

        if (!$team) {
            return response()->json(['error' => 'Team member not found'], 404);
        }

        return response()->json($team);
    }

    // ── Save (Insert or Update) ───────────────────────────────────────────────
    public function save(Request $request)
    {
        // Validation
        $request->validate([
            'name'              => 'required|string|max:255',
            'designation'       => 'required|string|max:255',
            'initials'          => 'required|string|max:5',
            'photo'             => 'nullable|image|mimes:jpeg,png,jpg,webp|max:10240',
            'designation_color' => 'nullable|string|max:50',
            'bio'               => 'nullable|string',
            'email'             => 'nullable|email|max:255',
            'linkedin'          => 'nullable|string|max:255',
            'twitter'           => 'nullable|string|max:255',
            'instagram'         => 'nullable|string|max:255',
            'show_order'        => 'nullable|integer',
            'status'            => 'nullable|in:0,1',
        ]);

        $data = [
            'name'              => $request->name,
            'designation'       => $request->designation,
            'initials'          => strtoupper($request->initials),
            'designation_color' => $request->designation_color,
            'bio'               => $request->bio,
            'email'             => $request->email,
            'linkedin'          => $request->linkedin,
            'twitter'           => $request->twitter,
            'instagram'         => $request->instagram,
            'show_order'        => $request->show_order ?? 0,
            'status'            => $request->status ?? 1,
            'updated_at'        => now(),
        ];

        // ── Handle Photo Upload ───────────────────────────────────────────────
        if ($request->hasFile('photo')) {
            $file     = $request->file('photo');
            $filename = time() . '_' . preg_replace('/\s+/', '_', $file->getClientOriginalName());
            $file->move(public_path('uploads/teams'), $filename);
            $data['photo'] = 'uploads/teams/' . $filename;
        }

        // ── Update ────────────────────────────────────────────────────────────
        if ($request->id) {
            $existing = DB::table('teams')->where('id', $request->id)->first();

            // Delete old photo if a new one was uploaded
            if ($request->hasFile('photo') && !empty($existing->photo)) {
                $oldPath = public_path($existing->photo);
                if (file_exists($oldPath)) {
                    unlink($oldPath);
                }
            }

            DB::table('teams')->where('id', $request->id)->update($data);

            return response()->json([
                'status'  => 'updated',
                'message' => 'Team member updated successfully',
            ]);
        }

        // ── Insert ────────────────────────────────────────────────────────────
        $data['created_at'] = now();

        $id = DB::table('teams')->insertGetId($data);

        return response()->json([
            'status'  => 'added',
            'message' => 'Team member added successfully',
            'id'      => $id,
        ]);
    }

    // ── Toggle Status (Active / Inactive) ────────────────────────────────────
    public function toggleStatus(Request $request)
    {
        $team = DB::table('teams')->where('id', $request->id)->first();

        if (!$team) {
            return response()->json(['error' => 'Team member not found'], 404);
        }

        $newStatus = $team->status == 1 ? 0 : 1;

        DB::table('teams')->where('id', $request->id)->update([
            'status'     => $newStatus,
            'updated_at' => now(),
        ]);

        return response()->json([
            'status'  => 'success',
            'active'  => $newStatus,
            'message' => $newStatus ? 'Member activated' : 'Member deactivated',
        ]);
    }

    // ── Delete ────────────────────────────────────────────────────────────────
    public function delete(Request $request)
    {
        $team = DB::table('teams')->where('id', $request->id)->first();

        if (!$team) {
            return response()->json(['error' => 'Team member not found'], 404);
        }

        // Delete photo file if exists
        if (!empty($team->photo)) {
            $photoPath = public_path($team->photo);
            if (file_exists($photoPath)) {
                unlink($photoPath);
            }
        }

        DB::table('teams')->where('id', $request->id)->delete();

        return response()->json([
            'status'  => 'deleted',
            'message' => 'Team member deleted successfully',
        ]);
    }
}