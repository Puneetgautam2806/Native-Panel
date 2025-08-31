<?php

namespace App\Services;

use App\Models\Profile;
use Carbon\Carbon;

class OtpService
{
    /**
     * Generate and store OTP for a user
     */
    public function generateOtp(Profile $profile)
    {
        // Check rate limiting
        if (!$this->canRequestOtp($profile)) {
            return [
                'success' => false,
                'message' => 'Please wait before requesting a new OTP.',
                'can_retry_at' => $profile->otp_expires_at ? $profile->otp_expires_at->toISOString() : null,
            ];
        }

        // Generate 6-digit OTP
        $otp = sprintf("%06d", mt_rand(100000, 999999));
        
        // Set OTP expiration (10 minutes from now)
        $expiresAt = Carbon::now()->addMinutes(10);
        
        // Update profile with OTP
        $profile->update([
            'otp_code' => $otp,
            'otp_expires_at' => $expiresAt,
        ]);
        
        // Send OTP via SMS
        $this->sendOtpSms($profile->mobile, $otp);
        
        return [
            'success' => true,
            'message' => 'OTP sent successfully',
            'expires_at' => $expiresAt->toISOString(),
        ];
    }
    
    /**
     * Verify OTP for a user
     */
    public function verifyOtp(Profile $profile, $otp)
    {
        if (!$profile->otp_code) {
            return [
                'success' => false,
                'message' => 'No OTP found. Please request a new OTP.',
            ];
        }
        
        if ($profile->otp_expires_at && $profile->otp_expires_at->isPast()) {
            return [
                'success' => false,
                'message' => 'OTP has expired. Please request a new OTP.',
            ];
        }
        
        if ($profile->otp_code !== $otp) {
            return [
                'success' => false,
                'message' => 'Invalid OTP code.',
            ];
        }
        
        // Mark phone as verified and clear OTP
        $profile->update([
            'phone_verified' => true,
            'phone_verified_at' => Carbon::now(),
            'otp_code' => null,
            'otp_expires_at' => null,
        ]);
        
        return [
            'success' => true,
            'message' => 'Phone number verified successfully.',
        ];
    }
    
    /**
     * Send OTP via SMS (placeholder - integrate with SMS service)
     */
    public function sendOtpSms($mobile, $otp)
    {
        // Here you would integrate with SMS service like Twilio, MSG91, etc.
        // For development, you can log the OTP or return it
        
        \Log::info("OTP for {$mobile}: {$otp}");
        
        // Example with cURL for SMS service (replace with your SMS provider)
        /*
        $message = "Your OTP code is: {$otp}. Valid for 5 minutes.";
        
        $curl = curl_init();
        curl_setopt_array($curl, [
            CURLOPT_URL => "YOUR_SMS_PROVIDER_URL",
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_POST => true,
            CURLOPT_POSTFIELDS => json_encode([
                'to' => $mobile,
                'message' => $message,
                // other required fields for your SMS provider
            ]),
            CURLOPT_HTTPHEADER => [
                'Content-Type: application/json',
                'Authorization: Bearer YOUR_API_KEY'
            ],
        ]);
        
        $response = curl_exec($curl);
        curl_close($curl);
        
        return $response;
        */
        
        // For now, return success for development
        return true;
    }
    
    /**
     * Check if user can request new OTP (rate limiting)
     */
    public function canRequestOtp(Profile $profile)
    {
        // Allow new OTP if no current OTP or if current OTP is expired
        return !$profile->otp_code || 
               !$profile->otp_expires_at || 
               $profile->otp_expires_at->isPast();
    }
}
