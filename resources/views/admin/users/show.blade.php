@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <span>User Details</span>
                    <div>
                        <a href="{{ route('admin.dashboard') }}" class="btn btn-secondary btn-sm">Back</a>
                        @if(!$user->is_admin && (!$user->roles || !in_array('admin', $user->roles)))
                            <a href="{{ route('admin.users.edit', $user->id) }}" class="btn btn-primary btn-sm">Edit</a>
                            <form action="{{ route('admin.users.destroy', $user->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Are you sure you want to delete this user?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger btn-sm">Delete</button>
                            </form>
                        @endif
                    </div>
                </div>

                <div class="card-body">
                    @if(session('error'))
                        <div class="alert alert-danger">
                            {{ session('error') }}
                        </div>
                    @endif

                    @if(session('success'))
                        <div class="alert alert-success">
                            {{ session('success') }}
                        </div>
                    @endif

                    <div class="mb-3">
                        <label class="font-weight-bold">Name:</label>
                        <p>{{ $user->name }}</p>
                    </div>

                    <div class="mb-3">
                        <label class="font-weight-bold">Email:</label>
                        <p>{{ $user->email }}</p>
                    </div>

                    <div class="mb-3">
                        <label class="font-weight-bold">Role:</label>
                        <p>
                            @if($user->is_admin)
                                <span class="badge bg-primary">Admin</span>
                            @else
                                <span class="badge bg-secondary">{{ implode(', ', $user->roles) }}</span>
                            @endif
                        </p>
                    </div>

                    <div class="mb-3">
                        <label class="font-weight-bold">Created At:</label>
                        <p>{{ $user->created_at->format('F j, Y, g:i a') }}</p>
                    </div>

                    @if($user->deleted_at)
                        <div class="mb-3">
                            <label class="font-weight-bold">Deleted At:</label>
                            <p>{{ $user->deleted_at->format('F j, Y, g:i a') }}</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

<style>
.btn-sm {
    margin-left: 5px;
}
.font-weight-bold {
    font-weight: bold;
}
</style>
@endsection
