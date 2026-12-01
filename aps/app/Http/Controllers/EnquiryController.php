<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

class EnquiryController extends Controller {
    public function index()
    {
        // Saari enquiries fetch karna (Latest pehle)
        $enquiries = DB::table('enquiries')
                        ->orderBy('created_at', 'desc')
                        ->get();

        // View ko data pass karna
        return view('admin.enquiries.index', compact('enquiries'));
    }
    public function store( Request $request ) {
        $validator = Validator::make( $request->all(), [
            'parent_name'     => 'required|string|max:255',
            'phone_number'    => 'required|numeric',
            'admission_class' => 'required',
        ] );

        if ( $validator->fails() ) {
            return response()->json( [
                'success' => false,
                'message' => $validator->errors()->first(), // Toast ke liye pehla error
                'errors'  => $validator->errors()          // JS loop ke liye saare errors
            ], 422 );
        }

        try {
            DB::table( 'enquiries' )->insert( [
                'parent_name'     => $request->parent_name,
                'phone_number'    => $request->phone_number,
                'email'           => $request->email,
                'child_name'      => $request->child_name,
                'admission_class' => $request->admission_class,
                'academic_year'   => $request->academic_year,
                'queries'         => $request->queries,
                'created_at'      => now(),
            ] );

            return response()->json( [ 'success' => true, 'message' => 'Enquiry sent successfully!' ] );

        } catch ( \Exception $e ) {
            return response()->json( [ 'success' => false, 'message' => 'Server Error' ], 500 );
        }
    }
}
