<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('profiles', function (Blueprint $table) {
            // Basic profile information
            $table->string('first_name')->nullable();
            $table->string('last_name')->nullable();
            $table->date('date_of_birth')->nullable();
            $table->enum('gender', ['male', 'female', 'other'])->nullable();
            $table->string('religion')->nullable();
            $table->string('caste')->nullable();
            $table->string('mother_tongue')->nullable();
            $table->string('marital_status')->default('single');
            
            // Contact information
            $table->string('country')->nullable();
            $table->string('state')->nullable();
            $table->string('city')->nullable();
            $table->string('address')->nullable();
            $table->string('pincode')->nullable();
            
            // Professional information
            $table->string('education')->nullable();
            $table->string('occupation')->nullable();
            $table->string('company')->nullable();
            $table->decimal('annual_income', 10, 2)->nullable();
            
            // Physical characteristics
            $table->string('height')->nullable();
            $table->string('weight')->nullable();
            $table->string('complexion')->nullable();
            
            // Family information
            $table->string('father_name')->nullable();
            $table->string('mother_name')->nullable();
            $table->integer('siblings')->nullable();
            $table->string('family_type')->nullable(); // joint, nuclear
            $table->string('family_status')->nullable(); // middle class, upper middle class, etc.
            
            // Profile media
            $table->string('profile_image')->nullable();
            $table->json('photos')->nullable(); // Store multiple photo paths as JSON
            
            // Bio and preferences
            $table->text('about_me')->nullable();
            $table->text('partner_preferences')->nullable();
            
            // Account status
            $table->boolean('profile_completed')->default(false);
            $table->boolean('is_premium')->default(false);
            $table->timestamp('last_active_at')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('profiles', function (Blueprint $table) {
            $table->dropColumn([
                'first_name', 'last_name', 'date_of_birth', 'gender', 'religion', 'caste', 
                'mother_tongue', 'marital_status', 'country', 'state', 'city', 'address', 
                'pincode', 'education', 'occupation', 'company', 'annual_income', 'height', 
                'weight', 'complexion', 'father_name', 'mother_name', 'siblings', 'family_type', 
                'family_status', 'profile_image', 'photos', 'about_me', 'partner_preferences', 
                'profile_completed', 'is_premium', 'last_active_at'
            ]);
        });
    }
};
