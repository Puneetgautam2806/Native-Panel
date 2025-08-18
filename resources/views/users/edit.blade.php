@extends('master_layout');
@section('title', 'Edit User')
@section('content')
<div class="container-xxl flex-grow-1 container-p-y">
    <form action="{{ route('users.update', $user->id) }}" method="POST" enctype="multipart/form-data">
    @csrf
    @method('PUT')
    <div class="row">
        <div class="col-xl">
            <div class="card mb-6">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h4 class="mb-0">Edit User</h4>
                    <a href="{{ route('users.index') }}" class="btn btn-secondary">
                        <i class="bx bx-arrow-back me-1"></i> Back to List
                    </a>
                </div>
                <div class="card-body">

                    {{-- Row 1: Profile Picture --}}
                    <div class="row mb-4">
                        <div class="col-md-12 d-flex flex-column align-items-center">
                            <div class="profile-picture-container mb-3">
                                <img id="preview" src="{{ $user->profile_picture ? asset($user->profile_picture) : asset('assets/img/avatars/default-avatar.png') }}" alt="Profile Picture Preview" class="profile-picture-preview" />
                            </div>
                            <div class="profile-picture-upload">
                                <label class="form-label" for="profile_picture">Profile Picture</label>
                                <input type="file" class="form-control @error('profile_picture') is-invalid @enderror" name="profile_picture" id="profile_picture" accept="image/*" onchange="previewImage(this)" />
                                @error('profile_picture')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>

                    {{-- Row 2: email + Password --}}
                    <div class="row mb-4">
                      <div class="col-md-6">
                            <label class="form-label" for="email">Email</label>
                            <div class="input-group input-group-merge">
                                <input type="text" id="email" class="form-control @error('email') is-invalid @enderror" name="email" placeholder="Please Provide your Email" required value="{{ old('email', $user->email) }}" />
                                @error('email')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                                <span class="input-group-text">@example.com</span>
                            </div>
                            <div class="form-text">You can use letters, numbers & periods</div>
                        </div>
                        
                        <div class="col-md-6">
                            <label class="form-label" for="password">Password</label>
                            <div class="input-group input-group-merge">
                                <input type="password" class="form-control @error('password') is-invalid @enderror" name="password" id="password" placeholder="Leave blank to keep current password" />
                                @error('password')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="form-text">Leave blank to keep current password</div>
                        </div>
                    </div>

                    {{-- Row 3: Name + User Type --}}
                    <div class="row mb-4">
                        <div class="col-md-6">
                            <label class="form-label" for="name">Name</label>
                            <input type="text" class="form-control @error('name') is-invalid @enderror" id="name" name="name" placeholder="Please Provide User Name" required value="{{ old('name', $user->name) }}" />
                            @error('name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label" for="user_type">User Type</label>
                            <select id="user_type" name="user_type" class="select2 form-select @error('user_type') is-invalid @enderror" required>
                                <option value="">Select User Type</option>
                                <option value="s_admin" {{ old('user_type', $user->user_type) == 's_admin' ? 'selected' : '' }}>Super Admin</option>
                                <option value="admin" {{ old('user_type', $user->user_type) == 'admin' ? 'selected' : '' }}>Admin</option>
                                <option value="user" {{ old('user_type', $user->user_type) == 'user' ? 'selected' : '' }}>User</option>
                            </select>
                            @error('user_type')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    {{-- Row 4: Mobile + Department --}}
                    <div class="row mb-4">
                        <div class="col-md-6">
                            <label class="form-label" for="mobile">Mobile</label>
                            <input type="text" id="mobile" name="mobile" class="form-control phone-mask @error('mobile') is-invalid @enderror" placeholder="658 799 8941" value="{{ old('mobile', $user->mobile) }}" />
                            @error('mobile')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label" for="department">Department</label>
                            <input type="text" id="department" name="department" class="form-control @error('department') is-invalid @enderror" placeholder="Department" value="{{ old('department', $user->department) }}" />
                            @error('department')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    {{-- Row 5: Status --}}
                    <div class="row mb-4">
                        <div class="col-md-6">
                            <label class="form-label">Status</label>
                            <div class="form-check mt-3">
                                <input name="status" class="form-check-input" type="radio" value="1" id="status_active" {{ old('status', $user->active_status) == 1 ? 'checked' : '' }} />
                                <label class="form-check-label" for="status_active"> Active </label>
                            </div>
                            <div class="form-check">
                                <input name="status" class="form-check-input" type="radio" value="0" id="status_inactive" {{ old('status', $user->active_status) == 0 ? 'checked' : '' }} />
                                <label class="form-check-label" for="status_inactive"> In-Active </label>
                            </div>
                            @error('status')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    {{-- Row 6: Remark --}}
                    <div class="row mb-4">
                        <div class="col-md-12">
                            <label class="form-label" for="remark">Remark</label>
                            <textarea class="form-control @error('remark') is-invalid @enderror" id="remark" name="remark" rows="3">{{ old('remark', $user->remark) }}</textarea>
                            @error('remark')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-12 text-center">
                            <button type="submit" class="btn btn-primary">Update User</button>
                            <a href="{{ route('users.index') }}" class="btn btn-secondary">Cancel</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    </form>
</div>
@endsection

@push('scripts')
<script>
    function previewImage(input) {
        if (input.files && input.files[0]) {
            var reader = new FileReader();
            reader.onload = function(e) {
                document.getElementById('preview').src = e.target.result;
            }
            reader.readAsDataURL(input.files[0]);
        }
    }
</script>
<style>
    .profile-picture-container {
        width: 150px;
        height: 150px;
        overflow: hidden;
        border-radius: 50%;
        border: 2px solid #ddd;
    }
    .profile-picture-preview {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }
    .profile-picture-upload {
        width: 100%;
        max-width: 300px;
        text-align: center;
    }
</style>
@endpush