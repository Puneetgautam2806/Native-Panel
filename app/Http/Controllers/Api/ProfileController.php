<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Profile;
use App\Services\OtpService;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

// Add this at the top with other imports


class ProfileController extends Controller
{
    protected $otpService;

    public function __construct(OtpService $otpService)
    {
        // $this->otpService = $otpService;
    }

    /**
     * Register a new user
     */


public function register(Request $request)
{
    try {
        // Enable query logging to see all SQL executed
        DB::enableQueryLog();

        // Validation
        $validator = Validator::make($request->all(), [
            'first_name'    => 'required|string|max:255',
            'email'         => 'required|email|unique:profiles,email',
            'mobile'        => 'required|string|unique:profiles,mobile',
            'gender'        => 'required|in:male,female,other',
            'date_of_birth' => 'required|date',
            'nationality'   => 'required|string|max:255',
            'password'      => 'required|string|min:6|confirmed', // requires password_confirmation

            // Optional fields
            'last_name'     => 'nullable|string|max:255',
            'religion'      => 'nullable|string|max:255',
            'caste'         => 'nullable|string|max:255',
            'mother_tongue' => 'nullable|string|max:255',
            'state'         => 'nullable|string|max:255',
            'city'          => 'nullable|string|max:255',
        ]);

        if ($validator->fails()) {
            // Log validation errors
            Log::error('Validation failed', $validator->errors()->toArray());

            return response()->json([
                'success' => false,
                'message' => 'Validation error',
                'errors'  => $validator->errors()
            ], 422);
        }

        // Prepare profile data
        $profileData = [

            'first_name'    => $request->first_name,
            'name'          => $request->first_name . ' ' . $request->last_name,
            'last_name'     => $request->last_name,
            'email'         => $request->email,
            'mobile'        => $request->mobile,
            'password'      => Hash::make($request->password),
            'gender'        => $request->gender,
            'date_of_birth' => $request->date_of_birth,
            'nationality'   => $request->nationality,
            'religion'      => $request->religion,
            'caste'         => $request->caste,
            'mother_tongue' => $request->mother_tongue,
            'state'         => $request->state,
            'city'          => $request->city,
            'active_status' => 1,
            'phone_verified'=> 1,
        ];

        // Create profile
        $profile = Profile::create($profileData);

        // Log queries executed
        $queries = DB::getQueryLog();
        Log::info('Executed Queries', $queries);

        if (!$profile) {
            Log::error('Failed to create profile', $profileData);
            return response()->json([
                'success' => false,
                'message' => 'Failed to create profile',
            ], 500);
        }

        // Generate token
        $token = $profile->createToken('auth_token')->plainTextToken;

        return response()->json([
            'success' => true,
            'message' => 'Registration successful',
            'profile' => $profile->makeHidden(['password']),
            'token'   => $token,
            'token_type' => 'Bearer'
        ], 201);

    } catch (\Exception $e) {
        // Log full exception with stack trace
        Log::error('Registration Exception', [
            'message' => $e->getMessage(),
            'trace'   => $e->getTraceAsString(),
            'request' => $request->all(),
        ]);

        return response()->json([
            'success' => false,
            'message' => 'Registration failed',
            'error'   => $e->getMessage(),
        ], 500);
    }
}


    /**
     * User login
     */
    public function login(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'email' => 'required|email',
            'password' => 'required|string',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation error',
                'errors' => $validator->errors()
            ], 422);
        }

        try {
            $profile = Profile::where('email', $request->email)->first();

            if (!$profile || !Hash::check($request->password, $profile->password)) {
                return response()->json([
                    'success' => false,
                    'message' => 'Invalid credentials'
                ], 401);
            }

            // // Check if phone is verified
            // if (!$profile->phone_verified) {
            //     // Generate new OTP for unverified users
            //     $otpResult = $this->otpService->generateOtp($profile);
                
            //     return response()->json([
            //         'success' => false,
            //         'message' => 'Please verify your phone number first.',
            //         'profile_id' => $profile->id,
            //         'phone_verified' => false,
            //         'otp_sent' => $otpResult['success'] ?? false,
            //         'next_step' => 'verify_otp'
            //     ], 403);
            // }

            // Generate API token
            $token = $profile->createToken('auth_token')->plainTextToken;
            
            // Update last active
            $profile->update(['last_active_at' => Carbon::now()]);

            return response()->json([
                'success' => true,
                'message' => 'Login successful',
                'profile' => $profile->makeHidden(['password', 'otp_code']),
                'token' => $token,
                'token_type' => 'Bearer'
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Login failed. Please try again.',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Send OTP for phone verification
     */
    public function sendOtp(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'profile_id' => 'required|exists:profiles,id',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation error',
                'errors' => $validator->errors()
            ], 422);
        }

        try {
            $profile = Profile::findOrFail($request->profile_id);
            
            if ($profile->phone_verified) {
                return response()->json([
                    'success' => false,
                    'message' => 'Phone number is already verified.'
                ], 400);
            }

            $result = $this->otpService->generateOtp($profile);

            return response()->json($result, $result['success'] ? 200 : 400);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to send OTP. Please try again.',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Verify OTP
     */
    public function verifyOtp(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'profile_id' => 'required|exists:profiles,id',
            'otp' => 'required|string|size:6',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation error',
                'errors' => $validator->errors()
            ], 422);
        }

        try {
            $profile = Profile::findOrFail($request->profile_id);
            $result = $this->otpService->verifyOtp($profile, $request->otp);

            if ($result['success']) {
                // Generate API token for verified user
                $token = $profile->createToken('auth_token')->plainTextToken;
                
                return response()->json([
                    'success' => true,
                    'message' => $result['message'],
                    'profile' => $profile->fresh()->makeHidden(['password', 'otp_code']),
                    'token' => $token,
                    'token_type' => 'Bearer',
                    'next_step' => 'dashboard'
                ], 200);
            } else {
                return response()->json($result, 400);
            }
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'OTP verification failed. Please try again.',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get authenticated user profile
     */
    public function profile(Request $request)
    {
        try {
            $profile = $request->user();
            $profile->update(['last_active_at' => Carbon::now()]);
            
            return response()->json([
                'success' => true,
                'profile' => $profile->makeHidden(['password', 'otp_code'])
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to fetch profile.',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Logout user
     */
    public function logout(Request $request)
    {
        try {
            $request->user()->currentAccessToken()->delete();
            
            return response()->json([
                'success' => true,
                'message' => 'Logged out successfully'
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Logout failed.',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * API connection test
     */
    // public function test()
    // {
    //     return response()->json([
    //         'success' => true,
    //         'message' => 'API connection successful!',
    //         'timestamp' => now(),
    //         'server' => 'Laravel Backend'
    //     ], 200);
    // }
}
