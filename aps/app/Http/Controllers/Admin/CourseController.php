<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\CourseLearning;
use App\Models\CourseBatch;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class CourseController extends Controller
{
    // ── List all courses ─────────────────────────────────
    public function index(Request $request)
    {
        $query = Course::with(['tutor', 'coTutor'])
            ->withCount('enrollments as filled_seats');

        // ── Search ──
        if ($q = $request->input('q')) {
            $query->where(function ($sub) use ($q) {
                $sub->where('name', 'like', "%{$q}%")
                    ->orWhere('category', 'like', "%{$q}%")
                    ->orWhere('sub_category', 'like', "%{$q}%")
                    ->orWhereHas('tutor', fn($t) => $t->where('name', 'like', "%{$q}%"));
            });
        }

        // ── Filters ──
        if ($mode = $request->input('mode')) {
            $query->where('mode', $mode);
        }
        if ($category = $request->input('category')) {
            $query->where('category', $category);
        }
        if ($status = $request->input('status')) {
            $query->where('status', $status);
        }

        // ── Sorting ──
        $sort      = $request->input('sort', 'created_at');
        $direction = $request->input('direction', 'desc');
        $allowed   = ['name', 'mrp', 'created_at', 'status'];

        if ($sort === 'tutor_name') {
            $query->leftJoin('tutors', 'courses.tutor_id', '=', 'tutors.id')
                  ->orderBy('tutors.name', $direction)
                  ->select('courses.*');
        } elseif (in_array($sort, $allowed)) {
            $query->orderBy($sort, $direction);
        } else {
            $query->latest();
        }

        // ── Paginate ──
        $courses = $query->paginate(15)->withQueryString();

        // ── Stats (global — not filtered) ──
        $totalCount    = Course::count();
        $activeCount   = Course::where('status', 'active')->count();
        $draftCount    = Course::whereIn('status', ['draft', 'paused'])->count();
        $totalEnrolled = Course::sum('filled_seats');

        // ── Category list for filter dropdown ──
        $categories = Course::distinct()->pluck('category')->filter()->sort()->values();
        $tutors  = \App\Models\Tutor::active()->get();
        $schools = \App\Models\School::approved()->get();

        return view('admin.courses.index', compact(
            'tutors',
            'schools',
            'courses',
            'totalCount',
            'activeCount',
            'draftCount',
            'totalEnrolled',
            'categories'
        ));
    }

    // ── Show add form ────────────────────────────────────
    public function create()
    {
        $tutors  = \App\Models\Tutor::active()->get();
        $schools = \App\Models\School::approved()->get();
        return view('admin.courses.create', compact('tutors', 'schools'));
    }

    // ── Store new course ─────────────────────────────────
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'                 => 'required|string|max:255',
            'tutor_id'             => 'required|exists:tutors,id',
            'co_tutor_id'          => 'nullable|exists:tutors,id',
            'school_id'            => 'nullable|exists:schools,id',
            'category'             => ['required', Rule::in(['academic','hobby','special','language','sports'])],
            'sub_category'         => 'nullable|string|max:100',
            'mode'                 => ['required', Rule::in(['online','offline','hybrid'])],
            'session_type'         => ['required', Rule::in(['group','personal'])],
            'difficulty'           => ['nullable', Rule::in(['beginner','intermediate','advanced'])],
            'short_description'    => 'nullable|string|max:255',
            'description'          => 'nullable|string',
            'tags'                 => 'nullable|string',
            'age_from'             => 'nullable|integer|min:2|max:25',
            'age_to'               => 'nullable|integer|min:2|max:25|gte:age_from',
            'class_from'           => 'nullable|string|max:30',
            'class_to'             => 'nullable|string|max:30',
            'class_band'           => 'nullable|string|max:50',
            'mrp'                  => 'required|numeric|min:0',
            'discount_percent'     => 'nullable|integer|min:0|max:100',
            'billing_cycle'        => ['required', Rule::in(['monthly','quarterly','half_yearly','yearly','one_time'])],
            'registration_fee'     => 'nullable|numeric|min:0',
            'material_included'    => 'nullable|boolean',
            'total_seats'          => 'required|integer|min:1',
            'filled_seats'         => 'nullable|integer|min:0',
            'min_seats'            => 'nullable|integer|min:1',
            'duration_label'       => 'nullable|string|max:50',
            'duration_months'      => 'nullable|integer|min:1',
            'classes_per_week'     => 'nullable|integer|min:1|max:7',
            'session_length'       => 'nullable|string|max:50',
            'start_date'           => 'nullable|date',
            'end_date'             => 'nullable|date|after_or_equal:start_date',
            'days_of_week'         => 'nullable|string|max:100',
            'batch_timing'         => 'nullable|string|max:100',
            'language'             => 'nullable|string|max:50',
            'platform'             => 'nullable|string|max:100',
            'is_recorded'          => 'nullable|boolean',
            'centre_location'      => 'nullable|string|max:255',
            'centre_address'       => 'nullable|string',
            'preview_video_url'    => 'nullable|url',
            'thumbnail'            => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'certificate_provided' => 'nullable|boolean',
            'emocoin_reward'       => 'nullable|integer|min:0',
            'status'               => ['required', Rule::in(['active','draft','paused','completed'])],
            'is_featured'          => 'nullable|boolean',
            'is_best_seller'       => 'nullable|boolean',
            'learnings'            => 'nullable|array',
            'learnings.*'          => 'nullable|string|max:255',
            // Batches
            'batches'              => 'nullable|array',
            'batches.*.batch_name' => 'required_with:batches|string|max:100',
            'batches.*.days'       => 'required_with:batches|string',
            'batches.*.timing'     => 'required_with:batches|string',
            'batches.*.total_seats'=> 'required_with:batches|integer|min:1',
            'batches.*.start_date' => 'nullable|date',
        ]);

        // ── Compute auto fields ──────────────────────────
        $discount       = $validated['discount_percent'] ?? 0;
        $mrp            = $validated['mrp'];
        $finalPrice     = round($mrp - ($mrp * $discount / 100), 2);

        $ageFrom        = $validated['age_from'] ?? null;
        $ageTo          = $validated['age_to']   ?? null;
        $ageBand        = ($ageFrom && $ageTo) ? "{$ageFrom}–{$ageTo} years" : null;

        $tagsArray      = $validated['tags']
            ? array_map('trim', explode(',', $validated['tags']))
            : [];

        // ── Handle thumbnail upload ──────────────────────
        $thumbnailPath  = null;
        if ($request->hasFile('thumbnail')) {
            $thumbnailPath = $request->file('thumbnail')
                ->store('courses/thumbnails', 'public');
        }

        // ── Generate unique slug ─────────────────────────
        $slug = Str::slug($validated['name']);
        $originalSlug = $slug;
        $count = 1;
        while (Course::where('slug', $slug)->exists()) {
            $slug = $originalSlug . '-' . $count++;
        }

        // ── Create course ────────────────────────────────
        $course = Course::create([
            'tutor_id'             => $validated['tutor_id'],
            'co_tutor_id'          => $validated['co_tutor_id'] ?? null,
            'school_id'            => $validated['school_id'] ?? null,
            'name'                 => $validated['name'],
            'category'             => $validated['category'],
            'sub_category'         => $validated['sub_category'] ?? null,
            'mode'                 => $validated['mode'],
            'session_type'         => $validated['session_type'],
            'difficulty'           => $validated['difficulty'] ?? null,
            'short_description'    => $validated['short_description'] ?? null,
            'description'          => $validated['description'] ?? null,
            'tags'                 => $tagsArray,
            'age_from'             => $ageFrom,
            'age_to'               => $ageTo,
            'age_band'             => $ageBand,
            'class_from'           => $validated['class_from'] ?? null,
            'class_to'             => $validated['class_to'] ?? null,
            'class_band'           => $validated['class_band'] ?? null,
            'mrp'                  => $mrp,
            'discount_percent'     => $discount,
            'final_price'          => $finalPrice,
            'billing_cycle'        => $validated['billing_cycle'],
            'registration_fee'     => $validated['registration_fee'] ?? 0,
            'material_included'    => $validated['material_included'] ?? true,
            'total_seats'          => $validated['total_seats'],
            'filled_seats'         => $validated['filled_seats'] ?? 0,
            'min_seats'            => $validated['min_seats'] ?? null,
            'duration_label'       => $validated['duration_label'] ?? null,
            'duration_months'      => $validated['duration_months'] ?? null,
            'classes_per_week'     => $validated['classes_per_week'] ?? null,
            'session_length'       => $validated['session_length'] ?? null,
            'start_date'           => $validated['start_date'] ?? null,
            'end_date'             => $validated['end_date'] ?? null,
            'days_of_week'         => $validated['days_of_week'] ?? null,
            'batch_timing'         => $validated['batch_timing'] ?? null,
            'language'             => $validated['language'] ?? null,
            'platform'             => $validated['platform'] ?? null,
            'is_recorded'          => $validated['is_recorded'] ?? false,
            'centre_location'      => $validated['centre_location'] ?? null,
            'centre_address'       => $validated['centre_address'] ?? null,
            'preview_video_url'    => $validated['preview_video_url'] ?? null,
            'thumbnail'            => $thumbnailPath,
            'certificate_provided' => $validated['certificate_provided'] ?? false,
            'emocoin_reward'       => $validated['emocoin_reward'] ?? 200,
            'status'               => $validated['status'],
            'is_featured'          => $validated['is_featured'] ?? false,
            'is_best_seller'       => $validated['is_best_seller'] ?? false,
        ]);

        // ── Save learnings bullets ───────────────────────
        if (!empty($validated['learnings'])) {
            foreach ($validated['learnings'] as $i => $point) {
                if (trim($point)) {
                    CourseLearning::create([
                        'course_id'  => $course->id,
                        'point'      => trim($point),
                        'sort_order' => $i,
                    ]);
                }
            }
        }

        // ── Save batches ─────────────────────────────────
        if (!empty($validated['batches'])) {
            foreach ($validated['batches'] as $batch) {
                CourseBatch::create([
                    'course_id'   => $course->id,
                    'batch_name'  => $batch['batch_name'],
                    'days'        => $batch['days'],
                    'timing'      => $batch['timing'],
                    'total_seats' => $batch['total_seats'],
                    'filled_seats'=> 0,
                    'start_date'  => $batch['start_date'] ?? null,
                    'status'      => 'open',
                ]);
            }
        }

        return redirect()
            ->route('admin.courses.index')
            ->with('success', "Course '{$course->name}' created successfully!");
    }

    public function update(Request $request, $id)
    {
        $course = Course::findOrFail($id);

        $validated = $request->validate([
            'name'                 => 'required|string|max:255',
            'tutor_id'             => 'required|exists:tutors,id',
            'co_tutor_id'          => 'nullable|exists:tutors,id',
            'school_id'            => 'nullable|exists:schools,id',
            'category'             => ['required', Rule::in(['academic','hobby','special','language','sports'])],
            'sub_category'         => 'nullable|string|max:100',
            'mode'                 => ['required', Rule::in(['online','offline','hybrid'])],
            'session_type'         => ['required', Rule::in(['group','personal'])],
            'difficulty'           => ['nullable', Rule::in(['beginner','intermediate','advanced'])],
            'short_description'    => 'nullable|string|max:255',
            'description'          => 'nullable|string',
            'tags'                 => 'nullable',               // array OR comma string from drawer
            'age_from'             => 'nullable|integer|min:2|max:25',
            'age_to'               => 'nullable|integer|min:2|max:25|gte:age_from',
            'class_from'           => 'nullable|string|max:30',
            'class_to'             => 'nullable|string|max:30',
            'class_band'           => 'nullable|string|max:50',
            'mrp'                  => 'required|numeric|min:0',
            'discount_percent'     => 'nullable|integer|min:0|max:100',
            'billing_cycle'        => ['required', Rule::in(['monthly','quarterly','half_yearly','yearly','one_time'])],
            'registration_fee'     => 'nullable|numeric|min:0',
            'material_included'    => 'nullable|boolean',
            'total_seats'          => 'required|integer|min:1',
            'filled_seats'         => 'nullable|integer|min:0',
            'min_seats'            => 'nullable|integer|min:1',
            'duration_label'       => 'nullable|string|max:50',
            'duration_months'      => 'nullable|integer|min:1',
            'classes_per_week'     => 'nullable|integer|min:1|max:7',
            'session_length'       => 'nullable|string|max:50',
            'start_date'           => 'nullable|date',
            'end_date'             => 'nullable|date|after_or_equal:start_date',
            'days_of_week'         => 'nullable|string|max:100',
            'batch_timing'         => 'nullable|string|max:100',
            'language'             => 'nullable|string|max:50',
            'platform'             => 'nullable|string|max:100',
            'is_recorded'          => 'nullable|boolean',
            'centre_location'      => 'nullable|string|max:255',
            'centre_address'       => 'nullable|string',
            'preview_video_url'    => 'nullable|url',
            'thumbnail'            => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',  // not required on update
            'certificate_provided' => 'nullable|boolean',
            'emocoin_reward'       => 'nullable|integer|min:0',
            'status'               => ['required', Rule::in(['active','draft','paused','completed'])],
            'is_featured'          => 'nullable|boolean',
            'is_best_seller'       => 'nullable|boolean',
            'learnings'            => 'nullable|array',
            'learnings.*'          => 'nullable|string|max:255',
            'batches'              => 'nullable|array',
            'batches.*.batch_name' => 'required_with:batches|string|max:100',
            'batches.*.days'       => 'required_with:batches|string',
            'batches.*.timing'     => 'required_with:batches|string',
            'batches.*.total_seats'=> 'required_with:batches|integer|min:1',
            'batches.*.start_date' => 'nullable|date',
        ]);

        // ── Recompute final_price ────────────────────────────
        $mrp        = $validated['mrp'];
        $discount   = $validated['discount_percent'] ?? 0;
        $finalPrice = round($mrp - ($mrp * $discount / 100), 2);

        // ── Age band ─────────────────────────────────────────
        $ageFrom = $validated['age_from'] ?? null;
        $ageTo   = $validated['age_to']   ?? null;
        $ageBand = ($ageFrom && $ageTo) ? "{$ageFrom}–{$ageTo} years" : null;

        // ── Tags — accept array (from drawer JSON) or comma string (from create form) ──
        $rawTags   = $validated['tags'] ?? null;
        $tagsArray = [];
        if (!empty($rawTags)) {
            $tagsArray = is_array($rawTags)
                ? array_values(array_filter(array_map('trim', $rawTags)))
                : array_values(array_filter(array_map('trim', explode(',', $rawTags))));
        }

        // ── Thumbnail replacement ─────────────────────────────
        $thumbnailPath = $course->thumbnail;   // keep existing by default
        if ($request->hasFile('thumbnail')) {
            if ($course->thumbnail) {
                Storage::disk('public')->delete($course->thumbnail);
            }
            $thumbnailPath = $request->file('thumbnail')
                ->store('courses/thumbnails', 'public');
        }

        // ── Update course ─────────────────────────────────────
        $course->update([
            'tutor_id'             => $validated['tutor_id'],
            'co_tutor_id'          => $validated['co_tutor_id'] ?? null,
            'school_id'            => $validated['school_id'] ?? null,
            'name'                 => $validated['name'],
            'category'             => $validated['category'],
            'sub_category'         => $validated['sub_category'] ?? null,
            'mode'                 => $validated['mode'],
            'session_type'         => $validated['session_type'],
            'difficulty'           => $validated['difficulty'] ?? null,
            'short_description'    => $validated['short_description'] ?? null,
            'description'          => $validated['description'] ?? null,
            'tags'                 => $tagsArray,
            'age_from'             => $ageFrom,
            'age_to'               => $ageTo,
            'age_band'             => $ageBand,
            'class_from'           => $validated['class_from'] ?? null,
            'class_to'             => $validated['class_to'] ?? null,
            'class_band'           => $validated['class_band'] ?? null,
            'mrp'                  => $mrp,
            'discount_percent'     => $discount,
            'final_price'          => $finalPrice,
            'billing_cycle'        => $validated['billing_cycle'],
            'registration_fee'     => $validated['registration_fee'] ?? 0,
            'material_included'    => $validated['material_included'] ?? true,
            'total_seats'          => $validated['total_seats'],
            'filled_seats'         => $validated['filled_seats'] ?? 0,
            'min_seats'            => $validated['min_seats'] ?? null,
            'duration_label'       => $validated['duration_label'] ?? null,
            'duration_months'      => $validated['duration_months'] ?? null,
            'classes_per_week'     => $validated['classes_per_week'] ?? null,
            'session_length'       => $validated['session_length'] ?? null,
            'start_date'           => $validated['start_date'] ?? null,
            'end_date'             => $validated['end_date'] ?? null,
            'days_of_week'         => $validated['days_of_week'] ?? null,
            'batch_timing'         => $validated['batch_timing'] ?? null,
            'language'             => $validated['language'] ?? null,
            'platform'             => $validated['platform'] ?? null,
            'is_recorded'          => $validated['is_recorded'] ?? false,
            'centre_location'      => $validated['centre_location'] ?? null,
            'centre_address'       => $validated['centre_address'] ?? null,
            'preview_video_url'    => $validated['preview_video_url'] ?? null,
            'thumbnail'            => $thumbnailPath,
            'certificate_provided' => $validated['certificate_provided'] ?? false,
            'emocoin_reward'       => $validated['emocoin_reward'] ?? 200,
            'status'               => $validated['status'],
            'is_featured'          => $validated['is_featured'] ?? false,
            'is_best_seller'       => $validated['is_best_seller'] ?? false,
        ]);

        // ── Sync learnings (delete all, re-insert) ───────────
        $course->learnings()->delete();
        if (!empty($validated['learnings'])) {
            foreach ($validated['learnings'] as $i => $point) {
                if (trim($point ?? '')) {
                    CourseLearning::create([
                        'course_id'  => $course->id,
                        'point'      => trim($point),
                        'sort_order' => $i,
                    ]);
                }
            }
        }

        // ── Sync batches (delete all, re-insert) ─────────────
        $course->batches()->delete();
        if (!empty($validated['batches'])) {
            foreach ($validated['batches'] as $batch) {
                CourseBatch::create([
                    'course_id'    => $course->id,
                    'batch_name'   => $batch['batch_name'],
                    'days'         => $batch['days'],
                    'timing'       => $batch['timing'],
                    'total_seats'  => $batch['total_seats'],
                    'filled_seats' => 0,
                    'start_date'   => $batch['start_date'] ?? null,
                    'status'       => 'open',
                ]);
            }
        }

        // ── Return JSON for drawer AJAX, redirect for form POST ──
        if ($request->expectsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Course updated successfully!',
                'course'  => $course->fresh(),
            ]);
        }

        return redirect()
            ->route('admin.courses.index')
            ->with('success', "Course '{$course->name}' updated successfully!");
    }

    public function editData($id)
    {
        $course = Course::find($id);
        return response()->json($course->load(['tutor', 'coTutor']));
    }

    // ── Toggle status quickly ────────────────────────────
    public function toggleStatus($id)
    {
        $course = Course::find($id);
        $course->status = $course->status === 'active' ? 'draft' : 'active';
        $course->save();

        return response()->json([
            'status'  => $course->status,
            'message' => 'Status updated.',
        ]);
    }

    // ── Delete course ────────────────────────────────────
    public function destroy(Course $course)
    {
        if ($course->thumbnail) Storage::disk('public')->delete($course->thumbnail);
        $course->learnings()->delete();
        $course->batches()->delete();
        $course->delete();

        return redirect()->route('admin.courses.index')
            ->with('success', 'Course deleted.');
    }

    // ── Public: course listing with filters ─────────────
    public function publicIndex(Request $request)
    {
        $courses = Course::with('tutor')
            ->where('status', 'active')
            ->when($request->category,     fn($q,$v) => $q->where('category', $v))
            ->when($request->mode,         fn($q,$v) => $q->where('mode', $v))
            ->when($request->session_type, fn($q,$v) => $q->where('session_type', $v))
            ->when($request->school_id,    fn($q,$v) => $q->where('school_id', $v))
            ->when($request->age,          fn($q,$v) => $q->where('age_from','<=',$v)->where('age_to','>=',$v))
            ->when($request->search,       fn($q,$v) => $q->where('name','like',"%{$v}%"))
            ->orderByDesc('is_featured')
            ->orderByDesc('total_enrolled')
            ->paginate(12);

        return view('courses.index', compact('courses'));
    }
}
