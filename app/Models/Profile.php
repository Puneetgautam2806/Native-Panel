<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Laravel\Sanctum\HasApiTokens;
use Illuminate\Support\Facades\Hash;

class Profile extends Authenticatable
{
    use HasApiTokens;

    protected $table = 'profiles';

    // Fields allowed for mass assignment
    protected $fillable = [
        'email', 'mobile', 'password', 'active_status',
        'otp_code', 'otp_expires_at', 'phone_verified', 'phone_verified_at', 'email_verified_at',

        // Basic profile information
        'first_name', 'last_name', 'date_of_birth', 'gender', 'religion', 'caste', 
        'mother_tongue', 'marital_status',

        // Contact information
        'nationality', 'state', 'city', 'address', 'pincode',

        // Professional information
        'education', 'occupation', 'company', 'annual_income',

        // Physical characteristics
        'height', 'weight', 'complexion',

        // Family information
        'father_name', 'mother_name', 'siblings', 'family_type', 'family_status',

        // Profile media
        'profile_image', 'photos',

        // Bio and preferences
        'about_me', 'partner_preferences',

        // Account status
        'profile_completed', 'is_premium', 'last_active_at',
    ];

    protected $hidden = [
        'password',
        'otp_code',
    ];

    protected $casts = [
        'otp_expires_at' => 'datetime',
        'phone_verified_at' => 'datetime',
        'email_verified_at' => 'datetime',
        'last_active_at' => 'datetime',
        'date_of_birth' => 'date',
        'phone_verified' => 'boolean',
        'active_status' => 'boolean',
        'profile_completed' => 'boolean',
        'is_premium' => 'boolean',
        'photos' => 'json',
        'annual_income' => 'decimal:2',
    ];

    // Automatically hash password when setting
    public function setPasswordAttribute($password)
    {
        if ($password) {
            // Avoid double hashing if already hashed
            if (Hash::needsRehash($password)) {
                $this->attributes['password'] = Hash::make($password);
            } else {
                $this->attributes['password'] = $password;
            }
        }
    }

    // Check if OTP is valid and not expired
    public function isOtpValid($otp)
    {
        return $this->otp_code === $otp && 
               $this->otp_expires_at && 
               $this->otp_expires_at->isFuture();
    }
}
