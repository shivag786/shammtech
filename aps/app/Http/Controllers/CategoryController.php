<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;

class CategoryController extends Controller {
    // Main Category Page

    public function index( Request $request ) {
        $schools = DB::table( 'schools' )->get();

        // Pehle loading par agar koi school select nahi hai toh pehla school utha lo default dikhane ke liye
        $defaultSchoolId = $request->query( 'school_id', $schools->first()->id ?? null );

        $categories = DB::table( 'categories' )
        ->where( 'school_id', $defaultSchoolId )
        ->orderBy( 'id', 'desc' )
        ->get();

        // Agar request AJAX ke zariye aayi hai toh sirf table ka body return karenge
        if ( $request->ajax() ) {
            $html = '';
            foreach ( $categories as $cat ) {
                $imageSrc = $cat->image ? url( $cat->image ) : null;
                $naText = !$cat->image ? 'NA' : '';

                $html .= '<tr class="hover:bg-surface/50 transition-colors">
                <td class="px-6 py-4">
                    <div class="w-10 h-10 rounded-lg bg-gray-100 overflow-hidden text-xs flex items-center justify-center text-gray-400">';
                if ( $imageSrc ) {
                    $html .= '<img src="' . $imageSrc . '" class="w-full h-full object-cover">';
                } else {
                    $html .= $naText;
                }
                $html .= '</div>
                </td>
                <td class="px-6 py-4 font-bold text-sm">' . e( $cat->name ) . '</td>
                <td class="px-8 py-5 text-right flex justify-end gap-2">
                    <button onclick="openEditModal(\'' . $cat->id . '\', \'' . addslashes($cat->name) . '\', \''. $imageSrc .'\', \''. $cat->status . '\')" class="p-2 bg-accent/10 text-accent rounded-lg hover:bg-accent hover:text-white transition-all">
                        <i data-lucide="edit-3" class="w-4 h-4"></i>
                    </button>
                    <form id="delete-form-' . $cat->id . '" action="' . route( 'admin.category.delete', $cat->id ) . '" method="POST">
                        ' . csrf_field() . '
                        ' . method_field( 'DELETE' ) . '
                        <button type="button" onclick="confirmDelete(\'' . $cat->id . '\')" class="p-2 bg-red-50 text-red-600 rounded-lg hover:bg-red-600 hover:text-white transition-all">
                            <i data-lucide="trash-2" class="w-4 h-4"></i>
                        </button>
                    </form>
                </td>
            </tr>';
            }
            return response( $html );
        }

        return view( 'admin.categories.index', compact( 'categories', 'schools' ) );
    }

    // Main Category Store

    // File façade ko upar include kar lena bhai agar na ho toh

    public function store( Request $request ) {
        // Validation: categories array hona chahiye aur school_id mandatory hai
        $request->validate( [
            'school_id' => 'required|exists:schools,id',
            'categories' => 'required|array',
            'categories.*.name' => 'required|max:255',
            'categories.*.image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048'
        ] );

        foreach ( $request->categories as $categoryData ) {
            $imagePath = null;

            // FIXED: store me bhi storage hata kar seedhe direct public/categories folder me save ka logic lagaya hai
            if ( isset( $categoryData[ 'image' ] ) && $categoryData[ 'image' ]->isValid() ) {
                $image = $categoryData[ 'image' ];
                $imageName = time() . '_' . uniqid() . '.webp';
                $image->move( public_path( 'categories' ), $imageName );
                $imagePath = 'categories/' . $imageName;
            }

            DB::table( 'categories' )->insert( [
                'school_id'  => $request->school_id,
                'name'       => ucwords( $categoryData[ 'name' ] ),
                'image'      => $imagePath,
                'status'     => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ] );
        }

        return redirect()->back()->with( [
            'success' => count( $request->categories ) . ' Categories added successfully!',
            'last_school_id' => $request->school_id
        ] );
    }

    public function update( Request $request, $id ) {
        $request->validate( [
            'name' => 'required|max:255',
            'status' => 'nullable|in:0,1',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'school_id' => 'required'
        ] );

        $data = [
            'name' => $request->name,
            'status' => $request->status ?? 1,
            'updated_at' => now()
        ];

        if ( $request->hasFile( 'image' ) ) {
            // FIXED: Nayi image upload karne par purani image ko public folder se unlink/delete karne ka logic
            $oldCategory = DB::table( 'categories' )->where( 'id', $id )->first();
            if ( $oldCategory && $oldCategory->image ) {
                $oldImagePath = public_path( $oldCategory->image );
                if ( File::exists( $oldImagePath ) ) {
                    File::delete( $oldImagePath );
                }
            }

            $image = $request->file( 'image' );
            $imageName = time() . '_' . uniqid() . '.' . $image->getClientOriginalExtension();
            $image->move( public_path( 'categories' ), $imageName );

            $data[ 'image' ] = 'categories/' . $imageName;
        }

        DB::table( 'categories' )->where( 'id', $id )->update( $data );

        return back()->with( [
            'success' => 'Category Updated Successfully!',
            'last_school_id' => $request->school_id
        ] );
    }

