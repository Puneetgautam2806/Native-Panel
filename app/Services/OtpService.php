<?php

namespace App\Services;

use App\Models\Profile;
use Carbon\Carbon;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Log;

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

        // For development - use fixed OTP to make testing easier
        if (env('APP_ENV') === 'local' || env('APP_DEBUG') === true) {
            $otp = '123456';
            Log::info("Development OTP for {$profile->mobile}: {$otp}");
        } else {
            // Generate random 6-digit OTP for production
            $otp = sprintf("%06d", mt_rand(100000, 999999));
        }
        
        // Set OTP expiration (10 minutes from now)
        $expiresAt = Carbon::now()->addMinutes(10);
        
        // Update profile with OTP
        $profile->update([
            'otp_code' => $otp,
            'otp_expires_at' => $expiresAt,
        ]);
        
        // Send OTP via Email (instead of SMS)
        $this->sendOtpEmail($profile, $otp);
        
        return [
            'success' => true,
            'message' => 'OTP sent to your email address',
            'expires_at' => $expiresAt->toISOString(),
            'development_otp' => env('APP_DEBUG') ? $otp : null, // Show OTP in debug mode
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
     * Send OTP via Email (Free alternative to SMS)
     */
    public function sendOtpEmail(Profile $profile, $otp)
    {
        try {
            $email = $profile->email;
            $mobile = $profile->mobile;
            $name = $profile->name;
            
            Log::info("Sending Email OTP to: {$email} for mobile: {$mobile}");
            
            // Send OTP via email using Laravel Mail
            Mail::raw(
                "Hello {$name},\n\n" .
                "Your OTP code for mobile verification is: {$otp}\n\n" .
                "This code is valid for 10 minutes.\n\n" .
                "Mobile Number: {$mobile}\n\n" .
                "If you didn't request this code, please ignore this email.\n\n" .
                "Best regards,\n" .
                "Matrimonial App Team",
                function ($message) use ($email, $name) {
                    $message->to($email, $name)
                           ->subject('Your OTP Code - Mobile Verification');
                }
            );
            
            Log::info("Email OTP sent successfully to: {$email}");
            return true;
            
        } catch (\Exception $e) {
            Log::error("Failed to send email OTP: " . $e->getMessage());
            
            // Fallback to logging OTP for development
            Log::info("FALLBACK - OTP for {$profile->mobile}: {$otp}");
            return false;
        }
    }
    
    /**
     * Legacy SMS method (kept for reference)
     */
    public function sendOtpSms($mobile, $otp)
    {
        // This method is now replaced by sendOtpEmail
        // Keeping for reference in case SMS is needed later
        Log::info("SMS OTP (not sent) for {$mobile}: {$otp}");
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
