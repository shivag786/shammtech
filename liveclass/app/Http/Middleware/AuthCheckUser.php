<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Session;
use DB;
use Illuminate\Support\Str;
class AuthCheckUser
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure(\Illuminate\Http\Request): (\Illuminate\Http\Response|\Illuminate\Http\RedirectResponse)  $next
     * @return \Illuminate\Http\Response|\Illuminate\Http\RedirectResponse
     */
    public function handle(Request $request, Closure $next)
    {
        if(!Session::has('user'))
        {
            $mainDomain=DB::table('settings')->get();
            $sett = DB::table('settings')->get(['name', 'value']);

           $sett = $sett->pluck('value', 'name')->toArray();
           $sett = (object) $sett;
            //
            if($sett->mobile_verification=='on')
            {
                $mobile=rand(6666666666,9999999999);
                $userinfo1=DB::table('users_guest')->where('mobile',$mobile)->get();
                if(count($userinfo1) == 0)
                {
                    $data=[
                        'name'=> ucwords(Str::random(1)).'Guest-'.rand(1000,9999),
                        'mobile'=> $mobile,
                        
                                     
                    ];
                    $ids= DB::table('users_guest')->insertGetId($data);
                }
                $userinfo1=DB::table('users_guest')->where('mobile',$mobile)->get();
                Session::put('user',$userinfo1[0]);
                Session::put('user_table','users_guest');
                $response=$next($request);
                //dd($response);
                return $response->header('Cache-Control','no-cache, no-store, max-age=0, must-revalidate')
                    ->header('Pragma','no-cache')
                    ->header('Expires','Sun, 02 Jan 1990 00:00:00 GMT');
            }
            return redirect('/register');
            //return route('login');
        }
        //return $next($request);
        $response=$next($request);
        //dd($response);
        return $response->header('Cache-Control','no-cache, no-store, max-age=0, must-revalidate')
            ->header('Pragma','no-cache')
            ->header('Expires','Sun, 02 Jan 1990 00:00:00 GMT');
    }
}
