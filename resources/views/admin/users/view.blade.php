@extends('layouts.admin')

@section('content')
<div class="container-fluid px-4">
    <div class="card mt-4">
        <div class="card-header">
            <h4>User Details
                <a href="{{ url('users') }}" class="btn btn-danger btn-sm float-end">Back</a>
            </h4>
        </div>
        <div class="card-body">
            <!-- User Information Display -->
            <div class="row mb-3">
                <div class="col-md-6">
                    <label class="form-label">Full Name</label>
                    <div class="p-2 border rounded bg-light">{{ $user->name }}</div>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Email Address</label>
                    <div class="p-2 border rounded bg-light">{{ $user->email }}</div>
                </div>
            </div>

            <div class="row mb-3">
                <div class="col-md-6">
                    <label class="form-label">Phone</label>
                    <div class="p-2 border rounded bg-light">{{ $user->phone ?? 'N/A' }}</div>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Joined On</label>
                    <div class="p-2 border rounded bg-light">{{ $user->created_at->format('d-m-Y') }}</div>
                </div>
            </div>

            <!-- Role Management Form -->
            <div class="row">
                <div class="col-md-12">
                    <div class="card border-primary">
                        <div class="card-header bg-primary text-white">
                            Update Role
                        </div>
                        <div class="card-body">
                            {{-- Role update route is needed here --}}
                            <form action="#" method="POST">
                                @csrf
                                @method('PUT')
                                <div class="row">
                                    <div class="col-md-4">
                                        <label class="mb-2">Current Role</label>
                                        <select name="role_as" class="form-select">
                                            <option value="0" {{ $user->role_as == '0' ? 'selected' : '' }}>Customer</option>
                                            <option value="1" {{ $user->role_as == '1' ? 'selected' : '' }}>Admin</option>
                                        </select>
                                    </div>
                                    <div class="col-md-4 mt-4">
                                        <button type="button" class="btn btn-success w-100">Update Role</button>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>
@endsection