    // Delete Category

    public function destroy( $id ) {
        // FIXED: Pehle category ka data mangwaya taaki uski image aur school_id dono mil sakein
        $category = DB::table( 'categories' )->where( 'id', $id )->first();

        if ( $category ) {
            // 1. Agar image file public folder me maujood hai toh use delete karo
            if ( $category->image ) {
                $imagePath = public_path( $category->image );
                if ( File::exists( $imagePath ) ) {
                    File::delete( $imagePath );
                }
            }

            // 2. Database se record udao
            DB::table( 'categories' )->where( 'id', $id )->delete();

            // 3. FIXED: Wapas piche bhejte waqt last_school_id session me bhej rahe hain taaki delete ke baad bhi vahi school selected dikhe
            return back()->with( [
                'success' => 'Category deleted successfully!',
                'last_school_id' => $category->school_id
            ] );
        }

        return back()->with( 'error', 'Category not found!' );
    }

    public function subIndex() {
        $schools = DB::table( 'schools' )->get();
        $active_categories = DB::table( 'categories' )->where( 'status', 1 )->get();

        // Recent Sub-categories with Parent Name and School ID
        $recent_sub = DB::table( 'sub_categories as sc' )
        ->join( 'categories as c', 'sc.category_id', '=', 'c.id' )
        ->select( 'sc.*', 'c.name as parent_name', 'c.school_id' ) // 👈 Yahan c.school_id add kar diya hai
        ->orderBy( 'sc.id', 'desc' )
        ->get();

        return view( 'admin.categories.subcategory', compact( 'active_categories', 'recent_sub', 'schools' ) );
    }

    // 2. Add/Store Sub-Category

    public function storeSubCategory( Request $request ) {
        $request->validate( [
            'category_id' => 'required',
            'title'       => 'required|max:255',
            'pdf_file'    => 'nullable|mimes:pdf|max:10000',
            'image_file'  => 'nullable|image|max:2048',
        ] );

        $pdfPath = null;
        $imgPath = null;

        // PDF Handle karein ( Direct Public Folder )
        if ( $request->hasFile( 'pdf_file' ) ) {
            $pdfFile = $request->file( 'pdf_file' );
            $pdfName = time() . '_' . $pdfFile->getClientOriginalName();
            // Ye seedha public/uploads/pdfs/ mein save hoga
            $pdfFile->move( public_path( 'uploads/sub/pdfs' ), $pdfName );
            $pdfPath = 'uploads/sub/pdfs/' . $pdfName;
        }

        // Image Handle karein ( Direct Public Folder )
        if ( $request->hasFile( 'image_file' ) ) {
            $imgFile = $request->file( 'image_file' );
            $imgName = time() . '_s.webp' ;
            // Ye seedha public/uploads/imgs/ mein save hoga
            $imgFile->move( public_path( 'uploads/sub/imgs' ), $imgName );
            $imgPath = 'uploads/sub/imgs/' . $imgName;
        }

        DB::table( 'sub_categories' )->insert( [
            'category_id' => $request->category_id,
            'title'       => $request->title,
            'content'     => $request->content,
            'pdf_path'    => $pdfPath,
            'image_path'  => $imgPath,
            'status'      => $request->status,
            'created_at'  => now(),
            'updated_at'  => now()
        ] );

        return back()->with( 'success', 'File ab seedha public folder mein save ho gayi!' );
    }

    // 3. Update Sub-Category

