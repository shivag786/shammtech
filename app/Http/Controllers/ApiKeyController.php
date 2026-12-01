<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use Illuminate\Support\Facades\Http;

class ApiKeyController extends Controller
{
    public function sendMessage(Request $request)
    {
        date_default_timezone_set('Asia/Kolkata');
        $getSettings = DB::table('settings')->where('id',17)->get();
        if($getSettings[0]->value == 'On')
        {
            switch ($request->templateId) {
                case '68ce894906fe837d93181f14':
                    $appNo   = $request->applicationNumber;
                    $mob        = $request->mob;
                    $expiryDate = date('h:i A');
                    $templateId = $request->templateId;
                
                    $authKey = env('message91Key');
                
                    // Prepare payload
                    $payload = [
                        "template_id" => $templateId,
                        "short_url"   => "0",
                        "recipients"  => [
                            [
                                "mobiles" => $mob,
                                "APPLICATIONNUMBER"    => $appNo,
                                "DATE" => $expiryDate
                            ]
                        ]
                    ];
                
                    try {
                        $ch = curl_init("https://control.msg91.com/api/v5/flow");
                        curl_setopt($ch, CURLOPT_HTTPHEADER, [
                            "accept: application/json",
                            "authkey: " . $authKey,
                            "content-type: application/json"
                        ]);
                        curl_setopt($ch, CURLOPT_POST, true);
                        curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($payload));
                        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
                
                        $response = curl_exec($ch);
                
                        if (curl_errno($ch)) {
                            throw new \Exception(curl_error($ch));
                        }
                
                        curl_close($ch);
                
                        // Decode MSG91 response
                        $decoded = json_decode($response, true);
                
                        // MSG91 usually gives 'type' => 'success' or 'error'
                        if (isset($decoded['type']) && $decoded['type'] === 'success') {
                            return [
                                "status"  => "success",
                                "data"    => $decoded
                            ];
                        } else {
                            return [
                                "status"  => "error",
                                "message" => isset($decoded['message']) ? $decoded['message'] : "Failed to send message",
                                "data"    => $decoded
                            ];
                        }
                
                    } catch (\Throwable $th) {
                        return [
                            "status"  => "error",
                            "message" => $th->getMessage()
                        ];
                    }   
                    break;
                case '68ce789ff29f021899592794':
                    $username   = $request->username;
                    $otp        = $request->otp;
                    $mob        = $request->mob;
                    $templateId = $request->templateId;
                
                    // Add country code
                    $mob = '91' . $mob;
                
                    $authKey = env('message91Key');
                
                    // Prepare payload
                    $payload = [
                        "template_id" => $templateId,
                        "short_url"   => "0",
                        "recipients"  => [
                            [
                                "mobiles" => $mob,
                                "NAME"    => $username, // must match template variable
                                "OTP"     => $otp       // must match template variable
                            ]
                        ]
                    ];
                
                    try {
                        $ch = curl_init("https://control.msg91.com/api/v5/flow");
                        curl_setopt($ch, CURLOPT_HTTPHEADER, [
                            "accept: application/json",
                            "authkey: " . $authKey,
                            "content-type: application/json"
                        ]);
                        curl_setopt($ch, CURLOPT_POST, true);
                        curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($payload));
                        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
                
                        $response = curl_exec($ch);
                
                        if (curl_errno($ch)) {
                            throw new \Exception(curl_error($ch));
                        }
                
                        curl_close($ch);
                
                        // Decode MSG91 response
                        $decoded = json_decode($response, true);
                
                        // MSG91 usually gives 'type' => 'success' or 'error'
                        if (isset($decoded['type']) && $decoded['type'] === 'success') {
                            return [
                                "status"  => "success",
                                "message" => "OTP sent successfully",
                                "data"    => $decoded
                            ];
                        } else {
                            return [
                                "status"  => "error",
                                "message" => isset($decoded['message']) ? $decoded['message'] : "Failed to send OTP",
                                "data"    => $decoded
                            ];
                        }
                
                    } catch (\Throwable $th) {
                        return [
                            "status"  => "error",
                            "message" => $th->getMessage()
                        ];
                    }   
                    break;
                
                case '68cf872c5744257ab16336c3':
                    $appNo   = $request->applicationNumber;
                    $mob        = $request->mob;
                    $templateId = $request->templateId;
                
                    // Add country code
                    $mob = '91' . $mob;
                
                    $authKey = env('message91Key');
                
                    // Prepare payload
                    $payload = [
                        "template_id" => $templateId,
                        "short_url"   => "0",
                        "recipients"  => [
                            [
                                "mobiles" => $mob,
                                "appnumber"    => $appNo
                            ]
                        ]
                    ];
                
                    try {
                        $ch = curl_init("https://control.msg91.com/api/v5/flow");
                        curl_setopt($ch, CURLOPT_HTTPHEADER, [
                            "accept: application/json",
                            "authkey: " . $authKey,
                            "content-type: application/json"
                        ]);
                        curl_setopt($ch, CURLOPT_POST, true);
                        curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($payload));
                        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
                
                        $response = curl_exec($ch);
                
                        if (curl_errno($ch)) {
                            throw new \Exception(curl_error($ch));
                        }
                
                        curl_close($ch);
                
                        // Decode MSG91 response
                        $decoded = json_decode($response, true);
                
                        // MSG91 usually gives 'type' => 'success' or 'error'
                        if (isset($decoded['type']) && $decoded['type'] === 'success') {
                            return [
                                "status"  => "success",
                                "data"    => $decoded
                            ];
                        } else {
                            return [
                                "status"  => "error",
                                "message" => isset($decoded['message']) ? $decoded['message'] : "Failed to send message",
                                "data"    => $decoded
                            ];
                        }
                
                    } catch (\Throwable $th) {
                        return [
                            "status"  => "error",
                            "message" => $th->getMessage()
                        ];
                    }   
                    break;
            }
        }else{
            return [
                "status"  => "error",
                "message" => 'Service Unavailable'
            ];
        }
    }
    /**
     * Validate API Key
     */
    public function validateKey(Request $request)
    {
        $package = DB::table('user_packages')
            ->where('status', 'active')
            ->orderByDesc('id')
            ->first();

        if (!$package) {
            return response()->json([
                'status' => 'error',
                'message' => 'No active package found'
            ], 403);
        }

        // check expiry
        if (Carbon::now()->gt(Carbon::parse($package->end_date))) {
            return response()->json([
                'status' => 'error',
                'message' => 'Subscription is expired'
            ], 403);
        }

        return response()->json([
            'status' => 'success',
            'message' => 'API key is valid',
        ]);
    }
    
    public function qualityManagement(Request $request)
    {
        date_default_timezone_set('Asia/Kolkata');
        // Allow only POST
        if (!$request->isMethod('post')) {
            return response()->json([
                'status'  => 'error',
                'message' => 'Method Not Allowed'
            ], 405);
        }
    
        $getLimit = DB::table('qualityPackages')->get();
    
        if ($getLimit->isNotEmpty() && $getLimit[0]->fetchlimit > 0) {
            $getSettings = DB::table('settings')->where('id', 18)->first();
    
            if ($getSettings && $getSettings->value == 'On') {
                // Decrement limit
                DB::table('qualityPackages')->decrement('fetchlimit');
    
                $quality = 0.5;
                $encodedQuality = base64_encode($quality);
    
                // ✅ Create log entry
                $inserted = DB::table('qualityLogs')->insert([
                    'quality'      => $quality,
                    'encodedValue' => $encodedQuality,
                    'status'       => 'success',
                    'created_at'   => now(),
                    'updated_at'   => now(),
                ]);
                
                return response()->json([
                    'status'  => 'success',
                    'quality' => $encodedQuality
                ]);
            } else {
                return response()->json([
                    'status'  => 'error',
                    'message' => 'Service Unavailable'
                ]);
            }
        } else {
            return response()->json([
                'status'  => 'error',
                'message' => 'Service Unavailable'
            ]);
        }
    }
}
