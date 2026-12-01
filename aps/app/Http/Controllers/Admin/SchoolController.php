<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\School;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;

class SchoolController extends Controller
{
    /* ─── Listing page ──────────────────────────────────────────── */
    public function index(Request $request)
    {
        $query = School::query();

        // Search
        if ($q = $request->input('q')) {
            $query->where(function ($qb) use ($q) {
                $qb->where('name', 'like', "%{$q}%")
                   ->orWhere('city', 'like', "%{$q}%")
                   ->orWhere('slug', 'like', "%{$q}%");
            });
        }

        // Filters
        if ($type = $request->input('type')) {
            $query->where('type', $type);
        }
        if ($status = $request->input('status')) {
            $query->where('status', $status);
        }
        if ($request->filled('featured')) {
            $query->where('is_featured', $request->input('featured'));
        }

        // Sorting
        $sort      = $request->input('sort', 'created_at');
        $direction = $request->input('direction', 'desc');
        $allowed   = ['name', 'city', 'total_students', 'created_at'];
        if (in_array($sort, $allowed)) {
            $query->orderBy($sort, $direction === 'asc' ? 'asc' : 'desc');
        }

        // Stats (run on unfiltered model)
        $totalCount    = School::count();
        $approvedCount = School::where('status', 'approved')->count();
        $pendingCount  = School::whereIn('status', ['pending', 'inactive', 'rejected'])->count();
        $featuredCount = School::where('is_featured', 1)->count();

        $schools = $query->paginate(20)->withQueryString();

        return view('admin.schools.index', compact(
            'schools',
            'totalCount',
            'approvedCount',
            'pendingCount',
            'featuredCount'
        ));
    }

    /* ─── Create form ───────────────────────────────────────────── */
    public function create()
    {
        return view('admin.schools.create');
    }

    /* ─── Store new school ──────────────────────────────────────── */
    public function store(Request $request)
    {
        $data = $request->validate([
            'name'             => 'required|string|max:255',
            'type'             => 'required|in:public,private,international,coaching',
            'board'            => 'nullable|string|max:100',
            'established_year' => 'nullable|integer|min:1800|max:' . date('Y'),
            'total_students'   => 'nullable|integer|min:0',
            'total_teachers'   => 'nullable|integer|min:0',
            'email'            => 'nullable|email|max:255',
            'phone'            => 'nullable|string|max:20',
            'website'          => 'nullable|url|max:255',
            'maps_url'         => 'nullable|url|max:500',
            'address'          => 'nullable|string|max:500',
            'city'             => 'nullable|string|max:100',
            'state'            => 'nullable|string|max:100',
            'pincode'          => 'nullable|string|max:10',
            'description'      => 'nullable|string',
            'status'           => 'required|in:approved,pending,rejected,inactive',
            'is_featured'      => 'nullable|boolean',
            'logo'             => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        // Generate unique slug
        $slug = Str::slug($data['name']);
        $originalSlug = $slug;
        $counter = 1;
        while (School::where('slug', $slug)->exists()) {
            $slug = $originalSlug . '-' . $counter++;
        }
        $data['slug'] = $slug;

        // Handle logo upload
        if ($request->hasFile('logo')) {
            $data['logo'] = $request->file('logo')->store('schools/logos', 'public');
        }

        // Cast boolean
        $data['is_featured'] = $request->boolean('is_featured');

        School::create($data);

        return redirect()
            ->route('admin.schools.index')
            ->with('success', 'School "' . $data['name'] . '" has been saved successfully.');
    }

    /* ─── JSON data for the edit drawer ────────────────────────── */
    public function editData($id)
    {
        $school = School::find($id);
        return response()->json($school);
    }

    /* ─── Update (PUT / multipart POST) ────────────────────────── */
    public function update(Request $request, $id)
    {
        $school = School::find($id);
        $data = $request->validate([
            'name'             => 'required|string|max:255',
            'type'             => 'required|in:public,private,international,coaching',
            'board'            => 'nullable|string|max:100',
            'established_year' => 'nullable|integer|min:1800|max:' . date('Y'),
            'total_students'   => 'nullable|integer|min:0',
            'total_teachers'   => 'nullable|integer|min:0',
            'email'            => 'nullable|email|max:255',
            'phone'            => 'nullable|string|max:20',
            'website'          => 'nullable|url|max:255',
            'maps_url'         => 'nullable|url|max:500',
            'address'          => 'nullable|string|max:500',
            'city'             => 'nullable|string|max:100',
            'state'            => 'nullable|string|max:100',
            'pincode'          => 'nullable|string|max:10',
            'description'      => 'nullable|string',
            'status'           => 'required|in:approved,pending,rejected,inactive',
            'is_featured'      => 'nullable|boolean',
            'logo'             => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        // Regenerate slug only if name changed
        if ($school->name !== $data['name']) {
            $slug = Str::slug($data['name']);
            $originalSlug = $slug;
            $counter = 1;
            while (School::where('slug', $slug)->where('id', '!=', $school->id)->exists()) {
                $slug = $originalSlug . '-' . $counter++;
            }
            $data['slug'] = $slug;
        }

        // Handle logo upload
        if ($request->hasFile('logo')) {
            if ($school->logo) {
                Storage::disk('public')->delete($school->logo);
            }
            $data['logo'] = $request->file('logo')->store('schools/logos', 'public');
        }

        // Cast boolean
        $data['is_featured'] = $request->boolean('is_featured');

        $school->update($data);

        return response()->json(['success' => true, 'school' => $school->fresh()]);
    }

    /* ─── Toggle status (quick approve / deactivate) ───────────── */
    public function toggle(School $school)
    {
        $school->status = $school->status === 'approved' ? 'inactive' : 'approved';
        $school->save();

        return response()->json(['status' => $school->status]);
    }
}
