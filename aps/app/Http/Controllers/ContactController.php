<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB; // DB Facade mandatory import
use Illuminate\Support\Facades\Validator;

class ContactController extends Controller
{
    public function store(Request $request)
    {
        // 1. Data Validation
        $validator = Validator::make($request->all(), [
            'name'    => 'required|string|max:255',
            'email'   => 'required|email|max:255',
            'subject' => 'required|string|max:255',
            'message' => 'required|string',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status'  => 'error',
                'errors' => $validator->errors()->all()
            ], 422);
        }

        try {
            // 2. DB Facade Insertion Strategy
            // Make sure your database table name is 'contacts' or change accordingly
            DB::table('contacts')->insert([
                'name'       => strip_tags($request->name),
                'email'      => filter_var($request->email, FILTER_SANITIZE_EMAIL),
                'subject'    => strip_tags($request->subject),
                'message'    => strip_tags($request->message),
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            // 3. Success JSON Response
            return response()->json([
                'status'  => 'success',
                'message' => 'Aapka message successfully  save ho gya hai!'
            ], 200);

        } catch (\Exception $e) {
            // Error Handling
            return response()->json([
                'status'  => 'error',
                'message' => 'Database insertion failed: ' . $e->getMessage()
            ], 500);
        }
    }
}
