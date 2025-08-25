<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Profile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

class ProfileController extends Controller
{
    public function register(Request $request)
    {
        

        
        $validator = Validator::make($request->all(), [
            'name'     => 'required|string|max:255',
            'email'    => 'required|email|unique:profiles',
            'mobile'   => 'required|string|unique:profiles',
            'password' => 'required|string|min:6|confirmed',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'message' => 'Validation error',
                'errors' => $validator->errors()
            ], 422);
        }

        $profile = Profile::create([
            'name'     => $request->name,
            'email'    => $request->email,
            'mobile'   => $request->mobile,
            'password' => Hash::make($request->password),
        ]);

        return response()->json([
            'message' => 'Registration successful',
            'profile' => $profile
        ], 201);
    }

    public function login(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'email' => 'required|email',
            'password' => 'required|string',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'message' => 'Validation error',
                'errors' => $validator->errors()
            ], 422);
        }

        $profile = Profile::where('email', $request->email)->first();

        if (!$profile || !Hash::check($request->password, $profile->password)) {
            return response()->json([
                'message' => 'Invalid credentials'
            ], 401);
        }

        // Here you would typically create a token
        // For now, we'll return a simple success response
        return response()->json([
            'message' => 'Login successful',
            'profile' => $profile,
            'token' => 'dummy_token_' . $profile->id // Replace with actual token generation
        ], 200);
    }

    public function test()
    {
        return response()->json([
            'message' => 'API connection successful!',
            'timestamp' => now(),
            'server' => 'Laravel Backend'
        ], 200);
    }
}
