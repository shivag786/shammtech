<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use DB;

class AdminController extends Controller {
    public function dashboard() {
        // Counts for your specific tables
        $stats = [
            'schools'     => DB::table( 'schools' )->count(),
            'courses'     => DB::table( 'courses' )->count(),
            'batches'     => DB::table( 'course_batches' )->count(),
            'tutors'      => DB::table( 'tutors' )->count(),
            'enrollments' => DB::table( 'course_enrollments' )->count(),
            'reviews'     => DB::table( 'course_reviews' )->count(),
        ];

        // Recent Activity
        $recent_enrollments = DB::table( 'course_enrollments' )
        ->latest( 'id' )
        ->limit( 5 )
        ->get();

        return view( 'admin.home.dashboard', compact( 'stats', 'recent_enrollments' ) );
    }

    public function login() {
        return view( 'admin.auth.login' );
    }

    public function loginAction( Request $request ) {

        // Check in 'admin' table
        $admin = DB::table( 'admin' )->where( 'email', $request->username )->where( 'password', $request->password )->first();

        if ( $admin ) {

            session( [ 'admin_session' => $admin->id ] );
            // Create Session

            return response()->json( [
                'status' => 'success',
                'redirect' => url( '/admin/dashboard' ) // Aapka dashboard link
            ] );
        }

        return response()->json( [
            'status' => 'error',
            'message' => 'Credentials do not match our school records.'
        ], 401 );
    }

    public function logout( Request $request ) {
        // 1. Session se admin ki info hatao
        session()->forget( 'admin_session' );

        // 2. Poora session destroy karo ( Safer side )
        session()->flush();

        // 3. Login page par wapas bhej do SweetAlert message ke saath
        return redirect( '/admin/login' )->with( 'success', 'Logged out successfully!' );
    }
}
