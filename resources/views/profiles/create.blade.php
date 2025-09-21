@extends('master_layout');
@section('title', 'Create Profiles')


@section('content')
<div class="container">
    <h2>Create Profile</h2>
    <form action="{{ route('profiles.store') }}" method="POST" enctype="multipart/form-data">
        @csrf

        {{-- Personal Info --}}
        <h4>Personal Information</h4>
        <div class="row">
            <div class="col-md-6 mb-3">
                <label>First Name</label>
                <input type="text" name="first_name" class="form-control" required>
            </div>
            <div class="col-md-6 mb-3">
                <label>Last Name</label>
                <input type="text" name="last_name" class="form-control">
            </div>
            <div class="col-md-6 mb-3">
                <label>Email</label>
                <input type="email" name="email" class="form-control" required>
            </div>
            <div class="col-md-6 mb-3">
                <label>Mobile</label>
                <input type="text" name="mobile" class="form-control" required>
            </div>
            <div class="col-md-6 mb-3">
                <label>Password</label>
                <input type="password" name="password" class="form-control" required>
            </div>
            <div class="col-md-6 mb-3">
                <label>Confirm Password</label>
                <input type="password" name="password_confirmation" class="form-control" required>
            </div>
            <div class="col-md-6 mb-3">
                <label>Date of Birth</label>
                <input type="date" name="date_of_birth" class="form-control">
            </div>
            <div class="col-md-6 mb-3">
                <label>Gender</label>
                <select name="gender" class="form-control">
                    <option value="">-- Select Gender --</option>
                    <option value="male">Male</option>
                    <option value="female">Female</option>
                    <option value="other">Other</option>
                </select>
            </div>
            <div class="col-md-6 mb-3">
                <label>Religion</label>
                <input type="text" name="religion" class="form-control">
            </div>
            <div class="col-md-6 mb-3">
                <label>Caste</label>
                <input type="text" name="caste" class="form-control">
            </div>
            <div class="col-md-6 mb-3">
                <label>Mother Tongue</label>
                <input type="text" name="mother_tongue" class="form-control">
            </div>
            <div class="col-md-6 mb-3">
                <label>Marital Status</label>
                <input type="text" name="marital_status" class="form-control" value="single">
            </div>
        </div>

        {{-- Location --}}
        <h4>Location</h4>
        <div class="row">
            <div class="col-md-4 mb-3"><label>Country</label><input type="text" name="country" class="form-control"></div>
            <div class="col-md-4 mb-3"><label>State</label><input type="text" name="state" class="form-control"></div>
            <div class="col-md-4 mb-3"><label>City</label><input type="text" name="city" class="form-control"></div>
            <div class="col-md-6 mb-3"><label>Address</label><input type="text" name="address" class="form-control"></div>
            <div class="col-md-6 mb-3"><label>Pincode</label><input type="text" name="pincode" class="form-control"></div>
        </div>

        {{-- Education & Career --}}
        <h4>Education & Career</h4>
        <div class="row">
            <div class="col-md-6 mb-3"><label>Education</label><input type="text" name="education" class="form-control"></div>
            <div class="col-md-6 mb-3"><label>Occupation</label><input type="text" name="occupation" class="form-control"></div>
            <div class="col-md-6 mb-3"><label>Company</label><input type="text" name="company" class="form-control"></div>
            <div class="col-md-6 mb-3"><label>Annual Income</label><input type="number" step="0.01" name="annual_income" class="form-control"></div>
        </div>

        {{-- Physical Info --}}
        <h4>Physical Information</h4>
        <div class="row">
            <div class="col-md-4 mb-3"><label>Height</label><input type="text" name="height" class="form-control"></div>
            <div class="col-md-4 mb-3"><label>Weight</label><input type="text" name="weight" class="form-control"></div>
            <div class="col-md-4 mb-3"><label>Complexion</label><input type="text" name="complexion" class="form-control"></div>
        </div>

        {{-- Family Info --}}
        <h4>Family Information</h4>
        <div class="row">
            <div class="col-md-6 mb-3"><label>Father's Name</label><input type="text" name="father_name" class="form-control"></div>
            <div class="col-md-6 mb-3"><label>Mother's Name</label><input type="text" name="mother_name" class="form-control"></div>
            <div class="col-md-4 mb-3"><label>Siblings</label><input type="number" name="siblings" class="form-control"></div>
            <div class="col-md-4 mb-3"><label>Family Type</label><input type="text" name="family_type" class="form-control"></div>
            <div class="col-md-4 mb-3"><label>Family Status</label><input type="text" name="family_status" class="form-control"></div>
        </div>

        {{-- Profile Media --}}
        <h4>Profile Media</h4>
        <div class="row">
            <div class="col-md-6 mb-3"><label>Profile Image</label><input type="file" name="profile_image" class="form-control"></div>
            <div class="col-md-6 mb-3"><label>Photos</label><input type="file" name="photos[]" class="form-control" multiple></div>
        </div>

        {{-- About --}}
        <h4>About</h4>
        <div class="mb-3"><label>About Me</label><textarea name="about_me" class="form-control" rows="3"></textarea></div>
        <div class="mb-3"><label>Partner Preferences</label><textarea name="partner_preferences" class="form-control" rows="3"></textarea></div>

        <button type="submit" class="btn btn-primary">Save Profile</button>
    </form>
</div>
@endsection