    public function updateSubCategory( Request $request, $id ) {
        $request->validate( [
            'category_id' => 'required',
            'title'       => 'required|max:255',
            'pdf_file'    => 'nullable|mimes:pdf|max:10000',
            'image_file'  => 'nullable|image|max:2048',
        ] );

        // Pehle purana data nikaal lo taaki purani file delete kar sakein
        $oldData = DB::table( 'sub_categories' )->where( 'id', $id )->first();

        $data = [
            'category_id' => $request->category_id,
            'title'       => $request->title,
            'content'     => $request->content,
            'status'      => $request->status,
            'updated_at'  => now()
        ];

        // --- PDF Update Logic ---
        if ( $request->hasFile( 'pdf_file' ) ) {
            // Purani PDF delete karein agar exist karti hai
            if ( $oldData->pdf_path && file_exists( public_path( $oldData->pdf_path ) ) ) {
                unlink( public_path( $oldData->pdf_path ) );
            }

            $pdfFile = $request->file( 'pdf_file' );
            $pdfName = time() . '_' . $pdfFile->getClientOriginalName();
            $pdfFile->move( public_path( 'uploads/sub/pdfs' ), $pdfName );
            $data[ 'pdf_path' ] = 'uploads/sub/pdfs/' . $pdfName;
        }

        // --- Image Update Logic ---
        if ( $request->hasFile( 'image_file' ) ) {
            // Purani Image delete karein agar exist karti hai
            if ( $oldData->image_path && file_exists( public_path( $oldData->image_path ) ) ) {
                unlink( public_path( $oldData->image_path ) );
            }

            $imgFile = $request->file( 'image_file' );
            $imgName = time() . '_' . $imgFile->getClientOriginalName();
            $imgFile->move( public_path( 'uploads/sub/imgs' ), $imgName );
            $data[ 'image_path' ] = 'uploads/sub/imgs/' . $imgName;
        }

        // Database update
        DB::table( 'sub_categories' )->where( 'id', $id )->update( $data );

        return back()->with( 'success', 'Data aur files makkhan ki tarah update ho gayi!' );
    }

    // 4. Delete Sub-Category

    public function destroySubCategory( $id ) {
        $sub = DB::table( 'sub_categories' )->where( 'id', $id )->first();

        if ( $sub ) {
            // 2. Agar PDF file folder me real me exist karti hai, toh use uda do
            if ( $sub->pdf_path && File::exists( public_path( $sub->pdf_path ) ) ) {
                File::delete( public_path( $sub->pdf_path ) );
            }

            // 3. Agar Image file folder me real me exist karti hai, toh use bhi uda do
            if ( $sub->image_path && File::exists( public_path( $sub->image_path ) ) ) {
                File::delete( public_path( $sub->image_path ) );
            }

            // 4. Files clean karne ke baad ab main database se record uda do
            DB::table( 'sub_categories' )->where( 'id', $id )->delete();

            return back()->with( 'success', 'Sub-Category  successfully deleted !' );
        }

        return back()->with( 'error', 'Record nahi mila!' );
    }

    public function getFilteredSubCategories( Request $request ) {
        // Agar school_id ya category_id me se koi bhi missing hai, toh zero data bhejenge
        if ( !$request->filled( 'school_id' ) || !$request->filled( 'category_id' ) ) {
            return response()->json( [] );
        }

        // DB Facade se raw join query taaki data instant aur accurate aaye
        $subcategories = DB::table( 'sub_categories' )
        ->join( 'categories', 'sub_categories.category_id', '=', 'categories.id' )
        ->select( 'sub_categories.*', 'categories.name as parent_name','categories.school_id' )

        ->where( 'sub_categories.category_id', $request->category_id )
        ->orderBy( 'sub_categories.id', 'desc' )
        ->get();

        return response()->json( $subcategories );
    }

    public function getCategoriesBySchool($school_id)
    {
        $categories = DB::table('categories')->where('category_id', $school_id)->get();
        return response()->json($categories);
    }
    // 4. RESOURCE SPECIFIC DELETE ( PDF aur Image ko server + DB se gayab karne ke liye )

    public function deleteResource( $id, $type ) {
        // DB Facade se direct record select kiya
        $sub = DB::table( 'sub_categories' )->where( 'id', $id )->first();

        if ( !$sub ) {
            return response()->json( [ 'success' => false, 'message' => 'Record nahi mila!' ], 404 );
        }

        $updateData = [];

        if ( $type == 'pdf' ) {
            // Physical file delete from public folder
            if ( $sub->pdf_path && File::exists( public_path( $sub->pdf_path ) ) ) {
                File::delete( public_path( $sub->pdf_path ) );
            }
            $updateData[ 'pdf_path' ] = null;

        } elseif ( $type == 'image' ) {
            // Physical file delete from public folder
            if ( $sub->image_path && File::exists( public_path( $sub->image_path ) ) ) {
                File::delete( public_path( $sub->image_path ) );
            }
            $updateData[ 'image_path' ] = null;
        }

        // DB update command
        if ( !empty( $updateData ) ) {
            DB::table( 'sub_categories' )->where( 'id', $id )->update( $updateData );
        }

        return response()->json( [ 'success' => true, 'message' => ucfirst( $type ) . ' successfully delete ho gaya!' ] );
    }
}
