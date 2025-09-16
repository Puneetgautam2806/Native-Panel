@extends('master_layout');
@section('title', 'Create User')
@section('content')
<div class="container-xxl flex-grow-1 container-p-y">
    <form action="{{ route('users.store') }}" method="POST" enctype="multipart/form-data">
    @csrf
    <div class="row">
        <div class="col-xl">
            <div class="card mb-6">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h4 class="mb-0">Create User</h4>
                </div>
                <div class="card-body">

                    {{-- Row 1: Profi le Picture --}}   
                    <div class="row mb-4">
                        <div class="col-md-12 d-flex flex-column align-items-center">
                            <div class="profile-picture-container mb-3">
                                <img id="preview" src="{{ asset('assets/img/avatars/default-avatar.png') }}" alt="Profile Picture Preview" class="profile-picture-preview" />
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
                                <input type="text" id="email" class="form-control @error('email') is-invalid @enderror" name="email" placeholder="Please Provide your Email" required value="{{ old('email') }}" />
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
                                <input type="password" class="form-control @error('password') is-invalid @enderror" name="password" id="password" placeholder="Please Provide User Password" required />
                                @error('password')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                                <span class="input-group-text"><span class="fa fa-eye"></span></span>
                            </div>
                        </div>
                    </div>

                    {{-- Row 2: Name + User Type --}}
                    <div class="row mb-4">
                        <div class="col-md-6">
                            <label class="form-label" for="name">Name</label>
                            <input type="text" class="form-control @error('name') is-invalid @enderror" name="name" id="name" placeholder="Please Provide User Name" required value="{{ old('name') }}" />
                            @error('name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label" for="user_type">User Type</label>
                            <select class="form-select @error('user_type') is-invalid @enderror" name="user_type" id="user_type" required>
                                <option>Select User</option>
                                <option value="s_admin" {{ old('user_type') == 's_admin' ? 'selected' : '' }}>Super Admin</option>
                                <option value="admin" {{ old('user_type') == 'admin' ? 'selected' : '' }}>Admin</option>
                                <option value="user" {{ old('user_type') == 'user' ? 'selected' : '' }}>User</option>
                            </select>
                            @error('user_type')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    {{-- Row 3: mobile +  Department --}}
                    <div class="row mb-4">
                        <div class="col-md-6">
                            <label class="form-label" for="mobile">Mobile</label>
                            <input type="text" class="form-control @error('mobile') is-invalid @enderror" name="mobile" id="mobile" placeholder="Please Provide User Name" required value="{{ old('mobile') }}" />
                            @error('mobile')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label" for="department">Department</label>
                            <select class="form-select @error('department') is-invalid @enderror" name="department" id="department" required>
                                <option>Select Department</option>
                                <option value="HR" {{ old('department') == 'HR' ? 'selected' : '' }}>HR</option>
                                <option value="Admin" {{ old('department') == 'Admin' ? 'selected' : '' }}>Admin</option>
                                <option value="User" {{ old('department') == 'User' ? 'selected' : '' }}>User</option>
                            </select>
                            @error('department')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    {{-- Row 4: Status --}}
                    <div class="mb-4">
                        <label class="form-label d-block" for="status">Status</label>
                        <div class="form-check form-check-inline mt-2">
                            <input class="form-check-input @error('status') is-invalid @enderror" type="radio" name="status" id="status1" value="1" {{ old('status') == '1' ? 'checked' : '' }}>
                            <label class="form-check-label" for="status1">Active</label>
                        </div>
                        <div class="form-check form-check-inline">
                            <input class="form-check-input @error('status') is-invalid @enderror" type="radio" name="status" id="status2" value="2" {{ old('status') == '2' ? 'checked' : '' }}>
                            <label class="form-check-label" for="status2">In-Active</label>
                        </div>
                        @error('status')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- Row 5: Remarks --}}
                    <div class="mb-4">
                        <label class="form-label" for="basic-default-message">Remark</label>
                        <textarea id="basic-default-message" class="form-control" name="remark" placeholder="Hi, Do you have a Remarks?"></textarea>
                    </div>

                    <input type="submit" name="submit" value="Create" class="btn btn-primary" />

                </div>
            </div>
        </div>
    </div>
</form>
</div>

@push('scripts')
<script>
    function previewImage(input) {
        var preview = document.getElementById('preview');
        if (input.files && input.files[0]) {
            var reader = new FileReader();
            
            reader.onload = function(e) {
                preview.src = e.target.result;
            }
            
            reader.readAsDataURL(input.files[0]);
        } else {
            preview.src = '{{ asset("assets/img/avatars/default-avatar.png") }}';
        }
    }
</script>

<style>
    .profile-picture-container {
        width: 200px;
        height: 200px;
        overflow: hidden;
        border: 2px solid #ddd;
        border-radius: 8px;
        display: flex;
        align-items: center;
        justify-content: center;
        background-color: #f8f9fa;
    }
    
    .profile-picture-preview {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }
    
    .profile-picture-upload {
        width: 100%;
        max-width: 400px;
        margin-top: 10px;
    }
</style>
@endpush

@endsection