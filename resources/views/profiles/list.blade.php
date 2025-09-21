@extends('master_layout')
@section('title', 'User List')
@section('content')
<div class="container-xxl flex-grow-1 container-p-y">
    <div class="row">
        <div class="col-xl">
            <div class="card mb-6">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h4 class="mb-0">User List</h4>
                    <a href="{{ route('users.create') }}" class="btn btn-primary">
                        <i class="bx bx-plus me-1"></i> Add New User
                    </a>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle">
                            <thead class="table-light">
                                <tr>
                                    <th>ID</th>
                                    <th>Name</th>
                                    <th>Email / Mobile</th>
                                    <th>Password</th>
                                    <th>Gender</th>
                                    <th>DOB</th>
                                    <th>City</th>
                                    <th>Education</th>
                                    <th>Occupation</th>
                                    <th>Created</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($profiles as $index => $profile)
                                <tr>
                                    <td class="text-nowrap">{{ $index + 1 }}</td>
                                     <td>{{ $profile->first_name }} {{ $profile->last_name }}</td>
                                    <td>{{ $profile->email }} <br> {{ $profile->mobile }}</td>
                                    <td>{{ bcrypt($profile->password) }}</td>
                                    <td>{{ ucfirst($profile->gender) }}</td>
                                    <td>{{ $profile->date_of_birth }}</td>
                                    <td>{{ $profile->city }}</td>
                                    <td>{{ $profile->education }}</td>
                                    <td>{{ $profile->occupation }}</td>
                                    <td>{{ $profile->created_at->format('d M, Y') }}</td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="9" class="text-center">No users found</td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Optional: custom JS or initialize plugins
    });
</script>
@endpush
