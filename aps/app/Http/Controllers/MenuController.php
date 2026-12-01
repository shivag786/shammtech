<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class MenuController extends Controller
{
    public function index()
    {
        // Schools fetch karein
        $schools = DB::table('schools')->get();

        // Categories ke saath unki subcategories fetch karein
        $categories = DB::table('categories')->where('status', 1)->get();

        foreach ($categories as $cat) {
            $cat->subcategories = DB::table('sub_categories')
                ->where('category_id', $cat->id)
                ->where('status', 1)
                ->get();
        }

        return view('admin.menu_builder', compact('schools', 'categories'));
    }

    public function saveMenu(Request $request)
    {
        $school_id = $request->school_id;
        $categories = $request->categories; // Array of selected category IDs
        $subcategories = $request->subcategories; // Array of selected sub-category IDs

        if (!$school_id) {
            return back()->with('error', 'Pehle school select karein bhai!');
        }

        DB::beginTransaction();
        try {
            // 1. Pehle is school ka purana sara setup delete kar do
            DB::table('school_menu_order')->where('school_id', $school_id)->delete();

            $insertData = [];

            // 2. Selected Categories aur unka order tyyar karein
            if ($categories) {
                foreach ($categories as $catId) {
                    $insertData[] = [
                        'school_id' => $school_id,
                        'category_id' => $catId,
                        'subcategory_id' => null,
                        'sort_order' => $request->cat_order[$catId] ?? 0,
                        'created_at' => now(),
                        'updated_at' => now()
                    ];
                }
            }

            // 3. Selected Sub-Categories aur unka order tyyar karein
            if ($subcategories) {
                foreach ($subcategories as $subId) {
                    // Category_id nikaalni hogi is sub-category ki
                    $subInfo = DB::table('sub_categories')->where('id', $subId)->first();

                    if ($subInfo) {
                        $insertData[] = [
                            'school_id' => $school_id,
                            'category_id' => $subInfo->category_id,
                            'subcategory_id' => $subId,
                            'sort_order' => $request->sub_order[$subId] ?? 0,
                            'created_at' => now(),
                            'updated_at' => now()
                        ];
                    }
                }
            }

            // 4. Bulk Insert (Performance ke liye best hai)
            if (count($insertData) > 0) {
                DB::table('school_menu_order')->insert($insertData);
            }

            DB::commit();
            return back()->with('success', 'Menu arrangement makkhan ki tarah save ho gayi!');

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Kuch gadbad hui: ' . $e->getMessage());
        }
    }

    public function getSchoolMenu(Request $request)
    {
        $schoolId = $request->school_id;

        if (!$schoolId) {
            return response()->json([
                'status' => false,
                'message' => 'School ID is required.'
            ], 400);
        }

        // 1. Categories aur Subcategories dono ke saved states alag-alag pluck karo (CRITICAL FIX)
        $savedCategories = DB::table('school_menu_order')
            ->where('school_id', $schoolId)
            ->whereNull('subcategory_id')
            ->pluck('sort_order', 'category_id')
            ->toArray();

        $savedSubCategories = DB::table('school_menu_order')
            ->where('school_id', $schoolId)
            ->whereNotNull('subcategory_id')
            ->pluck('sort_order', 'subcategory_id')
            ->toArray();

        // 2. Selected School ki Active Categories nikalenge
        $allCategories = DB::table('categories')
            ->where('school_id', $schoolId)
            ->where('status', 1)
            ->select('id', 'name')
            ->get();

        if ($allCategories->isEmpty()) {
            return response()->json([
                'status' => true,
                'categories' => []
            ]);
        }

        // 3. Saari active subcategories ek baar me nikal lo
        $categoryIds = $allCategories->pluck('id')->toArray();
        $allSubCategories = DB::table('sub_categories')
            ->whereIn('category_id', $categoryIds)
            ->where('status', 1)
            ->select('id', 'category_id', 'title', 'content', 'pdf_path', 'image_path')
            ->get()
            ->groupBy('category_id');

        $formattedCategories = [];

        foreach ($allCategories as $cat) {
            $isCatSaved = array_key_exists($cat->id, $savedCategories);
            $catSortOrder = $isCatSaved ? $savedCategories[$cat->id] : 9999;

            // Subcategories Mapping with explicit Sub-Order checks (CRITICAL FIX)
            $subcategoriesList = [];
            if (isset($allSubCategories[$cat->id])) {
                foreach ($allSubCategories[$cat->id] as $sub) {
                    $isSubSaved = array_key_exists($sub->id, $savedSubCategories);
                    $subSortOrder = $isSubSaved ? $savedSubCategories[$sub->id] : 9999;

                    $subcategoriesList[] = [
                        'id' => $sub->id,
                        'category_id' => $sub->category_id,
                        'title' => $sub->title,
                        'content' => $sub->content,
                        'pdf_path' => $sub->pdf_path,
                        'image_path' => $sub->image_path,
                        'is_saved' => $isSubSaved,             // Alag se child checkbox activate karega
                        'saved_order' => $subSortOrder         // Blade frontend ke key variables se mapping sync ki
                    ];
                }
            }

            $formattedCategories[] = [
                'id' => $cat->id,
                'name' => $cat->name,
                'is_saved' => $isCatSaved,
                'saved_order' => $catSortOrder,                // 'sort_order' ko badal kar 'saved_order' kiya JS compatibility ke liye
                'subcategories' => $subcategoriesList
            ];
        }

        // 4. Server side fallback sorting (Taaki first load par bhi hierarchy structured dikhe)
        usort($formattedCategories, function ($a, $b) {
            if ($a['is_saved'] === $b['is_saved']) {
                return $a['saved_order'] <=> $b['saved_order'];
            }
            return $b['is_saved'] <=> $a['is_saved'];
        });

        return response()->json([
            'status' => true,
            'categories' => $formattedCategories
        ]);
    }
    public function getCategoriesBySchool($school_id) {
        // Apne schema ke hisab se select kijiye, agar categories table me direct school_id hai:
        $categories = DB::table('categories')
                        ->where('school_id', $school_id)
                        ->where('status', 1)
                        ->select('id', 'name')
                        ->get();

        return response()->json($categories);
    }
}
